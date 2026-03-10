    <nav class="navbar navbar-expand-lg aurora-nav sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="/">
                <img src="{{ picture_ulr(dujiaoka_config_get('img_logo')) }}" alt="Logo" class="aurora-logo" />
                <span class="fw-semibold">{{ dujiaoka_config_get('text_logo') }}</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav">
                <i class="bi bi-list fs-3"></i>
            </button>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileNav">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title">{{ dujiaoka_config_get('text_logo') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body">
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                        <li class="nav-item">
                            <a class="nav-link @if(\Illuminate\Support\Facades\Request::url() == url('/')) active @endif" href="/">
                                <i class="bi bi-house me-1"></i>{{ __('dujiaoka.home') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if(\Illuminate\Support\Facades\Request::url() == url('order-search')) active @endif" href="/order-search">
                                <i class="bi bi-search me-1"></i>{{ __('dujiaoka.order_search') }}
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#noticeModal">
                                <i class="bi bi-megaphone me-1"></i>{{ __('dujiaoka.site_announcement') }}
                            </a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <button class="btn btn-sm aurora-theme-toggle" onclick="toggleTheme()" title="切换主题">
                                <i class="bi bi-moon-stars" id="themeIcon"></i>
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="modal fade" id="noticeModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
            <div class="modal-content aurora-modal">
                <div class="modal-header border-0">
                    <h5 class="modal-title">
                        <i class="bi bi-megaphone-fill me-2 text-primary"></i>{{ __('dujiaoka.site_announcement') }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="aurora-notice-content">
                        {!! dujiaoka_config_get('notice') !!}
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn aurora-btn-primary" data-bs-dismiss="modal">{{ __('dujiaoka.i_see') }}</button>
                </div>
            </div>
        </div>
    </div>
