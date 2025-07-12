{{--
    Partial: Form Feedback Supplier per Item Inquiry
    Usage: @include('inquiry.partials.supplier-feedback-form', ['inquiry' => $inquiry, 'supplier' => $supplier])
--}}
@php
    // Get existing feedback data for this supplier
    $supplierFeedback = \App\Models\InquirySuppliers::where('inquiry_id', $inquiry->id)
        ->where('supplier_id', $supplier->id)
        ->first();
@endphp

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('inquiry.supplier-feedback', [$inquiry->id, $supplier->id]) }}">
    @csrf
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Sparepart</th>
                    <th>Brand</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Weight</th>
                    <th>Location</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inquiry->details as $i => $detail)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $detail->sparepart->nama_part ?? '-' }}</td>
                    <td><input type="text" name="feedback[{{ $detail->id }}][brand]" class="form-control" value="{{ $supplierFeedback->brand ?? '' }}" required></td>
                    <td><input type="number" name="feedback[{{ $detail->id }}][price]" class="form-control" value="{{ $supplierFeedback->price ?? '' }}" required></td>
                    <td><input type="number" name="feedback[{{ $detail->id }}][stock]" class="form-control" value="{{ $supplierFeedback->stock ?? '' }}" required></td>
                    <td><input type="number" step="0.01" name="feedback[{{ $detail->id }}][weight]" class="form-control" value="{{ $supplierFeedback->weight ?? '' }}"></td>
                    <td><input type="text" name="feedback[{{ $detail->id }}][location]" class="form-control" value="{{ $supplierFeedback->location ?? '' }}"></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <button type="submit" class="btn btn-success mt-2">Submit Feedback</button>
</form>
