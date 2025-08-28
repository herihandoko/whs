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
    <title>Inquiry Print</title>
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

        .page-break {
            page-break-after: always;
        }

        .supplier-highlight {
            background: #e8f4fd;
            padding: 8px;
            border: 1px solid #b3d9ff;
            margin-bottom: 10px;
            border-radius: 4px;
        }

        .supplier-title {
            font-weight: bold;
            font-size: 14px;
            color: #0066cc;
            margin-bottom: 5px;
        }

        .supplier-page {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="print-container">
        <div class="print-buttons no-print">
            <button class="btn-back" onclick="window.location.href='{{ route('inquiry.index') }}'">Kembali</button>
            <button class="btn-print" onclick="window.print()">Print</button>
            <button class="btn-pdf" onclick="window.open('{{ route('inquiry.print', $inquiry->id) }}', '_blank')">Cetak PDF</button>
        </div>

        @if($inquiry->suppliers->count() > 0)
            @foreach($inquiry->suppliers as $supplierIndex => $supplier)
                <div class="supplier-page">
                    <table class="header">
                        <tr>
                            <td class="logo">
                                <img src="{{ asset('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
                            </td>
                            <td class="title">
                                INQUIRY
                            </td>
                            <td class="info">
                                <div class="info-row"><strong>FORM-INQ-RP</strong></div>
                                <div class="info-row">NO. REVISI FORM: 1</div>
                                <div class="info-row">TANGGAL:
                                    {{ $inquiry->created_at ? $inquiry->created_at->format('d M Y') : '-' }}</div>
                            </td>
                            <td class="icon">
                                <img src="{{ asset('app-assets/images/logo/logo-safety.png') }}" alt="Icon"
                                    height="72">
                            </td>
                        </tr>
                    </table>
                    <br>

                    <!-- Supplier Highlight -->
                    <div class="supplier-highlight">
                        <div class="supplier-title">SUPPLIER: {{ $supplier->nama_supplier }}</div>
                        <div>Halaman {{ $supplierIndex + 1 }} dari {{ $inquiry->suppliers->count() }}</div>
                    </div>

                    <table class="info-table">
                        <tr>
                            <td width="15%">JOB SITE</td>
                            <td width="2%">:</td>
                            <td width="33%">
                                {{ $inquiry->lokasi ? $inquiry->lokasi->lokasi_nama : '-' }}</td>
                            <td width="15%">INQUIRY NO</td>
                            <td width="2%">:</td>
                            <td width="33%">{{ $inquiry->nomor_inquiry ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>DATE</td>
                            <td>:</td>
                            <td>{{ $inquiry->tanggal_inquiry ? \Carbon\Carbon::parse($inquiry->tanggal_inquiry)->format('d M Y') : '-' }}</td>
                            <td>CATEGORY</td>
                            <td>:</td>
                            <td>{{ strtoupper($inquiry->category ?? 'NORMAL') }}</td>
                        </tr>
                        <tr>
                            <td>UNIT CODE</td>
                            <td>:</td>
                            <td>{{ $inquiry->unit_code ?: '-' }}</td>
                            <td>SUPPLIER</td>
                            <td>:</td>
                            <td><strong>{{ $supplier->nama_supplier }}</strong></td>
                        </tr>
                        <tr>
                            <td>UNIT NAME</td>
                            <td>:</td>
                            <td>{{ $inquiry->unit_name ?: '-' }}</td>
                            <td>REMARKS</td>
                            <td>:</td>
                            <td>{{ $inquiry->keterangan ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td>CREATED BY</td>
                            <td>:</td>
                            <td>{{ $inquiry->creator ? $inquiry->creator->name : '-' }}</td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                    </table>
                    <br>
                    <strong style="font-size: 10px;">INQUIRY: {{ $inquiry->nomor_inquiry }} - {{ $supplier->nama_supplier }}</strong>
                    <table class="items-table" style="margin-top:8px;">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>QTY</th>
                                <th>SATUAN</th>
                                <th>PART NUMBER</th>
                                <th>SPAREPART</th>
                                <th>BRAND</th>
                                <th>PRICE</th>
                                <th>STOCK</th>
                                <th>WEIGHT</th>
                                <th>LOCATION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inquiry->details as $i => $detail)
                                <tr>
                                    <td class="text-center">{{ $i + 1 }}</td>
                                    <td class="text-center">{{ $detail->qty }}</td>
                                    <td class="text-center">{{ $detail->satuan ? $detail->satuan->nama_satuan : '' }}</td>
                                    <td>{{ $detail->sparepart ? $detail->sparepart->nomor_part : '' }}</td>
                                    <td>{{ $detail->sparepart ? $detail->sparepart->nama_part : '' }}</td>
                                    <td>
                                        @if(isset($supplierFeedback[$supplier->id][$detail->id]))
                                            @foreach($supplierFeedback[$supplier->id][$detail->id] as $fb)
                                                @if($fb->brand)
                                                    {{ $fb->brand }}{{ !$loop->last ? ', ' : '' }}
                                                @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($supplierFeedback[$supplier->id][$detail->id]))
                                            @foreach($supplierFeedback[$supplier->id][$detail->id] as $fb)
                                                @if($fb->price)
                                                    Rp {{ number_format($fb->price, 0, ',', '.') }}{{ !$loop->last ? ', ' : '' }}
                                                @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($supplierFeedback[$supplier->id][$detail->id]))
                                            @foreach($supplierFeedback[$supplier->id][$detail->id] as $fb)
                                                @if($fb->stock)
                                                    {{ number_format($fb->stock, 0, ',', '.') }}{{ !$loop->last ? ', ' : '' }}
                                                @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($supplierFeedback[$supplier->id][$detail->id]))
                                            @foreach($supplierFeedback[$supplier->id][$detail->id] as $fb)
                                                @if($fb->weight)
                                                    {{ number_format($fb->weight, 2, ',', '.') }}{{ $fb->satuan ? ' ' . $fb->satuan : '' }}{{ !$loop->last ? ', ' : '' }}
                                                @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if(isset($supplierFeedback[$supplier->id][$detail->id]))
                                            @foreach($supplierFeedback[$supplier->id][$detail->id] as $fb)
                                                @if($fb->location)
                                                    {{ $fb->location }}{{ !$loop->last ? ', ' : '' }}
                                                @endif
                                            @endforeach
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <br>
                    <table class="signature-table">
                        <tr>
                            <td>CREATED BY</td>
                            <td>REVIEWED BY</td>
                            <td>APPROVED BY</td>
                        </tr>
                        <tr>
                            <td style="height:80px; vertical-align: top; padding-top: 10px;">
                                @if ($inquiry->creator)
                                    <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                                    <div style="font-size: 10px; margin-top: 5px;">
                                        {{ $inquiry->creator->name ?? '' }}<br><span
                                            style="font-size:10px;">{{ $inquiry->created_at ? $inquiry->created_at->format('d M Y H:i') : '' }}</span>
                                    </div>
                                @endif
                            </td>
                            <td style="height:80px; vertical-align: top; padding-top: 10px;">
                                <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                                <div style="font-size: 10px; margin-top: 5px;">
                                    <br><span style="font-size:10px;"></span>
                                </div>
                            </td>
                            <td style="height:80px; vertical-align: top; padding-top: 10px;">
                                <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                                <div style="font-size: 10px; margin-top: 5px;">
                                    <br><span style="font-size:10px;"></span>
                                </div>
                            </td>
                        </tr>
                    </table>

                    <div class="footer">
                        Dicetak pada: {{ now()->format('d M Y H:i:s') }} | Supplier: {{ $supplier->nama_supplier }}
                    </div>
                </div>

                @if(!$loop->last)
                    <div class="page-break"></div>
                @endif
            @endforeach
        @else
            <!-- Single page for inquiry without suppliers -->
            <table class="header">
                <tr>
                    <td class="logo">
                        <img src="{{ asset('app-assets/images/logo/logo-runa.png') }}" alt="Runa Logo" height="72">
                    </td>
                    <td class="title">
                        INQUIRY
                    </td>
                    <td class="info">
                        <div class="info-row"><strong>FORM-INQ-RP</strong></div>
                        <div class="info-row">NO. REVISI FORM: 1</div>
                        <div class="info-row">TANGGAL:
                            {{ $inquiry->created_at ? $inquiry->created_at->format('d M Y') : '-' }}</div>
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
                        {{ $inquiry->lokasi ? $inquiry->lokasi->lokasi_nama : '-' }}</td>
                    <td width="15%">INQUIRY NO</td>
                    <td width="2%">:</td>
                    <td width="33%">{{ $inquiry->nomor_inquiry ?? '-' }}</td>
                </tr>
                <tr>
                    <td>DATE</td>
                    <td>:</td>
                    <td>{{ $inquiry->tanggal_inquiry ? \Carbon\Carbon::parse($inquiry->tanggal_inquiry)->format('d M Y') : '-' }}</td>
                    <td>CATEGORY</td>
                    <td>:</td>
                    <td>{{ strtoupper($inquiry->category ?? 'NORMAL') }}</td>
                </tr>
                <tr>
                    <td>UNIT CODE</td>
                    <td>:</td>
                    <td>{{ $inquiry->unit_code ?: '-' }}</td>
                    <td>SUPPLIERS</td>
                    <td>:</td>
                    <td>
                        @if($inquiry->suppliers->count() > 0)
                            @foreach($inquiry->suppliers as $supplier)
                                {{ $supplier->nama_supplier }}{{ !$loop->last ? ', ' : '' }}
                            @endforeach
                        @else
                            -
                        @endif
                    </td>
                </tr>
                <tr>
                    <td>UNIT NAME</td>
                    <td>:</td>
                    <td>{{ $inquiry->unit_name ?: '-' }}</td>
                    <td>REMARKS</td>
                    <td>:</td>
                    <td>{{ $inquiry->keterangan ?: '-' }}</td>
                </tr>
                <tr>
                    <td>CREATED BY</td>
                    <td>:</td>
                    <td>{{ $inquiry->creator ? $inquiry->creator->name : '-' }}</td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </table>
            <br>
            <strong style="font-size: 10px;">INQUIRY: {{ $inquiry->nomor_inquiry }}</strong>
            <table class="items-table" style="margin-top:8px;">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>QTY</th>
                        <th>SATUAN</th>
                        <th>PART NUMBER</th>
                        <th>SPAREPART</th>
                        <th>BRAND</th>
                        <th>PRICE</th>
                        <th>STOCK</th>
                        <th>WEIGHT</th>
                        <th>LOCATION</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($inquiry->details as $i => $detail)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>
                            <td class="text-center">{{ $detail->qty }}</td>
                            <td class="text-center">{{ $detail->satuan ? $detail->satuan->nama_satuan : '' }}</td>
                            <td>{{ $detail->sparepart ? $detail->sparepart->nomor_part : '' }}</td>
                            <td>{{ $detail->sparepart ? $detail->sparepart->nama_part : '' }}</td>
                            <td>
                                @if(isset($supplierFeedback) && $supplierFeedback->count() > 0)
                                    @php
                                        $feedbackForDetail = collect();
                                        foreach($supplierFeedback as $supplierId => $details) {
                                            if(isset($details[$detail->id])) {
                                                $feedbackForDetail = $feedbackForDetail->merge($details[$detail->id]);
                                            }
                                        }
                                    @endphp
                                    @if($feedbackForDetail->count() > 0)
                                        @foreach($feedbackForDetail as $fb)
                                            @if($fb->brand)
                                                {{ $fb->brand }}{{ !$loop->last ? ', ' : '' }}
                                            @endif
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(isset($supplierFeedback) && $supplierFeedback->count() > 0)
                                    @php
                                        $feedbackForDetail = collect();
                                        foreach($supplierFeedback as $supplierId => $details) {
                                            if(isset($details[$detail->id])) {
                                                $feedbackForDetail = $feedbackForDetail->merge($details[$detail->id]);
                                            }
                                        }
                                    @endphp
                                    @if($feedbackForDetail->count() > 0)
                                        @foreach($feedbackForDetail as $fb)
                                            @if($fb->price)
                                                Rp {{ number_format($fb->price, 0, ',', '.') }}{{ !$loop->last ? ', ' : '' }}
                                            @endif
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(isset($supplierFeedback) && $supplierFeedback->count() > 0)
                                    @php
                                        $feedbackForDetail = collect();
                                        foreach($supplierFeedback as $supplierId => $details) {
                                            if(isset($details[$detail->id])) {
                                                $feedbackForDetail = $feedbackForDetail->merge($details[$detail->id]);
                                            }
                                        }
                                    @endphp
                                    @if($feedbackForDetail->count() > 0)
                                        @foreach($feedbackForDetail as $fb)
                                            @if($fb->stock)
                                                {{ number_format($fb->stock, 0, ',', '.') }}{{ !$loop->last ? ', ' : '' }}
                                            @endif
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(isset($supplierFeedback) && $supplierFeedback->count() > 0)
                                    @php
                                        $feedbackForDetail = collect();
                                        foreach($supplierFeedback as $supplierId => $details) {
                                            if(isset($details[$detail->id])) {
                                                $feedbackForDetail = $feedbackForDetail->merge($details[$detail->id]);
                                            }
                                        }
                                    @endphp
                                    @if($feedbackForDetail->count() > 0)
                                        @foreach($feedbackForDetail as $fb)
                                            @if($fb->weight)
                                                {{ number_format($fb->weight, 2, ',', '.') }}{{ $fb->satuan ? ' ' . $fb->satuan : '' }}{{ !$loop->last ? ', ' : '' }}
                                            @endif
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(isset($supplierFeedback) && $supplierFeedback->count() > 0)
                                    @php
                                        $feedbackForDetail = collect();
                                        foreach($supplierFeedback as $supplierId => $details) {
                                            if(isset($details[$detail->id])) {
                                                $feedbackForDetail = $feedbackForDetail->merge($details[$detail->id]);
                                            }
                                        }
                                    @endphp
                                    @if($feedbackForDetail->count() > 0)
                                        @foreach($feedbackForDetail as $fb)
                                            @if($fb->location)
                                                {{ $fb->location }}{{ !$loop->last ? ', ' : '' }}
                                            @endif
                                        @endforeach
                                    @else
                                        -
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <br>
            <table class="signature-table">
                <tr>
                    <td>CREATED BY</td>
                    <td>REVIEWED BY</td>
                    <td>APPROVED BY</td>
                </tr>
                <tr>
                    <td style="height:80px; vertical-align: top; padding-top: 10px;">
                        @if ($inquiry->creator)
                            <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                            <div style="font-size: 10px; margin-top: 5px;">
                                {{ $inquiry->creator->name ?? '' }}<br><span
                                    style="font-size:10px;">{{ $inquiry->created_at ? $inquiry->created_at->format('d M Y H:i') : '' }}</span>
                            </div>
                        @endif
                    </td>
                    <td style="height:80px; vertical-align: top; padding-top: 10px;">
                        <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                        <div style="font-size: 10px; margin-top: 5px;">
                            <br><span style="font-size:10px;"></span>
                        </div>
                    </td>
                    <td style="height:80px; vertical-align: top; padding-top: 10px;">
                        <div style="border-bottom: 1px solid #000; width: 80%; margin: 0 auto; height: 40px;"></div>
                        <div style="font-size: 10px; margin-top: 5px;">
                            <br><span style="font-size:10px;"></span>
                        </div>
                    </td>
                </tr>
            </table>

            <div class="footer">
                Dicetak pada: {{ now()->format('d M Y H:i:s') }}
            </div>
        @endif
    </div>


</body>

</html>
