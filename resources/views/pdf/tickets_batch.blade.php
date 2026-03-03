<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tickets - {{ $event->name }}</title>
    <style>
        @page {
            margin: 0;
            size: A4 portrait;
        }

        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            background-color: #ffffff;
            color: #333;
        }

        .page {
            width: 210mm;
            height: 297mm;
            position: relative;
            background: white;
            overflow: hidden;
        }

        .page-break {
            page-break-after: always;
        }

        .grid-wrapper {
            position: absolute;
            top: 5mm;
            left: 5mm;
            width: 200mm;
            height: 287mm;
        }

        .ticket-cell {
            position: absolute;
            width: 100mm;
            height: 143mm;
            padding: 2mm;
        }
        
        .pos-1 { top: 0; left: 0; }
        .pos-2 { top: 0; left: 100mm; }
        .pos-3 { top: 143mm; left: 0; }
        .pos-4 { top: 143mm; left: 100mm; }


        /* Ticket Card */
        .ticket-card {
            width: 100%;
            height: 100%;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #d1d5db;
            position: relative;
        }

        /* ========================================
           HEADER - Larger with bigger logo
           ======================================== */
        .header {
            background-color: #B91C1C;
            width: 100%;
            height: 30mm;
            padding: 8px 10px;
            text-align: center;
        }

        .header-logo-wrap {
            width: 44px;
            height: 44px;
            background: #fff;
            border-radius: 50%;
            margin: 0 auto 6px auto;
            padding: 4px;
        }
        
        .header-logo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        
        .header-event-name {
            color: #fff;
            font-size: 12px; 
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        /* ========================================
           BODY - Centered vertical layout
           ======================================== */
        .card-body {
            padding: 10px 12px;
            text-align: center;
            height: calc(139mm - 30mm);
            position: relative;
        }

        /* Participant Name - Large and underlined */
        .participant-name {
            font-size: 20px;
            font-weight: 800;
            color: #B91C1C;
            margin-bottom: 2px;
            line-height: 1.1;
            text-transform: capitalize;
            text-decoration: underline;
            text-decoration-color: #fecaca;
            text-underline-offset: 3px;
        }

        .ticket-code {
            font-family: 'Courier New', monospace;
            font-size: 14px;
            font-weight: 800;
            color: #374151;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        /* QR Code - Centered below name */
        .qr-section {
            text-align: center;
            margin-bottom: 10px;
        }

        .qr-box {
            width: 32mm;
            height: 32mm;
            border: 1px solid #E5E7EB;
            border-radius: 6px;
            padding: 3px;
            margin: 0 auto 4px auto;
            background: #fff;
            display: inline-block;
        }
        
        .qr-img {
            width: 100%;
            height: 100%;
        }

        .qr-caption {
            font-size: 7px;
            color: #9CA3AF;
            font-family: 'Courier New', monospace;
        }

        /* Event Details - With Labels */
        .details-section {
            text-align: left;
            padding: 0 8px;
            margin-bottom: 8px;
        }

        .detail-row {
            display: table;
            width: 100%;
            margin-bottom: 6px;
        }

        .detail-icon {
            display: table-cell;
            width: 18px;
            vertical-align: middle;
        }

        .detail-content {
            display: table-cell;
            vertical-align: middle;
        }

        .detail-label {
            font-size: 8px;
            color: #9CA3AF;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 1px;
        }

        .detail-value {
            font-size: 11px;
            font-weight: 600;
            color: #B91C1C;
        }

        /* Warning Box - At bottom */
        .warning-box {
            background-color: #FEF3C7;
            border: 1px solid #F59E0B;
            border-radius: 6px;
            padding: 8px 10px;
            font-size: 8px;
            color: #92400E;
            text-align: center;
            line-height: 1.4;
            position: absolute;
            bottom: 24px;
            left: 12px;
            right: 12px;
        }

        .warning-highlight {
            color: #B91C1C;
            font-weight: 700;
        }

        /* Footer */
        .card-footer {
            position: absolute;
            bottom: 6px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 6px;
            color: #9CA3AF;
        }

    </style>
</head>
<body>
    @php
        $logoPath = public_path('img/logo-gerindra.png');
        $logoData = file_exists($logoPath) ? base64_encode(file_get_contents($logoPath)) : '';
        $logoSrc = $logoData ? 'data:image/png;base64,'.$logoData : '';
        
        $iconDate = '<svg width="14" height="14" viewBox="0 0 24 24" fill="#B91C1C"><path d="M19 3h-1V1h-2v2H8V1H6v2H5c-1.11 0-2 .9-2 2v14c0 1.1.89 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm0 16H5V8h14v11zM7 10h5v5H7z"/></svg>';
        $iconTime = '<svg width="14" height="14" viewBox="0 0 24 24" fill="#B91C1C"><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10S17.5 2 12 2zm4.2 14.2L11 13V7h1.5v5.2l4.5 2.7-.8 1.3z"/></svg>';
        $iconLoc = '<svg width="14" height="14" viewBox="0 0 24 24" fill="#B91C1C"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>';
    @endphp

    @foreach($registrations->chunk(4) as $chunk)
        <div class="page {{ !$loop->last ? 'page-break' : '' }}">
            <div class="grid-wrapper">

                @foreach($chunk as $index => $reg)
                @php $posClass = 'pos-' . ($loop->iteration); @endphp

                <div class="ticket-cell {{ $posClass }}">
                    <div class="ticket-card">
                        <!-- HEADER - Large Logo & Event Name -->
                        <div class="header">
                            @if($logoSrc)
                            <div class="header-logo-wrap">
                                <img src="{{ $logoSrc }}" alt="Logo">
                            </div>
                            @endif
                            <div class="header-event-name">{{ Str::limit($event->name, 35) }}</div>
                        </div>

                        <!-- BODY -->
                        <div class="card-body">
                            <!-- Name & Ticket Number -->
                            <div class="participant-name">{{ Str::limit($reg->massa->nama_lengkap, 22) }}</div>
                            <div class="ticket-code">{{ $reg->ticket_number }}</div>

                            <!-- QR Code - Centered below name -->
                            <div class="qr-section">
                                <div class="qr-box">
                                    @if(isset($qrCodes[$reg->id]))
                                        <img src="{{ $qrCodes[$reg->id] }}" class="qr-img">
                                    @endif
                                </div>
                            </div>

                            <!-- Event Details with Labels -->
                            <div class="details-section">
                                <div class="detail-row">
                                    <div class="detail-icon">{!! $iconDate !!}</div>
                                    <div class="detail-content">
                                        <span class="detail-label">Tanggal</span>
                                        <span class="detail-value">{{ $event->event_start->translatedFormat('d M Y') }}</span>
                                    </div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-icon">{!! $iconTime !!}</div>
                                    <div class="detail-content">
                                        <span class="detail-label">Jam</span>
                                        <span class="detail-value">{{ $event->event_start->format('H:i') }} WIB</span>
                                    </div>
                                </div>
                                <div class="detail-row">
                                    <div class="detail-icon">{!! $iconLoc !!}</div>
                                    <div class="detail-content">
                                        <span class="detail-label">Lokasi</span>
                                        <span class="detail-value">{{ Str::limit($event->venue_name, 20) }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Warning -->
                            <div class="warning-box">
                                Tunjukkan tiket ini <span class="warning-highlight">(digital/cetak)</span> beserta KTP saat check-in di lokasi acara.
                            </div>

                            <!-- Footer -->
                            <div class="card-footer">
                                Tiket ini adalah bukti registrasi yang sah. Dicetak: {{ now()->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    @endforeach
</body>
</html>
