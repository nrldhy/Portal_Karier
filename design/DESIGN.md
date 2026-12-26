---
name: "Pusat Karier & Alumni — Universitas Nusantara"
description: "Sistem desain bersih, profesional, dan terstruktur untuk portal web Pusat Karier dan Alumni perguruan tinggi dengan palet biru tua, aksen kuning keemasan, dan latar putih."
---

## Overview

Portal web **Pusat Karier dan Alumni Universitas Nusantara** dirancang untuk menjembatani mahasiswa tingkat akhir, lulusan baru, alumni profesional, serta mitra industri dalam satu ekosistem karier yang kredibel dan mudah diakses. Gaya visualnya mengusung pendekatan **Corporate / Modern** yang bersih, terstruktur, dan berwibawa—mengutamakan kejelasan hierarki informasi, ruang napas yang lega, serta navigasi yang intuitif baik pada layar ponsel (360 px) maupun desktop (1366 px).

## Colors

Palet warna berakar pada identitas akademik **Biru Tua** (`#0F2C59`) sebagai warna utama yang memancarkan kepercayaan dan profesionalisme, dipadukan dengan **Kuning Keemasan** (`#E5A000`) sebagai aksen strategis untuk sorotan utama, lencana status, dan ajakan bertindak (*call-to-action*). Latar belakang menggunakan putih bersih (`#FFFFFF`) dengan lapisan kontainer abu-abu kebiruan yang sangat lembut agar konten panjang tetap nyaman dibaca.

- **Primary (`light-primary` / `light-primary-container`):** Biru tua untuk bilah navigasi, tajuk utama, dan tombol aksi primer.
- **Accent (`accent`):** Kuning keemasan digunakan secara terukur untuk garis aksen, sorotan pencapaian, dan tombol atau lencana penting.
- **Surface (`light-surface`):** Latar putih bersih dengan tingkatan kontainer (`surface-container-low`, `surface-container`) untuk memisahkan kartu dan tabel tanpa bergantung pada bayangan berat.

```yaml
colors:
  accent: "#E5A000"
  on-accent: "#1A1B1F"
  accent-container: "#FFEEDA"
  on-accent-container: "#432C00"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#0F2C59"
    on-primary: "#FFFFFF"
    primary-container: "#D8E2FF"
    on-primary-container: "#001A41"
    secondary: "#7F5700"
    on-secondary: "#FFFFFF"
    secondary-container: "#FFB626"
    on-secondary-container: "#281900"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#410002"
    background: "#FFFFFF"
    on-background: "#1A1B1F"
    surface: "#FFFFFF"
    surface-dim: "#E2E6EE"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F6F8FC"
    surface-container: "#EEF1F7"
    surface-container-high: "#E4E8F0"
    surface-container-highest: "#D9DEE8"
    on-surface: "#1A1B1F"
    on-surface-variant: "#44474F"
    outline: "#747780"
    outline-variant: "#C4C6D0"
    inverse-surface: "#1A1B1F"
    inverse-on-surface: "#F1F0F5"
  dark:
    primary: "#AEC7FD"
    on-primary: "#001A41"
    primary-container: "#0F2C59"
    on-primary-container: "#D8E2FF"
    secondary: "#FFBE4A"
    on-secondary: "#281900"
    secondary-container: "#604100"
    on-secondary-container: "#FFEEDA"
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
    surface-container: "#1E1F23"
    surface-container-high: "#292A2D"
    surface-container-highest: "#343538"
    on-surface: "#E3E2E6"
    on-surface-variant: "#C4C6D0"
    outline: "#8E909A"
    outline-variant: "#44474F"
    inverse-surface: "#E3E2E6"
    inverse-on-surface: "#1A1B1F"
```

## Typography

Sistem tipografi menggunakan pasangan sans-serif modern yang bersih dan mudah dipindai: **Wix Madefor Display** untuk judul (*headline* & *display*) yang tegas serta berkarakter geometris, dan **Instrument Sans** untuk teks isi (*body*) serta label antarmuka (*label*) yang memiliki keterbacaan tinggi pada ukuran kecil. **Source Code Pro** digunakan khusus untuk kode referensi lowongan, NIM, atau angka tabular di dashboard.

```yaml
typography:
  display-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Wix Madefor Display"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Wix Madefor Display"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Wix Madefor Display"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Wix Madefor Display"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 24px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 400
    lineHeight: 18px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Instrument Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 14px
    letterSpacing: 0.2px
  mono-sm:
    fontFamily: "Source Code Pro"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 18px
    letterSpacing: 0px
```

## Layout & Spacing

Tata letak menggunakan **Fluid Grid** pada perangkat seluler (`360 px`, 1 kolom dengan margin sisi `16 px`) dan **Fixed-Max-Width Grid** hingga `1280 px` pada desktop (`1366 px`, 12 kolom dengan *gutter* `24 px`). Seluruh jarak mengikuti kelipatan `4 px` / `8 px` untuk menjaga ritme vertikal yang konsisten. Pada halaman dashboard admin, sidebar permanen tampil di sisi kiri pada desktop dan berubah menjadi laci (*drawer*) geser pada seluler.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 48px
  page-margin: 16px
```

## Elevation & Depth

Hierarki visual mengandalkan **Tonal Layers** (perbedaan halus antara `light-surface` putih `#FFFFFF` dan `light-surface-container-low` `#F6F8FC`) serta **Low-Contrast Outlines** (`light-outline-variant` `#C4C6D0` sebesar `1 px`). Bayangan hanya digunakan secara sangat halus pada elemen melayang seperti dropdown, modal, atau kartu hero yang bertumpu di atas foto.

## Shapes

Bahasa bentuk mengutamakan sudut membulat yang rapi dan profesional: kartu informasi dan panel formulir menggunakan radius `12 px` (`md`), tombol dan kolom input menggunakan `8 px` (`DEFAULT`), sedangkan lencana status (*badge*) dan *chip* filter menggunakan bentuk kapsul penuh (`full`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat cepat, fungsional, dan tidak mengganggu alur baca. Perubahan status tombol, tautan, dan sorotan kartu berlangsung dalam `120 ms` menggunakan kurva `ease-out`, sedangkan kemunculan modal atau laci navigasi seluler berlangsung dalam `220 ms` dengan kurva perlambatan halus. Tidak ada animasi berulang tanpa tujuan.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 150ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada suara:** Formal-hangat, informatif, dan suportif—menggunakan bahasa Indonesia baku yang mudah dipahami mahasiswa maupun mitra industri.
- **Kapitalisasi:** *Sentence case* untuk judul bagian, label formulir, dan tombol aksi; *Title Case* hanya untuk nama lembaga, program studi, dan jabatan.
- **Label tombol:** Gunakan kata kerja yang jelas dan spesifik, seperti *Cari Lowongan*, *Lamar Sekarang*, *Simpan Perubahan*, dan *Tambah Data*.
- **Format data:** Tanggal menggunakan format Indonesia (`26 Desember 2026`), gaji menggunakan format Rupiah dengan pemisah titik (`Rp 8.500.000`), dan tahun lulus menggunakan empat digit (`2024`).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
