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
                </ul>

                <div class="tab-content">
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/select/select2.min.css') }}">
@endpush

@push('js')
<script src="{{ asset('app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
<script>
$(document).ready(function() {
    // Initialize Select2
    $('.form-select').select2();
});
</script>
@endpush 