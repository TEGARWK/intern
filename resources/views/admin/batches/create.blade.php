@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto space-y-6 animate-system-boot">
    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.batches.index') }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">INITIALIZE_SECTOR</h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Establishing new intern cohort</p>
        </div>
    </div>

    <div class="glass-panel p-8 rounded-2xl relative overflow-hidden">
        <form action="{{ route('admin.batches.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Sector_Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. BATCH-2024-ALPHA"
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-secondary outline-none transition-all">
                @error('name') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-xs font-bold text-text-dim uppercase tracking-widest">Operational_Year</label>
                <input type="number" name="year" value="{{ old('year', date('Y')) }}" required placeholder="e.g. 2024"
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-secondary outline-none transition-all">
                @error('year') <p class="text-[10px] text-system-danger uppercase mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="p-4 bg-white/5 rounded-xl border border-white/10 flex items-center justify-between">
                <div>
                    <span class="block text-xs font-bold text-white uppercase tracking-widest">Operational_Status</span>
                    <span class="text-[10px] text-text-dim uppercase">Enable recruitment for this batch</span>
                </div>
                <select name="is_active" class="bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none">
                    <option value="1">ACTIVE</option>
                    <option value="0">INACTIVE</option>
                </select>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-secondary text-sm font-heading font-bold text-white uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#9D00FF] transition-all">
                    CONFIRM_INITIALIZATION
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
