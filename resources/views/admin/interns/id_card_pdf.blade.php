<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>HUNTER LICENSE - {{ $intern->intern_code }}</title>
    <style>
        /* === RESET & PAGE SETUP === */
        @page { margin: 0; padding: 0; }
        body { 
            margin: 0; 
            padding: 0; 
            background-color: #02040a; 
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: white;
            -webkit-print-color-adjust: exact;
        }

        /* === MAIN CARD CONTAINER === */
        .card-container {
            width: 350px; /* Lebar standar ID Card Portrait */
            height: 600px;
            margin: 0 auto;
            position: relative;
            background-color: #050914; /* Deep Abyss Background */
            overflow: hidden;
            border: 1px solid #1e293b;
        }

        /* === BACKGROUND ELEMENTS === */
        /* Hexagon Pattern (Simulasi CSS) */
        .bg-hex {
            position: absolute; inset: 0;
            background-image: radial-gradient(circle, rgba(30, 41, 59, 0.3) 1px, transparent 1px);
            background-size: 20px 20px;
            opacity: 0.5;
            z-index: 0;
        }
        
        /* Blue Aura Glow (Top) */
        .glow-top {
            position: absolute; top: -100px; left: -50px;
            width: 400px; height: 300px;
            background: radial-gradient(circle, rgba(0, 168, 255, 0.1) 0%, transparent 70%);
            z-index: 0;
        }

        /* === HEADER === */
        .header {
            position: absolute; top: 30px; left: 25px; right: 25px;
            height: 30px;
            z-index: 10;
        }
        
        .brand-logo {
            float: left;
            font-size: 10px;
            font-weight: bold;
            color: #00A8FF; /* System Blue */
            text-transform: uppercase;
            line-height: 1.2;
        }
        .brand-sub { font-size: 7px; color: #64748b; display: block; letter-spacing: 1px; }

        .license-label {
            float: right;
            font-size: 9px;
            color: #475569;
            letter-spacing: 2px;
            text-transform: uppercase;
            font-weight: bold;
            padding-bottom: 5px;
            border-bottom: 2px solid #00A8FF;
        }

        /* === PHOTO SECTION === */
        .photo-wrapper {
            position: absolute;
            top: 90px; left: 50%;
            transform: translateX(-50%);
            width: 180px; height: 210px;
            z-index: 5;
        }

        /* Foto Hitam Putih ala Solo Leveling */
        .photo-img {
            width: 100%; height: 100%;
            object-fit: cover;
            border-radius: 6px;
            filter: grayscale(100%) contrast(1.1); /* Efek B&W */
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.8);
            background: #0f172a;
        }

        /* Tech Brackets (Siku Biru) */
        .bracket {
            position: absolute; width: 25px; height: 25px;
            border-color: #00A8FF; border-style: solid;
            filter: drop-shadow(0 0 2px #00A8FF);
        }
        .tl { top: -10px; left: -10px; border-width: 2px 0 0 2px; }
        .br { bottom: -10px; right: -10px; border-width: 0 2px 2px 0; }

        /* === RANK BADGE === */
        .rank-badge {
            position: absolute;
            top: 80px; right: 30px;
            background: #020617;
            border: 1px solid #00A8FF;
            padding: 5px 15px;
            transform: rotate(-5deg); /* Miring dikit */
            z-index: 20;
            box-shadow: 0 0 15px rgba(0, 168, 255, 0.4);
            border-radius: 4px;
        }
        
        .rank-text {
            font-size: 18px;
            font-weight: 900;
            font-style: italic;
            color: #fff;
            font-family: sans-serif;
            text-shadow: 0 0 5px #00A8FF;
        }
        
        /* Special Color for S-Rank */
        .rank-text-s { color: #FFD700; text-shadow: 0 0 5px #FFD700; }

        /* === INFO SECTION === */
        .info-container {
            position: absolute; top: 320px;
            width: 100%; text-align: center;
            z-index: 10;
        }

        .hunter-name {
            font-size: 26px;
            font-weight: 900;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.5);
        }

        .hunter-job {
            font-size: 11px;
            font-weight: bold;
            color: #00A8FF;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 25px;
        }

        .id-label {
            font-size: 7px;
            color: #475569;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }

        .id-box {
            display: inline-block;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 8px 20px;
            border-radius: 4px;
        }

        .id-code {
            font-family: 'Courier New', monospace;
            font-size: 14px;
            color: #cbd5e1;
            letter-spacing: 1.5px;
            font-weight: bold;
        }

        /* === FOOTER & QR === */
        .footer {
            position: absolute; bottom: 30px;
            left: 25px; right: 25px;
            height: 60px;
            z-index: 10;
        }

        /* Teks Verifikasi Kiri */
        .footer-left {
            position: absolute; left: 0; top: 10px;
            width: 65%;
        }
        .verified-icon {
            font-size: 9px;
            color: #64748b;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 4px;
        }
        .verified-text {
            font-size: 6px;
            color: #334155;
            line-height: 1.4;
            font-style: italic;
        }

        /* QR Code Kanan */
        .qr-wrapper {
            position: absolute; right: 0; top: 0;
            width: 55px; height: 55px;
            background: #fff;
            padding: 4px;
            border-radius: 6px;
            box-shadow: 0 0 20px rgba(0, 168, 255, 0.15);
        }
        .qr-img {
            width: 100%; height: 100%;
            display: block;
        }

    </style>
</head>
<body>

    <div class="card-container">
        <div class="glow-top"></div>
        <div class="bg-hex"></div>

        <div class="header">
            <div class="brand-logo">
                <span style="color: #fff;">COMPANY</span><br>
                {{ config('app.name', 'APLIKASIDAGANG') }}
            </div>
            <div class="license-label">HUNTER LICENSE</div>
        </div>

        <div class="rank-badge">
            <div class="rank-text {{ ($intern->rank ?? 'E') === 'S' ? 'rank-text-s' : '' }}">
                {{ $intern->rank ?? 'E' }}-RANK
            </div>
        </div>

        <div class="photo-wrapper">
            <div class="bracket tl"></div>
            <div class="bracket br"></div>

            @if($intern->photo_path)
                <img src="{{ public_path('storage/' . $intern->photo_path) }}" class="photo-img">
            @else
                <div style="width:100%; height:100%; background:#0f172a; display:flex; align-items:center; justify-content:center; color:#334155; font-size:10px; text-transform:uppercase;">
                    No Image
                </div>
            @endif
        </div>

        <div class="info-container">
            <div class="hunter-name">{{ $intern->full_name }}</div>
            <div class="hunter-job">{{ $intern->batch->name ?? 'HUNTER' }}</div>

            <div class="id-label">IDENTIFICATION CODE</div>
            <div class="id-box">
                <div class="id-code">{{ $intern->intern_code }}</div>
            </div>
        </div>

        <div class="footer">
            <div class="footer-left">
                <div class="verified-icon">
                    <span style="color: #00A8FF;">&#10003;</span> ASSOCIATION VERIFIED
                </div>
                <div class="verified-text">
                    This license confirms the bearer is an authorized member of the Hunter Association. Use of mana skills in office premises is encouraged.
                </div>
            </div>

            <div class="qr-wrapper">
                <img src="data:image/svg+xml;base64,{{ $qrCode }}" class="qr-img">
            </div>
        </div>

    </div>

</body>
</html>