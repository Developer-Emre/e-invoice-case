/**
 * app.js — e-Fatura Yönetimi Uygulama Mantığı
 *
 * Sorumluluklar:
 *  - api.php endpoint'lerinden veri çekme (fetch)
 *  - Header, özet kartlar, tablo ve modal render etme
 *  - Tab geçişi, filtre uygulama/temizleme
 *  - Mock AI kategori önerisi
 *  - Tarih validasyonu (frontend tarafı)
 *
 * Bağımlılık: Bootstrap 5 (modal için), index.php'deki id'ler
 */

'use strict';

(function () {

// ===========================================================================
// SABİTLER
// ===========================================================================

/** API endpoint dosya yolu */
const API_URL = 'api.php';

/** Fatura durum sabitleri */
const DURUM = Object.freeze({
    KABUL:     'KABUL',
    BEKLEMEDE: 'BEKLEMEDE',
    RED:       'RED',
});

/** Fatura senaryo sabitleri */
const SENARYO = Object.freeze({
    TEMEL:  'TEMELFATURA',
    TICARI: 'TICARIIFATURA',
});

/** Aktif tab'ı tutan değişken (satis | alis) */
let aktifTab = 'satis';

/** Önceki fetch isteğini iptal etmek için AbortController referansı */
let fetchController = null;

/** Event delegation için render edilen mevcut fatura listesi */
let mevcutFaturalar = [];

/** Bootstrap Modal instance — tek seferinde oluşturulur */
let detayModalInstance = null;

// ===========================================================================
// YARDIMCI FONKSİYONLAR
// ===========================================================================

/**
 * Sayıyı Türk Lirası formatında döndürür.
 * Örnek: 12000 → "₺12.000,00"
 *
 * @param {number} sayi - Formatlanacak sayı
 * @returns {string} - Biçimlendirilmiş para tutarı
 */
function tlFormat(sayi) {
    return new Intl.NumberFormat('tr-TR', {
        style:                 'currency',
        currency:              'TRY',
        minimumFractionDigits: 2,
    }).format(sayi);
}

/**
 * YYYY-MM-DD formatındaki tarihi okunabilir Türkçe formata çevirir.
 * Örnek: "2024-01-15" → "15 Ocak 2024"
 *
 * @param {string} tarihStr - ISO tarih string'i (YYYY-MM-DD)
 * @returns {string} - Türkçe uzun tarih
 */
function tarihFormat(tarihStr) {
    if (!tarihStr) return '—';
    const [yil, ay, gun] = tarihStr.split('-').map(Number);
    // Date nesnesinde ay 0'dan başlar; UTC kullanarak saat dilimi kaymasını önle
    const tarih = new Date(Date.UTC(yil, ay - 1, gun));
    return tarih.toLocaleDateString('tr-TR', {
        day:   'numeric',
        month: 'long',
        year:  'numeric',
        timeZone: 'UTC',
    });
}

/**
 * Durum değerine göre Bootstrap badge HTML string'i oluşturur.
 *
 * @param {string} durum - KABUL | BEKLEMEDE | RED
 * @returns {string} - HTML badge string'i
 */
function durumBadge(durum) {
    const map = {
        [DURUM.KABUL]:     { cls: 'dfy-badge-kabul',     ikon: 'bi-check-circle-fill', etiket: 'Kabul'     },
        [DURUM.BEKLEMEDE]: { cls: 'dfy-badge-beklemede', ikon: 'bi-hourglass-split',   etiket: 'Beklemede' },
        [DURUM.RED]:       { cls: 'dfy-badge-red',       ikon: 'bi-x-circle-fill',     etiket: 'Red'       },
    };
    const { cls, ikon, etiket } = map[durum] ?? { cls: 'bg-secondary', ikon: 'bi-question', etiket: durum };
    return `<span class="dfy-badge ${cls}"><i class="bi ${ikon} me-1"></i>${etiket}</span>`;
}

/**
 * Senaryo değerine göre etiket HTML string'i döndürür.
 *
 * @param {string} senaryo - TEMELFATURA | TICARIIFATURA
 * @returns {string} - HTML etiket string'i
 */
function senaryoTag(senaryo) {
    const map = {
        [SENARYO.TEMEL]:  { cls: 'dfy-tag-temel',  etiket: 'Temel'   },
        [SENARYO.TICARI]: { cls: 'dfy-tag-ticari', etiket: 'Ticari'  },
    };
    const { cls, etiket } = map[senaryo] ?? { cls: 'bg-secondary text-white', etiket: senaryo };
    return `<span class="dfy-tag ${cls}">${etiket}</span>`;
}

/**
 * Yükleme spinner'ını gösterir veya gizler.
 * Spinner gösterildiğinde tablo ve boş durum alanları gizlenir.
 *
 * @param {boolean} goster - true: göster, false: gizle
 */
function yukleniyor(goster) {
    document.getElementById('yukleniyor').classList.toggle('d-none', !goster);
    document.getElementById('tabloWrapper').classList.toggle('d-none', goster);
    document.getElementById('bosDurum').classList.add('d-none');
}

/**
 * Fonksiyonun sık tetiklenmesini önlemek için geciktirir (debounce).
 * Kullanım: const aramaDebounce = debounce(filtreUygula, 400)
 *
 * @param {Function} fn - Geciktirilecek fonksiyon
 * @param {number}   ms - Bekleme süresi (ms)
 * @returns {Function}  - Debounce edilmiş fonksiyon
 */
function debounce(fn, ms) {
    let timer;
    return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), ms);
    };
}

// ===========================================================================
// MOCK AI KATEGORİ ÖNERİSİ
// ===========================================================================

/**
 * Fatura açıklaması ve karşı taraf unvanına göre kural tabanlı
 * kategori önerisi üretir. (Gerçek uygulamada LLM/ML modeli kullanılır.)
 *
 * Eşleşme sırası önemlidir — ilk eşleşen kural döner.
 *
 * @param {string} aciklama - Fatura açıklama metni
 * @param {string} [unvan]  - Alıcı veya satıcı unvanı (opsiyonel)
 * @returns {string} - Önerilen kategori adı
 */
function kategoriOner(aciklama, unvan = '') {
    const metin = `${aciklama} ${unvan}`.toLowerCase();

    /** Kural tablosu: [anahtar kelimeler, kategori adı] */
    const KURALLAR = [
        [['kargo', 'teslimat', 'taşımacılık', 'lojistik'],         'Kargo & Lojistik'    ],
        [['danışmanlık', 'danismanlik', 'müşavirlik'],             'Danışmanlık'         ],
        [['yazılım', 'yazilim', 'geliştirme', 'gelistirme'],       'Yazılım Geliştirme'  ],
        [['kırtasiye', 'kirtasiye', 'ofis malzeme'],               'Ofis Gideri'         ],
        [['reklam', 'pazarlama', 'medya'],                         'Reklam & Pazarlama'  ],
        [['sunucu', 'altyapı', 'altyapi', 'bulut', 'cloud'],       'BT Altyapısı'        ],
        [['kira', 'kiralama', 'gayrimenkul'],                      'Kira'                ],
        [['muhasebe', 'mali', 'finans'],                           'Muhasebe & Finans'   ],
        [['bakım', 'bakim', 'destek', 'servis', 'maintenance'],    'Bakım & Destek'      ],
        [['ürün', 'urun', 'malzeme', 'satış', 'satis'],            'Ürün / Malzeme'      ],
        [['hizmet'],                                               'Hizmet'              ],
    ];

    for (const [anahtarlar, kategori] of KURALLAR) {
        if (anahtarlar.some((k) => metin.includes(k))) {
            return kategori;
        }
    }

    return 'Diğer';
}

// ===========================================================================
// VERİ ÇEKME FONKSİYONLARI
// ===========================================================================

/**
 * Mükellef bilgilerini API'den çeker ve header alanlarını doldurur.
 * Hata durumunda konsola yazar; sayfa kullanılabilir kalmaya devam eder.
 *
 * @returns {Promise<void>}
 */
async function mukellefYukle() {
    try {
        const res  = await fetch(`${API_URL}?tip=mukellef`);
        const json = await res.json();

        if (!json.basarili) throw new Error(json.mesaj);

        const m = json.veri;

        // Avatar: ismin baş harfini göster
        document.getElementById('mukellefAvatar').textContent =
            m.ad_soyad.charAt(0).toUpperCase();

        document.getElementById('mukellefAd').textContent  = m.ad_soyad;
        document.getElementById('mukellefVkn').textContent = `VKN: ${m.vkn}`;

    } catch (hata) {
        console.error('Mükellef yüklenemedi:', hata);
    }
}

/**
 * Özet istatistikleri API'den çeker ve özet kartları doldurur.
 * Hata durumunda kartlar "—" değeriyle kalır.
 *
 * @returns {Promise<void>}
 */
async function ozetYukle() {
    try {
        const res  = await fetch(`${API_URL}?tip=ozet`);
        const json = await res.json();

        if (!json.basarili) throw new Error(json.mesaj);

        const d = json.veri;

        document.getElementById('ozetTotalSatis').textContent = tlFormat(d.satis_ozet.toplam_genel);
        document.getElementById('ozetTotalAlis').textContent  = tlFormat(d.alis_ozet.toplam_genel);
        document.getElementById('ozetNet').textContent        = tlFormat(d.net_toplam);
        document.getElementById('ozetKdv').textContent        = tlFormat(d.satis_ozet.toplam_kdv);

    } catch (hata) {
        console.error('Özet yüklenemedi:', hata);
    }
}

/**
 * Aktif tab ve filtre değerlerine göre fatura listesini API'den çeker,
 * tabloyu render eder.
 *
 * @param {string} tip - 'satis' | 'alis'
 * @returns {Promise<void>}
 */
async function faturaListesiYukle(tip) {
    // Önceki isteği iptal et — hızlı tab/filtre değişimlerinde race condition önlenir
    if (fetchController) fetchController.abort();
    fetchController = new AbortController();

    yukleniyor(true);

    try {
        // Filtre parametrelerini URL'e ekle
        const params = new URLSearchParams({ tip });

        const baslangic = document.getElementById('filtreBaslangic').value.trim();
        const bitis     = document.getElementById('filtreBitis').value.trim();
        const durum     = document.getElementById('filtreDurum').value;
        const q         = document.getElementById('filtreArama').value.trim();

        if (baslangic) params.set('baslangic', baslangic);
        if (bitis)     params.set('bitis',     bitis);
        if (durum)     params.set('durum',     durum);
        if (q)         params.set('q',         q);

        const res  = await fetch(`${API_URL}?${params.toString()}`, {
            signal: fetchController.signal,  // AbortController sinyali
        });
        const json = await res.json();

        if (!json.basarili) throw new Error(json.mesaj);

        yukleniyor(false);
        tabloRender(json.veri, tip);

    } catch (hata) {
        // AbortError: istek kasıtlı iptal edildi — sessizce geç, UI'ı kirletme
        if (hata.name === 'AbortError') return;

        yukleniyor(false);
        console.error('Fatura listesi yüklenemedi:', hata);

        // Hata mesajını kullanıcıya tablo alanında göster
        document.getElementById('faturaTabloBody').innerHTML = `
            <tr>
                <td colspan="10" class="text-center text-danger py-4">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Veriler yüklenirken bir hata oluştu: ${hata.message}
                </td>
            </tr>`;
    }
}

// ===========================================================================
// TABLO RENDER
// ===========================================================================

/**
 * Fatura dizisini alır, tablo satırlarına dönüştürür ve tbody'e yazar.
 * Boş dizide "boş durum" mesajını gösterir.
 * Her satıra tıklandığında detayGoster() çağrılır.
 *
 * @param {Array<Object>} faturalar - API'den gelen fatura nesneleri
 * @param {string}        tip       - 'satis' | 'alis'
 */
function tabloRender(faturalar, tip) {
    // Tablo başlığındaki "Alıcı/Satıcı" sütununu güncelle
    document.getElementById('thKarsiTaraf').textContent =
        tip === 'satis' ? 'Alıcı' : 'Satıcı';

    const tbody = document.getElementById('faturaTabloBody');

    // Boş veri kontrolü
    if (!faturalar || faturalar.length === 0) {
        tbody.innerHTML = '';
        document.getElementById('bosDurum').classList.remove('d-none');
        return;
    }

    document.getElementById('bosDurum').classList.add('d-none');

    // Mevcut fatura listesini modül state'inde sakla (event delegation için)
    mevcutFaturalar = faturalar;

    // Her fatura için bir <tr> satırı oluştur.
    // data-index ile satır → fatura eşlemesi yapılır; inline JS/JSON kullanılmaz (XSS güvenli)
    tbody.innerHTML = faturalar.map((f, i) => {
        const karsiTarafAd = tip === 'satis' ? (f.alici_adi ?? '—') : (f.satici_adi ?? '—');
        const kategori     = kategoriOner(f.aciklama, karsiTarafAd);

        return `
        <tr class="dfy-tablo-satir" role="button" tabindex="0" data-index="${i}">
            <td class="fw-semibold dfy-fatura-no">${f.fatura_no}</td>
            <td class="text-nowrap">${tarihFormat(f.tarih)}</td>
            <td>${karsiTarafAd}</td>
            <td class="dfy-aciklama" title="${f.aciklama}">${f.aciklama}</td>
            <td>${senaryoTag(f.senaryo)}</td>
            <td>
                <span class="dfy-kategori">
                    <i class="bi bi-stars me-1 text-warning"></i>${kategori}
                </span>
            </td>
            <td class="text-end text-nowrap">${tlFormat(f.matrah)}</td>
            <td class="text-end text-nowrap">${tlFormat(f.kdv_tutari)}</td>
            <td class="text-end text-nowrap fw-semibold">${tlFormat(f.toplam)}</td>
            <td class="text-center">${durumBadge(f.durum)}</td>
        </tr>`;
    }).join('');
}

// ===========================================================================
// ETKİLEŞİM FONKSİYONLARI
// ===========================================================================

/**
 * Tab değiştirir: stillerini günceller ve ilgili fatura tipini yükler.
 * Filtre değerleri tab değişiminde korunur.
 *
 * @param {string} tab - 'satis' | 'alis'
 */
function tabDegistir(tab) {
    aktifTab = tab;

    // Tab buton stillerini güncelle
    document.getElementById('tabSatis').classList.toggle('active', tab === 'satis');
    document.getElementById('tabAlis').classList.toggle('active', tab === 'alis');

    // Yeni taba ait fatura listesini yükle
    faturaListesiYukle(tab);
}

/**
 * Filtre değerlerini okur, tarih validasyonu yapar ve
 * geçerliyse API isteği atar.
 * baslangic > bitis ise uyarı gösterilir; istek atılmaz.
 */
function filtreUygula() {
    const baslangic = document.getElementById('filtreBaslangic').value;
    const bitis     = document.getElementById('filtreBitis').value;
    const uyari     = document.getElementById('tarihUyari');

    // Frontend tarih validasyonu: ikisi de doluysa sıra kontrolü yap
    if (baslangic && bitis && baslangic > bitis) {
        uyari.classList.remove('d-none');
        return; // İstek ATILMAZ
    }

    uyari.classList.add('d-none');
    faturaListesiYukle(aktifTab);
}

/**
 * Tüm filtre inputlarını sıfırlar, uyarıyı gizler ve listeyi yeniler.
 */
function filtreTemizle() {
    document.getElementById('filtreBaslangic').value = '';
    document.getElementById('filtreBitis').value     = '';
    document.getElementById('filtreDurum').value     = '';
    document.getElementById('filtreArama').value     = '';
    document.getElementById('tarihUyari').classList.add('d-none');

    faturaListesiYukle(aktifTab);
}

/**
 * Verilen fatura nesnesini Bootstrap modalında gösterir.
 * Tüm alanları ilgili id'lere yazar.
 *
 * @param {Object} fatura - Fatura nesnesi (api.php'den gelen)
 * @param {string} tip    - 'satis' | 'alis'
 */
function detayGoster(fatura, tip) {
    // Karşı taraf bilgisi tip'e göre belirlenir
    const karsiTarafAd  = tip === 'satis' ? fatura.alici_adi  : fatura.satici_adi;
    const karsiTarafVkn = tip === 'satis' ? fatura.alici_vkn  : fatura.satici_vkn;
    const karsiTarafLbl = tip === 'satis' ? 'Alıcı'           : 'Satıcı';

    // Kategori önerisi hesapla
    const kategori = kategoriOner(fatura.aciklama, karsiTarafAd ?? '');

    // Modal alanlarını doldur
    document.getElementById('modalEttn').textContent           = fatura.ettn;
    document.getElementById('modalFaturaNo').textContent       = fatura.fatura_no;
    document.getElementById('modalTarih').textContent          = tarihFormat(fatura.tarih);
    document.getElementById('modalSenaryo').innerHTML          = senaryoTag(fatura.senaryo);
    document.getElementById('modalDurum').innerHTML            = durumBadge(fatura.durum);
    document.getElementById('modalKarsiTarafLabel').textContent = karsiTarafLbl;
    document.getElementById('modalKarsiTarafAd').textContent   = karsiTarafAd  ?? '—';
    document.getElementById('modalKarsiTarafVkn').textContent  = karsiTarafVkn ?? '—';
    document.getElementById('modalAciklama').textContent       = fatura.aciklama;
    document.getElementById('modalKategori').innerHTML         =
        `<span class="dfy-kategori"><i class="bi bi-stars me-1 text-warning"></i>${kategori}</span>`;
    document.getElementById('modalMatrah').textContent         = tlFormat(fatura.matrah);
    document.getElementById('modalKdv').textContent            = tlFormat(fatura.kdv_tutari);
    document.getElementById('modalToplam').textContent         = tlFormat(fatura.toplam);

    // Modal başlığını fatura numarasıyla güncelle
    document.getElementById('detayModalBaslik').innerHTML =
        `<i class="bi bi-file-earmark-text me-2"></i>Fatura Detayı — ${fatura.fatura_no}`;

    // Bootstrap modal'ı aç (getOrCreateInstance — çakışan instance sorunu önlenir)
    detayModalInstance = bootstrap.Modal.getOrCreateInstance(
        document.getElementById('detayModal')
    );
    detayModalInstance.show();
}

// ===========================================================================
// BAŞLATMA — DOM hazır olduğunda çalışır
// ===========================================================================

/**
 * Tablo tıklama/klavye olaylarını event delegation ile yönetir.
 * Her satıra ayrı handler yerine tbody'de tek listener; data-index ile
 * hangi faturaya tıklandığı belirlenir. Inline JS/JSON kullanılmaz.
 *
 * @param {MouseEvent|KeyboardEvent} e
 */
function _tabloTiklama(e) {
    if (e.type === 'keydown' && e.key !== 'Enter') return;

    const satir = e.target.closest('[data-index]');
    if (!satir) return;

    const idx = parseInt(satir.dataset.index, 10);
    if (isNaN(idx) || !mevcutFaturalar[idx]) return;

    detayGoster(mevcutFaturalar[idx], aktifTab);
}

// ===========================================================================
// BAŞLATMA — DOM hazır olduğunda çalışır
// ===========================================================================

document.addEventListener('DOMContentLoaded', () => {
    // --- Tab butonları (onclick attribute yok; listener burada) ---
    document.getElementById('tabSatis').addEventListener('click', () => tabDegistir('satis'));
    document.getElementById('tabAlis').addEventListener('click',  () => tabDegistir('alis'));

    // --- Filtre butonları ---
    document.getElementById('btnFiltrele').addEventListener('click', filtreUygula);
    document.getElementById('btnTemizle').addEventListener('click',  filtreTemizle);

    // --- Arama: Enter anında filtrele + 400ms debounce ile otomatik arama ---
    const aramaDebounce = debounce(filtreUygula, 400);
    document.getElementById('filtreArama').addEventListener('keydown', (e) => {
        if (e.key === 'Enter') filtreUygula();
    });
    document.getElementById('filtreArama').addEventListener('input', aramaDebounce);

    // --- Event delegation: tablo satırı tıklama/Enter ---
    const tbody = document.getElementById('faturaTabloBody');
    tbody.addEventListener('click',   _tabloTiklama);
    tbody.addEventListener('keydown', _tabloTiklama);

    // --- Modal instance'ı DOM hazır olunca bir kez oluştur ---
    detayModalInstance = new bootstrap.Modal(
        document.getElementById('detayModal'),
        { keyboard: true, backdrop: true }
    );

    // --- İlk yükleme ---
    mukellefYukle();
    ozetYukle();
    faturaListesiYukle('satis');
});

}()); // IIFE sonu — tüm fonksiyonlar global scope'tan izole edildi
