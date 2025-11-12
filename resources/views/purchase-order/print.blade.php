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

    // Helper to get signature as data URI for PDF
    if (!function_exists('getSignatureDataUri')) {
        function getSignatureDataUri($signatureBase64)
        {
            if (!$signatureBase64) {
                return null;
            }

            $signatureData = base64_decode($signatureBase64);
            if (!$signatureData) {
                return null;
            }

            // Detect image type from binary data
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_buffer($finfo, $signatureData);
            finfo_close($finfo);

            // Default to jpeg if detection fails
            $mimeType = $mimeType ?: 'image/jpeg';

            return 'data:' . $mimeType . ';base64,' . $signatureBase64;
        }
    }

    // Helper to estimate total pages for PDF
    function estimateTotalPages($purchaseOrder)
    {
        // Base content height (header, order details, etc.)
        $baseHeight = 400; // pixels

        // Group items first to get accurate count
        $groupedItems = [];
        foreach($purchaseOrder->details as $detail) {
            $nomorPart = $detail->sparepart->nomor_part ?? '-';
            $kodeMerek = $detail->kode_merek ?? '-';
            $key = $nomorPart . '|' . $kodeMerek;

            if (!isset($groupedItems[$key])) {
                $groupedItems[$key] = true;
            }
        }
        $groupedCount = count($groupedItems);

        // Items table height (each item row ~30px, header ~40px)
        $itemsHeight = 40 + ($groupedCount * 30);

        // Empty rows height (6 empty rows max)
        $emptyRows = max(0, 6 - $groupedCount);
        $emptyRowsHeight = $emptyRows * 30;

        // Totals section height
        $totalsHeight = 200; // includes all total rows

        // Biaya tambahan section height
        $biayaTambahanHeight = 0;
        if ($purchaseOrder->biayaTambahan->count() > 0) {
            $biayaTambahanHeight = 100 + ($purchaseOrder->biayaTambahan->count() * 30);
        }

        // Invoice section height
        $invoiceHeight = 100;

        // Payment terms height
        $paymentTermsHeight = 100;

        // Signatures height
        $signaturesHeight = 120;

        // OL number height
        $olHeight = 30;

        // Total content height
        $totalHeight = $baseHeight + $itemsHeight + $emptyRowsHeight + $totalsHeight +
                      $biayaTambahanHeight + $invoiceHeight + $paymentTermsHeight +
                      $signaturesHeight + $olHeight;

        // A4 page height in pixels (approximate for PDF)
        $pageHeight = 800; // Conservative estimate for PDF

        // Calculate total pages
        $totalPages = max(1, ceil($totalHeight / $pageHeight));

        return $totalPages;
    }

    $estimatedPages = estimateTotalPages($purchaseOrder);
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
            padding: 5px;
            max-width: 800px;
            margin: 0 auto;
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
            font-size: 10px;
            margin-bottom: 10px;
        }

        .company-details {
            font-size: 10px;
            color: #333;
            line-height: 1.4;
        }

        .po-info {
            text-align: right;
            font-size: 10px;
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
            padding: 5px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
            border: 1px solid #000000;
        }

        .items-table td {
            padding: 5px;
            border: 1px solid #000000;
            font-size: 10px;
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
            font-size: 10px;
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
            font-size: 10px;
        }

        .payment-terms p {
            margin: 5px 0;
            font-size: 10px;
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



        .ol-number {
            text-align: right;
            font-size: 10px;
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
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 5px;">
            <tr>
                <td width="15%" valign="top" style="padding-right: 5px;" height="72">
                    <img src="{{ public_path('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
                </td>
                <td width="85%" valign="top">
                    <div style="font-size: 22px; font-weight: bold; color: #2c5530; margin-bottom: 5px;">PT. RUNA PERSADA</div>
                    <div style="font-size: 12px; color: #666; margin-bottom: 5px;">MINING AND ENGINEERING CONTRACTOR</div>
                    <div style="font-size: 10px; line-height: 1.4;">
                        <strong>OFFICE:</strong> JOJO CENTER<br>
                        JL. PLUIT KARANG KARYA I BLOK A KAV. C6 LT. 3A - JAKARTA UTARA 14450<br>
                        <strong>PHONE:</strong> 021 - 666 07 660 / <strong>FAX:</strong> 021 - 666 07 663
                    </div>
                </td>
            </tr>
        </table>

        <!-- Separator Line -->
        <hr style="border: 2px solid #2c5530; margin-bottom: 5px;">

        <!-- Order Details -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 5px;">
            <tr>
                <td width="20%" style="padding: 5px 0; font-size: 10px;"><strong>DATE</strong></td>
                <td width="2%" style="padding: 5px 0; font-size: 10px;">:</td>
                <td width="28%" style="padding: 5px 0; font-size: 10px;">{{ formatDate($purchaseOrder->tanggal_po) }}</td>
                <td width="50%" style="padding: 5px 0; font-size: 10px; text-align: right;" colspan="3"><strong>PURCHASE ORDER: {{ $purchaseOrder->nomor_po }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-size: 10px;"><strong>TO</strong></td>
                <td style="padding: 5px 0; font-size: 10px;">:</td>
                <td style="padding: 5px 0; font-size: 10px;">{{ $purchaseOrder->supplier_name }}</td>
                <td style="padding: 5px 0; font-size: 10px;"></td>
                <td style="padding: 5px 0; font-size: 10px;">
                    @if($purchaseOrder->isRevision())
                        REVISION:
                    @endif
                </td>
                <td style="padding: 5px 0; font-size: 10px;">
                    @if($purchaseOrder->isRevision())
                        {{ $purchaseOrder->revisi_no }}
                    @endif
                </td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-size: 10px;"><strong>ATTN</strong></td>
                <td style="padding: 5px 0; font-size: 10px;">:</td>
                <td style="padding: 5px 0; font-size: 10px;">{{ $purchaseOrder->attendance ?? '-' }}</td>
                <td style="padding: 5px 0; font-size: 10px;"></td>
                <td style="padding: 5px 0; font-size: 10px;"></td>
                <td style="padding: 5px 0; font-size: 10px;"></td>
            </tr>
            <tr>
                <td style="padding: 5px 0; font-size: 10px;"><strong>PAGES</strong></td>
                <td style="padding: 5px 0; font-size: 10px;">:</td>
                <td style="padding: 5px 0; font-size: 10px;">{{ $estimatedPages }}</td>
                <td style="padding: 5px 0; font-size: 10px;"></td>
                <td style="padding: 5px 0; font-size: 10px;"></td>
                <td style="padding: 5px 0; font-size: 10px;"></td>
            </tr>
        </table>

        <!-- Items Table -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 5px; border-collapse: collapse;">
            <thead>
                <tr style="background-color: #90EE90;">
                    <th width="5%" style="padding: 5px; text-align: center; font-size: 10px; font-weight: bold; border: 1px solid #000000;">NO</th>
                    <th width="8%" style="padding: 5px; text-align: center; font-size: 10px; font-weight: bold; border: 1px solid #000000;">QTY</th>
                    <th width="8%" style="padding: 5px; text-align: center; font-size: 10px; font-weight: bold; border: 1px solid #000000;">UOM</th>
                    <th width="44%" style="padding: 5px; text-align: center; font-size: 10px; font-weight: bold; border: 1px solid #000000;">PRODUCT / SPECIFICATION</th>
                    <th width="18%" style="padding: 5px; text-align: center; font-size: 10px; font-weight: bold; border: 1px solid #000000;">UNIT PRICE</th>
                    <th width="17%" style="padding: 5px; text-align: center; font-size: 10px; font-weight: bold; border: 1px solid #000000;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @if($purchaseOrder->jenisBarang)
                <tr style="background-color: #f0f0f0; font-weight: bold;">
                    <td colspan="6" style="padding: 5px; text-align: left; font-size: 10px; border: 1px solid #000000;"><strong>{{ strtoupper($purchaseOrder->jenisBarang->nama_jenis) }}</strong></td>
                </tr>
                @endif

                @php
                    // Process items individually to preserve PPN/PPH per item
                    $displayItems = [];
                    $subtotal = 0;
                    $totalPPN = 0;
                    $totalPPH23 = 0;

                    foreach($purchaseOrder->details as $detail) {
                        // Calculate subtotal and PPN/PPH per item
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
                            'total_price_original' => $detail->total_price,
                            'ppn_percentage' => $detail->ppn_percentage ?? 0,
                            'pph23_percentage' => $detail->pph23_percentage ?? 0,
                            'is_non_inventory' => $detail->is_non_inventory ?? 0
                        ];

                        $subtotal += $itemSubtotal;
                        $totalPPN += $itemPPN;
                        $totalPPH23 += $itemPPH23;
                    }

                    // Calculate grand total like in show.blade.php
                    $discountTotal = $purchaseOrder->calculated_discount_total ?? 0;
                    $subtotalAfterDiscount = max(0, $subtotal - $discountTotal);
                    $biayaTambahanTotal = $purchaseOrder->biayaTambahan->sum('nominal');
                    $grandTotal = $subtotalAfterDiscount + $totalPPN + $totalPPH23 + $biayaTambahanTotal;
                    $grandTotalOriginal = $subtotal;
                @endphp

                @foreach($displayItems as $index => $item)
                <tr>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">{{ $loop->iteration }}</td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">{{ number_format($item['total_qty']) }}</td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">{{ $item['kode_satuan'] }}</td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">
                        @if($item['is_non_inventory'] == 1)
                            <strong>{{ $item['nama_part'] }} </strong> | {{ $item['kode_merek'] }}
                        @else
                            <strong>{{ $item['nomor_part'] }} - {{ $item['nama_part'] }} </strong> | {{ $item['kode_merek'] }}
                        @endif
                    </td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; text-align: right;">{{ formatCurrency($item['unit_price']) }}</td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; text-align: right;">{{ formatCurrency($item['total_price_original']) }}</td>
                </tr>
                @endforeach

                <!-- Empty rows for additional items -->
                @for($i = count($displayItems); $i < 4; $i++)
                <tr>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">&nbsp;</td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">&nbsp;</td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">&nbsp;</td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">&nbsp;</td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">&nbsp;</td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px;">&nbsp;</td>
                </tr>
                @endfor

                <tr>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;" colspan="5"><strong>TOTAL</strong></td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($grandTotalOriginal) }}</strong></td>
                </tr>

                <!-- Discount Row -->
                @if($discountTotal > 0)
                <tr>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;" colspan="5"><strong>DISCOUNT</strong></td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;"><strong>- {{ formatCurrency($discountTotal) }}</strong></td>
                </tr>
                @endif

                <!-- Subtotal After Discount Row -->
                @if($discountTotal > 0)
                <tr>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;" colspan="5"><strong>SUBTOTAL AFTER DISCOUNT</strong></td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($subtotalAfterDiscount) }}</strong></td>
                </tr>
                @endif

                <!-- PPN Row -->
                @if($totalPPN > 0)
                <tr>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;" colspan="5"><strong>PPN</strong></td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($totalPPN) }}</strong></td>
                </tr>
                @endif

                <!-- PPH Row -->
                @if($totalPPH23 > 0)
                <tr>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;" colspan="5"><strong>PPH</strong></td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($totalPPH23) }}</strong></td>
                </tr>
                @endif

                <!-- Biaya Tambahan Row -->
                @if(($purchaseOrder->biayaTambahan->sum('nominal') ?? 0) > 0)
                <tr>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;" colspan="5"><strong>BIAYA TAMBAHAN</strong></td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($purchaseOrder->biayaTambahan->sum('nominal') ?? 0) }}</strong></td>
                </tr>
                @endif
                <tr style="font-weight: bold; border-top: 2px solid #333; background-color: #f0f0f0;">
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;" colspan="5"><strong>GRAND TOTAL</strong></td>
                    <td style="padding: 5px; border: 1px solid #000000; font-size: 10px; font-weight: bold; text-align: right;"><strong>{{ formatCurrency($grandTotal) }}</strong></td>
                </tr>
            </tbody>
        </table>

        <!-- Biaya Tambahan Section -->
        @if($purchaseOrder->biayaTambahan->count() > 0)
        <div style="margin-top: 5px;">
            <h4 style="margin: 0 0 10px 0; font-size: 11px; color: #333;">RINCIAN BIAYA TAMBAHAN</h4>
            <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse: collapse; margin-bottom: 5px;">
                <thead>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <th style="padding: 8px; border: 1px solid #000000; font-size: 10px; text-align: center; width: 10%;">No</th>
                        <th style="padding: 8px; border: 1px solid #000000; font-size: 10px; text-align: center; width: 40%;">Jenis Biaya</th>
                        <th style="padding: 8px; border: 1px solid #000000; font-size: 10px; text-align: center; width: 25%;">Keterangan</th>
                        <th style="padding: 8px; border: 1px solid #000000; font-size: 10px; text-align: center; width: 25%;">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($purchaseOrder->biayaTambahan as $index => $biaya)
                    <tr>
                        <td style="padding: 8px; border: 1px solid #000000; font-size: 10px;">{{ $index + 1 }}</td>
                        <td style="padding: 8px; border: 1px solid #000000; font-size: 10px;">{{ $biaya->nama_biaya }}</td>
                        <td style="padding: 8px; border: 1px solid #000000; font-size: 10px;">{{ $biaya->keterangan ?: '-' }}</td>
                        <td style="padding: 8px; border: 1px solid #000000; font-size: 10px; text-align: right;">{{ formatCurrency($biaya->nominal) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background-color: #f0f0f0; font-weight: bold;">
                        <td colspan="3" style="padding: 8px; border: 1px solid #000000; font-size: 10px; text-align: right;"><strong>TOTAL BIAYA TAMBAHAN:</strong></td>
                        <td style="padding: 8px; border: 1px solid #000000; font-size: 10px; text-align: right; font-weight: bold;">{{ formatCurrency($purchaseOrder->biayaTambahan->sum('nominal')) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        @endif
        @if($purchaseOrder->keterangan)
            <div class="payment-terms-and-conditions">
                <div class="payment-terms-and-conditions-title"><strong>TERMS AND CONDITIONS</strong></div>
                <div class="payment-terms-and-conditions-content">{!! $purchaseOrder->keterangan ?? '' !!}</div>
            </div>
        @endif
        <div style="margin-bottom: 5px;">
            <p>- <strong>PEMBAYARAN :</strong> {{ $purchaseOrder->payment_remarks ?? '' }}</p>
            <p>- <strong>MOHON CANTUMKAN NO. REFERENSI PO DI INVOICE</strong></p>
            <p>- <strong>NOTE :</strong> {{ $purchaseOrder->remarks ?? '' }}</p>
        </div>
        <!-- Invoice Section -->
        <div style="background-color: #f9f9f9; padding: 5px; margin-bottom: 5px; border: 1px solid #000000;">
            <h4 style="margin: 0 0 10px 0; font-size: 11px; color: #333;">INVOICE & FAKTUR PAJAK DIBUKA ATAS NAMA:</h4>
            <div style="font-size: 11px; line-height: 1.4;">
                <strong>PT. RUNA PERSADA</strong><br>
                JL. PLUIT KARANG KARYA I BLOCK A KAV. C6<br>
                PENJARINGAN JAKARTA UTARA DKI JAKARTA 14450<br>
                <strong>NPWP:</strong> 01.957.957.2-091.000
            </div>
        </div>
        <!-- Signatures -->
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-top: 10px; font-size: 10px;">
            <tr>
                <td width="33%" style="text-align: center; font-size: 10px; padding-bottom: 10px;">
                    @if($purchaseOrder->creator)
                        ISSUE BY
                    @endif
                </td>
                <td width="33%" style="text-align: center; font-size: 10px; padding-bottom: 10px;">
                    @if($purchaseOrder->approver)
                        APPROVED BY
                    @endif
                </td>
                <td width="33%" style="text-align: center; font-size: 10px; padding-bottom: 10px;">
                    @if($purchaseOrder->acknowledger)
                        ACKNOWLEDGED BY
                    @endif
                </td>
            </tr>
            <tr>
                <td style="height: 80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
                    @if($purchaseOrder->creator)
                        <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;">
                        @if($purchaseOrder->creator->signature)
                            @php
                                $signatureUri = getSignatureDataUri($purchaseOrder->creator->signature);
                            @endphp
                            @if($signatureUri)
                                <img src="{{ $signatureUri }}" style="max-height: 40px; max-width: 120px; margin: 10px 0;" alt="Signature">
                            @endif
                        @endif
                        </div>
                        <div style="font-size: 10px; margin-top: 5px;">
                            ({{ $purchaseOrder->creator->name ?? 'ABI' }})
                        </div>
                    @endif
                </td>
                <td style="height: 80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
                    @if($purchaseOrder->approver)
                        <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;">
                            @if($purchaseOrder->approver->signature)
                                @php
                                    $signatureUri = getSignatureDataUri($purchaseOrder->approver->signature);
                                @endphp
                                @if($signatureUri)
                                    <img src="{{ $signatureUri }}" style="max-height: 40px; max-width: 120px; margin: 10px 0;" alt="Signature">
                                @endif
                            @endif
                        </div>
                        <div style="font-size: 10px; margin-top: 5px;">
                            ({{ $purchaseOrder->approver->name ?? 'ANDREAS SALIM' }})
                        </div>
                    @endif
                </td>
                <td style="height: 80px; vertical-align: top; padding-top: 10px; text-align: center; width: 33%;">
                    @if($purchaseOrder->acknowledger)
                        <div style="border-bottom: 1px solid #000; width: 33%; margin: 0 auto; height: 40px;">
                            @if($purchaseOrder->acknowledger->signature)
                                @php
                                    $signatureUri = getSignatureDataUri($purchaseOrder->acknowledger->signature);
                                @endphp
                                @if($signatureUri)
                                    <img src="{{ $signatureUri }}" style="max-height: 40px; max-width: 120px; margin: 10px 0;" alt="Signature">
                                @endif
                            @endif
                        </div>
                        <div style="font-size: 10px; margin-top: 5px;">
                            ({{ $purchaseOrder->acknowledger->name ?? 'OEY TON HOA' }})
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        <!-- OL Number -->
        @if($purchaseOrder->orderLists && $purchaseOrder->orderLists->count() > 0)
        <div style="text-align: right; font-size: 10px; margin-top: 5px; color: #666;">
            <strong>Order List:</strong><br>
            <div style="display: flex; gap: 15px; margin-top: 5px; justify-content: flex-end;">
                @php
                    $orderLists = $purchaseOrder->orderLists->pluck('nomor_ol');
                    $totalOL = $orderLists->count();
                    $rowsPerColumn = 5;
                    $columns = ceil($totalOL / $rowsPerColumn);
                @endphp

                @for($col = 0; $col < $columns; $col++)
                    <div style="display: flex; flex-direction: column; gap: 2px;">
                        @for($row = 0; $row < $rowsPerColumn; $row++)
                            @php
                                $index = $col * $rowsPerColumn + $row;
                            @endphp
                            @if($index < $totalOL)
                                <div style="font-size: 10px; padding: 1px 3px; min-width: 80px; text-align: right; line-height: 1.2;">{{ $orderLists[$index] }}</div>
                            @else
                                <div style="font-size: 10px; padding: 1px 3px; min-width: 80px; text-align: right; line-height: 1.2;">&nbsp;</div>
                            @endif
                        @endfor
                    </div>
                @endfor
            </div>
        </div>
        @endif
        </div>
    </div>

</body>
</html>
