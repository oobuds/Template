@extends('aurora.layouts.seo')
@section('content')

<div class="container py-4 py-md-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('dujiaoka.home') }}</a></li>
            <li class="breadcrumb-item active">{{ $gd_name }}</li>
        </ol>
    </nav>

    <div class="row g-4 g-lg-5">
        <div class="col-lg-6">
            <div class="aurora-product-gallery">
                <div class="aurora-product-img-main rounded-4 overflow-hidden">
                    <img src="{{ picture_ulr($picture) }}" alt="{{ $gd_name }}" class="w-100">
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="aurora-product-info">
                <h1 class="h2 fw-bold mb-3">{{ $gd_name }}</h1>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if($type == \App\Models\Goods::AUTOMATIC_DELIVERY)
                        <span class="badge aurora-badge-auto"><i class="bi bi-lightning-fill"></i> {{ __('dujiaoka.automatic_delivery') }}</span>
                    @else
                        <span class="badge aurora-badge-manual"><i class="bi bi-person-fill"></i> {{ __('dujiaoka.manual_processing') }}</span>
                    @endif
                    <span class="badge aurora-badge-stock"><i class="bi bi-box-seam"></i> {{ __('dujiaoka.inventory') }}: {{ $in_stock }}</span>
                </div>

                <div class="aurora-price-block mb-4">
                    <span class="aurora-price-big">{{ $actual_price }} {{ __('dujiaoka.money_symbol') }}</span>
                    @if(isset($retail_price))
                        <del class="aurora-price-old ms-2">{{ $retail_price }} {{ __('dujiaoka.money_symbol') }}</del>
                    @endif
                </div>

                @if(!empty($wholesale_price_cnf) && is_array($wholesale_price_cnf))
                <div class="aurora-wholesale mb-3">
                    <small class="text-body-secondary d-block mb-2"><i class="bi bi-tag"></i> {{ __('dujiaoka.wholesale_price') }}:</small>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($wholesale_price_cnf as $ws)
                        <span class="badge aurora-badge-wholesale">
                            {{ __('dujiaoka.by_amount') }}{{ $ws['number'] }}{{ __('dujiaoka.or_the_above') }}：{{ $ws['price'] }}{{ __('dujiaoka.money_symbol') }}/{{ __('dujiaoka.each') }}
                        </span>
                        @endforeach
                    </div>
                </div>
                @endif

                @if($buy_limit_num > 0)
                <div class="alert alert-warning py-2 mb-3">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ __('dujiaoka.purchase_limit') }}: {{ $buy_limit_num }}
                </div>
                @endif

                <form class="aurora-buy-form" id="buy-form" action="{{ url('create-order') }}" method="post" novalidate>
                    @csrf
                    <input type="hidden" name="gid" value="{{ $id }}">

                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">
                            {{ __('dujiaoka.email') }} <span class="text-danger">*</span>
                        </label>
                        <input type="email" class="form-control aurora-input" name="email" id="email" required
                               placeholder="{{ __('dujiaoka.email_placeholder') }}">
                    </div>

                    @if(dujiaoka_config_get('is_open_search_pwd') == \App\Models\Goods::STATUS_OPEN)
                    <div class="mb-3">
                        <label for="search_pwd" class="form-label fw-medium">
                            {{ __('dujiaoka.search_password') }} <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control aurora-input" id="search_pwd" name="search_pwd" required
                               placeholder="{{ __('dujiaoka.search_password_placeholder') }}">
                    </div>
                    @endif

                    @if($type == \App\Models\Goods::MANUAL_PROCESSING && is_array($other_ipu))
                        @foreach($other_ipu as $ipu)
                        <div class="mb-3">
                            <label for="{{ $ipu['field'] }}" class="form-label fw-medium">
                                {{ $ipu['desc'] }}
                                @if($ipu['rule'] !== false) <span class="text-danger">*</span> @endif
                            </label>
                            <input type="text" class="form-control aurora-input" id="{{ $ipu['field'] }}" name="{{ $ipu['field'] }}"
                                   @if($ipu['rule'] !== false) required @endif placeholder="{{ $ipu['desc'] }}">
                        </div>
                        @endforeach
                    @endif

                    @if(isset($open_coupon))
                    <div class="mb-3">
                        <label for="coupon" class="form-label fw-medium">{{ __('dujiaoka.coupon_code') }}</label>
                        <input type="text" class="form-control aurora-input" id="coupon" name="coupon_code"
                               placeholder="{{ __('dujiaoka.coupon_code_placeholder') }}">
                    </div>
                    @endif

                    @if(dujiaoka_config_get('is_open_img_code') == \App\Models\Goods::STATUS_OPEN)
                    <div class="mb-3">
                        <label for="verifyCode" class="form-label fw-medium">{{ __('dujiaoka.img_verify_code') }}</label>
                        <div class="input-group">
                            <input type="text" name="img_verify_code" class="form-control aurora-input" id="verifyCode" required>
                            <img src="{{ captcha_src('buy') . time() }}" height="38" alt="{{ __('dujiaoka.img_verify_code') }}"
                                 onclick="this.src='{{ captcha_src('buy') }}'+Math.random()" id="imageCode" class="ms-2 rounded cursor-pointer">
                        </div>
                    </div>
                    @endif

                    <div class="mb-4">
                        <label class="form-label fw-medium">{{ __('dujiaoka.payment_method') }} <span class="text-danger">*</span></label>
                        <div class="aurora-pay-grid">
                            @foreach($payways as $index => $way)
                            <label class="aurora-pay-option">
                                <input type="radio" name="payway" value="{{ $way['id'] }}" @if($index == 0) checked @endif>
                                <span class="aurora-pay-label">
                                    <i class="bi bi-credit-card me-1"></i>{{ $way['pay_name'] }}
                                </span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-4">
                        <label class="form-label fw-medium mb-0">{{ __('dujiaoka.quantity') }}:</label>
                        <div class="aurora-quantity">
                            <button type="button" class="aurora-qty-btn" onclick="changeQty(-1)">
                                <i class="bi bi-dash"></i>
                            </button>
                            <input type="number" name="by_amount" value="1" min="1" class="aurora-qty-input">
                            <button type="button" class="aurora-qty-btn" onclick="changeQty(1)">
                                <i class="bi bi-plus"></i>
                            </button>
                        </div>
                    </div>

                    <input type="hidden" name="aff" value="">

                    <button type="submit" id="submit-btn" class="btn aurora-btn-primary w-100 py-3 fw-semibold">
                        <i class="bi bi-cart-check me-2"></i>{{ __('dujiaoka.order_now') }}
                    </button>
                </form>

                @if(!empty($description))
                <div class="aurora-description mt-4">
                    <h5 class="fw-semibold mb-3"><i class="bi bi-info-circle me-2"></i>{{ __('goods.fields.description') }}</h5>
                    <div class="aurora-desc-content">{!! $description !!}</div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="buyPromptModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content aurora-modal">
            <div class="modal-header border-0">
                <h5 class="modal-title"><i class="bi bi-bell me-2"></i>{{ __('goods.fields.buy_prompt') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">{!! $buy_prompt !!}</div>
            <div class="modal-footer border-0">
                <button type="button" class="btn aurora-btn-primary" data-bs-dismiss="modal">{{ __('dujiaoka.close') }}</button>
            </div>
        </div>
    </div>
</div>

@stop

@section('js')
<script>
function changeQty(delta) {
    var input = document.querySelector("input[name='by_amount']");
    var val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    input.value = val;
}

@if(!empty($buy_prompt))
$(function() {
    new bootstrap.Modal(document.getElementById('buyPromptModal')).show();
});
@endif

$('#submit-btn').click(function() {
    var amount = parseInt($("input[name='by_amount']").val());
    if (amount > {{ $in_stock }}) {
        auroraToast("{{ __('dujiaoka.prompt.inventory_shortage') }}", "danger");
        return false;
    }
    @if($buy_limit_num > 0)
    if (amount > {{ $buy_limit_num }}) {
        auroraToast("{{ __('dujiaoka.prompt.purchase_limit_exceeded') }}", "warning");
        return false;
    }
    @endif
});
</script>
@stop
