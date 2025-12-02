<div>
    <div class="container">
        <div class="row mt-4">
           	<div class="col-12">
                <div class="glass-panel p-0">
                    <div class="p-4 border-bottom" style="border-color: rgba(255,255,255,0.3) !important;">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 fw-bold d-flex align-items-center">
                                <x-icons.report class="me-2 text-primary" /> Laporan Transaksi
                            </h5>
                            <a href="{{ route('cetak') }}" target="_blank" class="btn btn-primary d-inline-flex align-items-center gap-2">
                                <x-icons.print class="w-4 h-4" /> Cetak Laporan
                            </a>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Tanggal</th>
                                        <th>No Invoice</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($semuaTransaksi as $transaksi)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="far fa-calendar text-muted me-2"></i>
                                                    {{ $transaksi->created_at->format('d/m/Y H:i') }}
                                                </div>
                                            </td>
                                            <td><span class="badge bg-light text-dark border">{{ $transaksi->kode }}</span></td>
                                            <td class="fw-bold text-success">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">
                                                <i class="fas fa-file-invoice fa-2x mb-2 d-block"></i>
                                                Belum ada transaksi.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                @if(count($semuaTransaksi) > 0)
                                <tfoot class="table-light">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Total Keseluruhan:</td>
                                        <td class="fw-bold text-success">Rp {{ number_format($semuaTransaksi->sum('total'), 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                                @endif
                            </table>
                        </div>
                    </div>
                </div>
           	</div>
        </div>
    </div>
</div>
