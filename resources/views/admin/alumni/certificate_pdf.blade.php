<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>CERTIFICATE_{{ $cert->certificate_number }}</title>
    <style>
        @page { margin: 0; }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            background: #0A0A0B;
            color: #FFFFFF;
            margin: 0;
            padding: 0;
        }
        .cert-container {
            width: 1122px; /* A4 landscape approx */
            height: 793px;
            padding: 40px;
            position: relative;
            box-sizing: border-box;
            border: 20px solid #1A1A1E;
        }
        .grid-overlay {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }
        .header {
            text-align: center;
            margin-top: 60px;
        }
        .header h1 {
            font-size: 60px;
            margin: 0;
            letter-spacing: 15px;
            color: #00A8FF;
            text-transform: uppercase;
        }
        .header p {
            font-size: 14px;
            letter-spacing: 10px;
            color: rgba(255,255,255,0.4);
            margin-top: 10px;
            text-transform: uppercase;
        }
        .content {
            text-align: center;
            margin-top: 80px;
        }
        .presented-to {
            font-size: 16px;
            color: rgba(255,255,255,0.6);
            text-transform: uppercase;
            letter-spacing: 5px;
        }
        .intern-name {
            font-size: 50px;
            font-weight: bold;
            margin: 20px 0;
            color: #FFFFFF;
            text-transform: uppercase;
        }
        .description {
            font-size: 14px;
            line-height: 1.8;
            max-width: 700px;
            margin: 40px auto;
            color: rgba(255,255,255,0.8);
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .footer {
            position: absolute;
            bottom: 80px;
            left: 80px;
            right: 80px;
            display: table;
            width: 100%;
        }
        .signature {
            display: table-cell;
            vertical-align: bottom;
            text-align: left;
        }
        .qr-code {
            display: table-cell;
            vertical-align: bottom;
            text-align: right;
        }
        .cert-info {
            font-size: 10px;
            font-family: monospace;
            color: rgba(255,255,255,0.3);
            margin-top: 20px;
            text-transform: uppercase;
        }
        .line {
            width: 200px;
            height: 1px;
            background: rgba(255,255,255,0.2);
            margin-bottom: 10px;
        }
        .signature-text {
            font-size: 12px;
            font-weight: bold;
            color: #FFFFFF;
        }
        .seal {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            opacity: 0.05;
            width: 500px;
            z-index: -1;
        }
    </style>
</head>
<body>
    <div class="cert-container">
        <div class="grid-overlay"></div>
        
        <div class="header">
            <h1>CERTIFICATE</h1>
            <p>OF COMPLETION // SERVICE RECORD</p>
        </div>

        <div class="content">
            <div class="presented-to">This recognition is authorized for</div>
            <div class="intern-name">{{ $intern->user->name }}</div>
            <div class="description">
                For successful completion of deployment in sector <strong>{{ $intern->batch->name }}</strong>. 
                Demonstrating exceptional alignment with institutional directives, maintaining high-fidelity 
                performance metrics, and achieving senior operative status within the Intern Management System.
            </div>
        </div>

        <div class="footer">
            <div class="signature">
                <div class="line"></div>
                <div class="signature-text">SYSTEM_ADMINISTRATOR</div>
                <div class="cert-info">Verification Protocol Alpha-X</div>
                <div class="cert-info">ID: {{ $cert->certificate_number }}</div>
                <div class="cert-info">ISSUED: {{ $cert->issued_at->format('Y-m-d') }}</div>
            </div>
            <div class="qr-code">
                 <!-- Generate QR for verification URL if needed, placeholder for now -->
                 <div style="width: 100px; height: 100px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); margin-left: auto;"></div>
            </div>
        </div>
    </div>
</body>
</html>
