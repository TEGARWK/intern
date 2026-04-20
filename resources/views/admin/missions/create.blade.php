@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex items-center gap-4 border-b border-white/10 pb-4">
        <a href="{{ route('admin.missions.index') }}" class="p-2 bg-white/5 hover:bg-white/10 rounded-lg border border-white/10 text-white/50 hover:text-white transition-all">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
        </a>
        <div>
            <h1 class="text-2xl font-heading font-bold text-white uppercase tracking-widest">INITIALIZE_QUEST</h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Creating new operative task directive</p>
        </div>
    </div>

    <form action="{{ route('admin.missions.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @csrf
        
        <!-- MAIN FORM -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Basic Info -->
            <div class="glass-panel p-6 rounded-2xl space-y-4">
                <h3 class="text-xs font-bold text-white uppercase tracking-widest border-b border-white/10 pb-2 mb-4">Core_Directive</h3>
                
                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Quest_Title</label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. ALPHA_SECTOR_MAINTENANCE"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Directive_Briefing</label>
                    <textarea name="description" rows="4" required placeholder="Describe mission objectives..."
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                     <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Visibility</label>
                        <select name="visibility" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                            <option value="public">PUBLIC (All Operatives)</option>
                            <option value="private">PRIVATE (Assigned Only)</option>
                        </select>
                    </div>
                     <div class="space-y-2">
                        <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Status</label>
                        <select name="status" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                            <option value="open">OPEN (Recruiting)</option>
                            <option value="closed">CLOSED</option>
                        </select>
                    </div>
                </div>
                
                <!-- Assign Operative (for Private Missions) -->
                <div class="space-y-2 pt-4 border-t border-white/5">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Assign_Operatives (Optional)</label>
                    
                    <!-- Search Input -->
                    <div class="relative">
                        <input type="text" id="operative-search" placeholder="Search by name or code..." 
                            class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-sm text-white outline-none focus:border-system-blue transition-all"
                            oninput="filterOperatives()">
                        <svg class="absolute right-3 top-2.5 w-4 h-4 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    
                    <!-- Selected Count Badge -->
                    <div id="selected-count" class="hidden text-[10px] text-system-blue font-bold">
                        <span id="count-value">0</span> operative(s) selected
                    </div>
                    
                    <!-- Operative List (Scrollable with Checkboxes) -->
                    <div id="operative-list" class="max-h-48 overflow-y-auto bg-bg-deep/50 border border-white/10 rounded-lg p-2 space-y-1">
                        @if(isset($interns) && $interns->count() > 0)
                            @foreach($interns as $intern)
                                <label class="operative-item flex items-center gap-3 p-2 rounded hover:bg-white/5 cursor-pointer transition-all" data-name="{{ strtolower($intern->full_name) }}" data-code="{{ strtolower($intern->intern_code) }}">
                                    <input type="checkbox" name="assign_intern_ids[]" value="{{ $intern->id }}" 
                                        class="operative-checkbox w-4 h-4 rounded border-white/20 bg-bg-deep text-system-blue focus:ring-system-blue focus:ring-offset-0"
                                        onchange="updateSelectedCount()">
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm text-white truncate">{{ $intern->full_name }}</p>
                                        <p class="text-[10px] text-text-dim font-mono">{{ $intern->intern_code }}</p>
                                    </div>
                                </label>
                            @endforeach
                        @else
                            <p class="text-center text-[10px] text-text-dim py-4">No operatives available</p>
                        @endif
                    </div>
                    
                    <p class="text-[9px] text-text-dim italic">* For PRIVATE missions. Leave empty for open recruitment.</p>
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
                    <!-- Dynamic Milestones -->
                </div>
                <p id="no-milestones" class="text-center text-[10px] text-text-dim italic py-4">No milestones defined. Mission will be monolithic.</p>
            </div>
            
            <div class="pt-4">
                <button type="submit" class="w-full py-4 bg-system-blue text-sm font-heading font-bold text-white uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_#00A8FF] transition-all">
                    ESTABLISH_DIRRECTIVE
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
                            <option value="{{ $rank }}" {{ old('rank') == $rank ? 'selected' : '' }}>RANK_{{ $rank }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Priority_Level</label>
                    <select name="priority" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                        <option value="low">LOW</option>
                        <option value="medium" selected>MEDIUM</option>
                        <option value="high">HIGH (Urgent)</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest text-system-danger">Deadline (Optional)</label>
                    <input type="datetime-local" name="deadline" value="{{ old('deadline') }}"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono">
                    <p class="text-[9px] text-text-dim italic">Set a date for the mission countdown.</p>
                </div>

                 <div class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">Reward_Type</label>
                    <select name="reward_type" id="reward-type-select" onchange="toggleRewardInputs()" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue transition-all">
                        <option value="xp">XP Only (Educational)</option>
                        <option value="money">Bounty Only (Mercenary)</option>
                        <option value="mixed">XP + Bounty (Special)</option>
                    </select>
                </div>

                <div id="xp-input-group" class="space-y-2">
                    <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest">XP_Gain</label>
                    <input type="number" name="xp_reward" id="xp-input" value="{{ old('xp_reward', 50) }}" min="0" max="500"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono"
                        oninput="validateXP()">
                    <div id="xp-warning" class="hidden text-[10px] text-system-danger font-bold py-1 px-2 bg-red-500/10 border border-red-500/30 rounded">
                        ⚠️ XP terlalu tinggi! Max recommended: 500 XP per mission.
                    </div>
                    <p class="text-[9px] text-text-dim italic">Recommended: 10-100 XP for normal tasks.</p>
                </div>

                <div id="money-input-group" class="hidden space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest mb-2">Total Budget (Rp)</label>
                            <input type="number" name="total_reward" id="money-input" value="{{ old('total_reward', 0) }}"
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono">
                        </div>
                        <div>
                             <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest mb-2">Farewell Tax (%)</label>
                             <input type="number" name="farewell_percentage" value="20" min="0" max="100" step="1"
                                class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Reward Calculator -->
            <div class="p-6 bg-system-blue/5 border border-system-blue/30 rounded-2xl relative overflow-hidden">
                <div class="absolute top-0 right-0 p-2 opacity-10">
                    <svg class="w-16 h-16 text-system-blue" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zm1 11H9v2h2v-2zm0-8H9v6h2V5z"/></svg>
                </div>
                <h3 class="text-xs font-bold text-system-blue uppercase tracking-widest mb-4">Reward_Calculator</h3>
                
                <div class="space-y-3">
                    <div class="grid grid-cols-2 gap-2">
                        <input type="number" id="calc-hours" placeholder="Est. Hours" class="bg-bg-deep/50 border border-system-blue/20 rounded px-2 py-1 text-xs text-white placeholder-white/30">
                        <select id="calc-complexity" class="bg-bg-deep/50 border border-system-blue/20 rounded px-2 py-1 text-xs text-white">
                            <option value="1">Easy (1x)</option>
                            <option value="1.5">Medium (1.5x)</option>
                            <option value="2">Hard (2x)</option>
                            <option value="3">Extreme (3x)</option>
                        </select>
                    </div>
                    <button type="button" onclick="calculateReward()" class="w-full py-2 bg-system-blue/20 border border-system-blue/50 rounded text-[10px] font-bold text-system-blue uppercase hover:bg-system-blue hover:text-white transition-all">
                        Calculate Suggestion
                    </button>
                    <div id="calc-result" class="hidden text-center pt-2 border-t border-system-blue/20">
                        <p class="text-[10px] text-text-dim">Suggested:</p>
                        <p class="text-lg font-bold text-white"><span id="calc-xp">0</span> XP</p>
                        <p class="text-xs text-system-gold">Rp <span id="calc-money">0</span></p>
                    </div>
                </div>
            </div>

            <!-- Rank Threshold Reference -->
            <div class="p-4 bg-white/5 border border-white/10 rounded-xl">
                <h4 class="text-[10px] font-bold text-text-dim uppercase tracking-widest mb-3">📊 Rank_Thresholds</h4>
                <div class="space-y-1 text-[10px]">
                    <div class="flex justify-between"><span class="text-white/70">Rank E:</span><span class="text-white font-mono">0 - {{ $thresholds['D'] - 1 }} XP</span></div>
                    <div class="flex justify-between"><span class="text-white/70">Rank D:</span><span class="text-white font-mono">{{ $thresholds['D'] }} - {{ $thresholds['C'] - 1 }} XP</span></div>
                    <div class="flex justify-between"><span class="text-white/70">Rank C:</span><span class="text-white font-mono">{{ $thresholds['C'] }} - {{ $thresholds['B'] - 1 }} XP</span></div>
                    <div class="flex justify-between"><span class="text-white/70">Rank B:</span><span class="text-white font-mono">{{ $thresholds['B'] }} - {{ $thresholds['A'] - 1 }} XP</span></div>
                    <div class="flex justify-between"><span class="text-white/70">Rank A:</span><span class="text-white font-mono">{{ $thresholds['A'] }}+ XP</span></div>
                </div>
                <p class="text-[9px] text-text-dim italic mt-2">⚠️ Misi normal: 10-100 XP. Max per mission: 500 XP.</p>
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

    let milestoneCount = 0;
    function addMilestone() {
        const container = document.getElementById('milestones-container');
        document.getElementById('no-milestones').classList.add('hidden');
        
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

    function calculateReward() {
        const hours = parseFloat(document.getElementById('calc-hours').value) || 0;
        const complexity = parseFloat(document.getElementById('calc-complexity').value) || 1;
        
        // Formula: Base 50 XP per hour * Complexity
        const suggestedXP = Math.round(hours * 50 * complexity);
        
        // Formula: Base Rp 10,000 per hour * Complexity (Optional logic)
        const suggestedMoney = Math.round(hours * 10000 * complexity);

        document.getElementById('calc-xp').innerText = suggestedXP;
        document.getElementById('calc-money').innerText = new Intl.NumberFormat('id-ID').format(suggestedMoney);
        document.getElementById('calc-result').classList.remove('hidden');
        
        // Auto-fill? Maybe just suggest.
    }

    // Operative Search & Filter
    function filterOperatives() {
        const searchTerm = document.getElementById('operative-search').value.toLowerCase();
        const items = document.querySelectorAll('.operative-item');
        
        items.forEach(item => {
            const name = item.dataset.name || '';
            const code = item.dataset.code || '';
            if (name.includes(searchTerm) || code.includes(searchTerm)) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
    }

    function updateSelectedCount() {
        const checkboxes = document.querySelectorAll('.operative-checkbox:checked');
        const countEl = document.getElementById('selected-count');
        const countValue = document.getElementById('count-value');
        
        if (checkboxes.length > 0) {
            countValue.innerText = checkboxes.length;
            countEl.classList.remove('hidden');
        } else {
            countEl.classList.add('hidden');
        }
    }

    // XP Validation - Warning if too high
    function validateXP() {
        const xpInput = document.getElementById('xp-input');
        const warning = document.getElementById('xp-warning');
        const value = parseInt(xpInput.value) || 0;
        
        if (value > 500) {
            warning.classList.remove('hidden');
            xpInput.classList.add('border-red-500');
            xpInput.classList.remove('border-white/10');
        } else {
            warning.classList.add('hidden');
            xpInput.classList.remove('border-red-500');
            xpInput.classList.add('border-white/10');
        }
    }
</script>
@endsection
