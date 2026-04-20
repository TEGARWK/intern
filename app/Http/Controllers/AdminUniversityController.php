<?php

namespace App\Http\Controllers;

use App\Models\University;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class AdminUniversityController extends Controller
{
    private const TYPES = [
        'universitas'   => 'Universitas',
        'institut'      => 'Institut',
        'sekolah tinggi'=> 'Sekolah Tinggi',
        'politeknik'    => 'Politeknik',
        'akademi'       => 'Akademi',
        'sma'           => 'SMA',
        'smk'           => 'SMK',
        'smp'           => 'SMP',
        'lainnya'       => 'Lainnya',
    ];

    public function index(Request $request)
    {
        $query = University::withCount('interns')->orderBy('name');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $universities = $query->paginate(20)->withQueryString();
        $types = self::TYPES;

        return view('admin.universities.index', compact('universities', 'types'));
    }

    public function create()
    {
        $types = self::TYPES;
        return view('admin.universities.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'type'    => 'required|in:' . implode(',', array_keys(self::TYPES)),
            'city'    => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
        ]);

        $university = University::create($request->only('name', 'type', 'city', 'address'));

        Log::info('UNIVERSITY_CREATED', ['id' => $university->id, 'name' => $university->name]);

        return redirect()->route('admin.universities.index')
            ->with('success', 'Institusi "' . $university->name . '" berhasil ditambahkan.');
    }

    public function edit(University $university)
    {
        $types = self::TYPES;
        return view('admin.universities.edit', compact('university', 'types'));
    }

    public function update(Request $request, University $university)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'type'    => 'required|in:' . implode(',', array_keys(self::TYPES)),
            'city'    => 'nullable|string|max:100',
            'address' => 'nullable|string|max:500',
        ]);

        $university->update($request->only('name', 'type', 'city', 'address'));

        Log::info('UNIVERSITY_UPDATED', ['id' => $university->id, 'name' => $university->name]);

        return redirect()->route('admin.universities.index')
            ->with('success', 'Data "' . $university->name . '" berhasil diperbarui.');
    }

    public function destroy(University $university)
    {
        $internCount = $university->interns()->count();

        if ($internCount > 0) {
            return back()->with('error', 'Tidak bisa menghapus institusi yang masih memiliki ' . $internCount . ' intern terdaftar.');
        }

        $name = $university->name;
        $university->delete();

        Log::info('UNIVERSITY_DELETED', ['name' => $name]);

        return redirect()->route('admin.universities.index')
            ->with('success', 'Institusi "' . $name . '" berhasil dihapus.');
    }
}
