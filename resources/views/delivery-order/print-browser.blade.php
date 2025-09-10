@php
    // Helper for date formatting
    function formatDate($date)
    {
        return $date ? \Carbon\Carbon::parse($date)->format('d-m-Y') : '-';
    }
    $title = 'DELIVERY ORDER';
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delivery Order Print</title>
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
            width: 120px;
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

        .signature-table {
            width: 100%;
            margin-top: 40px;
            font-size: 10px;
        }

        .signature-table td {
            height: 60px;
            vertical-align: bottom;
            text-align: left;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <div class="print-container">
        <div class="print-buttons no-print">
            <button class="btn-back" onclick="window.location.href='{{ route('delivery-order.index') }}'">Kembali</button>
            <button class="btn-print" onclick="window.print()">Print</button>
            <button class="btn-pdf" onclick="window.open('{{ route('delivery-order.print', $deliveryOrder->id) }}', '_blank')">Cetak PDF</button>
        </div>

        @include('partial.header-print')
        <br>
        <table class="info-table">
            <tr>
                <td width="15%">JOB SITE</td>
                <td width="2%">:</td>
                <td width="33%">
                    {{ $deliveryOrder->lokasi ? $deliveryOrder->lokasi->lokasi_nama : '-' }}</td>
                <td width="15%">SOURCE</td>
                <td width="2%">:</td>
                <td width="33%">
                    @if($deliveryOrder->order_list_id)
                        Order List ({{ $deliveryOrder->orderList->nomor_ol ?? 'N/A' }})
                    @elseif($deliveryOrder->purchase_order_id)
                        Purchase Order ({{ $deliveryOrder->purchaseOrder->nomor_po ?? 'N/A' }})
                    @elseif(!$deliveryOrder->order_list_id && !$deliveryOrder->purchase_order_id)
                        Manual Input
                    @else
                        -
                    @endif
                </td>
            </tr>
            <tr>
                <td>DATE</td>
                <td>:</td>
                <td>{{ $deliveryOrder->tanggal_do ? \Carbon\Carbon::parse($deliveryOrder->tanggal_do)->format('d M Y') : '-' }}</td>
                <td>PO NUMBER</td>
                <td>:</td>
                <td>
                    {{ $deliveryOrder->purchaseOrder ? $deliveryOrder->purchaseOrder->nomor_po : '-' }}
                </td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td>OL NUMBER</td>
                <td>:</td>
                <td>
                    @php
                        $olNumbers = [];
                        // Get OL from direct relationship
                        if ($deliveryOrder->orderList) {
                            $olNumbers[] = $deliveryOrder->orderList->nomor_ol;
                        }
                        // Get OL from Purchase Order relationship
                        if ($deliveryOrder->purchaseOrder && $deliveryOrder->purchaseOrder->orderLists) {
                            foreach ($deliveryOrder->purchaseOrder->orderLists as $ol) {
                                if (!in_array($ol->nomor_ol, $olNumbers)) {
                                    $olNumbers[] = $ol->nomor_ol;
                                }
                            }
                        }
                        $olNumbersString = !empty($olNumbers) ? implode(',', $olNumbers) : '-';
                    @endphp
                    {{ $olNumbersString }}
                </td>
            </tr>
            <tr>
                <td>ATTN</td>
                <td>:</td>
                <td>{{ $deliveryOrder->creator ? $deliveryOrder->creator->name : '-' }}</td>
                <td>PRIORITY</td>
                <td>:</td>
                <td>{{ ucfirst($deliveryOrder->priority ?? '-') }}</td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            @if($deliveryOrder->jalur_pengiriman)
            <tr>
                <td>SHIPPING</td>
                <td>:</td>
                <td>{{ \App\Models\DeliveryOrder::getJalurPengirimanLabels()[$deliveryOrder->jalur_pengiriman] ?? $deliveryOrder->jalur_pengiriman }}</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>COURIER</td>
                <td>:</td>
                <td>{{ $deliveryOrder->jasa_pengiriman ?? '-' }}</td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            @endif
        </table>
        <br>
        <strong style="font-size: 10px;">DELIVERY ORDER: {{ $deliveryOrder->nomor_do }}</strong>
        <table class="items-table" style="margin-top:8px;">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>PART NUMBER</th>
                    <th>PART NAME</th>
                    <th>MEREK</th>
                    <th>QTY</th>
                    <th>REMARKS</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($deliveryOrder->details as $i => $detail)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $detail->nomor_part }}</td>
                        <td>{{ $detail->nama_part }}</td>
                        <td>{{ $detail->nama_merek ?? '-' }}</td>
                        <td class="text-center">{{ $detail->qty_ordered }}</td>
                        <td class="remarks">{{ $detail->keterangan ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <br>
        <table class="signature-table">
            <tr>
                <td align="left" width="100%">CREATED BY</td>
            </tr>
            <tr>
                <td style="height:80px; vertical-align: top; padding-top: 10px; text-align: left; width: 100%;">
                    @if ($deliveryOrder->creator)
                        <div style="border-bottom: 1px solid #000; width: 200px; height: 40px;"></div>
                        <div style="font-size: 10px; margin-top: 5px;">
                            {{ $deliveryOrder->creator->name ?? '' }}<br><span
                                style="font-size:10px;">{{ $deliveryOrder->created_at ? $deliveryOrder->created_at->format('d M Y H:i') : '' }}</span>
                        </div>
                    @endif
                </td>
            </tr>
        </table>
        <br>
        <div class="footer">
            Dicetak pada: {{ now()->format('d M Y H:i:s') }}
        </div>
    </div>


</body>

</html>
