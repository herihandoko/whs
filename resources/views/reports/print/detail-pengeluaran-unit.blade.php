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
    <title>Laporan Detail Pengeluaran Unit Print</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 1cm;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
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
            font-size: 9px;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #000;
            padding: 3px;
            text-align: left;
            font-size: 8px;
            white-space: nowrap;
        }

        .items-table th {
            background: #f0f0f0;
            font-size: 8px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .signature-table {
            width: 100%;
            margin-top: 30px;
            font-size: 9px;
        }

        .signature-table td {
            height: 50px;
            vertical-align: bottom;
            text-align: center;
            font-size: 9px;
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
            font-size: 14px;
        }

        .info {
            width: 200px;
            font-size: 9px;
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
        .signature-table td {
            height: 60px;
            vertical-align: bottom;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <table class="header">
        <tr>
            <td class="logo">
                <img src="{{ base_path('public/app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
            </td>
            <td class="title">
                LAPORAN DETAIL PENGELUARAN UNIT
            </td>
            <td class="info">
                <div class="info-row"><strong>FORM-DPU-RP</strong></div>
                <div class="info-row">NO. REVISI FORM: 1</div>
                <div class="info-row">TANGGAL:
                    {{ now()->format('d M Y') }}</div>
            </td>
            <td class="icon">
                <img src="{{ base_path('public/app-assets/images/logo/logo-safety.png') }}" alt="Icon"
                    height="72">
            </td>
        </tr>
    </table>
    <br>
    <table class="info-table">
        <tr>
            <td width="15%">PERIODE</td>
            <td width="2%">:</td>
            <td width="33%">
                {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</td>
            <td width="15%">TOTAL TRANSAKSI</td>
            <td width="2%">:</td>
            <td width="33%">{{ number_format($expenditureDetails->count(), 0) }}</td>
        </tr>
        <tr>
            <td>TOTAL QUANTITY</td>
            <td>:</td>
            <td>{{ number_format($expenditureDetails->sum('quantity'), 0) }}</td>
            <td>TOTAL VALUE</td>
            <td>:</td>
            <td>Rp {{ number_format($expenditureDetails->sum('total_value'), 0) }}</td>
        </tr>
        <tr>
            <td>DICETAK PADA</td>
            <td>:</td>
            <td>{{ now()->format('d M Y H:i:s') }}</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
        <tr>
            <td>JENIS UNIT</td>
            <td>:</td>
            <td>{{ $jenisUnitName ?? 'Semua Jenis Unit' }}</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>
    <br>
    <strong style="font-size: 9px;">DETAIL PENGELUARAN UNIT:</strong>
    <table class="items-table" style="margin-top:8px;">
        <thead>
            <tr>
                <th>NO</th>
                <th>TANGGAL</th>
                <th>KODE UNIT</th>
                <th>NAMA UNIT</th>
                <th>SERIAL NUMBER</th>
                <th>PART NUMBER</th>
                <th>NAMA PART</th>
                <th>QUANTITY</th>
                @if(!Auth::user()->hasRole('site'))
                <th>HARGA</th>
                <th>TOTAL VALUE</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($expenditureDetails as $i => $item)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $item->tanggal_ol ? \Carbon\Carbon::parse($item->tanggal_ol)->format('d M Y') : '-' }}</td>
                <td>{{ $item->kode_unit ?? '-' }}</td>
                <td>{{ $item->nama_unit ?? '-' }}</td>
                <td>{{ $item->serial_number ?? '-' }}</td>
                <td>{{ $item->nomor_part ?? '-' }}</td>
                <td>{{ $item->nama_part ?? '-' }}</td>
                <td class="text-center">{{ number_format($item->quantity, 0) }}</td>
                @if(!Auth::user()->hasRole('site'))
                <td class="text-right">Rp {{ number_format($item->harga, 0) }}</td>
                <td class="text-right">Rp {{ number_format($item->total_value, 0) }}</td>
                @endif
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #f0f0f0; font-weight: bold;">
                <td colspan="7" class="text-center">TOTAL</td>
                <td class="text-center">{{ number_format($expenditureDetails->sum('quantity'), 0) }}</td>
                @if(!Auth::user()->hasRole('site'))
                <td class="text-right">Rp {{ number_format($expenditureDetails->sum('harga'), 0) }}</td>
                <td class="text-right">Rp {{ number_format($expenditureDetails->sum('total_value'), 0) }}</td>
                @endif
            </tr>
        </tfoot>
    </table>

    <table class="signature-table">
        <tr>
            <td width="100%" style="text-align: left;">
                <div>Dibuat oleh,</div>
                <div style="margin-top: 40px;">{{ Auth::user()->name ?? '-' }}</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        <p>Dokumen ini dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</p>
    </div>
</body>

</html>
