@extends('layouts.app')

@section('title', 'Deteksi Apel — AppleVision')

@push('styles')
<style>
    .detect-header {
        text-align: center;
        margin-bottom: 28px;
    }
    .detect-header h1 {
        font-size: clamp(2rem, 3.8vw, 2.55rem);
        font-weight: 800;
        letter-spacing: -0.02em;
        margin-bottom: 6px;
    }
    .detect-header p {
        color: var(--muted);
        font-size: 0.98rem;
    }

    .alert-error {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #991b1b;
        padding: 12px 16px;
        border-radius: 14px;
        margin-bottom: 20px;
        font-size: 0.92rem;
    }
    .alert-error ul { margin-left: 18px; }

    .upload-area {
        display: block;
        border: 2px dashed rgba(190, 18, 60, 0.25);
        border-radius: 20px;
        padding: 38px 20px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s ease, background 0.2s ease, transform 0.2s ease;
        background: rgba(250, 248, 245, 0.75);
    }
    .upload-area:hover, .upload-area.dragover {
        border-color: var(--primary);
        background: rgba(255, 241, 242, 0.65);
        transform: scale(1.005);
    }
    .upload-area input[type="file"] { display: none; }
    .upload-icon-wrap {
        width: 54px;
        height: 54px;
        margin: 0 auto 12px;
        border-radius: 16px;
        background: #fff;
        border: 1px solid var(--border);
        color: var(--primary);
        display: grid;
        place-items: center;
        box-shadow: var(--shadow-sm);
    }
    .upload-title { font-weight: 700; font-size: 1.04rem; margin-bottom: 4px; }
    .upload-hint { font-size: 0.85rem; color: var(--muted); }

    .preview-box {
        display: none;
        margin-top: 20px;
        text-align: center;
    }
    .preview-box img {
        max-width: 100%;
        max-height: 300px;
        border-radius: 16px;
        border: 1px solid var(--border);
        box-shadow: var(--shadow-sm);
    }
    .preview-filename {
        margin-top: 8px;
        font-size: 0.85rem;
        color: var(--muted);
    }

    .slider-box {
        margin-top: 22px;
        padding: 14px 18px;
        background: #fafaf9;
        border: 1px solid var(--border);
        border-radius: 16px;
        text-align: center;
    }
    .slider-row {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
        font-size: 0.92rem;
        font-weight: 600;
        color: var(--text);
    }
    .slider-row input[type="range"] {
        width: 200px;
        accent-color: var(--primary);
        cursor: pointer;
    }
    .slider-help {
        font-size: 0.82rem;
        color: var(--muted);
        margin-top: 4px;
    }
    .actions {
        margin-top: 22px;
        display: flex;
        justify-content: center;
    }
    .btn:disabled { opacity: 0.65; cursor: not-allowed; }

    .result-card {
        margin-top: 26px;
        animation: fadeSlideUp 0.35s ease;
    }
    @keyframes fadeSlideUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .verdict-banner {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 18px 20px;
        border-radius: 18px;
        margin-bottom: 22px;
    }
    .verdict-banner.fresh {
        background: var(--fresh-soft);
        border: 1px solid #bbf7d0;
        color: #14532d;
    }
    .verdict-banner.rotten {
        background: var(--primary-soft);
        border: 1px solid #fecdd3;
        color: #881337;
    }
    .verdict-banner.mixed {
        background: var(--amber-soft);
        border: 1px solid #fde68a;
        color: #92400e;
    }
    .verdict-dot {
        width: 14px;
        height: 14px;
        border-radius: 999px;
        margin-top: 6px;
        flex-shrink: 0;
    }
    .verdict-banner.fresh .verdict-dot { background: #15803d; }
    .verdict-banner.rotten .verdict-dot { background: #be123c; }
    .verdict-banner.mixed .verdict-dot { background: #d97706; }
    .verdict-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1.35rem;
        font-weight: 800;
        margin-bottom: 2px;
    }
    .verdict-desc {
        font-size: 0.92rem;
        opacity: 0.9;
    }

    .result-grid {
        display: grid;
        grid-template-columns: 1.3fr 1fr;
        gap: 24px;
        align-items: start;
    }
    @media (max-width: 768px) {
        .result-grid { grid-template-columns: 1fr; }
    }
    .result-image img {
        width: 100%;
        border-radius: 16px;
        border: 1px solid var(--border);
        display: block;
    }
    .detection-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .detection-item {
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 14px 16px;
        background: #fafaf9;
    }
    .detection-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 700;
        font-size: 0.96rem;
        margin-bottom: 4px;
    }
    .detection-sub {
        font-size: 0.84rem;
        color: var(--muted);
        margin-bottom: 8px;
    }
    .bar-bg {
        height: 8px;
        background: #e4e4e7;
        border-radius: 999px;
        overflow: hidden;
    }
    .bar-fill {
        height: 100%;
        background: var(--primary);
        border-radius: 999px;
    }
    .info-note {
        margin-top: 14px;
        padding: 12px 14px;
        border-radius: 12px;
        background: #f4f4f5;
        font-size: 0.83rem;
        color: var(--muted);
    }
    .empty-state {
        color: var(--muted);
        font-size: 0.94rem;
        line-height: 1.6;
    }
</style>
@endpush

@section('content')
    <div class="detect-header">
        <h1>Deteksi Kualitas Apel</h1>
        <p>Unggah foto buah apel untuk mengetahui apakah apel masih segar atau terindikasi busuk</p>
    </div>

    <div class="card">
        @if ($errors->any())
            <div class="alert-error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="detectForm" action="{{ route('detect') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <label class="upload-area" id="dropZone" for="imageInput">
                <div class="upload-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                        <polyline points="17 8 12 3 7 8"/>
                        <line x1="12" y1="3" x2="12" y2="15"/>
                    </svg>
                </div>
                <div class="upload-title">Klik untuk memilih gambar atau seret ke sini</div>
                <div class="upload-hint">Mendukung format JPG, JPEG, PNG, dan WEBP (Maks. 10 MB)</div>
                <input type="file" id="imageInput" name="image" accept="image/jpeg,image/png,image/webp" required>
            </label>

            <div class="preview-box" id="previewBox">
                <img id="previewImg" src="" alt="Preview Gambar">
                <div class="preview-filename" id="previewName"></div>
            </div>

            <div class="slider-box">
                <div class="slider-row">
                    <label for="confRange">Tingkat Ketelitian AI:</label>
                    <input type="range" id="confRange" name="conf" min="10" max="90" step="5" value="{{ $confPercent ?? 45 }}">
                    <strong id="confValue">{{ $confPercent ?? 45 }}%</strong>
                </div>
                <div class="slider-help">Semakin tinggi nilainya, AI hanya menampilkan tanda busuk yang benar-benar jelas terlihat.</div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary" id="submitBtn">Periksa Apel Sekarang</button>
            </div>
        </form>
    </div>

    @isset($result)
        @php
            $detections = $result['detections'] ?? [];
            $totalDetected = count($detections);
            $rottenCount = 0;
            $freshCount = 0;
            foreach ($detections as $d) {
                $lbl = strtolower($d['label'] ?? '');
                if (str_contains($lbl, 'busuk') || str_contains($lbl, 'damaged') || str_contains($lbl, 'rotten')) {
                    $rottenCount++;
                } else {
                    $freshCount++;
                }
            }
            $bannerClass = ($rottenCount > 0 && $freshCount > 0)
                ? 'mixed'
                : ($rottenCount > 0 ? 'rotten' : 'fresh');
        @endphp
        <div class="card result-card">
            <div class="verdict-banner {{ $bannerClass }}">
                <div class="verdict-dot"></div>
                <div>
                    @if ($rottenCount > 0 && $freshCount > 0)
                        <div class="verdict-title">Terdeteksi Apel Segar &amp; Apel Busuk</div>
                        <div class="verdict-desc">
                            AI menemukan <strong>{{ $freshCount }} apel segar</strong> dan <strong>{{ $rottenCount }} area apel busuk/rusak</strong> pada gambar ini (ditandai dengan kotak pada gambar).
                        </div>
                    @elseif ($rottenCount > 0)
                        <div class="verdict-title">Apel Terindikasi Busuk / Rusak</div>
                        <div class="verdict-desc">
                            AI menemukan <strong>{{ $rottenCount }} area</strong> yang tampak busuk, memar, atau berjamur pada gambar ini (ditandai dengan kotak pada gambar).
                        </div>
                    @elseif ($freshCount > 0)
                        <div class="verdict-title">Apel Tampak Segar</div>
                        <div class="verdict-desc">
                            AI mendeteksi <strong>{{ $freshCount }} apel segar</strong> dan tidak menemukan tanda-tanda kebusukan pada gambar ini.
                        </div>
                    @else
                        <div class="verdict-title">Tidak Ada Objek Terdeteksi</div>
                        <div class="verdict-desc">
                            Tidak ditemukan apel atau tanda kebusukan pada tingkat ketelitian {{ $confPercent ?? 45 }}%.
                        </div>
                    @endif
                </div>
            </div>

            <div class="result-grid">
                <div class="result-image">
                    @if (!empty($result['image_base64']))
                        <img src="{{ $result['image_base64'] }}" alt="Hasil Deteksi Apel">
                    @endif
                </div>

                <div>
                    <h3 style="margin-bottom: 12px; font-size: 1.08rem;">Rincian Hasil Analisis</h3>
                    @if ($totalDetected > 0)
                        <div class="detection-list">
                            @foreach ($detections as $index => $item)
                                @php
                                    $score = $item['confidence'];
                                    $level = $score >= 80 ? 'Sangat Yakin' : ($score >= 60 ? 'Yakin' : 'Cukup Yakin');
                                    $lblLower = strtolower($item['label'] ?? '');
                                    $itemIsRotten = str_contains($lblLower, 'busuk') || str_contains($lblLower, 'damaged') || str_contains($lblLower, 'rotten');
                                @endphp
                                <div class="detection-item">
                                    <div class="detection-header">
                                        <span>Area #{{ $index + 1 }}: {{ ucfirst($item['label']) }}</span>
                                        <span>{{ $score }}%</span>
                                    </div>
                                    <div class="detection-sub">Tingkat keyakinan AI: <strong>{{ $level }}</strong></div>
                                    <div class="bar-bg">
                                        <div class="bar-fill" style="width: {{ min(100, max(0, $score)) }}%; background: {{ $itemIsRotten ? '#be123c' : '#15803d' }};"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="info-note">
                            <strong>Cara baca:</strong> Persentase di atas menunjukkan seberapa yakin AI terhadap kondisi apel di dalam kotak (<em>Apel Segar</em> atau <em>Apel Busuk</em>), bukan persentase luas kebusukan buahnya.
                        </div>
                    @else
                        <p class="empty-state">
                            Tidak ada objek yang terdeteksi pada tingkat ketelitian <strong>{{ $confPercent ?? 45 }}%</strong>.<br><br>
                            Coba turunkan slider <em>Tingkat Ketelitian AI</em> lalu periksa ulang jika ada apel yang terlewat.
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @endisset
@endsection

@push('scripts')
<script>
    const imageInput = document.getElementById('imageInput');
    const dropZone = document.getElementById('dropZone');
    const previewBox = document.getElementById('previewBox');
    const previewImg = document.getElementById('previewImg');
    const previewName = document.getElementById('previewName');
    const detectForm = document.getElementById('detectForm');
    const submitBtn = document.getElementById('submitBtn');
    const confRange = document.getElementById('confRange');
    const confValue = document.getElementById('confValue');

    if (confRange && confValue) {
        confRange.addEventListener('input', () => {
            confValue.textContent = confRange.value + '%';
        });
    }

    function showPreview(file) {
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImg.src = e.target.result;
            previewName.textContent = file.name;
            previewBox.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    imageInput.addEventListener('change', (e) => {
        showPreview(e.target.files[0]);
    });

    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });

    dropZone.addEventListener('dragleave', () => {
        dropZone.classList.remove('dragover');
    });

    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
        if (e.dataTransfer.files.length > 0) {
            imageInput.files = e.dataTransfer.files;
            showPreview(e.dataTransfer.files[0]);
        }
    });

    detectForm.addEventListener('submit', () => {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sedang memeriksa...';
    });
</script>
@endpush
