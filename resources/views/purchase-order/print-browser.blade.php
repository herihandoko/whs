@php
    // Helper for date formatting
    function formatDate($date)
    {
        return $date ? \Carbon\Carbon::parse($date)->format('d-m-Y') : '-';
    }

    // Helper for currency formatting
    function formatCurrency($amount)
    {
        return 'RP ' . number_format($amount, 0, ',', '.');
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
                padding: 20px;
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
                padding: 30px;
                box-shadow: 0 0 20px rgba(0,0,0,0.1);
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
            padding: 20px;
        }

        .header {
            display: flex;
            align-items: center;
            border-bottom: 2px solid #2c5530;
            padding-bottom: 15px;
        }

        .logo {
            width: 120px;
            height: 72px;
            text-align: center;
            margin-right: 15px;
        }

        .company-info {
            flex: 1;
        }

        .company-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c5530;
            margin-bottom: 5px;
        }

        .company-subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .company-details {
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }

        .po-info {
            text-align: right;
            font-size: 16px;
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
            font-size: 14px;
        }

        .detail-section p {
            margin: 5px 0;
            font-size: 13px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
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
            padding: 8px;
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
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }

        .invoice-section h4 {
            margin: 0 0 10px 0;
            font-size: 12px;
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
            margin-bottom: 30px;
        }

        .payment-terms h4 {
            color: #2c5530;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .payment-terms p {
            margin: 5px 0;
            font-size: 12px;
        }

        .signatures {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-top: 40px;
        }

        .signature-block {
            text-align: center;
        }

        .signature-label {
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 60px;
        }

        .signature-name {
            font-size: 12px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }

        .ol-number {
            text-align: right;
            font-size: 12px;
            margin-top: 20px;
            color: #666;
        }

        .right-align {
            text-align: right;
        }

        .biaya-tambahan-section {
            margin-top: 20px;
            padding: 15px;
            background: #f9f9f9;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .biaya-tambahan-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .biaya-tambahan-table th {
            background: #e0e0e0;
            padding: 8px;
            text-align: left;
            font-size: 11px;
            font-weight: bold;
            border: 1px solid #000;
        }

        .biaya-tambahan-table td {
            padding: 8px;
            border: 1px solid #000;
            font-size: 11px;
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
                    <p><strong>DATE<span style="padding-left:15px"></span>:</strong> {{ formatDate($purchaseOrder->tanggal_po) }}</p>
                    <p><strong>TO<span style="padding-left:31px"></span>:</strong> {{ $purchaseOrder->supplier_name }}</p>
                    <p><strong>ATTN<span style="padding-left:15px"></span>:</strong> {{ $purchaseOrder->attendance ?? '-' }}</p>
                    <p><strong>PAGES<span style="padding-left:5px"></span>:</strong> <span id="page-info">1/1</span></p>
                </div>
                <div class="detail-section" style="text-align: right;">
                    <p><strong>PURCHASE ORDER: {{ $purchaseOrder->nomor_po }}</strong></p>
                </div>
            </div>

            <!-- Items Table -->
            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 5%; text-align: center;" class="align-center">NO</th>
                        <th style="width: 8%; text-align: center;" class="align-center">QTY</th>
                        <th style="width: 8%; text-align: center;" class="align-center">SAT</th>
                        <th style="width: 44%; text-align: center;" class="align-center">PRODUCT / SPECIFICATION</th>
                        <th style="width: 18%; text-align: center;" class="align-center">UNIT PRICE</th>
                        <th style="width: 17%; text-align: center;" class="align-center">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @if($purchaseOrder->jenisBarang)
                    <tr class="vessel-header">
                        <td colspan="6" style="text-align: left;"><strong>{{ strtoupper($purchaseOrder->jenisBarang->nama_jenis) }}</strong></td>
                    </tr>
                    @endif

                    @foreach($purchaseOrder->details as $index => $detail)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ number_format($detail->qty_ordered) }}</td>
                        <td>{{ $detail->kode_satuan }}</td>
                        <td>
                            <strong>{{ $detail->sparepart->nomor_part ?? '-' }} - {{ $detail->kode_merek ?? '-' }}</strong><br>
                            {{ $detail->sparepart->nama_part ?? '-' }}
                        </td>
                        <td class="right-align">{{ formatCurrency($detail->unit_price) }}</td>
                        <td class="right-align">{{ formatCurrency($detail->total_price) }}</td>
                    </tr>
                    @endforeach

                    <!-- Empty rows for additional items -->
                    @for($i = count($purchaseOrder->details); $i < 6; $i++)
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
                        <td class="right-align"><strong>{{ formatCurrency($purchaseOrder->calculated_subtotal ?? $purchaseOrder->total_amount) }}</strong></td>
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
            <div class="biaya-tambahan-section" style="margin-bottom: 10px;">
                <h4>RINCIAN BIAYA TAMBAHAN</h4>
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

            <!-- Payment Terms -->
            <div class="payment-terms">
                <p><strong>Note:</strong></p>
                <p><i>{{ $purchaseOrder->payment_remarks ?? '' }}</i></p>
                <p><i>{{ $purchaseOrder->remarks ?? '' }}</i></p>
                <p><i>{{ $purchaseOrder->keterangan ?? '' }}</i></p>
            </div>

            <!-- Signatures -->
            <div class="signatures">
                <div class="signature-block">
                    <div class="signature-label">ISSUE BY,</div>
                    <div class="signature-name">({{ $purchaseOrder->creator->name ?? 'ABI' }})</div>
                </div>
                <div class="signature-block">
                    <div class="signature-label">APPROVED BY,</div>
                    <div class="signature-name">({{ $purchaseOrder->approver->name ?? 'ANDREAS SALIM' }})</div>
                </div>
                <div class="signature-block">
                    <div class="signature-label">ACKNOWLEDGED BY,</div>
                    <div class="signature-name">({{ $purchaseOrder->acknowledger->name ?? 'OEY TON HOA' }})</div>
                </div>
            </div>

            <!-- OL Number -->
            @if($purchaseOrder->orderLists && $purchaseOrder->orderLists->count() > 0)
            <div class="ol-number">
                OL: {{ $purchaseOrder->orderLists->pluck('nomor_ol')->implode(', ') }}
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
