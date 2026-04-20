@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-8 animate-system-boot">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-primary/30 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-primary"></span>
                MISSION_AUDIT
            </h1>
            <p class="text-sm text-text-dim font-heading uppercase tracking-widest mt-1">Reviewing Submission from: <span class="text-white">{{ $missionMember->intern->user->name }}</span></p>
        </div>
        <div class="text-right">
            <span class="px-3 py-1 bg-system-blue/20 text-system-blue border border-system-blue/30 rounded text-[10px] font-bold uppercase tracking-widest">
                PENDING_VERIFICATION
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- left: Mission Details -->
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-panel p-6 rounded-2xl relative overflow-hidden bg-gradient-to-br from-bg-glass to-white/5">
                <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-4">Objective Details</h3>
                <h2 class="text-2xl font-heading font-bold text-white mb-2 uppercase">{{ $missionMember->mission->title }}</h2>
                <p class="text-sm text-text-dim leading-relaxed mb-6">{{ $missionMember->mission->description }}</p>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 bg-black/20 rounded border border-white/5">
                        <span class="block text-[8px] uppercase text-text-dim mb-1">Rank_Reward</span>
                        <span class="text-lg font-heading font-bold text-system-blue">{{ $missionMember->mission->rank }}</span>
                    </div>
                    <div class="p-4 bg-black/20 rounded border border-white/5">
                        <span class="block text-[8px] uppercase text-text-dim mb-1">XP_Payout</span>
                        <span class="text-lg font-heading font-bold text-system-gold">{{ number_format($missionMember->mission->xp_reward) }} XP</span>
                    </div>
                </div>
            </div>

            <!-- Submission Proof -->
            <div class="glass-panel p-6 rounded-2xl border-l-4 border-l-system-blue">
                <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6">Execution Evidence</h3>
                
                @foreach($missionMember->submissions as $sub)
                    <div class="space-y-6">
                        <div class="bg-black/40 p-5 rounded-xl border border-white/5 font-mono text-xs text-white/80 leading-loose">
                            <span class="text-system-blue mb-2 block">// REPORT_LOG</span>
                            {{ $sub->submission_text }}
                        </div>

                        @if($sub->submission_link)
                            <a href="{{ $sub->submission_link }}" target="_blank" class="flex items-center gap-3 p-4 bg-system-blue/10 border border-system-blue/30 rounded-xl hover:bg-system-blue/20 transition-all group">
                                <div class="w-10 h-10 rounded-lg bg-system-blue/20 flex items-center justify-center text-system-blue group-hover:scale-110 transition-transform">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                </div>
                                <div>
                                    <p class="text-[10px] uppercase font-bold text-system-blue">External_Asset_Link</p>
                                    <p class="text-xs text-white truncate max-w-xs">{{ $sub->submission_link }}</p>
                                </div>
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Action Center -->
        <div class="space-y-6">
            <div class="glass-panel p-6 rounded-2xl bg-gradient-to-b from-bg-glass to-primary/5">
                <h3 class="text-xs font-heading font-bold uppercase tracking-widest text-text-dim mb-6">Transaction Meta</h3>
                
                <div class="space-y-4">
                    @php $projected = $missionMember->calculated_rewards; @endphp
                    <div class="flex justify-between items-center py-2 border-b border-white/5">
                        <span class="text-[10px] text-text-dim uppercase tracking-widest">Share Portion</span>
                        <span class="text-xs font-bold text-system-gold">{{ number_format($missionMember->contribution_percentage) }}%</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-white/5">
                        <span class="text-[10px] text-text-dim uppercase tracking-widest">XP Portion</span>
                        <span class="text-xs font-bold text-white">{{ number_format($projected['xp']) }} XP</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-white/5">
                        <span class="text-[10px] text-text-dim uppercase tracking-widest">Personal Payout</span>
                        <span class="text-xs font-bold text-white">Rp {{ number_format($projected['personal'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-white/5">
                        <span class="text-[10px] text-text-dim uppercase tracking-widest">Savings Deposit</span>
                        <span class="text-xs font-bold text-secondary">Rp {{ number_format($projected['farewell'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-2">
                        <span class="text-[10px] text-text-dim uppercase tracking-widest">Total Value Share</span>
                        <span class="text-lg font-heading font-bold text-white">Rp {{ number_format($projected['total'], 0, ',', '.') }}</span>
                    </div>
                </div>

                <div class="mt-8 space-y-3">
                    <form action="{{ route('admin.missions.process', [$missionMember->id, 'approve']) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-primary text-white font-heading font-bold py-4 rounded-xl uppercase tracking-widest shadow-[0_10px_20px_rgba(230,30,37,0.3)] hover:shadow-[0_15px_30px_rgba(230,30,37,0.5)] transition-all">
                            Approve Objective
                        </button>
                    </form>

                    <form action="{{ route('admin.missions.process', [$missionMember->id, 'reject']) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-white/5 border border-white/10 text-white/50 font-heading font-bold py-3 rounded-xl uppercase tracking-widest hover:bg-system-danger/10 hover:border-system-danger hover:text-system-danger transition-all">
                            Reject Data
                        </button>
                    </form>
                </div>
            </div>

            <div class="p-6 bg-white/5 rounded-2xl border border-white/10 text-center">
                <p class="text-[10px] text-text-dim leading-relaxed">
                    By approving this objective, you authorize the immediate disbursement of XP and monetary rewards to the intern's digital ledger.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
