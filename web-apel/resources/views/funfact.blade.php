@extends('layouts.app')

@section('title', 'Fun Fact Apel — AppleVision')

@push('styles')
<style>
    .page-header {
        text-align: center;
        margin-bottom: 30px;
    }
    .page-header h1 {
        font-size: clamp(2rem, 3.8vw, 2.6rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 8px;
    }
    .page-header p {
        color: var(--muted);
        max-width: 560px;
        margin: 0 auto;
        font-size: 0.98rem;
    }

    .spotlight-card {
        background: linear-gradient(135deg, #ffffff 0%, #fff1f2 100%);
        border: 1px solid rgba(190, 18, 60, 0.14);
        border-radius: 22px;
        padding: 26px 30px;
        margin-bottom: 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        flex-wrap: wrap;
        box-shadow: var(--shadow);
    }
    .spotlight-label {
        font-size: 0.78rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--primary);
        margin-bottom: 6px;
    }
    .spotlight-text {
        font-size: 1.12rem;
        font-weight: 700;
        color: var(--text);
        max-width: 680px;
        line-height: 1.5;
    }

    .filter-bar {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 28px;
    }
    .filter-btn {
        background: #fff;
        border: 1px solid var(--border);
        color: var(--muted);
        padding: 8px 18px;
        border-radius: 999px;
        font-weight: 600;
        font-size: 0.88rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .filter-btn:hover {
        color: var(--text);
        border-color: rgba(24, 24, 27, 0.2);
    }
    .filter-btn.active {
        background: var(--text);
        color: #fff;
        border-color: var(--text);
    }

    .facts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    .fact-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 22px;
        padding: 26px;
        box-shadow: var(--shadow-sm);
        transition: transform 0.22s ease, box-shadow 0.22s ease;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .fact-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow);
    }
    .fact-card.hidden {
        display: none;
    }
    .fact-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 2px;
    }
    .fact-num {
        font-family: 'Outfit', sans-serif;
        font-size: 1.15rem;
        font-weight: 800;
        color: var(--primary);
        background: var(--primary-soft);
        padding: 4px 10px;
        border-radius: 10px;
    }
    .fact-tag {
        font-size: 0.75rem;
        font-weight: 700;
        padding: 4px 11px;
        border-radius: 999px;
        background: #f4f4f5;
        color: var(--muted);
    }
    .fact-card h3 {
        font-size: 1.08rem;
        font-weight: 700;
    }
    .fact-card p {
        color: var(--muted);
        font-size: 0.92rem;
    }
</style>
@endpush

@section('content')
    <div class="page-header">
        <h1>Fun Fact Tentang Apel</h1>
        <p>Kumpulan fakta menarik seputar sains, nutrisi, dan sejarah di balik buah apel.</p>
    </div>

    <div class="spotlight-card">
        <div>
            <div class="spotlight-label">Tahukah Anda?</div>
            <div class="spotlight-text" id="spotlightText">
                Sekitar 25% volume buah apel terdiri dari udara, itulah sebabnya apel selalu mengapung saat dimasukkan ke dalam air!
            </div>
        </div>
        <button type="button" class="btn btn-primary" id="randomFactBtn">Fakta Acak</button>
    </div>

    <div class="filter-bar">
        <button type="button" class="filter-btn active" data-filter="all">Semua</button>
        <button type="button" class="filter-btn" data-filter="sains">Sains &amp; Unik</button>
        <button type="button" class="filter-btn" data-filter="nutrisi">Nutrisi</button>
        <button type="button" class="filter-btn" data-filter="sejarah">Sejarah &amp; Varietas</button>
    </div>

    <div class="facts-grid" id="factsGrid">
        <article class="fact-card" data-category="sains">
            <div class="fact-top">
                <span class="fact-num">01</span>
                <span class="fact-tag">Sains &amp; Unik</span>
            </div>
            <h3>Apel Bisa Mengapung di Air</h3>
            <p>Sekitar 25% dari volume buah apel adalah udara. Karena massa jenisnya lebih ringan dari air, apel selalu mengapung.</p>
        </article>

        <article class="fact-card" data-category="sains">
            <div class="fact-top">
                <span class="fact-num">02</span>
                <span class="fact-tag">Sains &amp; Unik</span>
            </div>
            <h3>Satu Keluarga dengan Mawar</h3>
            <p>Pohon apel termasuk dalam famili <em>Rosaceae</em>—keluarga botani yang sama dengan bunga mawar, pir, dan stroberi.</p>
        </article>

        <article class="fact-card" data-category="nutrisi">
            <div class="fact-top">
                <span class="fact-num">03</span>
                <span class="fact-tag">Nutrisi</span>
            </div>
            <h3>Antioksidan Terpusat di Kulit</h3>
            <p>Kulit apel mengandung quercetin dan serat paling tinggi. Mengupas kulitnya dapat menghilangkan lebih dari separuh antioksidannya.</p>
        </article>

        <article class="fact-card" data-category="sejarah">
            <div class="fact-top">
                <span class="fact-num">04</span>
                <span class="fact-tag">Sejarah &amp; Varietas</span>
            </div>
            <h3>Lebih dari 7.500 Varietas</h3>
            <p>Terdapat lebih dari 7.500 varietas apel di seluruh dunia. Mencicipi satu jenis setiap hari membutuhkan lebih dari 20 tahun.</p>
        </article>

        <article class="fact-card" data-category="sains">
            <div class="fact-top">
                <span class="fact-num">05</span>
                <span class="fact-tag">Sains &amp; Unik</span>
            </div>
            <h3>Gas Etilen Memicu Pembusukan</h3>
            <p>Apel melepaskan gas etilen secara alami. Satu apel busuk memproduksi etilen lebih banyak sehingga mempercepat pembusukan apel di dekatnya.</p>
        </article>

        <article class="fact-card" data-category="nutrisi">
            <div class="fact-top">
                <span class="fact-num">06</span>
                <span class="fact-tag">Nutrisi</span>
            </div>
            <h3>Bebas Lemak &amp; Kaya Serat</h3>
            <p>Satu buah apel ukuran sedang (~180g) mengandung sekitar 95 kalori, 0 gram lemak, dan sekitar 4 gram serat pangan.</p>
        </article>
    </div>

    <div style="text-align: center;">
        <a href="{{ route('deteksi') }}" class="btn btn-primary">Cek Kualitas Apel Sekarang →</a>
    </div>
@endsection

@push('scripts')
<script>
    const quickFacts = [
        'Sekitar 25% volume buah apel terdiri dari udara, itulah sebabnya apel selalu mengapung saat dimasukkan ke dalam air!',
        'Satu apel busuk melepaskan gas etilen lebih banyak, sehingga dapat mempercepat pematangan dan pembusukan buah di sekitarnya.',
        'Cabang ilmu botani yang mempelajari tentang budidaya buah apel disebut Pomologi (Pomology).',
        'Lebih dari 7.500 varietas apel tumbuh di seluruh dunia dengan warna merah, hijau, kuning, hingga keunguan.',
        'Pohon apel umumnya mulai menghasilkan buah pertamanya sekitar 4 sampai 5 tahun setelah ditanam.'
    ];

    const spotlightText = document.getElementById('spotlightText');
    const randomFactBtn = document.getElementById('randomFactBtn');
    let lastIndex = 0;

    if (randomFactBtn && spotlightText) {
        randomFactBtn.addEventListener('click', () => {
            let nextIndex;
            do {
                nextIndex = Math.floor(Math.random() * quickFacts.length);
            } while (nextIndex === lastIndex && quickFacts.length > 1);
            lastIndex = nextIndex;
            spotlightText.textContent = quickFacts[nextIndex];
        });
    }

    const filterBtns = document.querySelectorAll('.filter-btn');
    const factCards = document.querySelectorAll('.fact-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            const filter = btn.dataset.filter;
            factCards.forEach(card => {
                if (filter === 'all' || card.dataset.category === filter) {
                    card.classList.remove('hidden');
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    });
</script>
@endpush
