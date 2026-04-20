@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#00A8FF]"></span>
                ACHIEVEMENT_COMMAND
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Global Leaderboard // XP Scaling // Operative Ranks</p>
        </div>
        
        <button onclick="document.getElementById('xp-modal').classList.remove('hidden')" class="px-4 py-2 bg-system-blue text-xs font-heading font-bold text-white rounded uppercase tracking-widest hover:shadow-[0_0_15px_#00A8FF] transition-all">
            Calibrate_XP
        </button>
    </div>

    <!-- Filters -->
    <div class="glass-panel p-4 rounded-xl">
        <form action="{{ route('admin.gamification.index') }}" method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Operative..." 
                    class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-blue">
            </div>
            <div class="w-48">
                <select name="batch_id" class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-system-blue">
                    <option value="">All Batches</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>{{ $batch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="w-24">
                <select name="per_page" class="w-full bg-bg-deep border border-white/10 rounded-lg px-2 py-2 text-xs text-white outline-none focus:border-system-blue text-center" onchange="this.form.submit()">
                    <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 Rows</option>
                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 Rows</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 Rows</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 Rows</option>
                </select>
            </div>
            <button type="submit" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-[10px] font-bold text-white uppercase hover:bg-white/10 transition-all">
                Update_Feed
            </button>
        </form>
    </div>

    <!-- Leaderboard Table -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10">
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Rank #</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Operative</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Sector</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Experience_XP</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest text-right">Class</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($interns as $index => $intern)
                        @php
                            $rank = $intern->rank;
                            $pageOffset = ($interns->currentPage() - 1) * $interns->perPage();
                            $actualIndex = $pageOffset + $index + 1;
                        @endphp
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="p-4">
                                <span class="text-xl font-heading font-bold {{ $actualIndex <= 3 ? 'text-system-gold text-glow-gold' : 'text-white/20' }}">
                                    #{{ sprintf('%02d', $actualIndex) }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded border border-white/10 bg-bg-deep flex items-center justify-center font-bold text-xs text-white/20">
                                        @if($intern->photo_path)
                                            <img src="{{ asset('storage/'.$intern->photo_path) }}" class="w-full h-full object-cover">
                                        @else
                                            ?
                                        @endif
                                    </div>
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-white group-hover:text-system-blue transition-colors">{{ $intern->user->name }}</span>
                                        <span class="text-[9px] text-text-dim font-mono">{{ $intern->intern_code }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="text-[10px] text-text-dim uppercase font-bold">{{ $intern->batch->name }}</span>
                            </td>
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-white">{{ number_format($intern->total_points) }} XP</span>
                                    <div class="w-32 h-1 bg-white/5 rounded-full mt-1 overflow-hidden">
                                        <div class="h-full bg-system-blue" style="width: {{ min(($intern->total_points/5000)*100, 100) }}%"></div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-right flex items-center justify-end gap-3">
                                <form action="{{ route('admin.gamification.toggle_special', $intern->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" title="Manual Rank Toggle" class="p-2 rounded border border-white/5 hover:border-system-gold/50 hover:bg-system-gold/10 transition-all">
                                        <svg class="w-4 h-4 {{ $intern->special_rank === 'S' ? 'text-system-gold' : 'text-white/20' }}" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M5 4a2 2 0 012-2h6a2 2 0 012 2v14l-5-2.5L5 18V4z"></path>
                                        </svg>
                                    </button>
                                </form>
                                <span class="w-10 h-10 inline-flex items-center justify-center rounded-lg border font-heading font-bold text-lg
                                    {{ $rank === 'S' ? 'text-system-gold border-system-gold/30 bg-system-gold/5 shadow-[0_0_15px_rgba(255,215,0,0.2)]' : 
                                       ($rank === 'A' ? 'text-system-danger border-system-danger/30 bg-system-danger/5' : 
                                       ($rank === 'B' ? 'text-system-purple border-system-purple/30 bg-system-purple/5' :
                                       ($rank === 'C' ? 'text-system-blue border-system-blue/30 bg-system-blue/5' : 'text-text-dim border-white/5 bg-white/5'))) }}">
                                    {{ $rank }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-12 text-center text-sm text-text-dim italic">NO_OPERATIVE_DATA_DETECTED_IN_THIS_REGION</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($interns->hasPages())
            <div class="p-4 border-t border-white/10 bg-white/5">
                {{ $interns->appends(request()->query())->links('pagination::simple-tailwind') }}
            </div>
        @endif
    </div>

    <!-- XP Adjustment Modal -->
    <div id="xp-modal" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4 bg-bg-deep/80 backdrop-blur-md">
        <div class="glass-panel w-full max-w-lg p-8 rounded-2xl border border-system-blue/30">
            <h2 class="text-xl font-heading font-bold text-white uppercase tracking-widest mb-6">Experience_Calibration_Protocol</h2>
            
            <form action="{{ route('admin.gamification.adjust') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim">Target_Operative</label>
                    <select id="intern-select" name="intern_id" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white outline-none focus:border-system-blue">
                        <option value="">Select Operative...</option>
                        @foreach($allInterns as $intern)
                            <option value="{{ $intern->id }}">{{ $intern->user->name }} ({{ $intern->intern_code }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim">Point_Mass (XP)</label>
                    <input type="number" name="points" required placeholder="e.g. 500 or -200"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all font-mono">
                    <p class="text-[8px] text-text-dim uppercase italic">Negative values will reduce operative consciousness (penalty).</p>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim">Reason_For_Shift</label>
                    <input type="text" name="reason" required placeholder="e.g. EXCEPTIONAL_LEADERSHIP"
                        class="w-full bg-bg-deep border border-white/10 rounded-lg px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                </div>

                <div class="flex gap-4 pt-4">
                    <button type="button" onclick="document.getElementById('xp-modal').classList.add('hidden')" class="flex-1 py-4 bg-white/5 border border-white/10 text-xs font-bold text-white uppercase rounded-xl hover:bg-white/10">Abort</button>
                    <button type="submit" class="flex-1 py-4 bg-system-blue text-xs font-bold text-white uppercase rounded-xl hover:shadow-[0_0_20px_#00A8FF]">Execute</button>
                </div>

            </form>
        </div>
    </div>

    <!-- TomSelect Scripts & Styles -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.css" rel="stylesheet">
    <style>
        /* Custom TomSelect Stying for Dark Mode */
        .ts-control {
            background-color: rgb(15 23 42) !important; /* bg-bg-deep */
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: white !important;
            border-radius: 0.5rem !important;
            padding: 0.75rem 1rem !important;
        }
        .ts-dropdown {
            background-color: rgb(15 23 42) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: white !important;
        }
        .ts-dropdown .active {
            background-color: rgba(0, 168, 255, 0.1) !important;
            color: #00A8FF !important;
        }
        .ts-control input {
            color: white !important;
        }
        .ts-wrapper.single .ts-control:after {
            border-color: #64748b transparent transparent transparent !important;
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if(document.getElementById("intern-select")) {
                new TomSelect("#intern-select", {
                    create: false,
                    sortField: {
                        field: "text",
                        direction: "asc"
                    },
                    plugins: ['dropdown_input'],
                    render: {
                        option: function(data, escape) {
                            return '<div class="py-2 px-3 hover:bg-white/5">' + escape(data.text) + '</div>';
                        },
                        item: function(data, escape) {
                            return '<div class="text-white">' + escape(data.text) + '</div>';
                        }
                    }
                });
            }
        });
    </script>
</div>
@endsection
