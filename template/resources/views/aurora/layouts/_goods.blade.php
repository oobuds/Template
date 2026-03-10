<div class="col product-item">
    <div class="aurora-card h-100">
        <div class="aurora-card-img-wrapper">
            @if($goods['type'] == \App\Models\Goods::AUTOMATIC_DELIVERY)
                <span class="aurora-badge aurora-badge-auto">
                    <i class="bi bi-lightning-fill"></i> {{ __('dujiaoka.automatic_delivery') }}
                </span>
            @else
                <span class="aurora-badge aurora-badge-manual">
                    <i class="bi bi-person-fill"></i> {{ __('dujiaoka.manual_processing') }}
                </span>
            @endif

            @if($goods['in_stock'] <= 0)
                <span class="aurora-badge aurora-badge-sold-out">
                    {{ __('dujiaoka.sold_out') }}
                </span>
            @endif

            <a href="@if($goods['in_stock'] > 0){{ url("/buy/{$goods['id']}") }}@else javascript:void(0); @endif"
               class="aurora-card-img-link"
               @if($goods['in_stock'] <= 0) onclick="auroraToast('{{ __('dujiaoka.prompt.inventory_shortage') }}', 'warning');" @endif>
                <img src="{{ picture_ulr($goods['picture']) }}" alt="{{ $goods['gd_name'] }}" class="aurora-card-img" loading="lazy">
            </a>
        </div>

        <div class="aurora-card-body">
            <a href="@if($goods['in_stock'] > 0){{ url("/buy/{$goods['id']}") }}@else javascript:void(0); @endif"
               class="aurora-card-title"
               @if($goods['in_stock'] <= 0) onclick="auroraToast('{{ __('dujiaoka.prompt.inventory_shortage') }}', 'warning');" @endif>
                {{ $goods['gd_name'] }}
            </a>

            <div class="d-flex align-items-end justify-content-between mt-auto">
                <div class="aurora-price">
                    <span class="aurora-price-current">{{ __('dujiaoka.money_symbol') }}{{ number_format($goods['actual_price'], 2) }}</span>
                    @if(!empty($goods['retail_price']))
                        <del class="aurora-price-original">{{ __('dujiaoka.money_symbol') }}{{ number_format($goods['retail_price'], 2) }}</del>
                    @endif
                </div>
                <span class="aurora-stock @if($goods['in_stock'] <= 0) aurora-stock-empty @endif">
                    <i class="bi bi-box-seam"></i> {{ $goods['in_stock'] }}
                </span>
            </div>
        </div>
    </div>
</div>
