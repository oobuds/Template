@extends('aurora.layouts.default')
@section('content')

<div class="container py-4 py-md-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="aurora-section-card text-center">
                <div class="aurora-qr-header mb-4">
                    <div class="aurora-status-icon bg-primary mx-auto mb-3" style="width: 56px; height: 56px;">
                        <i class="bi bi-qr-code-scan fs-4"></i>
                    </div>
                    <h3 class="fw-bold">{{ __('dujiaoka.scan_qrcode_to_pay') }}</h3>
                    <p class="text-body-secondary mb-0">
                        {{ __('dujiaoka.payment_method') }}: <strong>{{ $payname }}</strong>
                    </p>
                </div>

                <div class="aurora-qr-code mb-4">
                    <img src="data:image/png;base64,{!! base64_encode(QrCode::format('png')->size(220)->generate($qr_code)) !!}"
                         alt="{{ __('dujiaoka.scan_qrcode_to_pay') }}" class="rounded-3">
                </div>

                <div class="aurora-pay-amount mb-4">
                    <span class="text-body-secondary">{{ __('dujiaoka.amount_to_be_paid') }}</span>
                    <div class="h2 aurora-gradient-text mb-0 mt-1">{{ __('dujiaoka.money_symbol') }}{{ $actual_price }}</div>
                </div>

                <div class="alert aurora-alert-info mb-4">
                    <i class="bi bi-clock me-1"></i>
                    {{ __('dujiaoka.pay_order_expiration_date_prompt', ['min' => dujiaoka_config_get('order_expire_time', 5)]) }}
                </div>

                @if(Agent::isMobile() && isset($jump_payuri))
                <a href="{{ $jump_payuri }}" class="btn aurora-btn-primary w-100 py-3">
                    <i class="bi bi-phone me-2"></i>{{ __('dujiaoka.open_the_app_to_pay') }}
                </a>
                @endif

                <div class="mt-3">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                    <small class="text-body-secondary">{{ __('dujiaoka.waiting_for_payment') }}...</small>
                </div>
            </div>
        </div>
    </div>
</div>

@stop
@section('js')
<script>
var checking = {
    url: '{{ url('check-order-status', ['orderSN' => $orderid]) }}',
    dataType: 'json',
    success: function(res) {
        if (res.code == 400001) {
            window.clearTimeout(timer);
            auroraToast("{{ __('dujiaoka.prompt.order_is_expired') }}", "danger");
            setTimeout(function() { window.location.href = '/'; }, 3000);
        }
        if (res.code == 200) {
            window.clearTimeout(timer);
            auroraToast("{{ __('dujiaoka.prompt.payment_successful') }}", "success");
            setTimeout(function() { window.location.href = '{{ url('detail-order-sn', ['orderSN' => $orderid]) }}'; }, 3000);
        }
    }
};
var timer = window.setInterval(function() { $.ajax(checking); }, 5000);
</script>
@stop
