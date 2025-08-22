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
    <title>Work Order Print</title>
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
    </style>
</head>

<body>
    <table class="header">
        <tr>
            <td class="logo">
                <img src="{{ base_path('public/app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
            </td>
            <td class="title">
                WORK ORDER
            </td>
            <td class="info">
                <div class="info-row"><strong>FORM-WO-RP</strong></div>
                <div class="info-row">NO. REVISI FORM: {{ $permohonan->revisi_form ?? '1' }}</div>
                <div class="info-row">TANGGAL:
                    {{ $permohonan->created_at ? $permohonan->created_at->format('d M Y') : '-' }}</div>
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
                {{ $permohonan->lokasi ? $permohonan->lokasi->lokasi_nama : '-' }}</td>
            <td width="15%">UNIT CODE</td>
            <td width="2%">:</td>
            <td width="33%">{{ $permohonan->unit_code ?? '-' }}</td>
        </tr>
        <tr>
            <td>DATE</td>
            <td>:</td>
            <td>{{ $permohonan->created_at ? $permohonan->created_at->format('d M Y') : '-' }}</td>
            <td>MODEL</td>
            <td>:</td>
            <td>{{ ($permohonan->unit && $permohonan->unit->brand ? $permohonan->unit->brand->nama_brand . ' | ' : '') }}{{ $permohonan->unit ? $permohonan->unit->nama_unit : '-' }}</td>
        </tr>
        <tr>
            <td>ATTN</td>
            <td>:</td>
            <td>{{ $permohonan->requested_by ?? '-' }}</td>
            <td>SERIAL NUMBER</td>
            <td>:</td>
            <td>{{ $permohonan->unit ? $permohonan->unit->serial_number : '-' }}</td>
        </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td>KETERANGAN</td>
            <td>:</td>
            <td>{{ $permohonan->keperluan ?? '-' }}</td>
        </tr>
        <tr>
            <td>PRIORITY</td>
            <td>:</td>
            <td>{{ strtoupper($permohonan->priority_label ?? 'NORMAL') }}</td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
    </table>
    <br>
    <strong style="font-size: 10px;">WORK ORDER: {{ $permohonan->nomor_permohonan }}</strong>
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
            @foreach ($permohonan->details as $i => $detail)
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="text-center">{{ $detail->jumlah_permintaan }} {{ $detail->satuan->nama_satuan ?? '' }}</td>
                    <td>{{ $detail->nomor_part }}</td>
                    <td>{{ $detail->nama_part }}</td>
                    <td class="remarks">{{ $detail->keterangan ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <table class="signature-table">
        <tr>
            <td>REQUESTED BY</td>
            <td>DIKETAHUI OLEH</td>
            <td>APPROVED BY</td>
        </tr>
        <tr>
            <td style="height:80px; vertical-align: top; padding-top: 10px;">
                @if ($permohonan->requested_by)
                    @if (isset($requestedByUser) && $requestedByUser && $requestedByUser->signature)
                        <img src="{{ base_path('storage/app/public/' . $requestedByUser->signature) }}"
                            style="max-height: 40px; max-width: 120px;" alt="Signature">
                    @else
                        <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                    @endif
                    <div style="font-size: 10px; margin-top: 5px;">
                        {{ $permohonan->requested_by ?? '' }}<br><span
                            style="font-size:10px;">{{ $permohonan->requested_at ? $permohonan->requested_at->format('d M Y H:i') : '' }}</span>
                    </div>
                @endif
            </td>
            <td style="height:80px; vertical-align: top; padding-top: 10px;">
                @if ($permohonan->acknowledged_by)
                    @if (isset($acknowledgedByUser) && $acknowledgedByUser && $acknowledgedByUser->signature)
                        <img src="{{ base_path('storage/app/public/' . $acknowledgedByUser->signature) }}"
                            style="max-height: 40px; max-width: 120px;" alt="Signature">
                    @else
                        <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                    @endif
                    <div style="font-size: 10px; margin-top: 5px;">{{ $permohonan->acknowledged_by ?? '' }}<br><span
                        style="font-size:10px;">{{ $permohonan->acknowledged_at ? $permohonan->acknowledged_at->format('d M Y H:i') : '' }}</div>
                @endif
            </td>
            <td style="height:80px; vertical-align: top; padding-top: 10px;">
                @if ($permohonan->approved_by)
                    @if (isset($approvedByUser) && $approvedByUser && $approvedByUser->signature)
                        <img src="{{ base_path('storage/app/public/' . $approvedByUser->signature) }}"
                            style="max-height: 40px; max-width: 120px;" alt="Signature">
                    @else
                        <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                    @endif
                    <div style="font-size: 10px; margin-top: 5px;">{{ $permohonan->approved_by ?? '' }}<br><span
                        style="font-size:10px;">{{ $permohonan->approved_at ? $permohonan->approved_at->format('d M Y H:i') : '' }}</div>
                @endif
            </td>
        </tr>
    </table>
    
    <div class="footer">
        Dicetak pada: {{ now()->format('d M Y H:i:s') }}
    </div>
</body>

</html>
