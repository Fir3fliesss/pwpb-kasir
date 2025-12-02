<div>
    <div class="bento-grid">
        <!-- Total User Widget -->
        <div class="glass-panel bento-item">
            <div class="widget-icon-wrapper">
                <x-icons.user />
            </div>
            <div>
                <div class="widget-value">{{ number_format($total_user, 0, ',', '.') }}</div>
                <div class="widget-label">Total User</div>
            </div>
        </div>

        <!-- Total Produk Widget -->
        <div class="glass-panel bento-item">
            <div class="widget-icon-wrapper">
                <x-icons.product />
            </div>
            <div>
                <div class="widget-value">{{ number_format($total_produk, 0, ',', '.') }}</div>
                <div class="widget-label">Total Produk</div>
            </div>
        </div>

        <!-- Total Transaksi Widget -->
        <div class="glass-panel bento-item">
            <div class="widget-icon-wrapper">
                <x-icons.transaction />
            </div>
            <div>
                <div class="widget-value">{{ number_format($total_transaksi, 0, ',', '.') }}</div>
                <div class="widget-label">Jumlah Transaksi</div>
            </div>
        </div>

        <!-- Total Stok Widget -->
        <div class="glass-panel bento-item">
            <div class="widget-icon-wrapper">
                <x-icons.store />
            </div>
            <div>
                <div class="widget-value">{{ number_format($total_stok, 0, ',', '.') }}</div>
                <div class="widget-label">Total Stok Barang</div>
            </div>
        </div>
    </div>

    <!-- Selamat Datang Section -->
    <div class="glass-panel p-4 mt-4">
        <div class="d-flex align-items-center mb-4 border-bottom pb-3" style="border-color: rgba(0,0,0,0.1) !important;">
            <div class="me-2" style="width: 24px; height: 24px; color: var(--accent-color);">
                <x-icons.home />
            </div>
            <h5 class="mb-0 fw-bold">Selamat Datang di Dashboard Sistem Kasir</h5>
        </div>

        <p class="lead text-muted mb-4">Sistem Kasir Modern dengan antarmuka Bento Box & Glassmorphism untuk pengalaman pengguna yang lebih baik.</p>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="d-flex align-items-start p-3 rounded hover-bg-light transition-all">
                    <div class="me-3" style="width: 32px; height: 32px; color: var(--accent-color);">
                        <x-icons.transaction />
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold">Pantau Kinerja</h6>
                        <small class="text-muted">Lihat statistik penjualan dan transaksi secara real-time dengan tampilan yang modern.</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-start p-3 rounded hover-bg-light transition-all">
                    <div class="me-3" style="width: 32px; height: 32px; color: var(--accent-color);">
                        <x-icons.product />
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold">Kelola Produk</h6>
                        <small class="text-muted">Manajemen inventaris produk yang mudah dengan fitur tambah, edit, dan hapus.</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-start p-3 rounded hover-bg-light transition-all">
                    <div class="me-3" style="width: 32px; height: 32px; color: var(--accent-color);">
                        <x-icons.user />
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold">Manajemen User</h6>
                        <small class="text-muted">Kontrol penuh atas akses pengguna sistem dengan antarmuka yang intuitif.</small>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-start p-3 rounded hover-bg-light transition-all">
                    <div class="me-3" style="width: 32px; height: 32px; color: var(--accent-color);">
                        <x-icons.report />
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold">Laporan Lengkap</h6>
                        <small class="text-muted">Akses dan cetak laporan transaksi untuk analisis bisnis yang mendalam.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
