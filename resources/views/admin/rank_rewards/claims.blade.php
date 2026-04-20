@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                CLAIM_REGISTRY
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Process tactical reward acquisitions</p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('admin.rank_rewards.index') }}" class="px-4 py-2 bg-white/5 border border-white/10 text-xs font-heading font-bold text-text-dim rounded uppercase tracking-widest hover:text-white transition-all">
                Config_Rewards
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.rank_rewards.claims') }}" method="GET" class="flex gap-4">
            <div class="flex-1">
                <select name="status" onchange="this.form.submit()" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-blue">
                    <option value="">All Statuses</option>
                    <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available (Not Claimed)</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Approval</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Claims Table -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10">
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Operative</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Rank</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Target_Reward</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Transmission_Date</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Status</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($claims as $claim)
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-bold text-white">{{ $claim->intern->user->name }}</span>
                                        <span class="text-[9px] text-text-dim font-mono">{{ $claim->intern->intern_code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 border border-white/10 text-[10px] uppercase font-bold text-white rounded">
                                    {{ $claim->rank_name }}-RANK
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-white">{{ $claim->reward->reward_value }}</span>
                                    <span class="text-[9px] text-text-dim uppercase">{{ $claim->reward->reward_type }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="text-[10px] text-text-dim font-mono">{{ $claim->created_at->format('Y-m-d H:i') }}</span>
                            </td>
                            <td class="p-4">
                                @php
                                    $statusColor = match($claim->status) {
                                        'approved' => 'text-green-400 bg-green-500/10 border-green-500/30',
                                        'pending' => 'text-system-gold bg-system-gold/10 border-system-gold/30',
                                        'available' => 'text-system-blue bg-system-blue/10 border-system-blue/30',
                                        'rejected' => 'text-system-danger bg-system-danger/10 border-system-danger/30',
                                        default => 'text-text-dim bg-white/5 border-white/10',
                                    };
                                @endphp
                                <span class="px-2 py-1 border rounded text-[9px] uppercase font-bold {{ $statusColor }}">
                                    {{ $claim->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                @if($claim->status === 'pending')
                                    <button onclick="openProcessModal('{{ $claim->id }}', '{{ $claim->intern->user->name }}', '{{ $claim->reward->reward_value }}')" 
                                        class="px-3 py-1 bg-system-blue/10 border border-system-blue text-[9px] font-bold text-system-blue uppercase rounded hover:bg-system-blue hover:text-bg-deep transition-all">
                                        Process
                                    </button>
                                @elseif($claim->status === 'approved' || $claim->status === 'rejected')
                                    <span class="text-[9px] text-text-dim italic">PROCESSED</span>
                                @else
                                    <span class="text-[9px] text-text-dim italic">WAITING_FOR_USER</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-sm text-text-dim italic">NO_CLAIM_TRANSMISSIONS_DETECTED</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($claims->hasPages())
            <div class="p-4 border-t border-white/10 bg-white/5">
                {{ $claims->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Process Modal -->
<div id="process-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4 bg-bg-deep/80 backdrop-blur-xl">
    <div class="glass-panel w-full max-w-md p-8 rounded-2xl border border-system-blue/30 shadow-[0_0_50px_rgba(0,0,0,0.5)]">
        <h2 class="text-xl font-heading font-bold text-white uppercase tracking-widest mb-2">Claim_Calibration</h2>
        <p class="text-[9px] text-text-dim uppercase mb-6"><span id="modal-user-name" class="text-white"></span> is requesting <span id="modal-reward-name" class="text-white"></span></p>
        
        <form id="process-form" action="" method="POST" class="space-y-6">
            @csrf
            <div class="space-y-2">
                <label class="text-[10px] uppercase font-bold text-text-dim">Decision_Output</label>
                <select name="status" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue">
                    <option value="approved">Approve & Dispatch</option>
                    <option value="rejected">Reject Transmission</option>
                </select>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] uppercase font-bold text-text-dim">Transmission_Note (Optional)</label>
                <textarea name="admin_note" rows="3" placeholder="Explain your decision..."
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all"></textarea>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('process-modal').classList.add('hidden')" class="flex-1 py-4 bg-white/5 border border-white/10 text-xs font-bold text-white uppercase rounded-xl hover:bg-white/10 transition-all">Abort</button>
                <button type="submit" class="flex-1 py-4 bg-system-blue text-xs font-bold text-white uppercase rounded-xl hover:shadow-[0_0_20px_#00A8FF] transition-all">Process_Claim</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openProcessModal(id, userName, rewardName) {
        document.getElementById('modal-user-name').innerText = userName;
        document.getElementById('modal-reward-name').innerText = rewardName;
        document.getElementById('process-form').action = "/admin/rank-rewards/claims/" + id + "/process";
        document.getElementById('process-modal').classList.remove('hidden');
    }
</script>
@endsection
