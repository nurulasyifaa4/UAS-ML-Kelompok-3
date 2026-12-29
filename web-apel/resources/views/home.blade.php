@extends('layouts.app')

@section('title', 'Home — AppleVision')

@push('styles')
<style>
    .hero {
        display: grid;
        grid-template-columns: 1.15fr 0.85fr;
        gap: 36px;
        align-items: center;
        margin-bottom: 52px;
    }
    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid var(--border);
        color: var(--primary);
        padding: 7px 14px;
        border-radius: 999px;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        margin-bottom: 18px;
        box-shadow: var(--shadow-sm);
    }
    .hero h1 {
        font-size: clamp(2.2rem, 4.4vw, 3.15rem);
        line-height: 1.15;
        font-weight: 800;
        letter-spacing: -0.03em;
        margin-bottom: 18px;
        color: var(--text);
    }
    .hero h1 span {
        background: linear-gradient(135deg, #be123c, #15803d);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .hero p {
        color: var(--muted);
        font-size: 1.04rem;
        margin-bottom: 28px;
        max-width: 520px;
    }
    .hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .hero-visual {
        background: linear-gradient(150deg, #ffffff 0%, #fff1f2 100%);
        border: 1px solid var(--border);
        border-radius: 28px;
        padding: 26px;
        box-shadow: var(--shadow);
        animation: floatGentle 5.5s ease-in-out infinite;
    }
    @keyframes floatGentle {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-7px); }
    }
    .visual-inner {
        background: rgba(255, 255, 255, 0.88);
        border: 1.5px dashed rgba(190, 18, 60, 0.22);
        border-radius: 20px;
        padding: 30px 22px;
        text-align: center;
    }
    .visual-icon {
        font-size: 4rem;
        line-height: 1;
        margin-bottom: 14px;
        display: inline-block;
        transition: transform 0.3s ease;
    }
    .hero-visual:hover .visual-icon {
        transform: scale(1.1) rotate(-5deg);
    }
    .visual-title {
        font-weight: 700;
        font-size: 1.05rem;
        margin-bottom: 4px;
    }
    .visual-sub {
        font-size: 0.86rem;
        color: var(--muted);
        margin-bottom: 18px;
    }
    .status-pills {
        display: flex;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .mini-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 0.82rem;
        font-weight: 700;
    }
    .mini-pill.fresh { background: var(--fresh-soft); color: var(--fresh); border: 1px solid #bbf7d0; }
    .mini-pill.rotten { background: var(--primary-soft); color: var(--primary); border: 1px solid #fecdd3; }

    .section-head {
        text-align: center;
        margin-bottom: 28px;
    }
    .section-head h2 {
        font-size: 1.85rem;
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .section-head p {
        color: var(--muted);
        font-size: 0.96rem;
    }

    .features-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 42px;
    }
    .feature-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 22px;
        padding: 26px;
        box-shadow: var(--shadow-sm);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
    }
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow);
    }
    .feature-num {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        margin-bottom: 14px;
    }
    .bg-rose { background: var(--primary-soft); color: var(--primary); }
    .bg-amber { background: var(--amber-soft); color: var(--amber); }
    .bg-green { background: var(--fresh-soft); color: var(--fresh); }
    .feature-card h3 {
        font-size: 1.08rem;
        font-weight: 700;
        margin-bottom: 8px;
    }
    .feature-card p {
        color: var(--muted);
        font-size: 0.92rem;
    }

    .cta-banner {
        background: linear-gradient(135deg, #ffffff, #fff1f2);
        border: 1px solid var(--border);
        border-radius: 24px;
        padding: 30px 34px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
        box-shadow: var(--shadow-sm);
    }
    .cta-banner h3 {
        font-size: 1.4rem;
        font-weight: 800;
        margin-bottom: 4px;
    }
    .cta-banner p {
        color: var(--muted);
        font-size: 0.94rem;
    }

    @media (max-width: 840px) {
        .hero { grid-template-columns: 1fr; }
        .features-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
    <section class="hero">
        <div>
            <div class="eyebrow">Computer Vision • YOLOv8</div>
            <h1>Cek Kualitas Apel, <span>Segar atau Busuk?</span></h1>
            <p>
                Unggah foto buah apel untuk memeriksa apakah ada bagian yang rusak atau busuk secara otomatis—lengkap dengan penjelasan yang mudah dipahami.
            </p>
            <div class="hero-actions">
                <a href="{{ route('deteksi') }}" class="btn btn-primary">Mulai Deteksi</a>
                <a href="{{ route('funfact') }}" class="btn btn-secondary">Baca Fun Fact Apel</a>
            </div>
        </div>

        <div class="hero-visual">
            <div class="visual-inner">
                <div class="visual-icon">
                    <svg width="52" height="52" viewBox="0 0 24 24" fill="none" stroke="#be123c" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20.94c1.5 0 2.75 1.06 4 1.06 3 0 6-8 6-12.22A4.91 4.91 0 0 0 17 5c-2.22 0-4 1.44-5 2-1-.56-2.78-2-5-2a4.9 4.9 0 0 0-5 4.78C2 14 5 22 8 22c1.25 0 2.5-1.06 4-1.06Z"/>
                        <path d="M10 2c1 .5 2 2 2 5"/>
                    </svg>
                </div>
                <div class="visual-title">Analisis Visual Otomatis</div>
                <div class="visual-sub">
                    Mendukung JPG, PNG, dan WEBP dengan pengaturan ketelitian yang fleksibel.
                </div>
                <div class="status-pills">
                    <span class="mini-pill fresh">● Apel Segar</span>
                    <span class="mini-pill rotten">● Apel Busuk</span>
                </div>
            </div>
        </div>
    </section>

    <section>
        <div class="section-head">
            <h2>Cara Kerja Sistem</h2>
            <p>Tiga langkah mudah dari unggah foto sampai hasil analisis keluar</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <span class="feature-num bg-rose">Langkah 01</span>
                <h3>Unggah Foto Apel</h3>
                <p>Pilih atau seret gambar apel dari perangkat Anda. Pratinjau gambar langsung tampil sebelum dicek.</p>
            </div>
            <div class="feature-card">
                <span class="feature-num bg-amber">Langkah 02</span>
                <h3>Pemindaian AI</h3>
                <p>Model YOLOv8 memeriksa permukaan buah apel untuk mencari bercak, memar, atau tanda kebusukan.</p>
            </div>
            <div class="feature-card">
                <span class="feature-num bg-green">Langkah 03</span>
                <h3>Hasil Mudah Dipahami</h3>
                <p>Dapatkan kesimpulan jelas apakah apel tampak segar atau terindikasi busuk beserta kotak penandanya.</p>
            </div>
        </div>
    </section>

    <section class="cta-banner">
        <div>
            <h3>Siap mengecek buah apel Anda?</h3>
            <p>Langsung coba pendeteksi AI atau baca dulu fakta unik seputar buah apel.</p>
        </div>
        <div class="hero-actions">
            <a href="{{ route('deteksi') }}" class="btn btn-primary">Buka Pendeteksi →</a>
        </div>
    </section>
@endsection
