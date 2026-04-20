@extends('layouts.app')

@section('content')
<div class="space-y-6 pb-12">
    <!-- Header -->
    <div class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.interns.index') }}" class="p-2 text-white/50 hover:text-white transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h1 class="text-xl font-bold text-white">{{ $intern->full_name }}</h1>
            <span class="px-3 py-1 text-xs font-bold rounded-full {{ $intern->status === 'active' ? 'bg-green-500/20 text-green-400' : ($intern->status === 'graduated' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-red-500/20 text-red-400') }}">{{ strtoupper($intern->status) }}</span>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.interns.edit', $intern->id) }}" class="px-4 py-2 bg-white/10 text-sm text-white rounded-lg hover:bg-white/20">Edit</a>
            @if($intern->status === 'active')
                <form action="{{ route('admin.interns.migrate', $intern->id) }}" method="POST" onsubmit="return confirm('Promote?')">
                    @csrf
                    <button class="px-4 py-2 bg-system-gold text-sm text-black font-bold rounded-lg">Alumni</button>
                </form>
            @endif
        </div>
    </div>

    <!-- Profile Section -->
    <div class="flex flex-col lg:flex-row gap-6">
        <!-- Photo & Basic -->
        <div class="lg:w-64 shrink-0">
            <div class="bg-white/5 rounded-xl p-4 text-center">
                <div class="w-32 h-32 mx-auto rounded-xl overflow-hidden bg-black mb-4">
                    @if($intern->photo_path)
                        <img src="{{ asset('storage/'.$intern->photo_path) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-4xl text-white/20">?</div>
                    @endif
                </div>
                <p class="text-sm text-text-dim font-mono">{{ $intern->intern_code }}</p>
                <div class="mt-3 inline-block px-4 py-1 rounded-lg border text-sm font-bold
                    {{ $intern->rank === 'S' ? 'border-yellow-500 text-yellow-500' : 
                       ($intern->rank === 'A' ? 'border-red-500 text-red-500' : 
                       ($intern->rank === 'B' ? 'border-purple-500 text-purple-500' : 'border-blue-500 text-blue-500')) }}">
                    RANK {{ $intern->rank }}
                </div>
                <a href="{{ route('admin.interns.id_card', $intern->id) }}" class="mt-4 flex items-center justify-center gap-2 w-full py-2 bg-system-blue text-sm text-white rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    ID Card
                </a>
            </div>
        </div>

        <!-- Stats -->
        <div class="flex-1 grid grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="bg-white/5 rounded-xl p-4">
                <p class="text-xs text-text-dim mb-1">Total XP</p>
                <p class="text-2xl font-bold text-white">{{ number_format($intern->pointsLogs()->sum('points')) }}</p>
            </div>
            <div class="bg-white/5 rounded-xl p-4">
                <p class="text-xs text-text-dim mb-1">Missions</p>
                <p class="text-2xl font-bold text-white">{{ $intern->missionMembers()->where('status', 'approved')->count() }}</p>
            </div>
            <div class="bg-white/5 rounded-xl p-4">
                <p class="text-xs text-text-dim mb-1">Attendance</p>
                @php $attendanceCount = \App\Models\AttendanceLog::where('intern_id', $intern->id)->where('scan_type', 'check_in')->count(); @endphp
                <p class="text-2xl font-bold text-white">{{ $attendanceCount }}</p>
            </div>
            <div class="bg-white/5 rounded-xl p-4">
                <p class="text-xs text-text-dim mb-1">Balance</p>
                <p class="text-xl font-bold text-white">Rp {{ number_format($intern->wallets()->sum('balance'), 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Details Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Info -->
        <div class="bg-white/5 rounded-xl p-5">
            <h3 class="text-sm font-bold text-white mb-4">Info</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-text-dim">Batch</span><span class="text-white">{{ $intern->batch->name }}</span></div>
                <div class="flex justify-between"><span class="text-text-dim">School</span><span class="text-white">{{ $intern->school_name ?? '-' }}</span></div>
                <div class="flex justify-between"><span class="text-text-dim">Email</span><span class="text-system-blue">{{ $intern->user->email }}</span></div>
                <div class="flex justify-between"><span class="text-text-dim">Phone</span><span class="text-white">{{ $intern->phone_number ?? '-' }}</span></div>
                <div class="flex justify-between"><span class="text-text-dim">WhatsApp</span><span class="text-white">{{ $intern->whatsapp_number ?? '-' }}</span></div>
                <div class="flex justify-between"><span class="text-text-dim">Instagram</span><span class="text-white">{{ $intern->instagram_username ? '@'.$intern->instagram_username : '-' }}</span></div>
                <div class="flex justify-between"><span class="text-text-dim">Joined</span><span class="text-white">{{ $intern->joined_at?->format('d M Y') ?? '-' }}</span></div>
            </div>
        </div>

        <!-- Wallets -->
        <div class="bg-white/5 rounded-xl p-5">
            <h3 class="text-sm font-bold text-white mb-4">Wallets</h3>
            @if($intern->wallets->count() > 0)
                <div class="space-y-2">
                    @foreach($intern->wallets as $wallet)
                        <div class="flex justify-between text-sm p-2 bg-white/5 rounded-lg">
                            <span class="text-white">{{ ucfirst($wallet->type) }}</span>
                            <span class="font-bold {{ $wallet->type === 'farewell' ? 'text-secondary' : 'text-system-gold' }}">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-text-dim">No wallets</p>
            @endif
        </div>

        <!-- Activity -->
        <div class="bg-white/5 rounded-xl p-5">
            <h3 class="text-sm font-bold text-white mb-4">Recent Activity</h3>
            <div class="space-y-2 max-h-48 overflow-y-auto">
                @forelse($intern->pointsLogs()->latest()->limit(10)->get() as $log)
                    <div class="flex items-center gap-3 text-sm p-2 bg-white/5 rounded-lg">
                        <span class="font-bold {{ $log->points > 0 ? 'text-green-400' : 'text-red-400' }}">{{ $log->points > 0 ? '+' : '' }}{{ $log->points }}</span>
                        <span class="text-white truncate flex-1">{{ ucwords(str_replace('_', ' ', $log->source)) }}</span>
                        <span class="text-text-dim text-xs">{{ $log->created_at->diffForHumans(null, true) }}</span>
                    </div>
                @empty
                    <p class="text-sm text-text-dim">No activity</p>
                @endforelse
            </div>
        </div>
        
        <!-- Weekly Logs -->
        <div class="bg-white/5 rounded-xl p-5">
            <h3 class="text-sm font-bold text-system-blue mb-4">Weekly Logbook</h3>
            <div class="space-y-2 max-h-48 overflow-y-auto custom-scrollbar pr-2">
                @forelse($intern->weeklyReports ?? [] as $report)
                    <div class="bg-white/5 p-3 rounded-lg border border-white/10 hover:border-system-blue/30 transition-all group">
                        <div class="flex justify-between items-start mb-1">
                            <span class="text-xs text-white">Week {{ $report->week_number }}</span>
                            <span class="text-[9px] font-bold uppercase px-2 py-0.5 rounded border 
                                {{ $report->status == 'approved' ? 'bg-green-500/10 border-green-500/30 text-green-400' : 
                                  ($report->status == 'revision' ? 'bg-system-danger/10 border-system-danger/30 text-system-danger' : 
                                  'bg-system-blue/10 border-system-blue/30 text-system-blue') }}">
                                {{ $report->status }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between mt-2">
                            <span class="text-[10px] text-text-dim font-mono">{{ $report->start_date->format('d M') }} - {{ $report->end_date->format('d M') }}</span>
                            @if(in_array($report->status, ['submitted', 'approved', 'revision']))
                                <a href="{{ route('admin.logbook.show', $report->id) }}" class="text-[9px] font-bold text-system-blue hover:text-white uppercase px-2 py-1 bg-white/5 rounded hover:bg-system-blue/20 transition-colors">
                                    INSPECT >
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-[10px] text-text-dim text-center mt-6 uppercase tracking-widest opacity-50">No logbooks submitted</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
