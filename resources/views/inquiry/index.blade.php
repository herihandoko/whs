@extends('layouts.admin')

@section('title', 'Inquiry')

@section('content')
<div class="row">
    <div class="col-12">
        @include('inquiry.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Daftar Inquiry</h4>
                </div>
                @can('create_inquiry')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('inquiry.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Buat Inquiry Baru
                            </span>
                        </a>
                    </div>
                </div>
                @endcan
            </div>
            <div class="card-body">
                <br/>
                @if(session('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger" role="alert">
                        <div class="alert-body">
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <div class="table-responsive" style="overflow-y: auto; min-height: 300px;">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Inquiry</th>
                                <th>Tanggal</th>
                                <th>Kategori</th>
                                <th>Unit</th>
                                <th>Supplier</th>
                                <th>Lokasi</th>
                                <th>Dibuat Oleh</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inquiries as $i => $inquiry)
                            <tr>
                                <td>{{ $inquiries->firstItem() + $i }}</td>
                                <td>{{ $inquiry->nomor_inquiry }}</td>
                                <td>{{ $inquiry->tanggal_inquiry ? \Carbon\Carbon::parse($inquiry->tanggal_inquiry)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    <span class="badge rounded-pill {{ $inquiry->category == 'urgent' ? 'bg-danger' : 'bg-info' }} me-1">
                                        {{ ucfirst($inquiry->category) }}
                                    </span>
                                </td>
                                <td>
                                    @if($inquiry->unit_code)
                                        <div>
                                            <strong>{{ $inquiry->unit_code }}</strong><br>
                                            <small class="text-muted">{{ $inquiry->unit_name }}</small>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($inquiry->suppliers->count() > 0)
                                        @foreach($inquiry->suppliers as $supplier)
                                            <span class="badge bg-info me-1">{{ $supplier->nama_supplier }}</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $inquiry->lokasi->lokasi_nama ?? '-' }}</td>
                                <td>{{ $inquiry->creator->name ?? '-' }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('view_inquiry')
                                            <a class="dropdown-item" href="{{ route('inquiry.show', $inquiry->id) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>View</span>
                                            </a>
                                            <a class="dropdown-item btn-download-pdf" href="#" data-inquiry-id="{{ $inquiry->id }}" data-suppliers='@json($inquiry->suppliers)'>
                                                <i data-feather="download" class="me-50"></i>
                                                <span>Download PDF</span>
                                            </a>
                                            <a class="dropdown-item btn-print-browser" href="#" data-inquiry-id="{{ $inquiry->id }}" data-suppliers='@json($inquiry->suppliers)'>
                                                <i data-feather="printer" class="me-50"></i>
                                                <span>Print Browser</span>
                                            </a>
                                            <a class="dropdown-item btn-print-feedback" href="#" data-inquiry-id="{{ $inquiry->id }}" data-suppliers='@json($inquiry->suppliers)'>
                                                <i data-feather="file-text" class="me-50"></i>
                                                <span>Print Feedback</span>
                                            </a>
                                            @endcan
                                            @can('edit_inquiry')
                                            <a class="dropdown-item" href="{{ route('inquiry.edit', $inquiry->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_inquiry')
                                            <form action="{{ route('inquiry.destroy', $inquiry->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus Inquiry ini?')">
                                                    <i data-feather="trash" class="me-50"></i>
                                                    <span>Delete</span>
                                                </button>
                                            </form>
                                            @endcan
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="text-center">Belum ada inquiry.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $inquiries->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@include('inquiry.partials.supplier-print-modal')

@endsection
