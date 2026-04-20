<?php

namespace App\Http\Controllers;

use App\Models\Intern;
use App\Models\Regency;
use App\Models\Village;
use App\Models\District;
use App\Models\Province;
use App\Models\PointsLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        $provinces = Province::orderBy('name')->get();
        
        $regencies = $intern->province_id ? Regency::where('province_id', $intern->province_id)->orderBy('name')->get() : [];
        $districts = $intern->regency_id ? District::where('regency_id', $intern->regency_id)->orderBy('name')->get() : [];
        $villages = $intern->district_id ? Village::where('district_id', $intern->district_id)->orderBy('name')->get() : [];

        // XP Calculation - Added photo_path (+1 field, total 14) -> +3 new fields (total 17)
        $fields = [
            'intern_code', 'major', 'study_program',
            'full_name', 'phone_number', 'whatsapp_number', 'date_of_birth', 
            'address', 'province_id', 'regency_id', 'district_id', 'village_id', 
            'rt', 'rw', 'ktp_path', 'instagram_username', 'photo_path'
        ];
        
        $completed = 0;
        foreach($fields as $field) {
            if ($intern->$field) $completed++;
        }
        $progress = ($completed / count($fields)) * 100;

        return view('intern.profile', compact('intern', 'provinces', 'regencies', 'districts', 'villages', 'progress'));
    }

    public function update(Request $request)
    {
        $intern = Intern::where('user_id', Auth::id())->firstOrFail();
        
        // Relaxed validation: only core identity is required for initial sync
        $data = $request->validate([
            'intern_code' => 'nullable|string|max:50',
            'major' => 'nullable|string|max:255',
            'study_program' => 'nullable|string|max:255',
            'full_name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'whatsapp_number' => 'required|string|max:20',
            'date_of_birth' => 'nullable|date_format:Y-m-d',
            'address' => 'nullable|string',
            'province_id' => 'nullable|string',
            'regency_id' => 'nullable|string',
            'district_id' => 'nullable|string',
            'village_id' => 'nullable|string',
            'rt' => 'nullable|string|max:5',
            'rw' => 'nullable|string|max:5',
            'instagram_username' => 'nullable|string|max:255',
            'ktp_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'photo_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048', // Added photo_file
        ]);

        // Security check for photo_file and conversion to WebP
        if ($request->hasFile('photo_file')) {
            $file = $request->file('photo_file');
            
            // Generate filename
            $filename = 'profile_' . $intern->id . '_' . time() . '.webp';
            $path = 'photos/' . $filename;

            // Load original image
            $extension = $file->getClientOriginalExtension();
            $image = null;
            if (in_array(strtolower($extension), ['jpg', 'jpeg'])) {
                $image = imagecreatefromjpeg($file->getRealPath());
            } elseif (strtolower($extension) == 'png') {
                $image = imagecreatefrompng($file->getRealPath());
                // Handle transparency
                imagepalettetotruecolor($image);
                imagealphablending($image, true);
                imagesavealpha($image, true);
            } elseif (strtolower($extension) == 'webp') {
                $image = imagecreatefromwebp($file->getRealPath());
            }

            if ($image) {
                // Compression & Save as WebP
                ob_start();
                imagewebp($image, null, 80); // 80% quality
                $webpContent = ob_get_clean();
                imagedestroy($image);

                // Save to storage
                Storage::disk('public')->put($path, $webpContent);
                $intern->photo_path = $path;
            }
        }

        if ($request->hasFile('ktp_file')) {
            $path = $request->file('ktp_file')->store('documents', 'public');
            $intern->ktp_path = $path;
        }

        $xpGained = 0;
        $rewarded = $intern->xp_rewarded_fields ? json_decode($intern->xp_rewarded_fields, true) : [];

        $fieldsToCheck = [
            'intern_code', 'major', 'study_program',
            'full_name', 'phone_number', 'whatsapp_number', 'date_of_birth', 
            'address', 'province_id', 'regency_id', 'district_id', 'village_id', 
            'rt', 'rw', 'ktp_path', 'instagram_username', 'photo_path'
        ];
        
        foreach ($data as $key => $value) {
            if (!in_array($key, ['ktp_file', 'photo_file'])) {
                $intern->$key = $value;
            }
        }
        
        $intern->save();

        foreach ($fieldsToCheck as $field) {
            if (!empty($intern->$field) && !in_array($field, $rewarded)) {
                $xpGained += 1;
                $rewarded[] = $field;
            }
        }

        if ($xpGained > 0) {
            $intern->xp_rewarded_fields = json_encode($rewarded);
            $intern->save();

            \App\Models\PointsLog::create([
                'intern_id' => $intern->id,
                'source' => 'profile_update',
                'points' => $xpGained,
                'reference_id' => null 
            ]);
        }

        return back()->with('success', "Profil berhasil diperbarui. Mendapatkan +{$xpGained} XP!");
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }

    // Ajax endpoints remain same...
    public function getRegencies($province_id)
    {
        $regencies = Regency::where('province_id', $province_id)->orderBy('name')->get();
        return response()->json($regencies);
    }

    public function getDistricts($regency_id)
    {
        $districts = District::where('regency_id', $regency_id)->orderBy('name')->get();
        if ($districts->isEmpty()) {
            $response = Http::get("https://www.emsifa.com/api-wilayah-indonesia/api/districts/{$regency_id}.json");
            if ($response->successful()) {
                foreach ($response->json() as $d) {
                    District::create(['id' => $d['id'], 'regency_id' => $regency_id, 'name' => $d['name']]);
                }
                $districts = District::where('regency_id', $regency_id)->orderBy('name')->get();
            }
        }
        return response()->json($districts);
    }

    public function getVillages($district_id)
    {
        $villages = Village::where('district_id', $district_id)->orderBy('name')->get();
        if ($villages->isEmpty()) {
            $response = Http::get("https://www.emsifa.com/api-wilayah-indonesia/api/villages/{$district_id}.json");
            if ($response->successful()) {
                foreach ($response->json() as $v) {
                    Village::create(['id' => $v['id'], 'district_id' => $district_id, 'name' => $v['name']]);
                }
                $villages = Village::where('district_id', $district_id)->orderBy('name')->get();
            }
        }
        return response()->json($villages);
    }
}
