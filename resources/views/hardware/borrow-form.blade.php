<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT Equipment Borrowers Form — {{ $asset->asset_tag }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Calibri, Candara, Segoe, "Segoe UI", Optima, Arial, sans-serif;
            font-size: 11pt;
            color: #000;
            background: #fff;
            padding: 0;
        }

        /* ── Toolbar (hidden on print) ── */
        .toolbar {
            background: #2c3e50;
            color: #fff;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 8px rgba(0,0,0,.35);
        }
        .toolbar-left { display: flex; align-items: center; gap: 14px; }
        .toolbar-left a {
            color: #aaa;
            text-decoration: none;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .toolbar-left a:hover { color: #fff; }
        .toolbar h1 { font-size: 15px; font-weight: 700; letter-spacing: .5px; }
        .btn-print {
            background: #27ae60;
            color: #fff;
            border: none;
            padding: 8px 22px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 7px;
            transition: background .2s;
        }
        .btn-print:hover { background: #219a52; }

        /* ── Paper sheet ── */
        .paper-wrap {
            display: flex;
            justify-content: center;
            padding: 30px 20px 50px;
        }
        .paper {
            background: #fff;
            width: 210mm;
            min-height: 297mm;
            padding: 14mm 16mm 16mm;
            box-shadow: 0 4px 24px rgba(0,0,0,.18);
        }

        /* ── Company header — centered logo + name ── */
        .co-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            max-height: 40px
        }
        .co-header img {
            height: 80px;
            width: auto;
        }
        .co-header-text {
            text-align: left;
        }
        .co-name {
            font-family: Cambria, Georgia, serif;
            font-size: 13pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        /* ── Form title — centered below logo/name block ── */
        .form-title {
            text-align: center;
            font-size: 12pt;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: .5px;
            padding: 3px 0;
            margin: 4px 0 12px;
            height: 50px
        }

        /* ── Info fields — label bold, underline spans full width ── */
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 6px 24px;
            margin-bottom: 14px;
            font-size: 11.5px;
        }
        .info-row {
            display: flex;
            align-items: flex-end;
            gap: 5px;
            padding-bottom: 3px;
        }
        .info-label {
            font-weight: 700;
            white-space: nowrap;
        }
        .info-value {
            flex: 1;
            padding-bottom: 1px;
            min-height: 14px;
            border-bottom: 1px solid #000;
        }

        /* ── Equipment table ── */
        .section-label {
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .eq-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-bottom: 10px;
        }
        .eq-table thead tr { background: #fff; }
        .eq-table th {
            border: 1px solid #000;
            padding: 5px 6px;
            text-align: center;
            font-weight: 700;
            font-size: 11px;
        }
        .eq-table th.left { text-align: left; }
        .eq-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            vertical-align: middle;
            height: 22px;
        }
        .eq-table td.center { text-align: center; }
        .eq-table td.num {
            text-align: center;
            font-size: 11px;
        }

        /* ── Acknowledgement ── */
        .ack {
            font-size: 11px;
            line-height: 1.65;
            margin-bottom: 14px;
        }

        /* ── Signatures ── */
        .sig-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 30px;
            margin-bottom: 18px;
            font-size: 11.5px;
        }
        .sig-block {}
        .sig-label { font-weight: 700; margin-bottom: 2px; }
        .sig-line {
            border-bottom: 1px solid #000;
            height: 26px;
            margin-bottom: 4px;
        }
        .sig-date {
            display: flex;
            align-items: flex-end;
            gap: 5px;
        }
        .sig-date-label { font-weight: 700; white-space: nowrap; }
        .sig-date-line {
            flex: 1;
            border-bottom: 1px solid #000;
            height: 18px;
        }

        /* ── Return info ── */
        .return-section {
            padding-top: 8px;
            font-size: 11px;
        }
        .return-header {
            font-style: italic;
            color: #333;
            margin-bottom: 8px;
            font-size: 10.5px;
        }
        .return-header strong { font-style: normal; color: #000; font-weight: 700; }
        .return-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px 30px;
        }
        .return-row {
            display: flex;
            align-items: flex-end;
            gap: 5px;
            padding-bottom: 2px;
        }
        .return-label { font-weight: 700; white-space: nowrap; }

        /* ── Form ref ── */
        .form-ref {
            font-size: 9.5px;
            color: #444;
            margin-top: 16px;
            line-height: 1.6;
        }

        /* ── PRINT ── */
        @media print {
            body { background: #fff; }
            .toolbar { display: none !important; }
            .paper-wrap { padding: 0; }
            .paper {
                width: 100%;
                min-height: unset;
                padding: 10mm 12mm;
                box-shadow: none;
            }
            @page { size: A4; margin: 10mm; }
        }
    </style>
</head>
<body>

{{-- ── Toolbar ── --}}
<div class="toolbar">
    <div class="toolbar-left">
        <a href="{{ url()->previous() }}">&#8592; Back to Asset</a>
        <h1>ICT Equipment Borrowers Form &mdash; {{ $asset->asset_tag }}</h1>
    </div>
    <button class="btn-print" onclick="window.print()">&#128438; Print / Save as PDF</button>
</div>

{{-- ── Paper ── --}}
<div class="paper-wrap">
<div class="paper">

    {{-- Company Header: logo + name centered --}}
    <div class="co-header">
        @if ($snipeSettings->logo_print_assets == '1' && $snipeSettings->logo != '')
            <img src="{{ config('app.url') }}/uploads/{{ $snipeSettings->logo }}" alt="Logo">
        @elseif ($snipeSettings->logo != '')
            <img src="{{ config('app.url') }}/uploads/{{ $snipeSettings->logo }}" alt="Logo">
        @endif
        <div class="co-header-text">
            <div class="co-name">Ahnex Builders &amp; Ready Mix Corporation</div>
        </div>
    </div>

    {{-- Form Title (separate, full-width centered) --}}
    <div class="form-title">ICT Equipment Borrowers Form</div>

    {{-- Borrower Info --}}
    <div class="info-section">

        <div class="info-row">
            <span class="info-label">Name</span>
            <span class="info-value">{{ ($asset->assignedTo) ? $asset->assignedTo->present()->fullName() : '' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value">{{ ($asset->assignedTo && $asset->assignedTo->email) ? $asset->assignedTo->email : '' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Department</span>
            <span class="info-value">{{ ($asset->assignedTo && $asset->assignedTo->department) ? $asset->assignedTo->department->name : '' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Contact</span>
            <span class="info-value">{{ ($asset->assignedTo && $asset->assignedTo->phone) ? $asset->assignedTo->phone : '' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Position</span>
            <span class="info-value">{{ ($asset->assignedTo && $asset->assignedTo->jobtitle) ? $asset->assignedTo->jobtitle : '' }}</span>
        </div>

        <div class="info-row">
            <span class="info-label">Date Borrowed</span>
            <span class="info-value">{{ \Carbon\Carbon::now()->format('m/d/Y') }}</span>
        </div>

        {{-- spacer to push Date of Return to right column --}}
        <div></div>

        <div class="info-row">
            <span class="info-label">Date of Return</span>
            <span class="info-value">{{ $asset->expected_checkin ? \Carbon\Carbon::parse($asset->expected_checkin)->format('m/d/Y') : '' }}</span>
        </div>

    </div>

    {{-- Equipment Table --}}
    <div class="section-label">Equipment Details</div>
    <table class="eq-table">
        <thead>
            <tr>
                <th style="width:44px;">Item No.</th>
                <th class="left">Description</th>
                <th style="width:120px;">Serial / Asset #</th>
                <th style="width:60px;">Quantity</th>
                <th style="width:80px;">Condition</th>
                <th class="left">Purpose / Remarks</th>
            </tr>
        </thead>
        <tbody>

            {{-- Row 1: auto-populated from asset --}}
            <tr>
                <td class="num">1</td>
                <td>
                    {{ ($asset->model) ? $asset->model->name : ($asset->name ?? '—') }}
                    @if($asset->name && $asset->model && $asset->name !== $asset->model->name)
                        <br><small style="color:#555; font-size:10px;">{{ $asset->name }}</small>
                    @endif
                </td>
                <td class="center">{{ $asset->serial ?? $asset->asset_tag ?? '—' }}</td>
                <td class="center">1</td>
                <td class="center">Good</td>
                <td></td>
            </tr>

            {{-- Rows 2–5: blank --}}
            @for ($i = 2; $i <= 5; $i++)
            <tr>
                <td class="num">{{ $i }}</td>
                <td>&nbsp;</td>
                <td class="center">&nbsp;</td>
                <td class="center">&nbsp;</td>
                <td class="center">&nbsp;</td>
                <td>&nbsp;</td>
            </tr>
            @endfor

        </tbody>
    </table>

    {{-- Acknowledgement --}}
    <p class="ack">
        I acknowledge that I am responsible for the above ICT equipment and will return it in the same
        condition. I will report any damage or loss immediately. I understand that my negligence may result in
        disciplinary action or financial consequences.
    </p>

    {{-- Signatures --}}
    <div class="sig-grid">
        <div class="sig-block">
            <div class="sig-label">Borrower Signature:</div>
            <div class="sig-line"></div>
            <div class="sig-date">
                <span class="sig-date-label">Date:</span>
                <div class="sig-date-line"></div>
            </div>
        </div>
        <div class="sig-block">
            <div class="sig-label">ICT Personnel-In-Charge:</div>
            <div class="sig-line"></div>
            <div class="sig-date">
                <span class="sig-date-label">Date:</span>
                <div class="sig-date-line"></div>
            </div>
        </div>
    </div>

    {{-- Return Information --}}
    <div class="return-section">
        <div class="return-header">
            <strong>Return Information</strong>
            &nbsp;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;
            &mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&mdash;&nbsp;<em>complete upon return of the device</em>
        </div>
        <div class="return-grid">
            <div class="return-row">
                <span class="return-label">Returned Date &amp; Time</span>
                <div style="flex:1; border-bottom:1px solid #000; height:16px;"></div>
            </div>
            <div class="return-row">
                <span class="return-label">ICT Personnel-In-Charge:</span>
                <div style="flex:1; border-bottom:1px solid #000; height:16px;"></div>
            </div>
            <div></div>
            <div class="return-row">
                <span class="return-label">Received Date &amp; Time</span>
                <div style="flex:1; border-bottom:1px solid #000; height:16px;"></div>
            </div>
        </div>
    </div>

    {{-- Form Reference --}}
    <div class="form-ref">
        <strong>F-EFM-047</strong><br>
        Rev 1 &nbsp;&nbsp; 23/03/26
    </div>

</div>{{-- /.paper --}}
</div>{{-- /.paper-wrap --}}

</body>
</html>