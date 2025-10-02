@php
    // Helper for date formatting
    if (!function_exists('formatDate')) {
        function formatDate($date)
        {
            return $date ? \Carbon\Carbon::parse($date)->format('d-m-Y') : '-';
        }
    }

    // Helper for currency formatting
    if (!function_exists('formatCurrency')) {
        function formatCurrency($amount)
        {
            return 'RP ' . number_format($amount, 0, ',', '.');
        }
    }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Purchase Order - {{ $purchaseOrder->nomor_po }}</title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 5px;
                font-family: Arial, sans-serif;
                background: white;
            }

            .no-print {
                display: none !important;
            }

            .print-container {
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }
        }

        @media screen {
            body {
                font-family: Arial, sans-serif;
                margin: 20px;
                background: #f5f5f5;
            }

            .print-container {
                background: white;
                padding: 10px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
                max-width: 800px;
                margin: 0 auto;
                border-radius: 8px;
            }

            .print-actions {
                text-align: center;
                margin-bottom: 20px;
                padding: 15px;
                background: #f8f9fa;
                border-radius: 5px;
            }

            .print-actions button {
                background: #007bff;
                color: white;
                border: none;
                padding: 10px 20px;
                margin: 0 5px;
                border-radius: 5px;
                cursor: pointer;
                font-size: 14px;
            }

            .print-actions button:hover {
                background: #0056b3;
            }
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            background: white;
            padding: 5px;
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #2c5530;
            padding-bottom: 1px;
        }

        .logo {
            width: 120px;
            /* height: 0px; */
            text-align: center;
            margin-right: 15px;
        }

        .company-info {
            flex: 1;
        }

        .company-name {
            font-size: 22px;
            font-weight: bold;
            color: #2c5530;
            margin-bottom: 5px;
        }

        .company-subtitle {
            color: #666;
            font-size: 12px;
            margin-bottom: 0px;
        }

        .company-details {
            font-size: 10px;
            color: #333;
            line-height: 1.4;
        }

        .po-info {
            text-align: right;
            font-size: 12px;
            font-weight: bold;
        }

        .order-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .detail-section h3 {
            color: #2c5530;
            margin-bottom: 10px;
            font-size: 12px;
        }

        .detail-section p {
            margin: 5px 0;
            font-size: 10px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .items-table th {
            background: #90EE90;
            padding: 8px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            border: 1px solid #000;
        }

        .items-table td {
            padding: 5px;
            border: 1px solid #000;
            font-size: 9px;
        }

        .vessel-header {
            background: #f0f0f0;
            font-weight: bold;
            text-align: left;
        }

        .invoice-section {
            background: #f9f9f9;
            padding: 7px;
            margin-bottom: 5px;
            border: 1px solid #ddd;
        }

        .invoice-section h4 {
            margin: 0 0 10px 0;
            font-size: 10px;
            color: #333;
        }

        .invoice-details {
            font-size: 11px;
            line-height: 1.4;
        }

        .totals {
            text-align: right;
            margin-bottom: 20px;
        }

        .totals table {
            margin-left: auto;
            border-collapse: collapse;
        }

        .totals td {
            padding: 5px 15px;
            font-size: 12px;
        }

        .totals .total-label {
            font-weight: bold;
            text-align: right;
        }

        .grand-total {
            font-weight: bold;
            border-top: 2px solid #000;
            background: #f0f0f0;
        }

        .payment-terms {
            margin-bottom: 5px;
        }

        .payment-terms h4 {
            color: #2c5530;
            margin-bottom: 5px;
            font-size: 12px;
        }

        .payment-terms p {
            margin: 5px 0;
            font-size: 10px;
        }

        .financial-summary {
            margin: 10px 0;
            border: 1px solid #000;
            padding: 10px;
        }

        .financial-summary h4 {
            color: #2c5530;
            margin-bottom: 10px;
            font-size: 12px;
            text-align: center;
        }

        .financial-table {
            width: 100%;
            border-collapse: collapse;
        }

        .financial-table td {
            padding: 5px;
            border: none;
            font-size: 10px;
        }

        .financial-table .text-right {
            text-align: right;
        }

        .financial-table .grand-total {
            border-top: 2px solid #000;
            font-weight: bold;
            background: #f0f0f0;
        }

        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-top: 15px;
        }

        .signature-block {
            text-align: center;
        }

        .signature-label {
            font-size: 10px;
            font-weight: bold;
            margin-bottom: 60px;
        }

        .signature-name {
            font-size: 10px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }

        .ol-number {
            text-align: right;
            font-size: 10px;
            margin-top: 20px;
            color: #666;
        }

        .ol-grid {
            display: flex;
            gap: 15px;
            margin-top: 5px;
            justify-content: flex-end;
        }

        .ol-column {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .ol-item {
            font-size: 9px;
            padding: 1px 3px;
            min-width: 80px;
            text-align: center;
            line-height: 1.2;
        }

        .right-align {
            text-align: right;
        }

        .biaya-tambahan-section {
            margin-top: 7px;
            padding: 7px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .biaya-tambahan-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
        }

        .biaya-tambahan-table th {
            background: #e0e0e0;
            padding: 5px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
            border: 1px solid #000;
        }

        .biaya-tambahan-table td {
            padding: 8px;
            border: 1px solid #000;
            font-size: 10px;
        }

        .biaya-tambahan-total {
            font-weight: bold;
            border-top: 2px solid #000;
            background: #f0f0f0;
        }

        /* Pagination styles */
        .page-break {
            page-break-before: always;
        }



        /* Print-specific pagination */
        @media print {
            .page-break {
                page-break-before: always;
            }

            /* Force page breaks for better pagination */
            .items-table {
                page-break-inside: auto;
            }

            .items-table tr {
                page-break-inside: avoid;
            }
        }

        /* Keterangan content styling - force 8px font size */
        .payment-terms-and-conditions div {
            font-size: 12px !important;
        }

        .payment-terms-and-conditions div * {
            font-size: 12px !important;
        }
    </style>
</head>
<body>
    <div class="print-container">
        <!-- Print Actions (Screen Only) -->
        <div class="print-actions no-print">
            <button onclick="window.print()">
                <i class="fa fa-print"></i> Print
            </button>
            <button onclick="window.close()">
                <i class="fa fa-times"></i> Close
            </button>
            <button onclick="window.history.back()">
                <i class="fa fa-arrow-left"></i> Back
            </button>
        </div>

        <div class="container">
            <!-- Header Section -->
            <div class="header">
                <div class="logo">
                    <img src="{{ asset('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="100">
                </div>
                <div class="company-info">
                    <div class="company-name">PT. RUNA PERSADA</div>
                    <div class="company-subtitle">MINING AND ENGINEERING CONTRACTOR</div>
                    <div class="company-details">
                        <strong>OFFICE:</strong> JOJO CENTER<br>
                        JL. PLUIT KARANG KARYA I BLOK A KAV. C6 LT. 3A - JAKARTA UTARA 14450<br>
                        <strong>PHONE:</strong> 021 - 666 07 660 / <strong>FAX:</strong> 021 - 666 07 663
                    </div>
                </div>
            </div>

            <!-- Order Details -->
            <div class="order-details">
                <div class="detail-section">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="width: 15%; font-weight: bold; font-size: 10px;">DATE</td>
                            <td style="width: 35%; font-size: 10px;">:&nbsp;{{ formatDate($purchaseOrder->tanggal_po) }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold; font-size: 10px;">TO</td>
                            <td style="font-size: 10px;">:&nbsp;{{ $purchaseOrder->supplier_name }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold; font-size: 10px;">ATTN</td>
                            <td style="font-size: 10px;">:&nbsp;{{ $purchaseOrder->attendance ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: bold; font-size: 10px;">PAGES</td>
                            <td style="font-size: 10px;">:&nbsp;<span id="page-info">1/1</span></td>
                        </tr>
                    </table>
                </div>
                <div class="detail-section" style="text-align: right;">
                    <p><strong>PURCHASE ORDER: {{ $purchaseOrder->nomor_po }}</strong></p>
                    @if($purchaseOrder->isRevision())
                        <p><strong>REVISION: {{ $purchaseOrder->revisi_no }}</strong></p>
                    @endif
                </div>
            </div>

            <!-- Items Table -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 4%; text-align: center;" class="align-center">NO</th>
                        <th style="width: 6%; text-align: center;" class="align-center">QTY</th>
                        <th style="width: 6%; text-align: center;" class="align-center">UOM</th>
                        <th style="width: 35%; text-align: center;" class="align-center">PRODUCT / SPECIFICATION</th>
                        <th style="width: 12%; text-align: center;" class="align-center">UNIT PRICE</th>
                        <th style="width: 6%; text-align: center;" class="align-center">PPN %</th>
                        <th style="width: 6%; text-align: center;" class="align-center">PPH %</th>
                        <th style="width: 12%; text-align: center;" class="align-center">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @if($purchaseOrder->jenisBarang)
                    <tr class="vessel-header">
                        <td colspan="6" style="text-align: left;"><strong>{{ strtoupper($purchaseOrder->jenisBarang->nama_jenis) }}</strong></td>
                    </tr>
                    @endif

                    @php
                        // Process items individually to preserve PPN/PPH per item
                        $displayItems = [];
                        $grandTotal = 0;

                        foreach($purchaseOrder->details as $detail) {
                            // Calculate total price with PPN/PPH per item
                            $itemSubtotal = $detail->qty_ordered * $detail->unit_price;
                            $itemPPN = ($itemSubtotal * ($detail->ppn_percentage ?? 0)) / 100;
                            $itemPPH23 = ($itemSubtotal * ($detail->pph23_percentage ?? 0)) / 100;
                            $itemTotalPrice = $itemSubtotal + $itemPPN + $itemPPH23;

                            $displayItems[] = [
                                'nomor_part' => $detail->sparepart->nomor_part ?? '-',
                                'nama_part' => $detail->sparepart->nama_part ?? '-',
                                'kode_merek' => $detail->kode_merek ?? '-',
                                'kode_satuan' => $detail->kode_satuan,
                                'unit_price' => (float) $detail->unit_price,
                                'total_qty' => (int) $detail->qty_ordered,
                                'total_price' => $itemTotalPrice,
                                'ppn_percentage' => $detail->ppn_percentage ?? 0,
                                'pph23_percentage' => $detail->pph23_percentage ?? 0
                            ];

                            $grandTotal += $itemTotalPrice;
                        }
                    @endphp

                    @foreach($displayItems as $index => $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ number_format($item['total_qty']) }}</td>
                        <td>{{ $item['kode_satuan'] }}</td>
                        <td>
                            <strong>{{ $item['nomor_part'] }} - {{ $item['nama_part'] }} </strong> | {{ $item['kode_merek'] }}
                        </td>
                        <td class="right-align">{{ formatCurrency($item['unit_price']) }}</td>
                        <td class="right-align">{{ formatCurrency($item['total_price']) }}</td>
                    </tr>
                    @endforeach

                    <!-- Empty rows for additional items -->
                    @for($i = count($displayItems); $i < 4; $i++)
                    <tr>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                        <td>&nbsp;</td>
                    </tr>
                    @endfor

                    <tr>
                        <td class="total-label right-align" colspan="5"><strong>TOTAL</strong></td>
                        <td class="right-align"><strong>{{ formatCurrency($grandTotal) }}</strong></td>
                    </tr>

                    <!-- Discount Row -->
                    @if(($purchaseOrder->calculated_discount_total ?? 0) > 0)
                    <tr>
                        <td class="total-label right-align" colspan="5"><strong>DISCOUNT</strong></td>
                        <td class="right-align"><strong>- {{ formatCurrency($purchaseOrder->calculated_discount_total ?? 0) }}</strong></td>
                    </tr>
                    @endif

                    <!-- Subtotal After Discount Row -->
                    @if(($purchaseOrder->calculated_discount_total ?? 0) > 0)
                    <tr>
                        <td class="total-label right-align" colspan="5"><strong>SUBTOTAL AFTER DISCOUNT</strong></td>
                        <td class="right-align"><strong>{{ formatCurrency($purchaseOrder->calculated_subtotal_after_discount ?? $purchaseOrder->calculated_subtotal ?? $purchaseOrder->total_amount) }}</strong></td>
                    </tr>
                    @endif

                    <!-- PPN Row -->
                    @if($purchaseOrder->ppn_percentage > 0)
                    <tr>
                        <td class="total-label right-align" colspan="5"><strong>PPN</strong></td>
                        <td class="right-align"><strong>{{ formatCurrency($purchaseOrder->calculated_ppn_amount ?? 0) }}</strong></td>
                    </tr>
                    @endif

                    <!-- PPH Row -->
                    @if(($purchaseOrder->calculated_pph23_amount ?? 0) > 0)
                    <tr>
                        <td class="total-label right-align" colspan="5"><strong>PPH</strong></td>
                        <td class="right-align"><strong>{{ formatCurrency($purchaseOrder->calculated_pph23_amount ?? 0) }}</strong></td>
                    </tr>
                    @endif

                    <!-- Biaya Tambahan Row -->
                    @if(($purchaseOrder->biayaTambahan->sum('nominal') ?? 0) > 0)
                    <tr>
                        <td class="total-label right-align" colspan="5"><strong>BIAYA TAMBAHAN</strong></td>
                        <td class="right-align"><strong>{{ formatCurrency($purchaseOrder->biayaTambahan->sum('nominal') ?? 0) }}</strong></td>
                    </tr>
                    @endif

                    <tr class="grand-total">
                        <td class="total-label right-align" colspan="5"><strong>GRAND TOTAL</strong></td>
                        <td class="right-align"><strong>{{ formatCurrency($purchaseOrder->calculated_grand_total ?? $purchaseOrder->total_amount) }}</strong></td>
                    </tr>
                </tbody>
            </table>

            <!-- Biaya Tambahan Section -->
            @if($purchaseOrder->biayaTambahan->count() > 0)
            <div class="biaya-tambahan-section" style="margin-bottom: 5px;">
                {{-- <h5>RINCIAN BIAYA TAMBAHAN</h5> --}}
                <p style="padding-bottom: 5px; padding-top: 0px; font-size: 12px; margin-bottom: 0px; margin-top: 0px; font-weight: bold;">RINCIAN BIAYA TAMBAHAN</p>
                <table class="biaya-tambahan-table">
                    <thead>
                        <tr>
                            <th width="10%" class="align-center" style="text-align: center;">No</th>
                            <th width="40%" class="align-center" style="text-align: center;">Jenis Biaya</th>
                            <th width="25%" class="align-center" style="text-align: center;">Keterangan</th>
                            <th width="25%" class="align-center" style="text-align: center;">Nominal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($purchaseOrder->biayaTambahan as $index => $biaya)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $biaya->nama_biaya }}</td>
                            <td>{{ $biaya->keterangan ?: '-' }}</td>
                            <td class="right-align">{{ formatCurrency($biaya->nominal) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="biaya-tambahan-total">
                            <td colspan="3" class="total-label right-align"><strong>TOTAL BIAYA TAMBAHAN:</strong></td>
                            <td class="right-align"><strong>{{ formatCurrency($purchaseOrder->biayaTambahan->sum('nominal')) }}</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            @endif
            <!-- Financial Information Section -->
            @php
                // Calculate financial totals from items (per item PPN/PPH)
                $subtotal = 0;
                $totalPPN = 0;
                $totalPPH23 = 0;
                foreach($purchaseOrder->details as $detail) {
                    $itemSubtotal = $detail->qty_ordered * $detail->unit_price;
                    $itemPPN = ($itemSubtotal * ($detail->ppn_percentage ?? 0)) / 100;
                    $itemPPH23 = ($itemSubtotal * ($detail->pph23_percentage ?? 0)) / 100;
                    
                    $subtotal += $itemSubtotal;
                    $totalPPN += $itemPPN;
                    $totalPPH23 += $itemPPH23;
                }
                
                $discountTotal = $purchaseOrder->calculated_discount_total ?? 0;
                $subtotalAfterDiscount = max(0, $subtotal - $discountTotal);
                $biayaTambahanTotal = $purchaseOrder->biayaTambahan->sum('nominal');
                $grandTotal = $subtotalAfterDiscount + $totalPPN + $totalPPH23 + $biayaTambahanTotal;
            @endphp
            
            @if($subtotal > 0 || $totalPPN > 0 || $totalPPH23 > 0 || $discountTotal > 0)
            <div class="financial-summary">
                <h4>FINANCIAL SUMMARY</h4>
                <table class="financial-table">
                    <tr>
                        <td><strong>Subtotal:</strong></td>
                        <td class="text-right">{{ formatCurrency($subtotal) }}</td>
                    </tr>
                    @if($discountTotal > 0)
                    <tr>
                        <td><strong>Discount:</strong></td>
                        <td class="text-right">- {{ formatCurrency($discountTotal) }}</td>
                    </tr>
                    <tr>
                        <td><strong>Subtotal setelah Discount:</strong></td>
                        <td class="text-right">{{ formatCurrency($subtotalAfterDiscount) }}</td>
                    </tr>
                    @endif
                    @if($totalPPN > 0)
                    <tr>
                        <td><strong>PPN (per item):</strong></td>
                        <td class="text-right">{{ formatCurrency($totalPPN) }}</td>
                    </tr>
                    @endif
                    @if($totalPPH23 > 0)
                    <tr>
                        <td><strong>PPH (per item):</strong></td>
                        <td class="text-right">{{ formatCurrency($totalPPH23) }}</td>
                    </tr>
                    @endif
                    @if($biayaTambahanTotal > 0)
                    <tr>
                        <td><strong>Biaya Tambahan:</strong></td>
                        <td class="text-right">{{ formatCurrency($biayaTambahanTotal) }}</td>
                    </tr>
                    @endif
                    <tr class="grand-total">
                        <td><strong>GRAND TOTAL:</strong></td>
                        <td class="text-right"><strong>{{ formatCurrency($grandTotal) }}</strong></td>
                    </tr>
                </table>
            </div>
            @endif

            @if($purchaseOrder->keterangan)
                <div class="payment-terms-and-conditions">
                    <div class="payment-terms-and-conditions-title"><strong>TERMS AND CONDITIONS</strong></div>
                    <div class="payment-terms-and-conditions-content">{!! $purchaseOrder->keterangan ?? '' !!}</div>
                </div>
            @endif
            <div class="payment-terms">
                <p>- <strong>PEMBAYARAN :</strong> {{ $purchaseOrder->payment_remarks ?? '' }}</p>
                <p>- <strong>MOHON CANTUMKAN NO. REFERENSI PO DI INVOICE</strong></p>
                <p>- <strong>NOTE :</strong> {{ $purchaseOrder->remarks ?? '' }}</p>
            </div>
            <!-- Invoice Section -->
            <div class="invoice-section">
                <h4>INVOICE & FAKTUR PAJAK DIBUKA ATAS NAMA:</h4>
                <div class="invoice-details">
                    <strong>PT. RUNA PERSADA</strong><br>
                    JL. PLUIT KARANG KARYA I BLOCK A KAV. C6<br>
                    PENJARINGAN JAKARTA UTARA DKI JAKARTA 14450<br>
                    <strong>NPWP:</strong> 01.957.957.2-091.000
                </div>
            </div>

            <!-- Signatures -->
            <div class="signatures">
                <div class="signature-block">
                    <div class="signature-label">ISSUE BY,</div>
                    @if($purchaseOrder->creator && $purchaseOrder->creator->signature)
                        <img src="{{ route('test.signature', $purchaseOrder->creator->id) . '?t=' . time() }}" style="max-height: 40px; max-width: 120px; margin: 10px 0;" alt="Signature">
                    @endif
                    <div class="signature-name">({{ $purchaseOrder->creator->name ?? 'ABI' }})</div>
                </div>
                @if($purchaseOrder->approver)
                <div class="signature-block">
                    <div class="signature-label">APPROVED BY,</div>
                    @if($purchaseOrder->approver->signature)
                        <img src="{{ route('test.signature', $purchaseOrder->approver->id) . '?t=' . time() }}" style="max-height: 40px; max-width: 120px; margin: 10px 0;" alt="Signature">
                    @endif
                    <div class="signature-name">({{ $purchaseOrder->approver->name ?? 'ANDREAS SALIM' }})</div>
                </div>
                @endif
                @if($purchaseOrder->acknowledger)
                <div class="signature-block">
                    <div class="signature-label">ACKNOWLEDGED BY,</div>
                    @if($purchaseOrder->acknowledger->signature)
                        <img src="{{ route('test.signature', $purchaseOrder->acknowledger->id) . '?t=' . time() }}" style="max-height: 40px; max-width: 120px; margin: 10px 0;" alt="Signature">
                    @endif
                    <div class="signature-name">({{ $purchaseOrder->acknowledger->name ?? 'OEY TON HOA' }})</div>
                </div>
                @endif
            </div>

            <!-- OL Number -->
            @if($purchaseOrder->orderLists && $purchaseOrder->orderLists->count() > 0)
            <div class="ol-number">
                <strong>Order List:</strong><br>
                <div class="ol-grid">
                    @php
                        $orderLists = $purchaseOrder->orderLists->pluck('nomor_ol');
                        $totalOL = $orderLists->count();
                        $rowsPerColumn = 5;
                        $columns = ceil($totalOL / $rowsPerColumn);
                    @endphp

                    @for($col = 0; $col < $columns; $col++)
                        <div class="ol-column">
                            @for($row = 0; $row < $rowsPerColumn; $row++)
                                @php
                                    $index = $col * $rowsPerColumn + $row;
                                @endphp
                                @if($index < $totalOL)
                                    <div class="ol-item">{{ $orderLists[$index] }}</div>
                                @else
                                    <div class="ol-item">&nbsp;</div>
                                @endif
                            @endfor
                        </div>
                    @endfor
                </div>
            </div>
            @endif
        </div>
    </div>

    <script>
        // Function to calculate and display page numbers
        function updatePageNumbers() {
            const container = document.querySelector('.container');

            // Estimate total pages based on content height and print page height
            const printPageHeight = 1123; // A4 height in pixels at 96 DPI
            const contentHeight = container.scrollHeight;
            const totalPages = Math.max(1, Math.ceil(contentHeight / printPageHeight));

            // Update page info display - show only total pages
            const pageInfo = document.getElementById('page-info');
            if (pageInfo) {
                pageInfo.textContent = totalPages;
            }

            // Remove any existing page breaks first
            const existingPageBreaks = container.querySelectorAll('.page-break');
            existingPageBreaks.forEach(breakEl => breakEl.remove());


        }

        // Update page numbers when page loads
        window.addEventListener('load', updatePageNumbers);

        // Update page numbers before print
        window.addEventListener('beforeprint', updatePageNumbers);

        // Clean up after printing
        window.addEventListener('afterprint', function() {
            // Reset page numbers display
            const pageNumbers = document.querySelectorAll('.page-number');
            pageNumbers.forEach(el => {
                el.style.display = 'block';
            });
        });
    </script>
</body>
</html>
