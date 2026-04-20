@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold shadow-[0_0_15px_#FFD700]"></span>
                RANK_REWARD_CONFIG
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Configure rewards for operative advancements</p>
        </div>
        
        <div class="flex gap-2">
            <a href="{{ route('admin.rank_rewards.claims') }}" class="px-4 py-2 bg-white/5 border border-white/10 text-xs font-heading font-bold text-text-dim rounded uppercase tracking-widest hover:text-white transition-all">
                View_Claims
            </a>
            <button onclick="document.getElementById('reward-modal').classList.remove('hidden')" class="px-4 py-2 bg-system-gold text-xs font-heading font-bold text-bg-deep rounded uppercase tracking-widest hover:shadow-[0_0_15px_#FFD700] transition-all">
                Add_Reward
            </button>
        </div>
    </div>

    <!-- Rewards List -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        @foreach($rewards as $reward)
            <div class="glass-panel p-6 rounded-2xl relative overflow-hidden group border {{ $reward->rank_name === 'S' ? 'border-system-gold/30' : 'border-white/5' }}">
                <div class="absolute top-0 right-0 p-4">
                    <span class="text-5xl font-gothic font-bold opacity-10 {{ $reward->rank_name === 'S' ? 'text-system-gold' : 'text-white' }}">{{ $reward->rank_name }}</span>
                </div>
                
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-lg bg-white/5 flex items-center justify-center border border-white/10">
                        @if($reward->reward_type === 'money')
                            <svg class="w-6 h-6 text-system-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @else
                            <svg class="w-6 h-6 text-system-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        @endif
                    </div>
                    
                    <div class="flex-grow">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="px-1.5 py-0.5 border border-white/20 text-[9px] uppercase tracking-widest rounded text-text-dim">
                                {{ $reward->rank_name }}-RANK
                            </span>
                            <span class="text-[10px] uppercase font-bold text-{{ $reward->reward_type === 'money' ? 'system-gold' : 'system-blue' }}">
                                {{ $reward->reward_type === 'money' ? 'Financial Credit' : 'Tactical Gear' }}
                            </span>
                        </div>
                        <h3 class="text-xl font-heading font-bold text-white">{{ $reward->reward_value }}</h3>
                        <p class="text-xs text-text-dim mt-2 leading-relaxed">{{ $reward->description ?? 'No extra data provided.' }}</p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2 border-t border-white/5 pt-4">
                    <form action="{{ route('admin.rank_rewards.destroy', $reward->id) }}" method="POST" onsubmit="return confirm('Terminate this protocol?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="p-2 text-text-dim hover:text-system-danger transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    @if($rewards->isEmpty())
        <div class="glass-panel p-12 text-center rounded-2xl">
            <p class="text-text-dim italic">NO_RANK_REWARDS_CONFIGURED</p>
        </div>
    @endif
</div>

<!-- Add Reward Modal -->
<div id="reward-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4 bg-bg-deep/80 backdrop-blur-xl">
    <div class="glass-panel w-full max-w-lg p-8 rounded-2xl border border-system-gold/30 shadow-[0_0_50px_rgba(0,0,0,0.5)]">
        <h2 class="text-xl font-heading font-bold text-white uppercase tracking-widest mb-6">Initialize_Reward_Protocol</h2>
        
        <form action="{{ route('admin.rank_rewards.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim">Rank_Target</label>
                    <select name="rank_name" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-gold">
                        <option value="D">D-RANK</option>
                        <option value="C">C-RANK</option>
                        <option value="B">B-RANK</option>
                        <option value="A">A-RANK</option>
                        <option value="S">S-RANK</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim">Reward_Type</label>
                    <select name="reward_type" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-gold">
                        <option value="money">Money (Auto-Payout)</option>
                        <option value="item">Item (Needs Claim)</option>
                    </select>
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] uppercase font-bold text-text-dim">Reward_Value (Amount or Name)</label>
                <input type="text" name="reward_value" required placeholder="e.g. 50000 or Legendary Hoodie"
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all">
            </div>

            <div class="space-y-2">
                <label class="text-[10px] uppercase font-bold text-text-dim">Mission_Brief (Description)</label>
                <textarea name="description" rows="3" placeholder="Details about this reward..."
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-gold outline-none transition-all"></textarea>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="button" onclick="document.getElementById('reward-modal').classList.add('hidden')" class="flex-1 py-4 bg-white/5 border border-white/10 text-xs font-bold text-white uppercase rounded-xl hover:bg-white/10 transition-all">Abort</button>
                <button type="submit" class="flex-1 py-4 bg-system-gold text-xs font-bold text-bg-deep uppercase rounded-xl hover:shadow-[0_0_20px_#FFD700] transition-all">Initialize</button>
            </div>
        </form>
    </div>
</div>
@endsection
