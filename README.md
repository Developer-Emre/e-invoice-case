# DestanFY — e-Fatura Yönetimi

Tek bir mükellefe ait **alış** ve **satış** e-Faturalarını listeleyen, filtreleyen ve detaylarını gösteren tek sayfalık demo web uygulaması.

> Bu proje DestanFY platformu için hazırlanmış bir case/demo çalışmasıdır.

---

## Teknoloji Yığını

| Katman   | Teknoloji                     |
|----------|-------------------------------|
| Backend  | Saf PHP 8.x (framework yok)  |
| Frontend | Vanilla JavaScript            |
| UI       | Bootstrap 5 (CDN)             |
| İkonlar  | Bootstrap Icons (CDN)         |
| Font     | Inter (Google Fonts)          |
| Veri     | Mock data (PHP)               |

---

## Proje Yapısı

```
e-invoice-case/
├── index.php              # Ana sayfa — HTML iskeleti, CDN linkleri
├── api.php                # API katmanı — GET endpoint'leri, JSON yanıtlar
├── db.php                 # Mock veri katmanı — fatura verileri + filtre helper'ları
├── app.js                 # Uygulama mantığı — fetch, render, filtre, modal
└── style.css              # Tema stilleri — kartlar, tablo, badge, modal
```

---

## Kurulum ve Çalıştırma

### Gereksinimler
- PHP 8.0 veya üzeri
- İnternet bağlantısı (Bootstrap, Bootstrap Icons, Inter font CDN)

### Başlatma

```bash
# Proje dizinine gir
cd e-invoice-case

# PHP built-in server'ı başlat
php -S localhost:8000

# Tarayıcıdan aç
http://localhost:8000/index.php
```

> Alternatif: XAMPP / WAMP ortamında proje dizinini `htdocs` altına koyarak da çalıştırabilirsiniz.

---

## API Endpoint'leri

Tüm istekler `GET`, tüm yanıtlar `UTF-8 JSON` formatındadır.

| Endpoint | Açıklama |
|----------|----------|
| `api.php?tip=mukellef` | Mükellef bilgilerini döndürür |
| `api.php?tip=ozet` | Satış/alış özetleri ve net durum |
| `api.php?tip=satis` | Satış faturalarını listeler |
| `api.php?tip=alis` | Alış faturalarını listeler |

### Opsiyonel Filtre Parametreleri

| Parametre | Açıklama | Örnek |
|-----------|----------|-------|
| `durum` | Fatura durumu | `KABUL`, `BEKLEMEDE`, `RED` |
| `baslangic` | Başlangıç tarihi | `2024-01-01` |
| `bitis` | Bitiş tarihi | `2024-12-31` |
| `q` | Metin araması (fatura no, açıklama, karşı taraf) | `danışmanlık` |

### Örnek İstekler

```bash
# Tüm satış faturaları
curl "http://localhost:8000/api.php?tip=satis"

# Kabul edilmiş alış faturaları
curl "http://localhost:8000/api.php?tip=alis&durum=KABUL"

# Tarih aralığı + arama
curl "http://localhost:8000/api.php?tip=satis&baslangic=2024-01-01&bitis=2024-06-30&q=hizmet"

# Hata senaryosu (baslangic > bitis)
curl "http://localhost:8000/api.php?tip=satis&baslangic=2024-12-01&bitis=2024-01-01"
```

---

## Özellikler

- **Mükellef Bilgisi** — Header'da avatar, ad soyad ve VKN gösterimi
- **Özet Kartlar** — Toplam Satış, Toplam Alış, Net Durum, Hesaplanan KDV
- **Tab Sistemi** — Satış / Alış faturaları arası geçiş (filtreler korunur)
- **Filtre Barı** — Tarih aralığı, durum seçimi, metin araması
- **Fatura Tablosu** — Tıklanabilir satırlar, responsive tasarım
- **Detay Modalı** — ETTN, tutar özeti, karşı taraf bilgisi
- **Mock AI Kategori Önerisi** — Açıklamaya göre kural tabanlı kategori tahmini
- **Tarih Validasyonu** — Frontend + backend katmanlı kontrol
- **Yükleme Spinner** ve **Boş Durum** mesajı

---

## Güvenlik ve Kod Kalitesi

- IIFE ile global scope izolasyonu
- `data-index` + event delegation (XSS riski yok)
- `AbortController` ile race condition önleme
- Debounce ile gereksiz API isteği engelleme
- PHP tarafında whitelist doğrulaması ve tarih validasyonu
- JSDoc + PHP docblock açıklama standartları

---

## Mock AI Kategori Önerisi

Fatura açıklamasına göre kural tabanlı kategori önerisi üretilir.

| Anahtar Kelimeler | Kategori |
|-------------------|----------|
| kargo, teslimat, lojistik | Kargo & Lojistik |
| danışmanlık, müşavirlik | Danışmanlık |
| yazılım, geliştirme | Yazılım Geliştirme |
| kırtasiye, ofis malzeme | Ofis Gideri |
| reklam, pazarlama | Reklam & Pazarlama |
| sunucu, bulut, altyapı | BT Altyapısı |
| kira, gayrimenkul | Kira |
| muhasebe, mali, finans | Muhasebe & Finans |
| bakım, destek, servis | Bakım & Destek |
| ürün, malzeme | Ürün / Malzeme |
| hizmet | Hizmet |
| *(eşleşme yok)* | Diğer |

> Gerçek uygulamada bu modülün yerini LLM veya ML tabanlı sınıflandırma alabilir.

---

## Geliştirici Notları

- `db.php` içindeki mock verinin yerini gerçek uygulamada özel entegratör API'si alır
- Fatura verileri UBL-TR XML formatında gelir ve parse edilerek kullanılır

