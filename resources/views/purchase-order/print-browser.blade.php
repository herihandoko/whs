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
    <title>Purchase Order Print</title>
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
            text-align: right !important;
        }
        
        /* Override untuk table cells */
        .items-table td.text-right,
        .info-table td.text-right {
            text-align: right !important;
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
    </style>
</head>

<body>
    <div class="print-container">
        <div class="print-buttons no-print">
            <button class="btn-back" onclick="window.location.href='{{ route('purchase-order.index') }}'">Kembali</button>
            <button class="btn-print" onclick="window.print()">Print</button>
            <button class="btn-pdf" onclick="window.open('{{ route('purchase-order.print', $purchaseOrder->id) }}', '_blank')">Cetak PDF</button>
        </div>
        
        <table class="header">
            <tr>
                <td class="logo">
                    <img src="{{ asset('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
                </td>
                <td class="title">
                    PURCHASE ORDER
                </td>
                <td class="info">
                    <div class="info-row"><strong>FORM-PO-RP</strong></div>
                    <div class="info-row">NO. REVISI FORM: {{ $purchaseOrder->revisi_form ?? '1' }}</div>
                    <div class="info-row">TANGGAL:
                        {{ $purchaseOrder->created_at ? $purchaseOrder->created_at->format('d M Y') : '-' }}</div>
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
                    {{ $purchaseOrder->lokasi ? $purchaseOrder->lokasi->lokasi_nama : '-' }}</td>
                <td width="15%">SUPPLIER</td>
                <td width="2%">:</td>
                <td width="33%">{{ $purchaseOrder->supplier ? $purchaseOrder->supplier->nama_supplier : '-' }}</td>
            </tr>
            <tr>
                <td>DATE</td>
                <td>:</td>
                <td>{{ $purchaseOrder->tanggal_po ? \Carbon\Carbon::parse($purchaseOrder->tanggal_po)->format('d M Y') : '-' }}</td>
                <td>ADDRESS</td>
                <td>:</td>
                <td>{{ $purchaseOrder->supplier_address ?? '-' }}</td>
            </tr>
            <tr>
                <td>ATTN</td>
                <td>:</td>
                <td>{{ $purchaseOrder->attendance ?? '-' }}</td>
                <td>PHONE</td>
                <td>:</td>
                <td>{{ $purchaseOrder->supplier_phone ?? '-' }}</td>
            </tr>
            <tr>
                <td>PRIORITY</td>
                <td>:</td>
                <td>{{ ucfirst($purchaseOrder->priority ?? '-') }}</td>
                <td>EMAIL</td>
                <td>:</td>
                <td>{{ $purchaseOrder->supplier_email ?? '-' }}</td>
            </tr>
            <tr>
                <td>TANGGAL DIBUTUHKAN</td>
                <td>:</td>
                <td>{{ $purchaseOrder->tanggal_dibutuhkan ? \Carbon\Carbon::parse($purchaseOrder->tanggal_dibutuhkan)->format('d M Y') : '-' }}</td>
                <td>STATUS</td>
                <td>:</td>
                <td>{{ ucfirst($purchaseOrder->status ?? '-') }}</td>
            </tr>
        </table>
        <br>
        <strong style="font-size: 10px;">PURCHASE ORDER: {{ $purchaseOrder->nomor_po }}</strong>
        
        @if($purchaseOrder->biayaTambahan->count() > 0)
        <br>
        <strong style="font-size: 10px;">BIAYA TAMBAHAN:</strong>
        <table class="items-table" style="margin-top:8px;">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>JENIS BIAYA</th>
                    <th>NOMINAL</th>
                    <th>KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($purchaseOrder->biayaTambahan as $i => $biaya)
                    <tr>
                        <td class="text-center">{{ $i + 1 }}</td>
                        <td>{{ $biaya->nama_biaya }}</td>
                        <td class="text-right">Rp {{ number_format($biaya->nominal, 0, ',', '.') }}</td>
                        <td class="remarks">{{ $biaya->keterangan ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="text-right"><strong>Total Biaya Tambahan:</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($purchaseOrder->biayaTambahan->sum('nominal'), 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        @endif
        
        <table class="items-table" style="margin-top:8px;">
            <thead>
                <tr>
                    <th>NO</th>
                    <th>QTY</th>
                    <th>PART NUMBER</th>
                    <th>PART NAME</th>
                    <th>MEREK</th>
                    <th>UNIT PRICE</th>
                    <th>TOTAL PRICE</th>
                    <th>REMARKS</th>
                </tr>
            </thead>
            <tbody>
                @if($purchaseOrder->details->count() > 0)
                <tr>
                    <td colspan="8" class="text-center text-bold"><b>{{ $purchaseOrder->jenisBarang->nama_jenis ?? '-' }}</b></td>
                </tr>
                <tr>
                    @foreach ($purchaseOrder->details as $i => $detail)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-center">
                                {{ $detail->qty_ordered }}
                                {{ $detail->satuan ? $detail->satuan->nama_satuan : 'PCS' }}
                            </td>
                            <td>{{ $detail->nomor_part }}</td>
                            <td>{{ $detail->nama_part }}</td>
                            <td>{{ $detail->nama_merek ?? '-' }}</td>
                            <td class="text-right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                            <td class="text-right">Rp {{ number_format($detail->total_price, 0, ',', '.') }}</td>
                            <td class="remarks">{{ $detail->keterangan ?? '' }}</td>
                        </tr>
                    @endforeach
                @else
                <tr>
                    <td colspan="8" class="text-center">No data found</td>
                </tr>
                @endif
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="6" class="text-right"><strong>Subtotal:</strong></td>
                    <td class="text-right" style="text-align: right;"><strong>Rp {{ number_format($purchaseOrder->calculated_subtotal ?? $purchaseOrder->details->sum(function($detail) { return $detail->qty_ordered * $detail->unit_price; }), 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
                @if(($purchaseOrder->calculated_discount_total ?? 0) > 0)
                <tr>
                    <td colspan="6" class="text-right"><strong>Discount:</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($purchaseOrder->calculated_discount_total ?? 0, 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="6" class="text-right"><strong>Subtotal setelah Discount:</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($purchaseOrder->calculated_subtotal_after_discount ?? 0, 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
                @endif
                @if(($purchaseOrder->calculated_ppn_amount ?? 0) > 0)
                <tr>
                                                    @php
                                    $ppnRate = (($purchaseOrder->ppn_percentage ?? 0) / 12) * 12;
                                @endphp
                                <td colspan="6" class="text-right"><strong>PPN (Factor: {{ $purchaseOrder->ppn_percentage ?? 0 }}, Rate: {{ number_format($ppnRate, 1) }}%):</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($purchaseOrder->calculated_ppn_amount ?? 0, 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
                @endif
                @if(($purchaseOrder->pph23_amount ?? 0) > 0)
                <tr>
                    <td colspan="6" class="text-right"><strong>PPH 23:</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($purchaseOrder->pph23_amount ?? 0, 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
                @endif
                @if($purchaseOrder->biayaTambahan->sum('nominal') > 0)
                <tr>
                    <td colspan="6" class="text-right"><strong>Biaya Tambahan:</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($purchaseOrder->biayaTambahan->sum('nominal'), 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
                @endif
                <tr style="background-color: #f0f0f0;">
                    <td colspan="6" class="text-right"><strong>GRAND TOTAL:</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($purchaseOrder->calculated_grand_total ?? $purchaseOrder->details->sum(function($detail) { return $detail->qty_ordered * $detail->unit_price; }), 0, ',', '.') }}</strong></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
        <br>
            <div style="margin-top: 5px;">
        - PEMBAYARAN: <strong>{{ $purchaseOrder->payment_remarks ?? '-' }}</strong><br>
        - MOHON CANTUMKAN NO. REFERENSI PO DI INVOICE<br>
        - NOTE: {{ $purchaseOrder->remarks ?? '-' }}
    </div>
        <br>
        <table class="signature-table">
            <tr>
                <td width="33%">
                    <div style="border-bottom: 1px solid black; height: 40px; margin-bottom: 5px;"></div>
                    <strong>Requested By</strong><br>
                    {{ $purchaseOrder->creator ? $purchaseOrder->creator->name : '-' }}
                </td>
                <td width="33%">
                    <div style="border-bottom: 1px solid black; height: 40px; margin-bottom: 5px;"></div>
                    <strong>Acknowledged By</strong><br>
                    {{ $purchaseOrder->acknowledger ? $purchaseOrder->acknowledger->name : '-' }}
                </td>
                <td width="33%">
                    <div style="border-bottom: 1px solid black; height: 40px; margin-bottom: 5px;"></div>
                    <strong>Approved By</strong><br>
                    {{ $purchaseOrder->approver ? $purchaseOrder->approver->name : '-' }}
                </td>
            </tr>
        </table>
        <div class="footer">
            Dicetak pada: {{ now()->format('d M Y H:i:s') }}
        </div>
    </div>
</body>

</html> 