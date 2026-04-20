@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6 animate-system-boot pb-20">
    <!-- Header -->
    <div class="border-b border-white/10 pb-4">
        <h1 class="text-3xl font-heading font-bold text-white flex items-center gap-2">
            <span class="w-1.5 h-8 bg-system-blue shadow-[0_0_15px_#3B82F6]"></span>
            REQUEST_OVERRIDE
        </h1>
        <p class="text-xs text-text-dim font-heading uppercase tracking-widest mt-1">Personnel Absence Authorization // Transmission Hub</p>
    </div>

    <!-- Request Form -->
    <div class="glass-panel p-8 rounded-3xl border-t border-white/10 shadow-2xl">
        <form action="{{ route('intern.leave.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Type -->
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim ml-1 tracking-widest">Protocol_Type</label>
                    <select name="type" required class="w-full bg-bg-deep border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-system-blue focus:ring-1 focus:ring-system-blue outline-none transition-all">
                        <option value="permission">Izin (Keperluan Penting)</option>
                        <option value="sick">Sakit (Medical / Sick Leave)</option>
                        <option value="other">Other Operational Reasons</option>
                    </select>
                </div>

                <!-- Attachment -->
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim ml-1 tracking-widest">Evidence_File (Optional)</label>
                    <div class="relative group">
                        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" 
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="w-full bg-bg-deep border border-dashed border-white/20 rounded-xl px-4 py-3 text-sm text-text-dim flex items-center justify-between group-hover:border-system-blue transition-all">
                            <span class="truncate">Select PDF/Image...</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                        </div>
                    </div>
                </div>

                <!-- Dates -->
                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim ml-1 tracking-widest">Deployment_Start</label>
                    <input type="date" name="start_date" required min="{{ date('Y-m-d') }}"
                        class="w-full bg-bg-deep border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] uppercase font-bold text-text-dim ml-1 tracking-widest">Deployment_End</label>
                    <input type="date" name="end_date" required min="{{ date('Y-m-d') }}"
                        class="w-full bg-bg-deep border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all">
                </div>
            </div>

            <!-- Reason -->
            <div class="space-y-2">
                <label class="text-[10px] uppercase font-bold text-text-dim ml-1 tracking-widest">Authorization_Context (Reason)</label>
                <textarea name="reason" required 
                    class="w-full bg-bg-deep border border-white/10 rounded-xl px-4 py-3 text-sm text-white focus:border-system-blue outline-none transition-all h-32 resize-none"
                    placeholder="Describe the operational necessity for this absence..."></textarea>
            </div>

            <!-- Warning/Alert -->
            <div class="p-4 bg-system-blue/10 border-l-4 border-system-blue rounded-lg">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-system-blue mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-[11px] text-system-blue leading-relaxed font-bold uppercase tracking-tighter">
                        Command Disclosure: Approved leave records ensure 0 XP status (Neutral Zone) and bypass automated absentee penalties. All requests are logged in the audit trail.
                    </p>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center gap-4 pt-4">
                <a href="{{ route('intern.leave.index') }}" class="flex-1 px-8 py-4 bg-white/5 border border-white/10 rounded-2xl text-xs font-bold text-text-dim uppercase text-center hover:bg-white/10 transition-all">
                    Abort_Transmission
                </a>
                <button type="submit" class="flex-1 px-8 py-4 bg-system-blue text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:scale-105 transition-all shadow-[0_0_30px_rgba(59,130,246,0.3)]">
                    EXECUTE_REQUEST
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Simple file name display
    document.querySelector('input[type="file"]').addEventListener('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : "Select PDF/Image...";
        e.target.nextElementSibling.querySelector('span').innerText = fileName;
    });
</script>
@endsection
