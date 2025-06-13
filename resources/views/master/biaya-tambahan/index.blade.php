@extends('layouts.admin')

@section('title', 'Master Biaya Tambahan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Master Biaya Tambahan</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('biaya-tambahan.create') }}" class="dt-button create-new btn btn-primary">
                            <i data-feather="plus"></i> Tambah Biaya Tambahan
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode Biaya</th>
                                <th>Nama Biaya</th>
                                <th>Nominal</th>
                                <th>Satuan</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($biayaTambahan as $key => $item)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $item->kode_biaya }}</td>
                                <td>{{ $item->nama_biaya }}</td>
                                <td>{{ number_format($item->nominal, 2) }}</td>
                                <td>{{ $item->satuan }}</td>
                                <td>
                                    <span class="badge bg-{{ $item->aktif ? 'success' : 'danger' }}">
                                        {{ $item->aktif ? 'Aktif' : 'Tidak Aktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-inline-flex">
                                        <a href="{{ route('biaya-tambahan.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                            <i data-feather="edit"></i>
                                        </a>
                                        <form action="{{ route('biaya-tambahan.destroy', $item->id) }}" method="POST" class="ms-1">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                                <i data-feather="trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center">Tidak ada data</td>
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