<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT Equipment Borrowers Form — {{ $asset->asset_tag }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #000;
            background: #e8e8e8;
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
            padding: 16mm 18mm 18mm;
            box-shadow: 0 4px 24px rgba(0,0,0,.18);
        }

        /* ── Company header ── */
        .co-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            border-bottom: 2.5px solid #111;
            padding-bottom: 10px;
            margin-bottom: 14px;
            text-align: center;
        }
        .co-header img { height: 50px; width: auto; }
        .co-name { font-size: 15px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; }
        .co-form-title { font-size: 12.5px; font-weight: 700; letter-spacing: .5px; color: #333; margin-top: 2px; }

        /* ── Info grid ── */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 7px 32px;
            margin-bottom: 14px;
            font-size: 12.5px;
        }
        .info-row {
            display: flex;
            align-items: flex-end;
            gap: 6px;
            border-bottom: 1px solid #555;
            padding-bottom: 2px;
        }
        .info-label {
            font-weight: 700;
            white-space: nowrap;
            min-width: 90px;
            color: #000;
            padding-bottom: 2px;
        }
        .info-value {
            flex: 1;
            padding-bottom: 2px;
            color: #111;
            font-size: 12.5px;
        }

        /* ── Section label ── */
        .section-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #333;
            margin-bottom: 5px;
        }

        /* ── Equipment table ── */
        .eq-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            margin-bottom: 6px;
        }
        .eq-table thead tr {
            background: #2c3e50;
            color: #fff;
        }
        .eq-table th {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: center;
            font-weight: 700;
            font-size: 11.5px;
        }
        .eq-table th.left { text-align: left; }
        .eq-table td {
            border: 1px solid #bbb;
            padding: 5px 7px;
            vertical-align: middle;
        }
        .eq-table td.center { text-align: center; }
        .eq-table tbody tr:nth-child(even) td { background: #f7f7f7; }
        .eq-table tbody tr:nth-child(even) td.num { background: #efefef; }
        .eq-table td.num {
            text-align: center;
            color: #555;
            background: #f9f9f9;
            font-size: 11px;
        }
        .eq-table td.filled { background: #eaf6ee; }

        /* ── Acknowledgement ── */
        .ack {
            font-size: 11.5px;
            line-height: 1.7;
            margin-top: 14px;
            padding-top: 11px;
            border-top: 1px solid #ccc;
            color: #222;
        }

        /* ── Signatures ── */
        .sig-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 16px;
            font-size: 12px;
        }
        .sig-block {}
        .sig-line {
            border-bottom: 1px solid #555;
            height: 28px;
            margin-bottom: 6px;
        }
        .sig-label { font-weight: 700; margin-bottom: 4px; }
        .sig-date { display: flex; align-items: center; gap: 6px; margin-top: 6px; }
        .sig-date-line {
            flex: 1;
            border-bottom: 1px solid #555;
            height: 18px;
        }

        /* ── Return info ── */
        .return-section {
            margin-top: 18px;
            padding-top: 10px;
            border-top: 2px dashed #aaa;
            font-size: 11.5px;
        }
        .return-header {
            font-style: italic;
            color: #555;
            margin-bottom: 10px;
        }
        .return-header strong { color: #222; font-style: normal; }
        .return-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .return-row {
            display: flex;
            align-items: flex-end;
            gap: 6px;
            border-bottom: 1px solid #555;
            padding-bottom: 2px;
        }
        .return-row .rl { font-weight: 700; white-space: nowrap; padding-bottom: 2px; }

        /* ── Form ref ── */
        .form-ref { font-size: 10px; color: #aaa; margin-top: 14px; }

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
<div class="toolbar no-print">
    <div class="toolbar-left">
        <a href="{{ url()->previous() }}">
            &#8592; Back to Asset
        </a>
        <h1>ICT Equipment Borrowers Form &mdash; {{ $asset->asset_tag }}</h1>
    </div>
    <button class="btn-print" onclick="window.print()">
        &#128438; Print / Save as PDF
    </button>
</div>

{{-- ── Paper ── --}}
<div class="paper-wrap">
<div class="paper">

    {{-- Company Header --}}
    <div class="co-header">
        <div>
            <div class="co-name">Ahnex Builders &amp; Ready Mix Corporation</div>
            <div class="co-form-title">ICT Equipment Borrowers Form</div>
        </div>
    </div>

    {{-- Borrower Info --}}
    <div class="info-grid">

        <div class="info-row">
            <span class="info-label">Name</span>
            <span class="info-value">
                {{ ($asset->assignedTo) ? $asset->assignedTo->present()->fullName() : '' }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Email</span>
            <span class="info-value">
                {{ ($asset->assignedTo && $asset->assignedTo->email) ? $asset->assignedTo->email : '' }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Department</span>
            <span class="info-value">
                {{ ($asset->assignedTo && $asset->assignedTo->department) ? $asset->assignedTo->department->name : '' }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Contact</span>
            <span class="info-value">
                {{ ($asset->assignedTo && $asset->assignedTo->phone) ? $asset->assignedTo->phone : '' }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Position</span>
            <span class="info-value">
                {{ ($asset->assignedTo && $asset->assignedTo->jobtitle) ? $asset->assignedTo->jobtitle : '' }}
            </span>
        </div>

        <div class="info-row">
            <span class="info-label">Date Borrowed</span>
            <span class="info-value">{{ \Carbon\Carbon::now()->format('m/d/Y') }}</span>
        </div>

        <div></div>{{-- spacer --}}

        <div class="info-row">
            <span class="info-label">Date of Return</span>
            <span class="info-value">
                {{ $asset->expected_checkin ? \Carbon\Carbon::parse($asset->expected_checkin)->format('m/d/Y') : '' }}
            </span>
        </div>

    </div>

    {{-- Equipment Table --}}
    <div class="section-label">Equipment Details</div>
    <table class="eq-table">
        <thead>
            <tr>
                <th style="width:48px;">Item No.</th>
                <th class="left">Description</th>
                <th style="width:135px;">Serial / Asset #</th>
                <th style="width:68px;">Quantity</th>
                <th style="width:95px;">Condition</th>
                <th class="left">Purpose / Remarks</th>
            </tr>
        </thead>
        <tbody>

            {{-- ── Row 1: current asset (auto-populated) ── --}}
            <tr>
                <td class="num">1</td>
                <td class="filled">
                    {{ ($asset->model) ? $asset->model->name : ($asset->name ?? '—') }}
                    @if($asset->name && $asset->model && $asset->name !== $asset->model->name)
                        <br><small style="color:#555; font-size:10.5px;">{{ $asset->name }}</small>
                    @endif
                </td>
                <td class="center filled">
                    {{ $asset->serial ?? $asset->asset_tag ?? '—' }}
                </td>
                <td class="center filled">1</td>
                <td class="center filled">Good</td>
                <td class="filled"></td>
            </tr>

            {{-- ── Rows 2–5: blank ── --}}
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
            <div class="sig-label">Barrower Signature:</div>
            <div class="sig-line"></div>
            <div class="sig-date">
                <span style="font-weight:700;">Date:</span>
                <div class="sig-date-line"></div>
            </div>
        </div>
        <div class="sig-block">
            <div class="sig-label">ICT Personnel-In-Charge:</div>
            <div class="sig-line"></div>
            <div class="sig-date">
                <span style="font-weight:700;">Date:</span>
                <div class="sig-date-line"></div>
            </div>
        </div>
    </div>

    {{-- Return Information --}}
    <div class="return-section">
        <div class="return-header">
            <strong>Return Information</strong>
            &nbsp;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;&#8212;
            &nbsp;<em>complete upon return of the device</em>
        </div>
        <div class="return-grid">
            <div class="return-row">
                <span class="rl">Returned Date &amp; Time</span>
                <div style="flex:1; border-bottom:1px solid #555; height:18px;"></div>
            </div>
            <div class="return-row">
                <span class="rl">ICT Personnel-In-Charge:</span>
                <div style="flex:1; border-bottom:1px solid #555; height:18px;"></div>
            </div>
            <div></div>
            <div class="return-row">
                <span class="rl">Received Date &amp; Time</span>
                <div style="flex:1; border-bottom:1px solid #555; height:18px;"></div>
            </div>
        </div>
    </div>

    <div class="form-ref">F-EFM-047 &nbsp;&nbsp; Rev 1 &nbsp;&nbsp; 23/03/26</div>

</div>{{-- /.paper --}}
</div>{{-- /.paper-wrap --}}

</body>
</html>