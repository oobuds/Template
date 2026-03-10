@extends('aurora.layouts.default')
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center py-5">
            <div class="aurora-error-icon mb-4">
                <i class="bi bi-exclamation-triangle display-1 aurora-gradient-text"></i>
            </div>
            <h1 class="h2 fw-bold mb-3">{{ $title }}</h1>
            <p class="text-body-secondary mb-4">{{ $content }}</p>
            @if(!$url)
                <a href="javascript:history.back(-1);" class="btn aurora-btn-primary px-4 py-2">
                    <i class="bi bi-arrow-left me-2"></i>{{ __('dujiaoka.callback') }}
                </a>
            @else
                <a href="{{ $url }}" class="btn aurora-btn-primary px-4 py-2">
                    <i class="bi bi-arrow-left me-2"></i>{{ __('dujiaoka.callback') }}
                </a>
            @endif
        </div>
    </div>
</div>

@stop
