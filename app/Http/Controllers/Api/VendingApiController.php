<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Intern;
use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VendingApiController extends Controller
{
    /**
     * Health check — no auth required.
     */
    public function health(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'status'  => 'online',
            'service' => 'Dagang Creative Vending API',
            'version' => 'v1',
            'time'    => now()->toIso8601String(),
        ]);
    }

    /**
     * Get intern profile by intern_code or qr_code.
     */
    public function getIntern(string $code): JsonResponse
    {
        $intern = Intern::where('intern_code', $code)
            ->orWhere('qr_code', $code)
            ->with(['user:id,name,email', 'batch:id,name'])
            ->first();

        if (!$intern) {
            return response()->json([
                'success' => false,
                'error'   => 'Intern not found.',
            ], 404);
        }

        if ($intern->status !== 'active') {
            return response()->json([
                'success' => false,
                'error'   => 'Intern is not active (status: ' . $intern->status . ').',
            ], 403);
        }

        $personalWallet = $intern->wallets()->where('type', 'personal')->first();
        $farewellWallet = $intern->wallets()->where('type', 'farewell')->first();
        $totalXp = $intern->pointsLogs()->sum('points');

        return response()->json([
            'success' => true,
            'data'    => [
                'intern_id'   => $intern->id,
                'intern_code' => $intern->intern_code,
                'qr_code'     => $intern->qr_code,
                'full_name'   => $intern->full_name ?? $intern->user->name ?? '-',
                'photo_url'   => $intern->photo_path ? asset('storage/' . $intern->photo_path) : null,
                'batch'       => $intern->batch->name ?? '-',
                'rank'        => $intern->rank,
                'total_xp'    => (int) $totalXp,
                'status'      => $intern->status,
                'wallet'      => [
                    'personal_balance' => (float) ($personalWallet->balance ?? 0),
                    'farewell_balance' => (float) ($farewellWallet->balance ?? 0),
                ],
            ],
        ]);
    }

    /**
     * Get detailed wallet info.
     */
    public function getWallet(string $code): JsonResponse
    {
        $intern = $this->findIntern($code);
        if (!$intern) {
            return $this->notFound();
        }

        $wallets = $intern->wallets->map(fn($w) => [
            'id'      => $w->id,
            'type'    => $w->type,
            'balance' => (float) $w->balance,
        ]);

        return response()->json([
            'success' => true,
            'data'    => [
                'intern_code' => $intern->intern_code,
                'full_name'   => $intern->full_name ?? $intern->user->name ?? '-',
                'wallets'     => $wallets,
            ],
        ]);
    }

    /**
     * Process a vending machine purchase — deduct from personal wallet.
     */
    public function purchase(Request $request, string $code): JsonResponse
    {
        $request->validate([
            'amount'     => 'required|numeric|min:100',
            'item_name'  => 'required|string|max:255',
            'machine_id' => 'nullable|string|max:50',
        ]);

        $intern = $this->findIntern($code);
        if (!$intern) {
            return $this->notFound();
        }

        if ($intern->status !== 'active') {
            return response()->json([
                'success' => false,
                'error'   => 'Intern is not active.',
            ], 403);
        }

        $wallet = $intern->wallets()->where('type', 'personal')->first();

        if (!$wallet) {
            return response()->json([
                'success' => false,
                'error'   => 'Personal wallet not found for this intern.',
            ], 404);
        }

        $amount = (float) $request->amount;

        if ($wallet->balance < $amount) {
            return response()->json([
                'success' => false,
                'error'   => 'Insufficient balance.',
                'data'    => [
                    'current_balance' => (float) $wallet->balance,
                    'required'        => $amount,
                    'shortfall'       => round($amount - $wallet->balance, 2),
                ],
            ], 400);
        }

        try {
            DB::beginTransaction();

            $wallet->decrement('balance', $amount);

            $transaction = WalletTransaction::create([
                'wallet_id'    => $wallet->id,
                'source'       => 'vending',
                'reference_id' => $request->machine_id ?? 'VM-UNKNOWN',
                'amount'       => $amount,
                'direction'    => 'out',
                'description'  => 'Vending purchase: ' . $request->item_name,
            ]);

            DB::commit();

            Log::info('Vending purchase successful', [
                'intern_code' => $code,
                'amount'      => $amount,
                'item'        => $request->item_name,
                'machine_id'  => $request->machine_id,
                'tx_id'       => $transaction->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Purchase successful.',
                'data'    => [
                    'transaction_id'  => $transaction->id,
                    'amount_charged'  => $amount,
                    'item_name'       => $request->item_name,
                    'remaining_balance' => (float) $wallet->fresh()->balance,
                    'timestamp'       => $transaction->created_at->toIso8601String(),
                ],
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Vending purchase failed', [
                'intern_code' => $code,
                'error'       => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'error'   => 'Transaction failed. Please try again.',
            ], 500);
        }
    }

    /**
     * Get recent vending transactions for an intern.
     */
    public function transactions(string $code): JsonResponse
    {
        $intern = $this->findIntern($code);
        if (!$intern) {
            return $this->notFound();
        }

        $wallet = $intern->wallets()->where('type', 'personal')->first();

        if (!$wallet) {
            return response()->json([
                'success' => true,
                'data'    => ['transactions' => []],
            ]);
        }

        $transactions = $wallet->transactions()
            ->where('source', 'vending')
            ->orderByDesc('created_at')
            ->limit(20)
            ->get()
            ->map(fn($tx) => [
                'id'          => $tx->id,
                'amount'      => (float) $tx->amount,
                'direction'   => $tx->direction,
                'item'        => str_replace('Vending purchase: ', '', $tx->description),
                'machine_id'  => $tx->reference_id,
                'timestamp'   => $tx->created_at->toIso8601String(),
            ]);

        return response()->json([
            'success' => true,
            'data'    => [
                'intern_code'     => $intern->intern_code,
                'current_balance' => (float) $wallet->balance,
                'transactions'    => $transactions,
            ],
        ]);
    }

    // ── Helpers ──────────────────────────────────

    private function findIntern(string $code): ?Intern
    {
        return Intern::where('intern_code', $code)
            ->orWhere('qr_code', $code)
            ->with(['user:id,name,email', 'batch:id,name', 'wallets'])
            ->first();
    }

    private function notFound(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error'   => 'Intern not found.',
        ], 404);
    }
}
