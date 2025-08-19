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
    <title>Laporan Mutasi Stock Print</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
                LAPORAN MUTASI STOCK
            </td>
            <td class="info">
                <div class="info-row"><strong>FORM-MS-RP</strong></div>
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
            <td width="15%">TOTAL ITEMS</td>
            <td width="2%">:</td>
            <td width="33%">{{ number_format($inventoryItems->count(), 0) }}</td>
        </tr>
        <tr>
            <td>TOTAL STOCK MASUK</td>
            <td>:</td>
            <td>{{ number_format($inventoryItems->sum('stock_masuk'), 0) }}</td>
            <td>TOTAL STOCK KELUAR</td>
            <td>:</td>
            <td>{{ number_format($inventoryItems->sum('stock_keluar'), 0) }}</td>
        </tr>
        <tr>
            <td>TOTAL ADJUSTMENT</td>
            <td>:</td>
            <td>{{ number_format($inventoryItems->sum('adjustment'), 0) }}</td>
            <td>DICETAK PADA</td>
            <td>:</td>
            <td>{{ now()->format('d M Y H:i:s') }}</td>
        </tr>
    </table>
    <br>
    <strong style="font-size: 10px;">DETAIL MUTASI STOCK:</strong>
    <table class="items-table" style="margin-top:8px;">
        <thead>
            <tr>
                <th>NO</th>
                <th>PART NUMBER</th>
                <th>NAMA PART</th>
                <th>LOKASI</th>
                <th>UNIT</th>
                <th>STOCK AWAL</th>
                <th>STOCK MASUK</th>
                <th>STOCK KELUAR</th>
                <th>ADJUSTMENT</th>
                <th>STOCK AKHIR</th>
                <th>STOCK AKTUAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($inventoryItems as $i => $item)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $item->nomor_part ?? '-' }}</td>
                <td>{{ $item->nama_part ?? '-' }}</td>
                <td>{{ $item->lokasi_nama ?? '-' }}</td>
                <td>{{ $item->unit ?? '-' }}</td>
                <td class="text-center">{{ number_format($item->stock_awal, 0) }}</td>
                <td class="text-center">{{ number_format($item->stock_masuk, 0) }}</td>
                <td class="text-center">{{ number_format($item->stock_keluar, 0) }}</td>
                <td class="text-center">{{ number_format($item->adjustment, 0) }}</td>
                <td class="text-center">{{ number_format($item->stock_akhir_calculated, 0) }}</td>
                <td class="text-center">{{ number_format($item->stock_akhir, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #f0f0f0; font-weight: bold;">
                <td colspan="5" class="text-center">TOTAL</td>
                <td class="text-center">{{ number_format($inventoryItems->sum('stock_awal'), 0) }}</td>
                <td class="text-center">{{ number_format($inventoryItems->sum('stock_masuk'), 0) }}</td>
                <td class="text-center">{{ number_format($inventoryItems->sum('stock_keluar'), 0) }}</td>
                <td class="text-center">{{ number_format($inventoryItems->sum('adjustment'), 0) }}</td>
                <td class="text-center">{{ number_format($inventoryItems->sum('stock_akhir_calculated'), 0) }}</td>
                <td class="text-center">{{ number_format($inventoryItems->sum('stock_akhir'), 0) }}</td>
            </tr>
        </tfoot>
    </table>

    <table class="signature-table">
        <tr>
            <td width="33%">
                <div>Dibuat oleh,</div>
                <div style="margin-top: 40px;">{{ Auth::user()->name ?? '-' }}</div>
            </td>
            <td width="33%">
                <div>Diverifikasi oleh,</div>
                <div style="margin-top: 40px;">_________________</div>
            </td>
            <td width="33%">
                <div>Disetujui oleh,</div>
                <div style="margin-top: 40px;">_________________</div>
            </td>
        </tr>
    </table>

    <div class="footer">
        <p>Dokumen ini dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</p>
    </div>
</body>

</html>
