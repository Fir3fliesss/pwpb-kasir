<div>
    <div class="container">
        <div class="row my-4">
            <div class="col-12">
                <div class="glass-panel p-3 d-flex gap-2">
                    <button wire:click="pilihMenu('lihat')" class="btn-glass {{$pilihanMenu == 'lihat' ? 'active' : ''}}">
                        <x-icons.user /> Semua pengguna
                    </button>
                    <button wire:click="pilihMenu('tambah')" class="btn-glass {{$pilihanMenu == 'tambah' ? 'active' : ''}}">
                        <x-icons.plus /> Tambah pengguna
                    </button>
                    <div wire:loading.flex class="align-items-center text-primary ms-2">
                        <i class="fas fa-spinner fa-spin me-2"></i>Loading...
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
                            <x-icons.user class="me-2 text-primary" /> Semua Pengguna
                        </h5>
                    </div>
                    <div class="p-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Peran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach ($semuaPengguna as $pengguna)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $pengguna->name }}</td>
                                        <td>{{ $pengguna->email }}</td>
                                        <td>
                                            <span class="badge rounded-pill {{ $pengguna->peran == 'admin' ? 'bg-primary' : 'bg-success' }}">
                                                {{ $pengguna->peran }}
                                            </span>
                                        </td>
                                        <td>
                                            <button wire:click="pilihEdit({{ $pengguna->id }})"
                                                class="btn btn-sm btn-warning d-inline-flex align-items-center gap-1"
                                                title="Edit Pengguna">
                                                <x-icons.edit class="w-4 h-4" /> Edit
                                            </button>
                                            <button wire:click="pilihHapus({{ $pengguna->id }})"
                                                class="btn btn-sm btn-danger d-inline-flex align-items-center gap-1"
                                                title="Hapus Pengguna">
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
                @elseif($pilihanMenu=='tambah')
                <div class="glass-panel p-0">
                    <div class="p-4 border-bottom" style="border-color: rgba(255,255,255,0.3) !important;">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <x-icons.plus class="me-2 text-primary" /> Tambah Pengguna
                        </h5>
                    </div>
                    <div class="p-4">
                        <form wire:submit='simpan'>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" class="form-control" wire:model="nama"/>
                                @error('nama')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="text" class="form-control" wire:model="email"/>
                                @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <input type="text" class="form-control" wire:model="password"/>
                                @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Peran</label>
                                <select class="form-select" wire:model="peran">
                                    <option>Pilih Peran</option>
                                    <option value="admin">Admin</option>
                                    <option value="kasir">Kasir</option>
                                </select>
                                @error('peran')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                <x-icons.plus class="w-4 h-4" /> Simpan
                            </button>
                        </form>
                    </div>
                </div>
                @elseif($pilihanMenu=='edit')
                <div class="glass-panel p-0">
                    <div class="p-4 border-bottom" style="border-color: rgba(255,255,255,0.3) !important;">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <x-icons.edit class="me-2 text-primary" /> Edit Pengguna
                        </h5>
                    </div>
                    <div class="p-4">
                        <form wire:submit='update'>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Nama</label>
                                <input type="text" class="form-control" wire:model="nama"/>
                                @error('nama')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Email</label>
                                <input type="text" class="form-control" wire:model="email"/>
                                @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Password (Kosongkan jika tidak ingin mengubah)</label>
                                <input type="password" class="form-control" wire:model="password"/>
                                @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Peran</label>
                                <select class="form-select" wire:model="peran">
                                    <option>Pilih Peran</option>
                                    <option value="admin">Admin</option>
                                    <option value="kasir">Kasir</option>
                                </select>
                                @error('peran')
                                <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                    <x-icons.edit class="w-4 h-4" /> Update
                                </button>
                                <button type="button" class="btn btn-secondary" wire:click="batal">Batal</button>
                            </div>
                        </form>
                    </div>
                </div>
                @elseif($pilihanMenu=='hapus')
                <div class="glass-panel p-0">
                    <div class="p-4 border-bottom text-danger" style="border-color: rgba(255,255,255,0.3) !important;">
                        <h5 class="mb-0 fw-bold d-flex align-items-center">
                            <x-icons.delete class="me-2" /> Hapus Pengguna
                        </h5>
                    </div>
                    <div class="p-4">
                        <p>Apakah kamu yakin ingin menghapus pengguna ini?</p>
                        <p class="mb-4"><strong>Nama :</strong> {{ $penggunaTerpilih->name }}</p>
                        <div class="d-flex gap-2">
                            <button class="btn btn-danger d-inline-flex align-items-center gap-2" wire:click="hapus">
                                <x-icons.delete class="w-4 h-4" /> Hapus
                            </button>
                            <button class="btn btn-secondary" wire:click="batal">Batal</button>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
