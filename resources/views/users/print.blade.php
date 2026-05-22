<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    @if ((isset($users) && count($users) === 1))
        <title>Acknowledgement of Property – {{ $users[0]->display_name }} - {{ date('Y-m-d') }}</title>
    @else
        <title>Acknowledgement of Property – {{ date('Y-m-d') }}</title>
    @endisset

    <style>
        /* ── Reset & Base ───────────────────────────────────────── */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: Calibri, Candara, Segoe, "Segoe UI", Optima, Arial, sans-serif;
            font-size: 11pt;
            color: #000;
            background: #fff;
            padding: 0;
        }

        /* ── Page wrapper ───────────────────────────────────────── */
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 18mm 18mm 14mm 18mm;
        }

        /* ── Header ─────────────────────────────────────────────── */
        .header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            margin-bottom: 6px;
            text-align: center;
        }

        .header img.logo {
            height: 60px;
            width: auto;
            margin: none;
        }

        .header-text {
            line-height: 1.2;
        }

        .header-text .company-name {
            font-size: 12pt;
            font-weight: bold;
            font-family: cambria;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin: none;
        }

        /* ── Form Title ──────────────────────────────────────────── */
        .form-title {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin: 14px 0 14px 0;
            letter-spacing: 0.03em;
        }

        /* ── Intro paragraph ─────────────────────────────────────── */
        .intro {
            font-size: 10.5pt;
            line-height: 1.55;
            margin-bottom: 14px;
            text-align: justify;
        }

        .intro strong { font-weight: bold; }

        /* ── Property table ──────────────────────────────────────── */
        table.property-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 9.5pt;
        }

        table.property-table th,
        table.property-table td {
            border: 1px solid #000;
            padding: 5px 7px;
            text-align: left;
            vertical-align: middle;
        }

        table.property-table thead th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
            font-size: 9pt;
        }

        table.property-table tbody td {
            height: 22px;
        }

        /* Add blank rows if asset count is small */
        table.property-table tr.blank-row td {
            height: 22px;
        }

        /* ── Terms ───────────────────────────────────────────────── */
        .terms-title {
            font-size: 10.5pt;
            font-weight: normal;
            margin-bottom: 8px;
        }

        ol.terms {
            padding-left: 22px;
            margin-bottom: 14px;
        }

        ol.terms li {
            font-size: 10.5pt;
            line-height: 1.5;
            margin-bottom: 5px;
            text-align: justify;
        }

        ol.terms li strong { font-weight: bold; }

        /* ── Closing paragraph ───────────────────────────────────── */
        .closing {
            font-size: 10.5pt;
            line-height: 1.55;
            margin-bottom: 30px;
            text-align: justify;
        }

        .closing strong { font-weight: bold; }

        /* ── Signature section ───────────────────────────────────── */
        .sig-section {
            margin-top: 10px;
        }

        .sig-block {
            margin-bottom: 24px;
        }

        .sig-line {
            display: inline-block;
            width: 260px;
            border-bottom: 1px solid #000;
            margin-bottom: 3px;
            min-height: 40px; /* space for a captured signature image */
            vertical-align: bottom;
        }

        .sig-line img {
            max-height: 40px;
            width: auto;
            display: block;
        }

        .sig-label {
            font-size: 9.5pt;
            margin-top: 3px;
            display: block;
            width: 260px;
            text-align: center;
            margin-left: 0;
        }

        .date-line {
            display: inline-block;
            width: 140px;
            border-bottom: 1px solid #000;
            margin-bottom: 3px;
            min-height: 22px;
            vertical-align: bottom;
            margin-left: 20px;
        }

        .date-label {
            font-size: 9.5pt;
            margin-top: 3px;
            display: block;
            width: 260px;
            text-align: center;
            margin-left: 0;
        }

        .witness-label {
            font-size: 10.5pt;
            margin-bottom: 10px;
        }

        /* ── Form reference footer ───────────────────────────────── */
        .form-ref {
            margin-top: 30px;
            font-size: 8.5pt;
            color: #333;
        }

        /* ── Print rules ─────────────────────────────────────────── */
        @media print {
            body { padding: 0; }
            .page {
                padding: 14mm 16mm 12mm 16mm;
                page-break-after: always;
            }
            .page:last-child { page-break-after: avoid; }
            @page { size: A4; margin: 0; }
        }
    </style>
</head>
<body>

@foreach ($users as $show_user)
<div class="page">

    {{-- ── HEADER ─────────────────────────────────────────────────── --}}
    <div class="header">
        @if ($snipeSettings->logo_print_assets == '1' && $snipeSettings->acceptance_pdf_logo != '')
            <img class="logo" src="{{ config('app.url') }}/uploads/{{ $snipeSettings->acceptance_pdf_logo }}" alt="Logo">
        @endif
        <div class="header-text">
            <div class="company-name">Ahnex Builders &amp; Ready Mix Corporation</div>
        </div>
    </div>

    {{-- ── FORM TITLE ──────────────────────────────────────────────── --}}
    <div class="form-title">Acknowledgement of Property and Accountability</div>

    {{-- ── INTRO ───────────────────────────────────────────────────── --}}
    <p class="intro">
        I, <strong>{{ $show_user->display_name }}</strong>,
        <strong>({{ $show_user->jobtitle ?? '' }})</strong>,
        hereby acknowledge receipt and assume full responsibility for the safekeeping and proper use
        of the following item{{ $show_user->assets->count() != 1 ? 's' : '' }} as entrusted to me by
        <strong>Ahnex Builders &amp; Ready Mix Corporation</strong>.
    </p>

    {{-- ── PROPERTY TABLE ──────────────────────────────────────────── --}}
    @if ($show_user->assets->count() > 0 || $show_user->accessories->count() > 0)
    <table class="property-table">
        <thead>
            <tr>
                <th style="width:5%">#</th>
                <th style="width:14%">Asset Tag</th>
                <th style="width:22%">Item Description <br> (Model/Brand)</th>
                <th style="width:18%">Category</th>
                <th style="width:14%">Serial No.</th>
                <th style="width:7%">Remarks</th>
            </tr>
        </thead>
        <tbody>
            @php $rowNum = 1; @endphp

            @foreach ($show_user->assets as $asset)
            <tr>
                <td style="text-align:center">{{ $rowNum }}</td>
                <td>{{ $asset->asset_tag }}</td>
                <td>{{ ($asset->model) ? $asset->model->name : '' }}</td>
                <td>{{ (($asset->model) && ($asset->model->category)) ? $asset->model->category->name : '' }}</td>
                <td>{{ $asset->serial }}</td>
                <td style="text-align:center">{{ $asset->notes ? $asset->notes : '' }}</td>
            </tr>
            @php $rowNum++; @endphp
            @endforeach

            @foreach ($show_user->accessories as $accessory)
            @if ($accessory)
            <tr>
                <td style="text-align:center">{{ $rowNum }}</td>
                <td>—</td>
                <td>{{ ($accessory->manufacturer ? $accessory->manufacturer->name . ' ' : '') }}{{ $accessory->name }}</td>
                <td>{{ ($accessory->category) ? $accessory->category->name : '' }}</td>
                <td>{{ $accessory->model_number }}</td>
                <td>—</td>
                <td style="text-align:center">{{ $accessory->pivot->created_at ? \Carbon\Carbon::parse($accessory->pivot->created_at)->format('m/d/Y') : '' }}</td>
            </tr>
            @php $rowNum++; @endphp
            @endif
            @endforeach

            {{-- Ensure at least 3 rows total --}}
            @for ($i = $rowNum; $i <= max(3, $rowNum - 1); $i++)
            <tr class="blank-row">
                <td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td>
            </tr>
            @endfor
        </tbody>
    </table>
    @else
    {{-- Empty table when no assets --}}
    <table class="property-table">
        <thead>
            <tr>
                <th style="width:5%">#</th>
                <th style="width:14%">Asset Tag</th>
                <th style="width:22%">Item / Description</th>
                <th style="width:18%">Category</th>
                <th style="width:20%">Model</th>
                <th style="width:14%">Serial No.</th>
                <th style="width:7%">Date Issued</th>
            </tr>
        </thead>
        <tbody>
            <tr class="blank-row"><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr class="blank-row"><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            <tr class="blank-row"><td>&nbsp;</td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        </tbody>
    </table>
    @endif

    {{-- ── TERMS ───────────────────────────────────────────────────── --}}
    <br>
    <p class="terms-title">I understand and agree to the following terms and conditions:</p>

    <ol class="terms">
        <li>
            I shall use the above-listed property exclusively for company-approved purposes and in compliance with
            <strong>company policies and procedures</strong>.
        </li>
        <li>
            I agree to safeguard and maintain the issued property in good working condition and immediately report
            any damage, malfunction, loss, or theft.
        </li>
        <li>
            I acknowledge that I may be held financially accountable for any damage or loss resulting from
            negligence, misuse, or unauthorized use of the above-listed property.
        </li>
        <li>
            Upon resignation or termination of my employment, transfer to another position, or upon the company's
            request, I will promptly return the issued property in the same condition as received, excluding normal
            wear and tear.
        </li>
        <li>
            Failure to comply with these responsibilities may lead to disciplinary action including financial
            liability and or legal action.
        </li>
    </ol>

    {{-- ── CLOSING ─────────────────────────────────────────────────── --}}
    <p class="closing">
        By accepting and/or continuing my employment with <strong>Ahnex Builders &amp; Ready Mix Corporation</strong>,
        I agree to be bound by all provisions of its Policy on the proper use of the above equipment including any
        amendments which may be made in the future.
    </p>

    {{-- ── SIGNATURES ──────────────────────────────────────────────── --}}
    <div class="sig-section">

        {{-- Employee signature --}}
        <div class="sig-block">
            <div>
                <span class="sig-line">
                    {{-- Show captured signature if available --}}
                    @foreach ($show_user->assets as $asset)
                        @if ($asset->getLatestSignedAcceptance($show_user))
                            <img src="{{ asset('/') }}display-sig/{{ $asset->getLatestSignedAcceptance($show_user)->accept_signature }}">
                            @break
                        @endif
                    @endforeach
                </span>
            </div>
            <div style="display:flex; gap:0;">
                <div style="width:260px;">
                    <div class="sig-label">(Signature over Printed Name)</div>
                </div>
            </div>
            <span class="sig-line"></span>
            <div style="display:flex; gap:0;">
                <div style="width: 260px">
                        <div class="date-label">Date</div>
                </div>
            </div>
                
        </div>

        {{-- Witness --}}
        <p class="witness-label">Signed in the presence of: (Witness)</p>

        <div class="sig-block">
            <div>
                <span class="sig-line"></span>
            </div>
            <div style="display:flex; gap:0;">
                <div style="width:260px;">
                    <div class="sig-label">(Signature over Printed Name)</div>
                </div>
            </div>
            <span class="sig-line"></span>
            <div style="display:flex; gap: 0;">
                    <div style="width: 260px">
                            <div class="date-label">Date</div>
                    </div>
            </div> 
        </div>

    </div>

    {{-- ── FORM REFERENCE ───────────────────────────────────────────── --}}
    <div class="form-ref">
        <strong>F-EFM-063</strong><br>
        Rev 1 &nbsp; 23/03/26
    </div>

</div>{{-- end .page --}}
@endforeach

    <script>
    /**
     * Auto-scale each .page so its content never overflows the A4 canvas.
     * Works in the browser preview; @media print resets scale so the browser
     * renders natively at A4 with no double-scaling.
     */
    (function () {
        var A4_H_PX = (297 / 25.4) * 96; // 297 mm in CSS px at 96 dpi
    
        document.querySelectorAll('.page').forEach(function (page) {
            // Reset any previous transform so we measure real size
            page.style.transform = '';
            page.style.height    = (A4_H_PX) + 'px';
    
            var contentH = page.scrollHeight;
            if (contentH > A4_H_PX) {
                var scale = A4_H_PX / contentH;
                page.style.transform       = 'scale(' + scale + ')';
                page.style.transformOrigin = 'top left';
                // Shrink the outer box so pages don't overlap when stacked
                page.style.marginBottom = ((contentH * scale) - A4_H_PX) + 'px';
            }
        });
    })();
    </script>
</body>
</html>