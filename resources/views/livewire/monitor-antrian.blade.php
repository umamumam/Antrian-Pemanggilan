<div class="row g-4" wire:poll.3000ms="loadAntrian">
    <!-- 1. Kolom Utama Antrian Terakhir & Video (FULL WIDTH: col-12) -->
    <div class="col-12">
        <div class="row g-4">
            <!-- Antrian Terakhir Dipanggil (6 Kolom) -->
            <div class="col-lg-6">
                <div
                    class="p-4 bg-white shadow rounded-3 border-start border-5 border-primary h-100 d-flex flex-column justify-content-center align-items-center">
                    <h2 class="text-center text-secondary mb-4">ANTRIAN TERAKHIR</h2>
                    <div class="d-flex flex-column align-items-center justify-content-center">
                        @if ($antrianTerakhirDipanggil)
                        <p class="mb-2 text-primary fw-bold" style="font-size: 1.5rem;">
                            {{ strtoupper($antrianTerakhirDipanggil->jenis_layanan) }}
                        </p>
                        <h1 class="display-1 fw-bold text-danger animate__animated animate__pulse animate__infinite"
                            style="letter-spacing: 5px;">
                            {{ $antrianTerakhirDipanggil->no_antrian }}
                        </h1>
                        @php
                        $loketTujuan = $antrianTerakhirDipanggil->jenis_layanan == 'Umum' ? 'LOKET 1' :
                        ($antrianTerakhirDipanggil->jenis_layanan == 'BPJS' ? 'LOKET 2' : 'LOKET 3');
                        @endphp
                        <p class="mt-3 text-secondary lead text-center">
                            Silahkan Menuju <span class="fw-bold">{{ $loketTujuan }}</span>
                        </p>
                        @else
                        <h1 class="display-4 fw-bold text-muted">A000</h1>
                        <p class="mt-3 text-secondary lead">Belum ada antrian yang dipanggil hari ini.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Video/Informasi (6 Kolom) -->
            <div class="col-lg-6">
                <div class="bg-dark shadow rounded-3 h-100 overflow-hidden d-flex flex-column">
                    {{-- Placeholder untuk Iframe Video --}}
                    {{-- Pastikan autoplay dan mute agar bisa berjalan di banyak browser --}}
                    <div class="ratio ratio-16x9 flex-grow-1">
                        <iframe
                            src="https://www.youtube.com/embed/yNKvkPJl-tg?autoplay=1&mute=1&loop=1&playlist=yNKvkPJl-tg"
                            title="Video Berita atau Informasi Rumah Sakit" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>
                    <div class="text-white p-2 text-center" style="background-color: #dc3545;">
                        <small class="fw-bold">BREAKING NEWS | INFORMASI RUMAH SAKIT TERKINI</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Kolom Status Loket Pelayanan Hari Ini (4 Kolom - Hasil Tukar) -->
    {{-- <div class="col-lg-4">
        <div class="p-4 bg-white shadow rounded-3 h-100">
            <h4 class="text-center text-dark mb-4 border-bottom pb-2">STATUS LOKET</h4>

            <div class="row g-3 justify-content-center">
                @foreach ($antriansLoket as $loketName => $data)
                <div class="col-12">
                    <div class="card p-3 text-center shadow-sm rounded-4 border-2 h-100 d-flex flex-column justify-content-center"
                        style="background-color: rgba(248, 249, 250, 0.9);">
                        <p class="text-muted mb-1 fw-bold">{{ $loketName }}</p>
                        <h5 class="fw-bold text-dark mb-0">{{ $data['sedang_dipanggil'] }}</h5>
                        <small class="text-primary mt-1">Dipanggil</small>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div> --}}

    <!-- 3. Baris Antrian Menunggu Per Loket (12 Kolom - Hasil Tukar) -->
    <div class="col-12 mt-4">
        <h4 class="mb-3 text-secondary border-bottom pb-2">Daftar Antrian Menunggu</h4>
        <div class="row g-3">
            @foreach ($antriansLoket as $loketName => $data)
            <div class="col-md-4"> {{-- Memastikan antrian menyamping --}}
                <div
                    class="list-group-item d-flex justify-content-between align-items-center mb-0 p-3 rounded-3 shadow border-2 {{ $data['bg_color'] }}">
                    <div>
                        <div class="text-uppercase fw-bold" style="font-size: 1rem;">{{ $loketName }} ({{
                            $data['layanan'] }})</div>
                        <small class="text-muted">Sedang Dipanggil: <span class="fw-bold">{{ $data['sedang_dipanggil']
                                }}</span></small>
                    </div>
                    <div class="text-end">
                        <span class="d-block fw-bold text-danger" style="font-size: 2rem;">
                            {{ $data['total_menunggu'] }}
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
