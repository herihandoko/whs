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
    <title>Order List Print</title>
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
                ORDER LIST
            </td>
            <td class="info">
                <div class="info-row"><strong>FORM-OL-RP</strong></div>
                <div class="info-row">NO. REVISI FORM: {{ $orderList->revisi_form ?? '1' }}</div>
                <div class="info-row">TANGGAL:
                    {{ $orderList->created_at ? $orderList->created_at->format('d M Y') : '-' }}</div>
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
            <td width="15%">JOB SITE</td>
            <td width="2%">:</td>
            <td width="33%">
                {{ $orderList->lokasi ? $orderList->lokasi->lokasi_nama : '-' }}</td>
            <td width="15%">UNIT CODE</td>
            <td width="2%">:</td>
            <td width="33%">{{ $orderList->unit_code ?? '-' }}</td>
        </tr>
        <tr>
            <td>DATE</td>
            <td>:</td>
            <td>{{ $orderList->tanggal_ol ? \Carbon\Carbon::parse($orderList->tanggal_ol)->format('d M Y') : '-' }}</td>
            <td>MODEL</td>
            <td>:</td>
            <td>{{ ($orderList->unit && $orderList->unit->brand ? $orderList->unit->brand->nama_brand . ' | ' : '') }}{{ $orderList->unit_name ?? '-' }}</td>
        </tr>
        <tr>
            <td>ATTN</td>
            <td>:</td>
            <td>{{ $orderList->attender->name ?? '-' }}</td>
            <td>SERIAL NUMBER</td>
            <td>:</td>
            <td>{{ $orderList->serial_number ?? '-' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td>CATEGORY</td>
            <td>:</td>
            <td>{{ ucfirst($orderList->category ?? '-') }}</td>
        </tr>
    </table>
    <br>
    <strong style="font-size: 10px;">ORDER LIST: {{ $orderList->nomor_ol }}</strong>
    <table class="items-table" style="margin-top:8px;">
        <thead>
            <tr>
                <th>NO</th>
                <th>QTY</th>
                <th>PART NUMBER</th>
                <th>PART NAME</th>
                <th>REMARKS</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orderList->details as $i => $detail)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center">
                        {{ $detail->jumlah_permintaan }}
                        {{ $detail->satuan ? $detail->satuan->kode_satuan : ($detail->satuan_id ? '' : 'PCS') }}
                    </td>
                    <td>{{ $detail->nomor_part }}</td>
                    <td>{{ $detail->nama_part }}</td>
                    <td class="remarks">{{ $detail->keterangan ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    @if($orderList->workOrders && $orderList->workOrders->count() > 0)
    <div style="margin-top: 2px;">
        <div style="margin-bottom: 8px; font-size: 10px;">Keterangan : {{ $orderList->keterangan ?? '' }}</div>
        <strong style="font-size: 10px;">Work Order :</strong>
        <table style="margin-top: 8px; width: 100%; border-collapse: collapse;">
            <tr>
                @foreach($orderList->workOrders->chunk(5) as $chunk)
                    <td style="vertical-align: top; padding-right: 30px;">
                        @foreach($chunk as $workOrder)
                            <div style="font-size: 10px; margin-bottom: 2px;">{{ $workOrder->nomor_permohonan }}</div>
                        @endforeach
                    </td>
                @endforeach
            </tr>
        </table>
    </div>
    @endif
    <br>
    <table class="signature-table">
        <tr>
            <td align="center" width="33%">CREATED BY</td>
            <td align="center" width="33%"> </td>
            <td align="center" width="33%"> </td>
        </tr>
        <tr>
            <td style="height:80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
                @if ($orderList->creator)
                    <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
                    <div style="font-size: 10px; margin-top: 5px;">
                        {{ $orderList->creator->name ?? '' }}<br><span
                            style="font-size:10px;">{{ $orderList->created_at ? $orderList->created_at->format('d M Y H:i') : '' }}</span>
                    </div>
                @endif
            </td>
        </tr>
    </table>
    <div class="footer">
        Dicetak pada: {{ now()->format('d M Y H:i:s') }}
    </div>
</body>

</html> 