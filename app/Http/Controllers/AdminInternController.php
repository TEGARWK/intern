<?php

namespace App\Http\Controllers;

use App\Models\Intern;
use App\Models\Batch;
use App\Models\User;
use App\Models\University;
use App\Traits\RecordsActivity;
use App\Mail\InternWelcomeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminInternController extends Controller
{
    use RecordsActivity;

    public function index(Request $request)
    {
        $query = Intern::with(['user', 'batch'])
            ->withSum('pointsLogs as total_points', 'points');

        if ($request->filled('batch_id')) {
            $query->where('batch_id', $request->batch_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('full_name', 'like', '%' . $request->search . '%')
                  ->orWhere('intern_code', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function($qu) use ($request) {
                      $qu->where('name', 'like', '%' . $request->search . '%')
                        ->orWhere('email', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $interns = $query->paginate(20);
        $batches = Batch::all();

        return view('admin.interns.index', compact('interns', 'batches'));
    }

    public function create()
    {
        $batches      = Batch::where('is_active', true)->get();
        $universities = University::orderBy('name')->get();
        return view('admin.interns.create', compact('batches', 'universities'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:6',
            'batch_id'      => 'required|exists:batches,id',
            'full_name'     => 'required|string|max:255',
            'university_id' => 'required|exists:universities,id',
            'major'         => 'nullable|string|max:255',
            'study_program' => 'nullable|string|max:255',
            'send_email'    => 'nullable|boolean',
        ]);

        $batch = Batch::find($request->batch_id);
        $internCode = $this->generateInternCode($batch);
        $plainPassword = $request->password;

        // Create user account
        $user = User::create([
            'name' => $request->full_name,
            'email' => $request->email,
            'password' => bcrypt($plainPassword),
            'role' => 'intern',
            'is_active' => true,
        ]);

        // Generate QR Code
        $qrCode = 'QR-' . $internCode . '-' . Str::random(6);

        // Tentukan school_name: dari universitas terpilih
        $universityId  = $request->university_id;
        $university = University::findOrFail($universityId);
        $schoolName = $university->name;

        // Create intern profile
        $intern = Intern::create([
            'user_id'       => $user->id,
            'batch_id'      => $request->batch_id,
            'intern_code'   => $internCode,
            'qr_code'       => $qrCode,
            'full_name'     => $request->full_name,
            'school_name'   => $schoolName,
            'university_id' => $universityId,
            'major'         => $request->major,
            'study_program' => $request->study_program,
            'status'        => 'active',
            'joined_at'     => now(),
        ]);

        // Load batch relationship for email
        $intern->load('batch');

        // Send welcome email only if checkbox is checked
        $emailSent = false;
        if ($request->has('send_email')) {
            try {
                Mail::to($user->email)->send(new InternWelcomeMail($intern, $user, $plainPassword));
                $emailSent = true;
            } catch (\Exception $e) {
                $emailSent = false;
            }
        }

        $this->audit('INTERN_CREATED', $intern, [
            'code' => $intern->intern_code,
            'batch' => $batch->name,
            'email' => $user->email,
            'email_sent' => $emailSent,
        ]);

        $message = "Operative {$intern->intern_code} registered successfully.";
        if ($emailSent) {
            $message .= " Welcome email sent to {$user->email}";
        } else {
            $message .= " (Email not sent - check SMTP config)";
        }

        return redirect()->route('admin.interns.index')->with('success', $message);
    }

    public function show(Intern $intern)
    {
        $intern->load(['user', 'batch', 'pointsLogs', 'missionMembers.mission', 'wallets']);
        return view('admin.interns.show', compact('intern'));
    }

    public function edit(Intern $intern)
    {
        $batches      = Batch::all();
        $universities = University::orderBy('name')->get();
        return view('admin.interns.edit', compact('intern', 'batches', 'universities'));
    }

    public function update(Request $request, Intern $intern)
    {
        $request->validate([
            'full_name'     => 'required|string|max:255',
            'university_id' => 'required|exists:universities,id',
            'major'         => 'nullable|string|max:255',
            'study_program' => 'nullable|string|max:255',
            'batch_id'      => 'required|exists:batches,id',
            'status'        => 'required|in:active,inactive,graduated',
            'special_rank'  => 'nullable|in:S,A,B,C,D,E',
            'phone_number'     => 'nullable|string|max:20',
            'whatsapp_number'  => 'nullable|string|max:20',
            'instagram_username' => 'nullable|string|max:100',
            'date_of_birth'    => 'nullable|date',
            'address'          => 'nullable|string|max:500',
            'rt'               => 'nullable|string|max:5',
            'rw'               => 'nullable|string|max:5',
            'photo'            => 'nullable|image|max:2048',
            'intern_code'      => 'required|string|max:50',
            'qr_code'          => 'required|string|max:100',
            'joined_at'        => 'nullable|date',
        ]);

        $data = $request->only([
            'full_name', 
            'school_name',
            'university_id',
            'major',
            'study_program',
            'batch_id', 
            'status', 
            'special_rank',
            'phone_number',
            'whatsapp_number',
            'instagram_username',
            'date_of_birth',
            'address',
            'rt',
            'rw',
            'intern_code',
            'qr_code',
            'joined_at',
        ]);

        // Jika university dipilih, auto-sync school_name dari nama universitas
        if (!empty($data['university_id'])) {
            $university = University::find($data['university_id']);
            if ($university) {
                $data['school_name'] = $university->name;
            }
        }
        // Jika university dikosongkan, set null
        if (empty($data['university_id'])) {
            $data['university_id'] = null;
        }

        // Handle empty special_rank
        if (empty($data['special_rank'])) {
            $data['special_rank'] = null;
        }

        // Handle photo upload with WebP conversion
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($intern->photo_path) {
                Storage::disk('public')->delete($intern->photo_path);
            }
            
            $uploadedFile = $request->file('photo');
            $filename = 'intern-photos/' . $intern->intern_code . '-' . time() . '.webp';
            
            // Create image from uploaded file
            $sourceImage = null;
            $mimeType = $uploadedFile->getMimeType();
            
            switch ($mimeType) {
                case 'image/jpeg':
                case 'image/jpg':
                    $sourceImage = imagecreatefromjpeg($uploadedFile->getPathname());
                    break;
                case 'image/png':
                    $sourceImage = imagecreatefrompng($uploadedFile->getPathname());
                    break;
                case 'image/gif':
                    $sourceImage = imagecreatefromgif($uploadedFile->getPathname());
                    break;
                case 'image/webp':
                    $sourceImage = imagecreatefromwebp($uploadedFile->getPathname());
                    break;
            }
            
            if ($sourceImage) {
                // Resize if too large (max 500px)
                $width = imagesx($sourceImage);
                $height = imagesy($sourceImage);
                $maxSize = 500;
                
                if ($width > $maxSize || $height > $maxSize) {
                    $ratio = min($maxSize / $width, $maxSize / $height);
                    $newWidth = (int) ($width * $ratio);
                    $newHeight = (int) ($height * $ratio);
                    
                    $resizedImage = imagecreatetruecolor($newWidth, $newHeight);
                    imagealphablending($resizedImage, false);
                    imagesavealpha($resizedImage, true);
                    imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagedestroy($sourceImage);
                    $sourceImage = $resizedImage;
                }
                
                // Save as WebP with 80% quality
                $storagePath = Storage::disk('public')->path($filename);
                
                // Ensure directory exists
                $dir = dirname($storagePath);
                if (!file_exists($dir)) {
                    mkdir($dir, 0755, true);
                }
                
                imagewebp($sourceImage, $storagePath, 80);
                imagedestroy($sourceImage);
                
                $data['photo_path'] = $filename;
            } else {
                // Fallback: just store as-is
                $data['photo_path'] = $uploadedFile->store('intern-photos', 'public');
            }
        }

        // Update user name if changed
        if ($intern->user && $intern->full_name !== $request->full_name) {
            $intern->user->update(['name' => $request->full_name]);
        }

        $oldData = $intern->only(['status', 'special_rank', 'batch_id']);
        $intern->update($data);

        $this->audit('INTERN_UPDATED', $intern, [
            'old' => $oldData,
            'new' => $intern->only(['status', 'special_rank', 'batch_id']),
        ]);

        return redirect()->route('admin.interns.show', $intern->id)->with('success', 'Operative profile updated successfully.');
    }

    public function migrateToAlumni(Intern $intern)
    {
        $intern->update(['status' => 'alumni']);
        
        $this->audit('INTERN_MIGRATED_TO_ALUMNI', $intern);

        return back()->with('success', 'Operative status migrated to ALUMNI.');
    }

    public function resetQr(Intern $intern)
    {
        // Actually the QR is based on the intern_code which is fixed.
        // But we could regenerate the code if needed. For now, let's just log it.
        $this->audit('INTERN_QR_RESET', $intern);
        return back()->with('info', 'QR Verification reset logged.');
    }

    public function downloadIdCard(Intern $intern)
    {
        $qrCodeSvg = QrCode::format('svg')->size(300)->generate($intern->qr_code);
        
        return response($qrCodeSvg)
            ->header('Content-Type', 'image/svg+xml')
            ->header('Content-Disposition', 'attachment; filename="QR_' . $intern->intern_code . '.svg"');
    }

    public function destroy(Intern $intern)
    {
        $internCode = $intern->intern_code;
        $user = $intern->user;
        
        // Delete photo if exists
        if ($intern->photo_path) {
            Storage::disk('public')->delete($intern->photo_path);
        }
        
        // Delete the intern profile
        $intern->delete();
        
        // Delete associated user account
        if ($user) {
            $user->delete();
        }
        
        $this->audit('INTERN_DELETED', null, ['intern_code' => $internCode]);
        
        return redirect()->route('admin.interns.index')->with('success', "Operative {$internCode} has been permanently deleted.");
    }

    private function generateInternCode(Batch $batch)
    {
        $year = now()->year;
        $count = Intern::where('batch_id', $batch->id)->count() + 1;
        return "DAGANG-{$year}-" . str_pad($batch->id, 2, '0', STR_PAD_LEFT) . "-" . str_pad($count, 3, '0', STR_PAD_LEFT);
    }
}
