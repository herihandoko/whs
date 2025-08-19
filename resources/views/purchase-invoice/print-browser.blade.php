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
    <title>Purchase Invoice Print</title>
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
            <button class="btn-back" onclick="window.location.href='{{ route('purchase-invoice.index') }}'">Kembali</button>
            <button class="btn-print" onclick="window.print()">Print</button>
            <button class="btn-pdf" onclick="window.open('{{ route('purchase-invoice.print', $purchaseInvoice->id) }}', '_blank')">Cetak PDF</button>
        </div>
        
        <table class="header">
            <tr>
                <td class="logo">
                    <img src="{{ asset('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
                </td>
                <td class="title">
                    <strong>PURCHASE INVOICE</strong><br>
                    <span style="font-size: 12px;">{{ $purchaseInvoice->nomor_invoice }}</span>
                </td>
                <td class="info">
                    <div class="info-row">
                        <strong>Tanggal Invoice:</strong><br>
                        {{ formatDate($purchaseInvoice->tanggal_invoice) }}
                    </div>
                    <div class="info-row">
                        <strong>Status:</strong><br>
                        {{ strtoupper($purchaseInvoice->status) }}
                    </div>
                </td>
            </tr>
        </table>

        <br>

        <!-- Supplier Information -->
        <table class="info-table">
            <tr>
                <td width="15%"><strong>Supplier:</strong></td>
                <td width="35%">{{ $purchaseInvoice->supplier_name }}</td>
                <td width="15%"><strong>Priority:</strong></td>
                <td width="35%">{{ strtoupper($purchaseInvoice->priority) }}</td>
            </tr>
            <tr>
                <td><strong>Alamat:</strong></td>
                <td>{{ $purchaseInvoice->supplier_address ?: '-' }}</td>
                <td><strong>Tanggal Jatuh Tempo:</strong></td>
                <td>{{ formatDate($purchaseInvoice->tanggal_jatuh_tempo) }}</td>
            </tr>
            <tr>
                <td><strong>Telepon:</strong></td>
                <td>{{ $purchaseInvoice->supplier_phone ?: '-' }}</td>
                <td><strong>Email:</strong></td>
                <td>{{ $purchaseInvoice->supplier_email ?: '-' }}</td>
            </tr>
        </table>

        <br>

        <!-- Related Documents -->
        @if($purchaseInvoice->purchaseOrder || $purchaseInvoice->deliveryOrder || $purchaseInvoice->goodsReceipt)
        <table class="info-table">
            <tr>
                <td width="15%"><strong>Related Documents:</strong></td>
                <td width="85%">
                    @if($purchaseInvoice->purchaseOrder)
                        <strong>PO:</strong> {{ $purchaseInvoice->purchaseOrder->nomor_po }}
                    @endif
                    @if($purchaseInvoice->deliveryOrder)
                        @if($purchaseInvoice->purchaseOrder) | @endif
                        <strong>DO:</strong> {{ $purchaseInvoice->deliveryOrder->nomor_do }}
                    @endif
                    @if($purchaseInvoice->goodsReceipt)
                        @if($purchaseInvoice->purchaseOrder || $purchaseInvoice->deliveryOrder) | @endif
                        <strong>GR:</strong> {{ $purchaseInvoice->goodsReceipt->nomor_gr }}
                    @endif
                </td>
            </tr>
        </table>
        <br>
        @endif

        <!-- Invoice Details -->
        <table class="items-table">
            <thead>
                <tr>
                    <th width="5%">No</th>
                    <th width="15%">Nomor Part</th>
                    <th width="25%">Nama Part</th>
                    <th width="10%">Merek</th>
                    <th width="8%">Qty Invoiced</th>
                    <th width="8%">Qty Received</th>
                    <th width="12%">Unit Price</th>
                    <th width="12%">Total Price</th>
                </tr>
            </thead>
            <tbody>
                @forelse($purchaseInvoice->details as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $detail->nomor_part ?: '-' }}</td>
                    <td>{{ $detail->nama_part ?: '-' }}</td>
                    <td>{{ $detail->nama_merek ?: '-' }}</td>
                    <td class="text-center">{{ $detail->qty_invoiced }}</td>
                    <td class="text-center">{{ $detail->qty_received }}</td>
                    <td class="text-right">Rp {{ number_format($detail->unit_price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->total_price, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">No details found</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <br>

        <!-- Financial Summary -->
        <table class="info-table" style="width: 50%; margin-left: auto;">
            <tr>
                <td width="60%"><strong>Subtotal:</strong></td>
                <td width="40%" class="text-right">Rp {{ number_format($purchaseInvoice->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($purchaseInvoice->discount_amount > 0)
            <tr>
                <td><strong>Discount ({{ $purchaseInvoice->discount_percentage }}%):</strong></td>
                <td class="text-right">- Rp {{ number_format($purchaseInvoice->discount_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            @if($purchaseInvoice->tax_amount > 0)
            <tr>
                <td><strong>Tax ({{ $purchaseInvoice->tax_percentage }}%):</strong></td>
                <td class="text-right">+ Rp {{ number_format($purchaseInvoice->tax_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr style="border-top: 2px solid #000;">
                <td><strong>TOTAL AMOUNT:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($purchaseInvoice->total_amount, 0, ',', '.') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Paid Amount:</strong></td>
                <td class="text-right">Rp {{ number_format($purchaseInvoice->paid_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Remaining Amount:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($purchaseInvoice->remaining_amount, 0, ',', '.') }}</strong></td>
            </tr>
        </table>

        <br>

        <!-- Remarks -->
        @if($purchaseInvoice->keterangan || $purchaseInvoice->remarks)
        <table class="info-table">
            <tr>
                <td width="15%"><strong>Keterangan:</strong></td>
                <td width="85%">
                    @if($purchaseInvoice->keterangan)
                        {{ $purchaseInvoice->keterangan }}
                    @endif
                    @if($purchaseInvoice->remarks)
                        @if($purchaseInvoice->keterangan)<br>@endif
                        <strong>Remarks:</strong> {{ $purchaseInvoice->remarks }}
                    @endif
                </td>
            </tr>
        </table>
        <br>
        @endif

        <!-- Signature -->
        <table class="signature-table">
            <tr>
                <td width="50%">
                    <div style="border-top: 1px solid #000; width: 200px; margin: 0 auto; padding-top: 5px;">
                        <strong>CREATED BY</strong><br>
                        <span style="font-size: 9px;">{{ $purchaseInvoice->creator ? $purchaseInvoice->creator->name : '-' }}</span>
                    </div>
                </td>
                <td width="50%">
                    <div style="border-top: 1px solid #000; width: 200px; margin: 0 auto; padding-top: 5px;">
                        <strong>APPROVED BY</strong><br>
                        <span style="font-size: 9px;">{{ $purchaseInvoice->approver ? $purchaseInvoice->approver->name : '-' }}</span>
                    </div>
                </td>
            </tr>
        </table>

        <div class="footer">
            <p>Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
