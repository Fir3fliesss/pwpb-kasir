<div>
    <div class="container">
        <div class="row my-4">
            <div class="col-12">
                <div class="glass-panel p-3 d-flex gap-2">
                    <button wire:click="$set('pilihanMenu', 'lihat')"
                        class="btn-glass {{ $pilihanMenu=='lihat' ? 'active': '' }}">
                        <x-icons.product /> Semua Produk
                    </button>
                    <button wire:click="$set('pilihanMenu', 'tambah')"
                        class="btn-glass {{ $pilihanMenu=='tambah' ? 'active': '' }}">
                        <x-icons.plus /> Tambah Produk
                    </button>
                    <div wire:loading.flex class="align-items-center text-primary ms-2">
                        <i class="fas fa-spinner fa-spin me-2"></i>Loading ...
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                @if ($pilihanMenu=='lihat')
                <div class="glass-panel p-0 overflow-hidden">
                    <div class="p-4 border-bottom" style="border-color: rgba(255,255,255,0.3) !important;">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <x-icons.product class="me-2 text-primary" /> Semua Produk
                        </h5>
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
                                        <th>Stok</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($semuaProduk as $produk)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $produk->kode }}</span></td>
                                    <td>{{ $produk->nama }}</td>
                                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge rounded-pill {{ $produk->stok > 10 ? 'bg-success' : ($produk->stok > 5 ? 'bg-warning' : 'bg-danger') }}">
                                            {{ $produk->stok }}
                                        </span>
                                    </td>
                                    <td>
                                        <button wire:click="pilihEdit({{ $produk->id }})"
                                            class="btn btn-sm btn-warning d-inline-flex align-items-center gap-1"
                                            title="Edit Produk">
                                            <x-icons.edit class="w-4 h-4" /> Edit
                                        </button>
                                        <button wire:click="pilihHapus({{ $produk->id }})"
                                            class="btn btn-sm btn-danger d-inline-flex align-items-center gap-1"
                                            title="Hapus Produk">
                                            <x-icons.delete class="w-4 h-4" /> Hapus
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @elseif ($pilihanMenu == 'tambah')
                <div class="glass-panel p-0">
                    <div class="p-4 border-bottom" style="border-color: rgba(255,255,255,0.3) !important;">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <x-icons.plus class="me-2 text-primary" /> Tambah Produk
                        </h5>
                    </div>
                    <div class="p-4">
                        <form wire:submit='simpan'>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" class="form-control" wire:model='nama'>
                                @error('nama')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kode</label>
                                <input type="text" class="form-control" wire:model='kode'>
                                @error('kode')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Harga</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" wire:model='harga'>
                                </div>
                                @error('harga')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Stok</label>
                                <input type="number" class="form-control" wire:model='stok'>
                                @error('stok')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                <x-icons.plus class="w-4 h-4" /> Simpan
                            </button>
                        </form>
                    </div>
                </div>
                @elseif ($pilihanMenu == 'edit')
                <div class="glass-panel p-0">
                    <div class="p-4 border-bottom" style="border-color: rgba(255,255,255,0.3) !important;">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <x-icons.edit class="me-2 text-primary" /> Edit Produk
                        </h5>
                    </div>
                    <div class="p-4">
                        <form wire:submit='simpanEdit'>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" class="form-control" wire:model='nama'>
                                @error('nama')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Kode</label>
                                <input type="text" class="form-control" wire:model='kode'>
                                @error('kode')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Harga</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" wire:model='harga'>
                                </div>
                                @error('harga')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Stok</label>
                                <input type="number" class="form-control" wire:model='stok'>
                                @error('stok')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                    <x-icons.edit class="w-4 h-4" /> Simpan
                                </button>
                                <button type="button" class="btn btn-secondary" wire:click="$set('pilihanMenu', 'lihat')">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
                @elseif ($pilihanMenu == 'hapus')
                <div class="glass-panel p-0">
                    <div class="p-4 border-bottom text-danger" style="border-color: rgba(255,255,255,0.3) !important;">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <x-icons.delete class="me-2" /> Hapus Produk
                        </h5>
                    </div>
                    <div class="p-4">
                        <p>Apakah kamu yakin ingin menghapus produk ini?</p>
                        <div class="alert alert-warning">
                            <p class="mb-1"><strong>Kode:</strong> {{ $produkTerpilih->kode }}</p>
                            <p class="mb-0"><strong>Nama:</strong> {{ $produkTerpilih->nama }}</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-danger d-inline-flex align-items-center gap-2" wire:click='hapus'>
                                <x-icons.delete class="w-4 h-4" /> Hapus
                            </button>
                            <button class="btn btn-secondary" wire:click='batal'>Batal</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
