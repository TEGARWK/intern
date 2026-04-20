@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-secondary shadow-[0_0_15px_#9D00FF]"></span>
                FAREWELL_POOL
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Accumulated Operative Wealth // Sector-Wide Reserve</p>
        </div>
        
        <div class="flex items-center gap-4 bg-secondary/5 border border-secondary/20 px-6 py-3 rounded-2xl">
             <div class="text-right">
                 <span class="block text-[8px] text-secondary font-bold uppercase tracking-widest">Total_Reserves</span>
                 <span class="text-xl font-heading font-bold text-white">Rp {{ number_format($totalPool, 0, ',', '.') }}</span>
             </div>
             <div class="w-10 h-10 bg-secondary/20 rounded-full flex items-center justify-center text-secondary">
                 <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
             </div>
        </div>
    </div>

    <!-- Savings Ranking -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($savings as $index => $wallet)
            <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group hover:border-secondary transition-all">
                @if($index < 3)
                    <div class="absolute -top-2 -right-2 w-16 h-16 bg-secondary/10 rounded-full flex items-center justify-center text-secondary/20 font-heading font-bold text-4xl">
                        #{{ $index + 1 }}
                    </div>
                @endif
                
                <div class="flex items-center gap-4 mb-6">
                    <div class="w-12 h-12 rounded-xl bg-bg-deep border border-white/10 flex items-center justify-center font-bold text-lg text-white/20 overflow-hidden">
                        @if($wallet->intern->photo_path)
                            <img src="{{ asset('storage/'.$wallet->intern->photo_path) }}" class="w-full h-full object-cover">
                        @else
                            {{ substr($wallet->intern->user->name, 0, 1) }}
                        @endif
                    </div>
                    <div>
                        <h3 class="text-sm font-bold text-white leading-tight uppercase">{{ $wallet->intern->user->name }}</h3>
                        <span class="text-[9px] text-text-dim font-mono tracking-tighter">{{ $wallet->intern->intern_code }}</span>
                    </div>
                </div>

                <div class="space-y-1 mb-6">
                    <span class="text-[9px] text-text-dim uppercase font-bold tracking-widest">Accumulated_Reserve</span>
                    <div class="text-2xl font-heading font-bold text-secondary group-hover:text-glow-purple transition-all duration-500">
                        Rp {{ number_format($wallet->balance, 0, ',', '.') }}
                    </div>
                </div>

                <div class="flex items-center justify-between border-t border-white/5 pt-4">
                    <div class="flex flex-col">
                        <span class="text-[8px] text-text-dim uppercase font-bold">Sector</span>
                        <span class="text-xs text-white/50 uppercase">{{ $wallet->intern->batch->name }}</span>
                    </div>
                    <a href="{{ route('admin.finance.ledger', ['intern_id' => $wallet->intern_id, 'type' => 'farewell']) }}" class="text-[9px] font-bold text-secondary hover:underline uppercase">View_History</a>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
