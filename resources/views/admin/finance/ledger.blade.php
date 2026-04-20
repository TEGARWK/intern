@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold shadow-[0_0_15px_#FFD700]"></span>
                CENTRAL_LEDGER
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Digital Asset Audit // Sector Transactions</p>
        </div>
        
        <button onclick="document.getElementById('adjustment-modal').classList.remove('hidden')" class="px-4 py-2 bg-system-gold text-xs font-heading font-bold text-bg-deep rounded uppercase tracking-widest hover:shadow-[0_0_15px_#FFD700] transition-all">
            Manual_Adjustment
        </button>
    </div>

    <!-- Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.finance.ledger') }}" method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <select name="intern_id" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-gold">
                    <option value="">All Operatives</option>
                    @foreach($interns as $intern)
                        <option value="{{ $intern->id }}" {{ request('intern_id') == $intern->id ? 'selected' : '' }}>{{ $intern->user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-48">
                <select name="type" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-gold">
                    <option value="">All Wallet Types</option>
                    <option value="personal" {{ request('type') == 'personal' ? 'selected' : '' }}>Personal</option>
                    <option value="farewell" {{ request('type') == 'farewell' ? 'selected' : '' }}>Farewell</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-[10px] font-bold text-white uppercase hover:bg-white/10 transition-all">
                Search_Ledger
            </button>
        </form>
    </div>

    <!-- Ledger Table -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10">
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Timestamp</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Operative</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Wallet</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Source</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Credit/Debit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($transactions as $tx)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="p-4">
                                <span class="text-xs font-mono text-white">{{ $tx->created_at->format('H:i:s') }}</span>
                                <span class="block text-[8px] text-text-dim uppercase">{{ $tx->created_at->format('d M Y') }}</span>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-white">{{ $tx->wallet->intern->user->name }}</span>
                                    <span class="text-[9px] text-text-dim font-mono tracking-tighter">{{ $tx->wallet->intern->intern_code }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[8px] font-bold border uppercase
                                    {{ $tx->wallet->type === 'personal' ? 'bg-system-blue/10 text-system-blue border-system-blue/30' : 'bg-secondary/10 text-secondary border-secondary/30' }}">
                                    {{ $tx->wallet->type }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-[10px] text-white font-bold uppercase">{{ str_replace('_', ' ', $tx->source) }}</span>
                                    <span class="text-[8px] text-text-dim italic truncate max-w-[200px]">{{ $tx->description }}</span>
                                </div>
                            </td>
                            <td class="p-4 text-right">
                                <span class="text-sm font-bold {{ $tx->direction === 'credit' ? 'text-green-500' : 'text-system-danger' }}">
                                    {{ $tx->direction === 'credit' ? '+' : '-' }} {{ number_format($tx->amount, 0, ',', '.') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-sm text-text-dim italic">NO_FINANCIAL_TRANSMISSIONS_RECORDED</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($transactions->hasPages())
            <div class="p-4 border-t border-white/10 bg-white/5">
                {{ $transactions->links() }}
            </div>
        @endif
    </div>

    <!-- Manual Adjustment Modal -->
    <div id="adjustment-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4 bg-bg-deep/80 backdrop-blur-md">
        <div class="glass-panel w-full max-w-lg p-8 rounded-2xl border border-system-gold/30">
            <h2 class="text-xl font-heading font-bold text-white uppercase tracking-widest mb-6">Asset_Adjustment_Protocol</h2>
            
            <form action="{{ route('admin.finance.adjust') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim">Target_Operative</label>
                    <select name="intern_id" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-gold">
                        @foreach($interns as $intern)
                            <option value="{{ $intern->id }}">{{ $intern->user->name }} ({{ $intern->intern_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-bold text-text-dim">Wallet_Sector</label>
                        <select name="type" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-gold text-white">
                            <option value="personal">PERSONAL</option>
                            <option value="farewell">FAREWELL</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] uppercase font-bold text-text-dim">Transmission</label>
                        <select name="direction" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-gold text-white">
                            <option value="credit">CREDIT (+)</option>
                            <option value="debit">DEBIT (-)</option>
                        </select>
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim">Amount (Rp)</label>
                    <input type="number" name="amount" required step="1"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim">Adjustment_Reason</label>
                    <input type="text" name="description" required placeholder="e.g. PERFORMANCE_BONUS"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="document.getElementById('adjustment-modal').classList.add('hidden')" class="flex-1 py-4 bg-white/5 border border-white/10 text-xs font-bold text-white uppercase rounded-xl hover:bg-white/10">Abort</button>
                    <button type="submit" class="flex-1 py-4 bg-system-gold text-xs font-bold text-bg-deep uppercase rounded-xl hover:shadow-[0_0_20px_#FFD700]">Execute</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
