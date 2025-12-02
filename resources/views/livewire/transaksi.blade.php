<div>
    <div class="container">
        <div class="row mt-4">
            <div class="col-12">
                <div class="glass-panel p-3 d-flex gap-2">
                    @if(!$transaksiAktif)
                    <button class="btn-glass active" wire:click='transaksiBaru'>
                        <x-icons.plus /> Transaksi Baru
                    </button>
                    @else
                    <button class="btn btn-danger d-inline-flex align-items-center gap-2" wire:click='batalTransaksi'>
                        <i class="fas fa-times"></i> Batalkan Transaksi
                    </button>
                    @endif
                    <div wire:loading.flex class="align-items-center text-primary ms-2">
                        <i class="fas fa-spinner fa-spin me-2"></i>Loading...
                    </div>
                </div>
            </div>
        </div>
    @if($transaksiAktif)
        <div class="row mt-4">
            <div class="col-lg-8 mb-3">
                <div class="glass-panel p-0">
                    <div class="p-4 border-bottom" style="border-color: rgba(255,255,255,0.3) !important;">
                        <h5 class="mb-3 fw-bold d-flex align-items-center">
                            <x-icons.transaction class="me-2 text-primary" /> Detail Transaksi
                        </h5>
                        <div class="mb-0">
                            <label class="form-label fw-bold small">Cari Produk (Kode Barang)</label>
                            <input type="text" class="form-control" placeholder="Scan atau ketik kode barang..." wire:model.live='kode'>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode</th>
                                        <th>Nama</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($semuaProduk as $produk)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $produk->produk->kode }}</span></td>
                                        <td>{{ $produk->produk->nama }}</td>
                                        <td>Rp {{ number_format($produk->produk->harga, 0, ',', '.') }}</td>
                                        <td><span class="badge bg-primary">{{ number_format($produk->jumlah, 0, ',', '.') }}</span></td>
                                        <td class="fw-bold">Rp {{ number_format($produk->produk->harga * $produk->jumlah, 0, ',', '.') }}</td>
                                        <td>
                                            <button class="btn btn-sm btn-danger d-inline-flex align-items-center gap-1" wire:click='hapusProduk({{ $produk->id}})'>
                                                <x-icons.delete class="w-3 h-3" /> Hapus
                                            </button>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            <i class="fas fa-shopping-cart fa-2x mb-2 d-block"></i>
                                            Belum ada produk. Scan atau ketik kode barang untuk menambah produk.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="glass-panel p-4 mb-3">
                    <h6 class="mb-3 fw-bold text-muted text-uppercase small">No Invoice</h6>
                    <h4 class="text-primary fw-bold">{{ $transaksiAktif->kode }}</h4>
                </div>

                <div class="glass-panel p-4 mb-3">
                    <h6 class="mb-3 fw-bold text-muted text-uppercase small">Total Biaya</h6>
                    <h3 class="text-dark fw-bold mb-0">
                        Rp {{ number_format($totalSemuaBelanja, 0, ',', '.') }}
                    </h3>
                </div>

                <div class="glass-panel p-4 mb-3">
                    <h6 class="mb-3 fw-bold text-muted text-uppercase small">Bayar</h6>
                    <div class="input-group input-group-lg">
                        <span class="input-group-text fw-bold">Rp</span>
                        <input type="number" class="form-control fw-bold" placeholder="0" wire:model.live='bayar'>
                    </div>
                </div>

                <div class="glass-panel p-4 mb-3">
                    <h6 class="mb-3 fw-bold text-muted text-uppercase small">Kembalian</h6>
                    <h3 class="fw-bold mb-0 {{ $kembalian < 0 ? 'text-danger' : 'text-success' }}">
                        Rp {{ number_format(abs($kembalian), 0, ',', '.') }}
                    </h3>
                </div>

                @if($bayar)
                    @if($kembalian < 0)
                        <div class="alert alert-danger d-flex align-items-center" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Uang Kurang Rp {{ number_format(abs($kembalian), 0, ',', '.') }}</strong>
                        </div>
                    @elseif($kembalian >= 0)
                        <button class="btn btn-success btn-lg w-100 d-flex align-items-center justify-content-center gap-2" wire:click='transaksiSelesai'>
                            <x-icons.print class="w-5 h-5" /> Bayar & Cetak Struk
                        </button>
                    @endif
                @endif
            </div>
        </div>
        @endif

    </div>
</div>
