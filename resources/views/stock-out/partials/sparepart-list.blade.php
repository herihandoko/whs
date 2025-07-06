<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nomor Part</th>
                <th>Nama Part</th>
                <th>Stok</th>
                <th>Qty Keluar</th>
                <th>Interchange (Jika stok habis)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spareparts as $sparepart)
            <tr>
                <td>{{ $sparepart->nomor_part }}</td>
                <td>{{ $sparepart->nama_part }}</td>
                <td>
                    <span class="badge {{ $sparepart->current_stock > 0 ? 'bg-success' : 'bg-danger' }}">{{ $sparepart->current_stock }}</span>
                </td>
                <td>
                    @if($sparepart->current_stock > 0)
                        <input type="number" name="qty[{{ $sparepart->id }}]" class="form-control" min="0" max="{{ $sparepart->current_stock }}" value="0">
                    @else
                        <span class="text-muted">Stok habis</span>
                    @endif
                </td>
                <td>
                    @if($sparepart->current_stock == 0 && $sparepart->interchanges->count())
                        <div class="mb-1">Pilih Interchange:</div>
                        @foreach($sparepart->interchanges as $interchange)
                            <div class="input-group mb-1">
                                <span class="input-group-text">{{ $interchange->nomor_part }} - {{ $interchange->nama_part }}</span>
                                <span class="input-group-text">Stok: {{ $interchange->getCurrentStockAttribute() }}</span>
                                <input type="number" name="interchange_qty[{{ $sparepart->id }}][{{ $interchange->id }}]" class="form-control" min="0" max="{{ $interchange->getCurrentStockAttribute() }}" value="0">
                            </div>
                        @endforeach
                    @elseif($sparepart->current_stock == 0)
                        <span class="text-danger">Tidak ada interchange tersedia</span>
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div> 