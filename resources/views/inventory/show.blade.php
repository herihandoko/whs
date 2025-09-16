@extends('layouts.admin')

@section('title', 'Detail Stock')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Informasi Stock</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('inventory.edit', $inventory->id) }}" class="dt-button btn btn-warning">
                            <span>
                                <i data-feather="edit"></i> Edit
                            </span>
                        </a>
                        <a href="{{ route('inventory.index') }}" class="dt-button btn btn-secondary ms-1">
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
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Nomor Part:</strong></td>
                                <td>{{ $inventory->sparepart->nomor_part }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nama Part:</strong></td>
                                <td>{{ $inventory->sparepart->nama_part }}</td>
                            </tr>
                            <tr>
                                <td><strong>Merek:</strong></td>
                                <td>{{ $inventory->sparepart->merek->nama_merek ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jenis:</strong></td>
                                <td>{{ $inventory->sparepart->jenis->nama_jenis ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Kelompok:</strong></td>
                                <td>{{ $inventory->sparepart->jenisBarang->nama_jenis ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Lokasi:</strong></td>
                                <td>{{ $inventory->lokasi->lokasi_nama ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Quantity:</strong></td>
                                <td>
                                    <span class="font-weight-bold" style="font-size: 1.2em;">
                                        {{ $inventory->quantity }} {{ $inventory->unit }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Min Stock:</strong></td>
                                <td>{{ $inventory->min_stock }} {{ $inventory->unit }}</td>
                            </tr>
                            <tr>
                                <td><strong>Max Stock:</strong></td>
                                <td>{{ $inventory->max_stock ?? '-' }} {{ $inventory->unit }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    @if($inventory->stock_status == 'out_of_stock')
                                        <span class="badge badge-danger">Habis</span>
                                    @elseif($inventory->stock_status == 'low_stock')
                                        <span class="badge badge-warning">Stok Menipis</span>
                                    @else
                                        <span class="badge badge-success">Tersedia</span>
                                    @endif
                                </td>
                            </tr>
                            @if(Auth::user()->hasRole('ho') || Auth::user()->hasRole('super-admin'))
                            <tr>
                                <td><strong>Unit Price:</strong></td>
                                <td>
                                    @if($inventory->sparepart->unit_price)
                                        <span class="font-weight-bold text-success">Rp {{ number_format($inventory->sparepart->unit_price, 0) }}</span>
                                        <small class="text-muted d-block">(Manual)</small>
                                    @elseif(isset($inventory->sparepart->last_unit_price_from_po) && $inventory->sparepart->last_unit_price_from_po)
                                        <span class="font-weight-bold text-info">Rp {{ number_format($inventory->sparepart->last_unit_price_from_po, 0) }}</span>
                                        <small class="text-muted d-block">(Dari PO terakhir)</small>
                                    @else
                                        <span class="text-muted">Belum diatur</span>
                                    @endif
                                </td>
                            </tr>
                            @endif
                        </table>
                    </div>
                </div>

                @if($inventory->keterangan)
                <div class="row mt-2">
                    <div class="col-12">
                        <strong>Keterangan:</strong>
                        <p class="mt-1">{{ $inventory->keterangan }}</p>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Stock History -->
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Riwayat Stock</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Quantity</th>
                                <th>Keterangan</th>
                                <th>User</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inventory->activities as $activity)
                            <tr>
                                <td>{{ $activity->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if(str_contains($activity->description, 'added'))
                                        <span class="badge badge-success">Tambah</span>
                                    @elseif(str_contains($activity->description, 'reduced'))
                                        <span class="badge badge-warning">Kurangi</span>
                                    @else
                                        <span class="badge badge-info">Update</span>
                                    @endif
                                </td>
                                <td>{{ $activity->description }}</td>
                                <td>{{ $activity->properties['keterangan'] ?? '-' }}</td>
                                <td>{{ $activity->causer->name ?? 'System' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center">Belum ada riwayat stock</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Stock Adjustment</h4>
            </div>
            <div class="card-body">
                <!-- Add Stock -->
                <div class="mb-3">
                    <h6>Tambah Stock</h6>
                    <form action="{{ route('inventory.add-stock', $inventory->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <input type="number" class="form-control" name="quantity"
                                   placeholder="Jumlah" min="1" required>
                        </div>
                        <div class="form-group mt-2">
                            <textarea class="form-control" name="keterangan"
                                      placeholder="Keterangan (opsional)" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm btn-block mt-2">
                            <i data-feather="plus"></i> Tambah Stock
                        </button>
                    </form>
                </div>

                <hr>

                <!-- Reduce Stock -->
                <div class="mb-3">
                    <h6>Kurangi Stock</h6>
                    <form action="{{ route('inventory.reduce-stock', $inventory->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <input type="number" class="form-control" name="quantity"
                                   placeholder="Jumlah" min="1" max="{{ $inventory->quantity }}" required>
                        </div>
                        <div class="form-group mt-2">
                            <textarea class="form-control" name="keterangan"
                                      placeholder="Keterangan (opsional)" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-warning btn-sm btn-block mt-2">
                            <i data-feather="minus"></i> Kurangi Stock
                        </button>
                    </form>
                </div>

                <hr>

                <!-- Set Stock -->
                <div class="mb-3">
                    <h6>Atur Stock</h6>
                    <form action="{{ route('inventory.set-stock', $inventory->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <input type="number" class="form-control" name="quantity"
                                   placeholder="Jumlah baru" min="0" required>
                        </div>
                        <div class="form-group mt-2">
                            <textarea class="form-control" name="keterangan"
                                      placeholder="Keterangan (opsional)" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-info btn-sm btn-block mt-2">
                            <i data-feather="edit-3"></i> Atur Stock
                        </button>
                    </form>
                </div>

                @if(Auth::user()->hasRole('ho') || Auth::user()->hasRole('super-admin'))
                <hr>

                <!-- Unit Price Adjustment -->
                <div>
                    <h6>Adjustment Unit Price</h6>
                    <form action="{{ route('inventory.update-unit-price', $inventory->id) }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label class="form-label">Harga Satuan (Rp)</label>
                            <input type="number" class="form-control" name="unit_price"
                                   placeholder="Masukkan harga satuan" min="0" step="0.01"
                                   value="{{ $inventory->sparepart->unit_price ?? ($inventory->sparepart->last_unit_price_from_po ?? '') }}">
                            @if(!$inventory->sparepart->unit_price && isset($inventory->sparepart->last_unit_price_from_po) && $inventory->sparepart->last_unit_price_from_po)
                                <small class="text-muted">Default: Rp {{ number_format($inventory->sparepart->last_unit_price_from_po, 0) }} (dari PO terakhir)</small>
                            @endif
                        </div>
                        <div class="form-group mt-2">
                            <textarea class="form-control" name="keterangan"
                                      placeholder="Keterangan (opsional)" rows="2"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm btn-block mt-2">
                            <i data-feather="dollar-sign"></i> Update Unit Price
                        </button>
                    </form>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
