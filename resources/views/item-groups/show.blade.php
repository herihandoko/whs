@extends('layouts.admin')

@section('title', 'Detail Kelompok Barang')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Detail Kelompok Barang</h4>
                <div class="card-actions">
                    @can('edit_item_groups')
                    <a href="{{ route('item-groups.edit', $itemGroup->id) }}" class="btn btn-primary btn-sm">
                        <i data-feather="edit-2"></i> Edit
                    </a>
                    @endcan
                    <a href="{{ route('item-groups.index') }}" class="btn btn-warning btn-sm">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="150"><strong>Nama Kelompok</strong></td>
                                <td>: {{ $itemGroup->name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Deskripsi</strong></td>
                                <td>: {{ $itemGroup->description ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jumlah Barang</strong></td>
                                <td>: <span class="badge rounded-pill badge-light-primary">{{ $itemGroup->items->count() }} barang</span></td>
                            </tr>
                            <tr>
                                <td><strong>Dibuat Oleh</strong></td>
                                <td>: {{ $itemGroup->creator->name ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Dibuat</strong></td>
                                <td>: {{ $itemGroup->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Terakhir Diupdate</strong></td>
                                <td>: {{ $itemGroup->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <h5 class="mb-3">Daftar Barang dalam Kelompok</h5>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nomor Part</th>
                                <th>Nama Part</th>
                                <th>Kelompok</th>
                                <th>Supplier</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($itemGroup->items as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->sparepart->nomor_part }}</td>
                                <td>{{ $item->sparepart->nama_part }}</td>
                                <td>{{ $item->sparepart->kelompok->nama_kelompok ?? '-' }}</td>
                                <td>{{ $item->sparepart->supplier->nama_supplier ?? '-' }}</td>
                                <td>
                                    @if($item->is_default)
                                        <span class="badge rounded-pill badge-light-success">Default</span>
                                    @else
                                        <span class="badge rounded-pill badge-light-secondary">Alternatif</span>
                                    @endif
                                </td>
                            </tr>
                            @if($item->sparepart->interchanges && $item->sparepart->interchanges->count())
                            <tr class="table-active">
                                <td></td>
                                <td colspan="5">
                                    <strong>Interchange/Substitute:</strong>
                                    @foreach($item->sparepart->interchanges as $interchange)
                                        <span class="badge bg-info text-dark">{{ $interchange->nomor_part }} - {{ $interchange->nama_part }}</span>
                                    @endforeach
                                </td>
                            </tr>
                            @endif
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada barang dalam kelompok ini</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 