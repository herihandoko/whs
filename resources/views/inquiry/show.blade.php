@extends('layouts.admin')

@section('title', 'Detail Inquiry')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Detail Inquiry</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="#" class="dt-button btn btn-primary me-1 btn-download-pdf" data-inquiry-id="{{ $inquiry->id }}" data-suppliers='@json($inquiry->suppliers)'>
                            <span>
                                <i data-feather="download"></i> Download PDF
                            </span>
                        </a>
                        <a href="#" class="dt-button btn btn-info me-1 btn-print-browser" data-inquiry-id="{{ $inquiry->id }}" data-suppliers='@json($inquiry->suppliers)'>
                            <span>
                                <i data-feather="printer"></i> Print Browser
                            </span>
                        </a>
                        <a href="#" class="dt-button btn btn-success me-1 btn-print-feedback" data-inquiry-id="{{ $inquiry->id }}" data-suppliers='@json($inquiry->suppliers)'>
                            <span>
                                <i data-feather="file-text"></i> <span class="btn-text">Print Feedback</span>
                            </span>
                        </a>
                        <a href="{{ route('inquiry.index') }}" class="dt-button btn btn-warning">
                            <span>
                                <i data-feather="arrow-left"></i> Kembali
                            </span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><strong>Nomor Inquiry:</strong></label>
                            <p>{{ $inquiry->nomor_inquiry }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><strong>Tanggal:</strong></label>
                            <p>{{ $inquiry->tanggal_inquiry ? \Carbon\Carbon::parse($inquiry->tanggal_inquiry)->format('d/m/Y') : '-' }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><strong>Kategori:</strong></label>
                            <p>
                                <span class="badge rounded-pill {{ $inquiry->category == 'urgent' ? 'bg-danger' : 'bg-info' }} me-1">
                                    {{ ucfirst($inquiry->category) }}
                                </span>
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><strong>Lokasi:</strong></label>
                            <p>{{ $inquiry->lokasi->lokasi_nama ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><strong>Unit Code:</strong></label>
                            <p>{{ $inquiry->unit_code ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><strong>Unit Name:</strong></label>
                            <p>{{ $inquiry->unit_name ?: '-' }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><strong>Serial Number:</strong></label>
                            <p>{{ $inquiry->serial_number ?: '-' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><strong>Dibuat Oleh:</strong></label>
                            <p>{{ $inquiry->creator->name ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label"><strong>Keterangan:</strong></label>
                            <p>{{ $inquiry->keterangan ?: '-' }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <label class="form-label"><strong>Supplier:</strong></label>
                            <p>
                                @foreach($inquiry->suppliers as $supplier)
                                    <span class="badge bg-info me-1">{{ $supplier->nama_supplier }}</span>
                                @endforeach
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Form Feedback Supplier</h4>
                </div>
            </div>
            <div class="card-body">
                @if($inquiry->suppliers->count() > 0)
                    @foreach($inquiry->suppliers as $supplier)
                        <div class="mb-4 p-3 border rounded mt-2">
                            <h5 class="mb-2">{{ $supplier->nama_supplier }}</h5>
                            @include('inquiry.partials.supplier-feedback-form', ['inquiry' => $inquiry, 'supplier' => $supplier])
                        </div>
                    @endforeach
                @else
                    <div class="alert alert-warning">Tidak ada supplier untuk inquiry ini.</div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Daftar Item Inquiry</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive mt-2">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Sparepart</th>
                                <th>Qty</th>
                                <th>Satuan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inquiry->details as $i => $detail)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>{{ $detail->sparepart->nama_part ?? '-' }}</td>
                                <td>{{ $detail->qty }}</td>
                                <td>{{ $detail->satuan->nama_satuan ?? '-' }}</td>
                                <td>{{ $detail->keterangan ?: '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@include('inquiry.partials.supplier-print-modal')

@endsection
