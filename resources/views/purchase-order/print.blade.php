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
        @page {
            size: A4;
            margin: 1cm;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 9px !important;
            /* background: #f5f5f5; */
        }

        .print-container {
            background: white;
            padding: 10px;
            max-width: 800px;
            margin: 0 auto;
        }

        .container {
            max-width: 100%;
            margin: 0 auto;
            background: white;
            padding: 10px;
        }

        .header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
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
            font-size: 18px;
            font-weight: bold;
            color: #2c5530;
            margin-bottom: 5px;
        }

        .company-subtitle {
            color: #666;
            font-size: 9px;
            margin-bottom: 10px;
        }

        .company-details {
            font-size: 9px;
            color: #333;
            line-height: 1.4;
        }

        .po-info {
            text-align: right;
            font-size: 9px;
            font-weight: bold;
        }

        .order-details {
            margin-bottom: 30px;
        }



        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            background: #90EE90;
            padding: 10px;
            text-align: left;
            font-size: 9px;
            font-weight: bold;
            border: 1px solid #ccc;
        }

        .items-table td {
            padding: 10px;
            border: 1px solid #ccc;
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
            font-size: 9px;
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
            font-size: 9px;
        }

        .totals .total-label {
            font-weight: bold;
            text-align: right;
        }

        .total-label {
            font-weight: bold;
            text-align: right;
            padding: 5px 15px;
        }

        .grand-total {
            font-weight: bold;
            border-top: 2px solid #333;
            background: #f0f0f0;
        }

        .payment-terms {
            margin-bottom: 30px;
        }

        .payment-terms h4 {
            color: #2c5530;
            margin-bottom: 10px;
            font-size: 9px;
        }

        .payment-terms p {
            margin: 5px 0;
            font-size: 9px;
        }

        .signature-table {
            width: 100%;
            margin-top: 40px;
            font-size: 9px;
        }

        .signature-table td {
            height: 60px;
            vertical-align: bottom;
            text-align: center;
            font-size: 9px;
        }



        .ol-number {
            text-align: right;
            font-size: 9px;
            margin-top: 20px;
            color: #666;
        }

        .right-align {
            text-align: right;
        }

        /* Print Specific */
        @media print {
            body {
                background: white;
                margin: 0;
                padding: 0;
            }

            .container {
                box-shadow: none;
                padding: 0;
            }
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
        <div class="container">
        <!-- Header Section -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px;">
            <tr>
                <td width="15%" valign="top" style="padding-right: 20px;">
                    <img src="{{ public_path('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="90">
                </td>
                <td width="85%" valign="top">
                    <div style="font-size: 24px; font-weight: bold; color: #2c5530; margin-bottom: 5px;">PT. RUNA PERSADA</div>
                    <div style="font-size: 14px; color: #666; margin-bottom: 10px;">MINING AND ENGINEERING CONTRACTOR</div>
                    <div style="font-size: 9px; line-height: 1.4;">
                        <strong>OFFICE:</strong> JOJO CENTER<br>
                        JL. PLUIT KARANG KARYA I BLOK A KAV. C6 LT. 3A - JAKARTA UTARA 14450<br>
                        <strong>PHONE:</strong> 021 - 666 07 660 / <strong>FAX:</strong> 021 - 666 07 663
                    </div>
                </td>
            </tr>
        </table>

        <!-- Separator Line -->
        <hr style="border: 2px solid #2c5530; margin-bottom: 20px;">

        <!-- Order Details -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 30px;">
            <tr>
                <td width="20%" style="padding: 5px 0; font-size: 9px;"><strong>DATE:</strong></td>
                <td width="2%" style="padding: 5px 0; font-size: 9px;">:</td>
                <td width="28%" style="padding: 5px 0; font-size: 9px;">{{ formatDate($purchaseOrder->tanggal_po) }}</td>
                <td width="50%" style="padding: 5px 0; font-size: 9px; text-align: right;" colspan="3"><strong>PURCHASE ORDER: {{ $purchaseOrder->nomor_po }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-size: 9px;"><strong>TO:</strong></td>
                <td style="padding: 5px 0; font-size: 9px;">:</td>
                <td style="padding: 5px 0; font-size: 9px;">{{ $purchaseOrder->supplier_name }}</td>
                <td style="padding: 5px 0; font-size: 9px;"></td>
                <td style="padding: 5px 0; font-size: 9px;"></td>
                <td style="padding: 5px 0; font-size: 9px;"></td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-size: 9px;"><strong>ATTN:</strong></td>
                <td style="padding: 5px 0; font-size: 9px;">:</td>
                <td style="padding: 5px 0; font-size: 9px;">{{ $purchaseOrder->supplier_contact ?? '' }}</td>
                <td style="padding: 5px 0; font-size: 9px;"></td>
                <td style="padding: 5px 0; font-size: 9px;"></td>
                <td style="padding: 5px 0; font-size: 9px;"></td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-size: 9px;"><strong>PAGES:</strong></td>
                <td style="padding: 5px 0; font-size: 9px;">:</td>
                <td style="padding: 5px 0; font-size: 9px;"><span id="page-info">1/1</span></td>
                <td style="padding: 5px 0; font-size: 9px;"></td>
                <td style="padding: 5px 0; font-size: 9px;"></td>
                <td style="padding: 5px 0; font-size: 9px;"></td>
            </tr>
        </table>

        <!-- Items Table -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 20px; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #90EE90;">
                    <th width="5%" style="padding: 10px; text-align: left; font-size: 9px; font-weight: bold; border: 1px solid #ccc;">NO</th>
                    <th width="8%" style="padding: 10px; text-align: left; font-size: 9px; font-weight: bold; border: 1px solid #ccc;">QTY</th>
                    <th width="8%" style="padding: 10px; text-align: left; font-size: 9px; font-weight: bold; border: 1px solid #ccc;">SAT</th>
                    <th width="44%" style="padding: 10px; text-align: left; font-size: 9px; font-weight: bold; border: 1px solid #ccc;">PRODUCT / SPECIFICATION</th>
                    <th width="18%" style="padding: 10px; text-align: left; font-size: 9px; font-weight: bold; border: 1px solid #ccc;">UNIT PRICE</th>
                    <th width="17%" style="padding: 10px; text-align: left; font-size: 9px; font-weight: bold; border: 1px solid #ccc;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @if($purchaseOrder->jenisBarang)
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="6" style="padding: 10px; text-align: left; font-size: 9px; border: 1px solid #ccc;"><strong>{{ strtoupper($purchaseOrder->jenisBarang->nama_jenis) }}</strong></td>
                </tr>
                @endif

                @foreach($purchaseOrder->details as $index => $detail)
                <tr>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">{{ $index + 1 }}</td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">{{ number_format($detail->qty_ordered) }}</td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">{{ $detail->kode_satuan }}</td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">
                        <strong>{{ $detail->sparepart->nomor_part ?? '-' }} - {{ $detail->nama_merek ?? '-' }}</strong><br>
                        <span style="font-size: 6px;">{{ $detail->sparepart->nama_part ?? '-' }}</span>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; text-align: right;">{{ formatCurrency($detail->unit_price) }}</td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; text-align: right;">{{ formatCurrency($detail->total_price) }}</td>
                </tr>
                @endforeach

                <!-- Empty rows for additional items -->
                @for($i = count($purchaseOrder->details); $i < 6; $i++)
                <tr>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">&nbsp;</td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">&nbsp;</td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">&nbsp;</td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">&nbsp;</td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">&nbsp;</td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px;">&nbsp;</td>
                </tr>
                @endfor

                <tr>
                    <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 9px;"></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>TOTAL</strong></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->calculated_subtotal ?? $purchaseOrder->total_amount) }}</strong></td>
                </tr>

                <!-- Discount Row -->
                @if(($purchaseOrder->calculated_discount_total ?? 0) > 0)
                <tr>
                    <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 9px;"></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>DISCOUNT</strong></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>- {{ formatCurrency($purchaseOrder->calculated_discount_total ?? 0) }}</strong></td>
                </tr>
                @endif

                <!-- Subtotal After Discount Row -->
                @if(($purchaseOrder->calculated_discount_total ?? 0) > 0)
                <tr>
                    <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 9px;"></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>SUBTOTAL AFTER DISCOUNT</strong></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->calculated_subtotal_after_discount ?? $purchaseOrder->calculated_subtotal ?? $purchaseOrder->total_amount) }}</strong></td>
                </tr>
                @endif

                <!-- PPN Row -->
                @if($purchaseOrder->ppn_percentage > 0)
                <tr>
                    <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 9px;"></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>PPN</strong></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->calculated_ppn_amount ?? 0) }}</strong></td>
                </tr>
                @endif

                <!-- PPH Row -->
                @if(($purchaseOrder->calculated_pph23_amount ?? 0) > 0)
                <tr>
                    <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 9px;"></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>PPH</strong></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->calculated_pph23_amount ?? 0) }}</strong></td>
                </tr>
                @endif

                <!-- Biaya Tambahan Row -->
                @if(($purchaseOrder->biayaTambahan->sum('nominal') ?? 0) > 0)
                <tr>
                    <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 9px;"></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>BIAYA TAMBAHAN</strong></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->biayaTambahan->sum('nominal') ?? 0) }}</strong></td>
                </tr>
                @endif
                <tr style="font-weight: bold; border-top: 2px solid #333; background-color: #f0f0f0;">
                    <td colspan="4" style="padding: 10px; border: 1px solid #ccc; font-size: 9px;"></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>GRAND TOTAL</strong></td>
                    <td style="padding: 10px; border: 1px solid #ccc; font-size: 9px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->calculated_grand_total ?? $purchaseOrder->total_amount) }}</strong></td>
                </tr>
            </tbody>
        </table>

        <!-- Biaya Tambahan Section -->
        @if($purchaseOrder->biayaTambahan->count() > 0)
        <div style="margin-top: 10px;">
            <h4 style="margin: 0 0 10px 0; font-size: 11px; color: #333;">RINCIAN BIAYA TAMBAHAN</h4>
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; margin-bottom: 20px;">
                <thead>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <th style="padding: 8px; border: 1px solid #ccc; font-size: 9px; text-align: left; width: 10%;">No</th>
                        <th style="padding: 8px; border: 1px solid #ccc; font-size: 9px; text-align: left; width: 40%;">Jenis Biaya</th>
                        <th style="padding: 8px; border: 1px solid #ccc; font-size: 9px; text-align: right; width: 25%;">Nominal</th>
                        <th style="padding: 8px; border: 1px solid #ccc; font-size: 9px; text-align: left; width: 25%;">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseOrder->biayaTambahan as $index => $biaya)
                    <tr>
                        <td style="padding: 8px; border: 1px solid #ccc; font-size: 9px;">{{ $index + 1 }}</td>
                        <td style="padding: 8px; border: 1px solid #ccc; font-size: 9px;">{{ $biaya->nama_biaya }}</td>
                        <td style="padding: 8px; border: 1px solid #ccc; font-size: 9px; text-align: right;">{{ formatCurrency($biaya->nominal) }}</td>
                        <td style="padding: 8px; border: 1px solid #ccc; font-size: 9px;">{{ $biaya->keterangan ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <td colspan="2" style="padding: 8px; border: 1px solid #ccc; font-size: 9px; text-align: right;"><strong>TOTAL BIAYA TAMBAHAN:</strong></td>
                        <td style="padding: 8px; border: 1px solid #ccc; font-size: 9px; text-align: right; font-weight: bold;">{{ formatCurrency($purchaseOrder->biayaTambahan->sum('nominal')) }}</td>
                        <td style="padding: 8px; border: 1px solid #ccc; font-size: 9px;"></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif

        <!-- Invoice Section -->
        <div style="background-color: #f9f9f9; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd;">
            <h4 style="margin: 0 0 10px 0; font-size: 9px; color: #333;">INVOICE & FAKTUR PAJAK DIBUKA ATAS NAMA:</h4>
            <div style="font-size: 11px; line-height: 1.4;">
                <strong>PT. RUNA PERSADA</strong><br>
                JL. PLUIT KARANG KARYA I BLOCK A KAV. C6<br>
                PENJARINGAN JAKARTA UTARA DKI JAKARTA 14450<br>
                <strong>NPWP:</strong> 01.957.957.2-091.000
            </div>
        </div>

        <!-- Payment Terms -->
        <div style="margin-bottom: 30px;">
            <p style="margin: 5px 0; font-size: 9px;"><strong>- PEMBAYARAN:</strong> {{ $purchaseOrder->payment_terms ?? 'N60' }}</p>
            <p style="margin: 5px 0; font-size: 9px;"><strong>- MOHON CANTUMKAN NO. REFERENSI PO DI INVOICE</strong></p>
            @if($purchaseOrder->remarks)
            <p style="margin: 5px 0; font-size: 9px;"><strong>- NOTE:</strong> {{ $purchaseOrder->remarks }}</p>
            @else
            <p style="margin: 5px 0; font-size: 9px;"><strong>- NOTE:</strong></p>
            @endif
        </div>

        <!-- Signatures -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 40px; font-size: 9px;">
            <tr>
                <td width="33%" style="text-align: center; font-size: 9px; padding-bottom: 10px;">ISSUE BY</td>
                <td width="33%" style="text-align: center; font-size: 9px; padding-bottom: 10px;">APPROVED BY</td>
                <td width="33%" style="text-align: center; font-size: 9px; padding-bottom: 10px;">ACKNOWLEDGED BY</td>
            </tr>
            <tr>
                <td style="height: 80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
                    <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
                    <div style="font-size: 9px; margin-top: 5px;">
                        ({{ $purchaseOrder->creator->name ?? 'ABI' }})
                    </div>
                </td>
                <td style="height: 80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
                    <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
                    <div style="font-size: 9px; margin-top: 5px;">
                        ({{ $purchaseOrder->approver->name ?? 'ANDREAS SALIM' }})
                    </div>
                </td>
                <td style="height: 80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
                    <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;"></div>
                    <div style="font-size: 9px; margin-top: 5px;">
                        ({{ $purchaseOrder->acknowledger->name ?? 'OEY TON HOA' }})
                    </div>
                </td>
            </tr>
        </table>

        <!-- OL Number -->
        @if($purchaseOrder->orderLists && $purchaseOrder->orderLists->count() > 0)
        <div style="text-align: right; font-size: 9px; margin-top: 20px; color: #666;">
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
