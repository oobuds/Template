@extends('aurora.layouts.default')
@section('content')

<div class="container py-4 py-md-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">{{ __('dujiaoka.home') }}</a></li>
            <li class="breadcrumb-item active">{{ __('dujiaoka.confirm_order') }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="aurora-section-card">
                <h5 class="fw-semibold mb-4">
                    <i class="bi bi-bag-check me-2"></i>{{ __('dujiaoka.order_details') }}
                </h5>

                <div class="table-responsive">
                    <table class="table aurora-table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('dujiaoka.goods_name') }}</th>
                                <th class="text-center">{{ __('dujiaoka.price') }}</th>
                                <th class="text-center">{{ __('dujiaoka.quantity') }}</th>
                                <th class="text-end">{{ __('order.fields.order_sn') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <span class="fw-medium">{{ $title }}</span>
                                    @if(!empty($info))
                                        <div class="small text-body-secondary mt-1">{!! $info !!}</div>
                                    @endif
                                </td>
                                <td class="text-center">{{ $goods_price }}</td>
                                <td class="text-center">{{ $buy_amount }}</td>
                                <td class="text-end"><code>{{ $order_sn }}</code></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if(!empty($coupon))
                <div class="d-flex justify-content-between align-items-center mt-3 p-3 rounded-3 bg-body-tertiary">
                    <span class="text-body-secondary">{{ __('order.fields.coupon_id') }}</span>
                    <span class="badge bg-success">{{ $coupon['coupon'] }}</span>
                </div>
                @endif

                @if($wholesale_discount_price > 0)
                <div class="d-flex justify-content-between align-items-center mt-2 p-3 rounded-3 bg-body-tertiary">
                    <span class="text-body-secondary">{{ __('order.fields.wholesale_discount_price') }}</span>
                    <span class="fw-medium text-success">-{{ __('dujiaoka.money_symbol') }}{{ $wholesale_discount_price }}</span>
                </div>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="aurora-section-card aurora-sticky-sidebar">
                <h5 class="fw-semibold mb-4">
                    <i class="bi bi-receipt me-2"></i>{{ __('dujiaoka.order_summary') }}
                </h5>

                <div class="d-flex flex-column gap-3">
                    <div class="d-flex justify-content-between">
                        <span class="text-body-secondary">{{ __('dujiaoka.payment_method') }}</span>
                        <span class="fw-medium">{{ $pay['pay_name'] ?? '--' }}</span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-body-secondary">{{ __('order.fields.email') }}</span>
                        <span class="fw-medium">{{ $email }}</span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <span class="text-body-secondary">{{ __('order.fields.type') }}</span>
                        @if($type == \App\Models\Order::AUTOMATIC_DELIVERY)
                            <span class="badge aurora-badge-auto">{{ __('goods.fields.automatic_delivery') }}</span>
                        @else
                            <span class="badge aurora-badge-manual">{{ __('goods.fields.manual_processing') }}</span>
                        @endif
                    </div>

                    @if(!empty($coupon))
                    <div class="d-flex justify-content-between">
                        <span class="text-body-secondary">{{ __('order.fields.coupon_discount_price') }}</span>
                        <span class="text-success fw-medium">-{{ __('dujiaoka.money_symbol') }}{{ $coupon_discount_price }}</span>
                    </div>
                    @endif

                    <div class="d-flex justify-content-between">
                        <span class="text-body-secondary">{{ __('order.fields.order_created') }}</span>
                        <span class="small">{{ $created_at }}</span>
                    </div>

                    <hr class="my-1">

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">{{ __('order.fields.actual_price') }}</span>
                        <span class="h4 aurora-gradient-text mb-0">{{ __('dujiaoka.money_symbol') }}{{ $actual_price }}</span>
                    </div>
                </div>

                <a class="btn aurora-btn-primary w-100 py-3 mt-4 fw-semibold"
                   href="{{ url('pay-gateway', ['handle' => urlencode($pay['pay_handleroute']), 'payway' => $pay['pay_check'], 'orderSN' => $order_sn]) }}">
                    <i class="bi bi-wallet2 me-2"></i>{{ __('dujiaoka.pay_immediately') }} {{ $actual_price }} {{ __('dujiaoka.money_symbol') }}
                </a>
            </div>
        </div>
    </div>
</div>

@stop
@section('js')
@stop
