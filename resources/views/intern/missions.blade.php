@extends('layouts.app')

@section('content')


<div class="space-y-8 animate-system-boot">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-system-blue/30 pb-4 animate-slide-in-right">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2" data-typewriter>
                <span class="w-1.5 h-8 bg-system-blue"></span>
                QUEST BOARD
            </h1>
            <p class="text-sm text-text-dim font-heading uppercase tracking-widest mt-1">Available Missions for Player: {{ auth()->user()->name }}</p>
        </div>
        
        <!-- Filter/Sort -->
        <div class="flex gap-2">
            <button class="px-4 py-1 border border-system-blue text-xs font-heading text-system-blue hover:bg-system-blue hover:text-bg-deep transition-all active">ALL</button>
            <button class="px-4 py-1 border border-white/20 text-xs font-heading text-text-dim hover:border-system-gold hover:text-system-gold transition-all">S-RANK</button>
            <button class="px-4 py-1 border border-white/20 text-xs font-heading text-text-dim hover:border-white hover:text-white transition-all">DAILY</button>
        </div>
    </div>

    <!-- Quest Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($missions as $mission)
            @php
                // Safe Variable Usage
                $joinedMissions = $joinedMissions ?? collect([]); // Ensure defined
                $memberRecord = $joinedMissions->where('mission_id', $mission->id)->first();
                
                // Status Logic
                $isJoined = $mission->status === 'in_progress' || $memberRecord || ($mission->membership_status === 'joined');
                $isCompleted = $mission->status === 'completed';
                $isLocked = $mission->is_locked || ($loop->index > 2 && !$isJoined && !$isCompleted);
                
                $currentMemberId = $memberRecord ? $memberRecord->id : ($mission->current_member_id ?? null);

                // Restriction Check
                $userLevel = auth()->user()->level ?? 1;
                $isRestricted = ($mission->min_level > $userLevel);

                // Styling Logic (Cyber-Sleek)
                $rankColor = match($mission->rank) {
                    'S' => 'text-system-danger drop-shadow-[0_0_10px_rgba(239,68,68,0.8)]',
                    'A' => 'text-system-purple drop-shadow-[0_0_10px_rgba(168,85,247,0.8)]',
                    'B' => 'text-system-blue drop-shadow-[0_0_10px_rgba(59,130,246,0.8)]',
                    default => 'text-white'
                };
                
                $priorityColor = match($mission->priority) {
                    'high' => 'bg-system-danger text-bg-deep',
                    'medium' => 'bg-system-gold text-bg-deep',
                    default => 'bg-system-blue text-bg-deep'
                };
            @endphp

            <!-- Flexible Container (16:9 Ratio preference but flexible) -->
            <!-- Cyber-Sleek Notched Card Style -->
            <div class="relative w-full group scroll-reveal" style="transition-delay: {{ $loop->index * 100 }}ms"
                 {{ !$isLocked ? 'data-tilt data-tilt-glare data-tilt-max-glare=0.4 data-tilt-scale=1.02' : '' }}>
                
                <!-- Glow Container -->
                <div class="absolute -inset-1 bg-gradient-to-br from-system-blue/0 via-system-blue/20 to-system-purple/0 rounded-lg blur-xl opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

                <!-- Main Card Container with Clip-Path -->
                <div class="relative h-full min-h-[340px] flex flex-col bg-slate-950 border border-white/10 transition-all duration-300 group-hover:border-system-blue/50"
                     style="clip-path: polygon(20px 0, 100% 0, 100% calc(100% - 20px), calc(100% - 20px) 100%, 0 100%, 0 20px);">
                    
                    <!-- Background Scanning Grid -->
                    <div class="absolute inset-0 z-0 opacity-10 pointer-events-none" 
                         style="background-image: linear-gradient(rgba(0,168,255,0.1) 1px, transparent 1px), linear-gradient(90deg, rgba(0,168,255,0.1) 1px, transparent 1px); background-size: 30px 30px;">
                    </div>
                    
                    <!-- Top Decor Line -->
                    <div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-system-blue to-transparent opacity-50"></div>

                    <!-- Header -->
                    <div class="relative z-10 p-5 pb-2 flex items-start justify-between">
                         <!-- Rank Block -->
                         <div class="flex items-center gap-3">
                            <div class="w-12 h-12 flex items-center justify-center bg-white/5 border border-white/10 backdrop-blur-sm shadow-[0_0_10px_rgba(0,0,0,0.5)] {{ $rankColor }}">
                                <span class="text-2xl font-black font-heading">{{ $mission->rank }}</span>
                            </div>
                            <div>
                                <div class="text-[9px] text-system-blue font-bold tracking-[0.2em] uppercase mb-0.5">CLASSIFICATION</div>
                                <div class="text-xs text-white font-bold tracking-widest uppercase">{{ $mission->type ?? 'MAIN QUEST' }}</div>
                            </div>
                         </div>
                         
                         <!-- Status Dot -->
                         <div class="flex items-center gap-2">
                            <span class="text-[8px] text-text-dim uppercase tracking-widest">{{ $mission->priority }} PRIORITY</span>
                            <div class="w-2 h-2 rounded-full {{ $priorityColor }} animate-pulse shadow-[0_0_8px_currentColor]"></div>
                         </div>
                    </div>

                    <!-- Title Section -->
                    <div class="relative z-10 px-5 my-2">
                        <h3 class="text-xl font-heading font-black text-white leading-none uppercase italic transform -skew-x-6 transition-colors group-hover:text-system-blue group-hover:shadow-[0_0_10px_rgba(0,168,255,0.5)]">
                            {{ $mission->title }}
                        </h3>
                        <!-- Tech Line under title -->
                        <div class="flex items-center gap-1 mt-2 mb-3">
                            <div class="h-[2px] w-8 bg-system-blue"></div>
                            <div class="h-[2px] w-2 bg-system-blue/50"></div>
                            <div class="h-[2px] flex-grow bg-white/5"></div>
                            <div class="text-[8px] text-text-dim font-mono tracking-widest opacity-50">ID:{{ str_pad($mission->id, 4, '0', STR_PAD_LEFT) }}</div>
                        </div>
                    </div>

                    <!-- Description Body -->
                    <div class="relative z-10 px-5 flex-grow">
                        <div class="bg-black/40 border-l-2 border-system-blue/30 p-3 text-xs font-mono text-text-dim leading-relaxed h-full">
                            <span class="text-system-blue/70 font-bold mr-2">>></span>
                            {{ $isLocked ? 'ENCRYPTED DATA STREAM...' : Str::limit($mission->description, 110) }}
                        </div>

                        <!-- Barcode Decor -->
                        <div class="absolute bottom-2 right-5 opacity-20 group-hover:opacity-40 transition-opacity">
                             <div class="flex gap-[2px] h-4 items-end">
                                <div class="w-[1px] h-full bg-white"></div>
                                <div class="w-[2px] h-2/3 bg-white"></div>
                                <div class="w-[1px] h-full bg-white"></div>
                                <div class="w-[3px] h-1/2 bg-white"></div>
                                <div class="w-[1px] h-full bg-white"></div>
                                <div class="w-[2px] h-3/4 bg-white"></div>
                             </div>
                        </div>
                    </div>

                    <!-- Footer / Controls -->
                    <div class="relative z-10 p-5 mt-auto bg-gradient-to-t from-black via-slate-900/90 to-transparent pt-6">
                        
                        <!-- Loot Horizontal Scroller -->
                        <div class="flex items-center gap-3 overflow-x-auto pb-3 scrollbar-hide">
                             <span class="text-[8px] font-black text-white rotate-180" style="writing-mode: vertical-rl;">REWARD</span>
                             
                             @if($mission->reward_type === 'money' || $mission->reward_type === 'mixed')
                                <div class="flex-shrink-0 px-3 py-1 bg-system-gold/10 border border-system-gold/30 flex items-center gap-2">
                                    <span class="text-[10px] text-system-gold font-bold">CREDITS</span>
                                    <span class="text-xs text-white font-mono font-bold">{{ number_format($mission->total_reward) }}</span>
                                </div>
                             @endif

                             @if($mission->reward_type === 'xp' || $mission->reward_type === 'mixed')
                                <div class="flex-shrink-0 px-3 py-1 bg-system-blue/10 border border-system-blue/30 flex items-center gap-2">
                                    <span class="text-[10px] text-system-blue font-bold">EXP</span>
                                    <span class="text-xs text-white font-mono font-bold">{{ number_format($mission->xp_reward) }}</span>
                                </div>
                             @endif
                        </div>

                        <!-- Main Action Button -->
                        <div class="mt-2">
                            @if($isLocked)
                                <button disabled class="w-full py-3 bg-white/5 border border-white/10 text-white/20 font-heading font-black text-xs uppercase tracking-[0.2em] cursor-not-allowed relative overflow-hidden"
                                        style="clip-path: polygon(10px 0, 100% 0, 100% 100%, 0 100%, 0 10px);">
                                    <div class="absolute inset-0 bg-stripe-pattern opacity-10"></div>
                                    SYSTEM LOCKED
                                </button>
                            @elseif($isJoined)
                                <div class="grid grid-cols-2 gap-3">
                                    <button class="py-3 bg-green-500/20 border border-green-500 text-green-500 font-heading font-black text-[10px] uppercase tracking-widest hover:bg-green-500 hover:text-bg-deep transition-all">
                                        ACTIVE
                                    </button>
                                     <button onclick="openDailyReportModal('{{ $mission->title }}', '{{ $currentMemberId ? route('intern.mission_members.daily_report', $currentMemberId) : '#' }}')" 
                                        class="py-3 border border-system-purple text-system-purple hover:bg-system-purple hover:text-white transition-all font-heading font-black text-[10px] uppercase tracking-widest shadow-[0_0_15px_rgba(168,85,247,0.2)]">
                                        REPORT
                                    </button>
                                </div>
                            @elseif($isRestricted)
                                <button disabled class="w-full py-3 bg-white/5 border border-white/10 text-white/30 font-heading font-black text-xs uppercase tracking-[0.2em] cursor-not-allowed">
                                    LVL LOW
                                </button>
                            @else
                                <form id="accept-form-{{ $mission->id }}" action="{{ route('intern.missions.accept', $mission->id) }}" method="POST">
                                    @csrf
                                    <!-- Slide-to-Accept Style Button -->
                                    <button type="button" onclick="showAcceptConfirmation('{{ $mission->id }}', '{{ addslashes($mission->title) }}', '{{ $mission->rank }}')" 
                                        class="w-full py-4 bg-system-blue hover:bg-system-blue/80 text-white font-heading font-black text-sm uppercase tracking-[0.2em] transition-all relative overflow-hidden group/btn shadow-[0_0_20px_rgba(0,168,255,0.4)]"
                                        style="clip-path: polygon(10px 0, 100% 0, 100% calc(100% - 10px), calc(100% - 10px) 100%, 0 100%, 0 10px);">
                                        
                                        <!-- Animated Background stripes -->
                                        <div class="absolute inset-0 flex">
                                            <div class="w-full h-full bg-white/10 transform skew-x-12 translate-x-[-150%] group-hover/btn:translate-x-[150%] transition-transform duration-700"></div>
                                        </div>
                                        
                                        <span class="relative z-10 flex items-center justify-between px-6">
                                            <span>ACCEPT MISSION</span>
                                            <svg class="w-5 h-5 animate-bounce-x" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                        </span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Daily Report Modal -->
<div id="daily-report-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/80 backdrop-blur-sm">
    <div class="bg-bg-deep border border-system-purple w-full max-w-md p-6 rounded-2xl relative animate-fade-in-up">
        <button onclick="closeDailyReportModal()" class="absolute top-4 right-4 text-white/50 hover:text-white">
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <h3 class="text-xl font-heading font-bold text-system-purple mb-1">DAILY REPORT</h3>
        <p class="text-xs text-text-dim mb-4 uppercase tracking-widest">Target: <span id="modal-mission-title" class="text-white"></span></p>

        <form id="daily-report-form" action="" method="POST" class="space-y-4">
            @csrf
            <div>
                 <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest mb-2">Progress Update</label>
                 <textarea name="content" rows="4" required placeholder="Log your daily progress here..."
                        class="w-full bg-black/30 border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-purple outline-none transition-all"></textarea>
            </div>
            
            <button type="submit" class="w-full py-3 bg-system-purple text-sm font-heading font-bold text-white uppercase tracking-widest rounded-xl hover:shadow-[0_0_20px_rgba(168,85,247,0.4)] transition-all">
                Submit Log (+1 XP)
            </button>
        </form>
    </div>
</div>

<!-- Contribution Modal -->
<div id="contribution-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/80 backdrop-blur-sm">
    <div class="bg-bg-deep border border-system-gold w-full max-w-sm p-6 rounded-2xl relative animate-fade-in-up">
        <button onclick="closeContributionModal()" class="absolute top-4 right-4 text-white/50 hover:text-white">
             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
        
        <h3 class="text-xl font-heading font-bold text-system-gold mb-1">REWARD SPLIT</h3>
        <p class="text-xs text-text-dim mb-4 uppercase tracking-widest">Target: <span id="contrib-mission-title" class="text-white"></span></p>

        <form id="contribution-form" action="" method="POST" class="space-y-4">
            @csrf
            <div>
                 <label class="block text-[10px] font-bold text-text-dim uppercase tracking-widest mb-2">Your Claimed Percentage (%)</label>
                 <input type="number" name="percentage" id="contrib-percentage" min="0" max="100" step="0.01" required placeholder="0-100"
                        class="w-full bg-black/30 border border-white/10 rounded-lg px-4 py-3 text-lg font-bold text-system-gold focus:border-system-gold outline-none transition-all text-center">
                 <p class="text-[9px] text-text-dim mt-2 text-center">Discuss with your team before submitting. Total must match 100%.</p>
            </div>
            
            <button type="submit" class="w-full py-3 bg-system-gold text-bg-deep text-sm font-heading font-bold uppercase tracking-widest rounded-xl hover:bg-white transition-all">
                Update Claim
            </button>
        </form>
    </div>
</div>

<!-- Accept Quest Confirmation Modal -->
<div id="accept-confirmation-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/90 backdrop-blur-md">
    <div class="bg-bg-deep border-2 border-system-blue w-full max-w-md rounded-2xl relative overflow-hidden shadow-[0_0_50px_rgba(0,168,255,0.3)]">
        
        <!-- Animated Background Effects -->
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-950 to-black"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-system-blue/20 via-transparent to-transparent opacity-40"></div>
            <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-[150%] h-[60%] bg-system-blue/10 blur-3xl rounded-full"></div>
            <!-- Scan line animation -->
            <div class="absolute inset-0 bg-gradient-to-b from-transparent via-system-blue/20 to-transparent h-full animate-scan-slow pointer-events-none"></div>
        </div>

        <!-- Header with Rank Badge -->
        <div class="relative z-10 px-6 py-4 border-b border-system-blue/30 bg-system-blue/5">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 flex items-center justify-center">
                        <img id="modal-rank-badge" src="" alt="Rank" class="w-full h-full object-contain drop-shadow-[0_0_12px_rgba(0,168,255,0.6)] animate-pulse-slow">
                    </div>
                    <div>
                        <h3 class="text-xl font-heading font-bold text-system-blue uppercase tracking-wider">QUEST CONFIRMATION</h3>
                        <p class="text-[9px] text-text-dim uppercase tracking-widest mt-0.5">System Authorization Required</p>
                    </div>
                </div>
                <button onclick="closeAcceptConfirmation()" class="text-white/50 hover:text-white transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        </div>

        <!-- Body Content -->
        <div class="relative z-10 p-6 space-y-4">
            <!-- Warning Box -->
            <div class="p-4 bg-system-blue/10 border border-system-blue/30 rounded-lg">
                <div class="flex items-start gap-3">
                    <div class="text-3xl animate-pulse">⚔️</div>
                    <div class="flex-1">
                        <p class="text-[11px] font-bold text-system-blue uppercase tracking-widest mb-2">Mission Briefing</p>
                        <p class="text-sm text-white font-heading leading-relaxed" id="modal-quest-title">Loading...</p>
                    </div>
                </div>
            </div>

            <!-- Confirmation Message -->
            <div class="space-y-2">
                <p class="text-xs text-text-dim leading-relaxed">
                   Anda akan menerima misi ini. Setelah diterima, Anda bertanggung jawab untuk menyelesaikan tujuan misi dan mengirimkan laporan kemajuan secara berkala.
                </p>
                <div class="flex items-center gap-2 p-3 bg-system-gold/5 border border-system-gold/20 rounded">
                    <span class="text-lg">💡</span>
                    <p class="text-[10px] text-system-gold font-bold uppercase tracking-wider">Are you ready to embark on this mission?</p>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="relative z-10 px-6 py-4 bg-gradient-to-t from-bg-deep/90 to-transparent border-t border-white/5">
            <div class="flex gap-3">
                <button onclick="closeAcceptConfirmation()" class="flex-1 py-3 bg-white/5 border border-white/20 text-white/70 font-heading font-bold text-xs uppercase tracking-widest rounded-lg hover:bg-white/10 hover:text-white transition-all">
                    Cancel
                </button>
                <button onclick="confirmAcceptQuest()" class="flex-1 py-3 bg-gradient-to-r from-system-blue to-system-purple border border-system-blue text-white font-heading font-bold text-xs uppercase tracking-widest rounded-lg hover:shadow-[0_0_25px_rgba(0,168,255,0.6)] transition-all relative overflow-hidden group">
                    <span class="relative z-10">Accept Mission</span>
                    <!-- Shimmer effect -->
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                </button>
            </div>
        </div>

        <!-- Decorative Corners -->
        <div class="absolute top-0 left-0 w-3 h-3 border-t-2 border-l-2 border-system-blue z-20"></div>
        <div class="absolute top-0 right-0 w-3 h-3 border-t-2 border-r-2 border-system-blue z-20"></div>
        <div class="absolute bottom-0 left-0 w-3 h-3 border-b-2 border-l-2 border-system-blue z-20"></div>
        <div class="absolute bottom-0 right-0 w-3 h-3 border-b-2 border-r-2 border-system-blue z-20"></div>
    </div>
</div>

<script>
    let currentMissionId = null;

    function showAcceptConfirmation(missionId, title, rank) {
        currentMissionId = missionId;
        document.getElementById('modal-quest-title').innerText = title;
        document.getElementById('modal-rank-badge').src = '/assets/images/ranks/' + rank.toLowerCase() + '.webp';
        document.getElementById('accept-confirmation-modal').classList.remove('hidden');
    }

    function closeAcceptConfirmation() {
        document.getElementById('accept-confirmation-modal').classList.add('hidden');
        currentMissionId = null;
    }

    function confirmAcceptQuest() {
        if (currentMissionId) {
            document.getElementById('accept-form-' + currentMissionId).submit();
        }
    }

    function openDailyReportModal(title, actionUrl) {
        document.getElementById('modal-mission-title').innerText = title;
        document.getElementById('daily-report-form').action = actionUrl;
        document.getElementById('daily-report-modal').classList.remove('hidden');
    }

    function closeDailyReportModal() {
        document.getElementById('daily-report-modal').classList.add('hidden');
    }

    function openContributionModal(title, actionUrl, currentPercentage) {
        document.getElementById('contrib-mission-title').innerText = title;
        document.getElementById('contribution-form').action = actionUrl;
        document.getElementById('contrib-percentage').value = currentPercentage;
        document.getElementById('contribution-modal').classList.remove('hidden');
    }

    function closeContributionModal() {
        document.getElementById('contribution-modal').classList.add('hidden');
    }
</script>
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Intersection Observer for Scroll Reveal
        const observerOptions = { threshold: 0.1, rootMargin: '0px 0px -50px 0px' };
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);

        document.querySelectorAll('.scroll-reveal').forEach(el => observer.observe(el));
    });
</script>
<style>
    @keyframes spin-slow-custom {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }
    @keyframes scan-slow {
        0% { transform: translateY(-100%); }
        100% { transform: translateY(500%); }
    }
    .animate-spin-slow-custom {
        animation: spin-slow-custom 10s linear infinite;
    }
    .animate-spin-slow {
        animation: spin-slow-custom 3s linear infinite;
    }
    .animate-scan-slow {
        animation: scan-slow 4s linear infinite;
    }
    .mask-gradient {
        mask-image: radial-gradient(circle at center, black 40%, transparent 100%);
        -webkit-mask-image: radial-gradient(circle at center, black 40%, transparent 100%);
    }
</style>
@endpush
@endsection
