@extends('aurora.layouts.default')
@section('content')

<section class="aurora-hero">
    <div class="container py-5">
        <div class="text-center">
            <h1 class="aurora-hero-title">{{ dujiaoka_config_get('text_logo') }}</h1>
            <p class="aurora-hero-subtitle text-body-secondary mb-4">{{ dujiaoka_config_get('description') }}</p>
            <div class="aurora-search-wrapper mx-auto" style="max-width: 520px;">
                <div class="input-group">
                    <span class="input-group-text border-0 bg-transparent"><i class="bi bi-search"></i></span>
                    <input type="search" class="form-control border-0 shadow-none quicksearch" placeholder="{{ __('dujiaoka.search_goods_placeholder') }}">
                    <button class="btn btn-link text-body-secondary clear-search-btn d-none" type="button">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container pb-5">
    <div class="aurora-tabs-wrapper mb-4">
        <ul class="nav aurora-tabs flex-nowrap overflow-auto" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="aurora-tab active" data-bs-toggle="tab" data-bs-target="#group-all" type="button" role="tab">
                    <i class="bi bi-grid-3x3-gap me-1"></i>{{ __('dujiaoka.group_all') }}
                </button>
            </li>
            @foreach($data as $index => $group)
            <li class="nav-item" role="presentation">
                <button class="aurora-tab" data-bs-toggle="tab" data-bs-target="#group-{{ $group['id'] }}" type="button" role="tab">
                    {{ $group['gp_name'] }}
                </button>
            </li>
            @endforeach
        </ul>
    </div>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="group-all" role="tabpanel">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-3 g-md-4">
                @foreach($data as $group)
                    @foreach($group['goods'] as $goods)
                        @include('aurora.layouts._goods', ['goods' => $goods])
                    @endforeach
                @endforeach
            </div>
        </div>

        @foreach($data as $group)
        <div class="tab-pane fade" id="group-{{ $group['id'] }}" role="tabpanel">
            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-5 g-3 g-md-4">
                @foreach($group['goods'] as $goods)
                    @include('aurora.layouts._goods', ['goods' => $goods])
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</section>

@stop

@section('js')
<script>
$(function() {
    const $input = $(".quicksearch");
    const $clearBtn = $(".clear-search-btn");

    function doSearch() {
        const val = $.trim($input.val()).toLowerCase();
        if (val) {
            $clearBtn.removeClass("d-none");
            $(".product-item").hide().filter(function() {
                return $(this).text().toLowerCase().indexOf(val) !== -1;
            }).show();
        } else {
            $clearBtn.addClass("d-none");
            $(".product-item").show();
        }
    }

    $input.on("input", doSearch);
    $clearBtn.on("click", function() {
        $input.val("");
        doSearch();
    });
});
</script>
@stop
