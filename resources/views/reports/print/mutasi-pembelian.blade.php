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
    <title>Laporan Mutasi Pembelian Print</title>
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
                LAPORAN MUTASI PEMBELIAN
            </td>
            <td class="info">
                <div class="info-row"><strong>FORM-MP-RP</strong></div>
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
            <td width="33%">{{ number_format($purchaseItems->count(), 0) }}</td>
        </tr>
        <tr>
            <td>TOTAL QUANTITY</td>
            <td>:</td>
            <td>{{ number_format($purchaseItems->sum('qty'), 0) }}</td>
            <td>TOTAL NILAI</td>
            <td>:</td>
            <td>{{ number_format($purchaseItems->sum('total_harga'), 0) }}</td>
        </tr>
        <tr>
            <td>RATA-RATA HARGA</td>
            <td>:</td>
            <td>{{ number_format($purchaseItems->avg('harga_satuan'), 0) }}</td>
            <td>DICETAK PADA</td>
            <td>:</td>
            <td>{{ now()->format('d M Y H:i:s') }}</td>
        </tr>
    </table>
    <br>
    <strong style="font-size: 10px;">DETAIL MUTASI PEMBELIAN:</strong>
    <table class="items-table" style="margin-top:8px;">
        <thead>
            <tr>
                <th>NO</th>
                <th>TANGGAL</th>
                <th>PART NUMBER</th>
                <th>NAMA PART</th>
                <th>MERK</th>
                <th>PO</th>
                <th>SUPPLIER</th>
                <th>QTY</th>
                <th>HARGA SATUAN</th>
                <th>TOTAL HARGA</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchaseItems as $i => $item)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_po)->format('d/m/Y') }}</td>
                <td>{{ $item->nomor_part ?? '-' }}</td>
                <td>{{ $item->nama_part ?? '-' }}</td>
                <td>{{ $item->nama_merek ?? '-' }}</td>
                <td>{{ $item->nomor_po ?? '-' }}</td>
                <td>{{ $item->supplier_name ?? '-' }}</td>
                <td class="text-center">{{ number_format($item->qty, 0) }}</td>
                <td class="text-right">{{ number_format($item->harga_satuan, 0) }}</td>
                <td class="text-right">{{ number_format($item->total_harga, 0) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background: #f0f0f0; font-weight: bold;">
                <td colspan="7" class="text-center">TOTAL:</td>
                <td class="text-center">{{ number_format($purchaseItems->sum('qty'), 0) }}</td>
                <td class="text-center">-</td>
                <td class="text-right">{{ number_format($purchaseItems->sum('total_harga'), 0) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="remarks" style="margin-top: 20px;">
        <p><strong>Keterangan:</strong></p>
        <ul>
            <li>Laporan ini menampilkan data pembelian berdasarkan Purchase Order yang sudah approved, processed, atau closed</li>
            <li>Data diurutkan berdasarkan tanggal PO terbaru</li>
            <li>Total nilai adalah akumulasi dari semua item yang dibeli dalam periode yang dipilih</li>
        </ul>
    </div>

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
