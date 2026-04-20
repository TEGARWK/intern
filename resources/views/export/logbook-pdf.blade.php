<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Logbook - {{ $intern->full_name }}</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.3;
            margin: 0;
            padding: 0;
        }
        .header-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 20px;
            font-size: 12pt;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 11pt;
        }
        .info-table td {
            vertical-align: top;
            padding: 2px 0;
        }
        .info-label {
            width: 170px;
            font-weight: bold;
        }
        .info-colon {
            width: 10px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        .data-table th, .data-table td {
            border: 1px solid black;
            padding: 5px 6px;
            vertical-align: middle;
        }
        .data-table th {
            text-align: center;
            font-weight: bold;
            background-color: #f0f0f0;
        }
        .col-hari {
            width: 22mm;
            text-align: center;
            font-weight: bold;
        }
        .col-kegiatan {
            /* auto width */
        }
        .col-waktu {
            width: 18mm;
            text-align: center;
            white-space: nowrap;
        }
        .row-empty {
            color: #999;
            font-style: italic;
        }
        .keterangan {
            font-size: 10.5pt;
            margin-bottom: 30px;
        }
        .keterangan-title {
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 4px;
        }
        .keterangan-list {
            list-style-type: none;
            padding-left: 0;
            margin-top: 0;
        }
        .keterangan-list li {
            position: relative;
            padding-left: 0;
            margin-bottom: 3px;
            font-family: 'Times New Roman', Times, serif;
        }
        .keterangan-list li::before {
            content: "";
            position: absolute;
            left: 0;
            top: 0;
            font-weight: bold;
        }
        .signature-section {
            width: 100%;
        }
        .signature-box {
            width: 60mm;
            float: right;
            text-align: left;
        }
        .clear {
            clear: both;
        }
    </style>
</head>
<body>

    <div class="header-title">
        {{ strtoupper($intern->school_name ?? 'INSTITUSI') }}<br>
        LAPORAN KEGIATAN &ndash; PROGRAM MAGANG INDUSTRI<br>
        TAHUN AKADEMIK {{ \Carbon\Carbon::parse($weeklyReport->start_date)->format('Y') }}/{{ \Carbon\Carbon::parse($weeklyReport->start_date)->format('Y') + 1 }}
    </div>

    <table class="info-table">
        <tr>
            <td class="info-label">NIM / Nama</td>
            <td class="info-colon">:</td>
            <td>{{ $intern->intern_code ?? '........................' }} / {{ $intern->full_name ?? $intern->user->name }}</td>
        </tr>
        <tr>
            <td class="info-label">Jurusan / Program Studi</td>
            <td class="info-colon">:</td>
            <td>{{ $intern->major ?? '-' }} / {{ $intern->study_program ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Industri</td>
            <td class="info-colon">:</td>
            <td>{{ "PT. Aplikasi Dagang Teknologi Indonesia"?? '..............................................' }}</td>
        </tr>
        <tr>
            <td class="info-label">Minggu ke</td>
            <td class="info-colon">:</td>
            <td>{{ (int) $weeklyReport->week_number }}, tanggal {{ \Carbon\Carbon::parse($weeklyReport->start_date)->locale('id')->translatedFormat('d F Y') }} s/d {{ \Carbon\Carbon::parse($weeklyReport->end_date)->locale('id')->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th rowspan="2" class="col-hari">Hari</th>
                <th rowspan="2" class="col-kegiatan">Kegiatan / Pekerjaan</th>
                <th colspan="2">Waktu</th>
            </tr>
            <tr>
                <th class="col-waktu">Mulai</th>
                <th class="col-waktu">Selesai</th>
            </tr>
        </thead>
        <tbody>
            @php
                $days = [
                    'Monday'    => 'SENIN',
                    'Tuesday'   => 'SELASA',
                    'Wednesday' => 'RABU',
                    'Thursday'  => 'KAMIS',
                    'Friday'    => "JUM'AT",
                ];

                // Group daily logs by Day Name, sorted by start_time
                $groupedLogs = [];
                foreach($weeklyReport->dailyLogs->sortBy('start_time') as $log) {
                    $dayName = \Carbon\Carbon::parse($log->date)->englishDayOfWeek;
                    $groupedLogs[$dayName][] = $log;
                }

                // Minimum blank rows per day when no/few activities
                $minRows = 3;
            @endphp

            @foreach($days as $eng => $ind)
                @php
                    $logsForDay = $groupedLogs[$eng] ?? [];
                    $rowCount = max(count($logsForDay), $minRows);
                @endphp

                @if(count($logsForDay) === 0)
                    {{-- No activities: render minRows empty rows, day cell spans all --}}
                    @for($r = 0; $r < $minRows; $r++)
                        <tr>
                            @if($r === 0)
                                <td class="col-hari" rowspan="{{ $minRows }}">{{ $ind }}</td>
                            @endif
                            <td class="col-kegiatan"></td>
                            <td class="col-waktu"></td>
                            <td class="col-waktu"></td>
                        </tr>
                    @endfor
                @else
                    {{-- Has activities: one row per activity, day cell spans all --}}
                    @foreach($logsForDay as $idx => $log)
                        <tr>
                            @if($idx === 0)
                                <td class="col-hari" rowspan="{{ $rowCount }}">{{ $ind }}</td>
                            @endif
                            <td class="col-kegiatan">{{ $log->activity }}</td>
                            <td class="col-waktu">{{ \Carbon\Carbon::parse($log->start_time)->format('H.i') }}</td>
                            <td class="col-waktu">{{ \Carbon\Carbon::parse($log->end_time)->format('H.i') }}</td>
                        </tr>
                    @endforeach
                    {{-- Fill blank rows if fewer than minRows --}}
                    @for($r = count($logsForDay); $r < $minRows; $r++)
                        <tr>
                            <td class="col-kegiatan"></td>
                            <td class="col-waktu"></td>
                            <td class="col-waktu"></td>
                        </tr>
                    @endfor
                @endif
            @endforeach
        </tbody>
    </table>

    <div class="keterangan">
        <div class="keterangan-title">Keterangan :</div>
        <ul class="keterangan-list">
            <li><span style="font-family: 'DejaVu Sans', sans-serif;">&#10003;</span> Laporan diketik dan bisa lebih dari satu halaman</li>
            <li><span style="font-family: 'DejaVu Sans', sans-serif;">&#10003;</span> Laporan kegiatan selama satu bulan dikirim kepada dosen pembimbing (via email, wa, atau drive) pada minggu terakhir di setiap bulannya (bersamaan dengan salinan form daftar hadir mahasiswa)</li>
        </ul>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            @if($weeklyReport->reviewed_at)
                {{ \Carbon\Carbon::parse($weeklyReport->reviewed_at)->locale('id')->translatedFormat('d F Y') }}<br>
            @else
                ................................, ................... {{ date('Y') }}<br>
            @endif
            Pembimbing Industri,<br>
            <br>
            @php
                $stampPath = $intern->batch->company_stamp_path ?? null;
                $supervisor = $intern->batch->supervisor_name ?? null;
                $supervisorTitle = $intern->batch->supervisor_title ?? null;
            @endphp
            @if($stampPath)
                <img src="{{ public_path('storage/' . $stampPath) }}" 
                     style="width: 90px; height: 90px; object-fit: contain; opacity: 0.85; margin: 2px 0;"
                     alt="Cap Perusahaan"><br>
            @else
                <br><br><br>
                <span style="color:#cccccc; font-style:italic; font-size:9pt;">(ttd + stempel)</span><br>
            @endif
            <br>
            @if($supervisor)
                <u>{{ $supervisor }}</u><br>
                {{ $supervisorTitle ?? '........................................' }}
            @else
                <u>(Nama Lengkap)........................</u><br>
                Jabatan ........................................
            @endif
        </div>
        <div class="clear"></div>
    </div>

</body>
</html>
