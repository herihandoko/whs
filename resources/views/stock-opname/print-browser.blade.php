@php
    // Helper for date formatting
    function formatDate($date)
    {
        return $date ? \Carbon\Carbon::parse($date)->format('d-m-Y') : '-';
    }
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Stock Opname Print</title>
    <style>
        @media print {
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
                max-width: 800px;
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
            margin: 20px 0;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .print-buttons button {
            margin: 0 5px;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #007bff;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .back-btn {
            display: inline-block;
            padding: 8px 16px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            margin: 5px;
        }
    </style>
</head>

<body>
    <div class="print-container">
        <div class="print-buttons no-print">
            <button class="btn-primary" onclick="window.print()">
                <i class="fa fa-print"></i> Print
            </button>
            <a href="{{ route('stock-opname.show', $stockOpname->id) }}" class="back-btn">
                <i class="fa fa-arrow-left"></i> Back to Detail
            </a>
        </div>

        <table class="header">
            <tr>
                <td class="logo">
                    <img src="{{ asset('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
                </td>
                <td class="title">
                    STOCK OPNAME
                </td>
                <td class="info">
                    <div class="info-row"><strong>FORM-SO-RP</strong></div>
                    <div class="info-row">NO. REVISI FORM: 1</div>
                    <div class="info-row">TANGGAL:
                        {{ $stockOpname->created_at ? $stockOpname->created_at->format('d M Y') : '-' }}</div>
                </td>
                <td class="icon">
                    <img src="{{ asset('app-assets/images/logo/logo-safety.png') }}" alt="Icon"
                        height="72">
                </td>
            </tr>
        </table>
        <br>
        <table class="info-table">
            <tr>
                <td width="15%">JOB SITE</td>
                <td width="2%">:</td>
                <td width="33%">
                    {{ $stockOpname->lokasi ? $stockOpname->lokasi->lokasi_nama : '-' }}</td>
                <td width="15%">NOMOR OPNAME</td>
                <td width="2%">:</td>
                <td width="33%">{{ $stockOpname->nomor_opname ?? '-' }}</td>
            </tr>
            <tr>
                <td>DATE</td>
                <td>:</td>
                <td>{{ $stockOpname->tanggal_opname ? \Carbon\Carbon::parse($stockOpname->tanggal_opname)->format('d M Y') : '-' }}</td>
                <td>TYPE</td>
                <td>:</td>
                <td>{{ ucfirst($stockOpname->type ?? '-') }}</td>
            </tr>
            <tr>
                <td>STATUS</td>
                <td>:</td>
                <td>{{ ucfirst($stockOpname->status ?? '-') }}</td>
                <td>TITLE</td>
                <td>:</td>
                <td>{{ $stockOpname->title ?? '-' }}</td>
            </tr>
            <tr>
                <td>CREATED BY</td>
                <td>:</td>
                <td>{{ $stockOpname->creator->name ?? '-' }}</td>
                <td>APPROVED BY</td>
                <td>:</td>
                <td>{{ $stockOpname->approver->name ?? '-' }}</td>
            </tr>
        </table>
        <br>
        <strong style="font-size: 10px;">STOCK OPNAME DETAILS: {{ $stockOpname->nomor_opname }}</strong>
        <table class="items-table" style="margin-top:8px;">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>PART NUMBER</th>
                    <th>PART NAME</th>
                    <th>SYSTEM QTY</th>
                    <th>PHYSICAL QTY</th>
                    <th>VARIANCE</th>
                    <th>STATUS</th>
                    <th>REMARKS</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stockOpname->details as $i => $detail)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td>{{ $detail->sparepart->nomor_part ?? '-' }}</td>
                    <td>{{ $detail->sparepart->nama_part ?? '-' }}</td>
                    <td class="text-center">{{ number_format($detail->system_quantity, 2) }}</td>
                    <td class="text-center">{{ number_format($detail->physical_quantity, 2) }}</td>
                    <td class="text-center">{{ number_format($detail->variance, 2) }}</td>
                    <td class="text-center">{{ ucfirst($detail->status ?? '-') }}</td>
                    <td>{{ $detail->notes ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($stockOpname->description || $stockOpname->notes)
        <br>
        <table class="info-table">
            <tr>
                <td width="15%">DESCRIPTION</td>
                <td width="2%">:</td>
                <td width="83%">{{ $stockOpname->description ?? '-' }}</td>
            </tr>
            <tr>
                <td>NOTES</td>
                <td>:</td>
                <td>{{ $stockOpname->notes ?? '-' }}</td>
            </tr>
        </table>
        @endif

        <table class="signature-table">
            <tr>
                <td width="33%">
                    <div>Dibuat oleh,</div>
                    <div style="margin-top: 40px;">{{ $stockOpname->creator->name ?? '-' }}</div>
                </td>
                <td width="33%">
                    <div>Diverifikasi oleh,</div>
                    <div style="margin-top: 40px;">{{ $stockOpname->approver->name ?? '-' }}</div>
                </td>
                <td width="33%">
                    <div>Disetujui oleh,</div>
                    <div style="margin-top: 40px;">{{ $stockOpname->approver->name ?? '-' }}</div>
                </td>
            </tr>
        </table>

        <div class="footer">
            <p>Dokumen ini dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</p>
        </div>
    </div>
</body>

</html>
