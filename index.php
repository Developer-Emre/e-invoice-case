<?php
/**
 * index.php — Ana Sayfa
 *
 * Uygulamanın tek HTML dosyasıdır.
 * Tüm dinamik işlemler app.js tarafından yürütülür;
 * bu dosya yalnızca HTML iskeletini ve CDN bağlantılarını sağlar.
 */
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DestanFY — e-Fatura Yönetimi</title>

    <!-- Inter Font (Google Fonts CDN) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
    >

    <!-- Bootstrap 5 CSS (CDN) -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    >

    <!-- Bootstrap Icons (CDN) -->
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    >

    <!-- Proje tema stilleri -->
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<!-- =========================================================
     HEADER — Üst Çubuk
     Sticky, beyaz arka plan. Sol: logo + başlık. Sağ: mükellef bilgisi.
     Veriler sayfa yüklenince app.js → mukellefYukle() ile doldurulur.
     ========================================================= -->
<header class="dfy-header sticky-top">
    <div class="container-fluid px-4">
        <div class="d-flex align-items-center justify-content-between py-3">

            <!-- Sol: Marka + sayfa başlığı -->
            <div class="d-flex align-items-center gap-2">
                <span class="dfy-logo-text">DestanFY</span>
                <span class="dfy-header-divider">|</span>
                <span class="dfy-header-subtitle">
                    <i class="bi bi-file-earmark-text me-1"></i>e-Fatura Yönetimi
                </span>
            </div>

            <!-- Sağ: Mükellef avatarı + ad soyad + VKN -->
            <div class="d-flex align-items-center gap-2">
                <!-- Avatar: ismin baş harfi, app.js tarafından doldurulur -->
                <div class="dfy-avatar" id="mukellefAvatar">—</div>
                <div class="d-flex flex-column lh-sm">
                    <span class="dfy-mukellef-ad" id="mukellefAd">Yükleniyor...</span>
                    <span class="dfy-mukellef-vkn" id="mukellefVkn"></span>
                </div>
            </div>

        </div>
    </div>
</header>

<!-- =========================================================
     ANA İÇERİK
     ========================================================= -->
<main class="container-fluid px-4 py-4">

    <!-- -------------------------------------------------------
         ÖZET KARTLAR — 4 adet
         Veriler app.js → ozetYukle() ile doldurulur.
         ------------------------------------------------------- -->
    <div class="row g-3 mb-4">

        <!-- Toplam Satış -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dfy-card dfy-card-blue">
                <div class="dfy-card-icon">
                    <i class="bi bi-arrow-up-circle-fill"></i>
                </div>
                <div class="dfy-card-body">
                    <div class="dfy-card-label">Toplam Satış</div>
                    <div class="dfy-card-value" id="ozetTotalSatis">—</div>
                </div>
            </div>
        </div>

        <!-- Toplam Alış -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dfy-card dfy-card-amber">
                <div class="dfy-card-icon">
                    <i class="bi bi-arrow-down-circle-fill"></i>
                </div>
                <div class="dfy-card-body">
                    <div class="dfy-card-label">Toplam Alış</div>
                    <div class="dfy-card-value" id="ozetTotalAlis">—</div>
                </div>
            </div>
        </div>

        <!-- Net Durum -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dfy-card dfy-card-green">
                <div class="dfy-card-icon">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>
                <div class="dfy-card-body">
                    <div class="dfy-card-label">Net Durum</div>
                    <div class="dfy-card-value" id="ozetNet">—</div>
                </div>
            </div>
        </div>

        <!-- Hesaplanan KDV -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="dfy-card dfy-card-purple">
                <div class="dfy-card-icon">
                    <i class="bi bi-receipt-cutoff"></i>
                </div>
                <div class="dfy-card-body">
                    <div class="dfy-card-label">Hesaplanan KDV</div>
                    <div class="dfy-card-value" id="ozetKdv">—</div>
                </div>
            </div>
        </div>

    </div><!-- /özet kartlar -->

    <!-- -------------------------------------------------------
         FİLTRE BARI
         Tarih aralığı, durum seçimi, metin araması.
         "Filtrele" → filtreUygula() | "Temizle" → filtreTemizle()
         ------------------------------------------------------- -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-2 align-items-end">

                <!-- Başlangıç tarihi -->
                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                    <label for="filtreBaslangic" class="form-label dfy-filter-label">
                        <i class="bi bi-calendar-event me-1"></i>Başlangıç
                    </label>
                    <input
                        type="date"
                        id="filtreBaslangic"
                        class="form-control form-control-sm"
                    >
                </div>

                <!-- Bitiş tarihi -->
                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                    <label for="filtreBitis" class="form-label dfy-filter-label">
                        <i class="bi bi-calendar-check me-1"></i>Bitiş
                    </label>
                    <input
                        type="date"
                        id="filtreBitis"
                        class="form-control form-control-sm"
                    >
                </div>

                <!-- Durum seçimi -->
                <div class="col-12 col-sm-6 col-md-3 col-lg-2">
                    <label for="filtreDurum" class="form-label dfy-filter-label">
                        <i class="bi bi-funnel me-1"></i>Durum
                    </label>
                    <select id="filtreDurum" class="form-select form-select-sm">
                        <option value="">Tümü</option>
                        <option value="KABUL">Kabul</option>
                        <option value="BEKLEMEDE">Beklemede</option>
                        <option value="RED">Red</option>
                    </select>
                </div>

                <!-- Metin araması -->
                <div class="col-12 col-sm-6 col-md-3 col-lg-4">
                    <label for="filtreArama" class="form-label dfy-filter-label">
                        <i class="bi bi-search me-1"></i>Ara
                    </label>
                    <input
                        type="text"
                        id="filtreArama"
                        class="form-control form-control-sm"
                        placeholder="Fatura no, açıklama veya karşı taraf..."
                    >
                </div>

                <!-- Butonlar -->
                <div class="col-12 col-lg-2 d-flex gap-2">
                    <button
                        id="btnFiltrele"
                        class="btn btn-primary btn-sm flex-grow-1"
                    >
                        <i class="bi bi-search me-1"></i>Filtrele
                    </button>
                    <button
                        id="btnTemizle"
                        class="btn btn-outline-secondary btn-sm"
                        title="Filtreleri Temizle"
                    >
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

            </div>

            <!-- Tarih validasyon uyarısı (JS tarafından gösterilir/gizlenir) -->
            <div id="tarihUyari" class="alert alert-warning alert-sm mt-2 mb-0 py-2 d-none" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
                Başlangıç tarihi bitiş tarihinden büyük olamaz.
            </div>

        </div>
    </div><!-- /filtre barı -->

    <!-- -------------------------------------------------------
         TAB SİSTEMİ + FATURA TABLOSU
         ------------------------------------------------------- -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom px-0 pt-0 pb-0">

            <!-- Tab butonları -->
            <ul class="nav dfy-tabs px-3 pt-3" id="faturaTablari">
                <li class="nav-item">
                    <button
                        class="nav-link dfy-tab-btn active"
                        id="tabSatis"
                    >
                        <i class="bi bi-arrow-up-circle me-1"></i>Satış Faturaları
                    </button>
                </li>
                <li class="nav-item">
                    <button
                        class="nav-link dfy-tab-btn"
                        id="tabAlis"
                    >
                        <i class="bi bi-arrow-down-circle me-1"></i>Alış Faturaları
                    </button>
                </li>
            </ul>

        </div>

        <div class="card-body p-0">

            <!-- Yükleme spinner'ı (JS tarafından gösterilir/gizlenir) -->
            <div id="yukleniyor" class="text-center py-5 d-none">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Yükleniyor...</span>
                </div>
                <p class="mt-2 text-muted small">Faturalar yükleniyor...</p>
            </div>

            <!-- Boş durum mesajı (JS tarafından gösterilir/gizlenir) -->
            <div id="bosDurum" class="text-center py-5 d-none">
                <i class="bi bi-inbox display-4 text-muted"></i>
                <p class="mt-2 text-muted">Gösterilecek fatura bulunamadı.</p>
            </div>

            <!-- Fatura tablosu -->
            <div id="tabloWrapper" class="table-responsive">
                <table class="table dfy-table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Fatura No</th>
                            <th>Tarih</th>
                            <!-- Bu başlık aktif taba göre app.js tarafından değiştirilir -->
                            <th id="thKarsiTaraf">Alıcı</th>
                            <th>Açıklama</th>
                            <th>Senaryo</th>
                            <th>Kategori (Öneri)</th>
                            <th class="text-end">Matrah</th>
                            <th class="text-end">KDV</th>
                            <th class="text-end">Toplam</th>
                            <th class="text-center">Durum</th>
                        </tr>
                    </thead>
                    <!-- Satırlar app.js → tabloRender() tarafından doldurulur -->
                    <tbody id="faturaTabloBody"></tbody>
                </table>
            </div><!-- /table-responsive -->

        </div>
    </div><!-- /kart -->

</main>

<!-- =========================================================
     DETAY MODALI — Bootstrap Modal
     İçerik app.js → detayGoster() tarafından doldurulur.
     ========================================================= -->
<div
    class="modal fade"
    id="detayModal"
    tabindex="-1"
    aria-labelledby="detayModalBaslik"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <!-- Modal Başlık -->
            <div class="modal-header dfy-modal-header">
                <h5 class="modal-title" id="detayModalBaslik">
                    <i class="bi bi-file-earmark-text me-2"></i>Fatura Detayı
                </h5>
                <button
                    type="button"
                    class="btn-close btn-close-white"
                    data-bs-dismiss="modal"
                    aria-label="Kapat"
                ></button>
            </div>

            <!-- Modal Gövde -->
            <div class="modal-body p-4">

                <!-- ETTN -->
                <div class="mb-3">
                    <div class="dfy-modal-section-label">ETTN</div>
                    <code class="dfy-ettn" id="modalEttn">—</code>
                </div>

                <hr class="my-3">

                <!-- Fatura No / Tarih / Senaryo / Durum — 2x2 grid -->
                <div class="row g-3 mb-3">
                    <div class="col-6 col-md-3">
                        <div class="dfy-modal-section-label">Fatura No</div>
                        <div class="fw-semibold" id="modalFaturaNo">—</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="dfy-modal-section-label">Tarih</div>
                        <div id="modalTarih">—</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="dfy-modal-section-label">Senaryo</div>
                        <div id="modalSenaryo">—</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="dfy-modal-section-label">Durum</div>
                        <div id="modalDurum">—</div>
                    </div>
                </div>

                <!-- Karşı Taraf -->
                <div class="row g-3 mb-3">
                    <div class="col-12 col-md-6">
                        <!-- Başlık (Alıcı/Satıcı) app.js tarafından güncellenir -->
                        <div class="dfy-modal-section-label" id="modalKarsiTarafLabel">Karşı Taraf</div>
                        <div class="fw-semibold" id="modalKarsiTarafAd">—</div>
                    </div>
                    <div class="col-12 col-md-6">
                        <div class="dfy-modal-section-label">VKN / TCKN</div>
                        <div id="modalKarsiTarafVkn">—</div>
                    </div>
                </div>

                <!-- Açıklama -->
                <div class="mb-3">
                    <div class="dfy-modal-section-label">Açıklama</div>
                    <div id="modalAciklama">—</div>
                </div>

                <!-- AI Kategori Önerisi -->
                <div class="mb-3">
                    <div class="dfy-modal-section-label">
                        <i class="bi bi-stars me-1 text-warning"></i>Kategori Önerisi (AI)
                    </div>
                    <div id="modalKategori">—</div>
                </div>

                <hr class="my-3">

                <!-- Tutar Özeti -->
                <div class="dfy-tutar-ozet">
                    <div class="dfy-tutar-satir">
                        <span class="dfy-tutar-label">Matrah</span>
                        <span class="dfy-tutar-deger" id="modalMatrah">—</span>
                    </div>
                    <div class="dfy-tutar-satir">
                        <span class="dfy-tutar-label">KDV Tutarı</span>
                        <span class="dfy-tutar-deger" id="modalKdv">—</span>
                    </div>
                    <div class="dfy-tutar-satir dfy-tutar-toplam">
                        <span class="dfy-tutar-label">Genel Toplam</span>
                        <span class="dfy-tutar-deger" id="modalToplam">—</span>
                    </div>
                </div>

            </div><!-- /modal-body -->

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-outline-secondary btn-sm"
                    data-bs-dismiss="modal"
                >
                    <i class="bi bi-x me-1"></i>Kapat
                </button>
            </div>

        </div>
    </div>
</div><!-- /modal -->

<!-- Bootstrap 5 JS Bundle (Popper dahil) — CDN -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
></script>

<!-- Uygulama JS mantığı -->
<script src="app.js"></script>

</body>
</html>
