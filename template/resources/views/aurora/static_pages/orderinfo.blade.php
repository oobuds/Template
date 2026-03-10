@extends('aurora.layouts.default')
@section('content')

<div class="container py-4 py-md-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('dujiaoka.home') }}</a></li>
            <li class="breadcrumb-item active">{{ __('dujiaoka.order_details') }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        @foreach($orders as $index => $order)
        <div class="col-12 col-lg-6">
            <div class="aurora-section-card h-100">
                <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
                    <div class="aurora-status-icon
                        @switch($order['status'])
                            @case(\App\Models\Order::STATUS_COMPLETED) bg-success @break
                            @case(\App\Models\Order::STATUS_WAIT_PAY) bg-warning @break
                            @case(\App\Models\Order::STATUS_EXPIRED) bg-secondary @break
                            @case(\App\Models\Order::STATUS_FAILURE) bg-danger @break
                            @case(\App\Models\Order::STATUS_ABNORMAL) bg-danger @break
                            @default bg-info
                        @endswitch
                    ">
                        @switch($order['status'])
                            @case(\App\Models\Order::STATUS_COMPLETED) <i class="bi bi-check-lg"></i> @break
                            @case(\App\Models\Order::STATUS_WAIT_PAY) <i class="bi bi-clock"></i> @break
                            @case(\App\Models\Order::STATUS_EXPIRED) <i class="bi bi-x-lg"></i> @break
                            @case(\App\Models\Order::STATUS_FAILURE) <i class="bi bi-exclamation-lg"></i> @break
                            @default <i class="bi bi-hourglass-split"></i>
                        @endswitch
                    </div>
                    <div class="flex-grow-1">
                        <div class="small text-body-secondary mb-1">{{ __('order.fields.order_sn') }}: <code>{{ $order['order_sn'] }}</code></div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-semibold">
                                @switch($order['status'])
                                    @case(\App\Models\Order::STATUS_EXPIRED) {{ __('dujiaoka.status_expired') }} @break
                                    @case(\App\Models\Order::STATUS_WAIT_PAY) {{ __('dujiaoka.status_wait_pay') }} @break
                                    @case(\App\Models\Order::STATUS_PENDING) {{ __('dujiaoka.status_pending') }} @break
                                    @case(\App\Models\Order::STATUS_PROCESSING) {{ __('dujiaoka.status_processed') }} @break
                                    @case(\App\Models\Order::STATUS_COMPLETED) {{ __('dujiaoka.status_completed') }} @break
                                    @case(\App\Models\Order::STATUS_FAILURE) {{ __('dujiaoka.status_failed') }} @break
                                    @case(\App\Models\Order::STATUS_ABNORMAL) {{ __('dujiaoka.status_abnormal') }} @break
                                    @default {{ __('dujiaoka.status_unknown') }}
                                @endswitch
                            </span>
                            @if($order['status'] == \App\Models\Order::STATUS_WAIT_PAY)
                                <a href="{{ url('/bill/'.$order['order_sn']) }}" class="btn btn-sm aurora-btn-primary">
                                    <i class="bi bi-credit-card me-1"></i>{{ __('dujiaoka.repay') }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="aurora-order-details">
                    <div class="aurora-detail-row">
                        <span class="aurora-detail-label">{{ __('dujiaoka.goods_name') }}</span>
                        <span class="aurora-detail-value">{{ $order['title'] }} x {{ $order['buy_amount'] }}</span>
                    </div>
                    <div class="aurora-detail-row">
                        <span class="aurora-detail-label">{{ __('order.fields.created_at') }}</span>
                        <span class="aurora-detail-value">{{ $order['created_at'] }}</span>
                    </div>
                    <div class="aurora-detail-row">
                        <span class="aurora-detail-label">{{ __('order.fields.email') }}</span>
                        <span class="aurora-detail-value">{{ $order['email'] }}</span>
                    </div>
                    <div class="aurora-detail-row">
                        <span class="aurora-detail-label">{{ __('order.fields.type') }}</span>
                        <span class="aurora-detail-value">
                            @if($order['type'] == \App\Models\Order::AUTOMATIC_DELIVERY)
                                {{ __('goods.fields.automatic_delivery') }}
                            @else
                                {{ __('goods.fields.manual_processing') }}
                            @endif
                        </span>
                    </div>
                    <div class="aurora-detail-row">
                        <span class="aurora-detail-label">{{ __('order.fields.actual_price') }}</span>
                        <span class="aurora-detail-value fw-semibold">{{ __('dujiaoka.money_symbol') }}{{ $order['actual_price'] }}</span>
                    </div>
                    <div class="aurora-detail-row">
                        <span class="aurora-detail-label">{{ __('dujiaoka.payment_method') }}</span>
                        <span class="aurora-detail-value">{{ $order['pay']['pay_name'] ?? '' }}</span>
                    </div>
                </div>

                @if(!empty($order['info']))
                <div class="aurora-carmi-section mt-4">
                    <h6 class="fw-semibold mb-3"><i class="bi bi-key me-2"></i>{{ __('dujiaoka.card_secret') }}</h6>
                    @php $textareaID = "kami-{$index}"; @endphp
                    <textarea class="form-control aurora-input mb-3" id="{{ $textareaID }}" rows="4" readonly>{{ $order['info'] }}</textarea>
                    <button type="button" class="btn aurora-btn-primary w-100 aurora-copy-btn" data-copy-from="#{{ $textareaID }}">
                        <i class="bi bi-clipboard me-2"></i>{{ __('dujiaoka.copy_card_secret') }}
                    </button>
                </div>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</div>

@stop
@section('js')
<script>
document.querySelectorAll('.aurora-copy-btn').forEach(function(btn) {
    var from = btn.getAttribute('data-copy-from');
    var cb = new ClipboardJS(btn, { target: function() { return document.querySelector(from); } });
    cb.on('success', function(e) {
        auroraToast("{{ __('dujiaoka.prompt.copy_text_success') }}", "success");
        e.clearSelection();
    });
    cb.on('error', function() {
        auroraToast("{{ __('dujiaoka.prompt.copy_text_failed') }}", "danger");
    });
});
</script>
@stop
