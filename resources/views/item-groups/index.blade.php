@extends('layouts.admin')

@section('title', 'Kelompok Barang')

@section('content')
<div class="row">
    <div class="col-12">
        @include('item-groups.filter')
        <div class="card">
            <div class="card-header border-bottom p-1">
                <div class="head-label">
                    <h4 class="mb-0">Kelompok Barang</h4>
                </div>
                @can('create_item_groups')
                <div class="dt-action-buttons text-end">
                    <div class="dt-buttons d-inline-flex">
                        <a href="{{ route('item-groups.create') }}" class="dt-button create-new btn btn-primary">
                            <span>
                                <i data-feather="plus"></i> Tambah Kelompok
                            </span>
                        </a>
                    </div>
                </div>
                @endcan
            </div>
            <div class="card-body">
                <br/>
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        <div class="alert-body">
                            {{ session('success') }}
                        </div>
                    </div>
                @endif
                
                @if (session('error'))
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
                                <th>Nama Kelompok</th>
                                <th>Deskripsi</th>
                                <th>Jenis Barang</th>
                                <th>Jumlah Barang</th>
                                <th>Barang Default</th>
                                <th>Dibuat Oleh</th>
                                <th>Tanggal Dibuat</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($itemGroups as $itemGroup)
                            <tr>
                                <td>{{ $loop->iteration + $itemGroups->firstItem() - 1 }}</td>
                                <td>{{ $itemGroup->name }}</td>
                                <td>{{ $itemGroup->description ?? '-' }}</td>
                                <td>
                                    @php
                                        $jenisBarangCounts = $itemGroup->items->groupBy('sparepart.jenisBarang.nama_jenis')->map->count();
                                        $mostCommonJenis = $jenisBarangCounts->sortDesc()->keys()->first();
                                    @endphp
                                    @if($mostCommonJenis)
                                        <span class="badge rounded-pill badge-light-info">{{ $mostCommonJenis }}</span>
                                        @if($jenisBarangCounts->count() > 1)
                                            <small class="text-muted">+{{ $jenisBarangCounts->count() - 1 }} jenis lain</small>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge rounded-pill badge-light-primary">{{ $itemGroup->items->count() }} barang</span>
                                </td>
                                <td>
                                    @php
                                        $defaultItem = $itemGroup->items->where('is_default', true)->first();
                                    @endphp
                                    @if($defaultItem)
                                        <span class="badge rounded-pill badge-light-success">{{ $defaultItem->sparepart->nama_part }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $itemGroup->creator->name ?? '-' }}</td>
                                <td>{{ $itemGroup->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                            <i data-feather="more-vertical"></i>
                                        </button>
                                        <div class="dropdown-menu">
                                            @can('view_item_groups')
                                            <a class="dropdown-item" href="{{ route('item-groups.show', $itemGroup->id) }}">
                                                <i data-feather="eye" class="me-50"></i>
                                                <span>Detail</span>
                                            </a>
                                            @endcan
                                            @can('edit_item_groups')
                                            <a class="dropdown-item" href="{{ route('item-groups.edit', $itemGroup->id) }}">
                                                <i data-feather="edit-2" class="me-50"></i>
                                                <span>Edit</span>
                                            </a>
                                            @endcan
                                            @can('delete_item_groups')
                                            <form action="{{ route('item-groups.destroy', $itemGroup->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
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
                                <td colspan="9" class="text-center">Data tidak ditemukan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-2">
                        {{ $itemGroups->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 