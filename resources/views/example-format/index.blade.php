@extends('layouts.admin')

@section('title', 'Contoh Format Angka')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Contoh Penggunaan Format Angka</h4>
                    <div class="card-actions">
                        <a href="{{ route('format-example.parse-form') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-calculator"></i> Test Parse
                        </a>
                        <a href="{{ route('format-example.multiple') }}" class="btn btn-info btn-sm">
                            <i class="fas fa-list"></i> Multiple Format
                        </a>
                        <a href="{{ route('format-example.config') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-cog"></i> Konfigurasi
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Currency Format -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary">Format Mata Uang</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nilai Asli</th>
                                            <th>Format Indonesia</th>
                                            <th>Format English</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $examples['currency']['raw'] }}</td>
                                            <td><span class="badge bg-success">{{ $examples['currency']['formatted'] }}</span></td>
                                            <td><span class="badge bg-info">{{ $examples['currency']['formatted_en'] }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Number Format -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary">Format Angka</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nilai Asli</th>
                                            <th>Format Default (2 desimal)</th>
                                            <th>Format 3 Desimal</th>
                                            <th>Format English</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $examples['number']['raw'] }}</td>
                                            <td><span class="badge bg-success">{{ $examples['number']['formatted'] }}</span></td>
                                            <td><span class="badge bg-warning">{{ $examples['number']['formatted_3_decimal'] }}</span></td>
                                            <td><span class="badge bg-info">{{ $examples['number']['formatted_en'] }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Percentage Format -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary">Format Persentase</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nilai Asli</th>
                                            <th>Format Default (2 desimal)</th>
                                            <th>Format 1 Desimal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $examples['percentage']['raw'] }}</td>
                                            <td><span class="badge bg-success">{{ $examples['percentage']['formatted'] }}</span></td>
                                            <td><span class="badge bg-warning">{{ $examples['percentage']['formatted_1_decimal'] }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Weight and Dimension Format -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary">Format Berat</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nilai Asli</th>
                                            <th>Format Default</th>
                                            <th>Format 2 Desimal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $examples['weight']['raw'] }}</td>
                                            <td><span class="badge bg-success">{{ $examples['weight']['formatted'] }}</span></td>
                                            <td><span class="badge bg-warning">{{ $examples['weight']['formatted_2_decimal'] }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary">Format Dimensi</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nilai Asli</th>
                                            <th>Format Default</th>
                                            <th>Format 1 Desimal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $examples['dimension']['raw'] }}</td>
                                            <td><span class="badge bg-success">{{ $examples['dimension']['formatted'] }}</span></td>
                                            <td><span class="badge bg-warning">{{ $examples['dimension']['formatted_1_decimal'] }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Quantity and Phone Format -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary">Format Kuantitas</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nilai Asli</th>
                                            <th>Format</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $examples['quantity']['raw'] }}</td>
                                            <td><span class="badge bg-success">{{ $examples['quantity']['formatted'] }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary">Format Nomor Telepon</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nilai Asli</th>
                                            <th>Format dengan Kode Negara</th>
                                            <th>Format Tanpa Kode Negara</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $examples['phone']['raw'] }}</td>
                                            <td><span class="badge bg-success">{{ $examples['phone']['formatted'] }}</span></td>
                                            <td><span class="badge bg-warning">{{ $examples['phone']['formatted_no_country'] }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- File Size Format -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary">Format Ukuran File</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nilai Asli (bytes)</th>
                                            <th>Format</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $examples['file_size']['raw'] }}</td>
                                            <td><span class="badge bg-success">{{ $examples['file_size']['formatted'] }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Document Numbers -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary">Generate Nomor Dokumen</h5>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Jenis Dokumen</th>
                                            <th>Nomor yang Dihasilkan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Invoice</td>
                                            <td><span class="badge bg-primary">{{ $examples['document_numbers']['invoice'] }}</span></td>
                                        </tr>
                                        <tr>
                                            <td>Order</td>
                                            <td><span class="badge bg-info">{{ $examples['document_numbers']['order'] }}</span></td>
                                        </tr>
                                        <tr>
                                            <td>Work Order</td>
                                            <td><span class="badge bg-warning">{{ $examples['document_numbers']['work_order'] }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Usage Examples -->
                    <div class="row">
                        <div class="col-12">
                            <h5 class="text-primary">Contoh Penggunaan di Blade Template</h5>
                            <div class="alert alert-info">
                                <h6>Contoh penggunaan helper functions:</h6>
                                <pre><code>{{-- Format mata uang --}}
&lt;td&gt;{{ format_currency($item->price) }}&lt;/td&gt;

{{-- Format angka --}}
&lt;td&gt;{{ format_number($item->quantity, 2) }}&lt;/td&gt;

{{-- Format persentase --}}
&lt;td&gt;{{ format_percentage($item->discount) }}&lt;/td&gt;

{{-- Format berat --}}
&lt;td&gt;{{ format_weight($item->weight) }}&lt;/td&gt;</code></pre>
                            </div>
                        </div>
                    </div>

                    <!-- Service Usage -->
                    <div class="row">
                        <div class="col-12">
                            <h5 class="text-primary">Contoh Penggunaan Service Class</h5>
                            <div class="alert alert-success">
                                <h6>Contoh penggunaan NumberFormatService:</h6>
                                <pre><code>// Di Controller
public function __construct(NumberFormatService $numberFormatService)
{
    $this->numberFormatService = $numberFormatService;
}

// Format mata uang
$formatted = $this->numberFormatService->formatCurrency(1500000);

// Format multiple values
$formatted = $this->numberFormatService->formatMultiple($data, $formats);</code></pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Contoh penggunaan AJAX untuk format angka
    function formatNumberAjax(type, value, locale = 'id', decimalPlaces = null) {
        const data = {
            type: type,
            value: value,
            locale: locale,
            _token: '{{ csrf_token() }}'
        };
        
        if (decimalPlaces !== null) {
            data.decimal_places = decimalPlaces;
        }
        
        fetch('{{ route("format-example.api.format") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Formatted:', data.data.formatted);
            } else {
                console.error('Error:', data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
    
    // Contoh penggunaan
    // formatNumberAjax('currency', 1500000);
    // formatNumberAjax('number', 1234.5678, 'id', 3);
</script>
@endpush 