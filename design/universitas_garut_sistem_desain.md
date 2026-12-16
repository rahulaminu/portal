---
name: "UNIGA Portal — Sistem Desain"
description: "Sistem desain resmi, modern, dan bersih untuk portal web dan dashboard admin Universitas Garut dengan palet biru tua dan aksen kuning emas."
---

## Overview

Sistem desain **UNIGA Portal** dirancang untuk mencerminkan wibawa akademik, keterbukaan informasi, dan efisiensi tata kelola Universitas Garut. Gaya visualnya memadukan pendekatan **Corporate / Modern** yang terstruktur dengan sentuhan editorial yang bersih agar mudah dipindai oleh calon mahasiswa, sivitas akademika, masyarakat umum, maupun pengelola konten internal.

Setiap antarmuka memprioritaskan hierarki informasi yang jelas, ruang bernapas yang lega, serta konsistensi komponen di seluruh halaman publik maupun panel administrasi.

## Colors

Palet warna berpusat pada **Biru Tua Akademik** sebagai warna utama yang melambangkan integritas, keilmuan, dan stabilitas institusi, dipadukan dengan **Kuning Emas** sebagai aksen kehormatan untuk penanda prioritas, tombol ajakan utama tertentu, dan sorotan pencapaian. Permukaan menggunakan putih bersih dan abu-abu sejuk bernuansa biru sangat tipis agar konten berita dan tabel data tetap nyaman dibaca.

- **Primary (`#001538` / `#0F2A56`)**: Digunakan untuk identitas institusi, header navigasi, sidebar admin, serta tombol aksi utama.
- **Secondary / Aksen Kuning Emas (`#FFC641` / `#D4A017`)**: Digunakan secara terukur untuk penekanan status penting, garis aksen resmi, dan sorotan CTA.
- **Status (`success`, `warning`, `error`, `info`)**: Khusus untuk umpan balik sistem, status publikasi berita, dan validasi formulir.

```yaml
colors:
  gold-accent: "#D4A017"
  success: "#1B6E3A"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#9A6700"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  info: "#1E5AA8"
  on-info: "#FFFFFF"
  info-container: "#DBEAFE"
  on-info-container: "#1E3A8A"
  light:
    primary: "#001538"
    on-primary: "#FFFFFF"
    primary-container: "#0F2A56"
    on-primary-container: "#D8E2FF"
    secondary: "#795900"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFC641"
    on-secondary-container: "#261A00"
    tertiary: "#2A1000"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#492000"
    on-tertiary-container: "#FFDCC7"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FAF9FD"
    on-background: "#1A1B1F"
    surface: "#FAF9FD"
    surface-dim: "#DBD9DE"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F4F3F7"
    surface-container: "#EFEDF2"
    surface-container-high: "#E9E7EC"
    surface-container-highest: "#E3E2E6"
    on-surface: "#1A1B1F"
    surface-variant: "#E1E2EC"
    on-surface-variant: "#44474F"
    outline: "#747780"
    outline-variant: "#C4C6D0"
    inverse-surface: "#2F3034"
    inverse-on-surface: "#F2F0F4"
    inverse-primary: "#AFC6FC"
  dark:
    primary: "#AFC6FC"
    on-primary: "#162F5B"
    primary-container: "#0F2A56"
    on-primary-container: "#D8E2FF"
    secondary: "#F6BE39"
    on-secondary: "#402D00"
    secondary-container: "#C59300"
    on-secondary-container: "#37332E"
    tertiary: "#FEB789"
    on-tertiary: "#4F2503"
    tertiary-container: "#492000"
    on-tertiary-container: "#FFDCC7"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#121316"
    on-background: "#E3E2E6"
    surface: "#121316"
    surface-dim: "#121316"
    surface-bright: "#38393D"
    surface-container-lowest: "#0D0E11"
    surface-container-low: "#1A1B1F"
    surface-container: "#1F1F23"
    surface-container-high: "#292A2D"
    surface-container-highest: "#343538"
    on-surface: "#E3E2E6"
    surface-variant: "#44474F"
    on-surface-variant: "#C4C6D0"
    outline: "#8E909A"
    outline-variant: "#44474F"
    inverse-surface: "#E3E2E6"
    inverse-on-surface: "#2F3034"
    inverse-primary: "#475E8D"
```

## Typography

Tipografi menggunakan pasangan **Spectral** untuk judul utama dan tajuk editorial yang berwibawa, **Lato** untuk teks isi, navigasi, dan komponen antarmuka yang bersih, serta **Source Code Pro** untuk kode program studi, NIP/NIDN, tanggal tabular, dan penanda teknis.

```yaml
typography:
  display-lg:
    fontFamily: "Spectral"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Spectral"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Spectral"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  display-md-mobile:
    fontFamily: "Spectral"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: 0px
  headline-lg:
    fontFamily: "Spectral"
    fontSize: 32px
    fontWeight: 600
    lineHeight: 40px
    letterSpacing: 0px
  headline-md:
    fontFamily: "Lato"
    fontSize: 24px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Lato"
    fontSize: 20px
    fontWeight: 700
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 700
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Lato"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Lato"
    fontSize: 14px
    fontWeight: 700
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Lato"
    fontSize: 12px
    fontWeight: 700
    lineHeight: 16px
    letterSpacing: 0.25px
  label-sm:
    fontFamily: "Lato"
    fontSize: 11px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Source Code Pro"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak desktop menggunakan **Fixed-Max-Width Grid** (maksimal `1280px` untuk portal publik, dengan `12` kolom dan gutter `24px`) serta tata letak **Sidebar + Konten Fleksibel** (`260px` sidebar tetap + area kerja utama) untuk dashboard admin. Skala jarak berbasis kelipatan `4px` dan `8px` menjaga keselarasan antarbagian.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section-sm: 48px
  section-lg: 72px
  page-margin: 32px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines** yang rapi. Kartu berita, panel statistik, dan formulir menggunakan permukaan `surface-container-lowest` (`#FFFFFF`) di atas latar `surface` (`#FAF9FD`) dengan garis tepi tipis `outline-variant` (`#C4C6D0`) dan bayangan sangat halus hanya pada elemen mengambang seperti dropdown atau kartu login utama. Tidak menggunakan efek kaca buram (`backdrop-blur`) atau bayangan berat.

## Shapes

Sudut membulat menggunakan radius yang terukur dan resmi: cukup lembut agar terasa modern, namun tetap tegas untuk institusi akademik. Input dan tombol menggunakan `DEFAULT` (`8px`), kartu dan panel menggunakan `md` (`12px`), sedangkan lencana status atau chip kategori menggunakan `full` (`9999px`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  full: 9999px
```

## Motion & Micro-interaction

Transisi bersifat cepat, presisi, dan tidak mengganggu keterbacaan. Perubahan status hover tombol atau tautan berlangsung seketika (`120ms`), sedangkan perpindahan panel atau slide hero bergerak halus dengan kurva perlambatan (`250ms`). Tidak ada animasi berulang yang bersifat dekoratif.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 250ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada bicara**: Resmi, informatif, ramah akademik, dan menggunakan bahasa Indonesia baku (EYD V). Hindari istilah pemasaran yang berlebihan.
- **Kapitalisasi**: Gunakan *Sentence case* untuk judul berita dan paragraf; *Title Case* untuk nama menu navigasi, judul seksi portal, dan nama program studi.
- **Label aksi**: Gunakan frasa kata kerja yang jelas tujuannya, misalnya `Simpan Berita`, `Terbitkan Artikel`, `Masuk ke Dashboard`, `Lihat Semua Berita`.
- **Format angka & tanggal**: Gunakan format tanggal Indonesia (`12 Desember 2026`), pemisah ribuan titik (`12.450`), dan angka tabular pada statistik maupun tabel.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
