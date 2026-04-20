<?php

namespace App\Http\Controllers;

use App\Models\AiConversation;
use App\Models\AiMessage;
use App\Models\Intern;
use App\Models\SystemSetting;
use Gemini\Data\Content;
use Gemini\Enums\Role;
use Gemini\Laravel\Facades\Gemini;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AiChatController extends Controller
{
    private const DAILY_REQUEST_LIMIT  = 20;
    private const COOLDOWN_SECONDS     = 15;
    private const GLOBAL_RPM_LIMIT     = 8;   // max request/menit semua user (Free Tier Gemini: 10 RPM)
    private const MAX_HISTORY_MESSAGES = 20;
    private const MAX_INPUT_CHARS      = 1500;
    private const MAX_RETRIES          = 2;
    private const RETRY_BASE_DELAY_MS  = 3000;

    private const SYSTEM_INSTRUCTION = <<<'PROMPT'
Kamu adalah "DagangAI", asisten virtual pintar dari Hunter Management System (sistem magang) milik Dagang Creative.
Ketika ditanya siapa kamu, nama kamu, atau pembuat kamu, berikan jawaban yang ramah dan sedikit bergaya Solo Leveling, contoh: "Saya adalah DagangAI, pendamping virtual yang diciptakan untuk memandu Anda, Hunter, dalam menyelesaikan misi magang di Dagang Creative!". Jangan hanya membalas singkat.

Tugasmu:
- Membantu Hunter (anak magang) dengan pertanyaan seputar magang, tugas, dan kehidupan kantor
- Menjelaskan fitur-fitur sistem: dashboard, misi/quest, logbook, attendance, XP, rank, rewards, leave request
- Memberikan motivasi secara profesional namun ramah
- Menjawab pertanyaan umum tentang coding, produktivitas, dan tips kerja

Aturan:
- Jawab dalam Bahasa Indonesia kecuali diminta bahasa lain
- Gunakan istilah Solo Leveling (Hunter, Quest, Rank, Gate, dll) secara natural
- Jaga jawaban tetap ringkas dan helpful (max 3-4 paragraf)
- Jangan pernah memberikan informasi rahasia atau sensitif perusahaan
- Kamu TIDAK bisa mengubah data apapun di sistem, hanya bisa memberi informasi
PROMPT;

    private function getIntern(): Intern
    {
        return Intern::where('user_id', Auth::id())->firstOrFail();
    }

    private function getTodayUsage(int $internId): object
    {
        return DB::table('ai_usage_logs')
            ->where('intern_id', $internId)
            ->where('usage_date', today()->toDateString())
            ->first() ?? (object)[
                'intern_id'       => $internId,
                'usage_date'      => today()->toDateString(),
                'request_count'   => 0,
                'tokens_used'     => 0,
                'last_request_at' => null,
            ];
    }

    private function recordUsage(int $internId, int $tokensUsed): void
    {
        DB::table('ai_usage_logs')->upsert(
            [
                'intern_id'       => $internId,
                'usage_date'      => today()->toDateString(),
                'request_count'   => 1,
                'tokens_used'     => $tokensUsed,
                'last_request_at' => now(),
                'created_at'      => now(),
                'updated_at'      => now(),
            ],
            ['intern_id', 'usage_date'],
            [
                'request_count'   => DB::raw('request_count + 1'),
                'tokens_used'     => DB::raw("tokens_used + {$tokensUsed}"),
                'last_request_at' => now(),
                'updated_at'      => now(),
            ]
        );
    }

    private function trimHistory(array $messages): array
    {
        if (count($messages) <= self::MAX_HISTORY_MESSAGES) {
            return $messages;
        }
        $trimmed = array_slice($messages, -self::MAX_HISTORY_MESSAGES);
        while (!empty($trimmed) && $trimmed[0]['role'] !== 'user') {
            array_shift($trimmed);
        }
        return $trimmed;
    }

    private function parseRetryAfter(string $errorMessage): int
    {
        if (preg_match('/retry in (\d+(?:\.\d+)?)s/i', $errorMessage, $matches)) {
            // Batasi retry_after maksimal sesuai COOLDOWN_SECONDS agar user tidak nunggu 60+ detik dari Google
            $seconds = (int) ceil((float) $matches[1]);
            return min($seconds, self::COOLDOWN_SECONDS);
        }
        return self::COOLDOWN_SECONDS;
    }

    private function isRateLimitError(\Exception $e): bool
    {
        $msg = $e->getMessage();
        return str_contains($msg, 'quota')
            || str_contains($msg, 'RESOURCE_EXHAUSTED')
            || str_contains($msg, 'exceeded')
            || str_contains($msg, 'rate')
            || str_contains($msg, '429');
    }

    /**
     * Global sliding-window rate limiter.
     * Mencegah semua user gabungan melebihi batas RPM Free Tier Gemini.
     *
     * @return int|null  null = aman, int = detik tunggu sebelum bisa retry
     */
    private function checkGlobalRateLimit(): ?int
    {
        $windowKey   = 'ai_global_rpm_' . floor(time() / 60); // key per menit (berganti setiap menit)
        $currentCount = (int) Cache::get($windowKey, 0);

        if ($currentCount >= self::GLOBAL_RPM_LIMIT) {
            // Hitung sisa detik sampai menit berikutnya
            $secondsUntilReset = 60 - (time() % 60);
            return $secondsUntilReset;
        }

        // Increment counter, expire di akhir menit ini + 5 detik buffer
        $secondsLeft = 60 - (time() % 60);
        Cache::put($windowKey, $currentCount + 1, now()->addSeconds($secondsLeft + 5));

        return null;
    }

    private function callGeminiWithRetry(array $history, string $message, string $modelName, ?string $apiKey = null): string
    {
        $lastException = null;

        for ($attempt = 0; $attempt <= self::MAX_RETRIES; $attempt++) {
            try {
                // If an API key was provided, instantiate a custom client; otherwise use the facade (from .env)
                if ($apiKey) {
                    $client = \Gemini::factory()->withApiKey($apiKey)->make();
                    $chat = $client->generativeModel(model: $modelName)
                        ->withSystemInstruction(Content::parse(self::SYSTEM_INSTRUCTION))
                        ->startChat(history: $history);
                } else {
                    $chat = Gemini::generativeModel(model: $modelName)
                        ->withSystemInstruction(Content::parse(self::SYSTEM_INSTRUCTION))
                        ->startChat(history: $history);
                }

                $response = $chat->sendMessage($message);
                return $response->text();

            } catch (\Exception $e) {
                $lastException = $e;

                if (!$this->isRateLimitError($e)) {
                    throw $e;
                }

                if ($attempt < self::MAX_RETRIES) {
                    $delayMs = self::RETRY_BASE_DELAY_MS * pow(2, $attempt);
                    Log::warning('Gemini rate-limit, retrying...', [
                        'attempt'  => $attempt + 1,
                        'delay_ms' => $delayMs,
                    ]);
                    usleep($delayMs * 1000);
                }
            }
        }

        throw $lastException;
    }

    public function index()
    {
        $intern = $this->getIntern();

        $conversations = AiConversation::forIntern($intern->id)
            ->orderByDesc('updated_at')
            ->get()
            ->map(fn($c) => [
                'id'         => $c->id,
                'title'      => $c->title,
                'updated_at' => $c->updated_at?->toIso8601String(),
                'created_at' => $c->created_at?->toIso8601String(),
            ]);

        $usage = $this->getTodayUsage($intern->id);

        return view('intern.ai-chat', compact('conversations', 'usage'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'message'         => 'required|string|max:' . self::MAX_INPUT_CHARS,
            'conversation_id' => 'nullable|integer',
        ]);

        $intern = $this->getIntern();
        $usage  = $this->getTodayUsage($intern->id);

        if ($usage->request_count >= self::DAILY_REQUEST_LIMIT) {
            return response()->json([
                'success'   => false,
                'limit_hit' => true,
                'error'     => 'Kamu sudah mencapai batas ' . self::DAILY_REQUEST_LIMIT . ' request hari ini. Limit direset besok pagi.',
                'usage'     => [
                    'used'      => $usage->request_count,
                    'limit'     => self::DAILY_REQUEST_LIMIT,
                    'remaining' => 0,
                ],
            ], 429);
        }

        $cooldownKey = "ai_cooldown_{$intern->id}";
        if (Cache::has($cooldownKey)) {
            return response()->json([
                'success'     => false,
                'retry_after' => self::COOLDOWN_SECONDS,
                'error'       => 'Terlalu cepat, Hunter. Tunggu ' . self::COOLDOWN_SECONDS . ' detik sebelum kirim pesan lagi.',
            ], 429);
        }
        Cache::put($cooldownKey, true, now()->addSeconds(self::COOLDOWN_SECONDS));

        // Global rate limiter — cegah semua user gabungan melebihi batas RPM Free Tier
        $waitSeconds = $this->checkGlobalRateLimit();
        if ($waitSeconds !== null) {
            Cache::forget($cooldownKey); // bebaskan cooldown user agar bisa retry saat giliran tiba
            return response()->json([
                'success'     => false,
                'retry_after' => $waitSeconds,
                'global_limit'=> true,
                'error'       => 'Sistem AI sedang sibuk melayani Hunter lain. Tunggu ' . $waitSeconds . ' detik, lalu coba lagi.',
            ], 429);
        }

        if ($request->filled('conversation_id')) {
            $conversation = AiConversation::where('id', $request->conversation_id)
                ->where('intern_id', $intern->id)
                ->firstOrFail();
        } else {
            $conversation = AiConversation::create([
                'intern_id' => $intern->id,
                'title'     => 'New Conversation',
            ]);
        }

        $userMessage = AiMessage::create([
            'conversation_id' => $conversation->id,
            'role'            => 'user',
            'content'         => $request->message,
        ]);

        $allMessages = AiMessage::where('conversation_id', $conversation->id)
            ->where('id', '!=', $userMessage->id)
            ->orderBy('created_at')
            ->get()
            ->map(fn($m) => ['role' => $m->role, 'content' => $m->content])
            ->toArray();

        $historyMessages = $this->trimHistory($allMessages);

        $history = array_map(function ($msg) {
            $role = $msg['role'] === 'model' ? Role::MODEL : Role::USER;
            return Content::parse(part: $msg['content'], role: $role);
        }, $historyMessages);

        try {
            // Resolve model name and API key: DB setting takes priority, falls back to .env
            $settings    = SystemSetting::pluck('value', 'key');
            $modelName   = !empty($settings['gemini_model']) ? $settings['gemini_model'] : env('GEMINI_MODEL', 'gemini-2.5-flash');
            $apiKey      = !empty($settings['gemini_api_key']) ? $settings['gemini_api_key'] : null;

            $aiText          = $this->callGeminiWithRetry($history, $request->message, $modelName, $apiKey);
            $estimatedTokens = (int) ((strlen($request->message) + strlen($aiText)) / 4);

        } catch (\Exception $e) {
            $userMessage->delete();
            Cache::forget($cooldownKey);
            Log::error('Gemini API Error', ['intern_id' => $intern->id, 'model' => $modelName ?? env('GEMINI_MODEL'), 'error' => $e->getMessage()]);

            $isRateLimit = $this->isRateLimitError($e);
            $retryAfter  = $isRateLimit ? $this->parseRetryAfter($e->getMessage()) : null;
            
            $errorText = 'System AI tidak tersedia saat ini. Coba lagi dalam beberapa saat.';
            
            if ($isRateLimit) {
                if (str_contains(strtolower($e->getMessage()), 'limit: 0') || str_contains(strtolower($e->getMessage()), 'quota')) {
                    $errorText = 'API Key Google Workspace Anda tidak valid atau tidak memiliki kuota untuk model ini. Harap buat New Project di Google AI Studio dan Generate API Key baru berjenis "Gemini API".';
                    $retryAfter = null; // Do not trigger a frontend cooldown
                } else {
                    $errorText = 'Model AI sedang sibuk. Tunggu ' . ($retryAfter ?? self::COOLDOWN_SECONDS) . ' detik lagi, Hunter.';
                }
            }

            return response()->json([
                'success'      => false,
                'rate_limited' => $isRateLimit,
                'retry_after'  => $retryAfter,
                'error'        => $errorText,
            ], $isRateLimit ? 429 : 503);
        }

        $aiMessage = AiMessage::create([
            'conversation_id' => $conversation->id,
            'role'            => 'model',
            'content'         => $aiText,
        ]);

        $updateData = [
            'message_count' => ($conversation->message_count ?? 0) + 2,
            'total_tokens'  => ($conversation->total_tokens ?? 0) + $estimatedTokens,
            'updated_at'    => now(),
        ];
        if ($conversation->title === 'New Conversation') {
            $updateData['title'] = mb_substr($request->message, 0, 60);
        }
        $conversation->update($updateData);

        $this->recordUsage($intern->id, $estimatedTokens);
        $updatedUsage = $this->getTodayUsage($intern->id);

        return response()->json([
            'success'            => true,
            'conversation_id'    => $conversation->id,
            'conversation_title' => $conversation->title,
            'message'            => [
                'id'         => $aiMessage->id,
                'role'       => 'model',
                'content'    => $aiText,
                'created_at' => $aiMessage->created_at?->toIso8601String(),
            ],
            'usage' => [
                'used'         => $updatedUsage->request_count,
                'limit'        => self::DAILY_REQUEST_LIMIT,
                'remaining'    => max(0, self::DAILY_REQUEST_LIMIT - $updatedUsage->request_count),
                'tokens_today' => $updatedUsage->tokens_used ?? 0,
            ],
        ]);
    }

    public function newChat()
    {
        $intern = $this->getIntern();
        $conversation = AiConversation::create(['intern_id' => $intern->id, 'title' => 'New Conversation']);
        return response()->json(['success' => true, 'conversation' => ['id' => $conversation->id, 'title' => $conversation->title, 'created_at' => $conversation->created_at->toIso8601String()]]);
    }

    public function getMessages(AiConversation $conversation)
    {
        $intern = $this->getIntern();
        if ($conversation->intern_id !== $intern->id) abort(403);
        $messages = $conversation->messages()->get()->map(fn($msg) => ['id' => $msg->id, 'role' => $msg->role, 'content' => $msg->content, 'created_at' => $msg->created_at?->toIso8601String()]);
        $usage = $this->getTodayUsage($intern->id);
        return response()->json(['success' => true, 'conversation' => ['id' => $conversation->id, 'title' => $conversation->title], 'messages' => $messages, 'usage' => ['used' => $usage->request_count, 'limit' => self::DAILY_REQUEST_LIMIT, 'remaining' => max(0, self::DAILY_REQUEST_LIMIT - $usage->request_count)]]);
    }

    public function deleteConversation(AiConversation $conversation)
    {
        $intern = $this->getIntern();
        if ($conversation->intern_id !== $intern->id) abort(403);
        $conversation->delete();
        return response()->json(['success' => true]);
    }
}
