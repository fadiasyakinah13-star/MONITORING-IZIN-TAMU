@extends('layouts.guest')
@section('title', 'Beranda')

@section('content')
    <section class="school-hero">
        <div class="container hero-inner">
            <div class="hero-grid">
                <div class="hero-copy">
                    <div class="hero-kicker"><span class="hero-kicker-dot"></span> Portal kunjungan sekolah</div>
                    <h1>Tamu berkunjung,<br><span>sekolah lebih siap.</span></h1>
                    <p>Daftarkan kunjungan lebih awal, pantau status permohonan, dan bantu sekolah menyambut setiap tamu dengan lebih baik.</p>
                    <div class="hero-actions">
                        <a class="btn hero-primary" href="{{ route('pra-registrasi') }}">Mulai pra-registrasi <span aria-hidden="true">→</span></a>
                        <a class="btn hero-secondary" href="{{ route('cek-status') }}"><span aria-hidden="true">⌕</span> Cek status</a>
                    </div>
                    <div class="hero-assurance"><span class="assurance-check" aria-hidden="true">✓</span> Alur kunjungan yang jelas, dari pendaftaran sampai kedatangan</div>
                </div>

                <div class="hero-visual">
                    <div class="hero-photo-frame">
                        <img class="hero-photo" src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&amp;fit=crop&amp;w=1400&amp;q=85" alt="Suasana belajar di ruang kelas" fetchpriority="high">
                        <div class="hero-photo-caption">
                            <small>Lingkungan sekolah yang aman dan nyaman</small>
                            <strong>Selamat datang di sekolah</strong>
                        </div>
                    </div>
                    <div class="hero-floating-card">
                        <div class="floating-card-top">
                            <span class="floating-card-icon" aria-hidden="true">✓</span>
                            <span><strong>Proses lebih mudah</strong><small>Untuk tamu dan petugas</small></span>
                        </div>
                        <p>Siapkan data kunjungan sebelum tiba di sekolah.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="service-section" aria-label="Layanan utama">
        <div class="container">
            <div class="service-grid">
                <a class="service-card" href="{{ route('pra-registrasi') }}">
                    <span class="service-icon" aria-hidden="true">✎</span>
                    <span><strong>Pra-registrasi</strong><small>Isi data kunjungan sebelum datang.</small></span>
                </a>
                <a class="service-card" href="{{ route('cek-status') }}">
                    <span class="service-icon" aria-hidden="true">⌕</span>
                    <span><strong>Pantau status</strong><small>Cek perkembangan permohonan Anda.</small></span>
                </a>
                <a class="service-card" href="#alur">
                    <span class="service-icon" aria-hidden="true">◎</span>
                    <span><strong>Alur yang jelas</strong><small>Ketahui langkah sebelum berkunjung.</small></span>
                </a>
                <a class="service-card" href="{{ route('login') }}">
                    <span class="service-icon" aria-hidden="true">▣</span>
                    <span><strong>Portal petugas</strong><small>Kelola izin melalui halaman petugas.</small></span>
                </a>
            </div>
        </div>
    </section>

    <section class="content-section">
        <div class="container about-grid">
            <div class="about-photo-wrap">
                <img class="about-photo" src="https://images.unsplash.com/photo-1564981797816-1043664bf78d?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Perpustakaan dan ruang belajar" loading="lazy">
                <div class="about-photo-tag"><span aria-hidden="true">✦</span> Ruang belajar, ruang bertumbuh</div>
            </div>
            <div class="about-copy">
                <span class="section-kicker">LAYANAN KUNJUNGAN</span>
                <h2>Semua proses kunjungan <span>lebih jelas sejak awal.</span></h2>
                <p>Portal ini membantu tamu menyiapkan informasi kunjungan dan membantu petugas mencatat proses izin dengan tertib.</p>
                <div class="about-checklist">
                    <span><i aria-hidden="true">✓</i> Data kunjungan tercatat</span>
                    <span><i aria-hidden="true">✓</i> Status mudah diperiksa</span>
                    <span><i aria-hidden="true">✓</i> Izin ditangani petugas</span>
                    <span><i aria-hidden="true">✓</i> Alur ramah pengguna</span>
                </div>
                <a class="btn btn-primary" href="{{ route('pra-registrasi') }}">Mulai pra-registrasi <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="steps-section" id="alur">
        <div class="container">
            <div class="steps-heading">
                <div>
                    <span class="section-kicker">LANGKAH MUDAH</span>
                    <h2>Alur kunjungan</h2>
                </div>
                <p>Ikuti tiga langkah sederhana agar kedatangan Anda dapat dipersiapkan oleh pihak sekolah.</p>
            </div>
            <div class="steps-grid">
                <article class="step-card">
                    <span class="step-number">01</span>
                    <h3>Isi data kunjungan</h3>
                    <p>Masukkan identitas, tanggal, dan keperluan kunjungan melalui formulir pra-registrasi.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">02</span>
                    <h3>Pantau persetujuan</h3>
                    <p>Simpan kode kunjungan, lalu gunakan untuk memeriksa status permohonan Anda.</p>
                </article>
                <article class="step-card">
                    <span class="step-number">03</span>
                    <h3>Datang dan lapor</h3>
                    <p>Tunjukkan kode kunjungan kepada petugas saat tiba di sekolah.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="container">
        <div class="visit-cta">
            <div>
                <h2>Ada rencana berkunjung?</h2>
                <p>Mulai dengan mengisi formulir pra-registrasi.</p>
            </div>
            <a class="btn" href="{{ route('pra-registrasi') }}">Daftarkan kunjungan <span aria-hidden="true">→</span></a>
        </div>
    </section>
@endsection
