@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-system-boot">

    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.universities.index') }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">REGISTER_INSTITUTION</h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Integrating new educational sector into the system</p>
        </div>
    </div>

    <div class="glass-panel p-8 rounded-2xl">
        <form action="{{ route('admin.universities.store') }}" method="POST" class="space-y-5">
            @csrf

            {{-- Nama --}}
            <div>
                <label class="block text-xs font-heading font-bold text-text-dim uppercase tracking-widest mb-2">
                    Nama Institusi <span class="text-system-danger">*</span>
                </label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       placeholder="Contoh: Universitas Brawijaya"
                       class="w-full bg-bg-deep/50 border @error('name') border-system-danger/50 @else border-white/10 @enderror rounded-lg px-4 py-3 text-white text-sm placeholder-text-dim/50 focus:outline-none focus:border-system-blue/50 focus:ring-1 focus:ring-system-blue/50 transition-all">
                @error('name')
                    <p class="text-system-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tipe & Kota --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-heading font-bold text-text-dim uppercase tracking-widest mb-2">
                        Tipe <span class="text-system-danger">*</span>
                    </label>
                    <select name="type" required
                            class="w-full bg-bg-deep/50 border @error('type') border-system-danger/50 @else border-white/10 @enderror rounded-lg px-4 py-3 text-white text-sm focus:outline-none focus:border-system-blue/50 focus:ring-1 focus:ring-system-blue/50 transition-all cursor-pointer appearance-none">
                        @foreach($types as $key => $label)
                            <option value="{{ $key }}" class="bg-bg-deep text-white" @selected(old('type') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')
                        <p class="text-system-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-xs font-heading font-bold text-text-dim uppercase tracking-widest mb-2">Kota</label>
                    <input type="text" name="city" value="{{ old('city') }}"
                           placeholder="Contoh: Malang"
                           class="w-full bg-bg-deep/50 border border-white/10 rounded-lg px-4 py-3 text-white text-sm placeholder-text-dim/50 focus:outline-none focus:border-system-blue/50 focus:ring-1 focus:ring-system-blue/50 transition-all">
                </div>
            </div>

            {{-- Alamat --}}
            <div>
                <label class="block text-xs font-heading font-bold text-text-dim uppercase tracking-widest mb-2">Alamat Lengkap</label>
                <textarea name="address" rows="3" placeholder="Alamat lengkap institusi (opsional).."
                          class="w-full bg-bg-deep/50 border border-white/10 rounded-lg px-4 py-3 text-white text-sm placeholder-text-dim/50 focus:outline-none focus:border-system-blue/50 focus:ring-1 focus:ring-system-blue/50 transition-all resize-none">{{ old('address') }}</textarea>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-system-gold text-sm font-heading font-bold text-bg-deep uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#FFD700] transition-all">
                    Finalize_Registration
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
