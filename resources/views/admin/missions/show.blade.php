@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.missions.index') }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">MISSION_HUB</h1>
            <p class="text-[10px] text-text-dim font-heading uppercase tracking-widest mt-1">Live Feed // {{ $mission->title }}</p>
        </div>
        <div class="flex gap-2">
            <button onclick="openAssignModal()" class="px-4 py-2 bg-system-blue/10 border border-system-blue/30 text-xs font-bold text-system-blue rounded hover:bg-system-blue hover:text-white transition-all uppercase">
                Assign Operative
            </button>
            <a href="{{ route('admin.missions.edit', $mission->id) }}" class="px-4 py-2 bg-white/5 border border-white/10 text-xs font-bold text-white rounded hover:bg-white/10 transition-all uppercase">Edit_Directive</a>
            <form action="{{ route('admin.missions.destroy', $mission->id) }}" method="POST" onsubmit="return confirm('// WARNING //\n\nDeleting this directive will purge all associated records.\n\nAre you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-system-danger/10 border border-system-danger/30 text-xs font-bold text-system-danger rounded hover:bg-system-danger hover:text-white transition-all uppercase">
                    Delete
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Mission Specs -->
        <div class="lg:col-span-1 space-y-6">
            <div class="glass-panel p-6 rounded-2xl border-t-4 border-t-system-blue">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-4xl font-heading font-bold text-white">{{ $mission->rank }}</span>
                    <div class="flex flex-col items-end">
                        <span class="px-2 py-0.5 bg-system-blue/10 text-system-blue text-[8px] font-bold rounded border border-system-blue/30 uppercase mb-1">{{ $mission->priority }} PRIORITY</span>
                        <span class="text-[8px] text-text-dim uppercase">{{ $mission->visibility }}</span>
                    </div>
                </div>
                <h2 class="text-sm font-bold text-white mb-2 uppercase">{{ $mission->title }}</h2>
                <p class="text-[10px] text-text-dim leading-relaxed mb-6">{{ $mission->description }}</p>
                
                <div class="space-y-4 pt-4 border-t border-white/5">
                    @if($mission->reward_type !== 'xp')
                    <div class="flex justify-between">
                        <span class="text-[10px] text-text-dim uppercase">Reward</span>
                        <span class="text-xs font-bold text-system-gold">Rp {{ number_format($mission->total_reward, 0, ',', '.') }}</span>
                    </div>
                    @if($mission->farewell_percentage > 0)
                    <div class="flex justify-between">
                        <span class="text-[10px] text-text-dim uppercase">Farewell Tax</span>
                        <span class="text-xs font-bold text-system-danger">{{ $mission->farewell_percentage + 0 }}%</span>
                    </div>
                    @endif
                    @endif
                    @if($mission->reward_type !== 'money')
                    <div class="flex justify-between">
                        <span class="text-[10px] text-text-dim uppercase">XP</span>
                        <span class="text-xs font-bold text-white">{{ number_format($mission->xp_reward) }} XP</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Milestones -->
            <div class="glass-panel p-6 rounded-2xl">
                <h3 class="text-[10px] font-bold text-white uppercase tracking-widest mb-4">Mission_Stages</h3>
                <div class="space-y-3">
                    @forelse($mission->milestones as $milestone)
                        <div class="flex items-start gap-3 p-3 bg-white/5 rounded border border-white/10">
                            <div class="mt-1 w-2 h-2 rounded-full {{ $milestone->status === 'done' ? 'bg-green-500' : 'bg-system-blue animate-pulse' }}"></div>
                            <div>
                                <h4 class="text-xs font-bold text-white uppercase">{{ $milestone->title }}</h4>
                                <span class="text-[9px] text-text-dim uppercase tracking-wider">{{ str_replace('_', ' ', $milestone->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-[10px] text-text-dim italic">No specific milestones defined.</p>
                    @endforelse
                </div>
            </div>

            <div class="glass-panel p-6 rounded-2xl">
                <h3 class="text-[10px] font-bold text-white uppercase tracking-widest mb-4">Transmission_Stats</h3>
                <div class="space-y-4">
                    <div class="text-center p-4 bg-bg-deep rounded-xl border border-white/5">
                         <span class="block text-2xl font-heading font-bold text-white">{{ $mission->members->count() }}</span>
                         <span class="text-[8px] text-text-dim uppercase">Total_Accepted</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center p-3 bg-green-500/10 rounded-xl border border-green-500/20">
                             <span class="block text-lg font-bold text-green-500">{{ $mission->members->where('status', 'approved')->count() }}</span>
                             <span class="text-[8px] text-text-dim uppercase">Cleared</span>
                        </div>
                        <div class="text-center p-3 bg-system-gold/10 rounded-xl border border-system-gold/20">
                             <span class="block text-lg font-bold text-system-gold">{{ $mission->members->where('status', 'pending')->count() }}</span>
                             <span class="text-[8px] text-text-dim uppercase">Pending</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Column -->
        <div class="lg:col-span-3 space-y-6">
            
            <!-- Operative Ledger -->
            <div class="glass-panel rounded-2xl overflow-hidden">
                <div class="p-4 border-b border-white/10 bg-white/5 flex justify-between items-center">
                    <h3 class="text-[10px] font-bold text-white uppercase tracking-widest">Operative_Ledger</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-white/5 border-b border-white/10">
                                <th class="p-4 text-[9px] uppercase font-bold text-text-dim tracking-widest">Hunter</th>
                                <th class="p-4 text-[9px] uppercase font-bold text-text-dim tracking-widest">Status</th>
                                <th class="p-4 text-[9px] uppercase font-bold text-text-dim tracking-widest text-center">Contribution</th>
                                <th class="p-4 text-[9px] uppercase font-bold text-text-dim tracking-widest">Enlisted_At</th>
                                <th class="p-4 text-[9px] uppercase font-bold text-text-dim tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @php $totalContribution = 0; @endphp
                            @forelse($mission->members as $member)
                                @php $totalContribution += $member->contribution_percentage; @endphp
                                <tr class="hover:bg-white/5 transition-colors group">
                                    <td class="p-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded border border-white/10 bg-bg-deep flex items-center justify-center font-bold text-[10px] text-white/20">
                                                @if($member->intern->photo_path)
                                                    <img src="{{ asset('storage/'.$member->intern->photo_path) }}" class="w-full h-full object-cover rounded">
                                                @else
                                                    ?
                                                @endif
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-xs font-bold text-white">{{ $member->intern->full_name }}</span>
                                                <span class="text-[8px] text-text-dim font-mono">{{ $member->intern->intern_code }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-4">
                                        <span class="px-2 py-0.5 rounded text-[8px] font-bold border
                                            {{ $member->status === 'approved' ? 'bg-green-500/10 text-green-500 border-green-500/30' : 
                                               ($member->status === 'pending' ? 'bg-system-gold/10 text-system-gold border-system-gold/30 animate-pulse' : 
                                               ($member->status === 'rejected' ? 'bg-system-danger/10 text-system-danger border-system-danger/30' : 
                                               'bg-white/5 text-text-dim border-white/10')) }}">
                                            {{ strtoupper($member->status) }}
                                        </span>
                                    </td>
                                    <td class="p-4 text-center">
                                         <span class="text-xs font-mono font-bold w-12 text-center {{ $member->contribution_percentage > 0 ? 'text-system-gold' : 'text-white/20' }}">
                                            {{ $member->contribution_percentage + 0 }}%
                                         </span>
                                    </td>
                                    <td class="p-4 text-[10px] text-text-dim">
                                        {{ $member->created_at->format('d M Y H:i') }}
                                    </td>
                                    <td class="p-4 text-right">
                                        @if($member->status === 'pending')
                                            <!-- Hidden because we use mass distribution now -->
                                            <!-- <a href="{{ route('admin.missions.review', $member->id) }}" class="px-3 py-1 bg-system-blue text-[9px] font-bold text-white rounded uppercase hover:shadow-blue transition-all">Audit_Proof</a> -->
                                            <span class="text-[8px] text-text-dim font-bold uppercase">Awaiting_Dist</span>
                                        @else
                                            <span class="text-[8px] text-text-dim font-bold uppercase">Archive_Locked</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-12 text-center text-xs text-text-dim italic">NO_OPERATIVES_ENLISTED_FOR_THIS_DIRECTIVE</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Distribution Control -->
                @if($mission->status !== 'closed' && $mission->members->count() > 0)
                    <div class="p-4 border-t border-white/10 bg-white/5 flex flex-col md:flex-row justify-between items-center gap-4">
                        <div class="flex items-center gap-4">
                            <div class="flex flex-col">
                                <span class="text-[10px] font-bold text-text-dim uppercase tracking-widest">Total Claimed</span>
                                <span class="text-xl font-heading font-bold {{ abs($totalContribution - 100) < 0.01 ? 'text-green-500' : 'text-system-danger' }}">
                                    {{ $totalContribution + 0 }}%
                                </span>
                            </div>
                            @if(abs($totalContribution - 100) > 0.01 && $mission->members->count() > 1)
                                <p class="text-[10px] text-system-danger max-w-xs">
                                    // WARNING: Reward distribution requires exactly 100% total contribution claim. Current split is invalid.
                                </p>
                            @endif
                        </div>

                        <form action="{{ route('admin.missions.distribute', $mission->id) }}" method="POST" onsubmit="return confirm('// FINAL WARNING //\n\nInitiating Payout Sequence.\n\nThis will:\n1. Distribute rewards based on percentages.\n2. Update all wallets.\n3. Close the mission permanently.\n\nProceed?');">
                            @csrf
                            <button type="submit" {{ abs($totalContribution - 100) > 0.01 && $mission->members->count() > 1 ? 'disabled' : '' }} 
                                class="px-6 py-2 bg-green-500 hover:bg-green-400 text-bg-deep font-bold text-xs uppercase tracking-widest rounded transition-all disabled:opacity-50 disabled:cursor-not-allowed disabled:bg-white/10 disabled:text-white/20">
                                INITIALIZE PAYOUT
                            </button>
                        </form>
                    </div>
                @endif
            </div>

            <!-- Field Reports -->
             <div class="glass-panel rounded-2xl overflow-hidden">
                <div class="p-4 border-b border-white/10 bg-white/5 flex justify-between items-center">
                    <h3 class="text-[10px] font-bold text-white uppercase tracking-widest">Incoming_Field_Reports</h3>
                </div>
                <div class="p-4 space-y-4 max-h-96 overflow-y-auto custom-scrollbar">
                    @forelse($mission->dailyReports()->latest()->get() as $report)
                        <div class="flex gap-4 animate-fade-in-up">
                            <div class="flex-shrink-0 mt-1">
                                <div class="w-2 h-2 rounded-full bg-system-purple shadow-[0_0_10px_rgba(168,85,247,0.5)]"></div>
                            </div>
                            <div class="flex-1 pb-4 border-b border-white/5 border-dashed">
                                <div class="flex justify-between items-start mb-2">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-system-purple uppercase">{{ $report->missionMember->intern->full_name }}</span>
                                        <span class="text-[9px] text-text-dim font-mono">{{ $report->created_at->format('H:i') }}</span>
                                    </div>
                                    <span class="text-[9px] font-mono text-white/30">+1 XP AWARDED</span>
                                </div>
                                <p class="text-xs text-white/80 leading-relaxed font-mono">
                                    "{{ $report->content }}"
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-xs text-text-dim italic py-8">No field reports transmitted yet.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>


<!-- Assign Operative Modal -->
<div id="assign-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/80 backdrop-blur-sm">
    <div class="bg-bg-deep border border-system-blue w-full max-w-md p-6 rounded-2xl relative animate-fade-in-up">
        <button onclick="closeAssignModal()" class="absolute top-4 right-4 text-white/50 hover:text-white">
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <h3 class="text-xl font-heading font-bold text-system-blue mb-1">DEPLOY OPERATIVE</h3>
        <p class="text-xs text-text-dim mb-4 uppercase tracking-widest">Manual Assignment Protocol</p>

        <form action="{{ route('admin.missions.assign', $mission->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                 <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest mb-2">Select Operatives</label>
                 
                 <!-- Search Input -->
                 <div class="relative mb-3">
                     <input type="text" id="operative-search" placeholder="Search by name or code..." 
                         class="w-full bg-black/30 border border-white/10 rounded-lg px-4 py-2 text-sm text-white outline-none focus:border-system-blue transition-all"
                         oninput="filterOperatives()">
                     <svg class="absolute right-3 top-2.5 w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                         <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                     </svg>
                 </div>
                 
                 <!-- Selected Count Badge -->
                 <div id="selected-count" class="hidden text-[10px] text-system-blue font-bold mb-2">
                     <span id="count-value">0</span> operative(s) selected
                 </div>
                 
                 <!-- Operative List (Concise) -->
                 <div id="operative-list" class="max-h-60 overflow-y-auto bg-black/30 border border-white/10 rounded-lg p-2 space-y-1 custom-scrollbar">
                     @foreach($interns as $intern)
                         <label class="operative-item flex items-center gap-3 p-2 rounded hover:bg-white/5 cursor-pointer transition-all" data-name="{{ strtolower($intern->full_name) }}" data-code="{{ strtolower($intern->intern_code) }}">
                             <input type="checkbox" name="intern_ids[]" value="{{ $intern->id }}" 
                                 class="operative-checkbox w-4 h-4 rounded border-white/20 bg-bg-deep text-system-blue focus:ring-system-blue focus:ring-offset-0"
                                 onchange="updateSelectedCount()">
                             <div class="flex-1 min-w-0">
                                 <p class="text-[12px] text-white truncate">{{ $intern->full_name }}</p>
                                 <p class="text-[9px] text-text-dim font-mono">{{ $intern->intern_code }}</p>
                             </div>
                         </label>
                     @endforeach
                 </div>
            </div>
            
            <button type="submit" class="w-full py-3 bg-system-blue text-sm font-heading font-bold text-white uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#00A8FF] transition-all">
                Confirm Deployment
            </button>
        </form>
    </div>
</div>

<script>
    function openAssignModal() {
        document.getElementById('assign-modal').classList.remove('hidden');
    }
    function closeAssignModal() {
        document.getElementById('assign-modal').classList.add('hidden');
    }
    
    function filterOperatives() {
        const query = document.getElementById('operative-search').value.toLowerCase();
        const items = document.querySelectorAll('.operative-item');
        
        items.forEach(item => {
            const name = item.getAttribute('data-name');
            const code = item.getAttribute('data-code');
            if (name.includes(query) || code.includes(query)) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
    }

    function updateSelectedCount() {
        const checked = document.querySelectorAll('.operative-checkbox:checked').length;
        const badge = document.getElementById('selected-count');
        const countValue = document.getElementById('count-value');
        
        if (checked > 0) {
            badge.classList.remove('hidden');
            countValue.textContent = checked;
        } else {
            badge.classList.add('hidden');
        }
    }
</script>
@endsection
