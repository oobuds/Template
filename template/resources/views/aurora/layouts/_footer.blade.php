    <footer class="aurora-footer mt-auto">
        <div class="container">
            <div class="row align-items-center py-4">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="mb-0 small text-body-secondary">
                        &copy; {{ date('Y') }} {{ dujiaoka_config_get('text_logo') }}. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <div class="d-flex justify-content-center justify-content-md-end gap-3">
                        <a href="/" class="text-body-secondary aurora-footer-link">
                            <i class="bi bi-house"></i>
                        </a>
                        <a href="/order-search" class="text-body-secondary aurora-footer-link">
                            <i class="bi bi-search"></i>
                        </a>
                        <button class="btn btn-link text-body-secondary p-0 aurora-footer-link" onclick="toggleTheme()">
                            <i class="bi bi-circle-half"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </footer>
