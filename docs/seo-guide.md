# Panduan SEO Landing Page - Laravel

Dokumen ini menjadi acuan langkah-langkah yang perlu diimplementasi agar landing page SEO friendly.

---

## 1. Struktur HTML Semantik

Gunakan tag HTML5 semantik agar search engine memahami hierarki konten halaman.

```html
<header>
    <!-- navigasi, logo -->
    <main>
        <!-- konten utama halaman -->
        <section>
            <!-- bagian-bagian konten (hero, features, CTA, dll) -->
        </section>
    </main>
    <footer><!-- informasi penutup, link tambahan --></footer>
</header>
```

**Aturan:**

- Hindari `<div>` untuk membungkus area konten utama
- Setiap `<section>` sebaiknya punya heading
- Gunakan `<nav>` untuk navigasi
- Gunakan `<article>` jika ada konten yang berdiri sendiri (blog post, testimonial)

---

## 2. Meta Tags

Tambahkan meta tags berikut di `<head>` setiap halaman:

```html
<!-- Dasar -->
<title>Judul Halaman - Brand (50-60 karakter)</title>
<meta
    name="description"
    content="Deskripsi halaman yang menarik, 150-160 karakter"
/>
<meta name="keywords" content="keyword1, keyword2, keyword3" />
<link rel="canonical" href="https://domain.com/halaman" />

<!-- Open Graph (Facebook, LinkedIn) -->
<meta property="og:title" content="Judul Halaman" />
<meta property="og:description" content="Deskripsi singkat" />
<meta property="og:image" content="https://domain.com/images/og-image.jpg" />
<meta property="og:url" content="https://domain.com/halaman" />
<meta property="og:type" content="website" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Judul Halaman" />
<meta name="twitter:description" content="Deskripsi singkat" />
<meta name="twitter:image" content="https://domain.com/images/og-image.jpg" />
```

**Tips:**

- Title harus unik per halaman
- Description harus mengandung keyword utama secara natural
- OG image minimal 1200x630px

---

## 3. Heading Hierarchy

```
h1 → Judul utama halaman (HANYA 1 per halaman)
  h2 → Sub-topik utama
    h3 → Detail dari sub-topik
      h4 → Detail lebih lanjut (jarang dipakai di landing page)
```

**Aturan:**

- Satu halaman = satu `<h1>`
- Jangan loncat level (misal dari `h1` langsung ke `h3`)
- Heading harus deskriptif, bukan dekoratif
- Masukkan keyword utama di `<h1>`, keyword pendukung di `<h2>`

---

## 4. Sitemap & Robots.txt

### robots.txt (sudah ada di `/public/robots.txt`)

```txt
User-agent: *
Disallow:
Allow: /

Sitemap: https://domain.com/sitemap.xml
```

### Sitemap

Opsi implementasi:

- **Manual:** Buat file `public/sitemap.xml`
- **Package:** Gunakan `spatie/laravel-sitemap` untuk generate otomatis

```xml
<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url>
    <loc>https://domain.com/</loc>
    <lastmod>2025-01-01</lastmod>
    <priority>1.0</priority>
  </url>
</urlset>
```

---

## 5. Structured Data (JSON-LD)

Tambahkan schema markup di `<head>` atau sebelum `</body>`:

```html
<script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "WebPage",
        "name": "Nama Landing Page",
        "description": "Deskripsi halaman",
        "url": "https://domain.com",
        "publisher": {
            "@type": "Organization",
            "name": "Nama Brand",
            "logo": {
                "@type": "ImageObject",
                "url": "https://domain.com/images/logo.png"
            }
        }
    }
</script>
```

**Schema yang relevan untuk landing page:**

- `WebPage` — informasi halaman
- `Organization` — info perusahaan/brand
- `Product` — jika menjual produk
- `FAQPage` — jika ada section FAQ
- `BreadcrumbList` — jika ada breadcrumb

Validasi di: https://search.google.com/test/rich-results

---

## 6. Performance & Core Web Vitals

Google menggunakan Core Web Vitals sebagai faktor ranking:

| Metrik                          | Target  | Penjelasan                 |
| ------------------------------- | ------- | -------------------------- |
| LCP (Largest Contentful Paint)  | < 2.5s  | Waktu load elemen terbesar |
| INP (Interaction to Next Paint) | < 200ms | Responsivitas interaksi    |
| CLS (Cumulative Layout Shift)   | < 0.1   | Stabilitas visual layout   |

### Checklist:

- [ ] **Gambar:** Gunakan format WebP/AVIF, tambahkan `width` & `height`, gunakan `loading="lazy"` untuk gambar below the fold
- [ ] **Font:** Preload font utama, gunakan `font-display: swap`
- [ ] **CSS/JS:** Vite sudah handle minification saat `npm run build`
- [ ] **Preconnect:** Tambahkan `<link rel="preconnect">` untuk domain eksternal (font, CDN)
- [ ] **Caching:** Set header cache yang tepat di server

---

## 7. Checklist Tambahan

- [ ] URL bersih dan deskriptif (`/fitur` bukan `/page?id=1`)
- [ ] Semua gambar punya atribut `alt` yang deskriptif
- [ ] Link internal antar halaman (jika multi-page)
- [ ] Mobile responsive (Tailwind sudah handle ini)
- [ ] HTTPS aktif
- [ ] Halaman 404 custom
- [ ] Favicon lengkap (ico, apple-touch-icon, dll)
- [ ] `lang` attribute di tag `<html>` (sudah ada di Laravel)
- [ ] Tidak ada broken links
- [ ] Teks mudah dibaca (kontras warna cukup, font size minimal 16px)

---

## Tools untuk Testing

| Tool                                                                         | Fungsi                             |
| ---------------------------------------------------------------------------- | ---------------------------------- |
| [Google PageSpeed Insights](https://pagespeed.web.dev/)                      | Cek performa & Core Web Vitals     |
| [Google Rich Results Test](https://search.google.com/test/rich-results)      | Validasi structured data           |
| [Google Search Console](https://search.google.com/search-console)            | Monitor indexing & performa        |
| [Lighthouse (Chrome DevTools)](https://developer.chrome.com/docs/lighthouse) | Audit SEO, accessibility, performa |
| [Ahrefs/Ubersuggest](https://ahrefs.com/)                                    | Riset keyword                      |

---

## Urutan Implementasi

1. ~~Setup layout Blade dengan struktur semantik~~ ✅
2. ~~Tambahkan meta tags (buat reusable component)~~ ✅
3. ~~Buat konten landing page dengan heading hierarchy yang benar~~ ✅
4. ~~Tambahkan structured data JSON-LD~~ ✅ (WebPage + FAQPage)
5. ~~Optimasi gambar dan font~~ ✅ (preconnect, font-display:swap, placeholder icons)
6. ~~Setup sitemap.xml dan robots.txt~~ ✅ (dynamic route)
7. Test dengan Lighthouse & PageSpeed Insights
8. Submit ke Google Search Console

### Tambahan yang sudah diimplementasi:

- ✅ Halaman 404 custom (`resources/views/errors/404.blade.php`)
- ✅ Web manifest (`public/site.webmanifest`)
- ✅ Favicon set lengkap (ico, png 16/32, apple-touch-icon)
- ✅ Smooth scroll + scroll offset untuk sticky navbar
- ✅ Skip to content link (accessibility)
- ✅ Aria-labels pada semua icon-only elements
- ✅ `role` attributes pada navigasi dan menu
- ✅ OG image default path (`public/images/og-image.png`)
- ✅ Theme color meta tag
- ✅ `og:site_name` dan `og:locale`

### Yang perlu disiapkan manual:

- [ ] Buat file gambar `public/images/og-image.png` (1200x630px)
- [ ] Buat icon files di `public/images/icons/` (16x16, 32x32, 192x192, 512x512, apple-touch-icon)
- [ ] Ganti `APP_URL` di `.env` saat deploy ke production
- [ ] Submit sitemap ke Google Search Console

---

_Dokumen ini akan diupdate seiring implementasi berjalan._
