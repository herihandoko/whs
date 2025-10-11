@extends('layouts.admin')

@section('title', 'Configuration')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Application Configuration</h4>
            </div>
            <div class="card-body">
                <ul class="nav nav-tabs nav-justified" role="tablist">
                    @foreach($groups as $group)
                    <li class="nav-item">
                        <a class="nav-link {{ $activeGroup === $group ? 'active' : '' }}"
                           href="{{ route('configs.index', ['group' => $group]) }}">
                            <i data-feather="{{ $group === 'general' ? 'settings' : ($group === 'appearance' ? 'layout' : ($group === 'datetime' ? 'clock' : ($group === 'order_list' ? 'list' : 'settings'))) }}"
                               class="font-medium-3 me-50"></i>
                            <span class="fw-bold">{{ ucfirst(str_replace('_', ' ', $group)) }}</span>
                        </a>
                    </li>
                    @endforeach
                    <li class="nav-item">
                        <a class="nav-link {{ $activeGroup === 'sync' ? 'active' : '' }}"
                           href="{{ route('configs.index', ['group' => 'sync']) }}">
                            <i data-feather="refresh-cw" class="font-medium-3 me-50"></i>
                            <span class="fw-bold">Sync</span>
                        </a>
                    </li>
                </ul>

                <div class="tab-content">
                    @if($activeGroup === 'sync')
                        <!-- Sync Configuration Tab -->
                        <div class="tab-pane active" role="tabpanel">
                            <div class="row">
                                <div class="col-12">
                                    <div class="card">
                                        <div class="card-header">
                                            <h5 class="card-title">
                                                <i data-feather="refresh-cw" class="me-2"></i>
                                                API Sync Token Management
                                            </h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="mb-3">
                                                        <label class="form-label">Current Sync Token</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control" id="sync-token-display" readonly>
                                                            <button class="btn btn-outline-secondary" type="button" onclick="copyToken()">
                                                                <i data-feather="copy"></i> Copy
                                                            </button>
                                                        </div>
                                                        <small class="form-text text-muted">
                                                            Use this token for API synchronization between HO and Sites
                                                        </small>
                                                    </div>

                                                    <div class="mb-3">
                                                        <label class="form-label">Token Information</label>
                                                        <div class="alert alert-info">
                                                            <div id="token-info">
                                                                <p class="mb-1"><strong>Status:</strong> <span id="token-status">Loading...</span></p>
                                                                <p class="mb-1"><strong>Created:</strong> <span id="token-created">-</span></p>
                                                                <p class="mb-0"><strong>Name:</strong> <span id="token-name">-</span></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-4">
                                                    <div class="text-center">
                                                        <button type="button" class="btn btn-primary btn-lg" onclick="generateToken()">
                                                            <i data-feather="key"></i>
                                                            Generate New Token
                                                        </button>
                                                        <div class="mt-2">
                                                            <small class="text-muted">
                                                                This will replace your existing token
                                                            </small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <hr>

                                            <div class="row">
                                                <div class="col-12">
                                                    <h6 class="mb-3">How to Use This Token</h6>
                                                    <div class="alert alert-light">
                                                        <h6>1. Copy the token above</h6>
                                                        <h6>2. Add to your Site's .env file:</h6>
                                                        <pre class="bg-dark text-light p-2 rounded"><code>SYNC_API_TOKEN=your_token_here
HO_API_URL=https://ho.wms.com
SITE_ID=1</code></pre>
                                                        <h6>3. Test connection:</h6>
                                                        <pre class="bg-dark text-light p-2 rounded"><code>curl -X GET "https://ho.wms.com/api/api/sync/health" \
  -H "Authorization: Bearer your_token_here"</code></pre>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- Regular Configuration Tabs -->
                        <div class="tab-pane active" role="tabpanel">
                        <form class="form form-vertical" method="POST" action="{{ route('configs.update') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                @foreach($configs as $config)
                                <div class="col-12">
                                    <div class="mb-1">
                                        <label class="form-label" for="{{ $config->key }}">{{ $config->label }}</label>

                                        @switch($config->type)
                                            @case('textarea')
                                                <textarea class="form-control @error($config->key) is-invalid @enderror"
                                                    id="{{ $config->key }}"
                                                    name="{{ $config->key }}"
                                                    rows="3">{{ old($config->key, $config->value) }}</textarea>
                                                @break

                                            @case('file')
                                                <input type="file"
                                                    class="form-control @error($config->key) is-invalid @enderror"
                                                    id="{{ $config->key }}"
                                                    name="{{ $config->key }}">
                                                @if($config->value)
                                                    <div class="mt-1">
                                                        <img src="{{ Storage::url($config->value) }}"
                                                            alt="{{ $config->label }}"
                                                            class="img-thumbnail"
                                                            style="max-height: 100px;">
                                                    </div>
                                                @endif
                                                @break

                                            @case('select')
                                                <select class="form-select @error($config->key) is-invalid @enderror"
                                                    id="{{ $config->key }}"
                                                    name="{{ $config->key }}">
                                                    @foreach($config->options as $value => $label)
                                                        <option value="{{ $value }}"
                                                            {{ old($config->key, $config->value) == $value ? 'selected' : '' }}>
                                                            {{ $label }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @break

                                            @default
                                                <input type="{{ $config->type }}"
                                                    class="form-control @error($config->key) is-invalid @enderror"
                                                    id="{{ $config->key }}"
                                                    name="{{ $config->key }}"
                                                    value="{{ old($config->key, $config->value) }}">
                                        @endswitch

                                        @error($config->key)
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                                @endforeach
                                <div class="row mt-2">
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i data-feather="save" class="me-1"></i> Simpan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/select/select2.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/extensions/sweetalert2.min.css') }}">
@endpush

@push('js')
<script src="{{ asset('app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
<script src="{{ asset('app-assets/vendors/js/extensions/sweetalert2.all.min.js') }}"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.form-select').select2();

    // Load sync token if on sync tab
    @if($activeGroup === 'sync')
        loadSyncToken();
    @endif
});

// Sync Token Functions
function loadSyncToken() {
    $.get('{{ route("configs.sync-token") }}')
        .done(function(response) {
            if (response.success) {
                $('#sync-token-display').val(response.token);
                $('#token-status').text('Active').removeClass('text-danger').addClass('text-success');
                $('#token-created').text(new Date(response.created_at).toLocaleString());
                $('#token-name').text(response.token_name);
            } else {
                $('#sync-token-display').val('No token found');
                $('#token-status').text('Not Found').removeClass('text-success').addClass('text-danger');
                $('#token-created').text('-');
                $('#token-name').text('-');
            }
        })
        .fail(function() {
            $('#sync-token-display').val('Error loading token');
            $('#token-status').text('Error').removeClass('text-success').addClass('text-danger');
        });
}

function generateToken() {
    if (confirm('This will replace your existing sync token. Are you sure?')) {
        $.post('{{ route("configs.generate-sync-token") }}', {
            _token: '{{ csrf_token() }}'
        })
        .done(function(response) {
            if (response.success) {
                $('#sync-token-display').val(response.token);
                $('#token-status').text('Active').removeClass('text-danger').addClass('text-success');
                $('#token-created').text(new Date().toLocaleString());
                $('#token-name').text(response.token_name);

                // Show success message
                Swal.fire({
                    icon: 'success',
                    title: 'Token Generated!',
                    text: response.message,
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: response.message
                });
            }
        })
        .fail(function() {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Failed to generate token. Please try again.'
            });
        });
    }
}

function copyToken() {
    const tokenInput = document.getElementById('sync-token-display');
    tokenInput.select();
    tokenInput.setSelectionRange(0, 99999); // For mobile devices

    try {
        document.execCommand('copy');
        Swal.fire({
            icon: 'success',
            title: 'Copied!',
            text: 'Token copied to clipboard',
            showConfirmButton: false,
            timer: 2000
        });
    } catch (err) {
        // Fallback for older browsers
        navigator.clipboard.writeText(tokenInput.value).then(function() {
            Swal.fire({
                icon: 'success',
                title: 'Copied!',
                text: 'Token copied to clipboard',
                showConfirmButton: false,
                timer: 2000
            });
        });
    }
}
</script>
@endpush
