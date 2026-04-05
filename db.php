<?php

/**
 * db.php — Mock Veri Katmanı
 *
 * Gerçek uygulamada bu dosyanın yerini bir veritabanı bağlantısı
 * veya özel entegratör API'si alır.
 * Tüm fatura alanları GİB UBL-TR mantığına yakın seçilmiştir.
 */

// ---------------------------------------------------------------------------
// SABİTLER
// ---------------------------------------------------------------------------

/** Fatura durum sabitleri */
const DURUM_KABUL      = 'KABUL';
const DURUM_BEKLEMEDE  = 'BEKLEMEDE';
const DURUM_RED        = 'RED';

/** Fatura senaryo sabitleri */
const SENARYO_TEMEL    = 'TEMELFATURA';
const SENARYO_TICARI   = 'TICARIIFATURA';

/** Para birimi sabiti */
const PARA_BIRIMI_TRY  = 'TRY';

// ---------------------------------------------------------------------------
// MÜKELLEF (sabit, tek kişi)
// ---------------------------------------------------------------------------

/**
 * Sisteme giriş yapmış mükellefin sabit verisi.
 * Gerçek uygulamada oturum/token ile çekilir.
 *
 * @return array
 */
function mukellefGetir(): array
{
    return [
        'ad_soyad'       => 'Ahmet Yılmaz',
        'vkn'            => '1234567890',
        'vergi_dairesi'  => 'Kadıköy Vergi Dairesi',
        'adres'          => 'Caferağa Mah. Moda Cad. No:42 D:3, Kadıköy / İstanbul',
    ];
}

// ---------------------------------------------------------------------------
// SATIŞ FATURALARI (mock — en az 5 adet)
// ---------------------------------------------------------------------------

/**
 * Mükellefin düzenlediği (gönderdiği) satış faturalarının mock verisi.
 * Gerçek uygulamada özel entegratör API'sinden çekilir.
 *
 * @return array
 */
function satisFaturalariGetir(): array
{
    return [
        [
            'ettn'       => 'urn:uuid:a1b2c3d4-0001-4e5f-8a9b-000000000001',
            'fatura_no'  => 'SAT2024000001',
            'tarih'      => '2024-01-15',
            'aciklama'   => 'Web sitesi danışmanlık hizmeti — Ocak 2024',
            'kdv_orani'  => 20,
            'matrah'     => 10000.00,
            'kdv_tutari' => 2000.00,
            'toplam'     => 12000.00,
            'para_birimi'=> PARA_BIRIMI_TRY,
            'durum'      => DURUM_KABUL,
            'senaryo'    => SENARYO_TICARI,
            'alici_adi'  => 'Beta Teknoloji A.Ş.',
            'alici_vkn'  => '9876543210',
        ],
        [
            'ettn'       => 'urn:uuid:a1b2c3d4-0002-4e5f-8a9b-000000000002',
            'fatura_no'  => 'SAT2024000002',
            'tarih'      => '2024-02-20',
            'aciklama'   => 'Ofis malzemesi ve kırtasiye ürün satışı',
            'kdv_orani'  => 20,
            'matrah'     => 3500.00,
            'kdv_tutari' => 700.00,
            'toplam'     => 4200.00,
            'para_birimi'=> PARA_BIRIMI_TRY,
            'durum'      => DURUM_KABUL,
            'senaryo'    => SENARYO_TEMEL,
            'alici_adi'  => 'Gamma Ofis Ltd. Şti.',
            'alici_vkn'  => '1122334455',
        ],
        [
            'ettn'       => 'urn:uuid:a1b2c3d4-0003-4e5f-8a9b-000000000003',
            'fatura_no'  => 'SAT2024000003',
            'tarih'      => '2024-03-10',
            'aciklama'   => 'Yazılım geliştirme hizmet bedeli',
            'kdv_orani'  => 20,
            'matrah'     => 25000.00,
            'kdv_tutari' => 5000.00,
            'toplam'     => 30000.00,
            'para_birimi'=> PARA_BIRIMI_TRY,
            'durum'      => DURUM_BEKLEMEDE,
            'senaryo'    => SENARYO_TICARI,
            'alici_adi'  => 'Delta Holding A.Ş.',
            'alici_vkn'  => '5566778899',
        ],
        [
            'ettn'       => 'urn:uuid:a1b2c3d4-0004-4e5f-8a9b-000000000004',
            'fatura_no'  => 'SAT2024000004',
            'tarih'      => '2024-04-05',
            'aciklama'   => 'Kargo ve teslimat lojistik hizmet bedeli',
            'kdv_orani'  => 10,
            'matrah'     => 1800.00,
            'kdv_tutari' => 180.00,
            'toplam'     => 1980.00,
            'para_birimi'=> PARA_BIRIMI_TRY,
            'durum'      => DURUM_RED,
            'senaryo'    => SENARYO_TEMEL,
            'alici_adi'  => 'Epsilon Lojistik Ltd. Şti.',
            'alici_vkn'  => '6677889900',
        ],
        [
            'ettn'       => 'urn:uuid:a1b2c3d4-0005-4e5f-8a9b-000000000005',
            'fatura_no'  => 'SAT2024000005',
            'tarih'      => '2024-05-18',
            'aciklama'   => 'Sunucu ve altyapı malzeme satışı',
            'kdv_orani'  => 20,
            'matrah'     => 42000.00,
            'kdv_tutari' => 8400.00,
            'toplam'     => 50400.00,
            'para_birimi'=> PARA_BIRIMI_TRY,
            'durum'      => DURUM_KABUL,
            'senaryo'    => SENARYO_TICARI,
            'alici_adi'  => 'Zeta Bilişim A.Ş.',
            'alici_vkn'  => '3344556677',
        ],
        [
            'ettn'       => 'urn:uuid:a1b2c3d4-0006-4e5f-8a9b-000000000006',
            'fatura_no'  => 'SAT2024000006',
            'tarih'      => '2024-06-30',
            'aciklama'   => 'Yıllık bakım ve destek hizmet sözleşmesi',
            'kdv_orani'  => 20,
            'matrah'     => 18000.00,
            'kdv_tutari' => 3600.00,
            'toplam'     => 21600.00,
            'para_birimi'=> PARA_BIRIMI_TRY,
            'durum'      => DURUM_KABUL,
            'senaryo'    => SENARYO_TICARI,
            'alici_adi'  => 'Beta Teknoloji A.Ş.',
            'alici_vkn'  => '9876543210',
        ],
    ];
}

// ---------------------------------------------------------------------------
// ALIŞ FATURALARI (mock — en az 5 adet)
// ---------------------------------------------------------------------------

/**
 * Mükellefin aldığı (gelen) alış faturalarının mock verisi.
 * Gerçek uygulamada özel entegratör API'sinden çekilir.
 *
 * @return array
 */
function alisFaturalariGetir(): array
{
    return [
        [
            'ettn'        => 'urn:uuid:b9c8d7e6-0001-4f6a-9b0c-100000000001',
            'fatura_no'   => 'ALI2024000001',
            'tarih'       => '2024-01-08',
            'aciklama'    => 'Ofis kirası — Ocak 2024',
            'kdv_orani'   => 20,
            'matrah'      => 8000.00,
            'kdv_tutari'  => 1600.00,
            'toplam'      => 9600.00,
            'para_birimi' => PARA_BIRIMI_TRY,
            'durum'       => DURUM_KABUL,
            'senaryo'     => SENARYO_TEMEL,
            'satici_adi'  => 'Alfa Gayrimenkul A.Ş.',
            'satici_vkn'  => '1029384756',
        ],
        [
            'ettn'        => 'urn:uuid:b9c8d7e6-0002-4f6a-9b0c-100000000002',
            'fatura_no'   => 'ALI2024000002',
            'tarih'       => '2024-02-14',
            'aciklama'    => 'Kırtasiye ve ofis sarf malzemeleri alımı',
            'kdv_orani'   => 20,
            'matrah'      => 950.00,
            'kdv_tutari'  => 190.00,
            'toplam'      => 1140.00,
            'para_birimi' => PARA_BIRIMI_TRY,
            'durum'       => DURUM_KABUL,
            'senaryo'     => SENARYO_TEMEL,
            'satici_adi'  => 'Kırtasiyeci Mehmet Ltd. Şti.',
            'satici_vkn'  => '5647382910',
        ],
        [
            'ettn'        => 'urn:uuid:b9c8d7e6-0003-4f6a-9b0c-100000000003',
            'fatura_no'   => 'ALI2024000003',
            'tarih'       => '2024-03-22',
            'aciklama'    => 'Bulut sunucu hizmet bedeli — Q1 2024',
            'kdv_orani'   => 20,
            'matrah'      => 12000.00,
            'kdv_tutari'  => 2400.00,
            'toplam'      => 14400.00,
            'para_birimi' => PARA_BIRIMI_TRY,
            'durum'       => DURUM_BEKLEMEDE,
            'senaryo'     => SENARYO_TICARI,
            'satici_adi'  => 'CloudTR Teknoloji A.Ş.',
            'satici_vkn'  => '9081726354',
        ],
        [
            'ettn'        => 'urn:uuid:b9c8d7e6-0004-4f6a-9b0c-100000000004',
            'fatura_no'   => 'ALI2024000004',
            'tarih'       => '2024-04-11',
            'aciklama'    => 'Kargo taşımacılık hizmet faturası',
            'kdv_orani'   => 10,
            'matrah'      => 2200.00,
            'kdv_tutari'  => 220.00,
            'toplam'      => 2420.00,
            'para_birimi' => PARA_BIRIMI_TRY,
            'durum'       => DURUM_RED,
            'senaryo'     => SENARYO_TEMEL,
            'satici_adi'  => 'Hızlı Kargo Ltd. Şti.',
            'satici_vkn'  => '1122998877',
        ],
        [
            'ettn'        => 'urn:uuid:b9c8d7e6-0005-4f6a-9b0c-100000000005',
            'fatura_no'   => 'ALI2024000005',
            'tarih'       => '2024-05-03',
            'aciklama'    => 'Muhasebe danışmanlık hizmeti bedeli',
            'kdv_orani'   => 20,
            'matrah'      => 5000.00,
            'kdv_tutari'  => 1000.00,
            'toplam'      => 6000.00,
            'para_birimi' => PARA_BIRIMI_TRY,
            'durum'       => DURUM_KABUL,
            'senaryo'     => SENARYO_TICARI,
            'satici_adi'  => 'SM Danışmanlık Ltd. Şti.',
            'satici_vkn'  => '3344001122',
        ],
        [
            'ettn'        => 'urn:uuid:b9c8d7e6-0006-4f6a-9b0c-100000000006',
            'fatura_no'   => 'ALI2024000006',
            'tarih'       => '2024-06-17',
            'aciklama'    => 'Reklam ve pazarlama hizmet bedeli',
            'kdv_orani'   => 20,
            'matrah'      => 7500.00,
            'kdv_tutari'  => 1500.00,
            'toplam'      => 9000.00,
            'para_birimi' => PARA_BIRIMI_TRY,
            'durum'       => DURUM_KABUL,
            'senaryo'     => SENARYO_TICARI,
            'satici_adi'  => 'Dijital Medya A.Ş.',
            'satici_vkn'  => '6655443322',
        ],
    ];
}

// ---------------------------------------------------------------------------
// FİLTRE HELPER'I
// ---------------------------------------------------------------------------

/**
 * Fatura dizisini verilen filtre parametrelerine göre filtreler.
 *
 * Desteklenen filtreler:
 *  - durum     : KABUL | BEKLEMEDE | RED
 *  - baslangic : YYYY-MM-DD (tarih >= baslangic)
 *  - bitis     : YYYY-MM-DD (tarih <= bitis)
 *  - q         : fatura_no, aciklama, alici_adi/satici_adi içinde case-insensitive arama
 *
 * @param array $faturalar Filtrelenecek ham fatura dizisi
 * @param array $filtre    ['durum'=>..., 'baslangic'=>..., 'bitis'=>..., 'q'=>...]
 * @return array           Filtrelenmiş fatura dizisi
 */
function filtrele(array $faturalar, array $filtre): array
{
    return array_values(array_filter($faturalar, function (array $f) use ($filtre): bool {

        // --- Durum filtresi ---
        if (!empty($filtre['durum']) && $f['durum'] !== $filtre['durum']) {
            return false;
        }

        // --- Başlangıç tarihi filtresi ---
        if (!empty($filtre['baslangic']) && $f['tarih'] < $filtre['baslangic']) {
            return false;
        }

        // --- Bitiş tarihi filtresi ---
        if (!empty($filtre['bitis']) && $f['tarih'] > $filtre['bitis']) {
            return false;
        }

        // --- Metin araması (q) ---
        if (!empty($filtre['q'])) {
            $q = trim($filtre['q']);

            // Arama alanları: fatura_no, aciklama, alici_adi veya satici_adi
            $aramaAlanlari = [
                $f['fatura_no'],
                $f['aciklama'],
                $f['alici_adi']  ?? '',   // satış faturasına özel
                $f['satici_adi'] ?? '',   // alış faturasına özel
            ];

            // Herhangi bir alanda eşleşme var mı? (case-insensitive substring)
            $eslesti = false;
            foreach ($aramaAlanlari as $alan) {
                if (stripos($alan, $q) !== false) {
                    $eslesti = true;
                    break;
                }
            }

            if (!$eslesti) {
                return false;
            }
        }

        return true;
    }));
}

// ---------------------------------------------------------------------------
// ÖZET HESAPLAMA HELPER'I
// ---------------------------------------------------------------------------

/**
 * Verilen fatura dizisinden özet istatistikleri hesaplar.
 *
 * Döndürülen dizi:
 *  - adet         : Toplam fatura sayısı
 *  - toplam_genel : Tüm faturaların toplam tutarının toplamı
 *  - toplam_kdv   : Tüm faturaların KDV tutarlarının toplamı
 *  - toplam_matrah: Tüm faturaların matrah tutarlarının toplamı
 *
 * @param array $faturalar Özeti çıkarılacak fatura dizisi
 * @return array
 */
function ozetHesapla(array $faturalar): array
{
    $toplamGenel  = 0.0;
    $toplamKdv    = 0.0;
    $toplamMatrah = 0.0;

    foreach ($faturalar as $f) {
        $toplamGenel  += (float) $f['toplam'];
        $toplamKdv    += (float) $f['kdv_tutari'];
        $toplamMatrah += (float) $f['matrah'];
    }

    return [
        'adet'          => count($faturalar),
        'toplam_genel'  => round($toplamGenel,  2),
        'toplam_kdv'    => round($toplamKdv,    2),
        'toplam_matrah' => round($toplamMatrah, 2),
    ];
}
