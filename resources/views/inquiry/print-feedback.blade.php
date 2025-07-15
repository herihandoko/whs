@php
    // Helper for date formatting
    function formatDate($date) {
        return $date ? \Carbon\Carbon::parse($date)->format('d-m-Y') : '-';
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inquiry Print Feedback</title>
    <style>
        @media print {
            @page { size: landscape; }
            body {
                margin: 0;
                padding: 20px;
                font-family: Arial, sans-serif;
                font-size: 12px;
            }
            .no-print {
                display: none !important;
            }
        }
        @media screen {
            body {
                font-family: Arial, sans-serif;
                font-size: 12px;
                margin: 20px;
                background: #f5f5f5;
            }
            .print-container {
                background: white;
                padding: 20px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                max-width: 100%;
                margin: 0 auto;
            }
        }
        .header-table,
        .info-table,
        .items-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: middle;
        }
        .info-table td {
            padding: 2px 4px;
            font-size: 10px;
        }
        .items-table th,
        .items-table td {
            border: 1px solid #000;
            padding: 4px;
            text-align: left;
            font-size: 10px;
        }
        .items-table th {
            background: #f0f0f0;
            font-size: 10px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .signature-table {
            width: 100%;
            margin-top: 40px;
            font-size: 10px;
        }
        .signature-table td {
            height: 60px;
            vertical-align: bottom;
            text-align: center;
            font-size: 10px;
        }
        .remarks {
            font-size: 11px;
        }
        table.header {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid black;
        }
        table.header td {
            border: 1px solid black;
            vertical-align: middle;
            padding: 8px;
        }
        .logo {
            width: 120px;
            text-align: center;
        }
        .title {
            text-align: center;
            font-weight: bold;
            font-size: 16px;
        }
        .info {
            width: 200px;
            font-size: 10px;
        }
        .info-row {
            border-bottom: 1px solid black;
            padding: 4px 0;
        }
        .icon {
            width: 60px;
            text-align: center;
        }
        .footer {
            position: fixed;
            bottom: 20px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 9px;
            color: #666;
        }
        .print-buttons {
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        .print-buttons button {
            margin: 0 10px;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        .btn-print {
            background: #007bff;
            color: white;
        }
        .btn-back {
            background: #6c757d;
            color: white;
        }
        .btn-pdf {
            background: #28a745;
            color: white;
        }
        .page-break {
            page-break-after: always;
        }
        .supplier-highlight {
            background: #e8f4fd;
            padding: 8px;
            border: 1px solid #b3d9ff;
            margin-bottom: 10px;
            border-radius: 4px;
        }
        .supplier-title {
            font-weight: bold;
            font-size: 14px;
            color: #0066cc;
            margin-bottom: 5px;
        }
        .supplier-page {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="print-container">
    <div class="print-buttons no-print">
        <button class="btn-back" onclick="window.location.href='{{ route('inquiry.index') }}'">Kembali</button>
        <button class="btn-print" onclick="window.print()">Print</button>
    </div>
    <table class="header">
        <tr>
            <td class="logo">
                <img src="{{ asset('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
            </td>
            <td class="title">
                INQUIRY FEEDBACK
            </td>
            <td class="info">
                <div class="info-row"><strong>FORM-INQ-RP</strong></div>
                <div class="info-row">NO. REVISI FORM: 1</div>
                <div class="info-row">TANGGAL:
                    {{ $inquiry->created_at ? $inquiry->created_at->format('d M Y') : '-' }}</div>
            </td>
            <td class="icon">
                <img src="{{ asset('app-assets/images/logo/logo-safety.png') }}" alt="Icon" height="72">
            </td>
        </tr>
    </table>
    <br>
    <table class="info-table">
        <tr>
            <td width="15%">INQUIRY NO</td><td width="2%">:</td><td width="33%">{{ $inquiry->nomor_inquiry ?? '-' }}</td>
            <td width="15%">DATE</td><td width="2%">:</td><td width="33%">{{ $inquiry->tanggal_inquiry ? formatDate($inquiry->tanggal_inquiry) : '-' }}</td>
        </tr>
        <tr>
            <td>JOB SITE</td><td>:</td><td>{{ $inquiry->lokasi ? $inquiry->lokasi->lokasi_nama : '-' }}</td>
            <td>CATEGORY</td><td>:</td><td>{{ strtoupper($inquiry->category ?? 'NORMAL') }}</td>
        </tr>
        <tr>
            <td>UNIT CODE</td><td>:</td><td>{{ $inquiry->unit_code ?: '-' }}</td>
            <td>UNIT NAME</td><td>:</td><td>{{ $inquiry->unit_name ?: '-' }}</td>
        </tr>
        <tr>
            <td>CREATED BY</td><td>:</td><td>{{ $inquiry->creator ? $inquiry->creator->name : '-' }}</td>
            <td>REMARKS</td><td>:</td><td>{{ $inquiry->keterangan ?: '-' }}</td>
        </tr>
    </table>
    <br>
    <table class="items-table">
        <thead>
        <tr>
            <th rowspan="2">NO</th>
            <th rowspan="2" style="text-align:left;">Sparepart</th>
            @foreach($suppliers as $idx => $supplier)
                <th class="supplier-header" colspan="5">{{ $supplier->nama_supplier }}</th>
            @endforeach
        </tr>
        <tr>
            @foreach($suppliers as $idx => $supplier)
                <th>Brand</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Weight</th>
                <th>Location</th>
            @endforeach
        </tr>
        </thead>
        <tbody>
        @foreach($details as $i => $detail)
            @php
                $maxBrands = 1;
                foreach($suppliers as $supplier) {
                    $supplierFeedbacks = $feedbacks->get($supplier->id, collect());
                    $detailFeedbacks = $supplierFeedbacks->get($detail->id, collect());
                    $maxBrands = max($maxBrands, $detailFeedbacks->count());
                }
            @endphp
            
            @for($brandIndex = 0; $brandIndex < $maxBrands; $brandIndex++)
            <tr>
                @if($brandIndex === 0)
                    <td rowspan="{{ $maxBrands }}">{{ $i+1 }}</td>
                    <td rowspan="{{ $maxBrands }}" style="text-align:left;">{{ $detail->sparepart->nama_part ?? '-' }}</td>
                @endif
                @foreach($suppliers as $supplier)
                    @php 
                        $supplierFeedbacks = $feedbacks->get($supplier->id, collect());
                        $detailFeedbacks = $supplierFeedbacks->get($detail->id, collect());
                        $fb = $detailFeedbacks->get($brandIndex);
                    @endphp
                    <td>{{ $fb->brand ?? '' }}</td>
                    <td>{{ $fb->price ?? '' }}</td>
                    <td>{{ $fb->stock ?? '' }}</td>
                    <td>{{ $fb->weight ?? '' }}</td>
                    <td>{{ $fb->location ?? '' }}</td>
                @endforeach
            </tr>
            @endfor
        @endforeach
        </tbody>
    </table>
    <br>
    <table class="signature-table">
        <tr>
            <td>CREATED BY</td>
            <td>REVIEWED BY</td>
            <td>APPROVED BY</td>
        </tr>
        <tr>
            <td style="height:80px; vertical-align: top; padding-top: 10px;">
                @if ($inquiry->creator)
                    <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                    <div style="font-size: 10px; margin-top: 5px;">
                        {{ $inquiry->creator->name ?? '' }}<br><span style="font-size:10px;">{{ $inquiry->created_at ? $inquiry->created_at->format('d M Y H:i') : '' }}</span>
                    </div>
                @endif
            </td>
            <td style="height:80px; vertical-align: top; padding-top: 10px;">
                <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                <div style="font-size: 10px; margin-top: 5px;">
                    <br><span style="font-size:10px;"></span>
                </div>
            </td>
            <td style="height:80px; vertical-align: top; padding-top: 10px;">
                <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                <div style="font-size: 10px; margin-top: 5px;">
                    <br><span style="font-size:10px;"></span>
                </div>
            </td>
        </tr>
    </table>
    <div class="footer">
        Dicetak pada: {{ now()->format('d M Y H:i:s') }}
    </div>
</div>
</body>
</html>
