@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.missions.index') }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">MODIFY_DIRECTIVE</h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Updating mission parameters and objectives</p>
        </div>
        <div>
            <form action="{{ route('admin.missions.destroy', $mission->id) }}" method="POST" onsubmit="return confirm('// WARNING //\n\nDeleting this directive will purge all associated records.\n\nAre you sure?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="p-2 bg-system-danger/10 border border-system-danger/30 text-system-danger rounded hover:bg-system-danger hover:text-white transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                </button>
            </form>
        </div>
    </div>

    <form action="{{ route('admin.missions.update', $mission->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        @method('PUT')
        
        <!-- MAIN FORM -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Info -->
            <div class="glass-panel p-6 rounded-2xl space-y-4">
                <h3 class="text-xs font-bold text-white uppercase tracking-widest border-b border-white/10 pb-2 mb-4">Core_Directive</h3>
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Quest_Title</label>
                    <input type="text" name="title" value="{{ old('title', $mission->title) }}" required placeholder="e.g. ALPHA_SECTOR_MAINTENANCE"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Directive_Briefing</label>
                    <textarea name="description" rows="4" required placeholder="Describe mission objectives..."
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">{{ old('description', $mission->description) }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                     <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Visibility</label>
                        <select name="visibility" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                            <option value="public" {{ old('visibility', $mission->visibility) == 'public' ? 'selected' : '' }}>PUBLIC (All Operatives)</option>
                            <option value="private" {{ old('visibility', $mission->visibility) == 'private' ? 'selected' : '' }}>PRIVATE (Assigned Only)</option>
                        </select>
                    </div>
                     <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Status</label>
                        <select name="status" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                            <option value="open" {{ old('status', $mission->status) == 'open' ? 'selected' : '' }}>OPEN (Recruiting)</option>
                            <option value="closed" {{ old('status', $mission->status) == 'closed' ? 'selected' : '' }}>CLOSED</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Milestones -->
            <div class="glass-panel p-6 rounded-2xl relative">
                <div class="flex justify-between items-center border-b border-white/10 pb-2 mb-4">
                    <h3 class="text-xs font-bold text-white uppercase tracking-widest">Mission_Milestones</h3>
                    <button type="button" onclick="addMilestone()" class="text-[10px] text-system-blue hover:text-white uppercase font-bold transition-colors gap-1 flex items-center">
                        <span class="text-lg">+</span> Add Stage
                    </button>
                </div>
                
                <div id="milestones-container" class="space-y-3">
                    @forelse($mission->milestones as $index => $milestone)
                        <div class="flex items-center gap-2 animate-fade-in-up">
                            <span class="text-[10px] font-mono text-text-dim w-6 text-center">#{{ $index + 1 }}</span>
                            <input type="hidden" name="milestones[{{ $index }}][id]" value="{{ $milestone->id }}">
                            <input type="text" name="milestones[{{ $index }}][title]" value="{{ $milestone->title }}" required
                                class="flex-1 bg-bg-deep border border-white/10 rounded px-3 py-2 text-xs text-white focus:border-system-blue outline-none">
                            <button type="button" onclick="this.parentElement.remove()" class="text-system-danger hover:text-red-400 p-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                            </button>
                        </div>
                    @empty
                        <p id="no-milestones" class="text-center text-[10px] text-text-dim italic py-4">No milestones defined.</p>
                    @endforelse
                </div>
            </div>
            
            <div class="pt-4 flex gap-4">
                <a href="{{ route('admin.missions.index') }}" class="flex-1 py-4 bg-white/5 border border-white/10 text-sm font-heading font-bold text-white uppercase tracking-widest rounded-xl hover:bg-white/10 transition-all text-center">
                    CANCEL
                </a>
                <button type="submit" class="flex-1 py-4 bg-system-blue text-sm font-heading font-bold text-white uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#00A8FF] transition-all">
                    UPDATE_DIRECTIVE
                </button>
            </div>
        </div>

        <!-- SIDEBAR (Settings & Calculator) -->
        <div class="space-y-6">
            
            <!-- Parameters -->
            <div class="glass-panel p-6 rounded-2xl space-y-4">
                 <h3 class="text-xs font-bold text-white uppercase tracking-widest border-b border-white/10 pb-2 mb-4">Parameters</h3>
                
                 <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Difficulty_Rank</label>
                    <select name="rank" id="rank-select" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                        @foreach(['E','D','C','B','A','S'] as $rank)
                            <option value="{{ $rank }}" {{ old('rank', $mission->rank) == $rank ? 'selected' : '' }}>RANK_{{ $rank }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Priority_Level</label>
                    <select name="priority" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                        <option value="low" {{ old('priority', $mission->priority) == 'low' ? 'selected' : '' }}>LOW</option>
                        <option value="medium" {{ old('priority', $mission->priority) == 'medium' ? 'selected' : '' }}>MEDIUM</option>
                        <option value="high" {{ old('priority', $mission->priority) == 'high' ? 'selected' : '' }}>HIGH (Urgent)</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest text-system-danger">Deadline (Optional)</label>
                    <input type="datetime-local" name="deadline" value="{{ old('deadline', $mission->deadline ? $mission->deadline->format('Y-m-d\TH:i') : '') }}"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono">
                </div>

                 <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Reward_Type</label>
                    <select name="reward_type" id="reward-type-select" onchange="toggleRewardInputs()" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                        <option value="xp" {{ old('reward_type', $mission->reward_type) == 'xp' ? 'selected' : '' }}>XP Only (Educational)</option>
                        <option value="money" {{ old('reward_type', $mission->reward_type) == 'money' ? 'selected' : '' }}>Bounty Only (Mercenary)</option>
                        <option value="mixed" {{ old('reward_type', $mission->reward_type) == 'mixed' ? 'selected' : '' }}>XP + Bounty (Special)</option>
                    </select>
                </div>

                <div id="xp-input-group" class="space-y-2 {{ old('reward_type', $mission->reward_type) == 'money' ? 'hidden' : '' }}">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">XP_Gain</label>
                    <input type="number" name="xp_reward" id="xp-input" value="{{ old('xp_reward', $mission->xp_reward) }}"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono">
                </div>

                <div id="money-input-group" class="space-y-4 {{ old('reward_type', $mission->reward_type) == 'xp' ? 'hidden' : '' }}">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest mb-2">Total Budget (Rp)</label>
                            <input type="number" name="total_reward" id="money-input" value="{{ old('total_reward', $mission->total_reward) }}"
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono">
                        </div>
                        <div>
                             <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest mb-2">Farewell Tax (%)</label>
                             <input type="number" name="farewell_percentage" value="{{ old('farewell_percentage', $mission->farewell_percentage ?? 20) }}" min="0" max="100" step="1"
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function toggleRewardInputs() {
        const type = document.getElementById('reward-type-select').value;
        const xpGroup = document.getElementById('xp-input-group');
        const moneyGroup = document.getElementById('money-input-group');
        const xpInput = document.getElementById('xp-input');
        const moneyInput = document.getElementById('money-input');

        if (type === 'xp') {
            xpGroup.classList.remove('hidden');
            moneyGroup.classList.add('hidden');
            moneyInput.value = 0;
        } else if (type === 'money') {
            xpGroup.classList.add('hidden');
            moneyGroup.classList.remove('hidden');
            xpInput.value = 0;
        } else {
            xpGroup.classList.remove('hidden');
            moneyGroup.classList.remove('hidden');
        }
    }

    // Initialize with existing count
    let milestoneCount = {{ $mission->milestones->count() }};
    
    function addMilestone() {
        const container = document.getElementById('milestones-container');
        const noMilestonesText = document.getElementById('no-milestones');
        if(noMilestonesText) noMilestonesText.classList.add('hidden');
        
        const div = document.createElement('div');
        div.className = "flex items-center gap-2 animate-fade-in-up";
        div.innerHTML = `
            <span class="text-[10px] font-mono text-text-dim w-6 text-center">#${milestoneCount + 1}</span>
            <input type="text" name="milestones[${milestoneCount}][title]" placeholder="Stage Title (e.g. Research)" required
                class="flex-1 bg-bg-deep border border-white/10 rounded px-3 py-2 text-xs text-white focus:border-system-blue outline-none">
            <button type="button" onclick="this.parentElement.remove()" class="text-system-danger hover:text-red-400 p-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
        `;
        container.appendChild(div);
        milestoneCount++;
        
        // Auto-focus new input
        div.querySelector('input').focus();
    }
</script>
@endsection
