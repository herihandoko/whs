@extends('layouts.admin')

@section('title', 'Revisi Goods Receipt')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="head-label">
                    <h4 class="mb-0">Revisi Goods Receipt - {{ $goodsReceipt->nomor_gr }}</h4>
                </div>
                <div class="dt-action-buttons text-end">
                    <a href="{{ route('goods-receipt.show', $goodsReceipt) }}" class="dt-button create-new btn btn-warning">
                        <i data-feather="arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('goods-receipt.revision', $goodsReceipt) }}" method="POST" id="revisionForm">
                    @csrf

                    <!-- Revision Reason -->
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="revision_reason" class="form-label">Alasan Revisi <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="revision_reason" name="revision_reason" rows="3" required placeholder="Masukkan alasan revisi..."></textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Information -->
                    <div class="row mb-4 d-none">
                        <div class="col-12">
                            <h6 class="mb-2">
                                <i data-feather="truck" class="me-1" style="width: 16px; height: 16px;"></i>
                                Informasi Pengiriman
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="jalur_pengiriman" class="form-label">
                                            Jalur Pengiriman
                                        </label>
                                        <select class="form-control" id="jalur_pengiriman" name="jalur_pengiriman">
                                            <option value="">Pilih Jalur Pengiriman</option>
                                            <option value="darat" {{ old('jalur_pengiriman', $goodsReceipt->jalur_pengiriman) == 'darat' ? 'selected' : '' }}>Via Darat</option>
                                            <option value="laut" {{ old('jalur_pengiriman', $goodsReceipt->jalur_pengiriman) == 'laut' ? 'selected' : '' }}>Via Laut</option>
                                            <option value="udara" {{ old('jalur_pengiriman', $goodsReceipt->jalur_pengiriman) == 'udara' ? 'selected' : '' }}>Via Udara</option>
                                        </select>
                                        <small class="form-text text-muted">
                                            <i class="fas fa-truck"></i> Pilih jalur pengiriman yang digunakan
                                        </small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="jasa_pengiriman" class="form-label">
                                            Jasa Pengiriman
                                        </label>
                                        <input type="text" class="form-control" id="jasa_pengiriman" name="jasa_pengiriman"
                                               value="{{ old('jasa_pengiriman', $goodsReceipt->jasa_pengiriman) }}"
                                               placeholder="Nama jasa pengiriman (contoh: JNE, TIKI, Pos Indonesia)">
                                        <small class="form-text text-muted">
                                            <i class="fas fa-shipping-fast"></i> Nama perusahaan jasa pengiriman
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Items Table -->
                    <div class="row">
                        <div class="col-12">
                            <h5>Detail Items</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="15%">Nomor Part</th>
                                            <th width="25%">Nama Part</th>
                                            <th width="10%">Merek</th>
                                            <th width="8%">Satuan</th>
                                            <th width="10%">Qty Ordered</th>
                                            <th width="10%">Qty Received (Lama)</th>
                                            <th width="12%">Qty Received (Baru)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($goodsReceipt->details as $index => $detail)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ $detail->nomor_part }}</td>
                                            <td>{{ $detail->nama_part }}</td>
                                            <td>{{ $detail->nama_merek }}</td>
                                            <td>{{ $detail->satuan ? $detail->satuan->nama_satuan : '-' }}</td>
                                            <td class="text-center">{{ number_format($detail->qty_ordered, 0) }}</td>
                                            <td class="text-center">{{ number_format($detail->qty_received, 0) }}</td>
                                            <td class="text-center">
                                                <input type="number"
                                                       class="form-control qty-input"
                                                       name="details[{{ $detail->id }}][qty_received]"
                                                       value="{{ $detail->qty_received }}"
                                                       min="0"
                                                       max="{{ $detail->qty_ordered }}"
                                                       required>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="8" class="text-center">Tidak ada data item</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="row mt-4">
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Revisi
                            </button>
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
// Display SweetAlert2 for backend errors and success messages
@if(session('success'))
    Swal.fire({
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonColor: '#28a745',
        confirmButtonText: 'OK'
    });
@endif

@if(session('error'))
    Swal.fire({
        title: 'Error!',
        text: '{{ session('error') }}',
        icon: 'error',
        confirmButtonColor: '#d33',
        confirmButtonText: 'OK'
    });
@endif

// Form validation and submission
document.addEventListener('DOMContentLoaded', function() {
    // Revision form submission
    document.getElementById('revisionForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const reason = document.getElementById('revision_reason').value.trim();

        if (!reason) {
            Swal.fire({
                title: 'Error!',
                text: 'Alasan revisi harus diisi.',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Check if there are any changes (quantity OR shipping)
        let hasChanges = false;

        // Check quantity changes
        document.querySelectorAll('.qty-input').forEach(function(input) {
            const originalValue = input.getAttribute('data-original-value') || input.value;
            if (input.value !== originalValue) {
                hasChanges = true;
            }
        });

        // Check shipping changes
        const jalurSelect = document.getElementById('jalur_pengiriman');
        const jasaInput = document.getElementById('jasa_pengiriman');

        if (jalurSelect && jalurSelect.value !== '') {
            hasChanges = true;
        }
        if (jasaInput && jasaInput.value !== '') {
            hasChanges = true;
        }

        if (!hasChanges) {
            Swal.fire({
                title: 'Error!',
                text: 'Tidak ada perubahan yang dilakukan.',
                icon: 'error',
                confirmButtonColor: '#d33',
                confirmButtonText: 'OK'
            });
            return;
        }

        Swal.fire({
            title: 'Konfirmasi Revisi',
            text: 'Apakah Anda yakin ingin menyimpan revisi ini?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Simpan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                this.submit();
            }
        });
    });

    // Quantity input handling
    document.querySelectorAll('.qty-input').forEach(function(input) {
        // Store original value
        input.setAttribute('data-original-value', input.value);

        input.addEventListener('input', function(e) {
            // Remove leading zero
            if (this.value.length > 1 && this.value.startsWith('0')) {
                this.value = this.value.replace(/^0+/, '');
            }
            // Prevent negative
            if (parseInt(this.value) < 0) {
                this.value = 0;
            }
        });

        // On blur, if empty, set to 0
        input.addEventListener('blur', function(e) {
            if (this.value === '') {
                this.value = 0;
            }
        });
    });
});
</script>
@endpush
