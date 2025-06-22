@extends('layouts.admin')

@section('title', 'Edit Work Order')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Work Order</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('work-order.update', $permohonan->id) }}" method="POST" id="work-order-form">
                    @csrf
                    @method('PUT')
                    
                    <!-- Header Information -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nomor_permohonan" class="form-label">Nomor WO</label>
                                <input type="text" class="form-control" id="nomor_permohonan" value="{{ $permohonan->nomor_permohonan }}" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_periode" class="form-label">Tanggal Periode <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('tanggal_periode') is-invalid @enderror" 
                                       id="tanggal_periode" name="tanggal_periode" 
                                       value="{{ old('tanggal_periode', $permohonan->tanggal_periode ? $permohonan->tanggal_periode->format('Y-m-d') : '') }}" required>
                                @error('tanggal_periode')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="periode_bulan" class="form-label">Periode Bulan</label>
                                <input type="text" class="form-control @error('periode_bulan') is-invalid @enderror" 
                                       id="periode_bulan" name="periode_bulan" 
                                       value="{{ old('periode_bulan', $permohonan->periode_bulan) }}" placeholder="Contoh: Januari 2025">
                                @error('periode_bulan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="keperluan" class="form-label">Keperluan <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('keperluan') is-invalid @enderror" 
                                          id="keperluan" name="keperluan" rows="3" required>{{ old('keperluan', $permohonan->keperluan) }}</textarea>
                                @error('keperluan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Items Section -->
                    <div class="row">
                        <div class="col-12">
                            <h5>Detail Barang</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered" id="items-table">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="25%">Sparepart</th>
                                            <th width="15%">Nomor Part</th>
                                            <th width="20%">Nama Part</th>
                                            <th width="10%">Merek</th>
                                            <th width="10%">Sisa</th>
                                            <th width="10%">Jumlah</th>
                                            <th width="15%">Keterangan</th>
                                            <th width="10%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <!-- Items will be added here dynamically -->
                                    </tbody>
                                </table>
                            </div>
                            <button type="button" class="btn btn-success btn-sm" id="add-item">
                                <i data-feather="plus"></i> Tambah Item
                            </button>
                        </div>
                    </div>

                    <hr>

                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-end">
                                <a href="{{ route('work-order.show', $permohonan->id) }}" class="btn btn-secondary me-2">Batal</a>
                                <button type="submit" class="btn btn-primary">Update Work Order</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    let itemCounter = 0;
    const spareparts = @json($spareparts);
    const existingDetails = @json($permohonan->details);

    // Add item function
    function addItem(detail = null) {
        itemCounter++;
        const selectedSparepart = detail ? spareparts.find(sp => sp.id == detail.sparepart_id) : null;
        
        const row = `
            <tr id="item-${itemCounter}">
                <td>${itemCounter}</td>
                <td>
                    <select class="form-select sparepart-select" name="details[${itemCounter}][sparepart_id]" required>
                        <option value="">Pilih Sparepart</option>
                        ${spareparts.map(sp => `<option value="${sp.id}" data-nomor="${sp.nomor_part}" data-nama="${sp.nama_part}" data-merek="${sp.merek ? sp.merek.nama_merek : '-'}" ${selectedSparepart && sp.id == selectedSparepart.id ? 'selected' : ''}>${sp.nomor_part} - ${sp.nama_part}</option>`).join('')}
                    </select>
                </td>
                <td>
                    <input type="text" class="form-control nomor-part" name="details[${itemCounter}][nomor_part]" value="${detail ? detail.nomor_part : ''}" readonly>
                </td>
                <td>
                    <input type="text" class="form-control nama-part" name="details[${itemCounter}][nama_part]" value="${detail ? detail.nama_part : ''}" readonly>
                </td>
                <td>
                    <input type="text" class="form-control nama-merek" name="details[${itemCounter}][nama_merek]" value="${detail ? detail.nama_merek : ''}" readonly>
                </td>
                <td>
                    <input type="number" class="form-control" name="details[${itemCounter}][sisa_barang]" value="${detail ? detail.sisa_barang : 0}" min="0">
                </td>
                <td>
                    <input type="number" class="form-control" name="details[${itemCounter}][jumlah_permintaan]" value="${detail ? detail.jumlah_permintaan : 1}" min="1" required>
                </td>
                <td>
                    <input type="text" class="form-control" name="details[${itemCounter}][keterangan]" value="${detail ? detail.keterangan : ''}">
                </td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm remove-item" data-item="${itemCounter}">
                        <i data-feather="trash"></i>
                    </button>
                </td>
            </tr>
        `;
        $('#items-table tbody').append(row);
        feather.replace();
    }

    // Add item button click
    $('#add-item').click(function() {
        addItem();
    });

    // Remove item
    $(document).on('click', '.remove-item', function() {
        const itemId = $(this).data('item');
        $(`#item-${itemId}`).remove();
        renumberItems();
    });

    // Sparepart selection change
    $(document).on('change', '.sparepart-select', function() {
        const selectedOption = $(this).find('option:selected');
        const row = $(this).closest('tr');
        
        if (selectedOption.val()) {
            row.find('.nomor-part').val(selectedOption.data('nomor'));
            row.find('.nama-part').val(selectedOption.data('nama'));
            row.find('.nama-merek').val(selectedOption.data('merek'));
        } else {
            row.find('.nomor-part').val('');
            row.find('.nama-part').val('');
            row.find('.nama-merek').val('');
        }
    });

    // Renumber items
    function renumberItems() {
        $('#items-table tbody tr').each(function(index) {
            $(this).find('td:first').text(index + 1);
        });
    }

    // Form validation
    $('#work-order-form').submit(function(e) {
        const itemCount = $('#items-table tbody tr').length;
        if (itemCount === 0) {
            e.preventDefault();
            alert('Minimal harus ada satu item!');
            return false;
        }
    });

    // Load existing details
    existingDetails.forEach(function(detail) {
        addItem(detail);
    });

    // If no existing details, add one empty row
    if (existingDetails.length === 0) {
        addItem();
    }
});
</script>
@endpush 