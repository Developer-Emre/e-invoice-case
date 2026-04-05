<?php

/**
 * api.php — REST-benzeri API Katmanı
 *
 * Tüm istekler GET üzerinden gelir.
 * Tüm yanıtlar UTF-8 JSON formatındadır.
 *
 * Desteklenen endpoint'ler:
 *   GET api.php?tip=mukellef
 *   GET api.php?tip=ozet
 *   GET api.php?tip=satis  [&durum=] [&baslangic=] [&bitis=] [&q=]
 *   GET api.php?tip=alis   [&durum=] [&baslangic=] [&bitis=] [&q=]
 */

// Veri katmanını yükle
require_once __DIR__ . '/db.php';

// ---------------------------------------------------------------------------
// YANIT BAŞLIĞI
// ---------------------------------------------------------------------------

// Tarayıcıya yanıtın JSON ve UTF-8 olduğunu bildir
header('Content-Type: application/json; charset=utf-8');

// Geliştirme ortamında CORS sorununu önlemek için (demo amaçlı)
header('Access-Control-Allow-Origin: *');

// ---------------------------------------------------------------------------
// YARDIMCI FONKSİYONLAR
// ---------------------------------------------------------------------------

/**
 * Başarılı JSON yanıtı gönderir ve betiği sonlandırır.
 *
 * @param mixed $veri    Yanıt olarak gönderilecek veri
 * @param int   $httpKod HTTP durum kodu (varsayılan: 200)
 * @return never
 */
function basariliYanit(mixed $veri, int $httpKod = 200): never
{
    http_response_code($httpKod);
    echo json_encode(
        ['basarili' => true, 'veri' => $veri],
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );
    exit;
}

/**
 * Hata JSON yanıtı gönderir ve betiği sonlandırır.
 *
 * @param string $mesaj  Kullanıcıya gösterilecek Türkçe hata mesajı
 * @param int    $httpKod HTTP durum kodu (varsayılan: 400)
 * @return never
 */
function hataYanit(string $mesaj, int $httpKod = 400): never
{
    http_response_code($httpKod);
    echo json_encode(
        ['basarili' => false, 'mesaj' => $mesaj],
        JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
    );
    exit;
}

/**
 * GET parametresini temizleyerek döndürür.
 * Boş veya sadece boşluk içeriyorsa null döner.
 *
 * @param string $paramAdi GET parametre adı
 * @return string|null
 */
function getParam(string $paramAdi): ?string
{
    $deger = trim($_GET[$paramAdi] ?? '');
    return $deger !== '' ? $deger : null;
}

/**
 * Verilen string'in YYYY-MM-DD tarih formatında geçerli olup olmadığını doğrular.
 *
 * @param string $tarih Doğrulanacak tarih string'i
 * @return bool
 */
function gecerliTarihMi(string $tarih): bool
{
    // Önce format kontrolü (8 rakam + 2 tire)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tarih)) {
        return false;
    }

    // Ardından gerçek takvim geçerliliği kontrolü
    [$yil, $ay, $gun] = explode('-', $tarih);
    return checkdate((int) $ay, (int) $gun, (int) $yil);
}

// ---------------------------------------------------------------------------
// PARAMETRE OKUMA
// ---------------------------------------------------------------------------

// Zorunlu: hangi endpoint isteniyor?
$tip = getParam('tip');

if ($tip === null) {
    hataYanit('Geçersiz istek: "tip" parametresi zorunludur.');
}

// Opsiyonel filtre parametreleri
$durum     = getParam('durum');
$baslangic = getParam('baslangic');
$bitis     = getParam('bitis');
$q         = getParam('q');

// ---------------------------------------------------------------------------
// DURUM PARAMETRESİ DOĞRULAMA
// ---------------------------------------------------------------------------

$gecerliDurumlar = [DURUM_KABUL, DURUM_BEKLEMEDE, DURUM_RED];

if ($durum !== null && !in_array($durum, $gecerliDurumlar, true)) {
    hataYanit('Geçersiz durum değeri. Kabul edilenler: KABUL, BEKLEMEDE, RED');
}

// ---------------------------------------------------------------------------
// TARİH PARAMETRELERİ DOĞRULAMA
// ---------------------------------------------------------------------------

if ($baslangic !== null && !gecerliTarihMi($baslangic)) {
    hataYanit('Başlangıç tarihi geçersiz formatta. Beklenen format: YYYY-MM-DD');
}

if ($bitis !== null && !gecerliTarihMi($bitis)) {
    hataYanit('Bitiş tarihi geçersiz formatta. Beklenen format: YYYY-MM-DD');
}

// İkisi de gönderildiyse mantıksal sıra kontrolü
if ($baslangic !== null && $bitis !== null && $baslangic > $bitis) {
    hataYanit('Başlangıç tarihi bitiş tarihinden büyük olamaz.');
}

// Filtre dizisini oluştur (null değerler filtrele() içinde yok sayılır)
$filtre = [
    'durum'     => $durum,
    'baslangic' => $baslangic,
    'bitis'     => $bitis,
    'q'         => $q,
];

// ---------------------------------------------------------------------------
// ENDPOINT YÖNLENDİRME
// ---------------------------------------------------------------------------

switch ($tip) {

    // -----------------------------------------------------------------------
    // tip=mukellef — Mükellef bilgilerini döndürür
    // -----------------------------------------------------------------------
    case 'mukellef':
        basariliYanit(mukellefGetir());

    // -----------------------------------------------------------------------
    // tip=ozet — Satış ve alış özetlerini, net durumu döndürür
    // -----------------------------------------------------------------------
    case 'ozet':
        $satisOzet = ozetHesapla(satisFaturalariGetir());
        $alisOzet  = ozetHesapla(alisFaturalariGetir());

        // Net durum: toplam satış geliri eksi toplam alış gideri
        $netToplam = round($satisOzet['toplam_genel'] - $alisOzet['toplam_genel'], 2);

        basariliYanit([
            'satis_ozet'  => $satisOzet,
            'alis_ozet'   => $alisOzet,
            'net_toplam'  => $netToplam,
        ]);

    // -----------------------------------------------------------------------
    // tip=satis — Filtrelenmiş satış faturalarını döndürür
    // -----------------------------------------------------------------------
    case 'satis':
        $faturalar = filtrele(satisFaturalariGetir(), $filtre);
        basariliYanit($faturalar);

    // -----------------------------------------------------------------------
    // tip=alis — Filtrelenmiş alış faturalarını döndürür
    // -----------------------------------------------------------------------
    case 'alis':
        $faturalar = filtrele(alisFaturalariGetir(), $filtre);
        basariliYanit($faturalar);

    // -----------------------------------------------------------------------
    // Tanımsız tip değeri
    // -----------------------------------------------------------------------
    default:
        hataYanit('Bilinmeyen "tip" değeri. Geçerli değerler: mukellef, ozet, satis, alis');
}
