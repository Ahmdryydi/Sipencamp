@extends('layouts.frontend')

@section('content')
    <div class="py-5" style="background-color: #f5f6f8; min-height: 75vh;">
        <div class="container" style="max-width: 960px;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h4 class="fw-bold text-dark mb-1">Pesanan Saya</h4>
                    <p class="text-muted small mb-0">Pantau status penyiapan peralatan secara real-time dan lihat riwayat
                        penyewaan Anda.</p>
                </div>
            </div>

            @forelse($daftarPesanan as $sewa)
                @php
                    $badgeMap = [
                        'pending' => ['bg' => 'bg-warning-subtle text-warning border-warning-subtle', 'label' => 'Disiapkan Petugas'],
                        'diproses' => ['bg' => 'bg-warning-subtle text-warning border-warning-subtle', 'label' => 'Disiapkan Petugas'],
                        'siap_diambil' => ['bg' => 'bg-success-subtle text-success border-success-subtle', 'label' => 'Siap Diambil'],
                        'disewa' => ['bg' => 'bg-primary-subtle text-primary border-primary-subtle', 'label' => 'Sedang Disewa'],
                        'selesai' => ['bg' => 'bg-secondary-subtle text-secondary border-secondary-subtle', 'label' => 'Selesai'],
                    ];
                    $statusInfo = $badgeMap[$sewa->status] ?? ['bg' => 'bg-light text-dark', 'label' => ucfirst($sewa->status)];
                @endphp

                <div class="card border-0 shadow-sm rounded-3 bg-white mb-3 overflow-hidden">
                    <div
                        class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted small">Dipesan
                                {{ $sewa->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</span>
                        </div>
                        <span class="badge border px-3 py-1 {{ $statusInfo['bg'] }}">
                            {{ $statusInfo['label'] }}
                        </span>
                    </div>

                    <div class="card-body px-4 py-3">
                        <div class="row align-items-center g-3">
                            <div class="col-md-7">
                                <div class="small text-dark fw-medium mb-1">
                                    @foreach($sewa->details as $det)
                                        {{ $det->nama_item ?? $det->peralatan->nama_peralatan ?? $det->paket->nama_paket ?? 'Peralatan Camping' }}
                                        ({{ $det->jumlah }}x){{ !$loop->last ? ', ' : '' }}
                                    @endforeach
                                </div>
                                <div class="text-muted" style="font-size: 0.78rem;">
                                    Jadwal Sewa:
                                    <strong>{{ \Carbon\Carbon::parse($sewa->tanggal_sewa)->locale('id')->translatedFormat('d M Y') }}</strong>
                                    s/d
                                    <strong>{{ \Carbon\Carbon::parse($sewa->tanggal_kembali_rencana)->locale('id')->translatedFormat('d M Y') }}</strong>
                                </div>
                            </div>

                            <div class="col-md-5 d-flex flex-wrap justify-content-md-end align-items-center gap-3">
                                <div class="text-md-end">
                                    <div class="text-muted" style="font-size: 0.72rem;">Total Biaya</div>
                                    <div class="fw-bold text-dark">Rp {{ number_format($sewa->total_biaya, 0, ',', '.') }}</div>
                                </div>
                                <a href="{{ route('pesanan.show', $sewa->kode_penyewaan) }}"
                                    class="btn btn-sm text-white fw-semibold px-3 py-2 rounded-2"
                                    style="background-color: #064e3b;">
                                    Detail &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card border-0 shadow-sm rounded-4 bg-white text-center py-5 px-4">
                    <i class="bi bi-clipboard-check text-muted" style="font-size: 3.5rem; opacity: 0.35;"></i>
                    <h5 class="fw-bold text-dark mt-3">Belum Ada Pesanan</h5>
                    <p class="text-muted small mb-4">Anda belum memiliki riwayat penyewaan peralatan camping.</p>
                    <div>
                        <a href="{{ route('katalog.products') }}" class="btn text-white px-4 py-2 fw-semibold rounded-2"
                            style="background-color: #064e3b;">
                            Mulai Sewa Peralatan
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection