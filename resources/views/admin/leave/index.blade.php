@extends('layouts.app')

@section('content')
<div class="space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-end gap-4 border-b border-white/10 pb-4">
        <div>
            <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
                <span class="w-1.5 h-8 bg-system-gold shadow-[0_0_15px_#FFD700]"></span>
                LEAVE_PROTOCOL
            </h1>
            <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Personnel Leave Authorization // Sector Bypass</p>
        </div>
        
        <div class="flex items-center gap-4">
            <button onclick="toggleManualEntry()" class="px-4 py-2 bg-system-gold/10 border border-system-gold/50 rounded-lg text-[10px] font-black text-system-gold uppercase hover:bg-system-gold hover:text-bg-deep transition-all">
                Manual_Override
            </button>
        </div>
    </div>

    <!-- Manual Entry Modal/Form (Hidden by default) -->
    <div id="manualEntryContainer" class="hidden glass-panel p-6 rounded-2xl border-l-4 border-l-system-gold animate-system-boot">
        <h4 class="text-xs font-heading font-bold text-white uppercase mb-4">Register Manual Leave Record</h4>
        <form action="{{ route('admin.leave.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @csrf
            <div class="space-y-1">
                <label class="text-[9px] uppercase font-bold text-text-dim">Operative</label>
                <select name="intern_id" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-gold transition-all">
                    <option value="" disabled selected>Select Personnel</option>
                    @foreach($interns as $intern)
                        <option value="{{ $intern->id }}">{{ $intern->user->name }} ({{ $intern->intern_code }})</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1">
                <label class="text-[9px] uppercase font-bold text-text-dim">Status_Type</label>
                <select name="type" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-gold transition-all">
                    <option value="permission">Izin (Keperluan Penting)</option>
                    <option value="sick">Sakit (Sick Leave)</option>
                    <option value="other">Other Protocol</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-[9px] uppercase font-bold text-text-dim">Start_Date</label>
                    <input type="date" name="start_date" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-gold">
                </div>
                <div class="space-y-1">
                    <label class="text-[9px] uppercase font-bold text-text-dim">End_Date</label>
                    <input type="date" name="end_date" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-gold">
                </div>
            </div>
            <div class="md:col-span-3 space-y-1">
                <label class="text-[9px] uppercase font-bold text-text-dim">Authorization_Reason</label>
                <textarea name="reason" required class="w-full bg-bg-deep border border-white/10 rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-system-gold h-20 resize-none" placeholder="Provide operational context..."></textarea>
            </div>
            <div class="md:col-span-3 flex justify-end gap-3 pt-2">
                <button type="button" onclick="toggleManualEntry()" class="px-6 py-2 bg-white/5 border border-white/10 rounded-lg text-xs font-bold text-text-dim uppercase hover:bg-white/10 transition-all">Cancel</button>
                <button type="submit" class="px-8 py-2 bg-system-gold text-bg-deep rounded-lg text-xs font-black uppercase tracking-widest hover:scale-105 transition-all">Authorize_Record</button>
            </div>
        </form>
    </div>

    <!-- Requests Table -->
    <div class="glass-panel rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white/5 border-b border-white/10">
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Personnel</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Type</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Timeline</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Reason</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest">Status</th>
                        <th class="p-4 text-[10px] uppercase font-bold text-text-dim tracking-widest text-right">Protocol_Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($requests as $request)
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="p-4">
                                <div class="flex flex-col">
                                    <span class="text-sm font-bold text-white">{{ $request->intern->full_name }}</span>
                                    <span class="text-[10px] text-text-dim font-mono tracking-tighter">{{ $request->intern->intern_code }}</span>
                                </div>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[8px] font-bold border 
                                    {{ $request->type === 'sick' ? 'bg-system-blue/10 text-system-blue border-system-blue/30' : 'bg-system-gold/10 text-system-gold border-system-gold/30' }}">
                                    {{ strtoupper($request->type) }}
                                </span>
                            </td>
                            <td class="p-4">
                                <div class="text-xs font-mono text-white">
                                    {{ $request->start_date->format('d M') }} — {{ $request->end_date->format('d M Y') }}
                                </div>
                                <span class="text-[8px] text-text-dim uppercase tracking-tighter">
                                    {{ $request->start_date->diffInDays($request->end_date) + 1 }} Cycle(s)
                                </span>
                            </td>
                            <td class="p-4 max-w-xs">
                                <p class="text-xs text-text-dim truncate" title="{{ $request->reason }}">{{ $request->reason }}</p>
                                @if($request->attachment_path)
                                    <a href="{{ Storage::url($request->attachment_path) }}" target="_blank" class="mt-1 inline-flex items-center gap-1 text-[8px] text-system-blue font-bold uppercase hover:underline">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                        View_Evidence
                                    </a>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 rounded text-[8px] font-bold border
                                    {{ $request->status === 'approved' ? 'bg-green-500/10 text-green-500 border-green-500/30' : 
                                       ($request->status === 'rejected' ? 'bg-system-danger/10 text-system-danger border-system-danger/30' : 
                                       'bg-white/5 text-system-gold border-system-gold/50 animate-pulse') }}">
                                    {{ strtoupper($request->status) }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                @if($request->status === 'pending')
                                    <div class="flex justify-end gap-2">
                                        <button onclick="openApprovalModal('approve', {{ $request->id }})" class="px-3 py-1 bg-green-500 text-white text-[9px] font-bold rounded uppercase hover:bg-green-600 transition-all">Authorize</button>
                                        <button onclick="openApprovalModal('reject', {{ $request->id }})" class="px-3 py-1 bg-system-danger text-white text-[9px] font-bold rounded uppercase hover:bg-red-600 transition-all">Deny</button>
                                    </div>
                                @else
                                    <div class="text-[8px] text-text-dim uppercase flex flex-col items-end">
                                        <span>PROCESSED_BY: {{ $request->approver->name ?? 'SYSTEM' }}</span>
                                        @if($request->admin_notes)
                                            <span class="italic truncate w-32 text-right">"{{ $request->admin_notes }}"</span>
                                        @endif
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-12 text-center text-sm text-text-dim italic">NO_LEAVE_REQUESTS_IN_QUEUE</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($requests->hasPages())
            <div class="p-4 bg-white/5 border-t border-white/10">
                {{ $requests->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <!-- Approval Modal (Simplistic) -->
    <div id="approvalModal" class="fixed inset-0 bg-bg-deep/90 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
        <div class="glass-panel p-8 rounded-3xl w-full max-w-md border-t-4" id="modalBorder">
            <h3 id="modalTitle" class="text-2xl font-heading font-black italic text-white uppercase mb-2">Authorize Request</h3>
            <p class="text-sm text-text-dim mb-6">Final validation required before sector override.</p>
            
            <form id="approvalForm" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <label class="text-[9px] uppercase font-bold text-text-dim">Log_Notes</label>
                    <textarea name="admin_notes" class="w-full bg-bg-deep border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-system-gold outline-none h-32 resize-none" placeholder="Enter administrative notes..."></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <button type="button" onclick="closeApprovalModal()" class="w-full py-4 bg-white/5 rounded-xl text-xs font-bold text-text-dim uppercase hover:bg-white/10 transition-all">Cancel</button>
                    <button type="submit" id="submitBtn" class="w-full py-4 rounded-xl text-xs font-black uppercase tracking-widest hover:scale-105 transition-all text-white">Execute_Command</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleManualEntry() {
        document.getElementById('manualEntryContainer').classList.toggle('hidden');
    }

    function openApprovalModal(action, id) {
        const modal = document.getElementById('approvalModal');
        const form = document.getElementById('approvalForm');
        const title = document.getElementById('modalTitle');
        const border = document.getElementById('modalBorder');
        const btn = document.getElementById('submitBtn');
        
        if (action === 'approve') {
            form.action = `/admin/leave/${id}/approve`;
            title.innerText = 'Authorize_Request';
            border.className = 'glass-panel p-8 rounded-3xl w-full max-w-md border-t-4 border-t-green-500';
            btn.className = 'w-full py-4 rounded-xl text-xs font-black uppercase tracking-widest hover:scale-105 transition-all text-white bg-green-500';
            btn.innerText = 'Confirm_Authorization';
        } else {
            form.action = `/admin/leave/${id}/reject`;
            title.innerText = 'Deny_Operation';
            border.className = 'glass-panel p-8 rounded-3xl w-full max-w-md border-t-4 border-t-system-danger';
            btn.className = 'w-full py-4 rounded-xl text-xs font-black uppercase tracking-widest hover:scale-105 transition-all text-white bg-system-danger';
            btn.innerText = 'Reject_Transmission';
        }
        
        modal.classList.remove('hidden');
    }

    function closeApprovalModal() {
        document.getElementById('approvalModal').classList.add('hidden');
    }
</script>
@endsection
