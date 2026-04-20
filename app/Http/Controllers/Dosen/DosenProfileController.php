<?php

namespace App\Http\Controllers\Dosen;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DosenProfileController extends Controller
{
    /**
     * Tampilkan halaman profil Dosen.
     */
    public function edit()
    {
        $dosen = Auth::user();
        return view('dosen.profile.index', compact('dosen'));
    }

    /**
     * Update profil Dosen.
     */
    public function update(Request $request)
    {
        $dosen = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users')->ignore($dosen->id),
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $dosen->name = $request->name;
        $dosen->email = $request->email;

        if ($request->filled('password')) {
            $dosen->password = Hash::make($request->password);
        }

        $dosen->save();

        return redirect()->route('dosen.profile.edit')->with('success', 'Profil Dosen berhasil diperbarui.');
    }
}
