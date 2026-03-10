@extends('aurora.layouts.default')
@section('content')

<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="text-center mb-4">
                <h2 class="fw-bold">
                    <i class="bi bi-search me-2"></i>{{ __('dujiaoka.order_search') }}
                </h2>
                <p class="text-body-secondary">{{ __('dujiaoka.search_order_tips') }}</p>
            </div>

            <div class="aurora-section-card">
                <ul class="nav nav-pills aurora-search-tabs mb-4" role="tablist">
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link active w-100" data-bs-toggle="tab" data-bs-target="#search-by-sn" type="button" role="tab">
                            <i class="bi bi-hash me-1"></i>{{ __('dujiaoka.order_search_by_sn') }}
                        </button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#search-by-email" type="button" role="tab">
                            <i class="bi bi-envelope me-1"></i>{{ __('dujiaoka.order_search_by_email') }}
                        </button>
                    </li>
                    <li class="nav-item flex-fill" role="presentation">
                        <button class="nav-link w-100" data-bs-toggle="tab" data-bs-target="#search-by-browser" type="button" role="tab">
                            <i class="bi bi-globe me-1"></i>{{ __('dujiaoka.order_search_by_browser') }}
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <div class="tab-pane fade show active" id="search-by-sn" role="tabpanel">
                        <form action="{{ url('search-order-by-sn') }}" method="post">
                            {{ csrf_field() }}
                            <div class="mb-3">
                                <label class="form-label fw-medium">{{ __('order.fields.order_sn') }}</label>
                                <input type="text" class="form-control aurora-input" name="order_sn" required
                                       placeholder="{{ __('dujiaoka.order_sn_placeholder') }}">
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn aurora-btn-primary flex-grow-1" type="submit">
                                    <i class="bi bi-search me-1"></i>{{ __('dujiaoka.search_now') }}
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">{{ __('dujiaoka.reset') }}</button>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="search-by-email" role="tabpanel">
                        <form action="{{ url('search-order-by-email') }}" method="post">
                            {{ csrf_field() }}
                            <div class="mb-3">
                                <label class="form-label fw-medium">{{ __('dujiaoka.email') }}</label>
                                <input type="email" class="form-control aurora-input" name="email" required
                                       placeholder="{{ __('dujiaoka.email_placeholder') }}">
                            </div>
                            @if(dujiaoka_config_get('is_open_search_pwd', \App\Models\BaseModel::STATUS_CLOSE) == \App\Models\BaseModel::STATUS_OPEN)
                            <div class="mb-3">
                                <label class="form-label fw-medium">{{ __('order.fields.search_pwd') }}</label>
                                <input type="password" class="form-control aurora-input" name="search_pwd" required
                                       placeholder="{{ __('dujiaoka.search_password_placeholder') }}">
                            </div>
                            @endif
                            <div class="d-flex gap-2">
                                <button class="btn aurora-btn-primary flex-grow-1" type="submit">
                                    <i class="bi bi-search me-1"></i>{{ __('dujiaoka.search_now') }}
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">{{ __('dujiaoka.reset') }}</button>
                            </div>
                        </form>
                    </div>

                    <div class="tab-pane fade" id="search-by-browser" role="tabpanel">
                        <form action="{{ url('search-order-by-browser') }}" method="post">
                            {{ csrf_field() }}
                            <div class="text-center py-4">
                                <i class="bi bi-browser-chrome display-4 text-body-secondary mb-3 d-block"></i>
                                <p class="text-body-secondary mb-4">{{ __('dujiaoka.browser_search_tips') }}</p>
                                <button class="btn aurora-btn-primary" type="submit">
                                    <i class="bi bi-search me-1"></i>{{ __('dujiaoka.search_now') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
@section('js')
@stop
