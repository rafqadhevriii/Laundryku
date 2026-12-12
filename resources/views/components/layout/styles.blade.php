<!-- Shared application CSS is native inline CSS; Tailwind CDN only supplies utility classes. -->
<style>

/* ===== INLINE APP CSS: resources\css\tokens.css ===== */

/* Laundryku — Design Tokens
   SATU-SATUNYA sumber nilai desain. Tidak ada file lain yang boleh
   mendefinisikan ulang token ini.

   Arah desain: Ocean Blue Compact Bento Dashboard.
   Palette di bawah ini WAJIB — jangan diubah tanpa persetujuan pemilik. */

:root {
    /* ============ Palet Ocean Blue ============ */
    --deep-ocean:   #083A64;
    --ocean-blue:   #194E7E;
    --primary-blue: #1872C3;
    --sky-blue:     #62B5E7;
    --cyan:         #38B9CF;
    --aqua-mint:    #95DDE2;

    --bg-page:      #E8EEF5;
    --surface:      #FFFFFF;
    --soft-surface: #F1F6FD;
    --primary-soft: #E4EDF9;

    --border-soft:  #D7E2ED;

    --ink-primary:   #142C46;
    --ink-secondary: #52677D;
    --ink-muted:     #61758A;

    /* ============ Semantik ============ */
    --color-primary: var(--primary-blue);
    --color-primary-hover: #145D9F;
    --color-primary-active: #194E7E;
    --color-primary-soft: var(--primary-soft);

    --text-primary: var(--ink-primary);
    --text-secondary: var(--ink-secondary);
    --text-muted: var(--ink-muted);
    --text-inverse: #ffffff;

    --surface-default: var(--surface);
    --surface-subtle: var(--soft-surface);
    --surface-page: var(--bg-page);
    --surface-accent: var(--primary-soft);

    --hover-surface: #EDF3FA;
    --input-border: #C5D3E1;
    --sidebar-text-secondary: #B9D9F2;

    --border-default: var(--border-soft);
    --border-strong: var(--input-border);
    --border-focus: var(--primary-blue);

    /* Status — selalu dipakai bersama teks/ikon, bukan warna saja. */
    --status-success: #15803D;
    --status-success-bg: #DDF4ED;
    --status-warning: #A16207;
    --status-warning-bg: #FFF1DB;
    --status-danger: #B91C1C;
    --status-danger-bg: #FEECEC;
    --status-info: var(--primary-blue);
    --status-info-bg: var(--primary-soft);

    /* ============ Gradient wajib ============ */
    --gradient-sidebar: linear-gradient(180deg, #194E7E 0%, #083A64 100%);
    --gradient-primary-stat: linear-gradient(135deg, #244168 0%, #1872C3 100%);
    --gradient-hero: linear-gradient(120deg, #F1F6FD 0%, #B9D9F2 100%);

    /* ============ Tipografi ============ */
    --font-sans: ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
    --font-mono: "JetBrains Mono", ui-monospace, "Consolas", monospace;

    --text-xs: 11px;
    --text-sm: 12px;
    --text-base: 13px;
    --text-lg: 16px;
    --text-xl: 20px;
    --text-2xl: 22px;

    --weight-regular: 400;
    --weight-medium: 500;
    --weight-semibold: 600;
    --weight-bold: 700;

    --leading-tight: 1.25;
    --leading-normal: 1.55;

    --tracking-tight: -0.015em;
    --tracking-wide: 0.04em;

    /* ============ Spasi (skala 4px) ============ */
    --space-1: 4px;
    --space-2: 8px;
    --space-3: 12px;
    --space-4: 16px;
    --space-5: 20px;
    --space-6: 24px;
    --space-8: 32px;
    --space-10: 40px;

    /* ============ Radius ============ */
    --radius-xs: 6px;
    --radius-sm: 6px;      /* tombol & input */
    --radius-md: 8px;
    --radius-lg: 12px;     /* kartu */
    --radius-xl: 14px;
    --radius-bento: 14px;  /* hero & bento utama */
    --radius-input: 8px;
    --radius-badge: 8px;

    /* Grafik: satu stroke, hairline konsisten, tidak berserakan di pages.css. */
    --chart-stroke: #1872C3;
    --border-hairline: rgba(24, 114, 195, 0.12);
    --radius-pill: 999px;

    /* ============ Bayangan — subtle, kebiruan ============ */
    --shadow-card: 0 2px 8px rgba(20, 44, 70, 0.04);
    --shadow-hover: 0 4px 12px rgba(20, 44, 70, 0.08);
    --shadow-dropdown: 0 8px 24px rgba(20, 44, 70, 0.12);
    --shadow-sm: var(--shadow-card);
    --shadow-md: var(--shadow-hover);
    --shadow-lg: var(--shadow-dropdown);
    --shadow-focus: 0 0 0 3px rgba(24, 114, 195, 0.22);

    /* ============ Ikon ============ */
    --icon-sm: 16px;
    --icon-md: 18px;
    --icon-stroke: 1.75;

    /* ============ Z-index ============ */
    --z-sidebar: 20;
    --z-topbar: 30;
    --z-dropdown: 40;
    --z-toast: 70;

    /* ============ Gerak ============ */
    --duration-instant: 90ms;
    --duration-fast: 120ms;
    --duration-base: 180ms;
    --duration-modal: 300ms;
    --duration-sidebar: 300ms;
    --duration-shimmer: 1500ms;

    --ease-standard: cubic-bezier(0.2, 0.8, 0.2, 1);
    --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
    --ease-in-out: cubic-bezier(0.65, 0, 0.35, 1);

    /* ============ Tata letak ============ */
    /* Single source of truth: lebar sidebar aktif.
       .app-shell, .sidebar, dan topbar semuanya membaca variabel ini. */
    --sidebar-width: 200px;
    --sidebar-width-collapsed: 72px;
    --sidebar-active-width: var(--sidebar-width);
    --topbar-height: 56px;
    --container-max: 1600px;
}

/* Hormati preferensi pengguna: matikan semua gerak. */
@media (prefers-reduced-motion: reduce) {
    :root {
        --duration-instant: 1ms;
        --duration-fast: 1ms;
        --duration-base: 1ms;
        --duration-modal: 1ms;
        --duration-sidebar: 1ms;
        --duration-shimmer: 1ms;
    }
}


/* ===== INLINE APP CSS: resources\css\base.css ===== */

/* Laundryku — Base
   Reset ringan, tipografi dasar, dan kerangka halaman.
   Tidak ada warna literal: semua lewat token. */

*, *::before, *::after {
    box-sizing: border-box;
}

html {
    -webkit-text-size-adjust: 100%;
    scroll-behavior: smooth;
}

@media (prefers-reduced-motion: reduce) {
    html { scroll-behavior: auto; }
}

body {
    margin: 0;
    font-family: var(--font-sans);
    font-size: var(--text-base);
    line-height: var(--leading-normal);
    color: var(--text-primary);
    background: var(--surface-page);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

h1, h2, h3, h4, h5, h6 {
    margin: 0;
    font-weight: var(--weight-semibold);
    line-height: var(--leading-tight);
    letter-spacing: var(--tracking-tight);
    color: var(--text-primary);
}

/* Judul halaman memakai satu ukuran di seluruh aplikasi (lihat .page-heading h1). */
h1 { font-size: 18px; }
h2 { font-size: var(--text-xl); }
h3 { font-size: var(--text-lg); }

p { margin: 0; }

ul, ol { margin: 0; padding: 0; }
li { list-style: none; }

a {
    color: var(--color-primary);
    text-decoration: none;
    transition: color var(--duration-fast) var(--ease-standard);
}

a:hover { color: var(--color-primary-hover); }

img, svg { display: block; max-width: 100%; }
svg { flex-shrink: 0; }

button, input, select, textarea {
    font: inherit;
    color: inherit;
}

/* Semua ikon satu ukuran & ketebalan. */
.icon {
    width: var(--icon-md);
    height: var(--icon-md);
    stroke-width: var(--icon-stroke);
    flex-shrink: 0;
}

/* ============ Fokus ============ */
:focus-visible {
    outline: 2px solid var(--border-focus);
    outline-offset: 2px;
    border-radius: var(--radius-xs);
}

/* ============ Aksesibilitas ============ */
.sr-only {
    position: absolute;
    width: 1px; height: 1px;
    padding: 0; margin: -1px;
    overflow: hidden;
    clip: rect(0 0 0 0);
    white-space: nowrap;
    border: 0;
}

.skip-link {
    position: absolute;
    top: -100px;
    left: var(--space-4);
    z-index: var(--z-toast);
    padding: var(--space-2) var(--space-4);
    color: var(--text-inverse);
    background: var(--color-primary);
    border-radius: var(--radius-sm);
    transition: top var(--duration-fast) var(--ease-standard);
}

.skip-link:focus {
    top: var(--space-3);
}

/* ============ Kerangka ============ */
.app-shell {
    display: grid;
    grid-template-columns: var(--sidebar-active-width) minmax(0, 1fr);
    min-height: 100vh;
    min-height: 100dvh;
}

.workspace {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.main {
    flex: 1;
    width: 100%;
    max-width: var(--container-max);
    /* Satu deklarasi padding, bukan dua yang saling menimpa. */
    padding: var(--space-3) var(--space-4) var(--space-4);
}

/* ============ Judul halaman ============ */
.page-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--space-3);
    margin-bottom: var(--space-3);
    flex-wrap: wrap;
}

.page-heading h1 {
    font-size: 18px;
    font-weight: var(--weight-bold);
    letter-spacing: -0.01em;
}

.page-heading .eyebrow {
    font-size: var(--text-xs);
    font-weight: var(--weight-semibold);
    letter-spacing: var(--tracking-wide);
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: var(--space-1);
}

/* ============ Tumpukan & grid ============ */
.module-stack {
    display: grid;
    /* Kolom tunggal eksplisit: tanpa ini kolom mengikuti lebar konten
       terlebar, sehingga kartu berisi teks panjang melebarkan halaman. */
    grid-template-columns: minmax(0, 1fr);
    gap: 14px;
}

.module-stack > .section-spaced { margin-top: 0; }

.module-split {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr));
    gap: var(--space-5);
}

.grid {
    display: grid;
    gap: var(--space-4);
}

/* ============ Tabel ============ */
table {
    width: 100%;
    border-collapse: collapse;
}

/* Padding sel diatur agar baris tabel setinggi 44–46px. */
th, td {
    padding: 9px var(--space-3);
    text-align: left;
    vertical-align: middle;
}

thead th {
    font-size: var(--text-sm);
    font-weight: var(--weight-semibold);
    color: var(--text-secondary);
    white-space: nowrap;
    background: var(--surface-subtle);
}

tbody tr {
    height: 44px;
    border-bottom: 1px solid var(--border-default);
}

tbody tr:last-child { border-bottom: 0; }

.table-wrap {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.number-cell, .money {
    text-align: right;
    font-variant-numeric: tabular-nums;
}

.cell-subtext {
    display: block;
    margin-top: 2px;
    font-size: var(--text-sm);
    font-weight: var(--weight-regular);
    color: var(--text-muted);
}

/* ============ Responsif ============ */
@media (max-width: 1024px) {
    .app-shell {
        grid-template-columns: minmax(0, 1fr);
    }

    .main {
        padding: var(--space-4);
    }
}

@media (max-width: 640px) {
    .main {
        padding: var(--space-3);
    }

    .page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    th, td {
        padding: var(--space-2) var(--space-3);
    }
}


/* ===== INLINE APP CSS: resources\css\components.css ===== */

/* Laundryku — Komponen
   Satu definisi per komponen. Varian ditulis dengan dua kelas (.btn.btn-ghost)
   agar tidak pernah kalah oleh lapisan lain. */

/* ============ Tombol ============ */
.btn,
button.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-2);
    min-height: 36px;
    padding: 0 12px;
    font-family: inherit;
    font-size: var(--text-base);
    font-weight: var(--weight-semibold);
    line-height: 1;
    color: var(--text-inverse);
    background: var(--color-primary);
    border: 1px solid transparent;
    border-radius: var(--radius-md);
    cursor: pointer;
    white-space: nowrap;
    user-select: none;
    /* Properti eksplisit — jangan transition: all. */
    transition:
        background-color var(--duration-fast) var(--ease-standard),
        border-color var(--duration-fast) var(--ease-standard),
        box-shadow var(--duration-fast) var(--ease-standard),
        transform var(--duration-instant) var(--ease-standard);
}

.btn:hover {
    background: var(--color-primary-hover);
    box-shadow: var(--shadow-sm);
}

.btn:active {
    background: var(--color-primary-active);
    transform: scale(0.98);
}

.btn:focus-visible {
    outline: none;
    box-shadow: var(--shadow-focus);
}

.btn:disabled,
.btn[aria-disabled="true"] {
    opacity: 0.5;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}

.btn .icon {
    width: var(--icon-md);
    height: var(--icon-md);
    transition: transform var(--duration-fast) var(--ease-standard);
}

/* Varian sekunder */
.btn.btn-secondary,
.btn.btn-ghost {
    color: var(--text-primary);
    background: var(--surface-default);
    border-color: var(--border-strong);
}

.btn.btn-secondary:hover,
.btn.btn-ghost:hover {
    color: var(--color-primary);
    background: var(--color-primary-soft);
    border-color: var(--color-primary);
}

.btn.btn-ghost {
    border-color: transparent;
    background: transparent;
}

.btn.btn-ghost:hover { background: var(--surface-subtle); border-color: transparent; }

.btn.btn-danger {
    color: var(--text-inverse);
    background: var(--status-danger);
}

.btn.btn-danger:hover { background: #a02a2a; }

.btn.btn-lg {
    min-height: 44px;
    padding: 0 var(--space-5);
    font-size: var(--text-lg);
}

/* Loading: spinner menggantikan label, ukuran tombol tidak berubah. */
.btn.is-loading {
    pointer-events: none;
    color: transparent;
    position: relative;
}

.btn.is-loading::after {
    content: "";
    position: absolute;
    width: 16px; height: 16px;
    border: 2px solid currentColor;
    border-top-color: transparent;
    border-radius: 50%;
    color: var(--text-inverse);
    animation: spin 700ms linear infinite;
}

.btn.btn-secondary.is-loading::after,
.btn.btn-ghost.is-loading::after {
    color: var(--color-primary);
}

/* ============ Kartu ============ */
.card {
    padding: var(--space-4);
    background: var(--surface-default);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-lg);
}

/* Hanya kartu yang benar-benar bisa diklik yang diberi hover naik. */
.card.is-interactive {
    cursor: pointer;
    transition:
        transform var(--duration-base) var(--ease-out),
        box-shadow var(--duration-base) var(--ease-standard),
        border-color var(--duration-base) var(--ease-standard);
}

.card.is-interactive:hover {
    transform: translateY(-2px);
    border-color: var(--color-primary);
    box-shadow: var(--shadow-md);
}

.card.is-interactive:active { transform: translateY(0); }

/* ============ Judul bagian ============ */
.section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--space-3);
    margin-bottom: var(--space-4);
    flex-wrap: wrap;
}

.section-header h2 {
    font-size: var(--text-lg);
    font-weight: var(--weight-semibold);
}

.section-header p {
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.section-actions {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    margin-left: auto;
}

.result-count {
    margin-bottom: var(--space-3);
    font-size: var(--text-sm);
    color: var(--text-muted);
}

/* ============ Form ============ */
.field {
    display: grid;
    gap: 5px;
}

label {
    font-size: var(--text-sm);
    font-weight: var(--weight-medium);
    color: var(--text-secondary);
}

input, select, textarea {
    width: 100%;
    min-height: 36px;
    padding: 6px var(--space-3);
    font-size: var(--text-base);
    color: var(--text-primary);
    background: var(--surface-default);
    border: 1px solid var(--border-strong);
    border-radius: var(--radius-sm);
    transition:
        border-color var(--duration-fast) var(--ease-standard),
        box-shadow var(--duration-fast) var(--ease-standard);
}

textarea { min-height: 88px; resize: vertical; }

/* Select memakai panah sendiri, bukan kontrol bawaan peramban
   yang tampil beda di tiap sistem operasi. */
select { appearance: auto; cursor: pointer; }

input:hover, select:hover, textarea:hover { border-color: var(--text-muted); }

input:focus-visible, select:focus-visible, textarea:focus-visible {
    outline: none;
    border-color: var(--color-primary);
    box-shadow: var(--shadow-focus);
}

input[aria-invalid="true"],
select[aria-invalid="true"],
textarea[aria-invalid="true"] {
    border-color: var(--status-danger);
}

input:disabled, select:disabled, textarea:disabled {
    background: var(--surface-subtle);
    color: var(--text-muted);
    cursor: not-allowed;
}

.form-row,
.module-form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: var(--space-4);
}.form-actions,
.order-filters,
.module-search .form-actions {
    display: flex;
    align-items: flex-end;
    gap: var(--space-3);
    flex-wrap: wrap;
}

input[type="checkbox"],
input[type="radio"] {
    width: 18px;
    min-height: 18px;
    accent-color: var(--color-primary);
    cursor: pointer;
}

/* ============ Badge status ============ */
/* Bentuk: titik + teks. Warna bukan satu-satunya penanda. */
.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 22px;
    padding: 0 8px;
    font-size: var(--text-xs);
    font-weight: var(--weight-medium);
    line-height: 1;
    color: var(--text-secondary);
    background: var(--hover-surface);
    border-radius: var(--radius-badge);
    white-space: nowrap;
}

.status-badge .status-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: currentColor;
    flex-shrink: 0;
}

.status-badge.status-success { color: var(--status-success); background: var(--status-success-bg); }
.status-badge.status-warning { color: var(--status-warning); background: var(--status-warning-bg); }
.status-badge.status-danger  { color: var(--status-danger);  background: var(--status-danger-bg); }
.status-badge.status-info    { color: var(--status-info);    background: var(--status-info-bg); }
.status-badge.status-neutral { color: var(--text-secondary); background: var(--surface-subtle); }

/* ============ Feedback (x-ui.alert) ============ */
/* Komponen memakai kelas .feedback; .alert lama sudah tidak dipakai. */
.feedback {
    display: flex;
    align-items: flex-start;
    gap: var(--space-3);
    padding: var(--space-3) var(--space-4);
    font-size: var(--text-sm);
    font-weight: var(--weight-medium);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-md);
    background: var(--surface-subtle);
    color: var(--text-secondary);
}

.feedback .icon { width: 18px; height: 18px; flex-shrink: 0; margin-top: 1px; }

.feedback-success { color: var(--status-success); background: var(--status-success-bg); border-color: transparent; }
.feedback-error   { color: var(--status-danger);  background: var(--status-danger-bg);  border-color: transparent; }
.feedback-warning { color: var(--status-warning); background: var(--status-warning-bg); border-color: transparent; }

.error {
    font-size: var(--text-sm);
    color: var(--status-danger);
}

/* ============ KPI ============ */
.kpi-card {
    display: flex;
    flex-direction: column;
    gap: var(--space-1);
    padding: var(--space-4);
    background: var(--surface-default);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-lg);
}

.kpi-card.is-interactive {
    cursor: pointer;
    transition:
        transform var(--duration-base) var(--ease-out),
        border-color var(--duration-base) var(--ease-standard),
        box-shadow var(--duration-base) var(--ease-standard);
}

.kpi-card.is-interactive:hover {
    transform: translateY(-2px);
    border-color: var(--color-primary);
    box-shadow: var(--shadow-md);
}

.kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--space-2);
}

.kpi-top p {
    font-size: var(--text-sm);
    font-weight: var(--weight-medium);
    color: var(--text-secondary);
    margin: 0;
    /* Label panjang boleh dua baris; angka tetap duduk di baseline yang sama.
       line-height 1.3 dan tanpa padding agar 1 atau 2 baris sama-sama 2 baris. */
    line-height: 1.3;
    padding: 0;
    min-height: calc(var(--text-sm) * 1.3 * 2);
}

.kpi-icon {
    display: grid;
    place-items: center;
    width: 28px; height: 28px;
    color: var(--color-primary);
    background: var(--color-primary-soft);
    border-radius: var(--radius-sm);
}

.kpi-icon .icon { width: var(--icon-sm); height: var(--icon-sm); }

.kpi-number {
    font-size: var(--text-2xl);
    font-weight: var(--weight-bold);
    font-variant-numeric: tabular-nums;
    color: var(--text-primary);
    margin: 0;
}

.kpi-context {
    min-height: 18px;
    font-size: var(--text-sm);
    color: var(--text-muted);
    margin: 0;
}

/* ============ Empty state ============ */
.empty-state {
    display: grid;
    place-items: center;
    gap: var(--space-3);
    padding: var(--space-10) var(--space-4);
    text-align: center;
}

.empty-state-icon {
    display: grid;
    place-items: center;
    width: 48px; height: 48px;
    color: var(--text-muted);
    background: var(--surface-subtle);
    border-radius: var(--radius-xl);
}

.empty-state strong {
    font-size: var(--text-lg);
    font-weight: var(--weight-semibold);
}

.empty-state p {
    max-width: 42ch;
    font-size: var(--text-base);
    color: var(--text-muted);
}

/* ============ Pagination ============ */
.pagination {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    margin-top: var(--space-4);
    flex-wrap: wrap;
}

.pagination a,
.pagination span {
    display: inline-grid;
    place-items: center;
    min-width: 34px;
    height: 34px;
    padding: 0 var(--space-2);
    font-size: var(--text-sm);
    color: var(--text-secondary);
    background: var(--surface-default);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-sm);
}

.pagination a:hover {
    color: var(--color-primary);
    border-color: var(--color-primary);
}

/* ============ Modal ============ */
dialog {
    padding: 0;
    border: 0;
    background: transparent;
    max-width: calc(100vw - 2 * var(--space-4));
}

/* Dialog wajib tersembunyi sampai showModal() dipanggil. */
dialog:not([open]) { display: none; }

dialog::backdrop {
    background: rgba(14, 28, 51, 0.42);
}

.action-confirmation {
    display: grid;
    gap: var(--space-3);
    width: min(420px, calc(100vw - 2 * var(--space-4)));
    padding: var(--space-5);
    margin: auto;
    background: var(--surface-default);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-lg);
    animation: modal-in var(--duration-modal) var(--ease-out) both;
}

.confirmation-icon {
    display: grid;
    place-items: center;
    width: 40px; height: 40px;
    color: var(--status-warning);
    background: var(--status-warning-bg);
    border-radius: var(--radius-md);
}

.action-confirmation h2 {
    font-size: var(--text-lg);
    color: var(--text-primary);
}

#confirmation-description {
    font-size: var(--text-base);
    line-height: var(--leading-normal);
    color: var(--text-secondary);
}

#confirmation-description:empty { display: none; }

.confirmation-actions {
    display: flex;
    gap: var(--space-2);
    justify-content: flex-end;
    margin-top: var(--space-1);
}

/* ============ Komponen kecil lain ============ */
.drawer-close {
    margin-left: auto;
}

.branch-apply { justify-self: start; }

/* Label kelompok navigasi: kontras di atas gradient sidebar. */
.nav-heading {
    padding: 0 10px 6px;
    font-size: 10px;
    font-weight: var(--weight-semibold);
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--sidebar-text-secondary);
}

@media (max-width: 640px) {
    .btn { min-height: 44px; }  /* target sentuh nyaman */
}


/* ===== INLINE APP CSS: resources\css\shell.css ===== */

/* Laundryku — Shell
   Sidebar, topbar, navigasi. Satu definisi, tidak ditimpa lapisan lain. */

/* ============ Sidebar ============ */
.sidebar {
    position: sticky;
    top: 0;
    align-self: start;
    height: 100vh;
    height: 100dvh;
    /* Satu sumber lebar: variabel aktif mengikuti state ciut/lebar.
       min-width:0 wajib agar grid item boleh menyusut di bawah lebar isinya. */
    width: var(--sidebar-active-width);
    min-width: 0;
    overflow-x: clip;
    overflow-y: auto;
    transition: width var(--duration-sidebar) var(--ease-standard);
    padding: 0 0 var(--space-4);
    background: var(--gradient-sidebar);
    border-right: 0;
    z-index: var(--z-sidebar);
    scrollbar-width: thin;
    scrollbar-color: rgba(255, 255, 255, 0.25) transparent;
}

.sidebar::-webkit-scrollbar { width: 6px; }
.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.22);
    border-radius: var(--radius-pill);
}

/* Branding = tombol ciutkan. Seluruh area bisa diklik. */
.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    width: calc(100% - 20px);
    margin: 10px 10px 14px;
    padding: 10px;
    font-family: var(--font-sans);
    color: #FFFFFF;
    text-align: left;
    background: transparent;
    border: 0;
    border-radius: var(--radius-md);
    cursor: pointer;
    transition:
        background-color var(--duration-base) var(--ease-standard),
        transform var(--duration-fast) var(--ease-standard);
}

.sidebar-brand:hover { background: rgba(255, 255, 255, 0.10); }

.sidebar-brand:active { transform: scale(0.98); }

.sidebar-brand:focus-visible {
    outline: none;
    box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.45);
}

.brand-mark {
    width: 28px;
    height: 28px;
    flex-shrink: 0;
}

.brand-word {
    font-size: 16px;
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.01em;
    white-space: nowrap;
}

.sidebar-nav {
    display: grid;
    gap: 2px;
    padding: 0 10px;
}

/* ============ Tautan navigasi ============ */
.nav-link,
.nav-group-title {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 10px;
    min-height: 36px;
    font-size: var(--text-base);
    font-weight: var(--weight-medium);
    color: rgba(255, 255, 255, 0.72);
    border-radius: var(--radius-md);
    cursor: pointer;
    transition:
        background-color var(--duration-fast) var(--ease-standard),
        color var(--duration-fast) var(--ease-standard);
}

.nav-link .icon,
.nav-group-title .icon {
    width: var(--icon-md);
    height: var(--icon-md);
    color: rgba(255, 255, 255, 0.62);
    transition: color var(--duration-fast) var(--ease-standard);
}

.nav-link:hover,
.nav-group-title:hover {
    color: #fff;
    background: rgba(255, 255, 255, 0.10);
}

.nav-link:hover .icon,
.nav-group-title:hover .icon { color: #fff; }

/* Menu aktif: bidang putih transparan, teks terang. */
.nav-link.is-active,
.nav-link[aria-current="page"] {
    color: #fff;
    background: rgba(255, 255, 255, 0.16);
    font-weight: var(--weight-semibold);
}

.nav-link.is-active .icon,
.nav-link[aria-current="page"] .icon { color: #fff; }

.nav-link.is-active::before,
.nav-link[aria-current="page"]::before {
    content: "";
    position: absolute;
    left: 0;
    top: 50%;
    width: 3px;
    height: 16px;
    background: var(--aqua-mint);
    border-radius: 0 var(--radius-xs) var(--radius-xs) 0;
    transform: translateY(-50%);
}

.nav-current { display: none; }

/* Grup lipat */
.nav-group > summary {
    list-style: none;
    display: flex;
    align-items: center;
}

.nav-group > summary::-webkit-details-marker { display: none; }

.nav-group .chevron {
    margin-left: auto;
    width: 14px; height: 14px;
    color: rgba(255, 255, 255, 0.55);
    transition: transform var(--duration-base) var(--ease-standard);
}

.nav-group[open] > summary .chevron { transform: rotate(90deg); }

.nav-group-links {
    display: grid;
    gap: 1px;
    margin: 2px 0 4px 18px;
    padding-left: 10px;
    border-left: 1px solid rgba(255, 255, 255, 0.16);
}

.nav-group-links .nav-link {
    min-height: 30px;
    font-size: var(--text-sm);
    color: rgba(255, 255, 255, 0.64);
}

/* ============ Topbar ============ */
.topbar,
.topbar {
    position: sticky;
    top: 0;
    z-index: var(--z-topbar);
    display: flex;
    align-items: center;
    gap: var(--space-4);
    min-height: var(--topbar-height);
    padding: 0 var(--space-6);
    background: rgba(255, 255, 255, 0.88);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid var(--border-default);
}

.topbar-location {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    margin-right: auto;
    min-width: 0;
}

.context-chip {
    display: inline-flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-1) var(--space-3);
    font-size: var(--text-sm);
    font-weight: var(--weight-medium);
    color: var(--text-secondary);
    background: var(--surface-subtle);
    border: 1px solid transparent;
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition:
        background-color var(--duration-fast) var(--ease-standard),
        border-color var(--duration-fast) var(--ease-standard);
}

.context-chip:hover {
    color: var(--text-primary);
    border-color: var(--border-strong);
}

/* Pencarian */
.studio-quick-search {
    position: relative;
    display: flex;
    align-items: center;
    flex: 1 1 240px;
    max-width: 360px;
    min-width: 0;
}

/* Satu container utuh: input mengisi penuh form, ikon & kbd duduk di atasnya.
   flex-basis 100% wajib — flex item tidak menyusut ke "width: 100%" saja. */
.studio-quick-search input {
    flex: 1 1 100%;
    width: 100%;
    min-width: 0;
    min-height: 36px;
    padding-left: var(--space-8);
    padding-right: var(--space-8);
    font-size: var(--text-base);
    background: var(--soft-surface);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-input);
}

.studio-quick-search input:focus-visible { background: var(--surface); }

.studio-quick-search input:focus { background: var(--surface-default); }

/* Ikon di dalam field: posisi absolut agar tidak memakan lebar input. */
.studio-quick-search > .icon {
    position: absolute;
    left: 11px;
    width: var(--icon-sm);
    height: var(--icon-sm);
    color: var(--text-muted);
    pointer-events: none;
}

.studio-quick-search kbd {
    position: absolute;
    right: var(--space-2);
    display: grid;
    place-items: center;
    min-width: 20px;
    height: 20px;
    padding: 0 4px;
    font-family: var(--font-mono);
    font-size: 11px;
    color: var(--text-muted);
    background: var(--surface-default);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-xs);
    pointer-events: none;
}

/* Jam */
.topbar-live-clock {
    display: grid;
    gap: 1px;
    flex-shrink: 0;
    padding-right: var(--space-3);
    border-right: 1px solid var(--border-default);
    text-align: right;
    font-variant-numeric: tabular-nums;
}

.topbar-live-clock [data-clock-date] {
    font-size: var(--text-xs);
    font-weight: var(--weight-medium);
    color: var(--text-muted);
}

.topbar-live-clock [data-clock-time] {
    font-size: var(--text-base);
    font-weight: var(--weight-bold);
    color: var(--text-primary);
}

/* Profil */
.profile-trigger {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    padding: var(--space-1) var(--space-2);
    background: transparent;
    border: 0;
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: background-color var(--duration-fast) var(--ease-standard);
}

.profile-trigger:hover { background: var(--surface-subtle); }

.profile-trigger .avatar {
    display: grid;
    place-items: center;
    width: 32px; height: 32px;
    font-size: var(--text-sm);
    font-weight: var(--weight-bold);
    color: var(--color-primary);
    background: var(--color-primary-soft);
    border-radius: var(--radius-pill);
    flex-shrink: 0;
}

.profile-trigger .profile-name {
    font-size: var(--text-sm);
    font-weight: var(--weight-semibold);
    line-height: 1.2;
}

/* Wordmark topbar hanya untuk layar sempit; di desktop logo sidebar sudah ada. */
.studio-mobile-wordmark {
    display: none;
    font-weight: var(--weight-bold);
    color: var(--text-primary);
}

/* ============ Navigasi mobile ============ */
/* Spesifisitas dinaikkan (.topbar ...) agar tidak ditimpa .icon-button generik. */
.topbar .mobile-menu-button {
    display: none;
    align-items: center;
    justify-content: center;
    width: 40px; height: 40px;
    color: var(--text-secondary);
    background: transparent;
    border: 0;
    border-radius: var(--radius-sm);
    cursor: pointer;
}

.mobile-menu-button:hover { background: var(--surface-subtle); }

.mobile-navigation,
.navigation-fallback {
    display: none;
}

.mobile-navigation[open] {
    display: block;
}

/* ============ Drawer mobile ============ */
.mobile-navigation {
    position: fixed;
    inset: 0 auto 0 0;
    width: min(280px, 82vw);
    padding: var(--space-4) var(--space-3);
    margin: 0;
    background: var(--surface-accent);
    border: 0;
    border-right: 1px solid var(--border-default);
    overflow-y: auto;
    animation: drawer-in var(--duration-sidebar) var(--ease-out) both;
}

.mobile-navigation::backdrop {
    background: rgba(14, 28, 51, 0.42);
}

/* ============ Responsif ============ */
@media (max-width: 1024px) {
    .sidebar.sidebar-desktop {
        display: none;
    }

    .topbar .mobile-menu-button {
        display: inline-grid;
    }

    .topbar,
    .topbar {
        padding: 0 var(--space-4);
        gap: var(--space-3);
    }

    .topbar-live-clock { display: none; }

    .studio-quick-search { max-width: none; }

    .studio-mobile-wordmark { display: inline; }
}

@media (max-width: 640px) {
    .topbar,
    .topbar {
        min-height: 56px;
        padding: 0 var(--space-3);
    }

    .studio-quick-search kbd { display: none; }.profile-trigger .profile-name { display: none; }
}

@media (prefers-reduced-motion: reduce) {
    .mobile-navigation { animation: none; }
}

/* ============ Sidebar collapsed (72px) ============ */
/* State diset di <html> oleh skrip inline agar tidak berkedip saat reload.
   Cukup ubah SATU variabel: sidebar, grid shell, dan topbar ikut menyesuaikan. */
/* Default ada di tokens.css (:root). Di sini hanya override saat ciut,
   dengan tambahan :root agar spesifisitasnya pasti lebih tinggi. */
:root.is-sidebar-collapsed,
html.is-sidebar-collapsed,
.is-sidebar-collapsed {
    --sidebar-active-width: var(--sidebar-width-collapsed);
}

.app-shell {
    transition: grid-template-columns var(--duration-sidebar) var(--ease-standard);
}

/* Ciut: hanya ikon logo, terpusat. */
.is-sidebar-collapsed .sidebar-brand {
    justify-content: center;
    width: calc(100% - 16px);
    margin: 10px 8px 14px;
    padding: 8px;
}

.is-sidebar-collapsed .brand-word { display: none; }

/* Saat ciut: label dan teks menu disembunyikan. */
.is-sidebar-collapsed .nav-heading,
.is-sidebar-collapsed .nav-link span:not(.nav-current),
.is-sidebar-collapsed .nav-group-title span,
.is-sidebar-collapsed .nav-group .chevron,
.is-sidebar-collapsed .nav-group > summary > .icon:last-child,
.is-sidebar-collapsed .nav-group-links {
    display: none;
}

/* Submenu saat ciut butuh label: sidebar melebar sementara (.is-sidebar-peek
   ditambahkan JS saat grup submenu dibuka atau difokus). Tanpa ini, menu
   Operasional/Laporan/Pengaturan hanya tampil sebagai ikon tanpa nama. */
.is-sidebar-collapsed.is-sidebar-peek { --sidebar-active-width: var(--sidebar-width); }

.is-sidebar-collapsed.is-sidebar-peek .brand-word,
.is-sidebar-collapsed.is-sidebar-peek .nav-heading,
.is-sidebar-collapsed.is-sidebar-peek .nav-link span:not(.nav-current),
.is-sidebar-collapsed.is-sidebar-peek .nav-group-title span,
.is-sidebar-collapsed.is-sidebar-peek .nav-group .chevron {
    display: revert;
}

/* Isi submenu ikut tampil saat sidebar melebar sementara. */
.is-sidebar-collapsed.is-sidebar-peek .nav-group-links { display: grid; }

.is-sidebar-collapsed.is-sidebar-peek .nav-link,
.is-sidebar-collapsed.is-sidebar-peek .nav-group-title {
    justify-content: flex-start;
    padding: 0 10px;
    gap: 9px;
}

/* Tooltip nama menu saat ciut. Label diambil dari data-label di markup.
   position: fixed agar tidak menambah scrollWidth sidebar. */
.is-sidebar-collapsed .nav-link::after,
.is-sidebar-collapsed .nav-group-title::after {
    content: attr(data-label);
    position: fixed;
    left: calc(var(--sidebar-active-width) + 8px);
    z-index: var(--z-dropdown);
    padding: 5px 9px;
    font-size: var(--text-xs);
    font-weight: var(--weight-medium);
    color: var(--deep-ocean);
    background: var(--surface);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-sm);
    box-shadow: var(--shadow-card);
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity var(--duration-fast) var(--ease-standard);
}

.is-sidebar-collapsed .nav-link:hover::after,
.is-sidebar-collapsed .nav-link:focus-visible::after,
.is-sidebar-collapsed .nav-group-title:hover::after,
.is-sidebar-collapsed .nav-group-title:focus-visible::after {
    opacity: 1;
}

/* Tooltip tidak perlu saat sidebar sedang melebar sementara. */
.is-sidebar-collapsed.is-sidebar-peek .nav-link::after,
.is-sidebar-collapsed.is-sidebar-peek .nav-group-title::after { content: none; }




/* ===== INLINE APP CSS: resources\css\pages.css ===== */

/* Laundryku — Halaman & modul
   Gaya khusus domain: dashboard,
pesanan,
pembayaran,
laporan,
profil {
    display: grid;
    gap: 12px;
}

.intro-greeting {
    font-size: var(--text-lg);
    font-weight: var(--weight-medium);
    color: var(--text-secondary);
}.studio-page-primary {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: var(--space-2);
    min-height: 38px;
    padding: 0 var(--space-4);
    font-size: var(--text-base);
    font-weight: var(--weight-semibold);
    color: var(--text-inverse);
    background: var(--color-primary);
    border-radius: var(--radius-md);
    transition:
        background-color var(--duration-fast) var(--ease-standard),
        transform var(--duration-instant) var(--ease-standard);
}.studio-page-primary:hover {
    color: var(--text-inverse);
    background: var(--color-primary-hover);
}.studio-page-primary:active { transform: scale(0.98); }

/* Statistik (dipakai halaman lain) */
.module-kpis {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(150px, 100%), 1fr));
    gap: var(--space-3);
}

.module-kpis-four {
    grid-template-columns: repeat(auto-fit, minmax(min(140px, 100%), 1fr));
}

/* Item grid tidak boleh dipaksa melebar oleh isinya. */
.module-kpis > * { min-width: 0; }

/* ============ Bento Dashboard ============ */
/* Grid asimetris: hero + statistik + analitik, bukan empat kartu identik. */
.bento {
    display: grid;
    grid-template-columns: repeat(var(--bento-cols, 4), 1fr);
    gap: 12px;
}

/* Jumlah kolom mengikuti jumlah kartu yang benar-benar dirender:
   pemilik 4 kartu, kasir 3 kartu. Tidak ada kolom kosong. */
.bento-cols-3 { --bento-cols: 3; }
.bento-cols-4 { --bento-cols: 4; }

/* Statistik utama tetap satu sel: cukup satu angka, tidak perlu membesar. */
.bento-stat-primary .bento-stat-value { font-size: 28px; }

/* ---------- Hero ---------- */
.bento-hero {
    position: relative;
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--space-4);
    padding: 14px 18px;
    min-height: 88px;
    /* Soft gradient biru saja — tanpa pola atau ilustrasi. */
    background:
        radial-gradient(120% 140% at 100% 0%, rgba(98, 181, 231, 0.38) 0%, transparent 58%),
        var(--gradient-hero);
    border: 1px solid #CBE0F2;
    border-radius: var(--radius-bento);
    overflow: hidden;
}

.bento-hero-copy { min-width: 0; }

.bento-hero-title {
    margin-top: 4px;
    font-size: var(--text-2xl);
    font-weight: var(--weight-semibold);
    line-height: 1.25;
    letter-spacing: -0.02em;
    color: var(--deep-ocean);
}

.bento-hero-sub {
    margin-top: 3px;
    font-size: var(--text-base);
    color: var(--ink-secondary);
    max-width: 56ch;
}

/* Tombol hero menyatu dengan gradient: biru tua, tanpa shadow tebal. */
.bento-cta {
    background: var(--ocean-blue);
    box-shadow: none;
}

.bento-cta:hover { background: var(--deep-ocean); }
.bento-cta:active { background: var(--deep-ocean); }
.bento-cta:focus-visible { box-shadow: var(--shadow-focus); }

.bento-hero-action { flex-shrink: 0; margin-left: auto; }

/* ---------- Kartu statistik ---------- */
.bento-stat {
    display: flex;
    flex-direction: column;
    gap: 2px;
    min-width: 0;
    height: 98px;
    padding: 10px 12px;
    justify-content: space-between;
    background: var(--surface);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-bento);
    text-decoration: none;
    transition:
        transform var(--duration-base) var(--ease-out),
        box-shadow var(--duration-base) var(--ease-standard),
        border-color var(--duration-base) var(--ease-standard);
}

.bento-stat:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
    border-color: var(--sky-blue);
}

.bento-stat:active { transform: translateY(0); }

.bento-stat:focus-visible {
    outline: none;
    box-shadow: var(--shadow-focus);
}

.bento-stat-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.bento-stat-label {
    font-size: var(--text-sm);
    font-weight: var(--weight-medium);
    color: var(--ink-secondary);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.bento-stat-value {
    margin-top: 1px;
    font-size: 24px;
    font-weight: var(--weight-semibold);
    font-variant-numeric: tabular-nums;
    letter-spacing: -0.025em;
    line-height: 1.1;
    color: var(--text-primary);
}

/* Indikator aksi: satu pola untuk semua kartu — panah di kanan bawah. */
.bento-stat-foot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    margin-top: auto;
    color: var(--text-muted);
}

.bento-stat-foot .icon {
    width: 14px;
    height: 14px;
    transition: transform var(--duration-fast) var(--ease-standard);
}

.bento-stat:hover .bento-stat-foot .icon { transform: translateX(2px); }

/* Statistik utama: gradient bergradasi, bukan kerangka kartu biasa. */
.bento-stat-primary {
    background: var(--gradient-primary-stat);
    border-color: transparent;
    box-shadow: var(--shadow-card);
}

.bento-stat-primary .bento-stat-label,
.bento-stat-primary .bento-stat-foot { color: rgba(255, 255, 255, 0.78); }
.bento-stat-primary .bento-stat-value { color: #fff; }

.bento-stat-primary:hover {
    border-color: transparent;
    box-shadow: var(--shadow-hover);
}

/* Kotak ikon semantik. */
.bento-icon {
    display: grid;
    place-items: center;
    width: 26px;
    height: 26px;
    flex-shrink: 0;
    border-radius: var(--radius-md);
    background: var(--primary-soft);
    color: var(--primary-blue);
}

.bento-icon .icon { width: 14px; height: 14px; }

.bento-icon-light {
    background: rgba(255, 255, 255, 0.18);
    color: #fff;
}.bento-icon.tone-blue { background: var(--primary-soft); color: var(--primary-blue); }
.bento-icon.tone-warning { background: var(--status-warning-bg); color: var(--status-warning); }
.bento-icon.tone-success { background: var(--status-success-bg); color: var(--status-success); }
.bento-icon.tone-danger  { background: var(--status-danger-bg);  color: var(--status-danger); }
.bento-icon.tone-info    { background: var(--status-info-bg);    color: var(--status-info); }

/* ---------- Panel ---------- */
.bento-panel {
    display: flex;
    flex-direction: column;
    padding: 14px 16px;
    background: var(--surface);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-bento);
    min-width: 0;
}

.bento-panel-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
}

.bento-panel-head h2 {
    font-size: var(--text-lg);
    font-weight: var(--weight-semibold);
    line-height: 1.3;
    color: var(--text-primary);
}

.bento-panel-head p {
    margin-top: 1px;
    font-size: var(--text-xs);
    color: var(--text-muted);
}

.bento-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    flex-shrink: 0;
    font-size: var(--text-sm);
    font-weight: var(--weight-semibold);
    color: var(--primary-blue);
    transition: color var(--duration-fast) var(--ease-standard);
}

.bento-link:hover { color: var(--color-primary-hover); }
.bento-link .icon { width: 13px; height: 13px; }

.bento-chart { grid-column: span 2; }

/* Tanpa panel pendamping, grafik mengisi seluruh baris. */
.bento-chart-wide { grid-column: 1 / -1; }

/* ---------- Grafik area ---------- */
.bento-area {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: 6px;
    flex: 1;
    min-height: 0;
}

.chart-plot {
    position: relative;
    height: 168px;
}

/* SVG digeser 44px ke kanan sebagai ruang label sumbu Y.
   Semua lapisan (svg, titik, label hari) memakai offset yang sama. */
.bento-area-svg,
.chart-points,
.bento-area-days {
    margin-left: 44px;
    width: calc(100% - 44px);
}

.bento-area-svg {
    height: 168px;
    display: block;
}

/* Marker, SVG, and day labels share the same inner plot width. */
.chart-points {
    position: absolute;
    top: 0;
    bottom: 0;
    pointer-events: none;
}

.chart-grid {
    stroke: var(--border-hairline);
    stroke-width: 1;
    shape-rendering: crispEdges;
}

/* Label sumbu Y: HTML, sehingga huruf tidak ikut melar saat SVG di-stretch. */
.chart-yaxis {
    position: absolute;
    left: 0;
    top: 0;
    width: 40px;
    height: 168px;
    pointer-events: none;
    z-index: 1;
}

.chart-yaxis span {
    position: absolute;
    right: 0;
    transform: translateY(-50%);
    font-size: 10px;
    line-height: 1;
    color: var(--text-muted);
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

/* Titik dirender sebagai HTML di atas SVG supaya selalu bulat,
   walau sumbu X grafik melar mengikuti lebar panel. */
.chart-point {
    position: absolute;
    pointer-events: auto;
    width: 22px;
    height: 22px;
    margin-left: -11px;
    margin-top: -11px;
    display: grid;
    place-items: center;
    cursor: pointer;
    outline: none;
    border-radius: 50%;
}

.chart-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: var(--surface);
    border: 2px solid var(--chart-stroke);
    transition:
        transform var(--duration-fast) var(--ease-standard),
        background-color var(--duration-fast) var(--ease-standard);
}

.chart-point:hover .chart-dot,
.chart-point:focus-visible .chart-dot {
    transform: scale(1.35);
    background: var(--chart-stroke);
}

.chart-point:focus-visible {
    box-shadow: 0 0 0 2px var(--sky-blue);
}

/* Tooltip nominal: bekerja untuk hover, sentuh, dan fokus keyboard. */
.chart-tip {
    position: absolute;
    z-index: 5;
    padding: 6px 9px;
    font-size: var(--text-xs);
    font-weight: var(--weight-semibold);
    line-height: 1.35;
    white-space: nowrap;
    max-width: 210px;
    overflow: hidden;
    text-overflow: ellipsis;
    color: var(--surface);
    background: var(--deep-ocean);
    border-radius: var(--radius-sm);
    box-shadow: var(--shadow-md);
    pointer-events: none;
    transform: translate(-50%, -100%);
    top: 0;
    left: 0;
}

.chart-tip[hidden] { display: none; }

/* Day labels are centered directly under their matching data points. */
.bento-area-days {
    position: relative;
    height: 16px;
    flex: none;
    margin-top: 2px;
    margin-bottom: 2px;
    /* Offset 44px diatur bersama .bento-area-svg/.chart-points di atas. */
    font-size: 10px;
    font-weight: var(--weight-medium);
    color: var(--text-muted);
}

/* Wadah tiap label selebar plot, lalu teksnya dipusatkan di dalamnya.
   Dengan begitu persentase `left` diukur terhadap lebar plot, bukan lebar teks. */
/* Wadah tiap label selebar plot; teksnya digeser agar titik tengahnya
   duduk tepat di posisi titik data. */
/* Catatan "Tertinggi ..." adalah keterangan di bawah grafik: beri jarak dari
   label hari agar tidak saling menimpa. */
.bento-chart-note {
    margin: 12px 0 0;
    font-size: var(--text-xs);
    font-weight: var(--weight-medium);
    color: var(--text-muted);
}

.bento-area-days span {
    position: absolute;
    top: 0;
    display: block;
    white-space: nowrap;
    transform: translateX(-50%);
}

/* ---------- Perlu dicek ---------- */
.bento-attention { grid-column: span 2; }

.bento-attention-list {
    display: grid;
    gap: 6px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.bento-attention-list li {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 8px;
    border-radius: var(--radius-md);
    transition: background-color var(--duration-fast) var(--ease-standard);
}

.bento-attention-list li:hover { background: var(--soft-surface); }

.bento-attention-text {
    display: grid;
    min-width: 0;
    font-size: var(--text-sm);
    line-height: 1.35;
}

.bento-attention-text a {
    font-weight: var(--weight-semibold);
    color: var(--text-primary);
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.bento-attention-text small {
    font-size: var(--text-xs);
    color: var(--text-muted);
}

/* ---------- Kosong ---------- */
.bento-empty {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 12px;
    font-size: var(--text-sm);
    color: var(--text-muted);
    background: var(--soft-surface);
    border-radius: var(--radius-md);
}

.bento-empty .icon {
    flex-shrink: 0;
    width: 15px;
    height: 15px;
    color: var(--sky-blue);
}

/* ---------- Tabel ---------- */
.bento-orders { grid-column: 1 / -1; }

.bento-table {
    /* Flex item tidak menyusut di bawah min-content tanpa ini,
       sehingga tabel lebar bocor keluar panel di layar sempit. */
    min-width: 0;
    max-width: 100%;
}

.bento-table table { min-width: 560px; }

.bento-table th[scope="row"] a {
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
    font-weight: var(--weight-semibold);
}

.bento-table td.money,
.bento-table th.money {
    text-align: right;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.bento-table .cell-action {
    width: 1%;
    text-align: right;
    padding-left: 0;
}

.bento-row-action {
    display: inline-grid;
    place-items: center;
    width: 28px;
    height: 28px;
    color: var(--primary-blue);
    background: var(--primary-soft);
    border-radius: var(--radius-sm);
    transition:
        background-color var(--duration-fast) var(--ease-standard),
        transform var(--duration-fast) var(--ease-standard);
}

.bento-row-action:hover {
    background: var(--sky-blue);
    color: #fff;
    transform: translateX(2px);
}

.bento-row-action .icon { width: 14px; height: 14px; }

/* ---------- Responsif ---------- */
@media (max-width: 1180px) {
    .bento { grid-template-columns: repeat(3, 1fr); }
    .bento-stat-primary { grid-column: span 1; grid-row: auto; }
    .bento-chart { grid-row: auto; }
    .bento-chart,
    .bento-attention { grid-column: span 3; }
}

@media (max-width: 820px) {
    .bento { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .bento-chart,
    .bento-attention { grid-column: span 2; }
}

@media (max-width: 560px) {
    .bento { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .bento-stat-primary { grid-column: span 2; }
    /* Kartu statistik ketiga selebar penuh agar tidak menyisakan lubang. */
    .bento-stat-plain:nth-of-type(4) { grid-column: span 2; }
    .bento-hero { padding: 14px 16px; }
    .bento-hero-title { font-size: 18px; }
    .bento-hero-sub { font-size: var(--text-sm); }
    .bento-stat { padding: 10px 12px; }
    .bento-stat-value { font-size: 22px; }
    .bento-stat-label { font-size: 11px; }
    .bento-chart,
    .bento-attention { grid-column: span 2; }
}

@media (prefers-reduced-motion: reduce) {
    .bento-stat,
    .bento-row-action { transition: none; }
    .bento-stat:hover,
    .bento-stat:active,
    .bento-row-action:hover { transform: none; }
}.studio-customer-panel {
    padding: var(--space-5);
    background: var(--surface-default);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-lg);
}

@media (max-width: 640px) {
}

/* Pelanggan */
.studio-customers { display: grid; gap: var(--space-3); }

.studio-customer-cards {
    display: none;
    gap: var(--space-2);
}

.studio-customer-card {
    display: grid;
    grid-template-columns: auto minmax(0, 1fr) auto;
    align-items: center;
    gap: var(--space-3);
    padding: var(--space-3);
    background: var(--surface-subtle);
    border-radius: var(--radius-sm);
}

.studio-customer-avatar {
    display: grid;
    place-items: center;
    width: 32px; height: 32px;
    font-size: var(--text-sm);
    font-weight: var(--weight-bold);
    color: var(--color-primary);
    background: var(--color-primary-soft);
    border-radius: var(--radius-pill);
}

.studio-customer-info { min-width: 0; }

.studio-customer-info strong,
.studio-customer-info small {
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.studio-customer-info small {
    font-size: var(--text-xs);
    color: var(--text-muted);
}

.studio-customer-edit {
    display: grid;
    place-items: center;
    width: 32px; height: 32px;
    color: var(--color-primary);
    border-radius: var(--radius-sm);
    transition: background-color var(--duration-fast) var(--ease-standard);
}

.studio-customer-edit:hover { background: var(--color-primary-soft); }

/* Tabel pelanggan */
.studio-customer-table table { width: 100%; border-collapse: collapse; }

.studio-customer-table th,
.studio-customer-table td {
    padding: var(--space-3);
    text-align: left;
    vertical-align: top;
    border-bottom: 1px solid var(--border-default);
}

.studio-customer-table thead th {
    font-size: var(--text-sm);
    font-weight: var(--weight-semibold);
    color: var(--text-secondary);
    white-space: nowrap;
}

.studio-customer-table th[scope="row"] strong {
    display: block;
    font-weight: var(--weight-semibold);
}

.studio-customer-table .cell-subtext {
    display: block;
    font-size: var(--text-sm);
    font-weight: var(--weight-regular);
    color: var(--text-muted);
}

.studio-customer-table td:last-child,
.studio-customer-table th:last-child {
    width: 1%;
    text-align: right;
    white-space: nowrap;
}

/* ============ Toolbar filter ============ */
/* Filter adalah kontrol, bukan konten: tanpa bingkai kartu, tanpa judul. */
.filter-toolbar {
    display: flex;
    align-items: flex-end;
    gap: var(--space-3);
    padding: var(--space-3) 0 var(--space-4);
    flex-wrap: wrap;
}

.filter-toolbar .order-filters {
    width: 100%;
}

.filter-toolbar .field {
    flex: 1 1 220px;
    min-width: 0;
}

.filter-toolbar .field label {
    font-size: var(--text-xs);
    font-weight: var(--weight-medium);
    color: var(--text-muted);
}

/* Isian, select, dan tombol pada satu garis dasar dan satu tinggi.
   Border dibuat serasi supaya baris filter terbaca sebagai satu kontrol. */
.filter-toolbar .btn,
.filter-toolbar input,
.filter-toolbar select {
    min-height: 36px;
    height: 36px;
    border-color: var(--border-default);
}

.filter-toolbar input:focus,
.filter-toolbar select:focus {
    border-color: var(--sky-blue);
}

.filter-toolbar .btn {
    align-self: flex-end;
}

/* Kartu tabel tanpa judul: isi langsung ke tepi. */
.card-flush {
    padding: 0;
    overflow: hidden;
}

.card-flush > .table-wrap { margin: 0; }

.card-flush thead th:first-child,
.card-flush tbody td:first-child,
.card-flush tbody th:first-child {
    padding-left: var(--space-4);
}

.card-flush thead th:last-child,
.card-flush tbody td:last-child {
    padding-right: var(--space-4);
}

/* ============ Tabel pesanan ============ */
.orders-table { font-size: var(--text-base); }

.orders-table th,
.orders-table td {
    padding: 9px var(--space-3);
    vertical-align: middle;
}

/* Gaya th mengikuti base.css; tidak diduplikasi di sini. */
/* Sel berisi dua baris (nomor + nama pelanggan), jadi 58px adalah minimum nyata. */
.orders-table tbody tr {
    /* Sama dengan tabel lain (base.css) agar ritme baris konsisten. */
    height: 46px;
    transition: background-color var(--duration-fast) var(--ease-standard);
}

.orders-table tbody tr:hover { background: var(--surface-subtle); }

.orders-table .row-heading {
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}

.orders-table .row-heading > span,
.orders-table .row-heading > a {
    display: block;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    font-size: var(--text-sm);
    font-weight: var(--weight-semibold);
}

.orders-table .row-heading small,
.customer-name {
    display: block;
    margin-top: 2px;
    font-size: var(--text-sm);
    font-weight: var(--weight-regular);
    color: var(--text-muted);
}

.orders-table th:first-child,
.orders-table td:first-child { width: 26%; min-width: 190px; }

.orders-table th:nth-child(2), .orders-table td:nth-child(2),
.orders-table th:nth-child(3), .orders-table td:nth-child(3),
.orders-table th:nth-child(4), .orders-table td:nth-child(4),
.orders-table th:nth-child(5), .orders-table td:nth-child(5),
.orders-table th:nth-child(6), .orders-table td:nth-child(6) {
    white-space: nowrap;
}

.orders-table th:nth-child(4),
.orders-table td:nth-child(4),
.orders-table th:last-child,
.orders-table td:last-child {
    text-align: right;
}

.orders-table .status-badge {
    padding: 0 8px;
    font-size: var(--text-xs);
}

/* Tautan aksi di tabel: teks dan ikon satu baris, tidak terlipat. */
.orders-table td a {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
    font-size: var(--text-sm);
    font-weight: var(--weight-semibold);
    color: var(--color-primary);
}

.orders-table td a .icon {
    width: 14px;
    height: 14px;
    transition: transform var(--duration-fast) var(--ease-standard);
}

.orders-table td a:hover .icon { transform: translateX(2px); }

/* Kartu pesanan mobile */
.orders-cards { display: none; }

/* ============ Pembayaran ============ */
.payment-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: var(--space-4);
}

.payment-form,
.payment-history,
.payment-decisions {
    display: grid;
    gap: var(--space-3);
}

.payment-amount {
    font-size: var(--text-xl);
    font-weight: var(--weight-bold);
    font-variant-numeric: tabular-nums;
}

.amount-emphasis {
    font-weight: var(--weight-bold);
    font-variant-numeric: tabular-nums;
}

.difference-warning {
    font-weight: var(--weight-semibold);
    color: var(--status-warning);
}

.difference-balanced {
    font-weight: var(--weight-semibold);
    color: var(--status-success);
}

/* Percobaan pembayaran */
.attempt-list { display: grid; gap: var(--space-2); }

.attempt-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: var(--space-2);
    flex-wrap: wrap;
}

.attempt-details {
    display: grid;
    gap: var(--space-1);
    margin-top: var(--space-2);
    font-size: var(--text-sm);
}

.attempt-details > div {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: var(--space-3);
}

.attempt-details dt { color: var(--text-muted); }

.attempt-note,
.order-notes,
.setup-note {
    padding: var(--space-3);
    font-size: var(--text-sm);
    color: var(--text-secondary);
    background: var(--surface-subtle);
    border-radius: var(--radius-sm);
    margin-top: var(--space-2);
}

/* QRIS */
.qris-panel {
    display: grid;
    gap: var(--space-3);
    padding: var(--space-4);
    background: var(--surface-default);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-lg);
}

.qris-title {
    font-size: var(--text-base);
    font-weight: var(--weight-semibold);
}

.qris-image {
    max-width: 220px;
    border: 1px solid var(--border-default);
    border-radius: var(--radius-sm);
}

.qris-warning {
    padding: var(--space-2) var(--space-3);
    font-size: var(--text-sm);
    color: var(--status-warning);
    background: var(--status-warning-bg);
    border-radius: var(--radius-sm);
}

/* ============ Stok ============ */
.stock-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: var(--space-3);
}

.stock-card {
    display: grid;
    gap: var(--space-2);
    padding: var(--space-4);
    background: var(--surface-default);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-lg);
}

.stock-heading {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: var(--space-2);
}

.stock-quantity {
    font-size: var(--text-xl);
    font-weight: var(--weight-bold);
    font-variant-numeric: tabular-nums;
}

/* ============ Shift ============ */
.shift-workspace { display: grid; gap: var(--space-4); }

.shift-form-grid,
.shift-balance-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
    gap: var(--space-4);
}

.shift-help {
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.shift-review {
    display: grid;
    gap: var(--space-3);
    padding: var(--space-4);
    background: var(--surface-subtle);
    border-radius: var(--radius-md);
}

.live-cash-detail {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: var(--space-3);
    font-variant-numeric: tabular-nums;
}

/* ============ Laporan ============ */
.report-filter,
.report-downloads {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    flex-wrap: wrap;
}

.reconciliation-card,
.reconciliation-heading {
    display: grid;
    gap: var(--space-3);
}

.reconciliation-heading {
    grid-template-columns: 1fr auto;
    align-items: center;
}

/* ============ Profil ============ */
.profile-page { display: grid; gap: var(--space-5); }

.profile-panels {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: var(--space-4);
}

.profile-panel {
    padding: var(--space-5);
    background: var(--surface-default);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-lg);
}

.profile-panel-heading {
    margin-bottom: var(--space-4);
    font-weight: var(--weight-semibold);
}

.profile-form {
    display: grid;
    gap: var(--space-4);
    max-width: 480px;
}

.profile-intro {
    display: flex;
    align-items: center;
    gap: var(--space-4);
    color: var(--text-secondary);
}

.profile-avatar-large {
    display: grid;
    place-items: center;
    width: 56px; height: 56px;
    font-size: var(--text-xl);
    font-weight: var(--weight-bold);
    color: var(--color-primary);
    background: var(--color-primary-soft);
    border-radius: var(--radius-pill);
}

.profile-submit { justify-self: start; }

.profile-logout { color: var(--status-danger); }

.profile-popover-heading {
    margin-bottom: var(--space-3);
    font-weight: var(--weight-semibold);
}

/* Tombol pada popover selalu memakai gaya sistem, bukan gaya bawaan peramban. */
.profile-popover-link {
    display: flex;
    align-items: center;
    gap: 8px;
    width: 100%;
    padding: 6px 8px;
    font-family: inherit;
    font-size: var(--text-base);
    font-weight: var(--weight-medium);
    color: var(--text-secondary);
    text-align: left;
    background: transparent;
    border: 0;
    border-radius: var(--radius-sm);
    cursor: pointer;
    appearance: none;
    transition:
        background-color var(--duration-fast) var(--ease-standard),
        color var(--duration-fast) var(--ease-standard);
}

.profile-popover-link:hover,
.profile-popover-link:focus-visible {
    color: var(--ocean-blue);
    background: var(--primary-soft);
    outline: none;
}

.profile-trigger-label { display: grid; gap: 0; text-align: left; }

/* ============ Komposer pesanan ============ */
.order-composer,
.composer-fields { display: grid; gap: var(--space-4); }

.composer-intro,
.composer-help {
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.composer-summary {
    display: grid;
    gap: var(--space-3);
    padding: var(--space-4);
    background: var(--surface-subtle);
    border-radius: var(--radius-md);
}

.summary-lines {
    display: grid;
    gap: var(--space-2);
}

.summary-lines > div {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: var(--space-3);
    font-variant-numeric: tabular-nums;
}

.summary-customer,
.summary-estimate,
.summary-total-note {
    font-size: var(--text-sm);
    color: var(--text-secondary);
}

.summary-estimate,
.summary-total-note {
    padding: var(--space-2) var(--space-3);
    background: var(--surface-default);
    border-radius: var(--radius-sm);
}

.service-row-grid {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
    gap: var(--space-3);
}

.service-rate {
    font-weight: var(--weight-semibold);
    font-variant-numeric: tabular-nums;
}

.remove-service {
    font-size: var(--text-sm);
    font-weight: var(--weight-medium);
    color: var(--status-danger);
    background: none;
    border: 0;
    cursor: pointer;
}

/* ============ Cabang ============ */
.branch-switcher,
.branch-required,
.branch-coming-soon {
    display: grid;
    gap: var(--space-2);
}

.branch-required,
.branch-coming-soon {
    padding: var(--space-3);
    font-size: var(--text-sm);
    color: var(--text-muted);
    background: var(--surface-subtle);
    border-radius: var(--radius-sm);
}

.branch-switch-error {
    font-size: var(--text-sm);
    color: var(--status-danger);
}

.assigned-branch {
    font-size: var(--text-sm);
    color: var(--text-muted);
}

/* ============ Umum ============ */
.notice {
    padding: var(--space-3) var(--space-4);
    font-size: var(--text-sm);
    background: var(--surface-subtle);
    border-left: 3px solid var(--color-primary);
    border-radius: var(--radius-sm);
}

.notice-danger {
    color: var(--status-danger);
    background: var(--status-danger-bg);
    border-left-color: var(--status-danger);
}

.notice-success {
    color: var(--status-success);
    background: var(--status-success-bg);
    border-left-color: var(--status-success);
}

.field-hint,
.field-label {
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.field-label { font-weight: var(--weight-medium); color: var(--text-secondary); }

.field-error { font-size: var(--text-sm); color: var(--status-danger); }

.error-list {
    display: grid;
    gap: var(--space-1);
    padding: var(--space-3);
    font-size: var(--text-sm);
    color: var(--status-danger);
    background: var(--status-danger-bg);
    border-radius: var(--radius-sm);
}

.compact-details {
    display: grid;
    gap: var(--space-2);
    margin: var(--space-3) 0;
}

.compact-details > div {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: var(--space-3);
}

.compact-details dt {
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.compact-details dd {
    font-weight: var(--weight-medium);
    text-align: right;
}

.detail-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: var(--space-3);
}

.action-group,
.badge-group {
    display: flex;
    align-items: center;
    gap: var(--space-2);
    flex-wrap: wrap;
}

.module-details { display: block; }
.module-details > summary {
    list-style: none;
    cursor: pointer;
}
.module-details > summary::-webkit-details-marker { display: none; }

.module-form { display: grid; gap: var(--space-4); }

.module-form-card,
.module-context,
.module-help,
.module-facts {
    display: grid;
    gap: var(--space-3);
}

.module-help,
.module-context {
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.module-two-column {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: var(--space-4);
}

.form-live { display: grid; gap: var(--space-3); }

/* Tombol ikon: kotak sebaris, bukan elemen blok. */
.icon-button {
    display: inline-grid;
    place-items: center;
    width: 36px; height: 36px;
    color: var(--text-secondary);
    background: transparent;
    border: 0;
    border-radius: var(--radius-sm);
    cursor: pointer;
    transition: background-color var(--duration-fast) var(--ease-standard);
}

.icon-button:hover { background: var(--surface-subtle); }

.input-wrap { position: relative; display: flex; align-items: center; }

.password-toggle {
    position: absolute;
    right: var(--space-2);
    display: grid;
    place-items: center;
    width: 28px; height: 28px;
    color: var(--text-muted);
    background: transparent;
    border: 0;
    cursor: pointer;
    border-radius: var(--radius-xs);
}

.password-toggle:hover { color: var(--text-primary); }

.identity-list {
    display: grid;
    gap: var(--space-2);
}

.identity-list > div {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: var(--space-3);
    font-size: var(--text-sm);
}

.step-marker {
    display: inline-grid;
    place-items: center;
    width: 22px; height: 22px;
    font-size: var(--text-xs);
    font-weight: var(--weight-bold);
    color: var(--color-primary);
    background: var(--color-primary-soft);
    border-radius: var(--radius-pill);
}

.operation-intro,
.coach-order-intro {
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.operation-pagination {
    display: flex;
    gap: var(--space-1);
    flex-wrap: wrap;
}

.kpi-link {
    font-size: var(--text-sm);
    font-weight: var(--weight-semibold);
    color: var(--color-primary);
}

.next-action { display: flex; align-items: center; gap: var(--space-2); }

/* Pagination class lama */
.pagination-page,
.pagination-current,
.pagination-ellipsis,
.pagination-disabled {
    display: inline-grid;
    place-items: center;
    min-width: 34px;
    height: 34px;
    padding: 0 var(--space-2);
    font-size: var(--text-sm);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-sm);
}

.pagination-current {
    color: var(--text-inverse);
    background: var(--color-primary);
    border-color: var(--color-primary);
}

.pagination-disabled {
    color: var(--text-muted);
    opacity: 0.5;
    pointer-events: none;
}

.pagination-ellipsis { border: 0; }

.footer {
    padding: var(--space-4) var(--space-6);
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.topbar-branch {
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.topbar-right {
    display: flex;
    align-items: center;
    gap: var(--space-3);
    margin-left: auto;
}

/* Dropdown profil: popover mengambang, tidak mendorong konten. */
.profile-menu {
    position: relative;
}

.profile-menu > summary {
    list-style: none;
}

.profile-menu > summary::-webkit-details-marker {
    display: none;
}

/* Popover mengambang: tidak ikut alur dokumen, jadi topbar tetap 64px. */
.profile-popover {
    position: absolute;
    top: calc(100% + 6px);
    right: 0;
    z-index: var(--z-dropdown);
    display: grid;
    gap: var(--space-1);
    min-width: 216px;
    padding: 10px;
    background: var(--surface-default);
    border: 1px solid var(--border-default);
    border-radius: var(--radius-md);
    box-shadow: var(--shadow-lg);
}

.profile-menu:not([open]) .profile-popover {
    display: none;
}

/* Popover muncul halus; hanya opacity+transform, jadi layout tidak bergeser. */
.profile-menu[open] .profile-popover {
    animation: popover-in 140ms cubic-bezier(0.2, 0.8, 0.3, 1) both;
}

@keyframes popover-in {
    from {
        opacity: 0;
        transform: translateY(-4px) scale(0.985);
    }
    to {
        opacity: 1;
        transform: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .profile-menu[open] .profile-popover { animation: none; }
}

/* ============ Cetak nota (jangan diubah tanpa cek printer) ============ */
@media (max-width: 760px) {
    .studio-customer-table { display: none; }
    .studio-customer-cards { display: grid; }

    .orders-table { display: none; }
    .orders-cards {
        display: grid;
        gap: var(--space-3);
    }

    .order-preview {
        display: grid;
        gap: var(--space-2);
        padding: var(--space-4);
        background: var(--surface-default);
        border: 1px solid var(--border-default);
        border-radius: var(--radius-lg);
    }

    /* Target sentuh minimum 44px untuk tombol aksi di kartu. */
    .order-preview .btn {
        min-height: 44px;
        justify-content: space-between;
        padding: 0 var(--space-4);
    }

    /* Isian dan tombol selebar kartu di layar sempit. */
    .order-filters,
    .module-search .form-actions,
    .form-actions {
        width: 100%;
    }

    .order-filters .field,
    .order-filters input,
    .order-filters select {
        width: 100%;
        min-width: 0;
    }

    .order-filters .btn,
    .form-actions .btn {
        flex: 1 1 auto;
        min-height: 44px;
    }

    /* Badge panjang boleh turun baris, jangan memaksa melebar. */
    .compact-details dd .status-badge {
        white-space: normal;
        text-align: right;
    }
}

@media (max-width: 640px) {
    .module-kpis,
    .stock-grid,
    .payment-grid,
    .profile-panels,
    .module-two-column {
        grid-template-columns: minmax(0, 1fr);
        min-width: 0;
    }
}

/* ===== INLINE APP CSS: resources\css\motion.css ===== */

/* Laundryku — Motion & Micro-interactions
   Semua durasi dari token. Fokus: transform & opacity.
   Tidak ada animasi dekoratif yang berjalan terus-menerus. */

/* ============ Keyframes ============ */
@keyframes spin {
    to { transform: rotate(360deg); }
}

@keyframes fade-in {
    from { opacity: 0; }
    to   { opacity: 1; }
}

@keyframes page-in {
    from { opacity: 0; transform: translateY(4px); }
    to   { opacity: 1; transform: none; }
}

@keyframes modal-in {
    from { opacity: 0; transform: translateY(-8px) scale(0.98); }
    to   { opacity: 1; transform: none; }
}

@keyframes drawer-in {
    from { transform: translateX(-100%); }
    to   { transform: none; }
}

@keyframes toast-in {
    from { opacity: 0; transform: translateY(-10px); }
    to   { opacity: 1; transform: none; }
}

@keyframes badge-in {
    from { opacity: 0; transform: scale(0.92); }
    to   { opacity: 1; transform: none; }
}

@keyframes shimmer {
    from { background-position: -200% 0; }
    to   { background-position: 200% 0; }
}

@keyframes progress-slide {
    from { transform: translateX(-100%); }
    to   { transform: translateX(400%); }
}

/* ============ Masuk halaman ============ */
/* Konten sudah dirender server, jadi tidak ada animasi masuk bertahap:
   menunda 40–80ms per blok hanya membuat konten terasa lambat.
   Indikator perpindahan halaman cukup dari batang progres di atas. */

.status-badge {
    animation: badge-in var(--duration-base) var(--ease-out) both;
}

/* ============ Indikator pindah halaman ============ */
/* Batang tipis di atas layar saat tautan internal diklik. */
.nav-progress {
    position: fixed;
    top: 0; left: 0; right: 0;
    height: 2px;
    z-index: var(--z-toast);
    background: transparent;
    pointer-events: none;
    overflow: hidden;
}

.nav-progress.is-active {
    background: var(--color-primary-soft);
}

.nav-progress.is-active::after {
    content: "";
    position: absolute;
    inset: 0;
    width: 25%;
    background: var(--color-primary);
    animation: progress-slide 900ms var(--ease-in-out) infinite;
}

/* ============ Skeleton ============ */
/* Hanya untuk konten yang benar-benar menunggu data.
   Server-side rendering: dipakai pada navigasi, bukan pada halaman siap. */
.skeleton {
    background: linear-gradient(
        90deg,
        var(--surface-subtle) 25%,
        var(--primary-soft) 37%,
        var(--surface-subtle) 63%
    );
    background-size: 200% 100%;
    border-radius: var(--radius-sm);
    animation: shimmer var(--duration-shimmer) linear infinite;
    color: transparent;
}

/* Saat halaman sedang dimuat, konten asli disembunyikan rapi. */
.is-loading-page .main > * {
    opacity: 0.35;
    pointer-events: none;
    transition: opacity var(--duration-fast) var(--ease-standard);
}

/* ============ Dropdown & popover ============ */
.profile-popover,
.popover {
    /* .profile-popover dianimasikan di pages.css (popover-in) — jangan diduplikasi di sini. */
    .popover {animation: modal-in var(--duration-fast) var(--ease-out) both;}
}

/* ============ Skeleton untuk tabel saat navigasi ============ */
.table-wrap.is-loading tbody { display: none; }

.table-wrap.is-loading::after {
    content: "";
    display: block;
    height: 120px;
    background: linear-gradient(
        90deg,
        var(--surface-subtle) 25%,
        var(--primary-soft) 37%,
        var(--surface-subtle) 63%
    );
    background-size: 200% 100%;
    border-radius: var(--radius-sm);
    animation: shimmer var(--duration-shimmer) linear infinite;
}

/* ============ Preferensi kurangi gerak ============ */
@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: 1ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 1ms !important;
        scroll-behavior: auto !important;
    }

    .skeleton,
    .table-wrap.is-loading::after {
        animation: none;
        background: var(--surface-subtle);
    }
}


/* ===== INLINE APP CSS: resources\css\auth.css ===== */

/* Laundryku — Halaman masuk
   Dua kolom: alur kerja di kiri, formulir di kanan.
   Tidak ada angka contoh; isinya langkah nyata aplikasi. */

.guest-body {
    min-height: 100vh;
    min-height: 100dvh;
    background: var(--surface-page);
}

.auth-shell {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(380px, 440px);
    min-height: 100vh;
    min-height: 100dvh;
}

/* ============ Kolom kiri ============ */
.auth-story {
    position: relative;
    display: flex;
    flex-direction: column;
    gap: var(--space-6);
    padding: 32px 36px;
    background:
        radial-gradient(115% 85% at 0% 0%, rgba(23, 184, 148, 0.13), transparent 60%),
        radial-gradient(85% 65% at 100% 100%, rgba(15, 99, 224, 0.09), transparent 56%),
        var(--surface-default);
    border-right: 1px solid var(--border-default);
    overflow: hidden;
}

.auth-story-body {
    margin-block: auto;
    max-width: 400px;
}

.auth-eyebrow {
    font-size: 11px;
    font-weight: var(--weight-semibold);
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: var(--cyan);
}

.auth-story h2 {
    margin-top: 10px;
    font-size: 26px;
    font-weight: var(--weight-bold);
    line-height: 1.25;
    letter-spacing: -0.022em;
    text-wrap: balance;
}

.auth-story-text {
    margin-top: 10px;
    font-size: var(--text-sm);
    line-height: 1.6;
    color: var(--text-secondary);
}

/* Alur pesanan: merangkai langkah kerja nyata.
   Semua titik netral — ini ilustrasi, bukan status pesanan. */
.auth-flow {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
    margin: 26px 0 0;
    padding: 0;
    list-style: none;
}

.auth-flow li {
    position: relative;
    padding-top: 26px;
    font-size: 11px;
    font-weight: var(--weight-medium);
    color: var(--text-secondary);
    text-align: center;
}

/* Garis penghubung berhenti di tengah titik pertama dan terakhir. */
.auth-story .auth-flow li::before {
    content: "";
    position: absolute;
    top: 9px;
    left: 0;
    right: 0;
    height: 1.5px;
    background: var(--border-strong);
}

.auth-story .auth-flow li:first-child::before { left: 50%; }
.auth-story .auth-flow li:last-child::before { right: 50%; }
.auth-story .auth-flow li::after {
    content: "";
    display: block;
    position: absolute;
    top: 4px;
    left: 50%;
    width: 9px;
    height: 9px;
    margin-left: -4.5px;
    background: var(--cyan);
    border-radius: 50%;
    box-shadow: 0 0 0 3px var(--surface-default);
}

/* ============ Kolom formulir ============ */
.auth-main {
    display: grid;
    place-items: center;
    padding: 32px 24px;
    background: var(--surface-page);
}

.auth-card {
    display: grid;
    gap: var(--space-4);
    width: 100%;
    max-width: 332px;
}

.auth-card h1 {
    font-size: 21px;
    font-weight: var(--weight-bold);
    line-height: 1.3;
    letter-spacing: -0.018em;
}

.auth-intro {
    margin-top: -8px;
    font-size: var(--text-sm);
    color: var(--text-muted);
}

.coachpro-login-kicker {
    font-size: 11px;
    font-weight: var(--weight-semibold);
    letter-spacing: 0.09em;
    text-transform: uppercase;
    color: var(--color-primary);
}

.auth-card form {
    display: grid;
    gap: 12px;
}

.auth-submit {
    width: 100%;
    margin-top: 8px;
}

.auth-submit[aria-busy="true"] {
    pointer-events: none;
    opacity: 0.72;
}

/* ============ Responsif ============ */
@media (max-width: 900px) {
    .auth-shell {
        grid-template-columns: 1fr;
        grid-template-rows: auto 1fr;
    }

    .auth-story {
        padding: 18px var(--space-5);
        gap: var(--space-4);
        border-right: 0;
        border-bottom: 1px solid var(--border-default);
    }

    .auth-story-body {
        margin: 0;
        max-width: none;
    }

    .auth-story h2 {
        margin-top: 6px;
        font-size: 17px;
    }

    .auth-story-text,
    .auth-flow {
        display: none;
    }

    .auth-main {
        place-items: start center;
        padding: var(--space-6) var(--space-5);
    }
}

@media (max-width: 480px) {
    .auth-story { padding: 14px var(--space-4); }
    .auth-story h2 { font-size: 15px; }
    .auth-card { max-width: none; }
    .auth-card h1 { font-size: 19px; }
    .auth-main { padding: var(--space-5) var(--space-4); }
}


/* ===== INLINE APP CSS: resources\css\print.css ===== */

/* Laundryku — Gaya cetak
   Dipisah agar perubahan layar tidak pernah merusak nota thermal
   atau laporan yang dicetak. Ukuran kertas diatur sisi cetak. */

/* ============ Halaman aplikasi ============ */
@media print {
    /* Navigasi dan elemen interaktif tidak ikut tercetak. */
    .sidebar,
    .topbar,
    .mobile-navigation,
    .navigation-fallback,
    .skip-link,
    .footer,
    .nav-progress,
    .btn,
    .pagination,
    .filter-bar,
    .order-filters,
    .form-actions {
        display: none !important;
    }

    body {
        background: #fff;
        color: #000;
        font-size: 11pt;
    }

    .app-shell {
        display: block;
    }

    .workspace,
    .main {
        width: auto;
        max-width: none;
        margin: 0;
        padding: 0;
    }

    .card,
    .studio-panel {
        border: 1px solid #ccc;
        box-shadow: none;
        break-inside: avoid;
        page-break-inside: avoid;
    }

    /* Animasi tidak berarti saat dicetak. */
    *,
    *::before,
    *::after {
        animation: none !important;
        transition: none !important;
    }

    /* Tautan tetap terbaca alamatnya bila perlu. */
    a[href]::after {
        content: "";
    }

    /* Warna status tetap terlihat saat monokrom. */
    .status-badge {
        border: 1px solid currentColor;
    }
}

/* ============ Nota thermal ============ */
/* Format nota: lebar kertas diatur dari business/branch settings;
   di sini hanya memastikan tidak ada elemen layar yang mengganggu. */
@media print {
    .receipt,
    .receipt-page {
        width: auto;
        margin: 0;
        padding: 0;
        background: #fff;
        color: #000;
        font-family: var(--font-mono);
        font-size: 10pt;
        line-height: 1.35;
    }

    .receipt .no-print {
        display: none !important;
    }

    .receipt table {
        width: 100%;
        border-collapse: collapse;
    }

    .receipt th,
    .receipt td {
        padding: 1px 0;
        border: 0;
    }

    .receipt hr {
        border: 0;
        border-top: 1px dashed #000;
        margin: 4px 0;
    }
}


/* ===== INLINE APP CSS: public\css\laundryku-glass.css ===== */

/* Laundryku — Ocean Glass interface layer
   Loaded after the legacy component styles. Business markup and print layouts stay intact. */
:root {
  --deep-ocean:#0b2d45; --ocean-blue:#124b69; --primary-blue:#147c98; --sky-blue:#63c6d2;
  --cyan:#3fb9c4; --aqua-mint:#9de8d7; --bg-page:#edf5f8;
  --surface:rgba(255,255,255,.78); --soft-surface:rgba(244,250,252,.82);
  --primary-soft:rgba(38,145,166,.12); --border-soft:rgba(255,255,255,.82);
  --ink-primary:#153349; --ink-secondary:#526d7e; --ink-muted:#718797;
  --color-primary:#147c98; --color-primary-hover:#0d6680; --color-primary-active:#0a536c;
  --color-primary-soft:rgba(38,145,166,.12); --text-primary:#153349; --text-secondary:#526d7e;
  --text-muted:#718797; --surface-default:rgba(255,255,255,.78);
  --surface-subtle:rgba(245,250,252,.82); --surface-page:#edf5f8; --surface-accent:#0b344e;
  --hover-surface:rgba(221,241,246,.72); --input-border:rgba(119,157,174,.34);
  --border-default:rgba(255,255,255,.86); --border-strong:rgba(119,157,174,.42); --border-focus:#1590a7;
  --sidebar-text-secondary:rgba(217,241,248,.68);
  --gradient-sidebar:linear-gradient(160deg,#0a2b43 0%,#104a66 58%,#126a73 100%);
  --gradient-primary-stat:linear-gradient(135deg,#0e516d 0%,#167f98 58%,#27a6a6 100%);
  --gradient-hero:linear-gradient(120deg,#eaf6f8 0%,#d5edf1 100%);
  --font-sans:"Plus Jakarta Sans","Inter","Segoe UI",sans-serif;
  --text-xs:12px; --text-sm:13px; --text-base:14px; --text-lg:17px; --text-xl:21px; --text-2xl:25px;
  --radius-xs:8px; --radius-sm:10px; --radius-md:13px; --radius-lg:18px; --radius-xl:22px;
  --radius-bento:22px; --radius-input:12px; --radius-badge:999px;
  --shadow-card:0 12px 34px rgba(20,62,82,.075),inset 0 1px 0 rgba(255,255,255,.8);
  --shadow-hover:0 18px 42px rgba(20,62,82,.13),inset 0 1px 0 rgba(255,255,255,.9);
  --shadow-dropdown:0 22px 60px rgba(12,46,68,.18); --shadow-sm:0 8px 22px rgba(15,70,90,.10);
  --shadow-md:var(--shadow-hover); --shadow-lg:var(--shadow-dropdown);
  --shadow-focus:0 0 0 4px rgba(21,144,167,.18);
  --sidebar-width:224px; --sidebar-width-collapsed:76px; --topbar-height:70px; --container-max:1520px;
}
html { background:#edf5f8; }
body.app-body,body.guest-body {
  color:var(--text-primary);
  background:
    radial-gradient(ellipse at 9% 3%,rgba(92,190,205,.19),transparent 34%),
    radial-gradient(ellipse at 92% 12%,rgba(116,174,215,.17),transparent 31%),
    radial-gradient(ellipse at 75% 100%,rgba(109,206,192,.12),transparent 32%),
    linear-gradient(145deg,#edf5f8 0%,#f7fbfc 48%,#e9f3f6 100%);
  background-attachment:fixed;
}
.app-shell { min-height:100vh; min-height:100dvh; }
.workspace { min-width:0; padding:12px 18px 28px; }
.main { width:100%; max-width:var(--container-max); margin:0 auto; padding:22px 4px 34px; }
.page-heading { margin:2px 0 20px; align-items:center; gap:16px; }
.page-heading h1 { color:#12364d; font-size:clamp(23px,2.2vw,29px); font-weight:750; letter-spacing:-.045em; }
.page-heading .eyebrow { color:#16839a; }

/* Navigation */
.sidebar {
  background:radial-gradient(ellipse at 0% 0%,rgba(71,186,196,.22),transparent 36%),linear-gradient(160deg,#0a2b43 0%,#104a66 58%,#126a73 100%);
  border-right:1px solid rgba(255,255,255,.13); box-shadow:12px 0 36px rgba(11,45,69,.10);
  padding-top:12px; scrollbar-color:rgba(255,255,255,.24) transparent;
}
.sidebar-brand { min-height:54px; margin:10px 12px 22px; width:calc(100% - 24px); padding:12px; border:1px solid rgba(255,255,255,.12); background:rgba(255,255,255,.065); border-radius:16px; }
.brand-word { font-size:17px; letter-spacing:-.035em; }
.sidebar-nav { gap:5px; padding:0 12px 18px; }
.nav-heading { padding:10px 12px 8px; font-size:10px; letter-spacing:.13em; color:rgba(211,240,245,.58); }
.nav-link,.nav-group-title { min-height:43px; gap:12px; padding:0 12px; border:1px solid transparent; border-radius:13px; font-size:13px; color:rgba(240,250,252,.76); }
.nav-link .icon,.nav-group-title .icon { color:rgba(222,244,248,.70); }
.nav-link:hover,.nav-group-title:hover { background:rgba(255,255,255,.10); border-color:rgba(255,255,255,.08); }
.nav-link.is-active,.nav-link[aria-current="page"] {
  color:#fff; background:linear-gradient(110deg,rgba(106,210,209,.21),rgba(255,255,255,.10));
  border-color:rgba(167,235,228,.20); box-shadow:inset 0 1px 0 rgba(255,255,255,.09);
}
.nav-link.is-active::before,.nav-link[aria-current="page"]::before { left:-1px; width:3px; height:23px; background:#7de0d2; box-shadow:0 0 14px rgba(125,224,210,.55); }
.nav-group-links { gap:4px; margin:5px 0 8px 17px; padding-left:11px; border-color:rgba(255,255,255,.18); }
.nav-group-links .nav-link { min-height:38px; font-size:12px; }
.is-sidebar-collapsed .sidebar-brand { margin-inline:10px; }

/* Top bar and account controls */
.topbar {
  top:12px; min-height:70px; padding:0 22px; gap:18px;
  border:1px solid rgba(255,255,255,.90); border-radius:20px;
  background:rgba(255,255,255,.62); backdrop-filter:blur(24px) saturate(165%);
  -webkit-backdrop-filter:blur(24px) saturate(165%);
  box-shadow:0 10px 34px rgba(22,68,88,.075),inset 0 1px 0 rgba(255,255,255,.95);
}
.studio-quick-search { max-width:430px; }
.studio-quick-search input { min-height:42px; padding-left:42px; background:rgba(241,248,250,.86); border:1px solid rgba(142,177,191,.28); border-radius:13px; }
.studio-quick-search input:focus { background:rgba(255,255,255,.94); }
.studio-quick-search > .icon { left:14px; }
.studio-quick-search kbd { height:23px; border-radius:7px; background:rgba(255,255,255,.8); }
.topbar-live-clock { padding-right:18px; border-color:rgba(113,151,169,.22); }
.topbar-live-clock [data-clock-date] { font-size:11px; }
.topbar-live-clock [data-clock-time] { font-size:14px; color:#17445b; }
.profile-trigger { min-height:46px; padding:5px 9px; border:1px solid transparent; border-radius:14px; }
.profile-trigger:hover { background:rgba(224,242,246,.72); border-color:rgba(110,169,186,.2); }
.profile-trigger .avatar { width:36px;height:36px; color:#fff; background:linear-gradient(145deg,#167d97,#2aabb0); box-shadow:0 5px 12px rgba(17,119,143,.22); }
.profile-popover { border:1px solid rgba(255,255,255,.92); border-radius:18px; background:rgba(250,253,254,.92); backdrop-filter:blur(24px); -webkit-backdrop-filter:blur(24px); box-shadow:var(--shadow-dropdown); }
.profile-popover-link { min-height:42px; border-radius:11px; }
.mobile-navigation { background:linear-gradient(160deg,#0b2d45 0%,#104e68 65%,#126a73 100%); border-right:1px solid rgba(255,255,255,.18); box-shadow:22px 0 60px rgba(4,26,42,.32); }
.mobile-navigation::backdrop,dialog::backdrop { background:rgba(8,31,48,.42); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); }

/* Shared glass surfaces */
.card,.kpi-card,.bento-panel,.bento-stat,.order-preview,.studio-customer-card,
.composer-summary,.filter-toolbar,.report-filter,.module-search,.operation-intro {
  background:rgba(255,255,255,.70); border:1px solid rgba(255,255,255,.90); border-radius:20px;
  box-shadow:var(--shadow-card); backdrop-filter:blur(18px) saturate(155%); -webkit-backdrop-filter:blur(18px) saturate(155%);
}
.card { padding:20px; }
.card-flush { padding:0; }
.card.section-spaced { margin-top:16px; }
.bento-panel { padding:19px 20px; }
.bento-panel-head { margin-bottom:16px; }
.bento-panel-head h2 { font-size:17px; color:#173c52; }
.bento-panel-head p { margin-top:4px; font-size:12px; color:#718a98; }
.bento-stat { min-height:118px; height:auto; padding:17px 18px; border-radius:19px; }
.bento-stat-label { color:#5c7787; font-size:12px; }
.bento-stat-value { font-size:27px; letter-spacing:-.04em; color:#153c52; }
.bento-stat-primary { background:linear-gradient(140deg,#0d4d69 0%,#147d96 58%,#2ba5a7 100%); border:1px solid rgba(255,255,255,.18); box-shadow:0 16px 34px rgba(14,96,119,.20); }
.bento-stat-primary .bento-stat-label,.bento-stat-primary .bento-stat-foot { color:rgba(255,255,255,.82); }
.bento-stat-primary .bento-stat-value { color:#fff; }
.bento-icon { width:34px;height:34px; border-radius:11px; background:rgba(31,148,167,.12); color:#117c96; }
.bento-hero {
  position:relative; min-height:158px; padding:27px 30px; border:1px solid rgba(255,255,255,.32); border-radius:24px;
  background:radial-gradient(circle at 86% 20%,rgba(118,224,213,.28),transparent 26%),radial-gradient(circle at 100% 110%,rgba(58,184,192,.32),transparent 36%),linear-gradient(118deg,#0a304b 0%,#105a73 60%,#147c83 100%);
  box-shadow:0 18px 42px rgba(12,73,97,.17);
}
.bento-hero::after {
  content:""; position:absolute; width:230px;height:230px; right:10%;top:-120px;
  border:1px solid rgba(225,255,252,.15); border-radius:50%;
  box-shadow:0 0 0 28px rgba(225,255,252,.035),0 0 0 58px rgba(225,255,252,.025); pointer-events:none;
}
.bento-hero-title { color:#fff; font-size:clamp(23px,2.3vw,31px); letter-spacing:-.045em; }
.bento-hero-sub { color:rgba(238,250,251,.76); font-size:14px; }
.bento-cta { min-height:44px; padding:0 17px; color:#10485e; background:rgba(255,255,255,.93); border:1px solid rgba(255,255,255,.65); border-radius:13px; box-shadow:0 8px 22px rgba(3,35,51,.16); }
.bento-cta:hover { color:#0b354b; background:#fff; }
.bento-link { color:#137f98; }
.kpi-card { padding:18px; }
.kpi-number { font-size:27px; }
.kpi-icon { width:36px;height:36px;border-radius:11px; }
.module-kpis { gap:14px; }
.module-stack { gap:18px; }

/* Tables, filters, and forms */
.main table { background:transparent; }
.main thead th { padding-top:13px;padding-bottom:13px; color:#587485; background:rgba(229,242,246,.66); border-bottom:1px solid rgba(120,164,181,.20); font-size:12px; }
.main tbody tr { border-color:rgba(121,160,176,.17); }
.main tbody tr:hover { background:rgba(227,243,246,.42); }
.main th,.main td { padding:12px 14px; }
.table-wrap { border-radius:15px; }
.row-heading,.main th[scope="row"] { color:#1a4055; }
.cell-subtext { color:#718a98; }
.field { gap:7px; }
.field label,.main label { color:#405f71; font-size:13px; font-weight:650; }
.main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),.main select,.main textarea {
  min-height:44px; padding:10px 13px; color:#17384d; background:rgba(255,255,255,.78);
  border:1px solid rgba(117,159,178,.34); border-radius:12px; box-shadow:inset 0 1px 2px rgba(28,73,91,.025);
}
.main textarea { min-height:100px; }
.main input:hover,.main select:hover,.main textarea:hover { border-color:rgba(20,124,152,.5); }
.main input:focus,.main select:focus,.main textarea:focus { border-color:#16839b; box-shadow:0 0 0 4px rgba(22,131,155,.12); outline:0; }
.filter-toolbar { padding:17px 19px; margin-bottom:16px; }
.order-filters { align-items:flex-end; gap:14px; }
.btn,.studio-page-primary { min-height:43px; padding:0 16px; border-radius:12px; font-size:13px; font-weight:700; letter-spacing:-.01em; box-shadow:0 7px 16px rgba(17,116,139,.13); }
.btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger),.studio-page-primary { color:#fff; background:linear-gradient(125deg,#147c98,#1d9ba3); border:1px solid rgba(255,255,255,.28); }
.btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger):hover,.studio-page-primary:hover { color:#fff; background:linear-gradient(125deg,#0e6d87,#168a96); }
.btn.btn-secondary,.btn.btn-ghost { color:#315b6e; background:rgba(255,255,255,.66); border:1px solid rgba(117,159,178,.28); box-shadow:none; }
.btn.btn-secondary:hover,.btn.btn-ghost:hover { color:#0d718b; background:rgba(224,243,246,.86); border-color:rgba(20,124,152,.36); }
.status-badge { min-height:25px; padding:0 10px; font-size:11px; font-weight:700; border:1px solid rgba(113,157,174,.12); border-radius:999px; }
.feedback { padding:13px 16px; border-radius:14px; background:rgba(255,255,255,.72); backdrop-filter:blur(14px); border-color:rgba(255,255,255,.9); }
.empty-state { padding:42px 20px; }
.empty-state-icon { width:58px;height:58px;border-radius:18px;background:rgba(26,139,157,.10);color:#147c98; }
.pagination a,.pagination span { min-width:39px;height:39px;border-radius:11px;background:rgba(255,255,255,.76); }
.order-preview,.studio-customer-card { padding:17px; }
.composer-summary { align-self:start; position:sticky; top:100px; }
.action-confirmation { border:1px solid rgba(255,255,255,.9); border-radius:22px; background:rgba(250,253,254,.94); backdrop-filter:blur(24px); }
.icon-button,.mobile-menu-button { border-radius:12px; }

/* Login and initial setup */
.auth-shell { grid-template-columns:minmax(0,1fr) minmax(400px,500px); gap:0; overflow:hidden; }
.auth-story {
  position:relative; min-height:100vh; padding:42px clamp(28px,5vw,76px); color:#fff;
  background:radial-gradient(circle at 84% 16%,rgba(114,226,216,.26),transparent 27%),radial-gradient(circle at 3% 95%,rgba(58,153,185,.24),transparent 32%),linear-gradient(145deg,#092b43 0%,#104d68 58%,#117c83 100%);
  border:0;
}
.auth-story::after { content:""; position:absolute; width:390px;height:390px; right:-110px;bottom:-160px; border:1px solid rgba(255,255,255,.16); border-radius:50%; box-shadow:0 0 0 32px rgba(255,255,255,.035),0 0 0 70px rgba(255,255,255,.025); pointer-events:none; }
.auth-story h2 { color:#fff; font-size:clamp(30px,3.6vw,48px); letter-spacing:-.05em; }
.auth-story-text { max-width:440px; color:rgba(240,250,252,.76); font-size:15px; }
.auth-eyebrow { color:#9ce7d8; }
.auth-flow li { color:rgba(238,250,252,.78); font-size:12px; }
.auth-story .auth-flow li::before { background:rgba(255,255,255,.24); }
.auth-story .auth-flow li::after { background:#8de2d3; box-shadow:0 0 0 4px rgba(255,255,255,.10); }
.auth-main { padding:clamp(24px,5vw,64px); background:rgba(239,247,249,.48); backdrop-filter:blur(16px); }
.auth-card {
  max-width:390px; gap:19px; padding:clamp(25px,3.1vw,38px);
  border:1px solid rgba(255,255,255,.92); border-radius:25px; background:rgba(255,255,255,.70);
  box-shadow:0 22px 65px rgba(21,66,86,.12),inset 0 1px 0 rgba(255,255,255,.96);
  backdrop-filter:blur(24px) saturate(155%); -webkit-backdrop-filter:blur(24px) saturate(155%);
}
.auth-card h1 { color:#14384e; font-size:26px; letter-spacing:-.04em; }
.auth-intro { color:#6d8491; font-size:14px; margin-top:-11px; }
.coachpro-login-kicker,.auth-card .eyebrow { color:#14839a; }
.auth-card form { gap:15px; }
.auth-submit { min-height:48px; margin-top:5px; }
.setup-note { border:1px solid rgba(20,124,152,.12); border-radius:13px; background:rgba(226,244,247,.72); }

/* Responsive layout */
@media (max-width:1024px) {
  .workspace { padding:10px 12px 22px; }
  .topbar { top:10px; min-height:64px; padding:0 17px; border-radius:18px; }
  .main { padding:20px 2px 30px; }
  .auth-shell { grid-template-columns:1fr; grid-template-rows:auto 1fr; }
  .auth-story { min-height:auto; padding:25px 28px; border-radius:0 0 24px 24px; }
  .auth-story-body { margin:0; }
  .auth-story h2 { max-width:650px; font-size:clamp(24px,4vw,34px); }
  .auth-story-text { display:block; max-width:620px; }
  .auth-flow { display:grid; max-width:560px; margin-top:18px; }
  .auth-main { place-items:center; padding:35px 22px; }
}
@media (max-width:640px) {
  .workspace { padding:8px 10px 18px; }
  .topbar { min-height:58px; padding:0 12px; border-radius:15px; gap:8px; }
  .topbar .mobile-menu-button { width:42px;height:42px; }
  .main { padding:18px 1px 26px; }
  .page-heading { align-items:flex-start; margin-bottom:16px; }
  .page-heading h1 { font-size:24px; }
  .card { padding:16px; border-radius:17px; }
  .card-flush { padding:0; }
  .bento { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
  .bento-hero { grid-column:1 / -1; min-height:145px; padding:21px; align-items:flex-start; flex-direction:column; }
  .bento-hero-action { margin:4px 0 0; }
  .bento-stat { min-height:112px; padding:14px; border-radius:16px; }
  .bento-stat-label { white-space:normal; }
  .bento-stat-value { font-size:23px; }
  .bento-chart,.bento-attention { grid-column:1 / -1; }
  .bento-panel { padding:16px; }
  .module-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
  .kpi-card { padding:14px; }
  .kpi-number { font-size:22px; overflow-wrap:anywhere; }
  .main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),.main select,.main textarea { font-size:16px; }
  .btn { min-height:44px; }
  .filter-toolbar { padding:14px; }
  .order-filters,.form-actions { align-items:stretch; }
  .auth-story { padding:22px 20px; }
  .auth-story h2 { font-size:25px; }
  .auth-story-text { font-size:13px; }
  .auth-flow { gap:5px; }
  .auth-flow li { font-size:10px; }
  .auth-main { padding:24px 14px 32px; }
  .auth-card { max-width:440px; padding:24px 20px; border-radius:21px; }
  .auth-card h1 { font-size:24px; }
  .composer-summary { position:static; }
}
@media (max-width:380px) {
  .profile-trigger { gap:5px; padding-inline:4px; }
  .profile-trigger-label { display:none; }
  .module-kpis,.bento { grid-template-columns:1fr; }
  .bento-hero { grid-column:1; }
}
@media (prefers-reduced-motion:reduce) {
  *,*::before,*::after { scroll-behavior:auto!important; animation-duration:.01ms!important; transition-duration:.01ms!important; }
}
@media print {
  body.app-body { background:#fff!important; }
  .sidebar,.topbar,.mobile-navigation,.navigation-fallback { display:none!important; }
  .workspace { padding:0!important; }
  .main { max-width:none!important; padding:0!important; }
  .card,.kpi-card,.bento-panel,.bento-stat { box-shadow:none!important; backdrop-filter:none!important; }
}

/* Setup page refinement: balanced columns, compact grouped fields, clear brand contrast. */
.auth-shell {
  grid-template-columns:minmax(0,1fr) minmax(560px,640px);
}
.auth-story .brand img {
  width:222px;
  height:auto;
  max-width:min(100%,222px);
}
.auth-story-body {
  transform:translateY(-24px);
}
.auth-main {
  padding:38px clamp(24px,3vw,54px);
}
.auth-card-setup {
  width:100%;
  max-width:520px;
  gap:14px;
  padding:28px 32px;
}
.auth-card-setup h1 {
  font-size:clamp(23px,2.1vw,27px);
}
.auth-card-setup .auth-intro {
  margin-top:-7px;
  line-height:1.5;
}
.auth-card-setup .setup-note {
  display:flex;
  align-items:flex-start;
  gap:12px;
  padding:12px 14px;
  font-size:13px;
  line-height:1.45;
}
.auth-card-setup .setup-note .icon {
  width:19px;
  height:19px;
  margin-top:1px;
  flex:0 0 19px;
}
.auth-card-setup form {
  gap:12px;
}
.auth-card-setup .form-row {
  grid-template-columns:repeat(2,minmax(0,1fr));
  gap:14px;
}
.auth-card-setup .field {
  min-width:0;
  gap:5px;
}
.auth-card-setup .field label {
  line-height:1.35;
}
.auth-card-setup input {
  min-width:0;
  min-height:43px;
}
.auth-card-setup .field-hint {
  font-size:11px;
  line-height:1.35;
}
.auth-card-setup .auth-submit {
  margin-top:2px;
}
@media (max-width:1024px) {
  .auth-shell {
    grid-template-columns:1fr;
    grid-template-rows:auto 1fr;
  }
  .auth-story-body {
    transform:none;
  }
  .auth-card-setup {
    max-width:540px;
  }
}
@media (max-width:640px) {
  .auth-card-setup {
    max-width:440px;
    padding:23px 19px;
    gap:13px;
  }
  .auth-card-setup .form-row {
    grid-template-columns:minmax(0,1fr);
    gap:11px;
  }
  .auth-card-setup .setup-note {
    gap:10px;
    padding:11px 12px;
  }
}
@media (max-height:780px) and (min-width:1025px) {
  .auth-story-body { transform:translateY(-8px); }
  .auth-main { padding-block:22px; }
  .auth-card-setup { padding-block:22px; gap:11px; }
  .auth-card-setup form { gap:9px; }
  .auth-card-setup input { min-height:40px; }
}

/* Breathing room for typed text inside guest/auth fields. */
.auth-card .input-wrap > input {
  box-sizing:border-box;
  padding:10px 16px !important;
  text-indent:0;
}
.auth-card .input-wrap.input-password > input {
  padding-right:48px !important;
}
.auth-card .input-wrap .password-toggle {
  right:9px;
}
@media (max-width:640px) {
  .auth-card .input-wrap > input {
    padding-left:15px !important;
    padding-right:15px !important;
  }
  .auth-card .input-wrap.input-password > input {
    padding-right:46px !important;
  }
}


/* Keep paired setup inputs on the same baseline even when one has helper text. */
.auth-card-setup .form-row {
  align-items:start;
}
.auth-card-setup .form-row > .field {
  align-self:start;
  align-content:start;
}
.auth-card-setup .field {
  grid-auto-rows:max-content;
}
.auth-card-setup .input-wrap {
  min-height:43px;
}
.auth-card-setup .field-hint {
  margin-top:0;
}
@media (max-height:780px) and (min-width:1025px) {
  .auth-card-setup .input-wrap {
    min-height:40px;
  }
}

/* Password pair: fixed label + control rows guarantee identical input baselines. */
.auth-card-setup .setup-password-row {
  align-items:start;
}
.auth-card-setup .setup-password-row > .field {
  display:grid;
  grid-template-rows:18px 44px auto;
  align-content:start;
  align-items:start;
  gap:5px;
}
.auth-card-setup .setup-password-row > .field > label {
  grid-row:1;
  min-height:18px;
  line-height:18px;
}
.auth-card-setup .setup-password-row > .field > .input-wrap {
  grid-row:2;
  width:100%;
  height:44px;
  min-height:44px;
}
.auth-card-setup .setup-password-row > .field > .input-wrap > input {
  width:100%;
  height:44px;
  min-height:44px;
}
.auth-card-setup .setup-password-row > .field > .field-hint,
.auth-card-setup .setup-password-row > .field > .error {
  grid-row:3;
  margin:0;
}
@media (max-height:780px) and (min-width:1025px) {
  .auth-card-setup .setup-password-row > .field {
    grid-template-rows:18px 40px auto;
  }
  .auth-card-setup .setup-password-row > .field > .input-wrap,
  .auth-card-setup .setup-password-row > .field > .input-wrap > input {
    height:40px;
    min-height:40px;
  }
}


/* ─────────────────────────────────────────────────────────────────
   Spectra-inspired dashboard skin — clean light UI, pill navigation,
   slim icon rail, soft cards and rose/violet analytic accents.
   Domain markup and Laravel data bindings remain untouched.
   ───────────────────────────────────────────────────────────────── */
:root {
  --spectra-page:#f5f4f7;
  --spectra-paper:#ffffff;
  --spectra-paper-soft:#fbfafc;
  --spectra-ink:#20212b;
  --spectra-muted:#858590;
  --spectra-line:#ecebf0;
  --spectra-rose:#e94f88;
  --spectra-pink:#f36a9b;
  --spectra-purple:#7964df;
  --spectra-lilac:#b1a2f4;
  --spectra-green:#35a987;
  --spectra-shadow:0 5px 22px rgba(36,31,52,.045),0 1px 2px rgba(36,31,52,.025);
  --color-primary:#25242d;
  --color-primary-hover:#111116;
  --color-primary-active:#09090c;
  --color-primary-soft:#f8e8ef;
  --text-primary:var(--spectra-ink);
  --text-secondary:#656570;
  --text-muted:var(--spectra-muted);
  --surface-default:#fff;
  --surface-subtle:#faf9fb;
  --surface-page:var(--spectra-page);
  --border-default:var(--spectra-line);
  --border-strong:#dedde4;
  --border-focus:#d84f84;
  --shadow-card:var(--spectra-shadow);
  --shadow-hover:0 12px 28px rgba(35,29,50,.085);
  --shadow-dropdown:0 18px 48px rgba(35,29,50,.14);
  --shadow-focus:0 0 0 4px rgba(233,79,136,.13);
  --sidebar-width:224px;
  --sidebar-width-collapsed:76px;
  --sidebar-active-width:var(--sidebar-width);
  --topbar-height:72px;
  --radius-bento:19px;
  --radius-lg:18px;
  --radius-md:13px;
  --radius-input:11px;
}
html { background:var(--spectra-page); }
body.app-body {
  background:var(--spectra-page);
  color:var(--spectra-ink);
}
.app-shell {
  grid-template-columns:76px minmax(0,1fr)!important;
  background:var(--spectra-page);
}
.workspace {
  min-width:0;
  padding:12px 22px 30px;
}
.main {
  max-width:1580px;
  padding:12px 3px 40px;
}
.page-heading { margin:4px 0 20px; }
.page-heading h1 {
  color:var(--spectra-ink);
  font-size:25px;
  font-weight:700;
  letter-spacing:-.04em;
}

/* Slim vertical icon rail (expands on hover/focus so every existing item remains usable). */
.sidebar.sidebar-desktop {
  position:sticky;
  top:12px;
  width:62px;
  height:calc(100dvh - 24px);
  margin:12px 0 12px 10px;
  padding:10px 0 16px;
  overflow-x:visible;
  overflow-y:auto;
  background:rgba(255,255,255,.96);
  border:1px solid #eeedf1;
  border-radius:19px;
  box-shadow:var(--spectra-shadow);
  z-index:55;
  transition:width 180ms ease,box-shadow 180ms ease;
}
.sidebar.sidebar-desktop:hover,
.sidebar.sidebar-desktop:focus-within {
  width:218px;
  box-shadow:0 16px 42px rgba(31,26,44,.13);
}
.sidebar.sidebar-desktop .sidebar-brand {
  width:44px;
  height:44px;
  min-height:44px;
  justify-content:center;
  gap:10px;
  padding:7px;
  margin:3px auto 20px;
  border-radius:14px;
  background:#fbf2f6;
}
.sidebar.sidebar-desktop .brand-mark { width:29px;height:29px; }
.sidebar.sidebar-desktop .brand-word,
.sidebar.sidebar-desktop .nav-heading,
.sidebar.sidebar-desktop .nav-link span:not(.nav-current),
.sidebar.sidebar-desktop .nav-group-title span,
.sidebar.sidebar-desktop .nav-group .chevron,
.sidebar.sidebar-desktop .nav-group-links { display:none; }
.sidebar.sidebar-desktop:hover .sidebar-brand,
.sidebar.sidebar-desktop:focus-within .sidebar-brand {
  width:calc(100% - 20px);
  justify-content:flex-start;
  margin:3px 10px 20px;
  padding:9px;
  background:transparent;
}
.sidebar.sidebar-desktop:hover .brand-word,
.sidebar.sidebar-desktop:focus-within .brand-word,
.sidebar.sidebar-desktop:hover .nav-heading,
.sidebar.sidebar-desktop:focus-within .nav-heading,
.sidebar.sidebar-desktop:hover .nav-link span:not(.nav-current),
.sidebar.sidebar-desktop:focus-within .nav-link span:not(.nav-current),
.sidebar.sidebar-desktop:hover .nav-group-title span,
.sidebar.sidebar-desktop:focus-within .nav-group-title span,
.sidebar.sidebar-desktop:hover .nav-group .chevron,
.sidebar.sidebar-desktop:focus-within .nav-group .chevron { display:revert; }
.sidebar.sidebar-desktop:hover .nav-group-links,
.sidebar.sidebar-desktop:focus-within .nav-group-links { display:grid; }
.sidebar.sidebar-desktop .sidebar-nav { padding:0 7px; gap:5px; }
.sidebar.sidebar-desktop .nav-link,
.sidebar.sidebar-desktop .nav-group-title {
  width:44px;
  min-height:43px;
  justify-content:center;
  margin:0 auto;
  padding:0;
  gap:10px;
  color:#888792;
  border-radius:13px;
  font-size:13px;
}
.sidebar.sidebar-desktop .nav-link .icon,
.sidebar.sidebar-desktop .nav-group-title .icon { width:19px;height:19px;color:#878691; }
.sidebar.sidebar-desktop .nav-link.is-active,
.sidebar.sidebar-desktop .nav-link[aria-current="page"] {
  color:var(--spectra-rose);
  background:#fcecf2;
}
.sidebar.sidebar-desktop .nav-link.is-active .icon,
.sidebar.sidebar-desktop .nav-link[aria-current="page"] .icon { color:var(--spectra-rose); }
.sidebar.sidebar-desktop .nav-link.is-active::before,
.sidebar.sidebar-desktop .nav-link[aria-current="page"]::before { display:none; }
.sidebar.sidebar-desktop:hover .nav-link,
.sidebar.sidebar-desktop:hover .nav-group-title,
.sidebar.sidebar-desktop:focus-within .nav-link,
.sidebar.sidebar-desktop:focus-within .nav-group-title {
  width:100%;
  justify-content:flex-start;
  padding:0 11px;
  margin:0;
}
.sidebar.sidebar-desktop .nav-group-links { margin:4px 0 5px 14px;border-color:#eeeaf0; }
.sidebar.sidebar-desktop .nav-group-links .nav-link { min-height:36px; }

/* Top header: compact brand + horizontal pill tabs + search and account. */
.topbar {
  position:sticky;
  top:10px;
  z-index:60;
  display:flex;
  align-items:center;
  gap:15px;
  min-height:70px;
  margin:0 0 18px;
  padding:0 18px;
  border:1px solid rgba(255,255,255,.92);
  border-radius:19px;
  background:rgba(255,255,255,.92);
  box-shadow:var(--spectra-shadow);
  backdrop-filter:blur(18px);
  -webkit-backdrop-filter:blur(18px);
}
.topbar-left { display:flex;align-items:center;gap:12px;flex:0 0 auto; }
.studio-topbrand { display:flex;align-items:center;min-width:122px; }
.studio-topbrand img { display:block;width:132px;height:auto; }
.studio-primary-nav {
  display:flex;
  align-items:center;
  justify-content:center;
  gap:4px;
  min-width:0;
  margin-inline:auto;
  padding:5px;
  border-radius:999px;
  background:#f6f5f7;
}
.studio-primary-link {
  display:inline-flex;
  align-items:center;
  justify-content:center;
  min-height:37px;
  padding:0 14px;
  border-radius:999px;
  color:#777681;
  font-size:12px;
  font-weight:600;
  text-decoration:none;
  white-space:nowrap;
  transition:background .16s ease,color .16s ease,box-shadow .16s ease;
}
.studio-primary-link:hover { color:#25242d;background:rgba(255,255,255,.75); }
.studio-primary-link.is-active {
  color:#fff;
  background:#24232c;
  box-shadow:0 3px 8px rgba(20,18,26,.12);
}
.topbar-right { display:flex;align-items:center;gap:11px;flex:0 0 auto; }
.studio-quick-search { flex:0 1 154px;max-width:154px; }
.studio-quick-search input {
  min-height:37px;
  padding-left:35px;
  padding-right:8px;
  border:1px solid #eeedf1;
  border-radius:999px;
  background:#faf9fb;
  font-size:12px;
}
.studio-quick-search > .icon { left:12px;width:15px;height:15px;color:#8b8994; }
.studio-quick-search kbd { display:none; }
.topbar-live-clock { display:none; }
.profile-trigger { padding:4px 5px 4px 7px;gap:8px;border-radius:999px; }
.profile-trigger:hover { background:#f8f6f8; }
.profile-trigger .avatar {
  width:34px;height:34px;
  color:#fff;
  background:linear-gradient(145deg,#e85b91,#8e63d9);
}
.profile-trigger-label strong { color:#36343e;font-size:11px; }
.profile-trigger-label small { color:#9997a0;font-size:10px; }
.profile-trigger > .icon { width:13px;height:13px;color:#9997a0; }
.profile-popover {
  top:calc(100% + 10px);
  border:1px solid #eeeaf0;
  border-radius:17px;
  background:rgba(255,255,255,.97);
  box-shadow:var(--shadow-dropdown);
  backdrop-filter:blur(16px);
}
.studio-mobile-wordmark { display:none; }

/* Flat white dashboard surfaces like the reference, rather than blue glass panels. */
.card,.kpi-card,.bento-panel,.bento-stat,.order-preview,.studio-customer-card,
.composer-summary,.filter-toolbar,.report-filter,.module-search,.operation-intro,
.stock-card,.qris-panel,.shift-review {
  color:var(--spectra-ink);
  background:#fff;
  border:1px solid rgba(235,233,239,.9);
  border-radius:18px;
  box-shadow:var(--spectra-shadow);
  backdrop-filter:none;
  -webkit-backdrop-filter:none;
}
.card { padding:20px; }
.bento { gap:14px; }
.bento-hero {
  min-height:112px;
  padding:23px 25px;
  border:1px solid #f0eaf0;
  border-radius:20px;
  background:linear-gradient(110deg,#fff 0%,#fff8fb 100%);
  box-shadow:var(--spectra-shadow);
}
.bento-hero::after { display:none; }
.bento-hero-title { color:#282631;font-size:25px;font-weight:700;letter-spacing:-.045em; }
.bento-hero-sub { color:#8b8993;font-size:13px; }
.bento-cta {
  color:#fff;
  background:#25242d;
  border:0;
  border-radius:999px;
  box-shadow:none;
}
.bento-cta:hover { color:#fff;background:#111116; }
.bento-stat {
  min-height:122px;
  height:auto;
  padding:17px 18px;
  border-radius:18px;
  box-shadow:var(--spectra-shadow);
}
.bento-stat-primary {
  background:linear-gradient(135deg,#eb5b91 0%,#d83e86 55%,#8d62d7 100%);
  border:0;
  box-shadow:0 10px 24px rgba(219,66,134,.15);
}
.bento-stat-primary .bento-stat-label,
.bento-stat-primary .bento-stat-foot { color:rgba(255,255,255,.82); }
.bento-stat-primary .bento-stat-value { color:#fff;font-size:28px; }
.bento-stat-label { color:#8b8994;font-size:12px; }
.bento-stat-value { color:#25242d;font-size:25px;font-weight:750; }
.bento-stat-plain .bento-icon { background:#f8f1f6;color:#d84f84; }
.bento-icon { border-radius:11px; }
.bento-panel { padding:20px; }
.bento-panel-head h2 { color:#302e39;font-size:15px;font-weight:700; }
.bento-panel-head p { color:#a09da7;font-size:11px; }
.bento-link { color:#d94d86;font-size:12px;font-weight:650; }
.bento-area { min-height:220px; }
.bento-area-svg { overflow:visible; }
.chart-grid { stroke:#f0edf2;stroke-width:1; }
.chart-point .chart-dot { background:#df5890;border-color:#fff;box-shadow:0 0 0 4px rgba(223,88,144,.12); }
.chart-tip { border-radius:12px;background:#25242d;color:white; }

/* Common modules, tables and forms. */
.page-heading h1 { color:#25242d; }
.section-header h2,.bento-panel-head h2 { color:#302e39; }
.main table { background:#fff;border-collapse:separate;border-spacing:0; }
.main thead th {
  color:#8a8792;
  background:#faf9fb;
  border-bottom:1px solid #efedf1;
  font-size:11px;
  font-weight:700;
  letter-spacing:.035em;
}
.main tbody tr { border-color:#f0eef2; }
.main tbody tr:hover { background:#fcf8fa; }
.main th,.main td { padding:13px 14px; }
.main th[scope="row"] { color:#302e39; }
.status-badge { border-radius:999px;min-height:24px;padding:0 10px;font-weight:650; }
.btn,.studio-page-primary {
  min-height:40px;
  padding:0 16px;
  border-radius:999px;
  color:#fff;
  background:#26252e;
  border:0;
  box-shadow:none;
  font-size:12px;
  font-weight:650;
}
.btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger),
.studio-page-primary { background:#25242d;color:#fff;border:0; }
.btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger):hover,
.studio-page-primary:hover { background:#111116;color:#fff; }
.btn.btn-secondary,.btn.btn-ghost {
  color:#5d5a65;
  background:#f5f4f6;
  border:1px solid #eceaf0;
}
.btn.btn-secondary:hover,.btn.btn-ghost:hover { color:#d94d86;background:#fff3f7;border-color:#f3d6e2; }
.main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
.main select,.main textarea {
  color:#302e39;
  background:#fff;
  border:1px solid #e7e5eb;
  border-radius:11px;
}
.main input:focus,.main select:focus,.main textarea:focus {
  border-color:#df6d9a;
  box-shadow:0 0 0 4px rgba(223,88,144,.11);
}
.feedback { border-radius:13px;box-shadow:none;backdrop-filter:none; }
.pagination a,.pagination span { border-radius:999px; }
.empty-state-icon { color:#d94d86;background:#fff0f5;border-radius:16px; }
.bento-chart,.bento-attention { min-width:0; }

/* Mobile keeps the native full-label navigation drawer and compact header. */
@media (max-width:1180px) {
  .studio-primary-nav { gap:2px; }
  .studio-primary-link { padding:0 10px;font-size:11px; }
  .studio-topbrand { min-width:100px; }
  .studio-topbrand img { width:112px; }
  .studio-quick-search { display:none; }
}
@media (max-width:1024px) {
  .app-shell { grid-template-columns:minmax(0,1fr)!important; }
  .sidebar.sidebar-desktop { display:none; }
  .topbar { top:8px;min-height:62px;padding:0 14px;margin-bottom:15px; }
  .studio-topbrand { display:none; }
  .studio-mobile-wordmark { display:inline;font-size:14px;font-weight:750;color:#25242d; }
  .studio-primary-nav { margin-left:auto;margin-right:0; }
  .studio-primary-link { min-height:34px;padding:0 10px; }
  .topbar-right { gap:7px; }
  .profile-trigger-label,.profile-trigger > .icon { display:none; }
  .mobile-navigation {
    width:min(300px,86vw);
    background:#fff;
    border-right:1px solid #eceaf0;
    box-shadow:20px 0 50px rgba(28,24,37,.16);
  }
  .mobile-navigation .sidebar-brand { color:#282631;background:#faf7fa; }
  .mobile-navigation .nav-link,.mobile-navigation .nav-group-title { color:#696773; }
  .mobile-navigation .nav-link .icon,.mobile-navigation .nav-group-title .icon { color:#8d8995; }
  .mobile-navigation .nav-link.is-active,.mobile-navigation .nav-link[aria-current="page"] { color:#d94d86;background:#fff0f5; }
  .mobile-navigation .nav-link.is-active .icon,.mobile-navigation .nav-link[aria-current="page"] .icon { color:#d94d86; }
  .mobile-navigation .nav-heading { color:#a29eaa; }
  .mobile-navigation .nav-group-links { border-color:#eeeaf0; }
  .mobile-navigation .nav-group-links .nav-link { color:#777480; }
}
@media (max-width:760px) {
  .workspace { padding:8px 10px 22px; }
  .topbar { min-height:58px;gap:7px;padding:0 10px;border-radius:15px; }
  .studio-primary-nav { overflow-x:auto;max-width:calc(100vw - 148px);justify-content:flex-start;scrollbar-width:none; }
  .studio-primary-nav::-webkit-scrollbar { display:none; }
  .studio-primary-link { min-height:32px;padding:0 9px;font-size:10px; }
  .topbar-left { gap:7px; }
  .topbar-right { flex:0 0 auto; }
  .main { padding:10px 1px 26px; }
  .bento { grid-template-columns:repeat(2,minmax(0,1fr));gap:10px; }
  .bento-hero { grid-column:1 / -1;padding:19px; }
  .bento-stat { min-height:110px;padding:14px; }
  .bento-stat-value { font-size:22px;overflow-wrap:anywhere; }
  .bento-chart,.bento-attention { grid-column:1 / -1; }
  .module-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); }
}
@media (max-width:420px) {
  .studio-mobile-wordmark { display:none; }
  .studio-primary-nav { max-width:calc(100vw - 105px); }
  .studio-primary-link { padding-inline:8px;font-size:10px; }
  .topbar-left { flex-shrink:0; }
  .bento { grid-template-columns:1fr; }
  .bento-hero { grid-column:1; }
  .module-kpis { grid-template-columns:1fr; }
}
@media (prefers-reduced-motion:reduce) {
  .sidebar.sidebar-desktop,.studio-primary-link { transition:none; }
}


/* Keep the icon rail visually clear and prevent the expanded rail from clipping. */
.sidebar.sidebar-desktop { overflow:visible; }
.sidebar.sidebar-desktop .sidebar-nav { overflow:visible; }
.sidebar.sidebar-desktop .nav-link,
.sidebar.sidebar-desktop .nav-group-title { flex-shrink:0; }
.sidebar.sidebar-desktop .nav-link:focus-visible,
.sidebar.sidebar-desktop .nav-group-title:focus-visible {
  outline:2px solid rgba(225,82,139,.35);
  outline-offset:2px;
}
@media (max-width:1024px) {
  .mobile-navigation .brand-mark { filter:none; }
}


/* Guest pages use the same clean neutral + rose visual language. */
body.guest-body {
  color:#25242d;
  background:#f5f4f7;
}
.guest-body .auth-story {
  color:#25242d;
  background:
    radial-gradient(ellipse at 8% 10%,rgba(232,91,145,.07),transparent 35%),
    linear-gradient(145deg,#fff 0%,#fcfafc 100%);
  border-right:1px solid #eeecf1;
}
.guest-body .auth-story::after { display:none; }
.guest-body .auth-eyebrow { color:#d94d86; }
.guest-body .auth-story h2 { color:#25242d; }
.guest-body .auth-story-text { color:#777580; }
.guest-body .auth-flow li { color:#777580; }
.guest-body .auth-story .auth-flow li::before { background:#e9e5eb; }
.guest-body .auth-story .auth-flow li::after {
  background:#e45a91;
  box-shadow:0 0 0 4px #fff;
}
.guest-body .auth-main {
  background:#f5f4f7;
  backdrop-filter:none;
}
.guest-body .auth-card {
  border:1px solid #eeecf1;
  border-radius:22px;
  background:#fff;
  box-shadow:0 10px 35px rgba(36,31,52,.065);
  backdrop-filter:none;
  -webkit-backdrop-filter:none;
}
.guest-body .auth-card h1 { color:#25242d; }
.guest-body .auth-intro { color:#85828d; }
.guest-body .auth-card .eyebrow,
.guest-body .coachpro-login-kicker { color:#d94d86; }
.guest-body .auth-card input {
  background:#fff;
  border-color:#e8e5eb;
  border-radius:11px;
}
.guest-body .auth-card input:focus {
  border-color:#df6d9a;
  box-shadow:0 0 0 4px rgba(223,88,144,.11);
}
.guest-body .auth-card .auth-submit,
.guest-body .auth-card .btn {
  color:#fff;
  background:#25242d;
  border-radius:999px;
  box-shadow:none;
}
.guest-body .auth-card .auth-submit:hover,
.guest-body .auth-card .btn:hover { background:#111116; }
.guest-body .setup-note {
  color:#66636e;
  background:#faf8fb;
  border:1px solid #efedf1;
  border-radius:13px;
}
@media (max-width:1024px) {
  .guest-body .auth-story {
    background:#fff;
    border-bottom:1px solid #eeecf1;
  }
}


/* ===== INLINE APP CSS: public\css\laundryku-blue.css ===== */

/* Laundryku — Blue Horizon skin
   Visual layer inspired by the supplied dashboard reference.
   White surfaces, cool blue accents, slim icon rail and pill navigation.
   Business markup, Laravel bindings and print rules remain untouched. */

:root {
  --spectra-page: #f4f8fd;
  --spectra-paper: #ffffff;
  --spectra-paper-soft: #f8fbff;
  --spectra-ink: #17324f;
  --spectra-muted: #73859b;
  --spectra-line: #e5edf7;
  --spectra-rose: #2563eb;
  --spectra-pink: #4b91ec;
  --spectra-purple: #38a6dc;
  --spectra-lilac: #a8d4f8;
  --spectra-green: #259b75;
  --spectra-shadow: 0 6px 24px rgba(35, 78, 135, .055), 0 1px 3px rgba(35, 78, 135, .035);

  --deep-ocean: #123c72;
  --ocean-blue: #174f96;
  --primary-blue: #2563eb;
  --sky-blue: #69b7f1;
  --cyan: #39a7d9;
  --aqua-mint: #9bd5fa;
  --bg-page: #f4f8fd;
  --surface: #ffffff;
  --soft-surface: #f8fbff;
  --primary-soft: #eaf3ff;
  --border-soft: #e5edf7;
  --ink-primary: #17324f;
  --ink-secondary: #526b87;
  --ink-muted: #73859b;

  --color-primary: #2563eb;
  --color-primary-hover: #1d4ed8;
  --color-primary-active: #1749b5;
  --color-primary-soft: #eaf3ff;
  --text-primary: #17324f;
  --text-secondary: #526b87;
  --text-muted: #73859b;
  --surface-default: #ffffff;
  --surface-subtle: #f7faff;
  --surface-page: #f4f8fd;
  --surface-accent: #eaf3ff;
  --hover-surface: #f0f6ff;
  --input-border: #d7e3f1;
  --border-default: #e5edf7;
  --border-strong: #c8d8eb;
  --border-focus: #4388ed;

  --gradient-sidebar: #ffffff;
  --gradient-primary-stat: linear-gradient(135deg, #2d7ce5 0%, #1859bd 100%);
  --gradient-hero: linear-gradient(115deg, #ffffff 0%, #edf5ff 100%);

  --shadow-card: var(--spectra-shadow);
  --shadow-hover: 0 12px 30px rgba(35, 78, 135, .095);
  --shadow-dropdown: 0 18px 48px rgba(25, 61, 111, .14);
  --shadow-focus: 0 0 0 4px rgba(37, 99, 235, .13);
}

/* App canvas */
html,
body.app-body,
body.guest-body {
  color: var(--spectra-ink);
  background: var(--spectra-page);
}

body.app-body {
  background:
    radial-gradient(ellipse at 88% 0%, rgba(87, 157, 232, .055), transparent 31%),
    linear-gradient(145deg, #f5f9ff 0%, #f8fbff 52%, #f1f6fd 100%);
  background-attachment: fixed;
}

.app-shell {
  grid-template-columns: 76px minmax(0, 1fr) !important;
  background: transparent;
}

.workspace {
  min-width: 0;
  padding: 12px 22px 30px;
}

.main {
  width: 100%;
  max-width: 1580px;
  padding: 12px 3px 40px;
}

.page-heading { margin: 4px 0 20px; }
.page-heading h1 {
  color: #17324f;
  font-size: clamp(23px, 2.2vw, 29px);
  font-weight: 750;
  letter-spacing: -.045em;
}
.page-heading .eyebrow { color: #367bd2; }

/* Slim white icon rail; expands on hover/focus like the reference. */
.sidebar.sidebar-desktop {
  position: sticky;
  top: 12px;
  width: 62px;
  height: calc(100dvh - 24px);
  margin: 12px 0 12px 10px;
  padding: 10px 0 16px;
  overflow-x: visible;
  overflow-y: auto;
  background: rgba(255, 255, 255, .98);
  border: 1px solid #e7eef8;
  border-radius: 19px;
  box-shadow: 0 6px 24px rgba(34, 75, 130, .055);
  z-index: 55;
  transition: width 180ms ease, box-shadow 180ms ease;
}

.sidebar.sidebar-desktop:hover,
.sidebar.sidebar-desktop:focus-within {
  width: 218px;
  background: #ffffff;
  box-shadow: 0 16px 42px rgba(27, 67, 124, .13);
}

.sidebar.sidebar-desktop .sidebar-brand {
  width: 44px;
  height: 44px;
  min-height: 44px;
  justify-content: center;
  gap: 10px;
  padding: 7px;
  margin: 3px auto 20px;
  color: #1c4f91;
  border: 1px solid #e8f1fc;
  border-radius: 14px;
  background: #eff6ff;
}

.sidebar.sidebar-desktop .brand-mark { width: 29px; height: 29px; }
.sidebar.sidebar-desktop .brand-word,
.sidebar.sidebar-desktop .nav-heading,
.sidebar.sidebar-desktop .nav-link span:not(.nav-current),
.sidebar.sidebar-desktop .nav-group-title span,
.sidebar.sidebar-desktop .nav-group .chevron,
.sidebar.sidebar-desktop .nav-group-links { display: none; }

.sidebar.sidebar-desktop:hover .sidebar-brand,
.sidebar.sidebar-desktop:focus-within .sidebar-brand {
  width: calc(100% - 20px);
  justify-content: flex-start;
  margin: 3px 10px 20px;
  padding: 9px;
  color: #17324f;
  background: #f7faff;
}

.sidebar.sidebar-desktop:hover .brand-word,
.sidebar.sidebar-desktop:focus-within .brand-word,
.sidebar.sidebar-desktop:hover .nav-heading,
.sidebar.sidebar-desktop:focus-within .nav-heading,
.sidebar.sidebar-desktop:hover .nav-link span:not(.nav-current),
.sidebar.sidebar-desktop:focus-within .nav-link span:not(.nav-current),
.sidebar.sidebar-desktop:hover .nav-group-title span,
.sidebar.sidebar-desktop:focus-within .nav-group-title span,
.sidebar.sidebar-desktop:hover .nav-group .chevron,
.sidebar.sidebar-desktop:focus-within .nav-group .chevron {
  display: revert;
}

.sidebar.sidebar-desktop:hover .nav-group-links,
.sidebar.sidebar-desktop:focus-within .nav-group-links { display: grid; }

.sidebar.sidebar-desktop .sidebar-nav {
  padding: 0 7px;
  gap: 5px;
}

.sidebar.sidebar-desktop .nav-link,
.sidebar.sidebar-desktop .nav-group-title {
  width: 44px;
  min-height: 43px;
  justify-content: center;
  margin: 0 auto;
  padding: 0;
  gap: 10px;
  color: #7a8ca4;
  border-radius: 13px;
  font-size: 13px;
}

.sidebar.sidebar-desktop .nav-link .icon,
.sidebar.sidebar-desktop .nav-group-title .icon {
  width: 19px;
  height: 19px;
  color: #8194ad;
}

.sidebar.sidebar-desktop .nav-link:hover,
.sidebar.sidebar-desktop .nav-group-title:hover {
  color: #245fae;
  background: #f4f8ff;
}

.sidebar.sidebar-desktop .nav-link.is-active,
.sidebar.sidebar-desktop .nav-link[aria-current="page"] {
  color: #1f62c4;
  background: #eaf3ff;
  box-shadow: inset 0 0 0 1px #dceaff;
}

.sidebar.sidebar-desktop .nav-link.is-active .icon,
.sidebar.sidebar-desktop .nav-link[aria-current="page"] .icon { color: #2563eb; }

.sidebar.sidebar-desktop .nav-link.is-active::before,
.sidebar.sidebar-desktop .nav-link[aria-current="page"]::before { display: none; }

.sidebar.sidebar-desktop:hover .nav-link,
.sidebar.sidebar-desktop:hover .nav-group-title,
.sidebar.sidebar-desktop:focus-within .nav-link,
.sidebar.sidebar-desktop:focus-within .nav-group-title {
  width: 100%;
  justify-content: flex-start;
  padding: 0 11px;
  margin: 0;
}

.sidebar.sidebar-desktop .nav-heading {
  color: #8b9bb0;
  font-size: 10px;
  letter-spacing: .12em;
}

.sidebar.sidebar-desktop .nav-group-links {
  margin: 4px 0 5px 14px;
  border-color: #e5edf7;
}

.sidebar.sidebar-desktop .nav-group-links .nav-link { min-height: 36px; }

/* Top header: white capsule, blue pill navigation, search and account. */
.topbar {
  position: sticky;
  top: 10px;
  z-index: 60;
  display: flex;
  align-items: center;
  gap: 15px;
  min-height: 70px;
  margin: 0 0 18px;
  padding: 0 18px;
  border: 1px solid rgba(255, 255, 255, .98);
  border-radius: 19px;
  background: rgba(255, 255, 255, .96);
  box-shadow: 0 6px 24px rgba(35, 78, 135, .055);
  backdrop-filter: blur(18px);
  -webkit-backdrop-filter: blur(18px);
}

.topbar-left { display: flex; align-items: center; gap: 12px; flex: 0 0 auto; }
.studio-topbrand { display: flex; align-items: center; min-width: 122px; }
.studio-topbrand img { display: block; width: 132px; height: auto; }

.studio-primary-nav {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  min-width: 0;
  margin-inline: auto;
  padding: 5px;
  border-radius: 999px;
  background: #f3f7fd;
  border: 1px solid #edf2fa;
}

.studio-primary-link {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 37px;
  padding: 0 14px;
  border-radius: 999px;
  color: #71839a;
  font-size: 12px;
  font-weight: 650;
  text-decoration: none;
  white-space: nowrap;
  transition: background .16s ease, color .16s ease, box-shadow .16s ease;
}

.studio-primary-link:hover {
  color: #205da9;
  background: #ffffff;
}

.studio-primary-link.is-active {
  color: #ffffff;
  background: linear-gradient(135deg, #2b75d8, #1e5dbc);
  box-shadow: 0 4px 10px rgba(37, 99, 235, .19);
}

.topbar-right { display: flex; align-items: center; gap: 11px; flex: 0 0 auto; }
.studio-quick-search { flex: 0 1 154px; max-width: 154px; }

.studio-quick-search input {
  min-height: 37px;
  padding-left: 35px;
  padding-right: 8px;
  border: 1px solid #e5edf7;
  border-radius: 999px;
  background: #f8fbff;
  color: #17324f;
  font-size: 12px;
}

.studio-quick-search > .icon { left: 12px; width: 15px; height: 15px; color: #8799af; }
.studio-quick-search input:focus { border-color: #8bb8f1; box-shadow: 0 0 0 3px rgba(37, 99, 235, .10); }
.studio-quick-search kbd { display: none; }
.topbar-live-clock { display: none; }

.profile-trigger { padding: 4px 5px 4px 7px; gap: 8px; border-radius: 999px; }
.profile-trigger:hover { background: #f2f7ff; }
.profile-trigger .avatar {
  width: 34px;
  height: 34px;
  color: #ffffff;
  background: linear-gradient(145deg, #3487e8, #1858b7);
  box-shadow: 0 5px 12px rgba(37, 99, 235, .18);
}
.profile-trigger-label strong { color: #23405f; font-size: 11px; }
.profile-trigger-label small { color: #8a9bb0; font-size: 10px; }
.profile-trigger > .icon { width: 13px; height: 13px; color: #8a9bb0; }

.profile-popover {
  top: calc(100% + 10px);
  border: 1px solid #e5edf7;
  border-radius: 17px;
  background: rgba(255, 255, 255, .98);
  box-shadow: var(--shadow-dropdown);
  backdrop-filter: blur(16px);
}

/* White cards and blue accent surfaces. */
.card,
.kpi-card,
.bento-panel,
.bento-stat,
.order-preview,
.studio-customer-card,
.composer-summary,
.filter-toolbar,
.report-filter,
.module-search,
.operation-intro,
.stock-card,
.qris-panel,
.shift-review {
  color: #17324f;
  background: #ffffff;
  border: 1px solid #e7eef8;
  border-radius: 18px;
  box-shadow: var(--spectra-shadow);
  backdrop-filter: none;
  -webkit-backdrop-filter: none;
}

.card { padding: 20px; }
.bento { gap: 14px; }

.bento-hero {
  position: relative;
  min-height: 112px;
  padding: 23px 25px;
  overflow: hidden;
  border: 1px solid #e3eefc;
  border-radius: 20px;
  background: linear-gradient(110deg, #ffffff 0%, #f0f6ff 100%);
  box-shadow: var(--spectra-shadow);
}

.bento-hero::after {
  content: "";
  position: absolute;
  width: 210px;
  height: 210px;
  right: 8%;
  top: -132px;
  border: 1px solid rgba(63, 132, 216, .13);
  border-radius: 50%;
  box-shadow: 0 0 0 28px rgba(63, 132, 216, .035), 0 0 0 58px rgba(63, 132, 216, .025);
  pointer-events: none;
}

.bento-hero-title {
  color: #173b63;
  font-size: 25px;
  font-weight: 750;
  letter-spacing: -.045em;
}

.bento-hero-sub { color: #7288a3; font-size: 13px; }

.bento-cta {
  position: relative;
  z-index: 1;
  color: #ffffff;
  background: linear-gradient(135deg, #2d7ce5, #1c5dbc);
  border: 0;
  border-radius: 999px;
  box-shadow: 0 6px 15px rgba(37, 99, 235, .18);
}

.bento-cta:hover { color: #ffffff; background: linear-gradient(135deg, #236ed3, #174fa8); }

.bento-stat {
  min-height: 122px;
  height: auto;
  padding: 17px 18px;
  border-radius: 18px;
  box-shadow: var(--spectra-shadow);
}

.bento-stat-primary {
  color: #ffffff;
  background: linear-gradient(135deg, #2e80e8 0%, #2367ce 56%, #174ea9 100%);
  border: 0;
  box-shadow: 0 10px 24px rgba(37, 99, 235, .17);
}

.bento-stat-primary .bento-stat-label,
.bento-stat-primary .bento-stat-foot { color: rgba(255, 255, 255, .84); }
.bento-stat-primary .bento-stat-value { color: #ffffff; font-size: 28px; }
.bento-stat-label { color: #8495aa; font-size: 12px; }
.bento-stat-value { color: #203d5e; font-size: 25px; font-weight: 750; }
.bento-stat-plain .bento-icon { background: #edf5ff; color: #286bc3; }
.bento-icon { border-radius: 11px; }
.bento-panel { padding: 20px; }
.bento-panel-head h2 { color: #203d5e; font-size: 15px; font-weight: 750; }
.bento-panel-head p { color: #8a9bb0; font-size: 11px; }
.bento-link { color: #286bc3; font-size: 12px; font-weight: 700; }
.bento-area { min-height: 220px; }
.bento-area-svg { overflow: visible; }
.chart-grid { stroke: #e9f0f8; stroke-width: 1; }
.chart-point .chart-dot {
  background: #347fe0;
  border-color: #ffffff;
  box-shadow: 0 0 0 4px rgba(52, 127, 224, .13);
}
.chart-tip { border-radius: 12px; background: #173a68; color: #ffffff; }
.chart-yaxis,
.bento-area-days { color: #91a1b5; }
.bento-chart-note { color: #768da9; }
.bento-attention-list a { color: #286bc3; }
.bento-row-action { color: #286bc3; background: #edf5ff; }
.bento-empty { color: #7e91a8; }
.bento-empty > .icon { color: #4688d8; }

/* Shared module surfaces, tables, controls, feedback. */
.page-heading h1 { color: #17324f; }
.section-header h2,
.bento-panel-head h2 { color: #203d5e; }

.main table {
  background: #ffffff;
  border-collapse: separate;
  border-spacing: 0;
}

.main thead th {
  color: #7186a0;
  background: #f6f9fe;
  border-bottom: 1px solid #e7eef8;
  font-size: 11px;
  font-weight: 750;
  letter-spacing: .035em;
}

.main tbody tr { border-color: #edf2f8; }
.main tbody tr:hover { background: #f7faff; }
.main th, .main td { padding: 13px 14px; }
.main th[scope="row"] { color: #203d5e; }
.table-wrap { border-radius: 15px; }
.cell-subtext { color: #8495aa; }

.field label,
.main label {
  color: #48617d;
  font-size: 13px;
  font-weight: 650;
}

.main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
.main select,
.main textarea {
  color: #17324f;
  background: #ffffff;
  border: 1px solid #dfe8f3;
  border-radius: 11px;
}

.main input:focus,
.main select:focus,
.main textarea:focus {
  border-color: #4c91e8;
  box-shadow: 0 0 0 4px rgba(37, 99, 235, .11);
  outline: 0;
}

.btn,
.studio-page-primary {
  min-height: 40px;
  padding: 0 16px;
  border-radius: 999px;
  color: #ffffff;
  background: linear-gradient(135deg, #2d78df, #1e5fbe);
  border: 0;
  box-shadow: none;
  font-size: 12px;
  font-weight: 700;
}

.btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger),
.studio-page-primary { background: linear-gradient(135deg, #2d78df, #1e5fbe); color: #ffffff; border: 0; }

.btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger):hover,
.studio-page-primary:hover { background: linear-gradient(135deg, #236aca, #174fa8); color: #ffffff; }

.btn.btn-secondary,
.btn.btn-ghost {
  color: #315d91;
  background: #f2f7ff;
  border: 1px solid #deebfb;
}

.btn.btn-secondary:hover,
.btn.btn-ghost:hover {
  color: #1d5db5;
  background: #eaf3ff;
  border-color: #cbdff8;
}

.feedback {
  border-radius: 13px;
  box-shadow: none;
  backdrop-filter: none;
}

.pagination a,
.pagination span {
  border-radius: 999px;
  border-color: #e1ebf8;
}

.pagination .active,
.pagination [aria-current="page"] {
  color: #ffffff;
  background: #2563eb;
}

.empty-state-icon {
  color: #2d70c7;
  background: #edf5ff;
  border-radius: 16px;
}

.status-badge { border-radius: 999px; min-height: 24px; padding: 0 10px; font-weight: 650; }

/* Mobile drawer and responsive topbar retain all existing navigation. */
.mobile-navigation {
  background: #ffffff;
  border-right: 1px solid #e5edf7;
  box-shadow: 20px 0 50px rgba(28, 55, 92, .16);
}

.mobile-navigation::backdrop,
dialog::backdrop {
  background: rgba(18, 42, 74, .32);
  backdrop-filter: blur(7px);
  -webkit-backdrop-filter: blur(7px);
}

@media (max-width: 1180px) {
  .studio-primary-nav { gap: 2px; }
  .studio-primary-link { padding: 0 10px; font-size: 11px; }
  .studio-topbrand { min-width: 100px; }
  .studio-topbrand img { width: 112px; }
  .studio-quick-search { display: none; }
}

@media (max-width: 1024px) {
  .app-shell { grid-template-columns: minmax(0, 1fr) !important; }
  .sidebar.sidebar-desktop { display: none; }
  .topbar { top: 8px; min-height: 62px; padding: 0 14px; margin-bottom: 15px; }
  .studio-topbrand { display: none; }
  .studio-mobile-wordmark { display: inline; font-size: 14px; font-weight: 750; color: #17324f; }
  .studio-primary-nav { margin-left: auto; margin-right: 0; }
  .studio-primary-link { min-height: 34px; padding: 0 10px; }
  .topbar-right { gap: 7px; }
  .profile-trigger-label,
  .profile-trigger > .icon { display: none; }
  .mobile-navigation { width: min(300px, 86vw); }
  .mobile-navigation .sidebar-brand { color: #17324f; background: #f1f6fe; }
  .mobile-navigation .nav-link,
  .mobile-navigation .nav-group-title { color: #5f7590; }
  .mobile-navigation .nav-link .icon,
  .mobile-navigation .nav-group-title .icon { color: #7f94af; }
  .mobile-navigation .nav-link.is-active,
  .mobile-navigation .nav-link[aria-current="page"] {
    color: #1e60bd;
    background: #eaf3ff;
  }
  .mobile-navigation .nav-link.is-active .icon,
  .mobile-navigation .nav-link[aria-current="page"] .icon { color: #1e60bd; }
  .mobile-navigation .nav-heading { color: #8b9bb0; }
  .mobile-navigation .nav-group-links { border-color: #e6edf7; }
  .mobile-navigation .nav-group-links .nav-link { color: #667e9a; }
}

@media (max-width: 760px) {
  .workspace { padding: 8px 10px 22px; }
  .topbar { min-height: 58px; gap: 7px; padding: 0 10px; border-radius: 15px; }
  .studio-primary-nav {
    overflow-x: auto;
    max-width: calc(100vw - 148px);
    justify-content: flex-start;
    scrollbar-width: none;
  }
  .studio-primary-nav::-webkit-scrollbar { display: none; }
  .studio-primary-link { min-height: 32px; padding: 0 9px; font-size: 10px; }
  .topbar-left { gap: 7px; }
  .topbar-right { flex: 0 0 auto; }
  .main { padding: 10px 1px 26px; }
  .bento { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
  .bento-hero { grid-column: 1 / -1; padding: 19px; }
  .bento-stat { min-height: 110px; padding: 14px; }
  .bento-stat-value { font-size: 22px; overflow-wrap: anywhere; }
  .bento-chart,
  .bento-attention { grid-column: 1 / -1; }
  .module-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 420px) {
  .studio-mobile-wordmark { display: none; }
  .studio-primary-nav { max-width: calc(100vw - 105px); }
  .studio-primary-link { padding-inline: 8px; font-size: 10px; }
  .topbar-left { flex-shrink: 0; }
  .bento { grid-template-columns: 1fr; }
  .bento-hero { grid-column: 1; }
  .module-kpis { grid-template-columns: 1fr; }
}

@media (prefers-reduced-motion: reduce) {
  .sidebar.sidebar-desktop,
  .studio-primary-link { transition: none; }
}

/* Guest authentication uses the same quiet white-blue visual identity. */
body.guest-body {
  color: #17324f;
  background: linear-gradient(145deg, #f5f9ff 0%, #eef5ff 100%);
}

.guest-body .auth-story {
  color: #17324f;
  background:
    radial-gradient(ellipse at 8% 8%, rgba(76, 144, 226, .09), transparent 36%),
    linear-gradient(145deg, #ffffff 0%, #f4f8ff 100%);
  border-right: 1px solid #e5edf7;
}

.guest-body .auth-story::after {
  border-color: rgba(62, 124, 204, .15);
  box-shadow: 0 0 0 32px rgba(62, 124, 204, .035), 0 0 0 70px rgba(62, 124, 204, .025);
}

.guest-body .auth-eyebrow { color: #2563c7; }
.guest-body .auth-story h2 { color: #17324f; }
.guest-body .auth-story-text,
.guest-body .auth-flow li { color: #6e829b; }
.guest-body .auth-story .auth-flow li::before { background: #dce7f5; }
.guest-body .auth-story .auth-flow li::after {
  background: #3b82dc;
  box-shadow: 0 0 0 4px #ffffff;
}

.guest-body .auth-main { background: rgba(244, 248, 253, .82); backdrop-filter: none; }
.guest-body .auth-card {
  border: 1px solid #e5edf7;
  border-radius: 22px;
  background: #ffffff;
  box-shadow: 0 10px 35px rgba(29, 69, 124, .075);
  backdrop-filter: none;
  -webkit-backdrop-filter: none;
}
.guest-body .auth-card h1 { color: #17324f; }
.guest-body .auth-intro { color: #7a8da4; }
.guest-body .auth-card .eyebrow,
.guest-body .coachpro-login-kicker { color: #2563c7; }
.guest-body .auth-card input {
  background: #ffffff;
  border-color: #dfe8f3;
  border-radius: 11px;
}
.guest-body .auth-card input:focus {
  border-color: #4c91e8;
  box-shadow: 0 0 0 4px rgba(37, 99, 235, .11);
}
.guest-body .auth-card .auth-submit,
.guest-body .auth-card .btn {
  color: #ffffff;
  background: linear-gradient(135deg, #2d78df, #1e5fbe);
  border-radius: 999px;
  box-shadow: none;
}
.guest-body .auth-card .auth-submit:hover,
.guest-body .auth-card .btn:hover { background: #1e5fbe; }
.guest-body .setup-note {
  color: #58708c;
  background: #f2f7ff;
  border: 1px solid #e1ecf9;
  border-radius: 13px;
}

@media (max-width: 1024px) {
  .guest-body .auth-story {
    background: #ffffff;
    border-bottom: 1px solid #e5edf7;
  }
}

@media print {
  body.app-body { background: #ffffff !important; }
}

/* Sidebar layout correction: reserve its expanded width in the grid so
   the workspace moves with it instead of being covered by the rail. */
@media (min-width: 1025px) {
  .app-shell {
    grid-template-columns: 76px minmax(0, 1fr) !important;
    transition: grid-template-columns 180ms ease;
  }

  .app-shell.sidebar-expanded {
    grid-template-columns: 236px minmax(0, 1fr) !important;
  }

  .workspace {
    min-width: 0;
  }
}

/* Compact rail: center each symbol and remove the submenu chevron.
   The chevron and labels return when the sidebar expands. */
.sidebar.sidebar-desktop:not(:hover):not(:focus-within) .sidebar-nav {
  align-items: center;
  gap: 8px;
}

.sidebar.sidebar-desktop:not(:hover):not(:focus-within) .nav-link,
.sidebar.sidebar-desktop:not(:hover):not(:focus-within) .nav-group-title {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 44px;
  height: 44px;
  min-height: 44px;
  margin-inline: auto;
  padding: 0;
  gap: 0;
}

.sidebar.sidebar-desktop:not(:hover):not(:focus-within) .nav-link > .icon,
.sidebar.sidebar-desktop:not(:hover):not(:focus-within) .nav-group-title > .icon:first-child {
  width: 20px;
  height: 20px;
  margin: 0 auto;
}

.sidebar.sidebar-desktop:not(:hover):not(:focus-within) .nav-group-title > .icon:last-child {
  display: none;
}

@media (prefers-reduced-motion: reduce) {
  .app-shell { transition: none !important; }
}


/* ============================================================
   LAUNDRYKU DEEP GLASSMORPHISM — GLOBAL VISUAL SYSTEM
   ============================================================ */
:root {
  --glass-frost: rgba(255,255,255,.58);
  --glass-frost-strong: rgba(255,255,255,.78);
  --glass-frost-soft: rgba(237,246,255,.44);
  --glass-edge: rgba(255,255,255,.88);
  --glass-edge-blue: rgba(105,166,242,.28);
  --glass-ink: #173653;
  --glass-muted: #66819e;
  --glass-blur: blur(26px) saturate(180%);
  --glass-shadow: 0 18px 48px rgba(27,76,136,.12), 0 4px 14px rgba(25,76,139,.055), inset 0 1px 0 rgba(255,255,255,.96);
  --glass-shadow-hover: 0 25px 58px rgba(27,76,136,.17), 0 8px 20px rgba(25,76,139,.075), inset 0 1px 0 #fff;
}

/* Luminous blue atmosphere behind all application panes. */
html { background: #edf5ff; scroll-behavior: smooth; }
body.app-body,
body.guest-body {
  position: relative;
  isolation: isolate;
  min-height: 100vh;
  color: var(--glass-ink);
  background:
    radial-gradient(ellipse at 7% 8%, rgba(70,151,245,.25), transparent 34%),
    radial-gradient(ellipse at 92% 12%, rgba(59,197,231,.20), transparent 30%),
    radial-gradient(ellipse at 78% 90%, rgba(122,142,246,.17), transparent 36%),
    linear-gradient(135deg,#eaf3ff 0%,#f8fbff 46%,#eaf4ff 100%) !important;
  background-attachment: fixed;
}
body.app-body::before,
body.guest-body::before {
  content:"";
  position:fixed;
  z-index:-1;
  inset:-12%;
  pointer-events:none;
  opacity:.75;
  background:
    radial-gradient(circle at 22% 25%,rgba(91,164,255,.24) 0 7%,transparent 19%),
    radial-gradient(circle at 75% 34%,rgba(74,197,232,.20) 0 6%,transparent 18%),
    radial-gradient(circle at 53% 83%,rgba(117,143,247,.16) 0 8%,transparent 22%);
  filter:blur(48px);
}
.app-shell,.workspace,.main { background:transparent !important; }
.workspace { min-width:0; }

/* Main panels: thick frosted glass, bright bevel and layered depth. */
.card,.kpi-card,.bento-panel,.bento-stat,.order-preview,
.studio-customer-card,.composer-summary,.filter-toolbar,
.operation-intro,.stock-card,.qris-panel,.shift-review,
.studio-panel,.module-form-card,.action-confirmation,.auth-card,.setup-note,
.profile-popover {
  position:relative;
  color:var(--glass-ink);
  background:linear-gradient(145deg,rgba(255,255,255,.80),rgba(237,246,255,.51)) !important;
  border:1px solid var(--glass-edge) !important;
  border-radius:21px;
  box-shadow:var(--glass-shadow) !important;
  -webkit-backdrop-filter:var(--glass-blur);
  backdrop-filter:var(--glass-blur);
  isolation:isolate;
  transition:transform .22s cubic-bezier(.2,.8,.2,1),box-shadow .22s ease,border-color .22s ease;
}
.card::before,.kpi-card::before,.bento-panel::before,.bento-stat::before,
.order-preview::before,.studio-customer-card::before,.composer-summary::before,
.filter-toolbar::before,
.operation-intro::before,.stock-card::before,.qris-panel::before,
.shift-review::before,.studio-panel::before,.module-form-card::before,
.action-confirmation::before,.auth-card::before,.setup-note::before {
  content:"";
  position:absolute;
  inset:0;
  z-index:-1;
  pointer-events:none;
  border-radius:inherit;
  background:linear-gradient(135deg,rgba(255,255,255,.68),transparent 39%),linear-gradient(315deg,rgba(104,171,247,.10),transparent 55%);
}
.card:hover,.kpi-card:hover,.order-preview:hover,.studio-customer-card:hover,.stock-card:hover {
  border-color:rgba(88,156,237,.48) !important;
  box-shadow:var(--glass-shadow-hover) !important;
}
.card.is-interactive:hover,.kpi-card.is-interactive:hover { transform:translateY(-3px); }

/* Floating glass sidebar. */
.sidebar.sidebar-desktop {
  background:linear-gradient(180deg,rgba(255,255,255,.82),rgba(232,244,255,.66)) !important;
  border:1px solid rgba(255,255,255,.95) !important;
  box-shadow:0 22px 55px rgba(24,72,134,.15),0 5px 18px rgba(24,72,134,.07),inset 0 1px 0 #fff !important;
  -webkit-backdrop-filter:blur(32px) saturate(190%);
  backdrop-filter:blur(32px) saturate(190%);
}
.sidebar.sidebar-desktop::after {
  content:"";
  position:absolute;
  inset:0;
  z-index:-1;
  pointer-events:none;
  border-radius:inherit;
  background:radial-gradient(ellipse at 50% 0%,rgba(85,158,244,.16),transparent 58%);
}
.sidebar.sidebar-desktop .sidebar-brand {
  background:linear-gradient(145deg,rgba(255,255,255,.96),rgba(218,236,255,.78)) !important;
  border:1px solid rgba(255,255,255,.98) !important;
  box-shadow:0 7px 20px rgba(32,92,160,.11),inset 0 1px 0 #fff;
}
.sidebar.sidebar-desktop .nav-link,.sidebar.sidebar-desktop .nav-group-title {
  color:#607b9b;
  transition:color .18s ease,background .18s ease,box-shadow .18s ease;
}
.sidebar.sidebar-desktop .nav-link:hover,.sidebar.sidebar-desktop .nav-group-title:hover {
  color:#1458aa !important;
  background:rgba(255,255,255,.75) !important;
  box-shadow:inset 0 1px 0 #fff,0 5px 14px rgba(40,94,160,.08);
}
.sidebar.sidebar-desktop .nav-link.is-active,
.sidebar.sidebar-desktop .nav-link[aria-current="page"] {
  color:#1458b2 !important;
  background:linear-gradient(135deg,rgba(255,255,255,.96),rgba(207,229,255,.82)) !important;
  border:1px solid rgba(255,255,255,.98);
  box-shadow:0 7px 18px rgba(41,105,185,.13),inset 0 1px 0 #fff;
}
.sidebar.sidebar-desktop .nav-link.is-active .icon,
.sidebar.sidebar-desktop .nav-link[aria-current="page"] .icon { color:#216bd0 !important; }

/* Floating glass topbar + translucent capsule navigation. */
.topbar {
  background:linear-gradient(115deg,rgba(255,255,255,.86),rgba(243,249,255,.68)) !important;
  border:1px solid rgba(255,255,255,.96) !important;
  box-shadow:0 15px 38px rgba(26,75,138,.11),0 3px 12px rgba(26,75,138,.05),inset 0 1px 0 #fff !important;
  -webkit-backdrop-filter:blur(30px) saturate(190%);
  backdrop-filter:blur(30px) saturate(190%);
}
.studio-primary-nav {
  background:rgba(218,235,255,.52) !important;
  border:1px solid rgba(255,255,255,.9) !important;
  box-shadow:inset 0 2px 7px rgba(42,94,155,.06);
  -webkit-backdrop-filter:blur(18px) saturate(170%);
  backdrop-filter:blur(18px) saturate(170%);
}
.studio-primary-link { color:#617d9d !important; }
.studio-primary-link:hover {
  color:#1c5fb5 !important;
  background:rgba(255,255,255,.8) !important;
  box-shadow:inset 0 1px 0 #fff,0 4px 11px rgba(33,91,154,.08);
}
.studio-primary-link.is-active {
  color:#fff !important;
  background:linear-gradient(135deg,rgba(54,132,231,.98),rgba(27,88,182,.97)) !important;
  border:1px solid rgba(255,255,255,.5);
  box-shadow:0 7px 18px rgba(37,99,190,.26),inset 0 1px 0 rgba(255,255,255,.4);
}
.studio-quick-search input,.topbar input {
  background:rgba(255,255,255,.66) !important;
  border:1px solid rgba(255,255,255,.96) !important;
  box-shadow:inset 0 1px 4px rgba(40,82,135,.05);
  -webkit-backdrop-filter:blur(16px);
  backdrop-filter:blur(16px);
}
.profile-trigger { background:rgba(255,255,255,.35); border:1px solid transparent; }
.profile-trigger:hover {
  background:rgba(255,255,255,.82) !important;
  border-color:rgba(255,255,255,.98);
  box-shadow:0 6px 16px rgba(41,91,151,.09),inset 0 1px 0 #fff;
}
.profile-trigger .avatar { border:2px solid rgba(255,255,255,.92); box-shadow:0 5px 14px rgba(37,99,235,.24); }

/* Dashboard hero + KPI glass hierarchy. */
.bento-hero {
  position:relative;
  overflow:hidden;
  border:1px solid rgba(255,255,255,.97) !important;
  border-radius:25px;
  background:radial-gradient(ellipse at 95% 8%,rgba(73,159,245,.20),transparent 36%),linear-gradient(120deg,rgba(255,255,255,.88),rgba(226,240,255,.66)) !important;
  box-shadow:0 22px 52px rgba(29,78,139,.12),inset 0 1px 0 #fff !important;
  -webkit-backdrop-filter:blur(30px) saturate(185%);
  backdrop-filter:blur(30px) saturate(185%);
}
.bento-hero-title { color:#163b67 !important; }
.bento-hero-sub { color:#627e9f !important; }
.bento-stat {
  border-radius:21px !important;
  background:linear-gradient(145deg,rgba(255,255,255,.83),rgba(235,245,255,.58)) !important;
  border:1px solid rgba(255,255,255,.97) !important;
  box-shadow:var(--glass-shadow) !important;
}
.bento-stat-primary {
  color:#fff !important;
  background:radial-gradient(circle at 100% 0%,rgba(255,255,255,.34),transparent 45%),linear-gradient(135deg,rgba(62,139,235,.97),rgba(26,82,174,.96)) !important;
  border:1px solid rgba(255,255,255,.64) !important;
  box-shadow:0 18px 38px rgba(31,91,177,.26),inset 0 1px 0 rgba(255,255,255,.5) !important;
}
.bento-stat-primary .bento-stat-value,.bento-stat-primary .bento-stat-label,.bento-stat-primary .bento-stat-foot { color:#fff !important; }
.bento-stat-plain .bento-icon,.bento-icon,.bento-row-action,.empty-state-icon {
  background:rgba(221,238,255,.78) !important;
  border:1px solid rgba(255,255,255,.94);
  box-shadow:inset 0 1px 0 #fff,0 5px 13px rgba(48,103,164,.07);
}

/* Glass table frame and translucent row layers. */
.app-body .main .table-wrap,
.app-body .main .studio-table-wrap {
  overflow:auto;
  border:1px solid rgba(255,255,255,.94);
  border-radius:20px;
  background:rgba(255,255,255,.58);
  box-shadow:var(--glass-shadow);
  -webkit-backdrop-filter:blur(22px) saturate(175%);
  backdrop-filter:blur(22px) saturate(175%);
}
.main table { background:transparent !important; border-collapse:separate !important; border-spacing:0; }
.app-body .main thead th {
  color:#587595 !important;
  background:rgba(219,236,255,.66) !important;
  border-bottom:1px solid rgba(255,255,255,.9);
}
.app-body .main tbody tr {
  background:rgba(255,255,255,.30);
  border-bottom:1px solid rgba(255,255,255,.76) !important;
  transition:background .16s ease;
}
.app-body .main tbody tr:hover { background:rgba(255,255,255,.78) !important; }
.app-body .main td,.app-body .main th { color:#274665; }
.app-body .main th[scope="row"] { color:#1b3d62 !important; }

/* Translucent input surfaces with bright focus halos. */
.field label,.main label,label { color:#45627f; }
.app-body .main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
.app-body .main select,.app-body .main textarea,
.guest-body .auth-card input,.guest-body .auth-card select,.guest-body .auth-card textarea {
  color:#193b5d !important;
  background:rgba(255,255,255,.76) !important;
  border:1px solid rgba(255,255,255,.98) !important;
  border-radius:13px !important;
  box-shadow:inset 0 2px 6px rgba(34,78,128,.05),0 1px 0 rgba(255,255,255,.92);
  -webkit-backdrop-filter:blur(18px) saturate(165%);
  backdrop-filter:blur(18px) saturate(165%);
}
.app-body .main input::placeholder,.app-body .main textarea::placeholder,
.guest-body .auth-card input::placeholder,.guest-body .auth-card textarea::placeholder { color:#91a6be !important; }
.app-body .main input:focus,.app-body .main select:focus,.app-body .main textarea:focus,
.guest-body .auth-card input:focus,.guest-body .auth-card select:focus,.guest-body .auth-card textarea:focus {
  border-color:rgba(67,139,228,.72) !important;
  outline:0;
  box-shadow:0 0 0 4px rgba(63,137,229,.15),inset 0 1px 4px rgba(36,87,147,.04),0 5px 16px rgba(37,99,190,.09) !important;
}
.app-body input[type="checkbox"],.app-body input[type="radio"],
.guest-body input[type="checkbox"],.guest-body input[type="radio"] { accent-color:#2563eb; }

/* Blue glass primary actions; translucent glass secondary buttons. */
.btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger),.studio-page-primary,.bento-cta {
  color:#fff !important;
  background:linear-gradient(135deg,rgba(69,145,237,.98),rgba(27,89,184,.97)) !important;
  border:1px solid rgba(255,255,255,.66) !important;
  border-radius:999px !important;
  box-shadow:0 9px 23px rgba(31,99,194,.25),inset 0 1px 0 rgba(255,255,255,.48) !important;
  -webkit-backdrop-filter:blur(15px) saturate(170%);
  backdrop-filter:blur(15px) saturate(170%);
}
.btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger):hover,.studio-page-primary:hover,.bento-cta:hover {
  background:linear-gradient(135deg,rgba(48,126,225,1),rgba(20,75,164,.99)) !important;
  box-shadow:0 13px 29px rgba(31,99,194,.3),inset 0 1px 0 rgba(255,255,255,.58) !important;
  transform:translateY(-1px);
}
.btn.btn-secondary,.btn.btn-ghost {
  color:#2b5d91 !important;
  background:rgba(255,255,255,.72) !important;
  border:1px solid rgba(255,255,255,.97) !important;
  box-shadow:0 6px 17px rgba(35,80,135,.08),inset 0 1px 0 #fff !important;
  -webkit-backdrop-filter:blur(17px) saturate(175%);
  backdrop-filter:blur(17px) saturate(175%);
}
.btn.btn-secondary:hover,.btn.btn-ghost:hover {
  color:#1859a5 !important;
  background:rgba(255,255,255,.94) !important;
  border-color:rgba(121,175,237,.55) !important;
}

/* Glass status chips, feedback banners and pagination. */
.status-badge,.badge,.feedback {
  border:1px solid rgba(255,255,255,.82);
  box-shadow:inset 0 1px 0 rgba(255,255,255,.82),0 4px 10px rgba(35,80,135,.04);
  -webkit-backdrop-filter:blur(15px) saturate(160%);
  backdrop-filter:blur(15px) saturate(160%);
}
.status-badge { border-radius:999px !important; padding-inline:10px; }
.feedback { background:rgba(255,255,255,.70); border-radius:16px; }
.pagination a,.pagination span {
  background:rgba(255,255,255,.76);
  border:1px solid rgba(255,255,255,.98);
  box-shadow:inset 0 1px 0 #fff,0 4px 12px rgba(35,80,135,.06);
  -webkit-backdrop-filter:blur(15px);
  backdrop-filter:blur(15px);
}
.pagination .active,.pagination [aria-current="page"] {
  color:#fff !important;
  background:linear-gradient(135deg,rgba(59,135,229,.98),rgba(27,88,183,.98)) !important;
}

/* Glass popovers, modal and mobile drawer. */
.profile-popover,dialog.action-confirmation,.action-confirmation,.mobile-navigation {
  background:linear-gradient(145deg,rgba(255,255,255,.94),rgba(231,243,255,.84)) !important;
  border:1px solid rgba(255,255,255,.99) !important;
  box-shadow:0 28px 75px rgba(15,54,107,.24),0 8px 25px rgba(20,66,125,.12),inset 0 1px 0 #fff !important;
  -webkit-backdrop-filter:blur(36px) saturate(195%);
  backdrop-filter:blur(36px) saturate(195%);
}
dialog::backdrop,.mobile-navigation::backdrop {
  background:rgba(15,43,82,.32);
  -webkit-backdrop-filter:blur(10px);
  backdrop-filter:blur(10px);
}
.mobile-navigation { border-radius:0 26px 26px 0; }
.mobile-navigation .sidebar-brand {
  background:rgba(255,255,255,.82) !important;
  border:1px solid rgba(255,255,255,.98);
  border-radius:16px;
}

/* Auth: a true two-pane frosted-glass composition. */
.guest-body .auth-shell { background:transparent !important; }
.guest-body .auth-story {
  position:relative;
  overflow:hidden;
  background:radial-gradient(ellipse at 8% 10%,rgba(92,163,255,.23),transparent 42%),linear-gradient(145deg,rgba(255,255,255,.68),rgba(230,242,255,.48)) !important;
  border-right:1px solid rgba(255,255,255,.88) !important;
  -webkit-backdrop-filter:blur(25px) saturate(180%);
  backdrop-filter:blur(25px) saturate(180%);
}
.guest-body .auth-story::after {
  content:"";
  position:absolute;
  right:-110px;
  bottom:-145px;
  width:390px;
  height:390px;
  pointer-events:none;
  border:1px solid rgba(255,255,255,.82);
  border-radius:50%;
  box-shadow:0 0 0 28px rgba(255,255,255,.15),0 0 0 64px rgba(83,151,230,.09),0 0 0 105px rgba(255,255,255,.12);
}
.guest-body .auth-main {
  background:rgba(235,244,255,.34) !important;
  -webkit-backdrop-filter:blur(20px);
  backdrop-filter:blur(20px);
}
.guest-body .auth-card {
  padding:clamp(25px,4vw,36px);
  border-radius:28px !important;
  background:linear-gradient(145deg,rgba(255,255,255,.92),rgba(238,247,255,.76)) !important;
  border:1px solid rgba(255,255,255,1) !important;
  box-shadow:0 25px 65px rgba(27,76,139,.17),0 6px 18px rgba(31,83,145,.08),inset 0 1px 0 #fff !important;
  -webkit-backdrop-filter:blur(34px) saturate(190%);
  backdrop-filter:blur(34px) saturate(190%);
}
.guest-body .auth-card h1 { color:#183b62 !important; }
.guest-body .auth-intro,.guest-body .auth-story-text,.guest-body .auth-flow li { color:#637f9e !important; }
.guest-body .auth-eyebrow,.guest-body .coachpro-login-kicker { color:#236dca !important; }
.guest-body .auth-flow li::before { background:rgba(92,146,207,.4) !important; }
.guest-body .auth-flow li::after {
  background:linear-gradient(135deg,#66b7f4,#2563c7) !important;
  box-shadow:0 0 0 4px rgba(255,255,255,.95),0 4px 12px rgba(37,99,190,.22) !important;
}
.guest-body .setup-note {
  background:rgba(222,239,255,.72) !important;
  border:1px solid rgba(255,255,255,.98) !important;
}

/* Common module alignment and focus contrast. */
.module-stack>*,.module-split>*,.module-kpis>*,.report-grid>* { min-width:0; }
.filter-toolbar { padding:18px; }
.section-header { color:#234565; }
.empty-state-icon { border-radius:18px; color:#256ac1; }
:focus-visible { outline:3px solid rgba(49,126,218,.76); outline-offset:3px; }
::selection { color:#143b69; background:rgba(105,174,247,.34); }

/* Print is intentionally paper-white: no blur, glass or shadows on receipts. */
@media print {
  html,body,body.app-body,body.guest-body { color:#000 !important; background:#fff !important; background-image:none !important; }
  body.app-body::before,body.guest-body::before { display:none !important; }
  .card,.kpi-card,.bento-panel,.bento-stat,.order-preview,.studio-customer-card,
  .composer-summary,.filter-toolbar,.report-filter,.module-search,.operation-intro,
  .stock-card,.qris-panel,.shift-review,.studio-panel,.module-form-card,
  .action-confirmation,.auth-card,.setup-note,.table-wrap,table,thead th,tbody tr {
    color:#000 !important;
    background:#fff !important;
    border-color:#aaa !important;
    box-shadow:none !important;
    -webkit-backdrop-filter:none !important;
    backdrop-filter:none !important;
  }
}

/* Mobile glass uses slightly lighter blur to keep scrolling fluid. */
@media (max-width:760px) {
  .topbar { border-radius:19px !important; -webkit-backdrop-filter:blur(23px) saturate(175%); backdrop-filter:blur(23px) saturate(175%); }
  .bento-hero { border-radius:22px; }
  .bento-stat { border-radius:19px !important; }
  .card,.kpi-card,.bento-panel,.order-preview,.module-form-card { border-radius:19px !important; }
  .guest-body .auth-card { padding:23px; border-radius:23px !important; }
}
@media (prefers-reduced-motion:reduce) {
  .card,.kpi-card,.order-preview,.studio-customer-card { transition:none !important; }
}


/* ============================================================
   PROFILE POPOVER FIX
   Always floats below its trigger; never participates in topbar flow.
   ============================================================ */
.topbar {
  overflow: visible !important;
}

.topbar-right {
  position: relative;
  min-width: 0;
  flex: 0 0 auto;
}

.profile-menu {
  position: relative !important;
  display: block;
  flex: 0 0 auto;
  align-self: center;
  min-width: 0;
  overflow: visible;
}

.profile-menu > .profile-trigger {
  display: flex;
  align-items: center;
  min-height: 44px;
  white-space: nowrap;
}

.profile-menu[open] > .profile-trigger {
  background: rgba(255,255,255,.78) !important;
  border-color: rgba(255,255,255,.96);
  box-shadow: 0 5px 16px rgba(36,87,147,.09), inset 0 1px 0 #fff;
}

.profile-menu[open] > .profile-trigger > .icon {
  transform: rotate(90deg);
  transition: transform .18s ease;
}

/* Critical: override the generic glass-card position:relative rule. */
.profile-menu > .profile-popover,
.profile-menu[open] > .profile-popover {
  position: absolute !important;
  inset: auto 0 auto auto !important;
  top: calc(100% + 10px) !important;
  left: auto !important;
  z-index: 120 !important;
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  align-content: start;
  gap: 5px;
  width: min(326px, calc(100vw - 28px));
  min-width: min(290px, calc(100vw - 28px));
  max-width: calc(100vw - 28px);
  max-height: min(72vh, 560px);
  margin: 0;
  padding: 12px;
  overflow-x: hidden;
  overflow-y: auto;
  border-radius: 20px !important;
  transform-origin: top right;
}

.profile-menu:not([open]) > .profile-popover {
  display: none !important;
}

.profile-popover-heading {
  display: grid;
  grid-template-columns: minmax(0, 1fr);
  gap: 4px;
  min-width: 0;
  margin: 0 0 5px;
  padding: 5px 8px 13px;
  border-bottom: 1px solid rgba(112,157,207,.18);
}

.profile-popover-heading strong {
  display: block;
  min-width: 0;
  color: #183b61;
  font-size: 13px;
  font-weight: 800;
  line-height: 1.4;
  overflow-wrap: anywhere;
}

.profile-popover-heading small {
  display: block;
  min-width: 0;
  color: #6f89a6;
  font-size: 11px;
  font-weight: 500;
  line-height: 1.45;
  overflow-wrap: anywhere;
}

.profile-popover-link {
  display: flex;
  align-items: center;
  gap: 10px;
  min-width: 0;
  min-height: 42px;
  padding: 9px 10px;
  border-radius: 12px;
  color: #456482;
  font-size: 12px;
  font-weight: 650;
  line-height: 1.35;
  white-space: normal;
  text-decoration: none;
}

.profile-popover-link > .icon {
  width: 17px;
  height: 17px;
  flex: 0 0 17px;
  color: #5c83ac;
}

.profile-popover-link:hover,
.profile-popover-link:focus-visible {
  color: #1859a5 !important;
  background: rgba(218,236,255,.76) !important;
}

.profile-popover form {
  display: block;
  width: 100%;
  margin: 0;
}

.profile-popover .profile-logout {
  color: #b54758 !important;
}

.profile-popover .profile-logout:hover {
  color: #a52f43 !important;
  background: rgba(255,231,235,.78) !important;
}

/* Nested branch selector is kept inside the floating profile panel. */
.profile-popover details {
  width: 100%;
  min-width: 0;
}

.profile-popover details > summary {
  list-style: none;
}

.profile-popover details > summary::-webkit-details-marker {
  display: none;
}

.profile-popover details[open] > summary > .icon:last-child {
  transform: rotate(90deg);
}

.profile-popover .studio-location-form {
  min-width: 0;
  padding: 8px 9px 10px;
  margin: 2px 4px 5px;
  border-radius: 13px;
  background: rgba(220,237,255,.48);
  border: 1px solid rgba(255,255,255,.82);
}

.profile-popover .studio-location-form label {
  display: block;
  margin-bottom: 5px;
  color: #587695;
  font-size: 11px;
}

.profile-popover .studio-location-form select {
  width: 100%;
  min-width: 0;
}

@media (max-width: 760px) {
  .topbar-right { gap: 6px; }
  .profile-menu > .profile-popover,
  .profile-menu[open] > .profile-popover {
    position: fixed !important;
    top: 76px !important;
    right: 12px !important;
    left: auto !important;
    width: min(326px, calc(100vw - 24px));
    min-width: min(290px, calc(100vw - 24px));
    max-width: calc(100vw - 24px);
  }
}

@media (prefers-reduced-motion: reduce) {
  .profile-menu[open] > .profile-trigger > .icon { transition: none; }
}



/* ============================================================
   PAGE INTEGRITY / RESPONSIVE CONTENT SAFEGUARDS
   Keep glass scoped to application modules and preserve special layouts.
   ============================================================ */

/* Native modal dialogs stay in the top layer and centered on screen.
   The generic glass card rule must never convert them into flow elements. */
dialog.action-confirmation,
dialog#action-confirmation {
  position: fixed !important;
  inset: 0 !important;
  z-index: 150 !important;
  width: min(420px, calc(100vw - 32px));
  max-width: calc(100vw - 32px);
  max-height: calc(100dvh - 32px);
  height: fit-content;
  margin: auto !important;
  overflow: auto;
  padding: 22px;
  border-radius: 22px !important;
  transform: none;
}

/* Only application content tables receive the glass treatment.
   Receipts, print views and standalone report tables retain their own layout. */
.app-body .main table {
  width: 100%;
  max-width: 100%;
}
.app-body .main .table-wrap {
  max-width: 100%;
  min-width: 0;
  overflow-x: auto;
  overflow-y: visible;
  -webkit-overflow-scrolling: touch;
}
.app-body .main .table-wrap table {
  min-width: max-content;
}
.app-body .main .table-wrap:focus-visible {
  outline-offset: 2px;
}
.app-body .main tbody tr > *,
.app-body .main thead tr > * {
  min-width: 0;
}

/* Preserve long references, customer names, and audit details inside cells. */
.app-body .main td,
.app-body .main th {
  overflow-wrap: anywhere;
}
.app-body .main td.money,
.app-body .main td.number-cell,
.app-body .main .orders-table td,
.app-body .main .orders-table th {
  white-space: nowrap;
  overflow-wrap: normal;
}
.app-body .main .orders-table td:first-child,
.app-body .main .orders-table th:first-child {
  white-space: normal;
}

/* Grid tracks may shrink to the actual parent width, not min-content width. */
.form-row,
.module-form-grid {
  grid-template-columns: repeat(auto-fit, minmax(min(200px, 100%), 1fr));
  min-width: 0;
}
.module-form-grid > *,
.form-row > *,
.payment-grid > *,
.stock-grid > *,
.shift-form-grid > *,
.shift-balance-grid > *,
.profile-panels > *,
.module-two-column > *,
.module-split > * {
  min-width: 0;
}
.payment-grid {
  grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr));
}
.stock-grid {
  grid-template-columns: repeat(auto-fit, minmax(min(220px, 100%), 1fr));
}
.shift-form-grid,
.shift-balance-grid {
  grid-template-columns: repeat(auto-fit, minmax(min(180px, 100%), 1fr));
}
.profile-panels {
  grid-template-columns: repeat(auto-fit, minmax(min(300px, 100%), 1fr));
}
.module-two-column {
  grid-template-columns: repeat(auto-fit, minmax(min(280px, 100%), 1fr));
}

/* Long labels and values are allowed to wrap instead of widening the page. */
.attempt-details > div,
.identity-list > div,
.summary-lines > div,
.live-cash-detail {
  min-width: 0;
}
.attempt-details dd,
.identity-list dd,
.summary-lines > div > :last-child {
  min-width: 0;
  overflow-wrap: anywhere;
}
.reconciliation-heading {
  grid-template-columns: minmax(0, 1fr) auto;
}
.reconciliation-heading > * {
  min-width: 0;
}

/* Form controls are glass only inside application forms and auth cards.
   Static receipts, PDF previews and standalone pages are intentionally untouched. */
.app-body .main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
.app-body .main select,
.app-body .main textarea,
.guest-body .auth-card input,
.guest-body .auth-card select,
.guest-body .auth-card textarea {
  max-width: 100%;
  min-width: 0;
}

/* Keep the profile section and branch selector from stretching the page. */
.app-body .profile-page,
.app-body .profile-panels,
.app-body .module-stack,
.app-body .module-split,
.app-body .module-two-column {
  width: 100%;
  max-width: 100%;
  min-width: 0;
}

@media (max-width: 760px) {
  .form-row,
  .module-form-grid,
  .payment-grid,
  .stock-grid,
  .shift-form-grid,
  .shift-balance-grid,
  .profile-panels,
  .module-two-column,
  .module-split {
    grid-template-columns: minmax(0, 1fr);
  }

  .reconciliation-heading {
    grid-template-columns: minmax(0, 1fr);
  }

  .service-row-grid {
    grid-template-columns: minmax(0, 1fr);
  }

  .attempt-details > div,
  .identity-list > div,
  .summary-lines > div,
  .live-cash-detail {
    align-items: flex-start;
    flex-wrap: wrap;
  }

  .app-body .main .table-wrap {
    border-radius: 16px;
  }

  .app-body .main {
    overflow-x: clip;
  }
}

@media (max-width: 420px) {
  .app-body .main {
    padding-inline: 10px;
  }

  .card,
  .module-form-card,
  .bento-panel,
  .filter-toolbar {
    padding-inline: 13px;
  }

  .section-header {
    align-items: flex-start;
  }

  .section-actions {
    flex-wrap: wrap;
    margin-left: 0;
  }
}

/* Paper/receipt pages deliberately opt out of app glass form/table overrides. */
@media print {
  dialog.action-confirmation,
  #action-confirmation {
    display: none !important;
  }
}



/* ============================================================
   FINAL PAGE HEADER SYSTEM — consistent across every module
   Fix: operation intro lacked flex layout; heading sizes conflicted.
   ============================================================ */
.app-body .main {
  min-width: 0;
  padding-top: 20px;
}

.app-body .main > .page-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px 16px;
  width: 100%;
  min-height: 34px;
  margin: 0 0 14px;
  padding: 0 2px;
}

.app-body .main > .page-heading h1 {
  margin: 0;
  color: #183b5b !important;
  font-size: 22px !important;
  font-weight: 800;
  line-height: 1.2;
  letter-spacing: -.035em;
  overflow-wrap: anywhere;
}

/* The intro block is a real two-sided header, not a stacked paragraph. */
.app-body .main .operation-intro,
.app-body .main .coach-order-intro,
.app-body .main .composer-intro {
  display: flex !important;
  flex-direction: row;
  align-items: center;
  justify-content: space-between;
  gap: 12px 18px;
  width: 100%;
  min-width: 0;
  min-height: 66px;
  margin: 0 0 14px;
  padding: 13px 17px;
  border-radius: 18px;
  overflow: visible;
}

.app-body .main .operation-intro > div:first-child,
.app-body .main .coach-order-intro > div:first-child,
.app-body .main .composer-intro > div:first-child {
  display: grid;
  flex: 1 1 auto;
  min-width: 0;
  gap: 3px;
}

.app-body .main .operation-intro .intro-greeting,
.app-body .main .composer-intro .intro-greeting {
  margin: 0;
  color: #244c70 !important;
  font-size: 14px;
  font-weight: 700;
  line-height: 1.35;
}

.app-body .main .operation-intro .muted,
.app-body .main .composer-intro .muted {
  margin: 0;
  color: #738ba3 !important;
  font-size: 12px;
  line-height: 1.45;
}

.app-body .main .operation-intro > .btn,
.app-body .main .operation-intro > a.btn,
.app-body .main .coach-order-intro .action-group,
.app-body .main .composer-intro > .btn {
  display: inline-flex;
  flex: 0 0 auto;
  align-items: center;
  justify-content: center;
  width: auto;
  max-width: 100%;
  min-height: 40px;
  margin: 0;
  white-space: nowrap;
}

.app-body .main .coach-order-intro .action-group {
  flex-wrap: wrap;
  gap: 8px;
}

/* Section headers: keep title, description and actions aligned without
   letting long copy push buttons outside their card. */
.app-body .main .section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px 16px;
  min-width: 0;
}
.app-body .main .section-header > div:first-child {
  min-width: 0;
  flex: 1 1 auto;
}
.app-body .main .section-header h2 {
  color: #1d4164;
  font-size: 16px;
  line-height: 1.3;
}
.app-body .main .section-header p {
  max-width: 72ch;
  margin-top: 4px;
  color: #71869d;
  line-height: 1.5;
}
.app-body .main .section-actions {
  display: flex;
  flex: 0 0 auto;
  align-items: center;
  justify-content: flex-end;
  flex-wrap: wrap;
  gap: 7px;
  min-width: 0;
  margin-left: auto;
}

/* Shift-specific: balanced spacing for opening/closing shift panels and history. */
.app-body .main .shift-workspace {
  display: grid;
  gap: 18px;
  min-width: 0;
  padding: 20px;
}
.app-body .main .shift-form-grid {
  display: grid;
  grid-template-columns: minmax(0, 1.12fr) minmax(220px, .88fr);
  align-items: start;
  gap: 20px;
}
.app-body .main .shift-form-grid > form {
  display: grid;
  align-content: start;
  gap: 14px;
  min-width: 0;
  padding: 16px;
  border: 1px solid rgba(255,255,255,.92);
  border-radius: 16px;
  background: rgba(255,255,255,.43);
  box-shadow: inset 0 1px 0 rgba(255,255,255,.8);
}
.app-body .main .shift-help {
  display: grid;
  align-content: start;
  gap: 8px;
  min-width: 0;
  padding: 16px;
  border: 1px solid rgba(255,255,255,.84);
  border-radius: 16px;
  background: rgba(227,241,255,.38);
  color: #6b8299;
  line-height: 1.6;
}
.app-body .main .shift-help > .icon {
  width: 28px;
  height: 28px;
  padding: 6px;
  box-sizing: content-box;
  color: #2672bf;
  border-radius: 10px;
  background: rgba(255,255,255,.66);
}
.app-body .main .shift-help h3 {
  color: #254b70;
  font-size: 14px;
}
.app-body .main .shift-balance-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12px;
}
.app-body .main .shift-balance-grid > div {
  display: grid;
  align-content: start;
  gap: 5px;
  min-width: 0;
  padding: 14px;
  border: 1px solid rgba(255,255,255,.92);
  border-radius: 15px;
  background: rgba(255,255,255,.54);
  box-shadow: 0 8px 20px rgba(37,83,137,.055), inset 0 1px 0 #fff;
}
.app-body .main .shift-balance-grid span {
  color: #71869c;
  font-size: 12px;
  line-height: 1.4;
}
.app-body .main .shift-balance-grid strong {
  color: #1d4164;
  font-size: clamp(15px, 1.45vw, 21px);
  font-weight: 800;
  line-height: 1.25;
  overflow-wrap: anywhere;
  font-variant-numeric: tabular-nums;
}
.app-body .main .shift-balance-grid small {
  color: #8396aa;
  font-size: 11px;
  line-height: 1.45;
}
.app-body .main .shift-review {
  display: inline-flex;
  align-items: center;
  justify-content: flex-start;
  width: auto;
  max-width: 100%;
  margin-top: 8px;
  padding: 0;
  border: 0;
  background: transparent;
  box-shadow: none;
}
.app-body .main .shift-review .btn {
  min-height: 34px;
  padding: 0 11px;
  font-size: 12px;
  border-radius: 10px !important;
}

/* All module content must respect the available column width. */
.app-body .main .module-stack,
.app-body .main .module-split,
.app-body .main .module-two-column,
.app-body .main .order-composer,
.app-body .main .detail-grid,
.app-body .main .payment-grid,
.app-body .main .module-form,
.app-body .main .module-search,
.app-body .main .filter-toolbar {
  width: 100%;
  max-width: 100%;
  min-width: 0;
}
.app-body .main .module-split,
.app-body .main .module-two-column,
.app-body .main .detail-grid {
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}
.app-body .main .card,
.app-body .main .bento-panel,
.app-body .main .kpi-card,
.app-body .main .filter-toolbar,
.app-body .main .report-filter-form,
.app-body .main .operation-intro {
  min-width: 0;
}
.app-body .main .card > .table-wrap,
.app-body .main .studio-table-wrap {
  width: 100%;
  max-width: 100%;
  overflow-x: auto;
}

/* Responsive: header action goes below only when space is genuinely tight. */
@media (max-width: 760px) {
  .app-body .main {
    padding: 16px 2px 28px;
  }
  .app-body .main > .page-heading {
    align-items: flex-start;
    min-height: 0;
    margin-bottom: 12px;
  }
  .app-body .main > .page-heading h1 {
    font-size: 21px !important;
  }
  .app-body .main .operation-intro,
  .app-body .main .coach-order-intro,
  .app-body .main .composer-intro {
    flex-wrap: wrap;
    align-items: center;
    min-height: 0;
    padding: 13px 14px;
  }
  .app-body .main .operation-intro > .btn,
  .app-body .main .operation-intro > a.btn,
  .app-body .main .composer-intro > .btn {
    min-height: 38px;
  }
  .app-body .main .shift-workspace {
    padding: 15px;
  }
  .app-body .main .shift-form-grid,
  .app-body .main .shift-balance-grid,
  .app-body .main .module-split,
  .app-body .main .module-two-column,
  .app-body .main .detail-grid {
    grid-template-columns: minmax(0, 1fr);
  }
  .app-body .main .shift-balance-grid > div {
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: center;
  }
  .app-body .main .shift-balance-grid strong {
    grid-column: 1 / -1;
  }
  .app-body .main .section-header {
    align-items: flex-start;
    flex-wrap: wrap;
  }
  .app-body .main .section-actions {
    flex: 1 1 100%;
    justify-content: flex-start;
    margin-left: 0;
  }
}
@media (max-width: 420px) {
  .app-body .main > .page-heading h1 {
    font-size: 20px !important;
  }
  .app-body .main .operation-intro,
  .app-body .main .coach-order-intro,
  .app-body .main .composer-intro {
    align-items: flex-start;
  }
  .app-body .main .operation-intro > .btn,
  .app-body .main .operation-intro > a.btn,
  .app-body .main .composer-intro > .btn {
    width: 100%;
  }
  .app-body .main .shift-balance-grid > div {
    grid-template-columns: minmax(0, 1fr);
  }
  .app-body .main .shift-balance-grid strong {
    grid-column: auto;
  }
}


/* ============================================================
   FILTER FORMS — form surfaces are not nested glass cards.
   ============================================================ */
.app-body .main .report-filter-panel {
  display: block;
  width: 100%;
  min-width: 0;
  padding: 20px;
  overflow: hidden;
  border: 1px solid rgba(255,255,255,.94);
  border-radius: 22px;
  background: linear-gradient(145deg,rgba(255,255,255,.72),rgba(232,243,255,.48)) !important;
  box-shadow: 0 18px 44px rgba(27,76,136,.11), inset 0 1px 0 rgba(255,255,255,.98) !important;
  -webkit-backdrop-filter: blur(26px) saturate(180%);
  backdrop-filter: blur(26px) saturate(180%);
}

.app-body .main .report-filter-panel > .report-filter-heading {
  display: block;
  margin: -20px -20px 18px;
  padding: 17px 21px 15px;
  border: 0;
  border-bottom: 1px solid rgba(255,255,255,.78);
  border-radius: 21px 21px 0 0;
  background:
    radial-gradient(ellipse at 92% 0%,rgba(95,167,240,.13),transparent 40%),
    linear-gradient(115deg,rgba(255,255,255,.62),rgba(224,239,255,.42));
}

.app-body .main .report-filter-heading > div {
  display: grid;
  gap: 5px;
  min-width: 0;
}

.app-body .main .report-filter-heading h2 {
  color: #1d4164 !important;
  font-size: 16px;
  font-weight: 780;
  line-height: 1.3;
  letter-spacing: -.02em;
}

.app-body .main .report-filter-heading p {
  max-width: 74ch;
  color: #7189a3 !important;
  font-size: 12px;
  line-height: 1.55;
}

.app-body .main .report-filter-form {
  display: grid !important;
  grid-template-columns: repeat(2,minmax(0,1fr)) minmax(190px,.95fr) auto;
  align-items: end;
  gap: 14px;
  width: 100%;
  min-width: 0;
  margin: 0;
  padding: 0;
  border: 0;
  border-radius: 0;
  background: transparent !important;
  box-shadow: none !important;
  -webkit-backdrop-filter: none !important;
  backdrop-filter: none !important;
}

.app-body .main .report-filter-form::before {
  content: none !important;
  display: none !important;
}

.app-body .main .report-filter-form > .field {
  display: grid;
  align-content: end;
  gap: 7px;
  min-width: 0;
  margin: 0;
}

.app-body .main .report-filter-form .field > label,
.app-body .main .report-filter-form .field > .field-label {
  display: block;
  min-height: 17px;
  margin: 0;
  color: #536f8e !important;
  font-size: 12px;
  font-weight: 720;
  line-height: 1.35;
  letter-spacing: .005em;
}

.app-body .main .report-filter-form input[type="date"],
.app-body .main .report-filter-form select,
.app-body .main .report-filter-form .context-chip {
  display: flex;
  align-items: center;
  width: 100%;
  min-width: 0;
  min-height: 44px;
  height: 44px;
  margin: 0;
  padding: 0 13px;
  color: #254766 !important;
  font-family: inherit;
  font-size: 13px;
  font-weight: 600;
  line-height: 1.2;
  border: 1px solid rgba(255,255,255,.96) !important;
  border-radius: 13px !important;
  background: linear-gradient(145deg,rgba(255,255,255,.88),rgba(237,246,255,.66)) !important;
  box-shadow: inset 0 1px 0 rgba(255,255,255,.98), 0 5px 14px rgba(38,83,139,.055) !important;
  -webkit-backdrop-filter: blur(16px) saturate(165%);
  backdrop-filter: blur(16px) saturate(165%);
}

.app-body .main .report-filter-form input[type="date"] {
  display: block;
  padding: 0 12px;
  color-scheme: light;
  font-variant-numeric: tabular-nums;
}

.app-body .main .report-filter-form input[type="date"]::-webkit-calendar-picker-indicator {
  cursor: pointer;
  opacity: .72;
  filter: invert(34%) sepia(22%) saturate(1000%) hue-rotate(174deg);
}

.app-body .main .report-filter-form .context-chip {
  justify-content: flex-start;
  cursor: default;
  overflow: hidden;
  white-space: nowrap;
  text-overflow: ellipsis;
}

.app-body .main .report-filter-form .context-chip:hover {
  color: #254766;
  border-color: rgba(255,255,255,.96);
}

.app-body .main .report-filter-form .form-actions {
  display: flex;
  align-items: end;
  justify-content: flex-end;
  flex: 0 0 auto;
  gap: 8px;
  min-width: 0;
  margin: 0;
  padding: 0;
}

.app-body .main .report-filter-form .form-actions .btn {
  min-width: 116px;
  min-height: 44px;
  height: 44px;
  border-radius: 13px !important;
  white-space: nowrap;
}

.app-body .main .report-downloads {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 9px;
  min-width: 0;
  margin-top: 17px;
  padding-top: 14px;
  border-top: 1px solid rgba(255,255,255,.76);
}

.app-body .main .report-downloads > span {
  margin-right: 3px;
  color: #6b829c;
  font-size: 11px;
  font-weight: 720;
}

.app-body .main .report-downloads .btn {
  min-height: 35px;
  height: 35px;
  padding: 0 12px;
  border-radius: 11px !important;
  font-size: 11px;
  box-shadow: 0 5px 13px rgba(36,86,145,.06) !important;
}

/* Customer search: keep the input and actions on one clean baseline. */
.app-body .main .module-search-form {
  display: grid !important;
  grid-template-columns: minmax(220px,1fr) auto;
  align-items: end;
  gap: 12px;
  width: 100%;
  min-width: 0;
  margin: 0 0 16px;
  padding: 0;
  border: 0;
  border-radius: 0;
  background: transparent !important;
  box-shadow: none !important;
  -webkit-backdrop-filter: none !important;
  backdrop-filter: none !important;
}

.app-body .main .module-search-form .field {
  min-width: 0;
  margin: 0;
}

.app-body .main .module-search-form .form-actions {
  display: flex;
  align-items: end;
  gap: 8px;
  margin: 0;
  padding: 0;
}

.app-body .main .module-search-form .form-actions .btn {
  min-height: 44px;
}

/* No form element should receive a decorative card sheen from a sibling class. */
.app-body .main form.report-filter-form::before,
.app-body .main form.module-search-form::before {
  display: none !important;
  content: none !important;
}

@media (max-width: 1024px) {
  .app-body .main .report-filter-form {
    grid-template-columns: repeat(2,minmax(0,1fr));
  }
  .app-body .main .report-filter-form > .form-actions {
    justify-content: flex-start;
  }
}

@media (max-width: 600px) {
  .app-body .main .report-filter-panel {
    padding: 15px;
    border-radius: 18px;
  }
  .app-body .main .report-filter-panel > .report-filter-heading {
    margin: -15px -15px 15px;
    padding: 15px 16px 13px;
    border-radius: 17px 17px 0 0;
  }
  .app-body .main .report-filter-form,
  .app-body .main .module-search-form {
    grid-template-columns: minmax(0,1fr);
    gap: 11px;
  }
  .app-body .main .report-filter-form > .form-actions,
  .app-body .main .module-search-form .form-actions {
    width: 100%;
  }
  .app-body .main .report-filter-form .form-actions .btn,
  .app-body .main .module-search-form .form-actions .btn {
    flex: 1 1 auto;
  }
  .app-body .main .report-downloads {
    gap: 7px;
  }
  .app-body .main .report-downloads > span {
    flex: 1 0 100%;
  }
}


/* ============================================================
   LAUNDRYKU — COMPLETE PAGE DESIGN SYSTEM
   Final component layer: consistent spacing, hierarchy, controls,
   responsive layouts and real glass surfaces across every module.
   ============================================================ */

/* Global page title: one polished page-header surface on all routes. */
.app-body .main > .page-heading {
  position: relative;
  isolation: isolate;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  min-height: 76px;
  margin: 0 0 18px;
  padding: 17px 22px;
  overflow: hidden;
  border: 1px solid rgba(255,255,255,.96);
  border-radius: 21px;
  background:
    radial-gradient(ellipse at 93% 0%,rgba(94,169,248,.20),transparent 40%),
    linear-gradient(115deg,rgba(255,255,255,.84),rgba(231,243,255,.58));
  box-shadow: 0 13px 34px rgba(26,77,139,.085),inset 0 1px 0 rgba(255,255,255,.98);
  -webkit-backdrop-filter: blur(25px) saturate(180%);
  backdrop-filter: blur(25px) saturate(180%);
}
.app-body .main > .page-heading::after {
  content: "";
  position: absolute;
  z-index: -1;
  right: 5%;
  top: -72px;
  width: 180px;
  height: 180px;
  pointer-events: none;
  border: 1px solid rgba(83,153,231,.16);
  border-radius: 50%;
  box-shadow: 0 0 0 22px rgba(83,153,231,.035),0 0 0 46px rgba(83,153,231,.025);
}
.app-body .main > .page-heading h1 {
  position: relative;
  z-index: 1;
  max-width: 72ch;
  margin: 0;
  color: #183b60 !important;
  font-size: clamp(21px,2vw,26px) !important;
  font-weight: 820;
  line-height: 1.22;
  letter-spacing: -.045em;
  text-wrap: balance;
}
.app-body .main > .page-heading .eyebrow {
  display: block;
  margin-bottom: 5px;
  color: #3978ba;
  font-size: 10px;
  font-weight: 800;
  letter-spacing: .13em;
}
.app-body .main > .page-heading > :last-child:not(h1) {
  position: relative;
  z-index: 1;
}
.app-body .main > .page-heading .btn,
.app-body .main > .page-heading .studio-page-primary {
  min-height: 42px;
  white-space: nowrap;
}

/* Content rhythm: a stable spacing scale regardless of page complexity. */
.app-body .main .module-stack {
  display: grid;
  grid-template-columns: minmax(0,1fr);
  align-content: start;
  gap: 16px;
  min-width: 0;
}
.app-body .main .module-stack > * { min-width: 0; }
.app-body .main .section-spaced { margin-top: 0; }
.app-body .main .card {
  padding: 20px;
  border-radius: 20px;
}
.app-body .main .card-flush { padding: 0; }
.app-body .main .card > .section-header:first-child {
  margin: -2px 0 16px;
}
.app-body .main .section-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px 16px;
  margin: 0 0 15px;
  min-width: 0;
}
.app-body .main .section-header h2 {
  color: #1c4167 !important;
  font-size: 16px;
  font-weight: 780;
  line-height: 1.3;
  letter-spacing: -.025em;
}
.app-body .main .section-header p {
  max-width: 76ch;
  margin-top: 5px;
  color: #7188a1 !important;
  font-size: 12px;
  line-height: 1.55;
}
/* Safety net for card titles that are authored without x-ui.section-header.
   Keep a clear visual break between the title and its first form/table row. */
.app-body .main .card > h2:first-child,
.app-body .main .card > h3:first-child {
  display: block;
  margin: 0 0 15px;
  color: #1c4167 !important;
  font-size: 16px;
  font-weight: 780;
  line-height: 1.3;
  letter-spacing: -.025em;
}
.app-body .main .section-actions {
  display: flex;
  align-items: center;
  justify-content: flex-end;
  flex-wrap: wrap;
  gap: 8px;
  margin-left: auto;
}
.app-body .main .section-actions .btn { min-height: 38px; }

/* Shared location context is a horizontal information chip, never a vertical block. */
.app-body .main .module-context {
  display: inline-flex !important;
  align-items: center;
  justify-self: start;
  gap: 9px;
  width: fit-content;
  max-width: 100%;
  min-height: 36px;
  margin: 0;
  padding: 7px 12px;
  color: #416486 !important;
  font-size: 12px;
  font-weight: 700;
  line-height: 1.35;
  border: 1px solid rgba(255,255,255,.92);
  border-radius: 999px;
  background: rgba(255,255,255,.64);
  box-shadow: inset 0 1px 0 rgba(255,255,255,.98),0 5px 14px rgba(35,83,139,.05);
}
.app-body .main .module-context .icon {
  width: 16px;
  height: 16px;
  color: #3479bf;
}

/* Reconciliation page hero and information layout. */
.app-body .main .reconciliation-hero {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 16px 22px;
  padding: 22px 24px;
  border-radius: 23px;
  background:
    radial-gradient(ellipse at 95% 4%,rgba(79,163,247,.18),transparent 38%),
    linear-gradient(125deg,rgba(255,255,255,.88),rgba(225,240,255,.62)) !important;
}
.app-body .main .reconciliation-hero-copy {
  display: grid;
  gap: 8px;
  min-width: 0;
  flex: 1 1 auto;
}
.app-body .main .reconciliation-eyebrow {
  color: #397bbb;
  font-size: 10px;
  font-weight: 850;
  letter-spacing: .14em;
}
.app-body .main .reconciliation-hero-heading {
  display: grid;
  justify-content: stretch;
  gap: 5px;
  margin: 0;
}
.app-body .main .reconciliation-hero-heading h2 {
  color: #173c63 !important;
  font-size: clamp(18px,1.7vw,21px);
  font-weight: 800;
}
.app-body .main .reconciliation-hero-heading p {
  max-width: 78ch;
  margin: 0;
  color: #7189a4 !important;
  font-size: 12px;
  line-height: 1.6;
}

/* Reconciliation cards and filter groups. */
.app-body .main .reconciliation-card {
  display: grid;
  gap: 16px;
  padding: 20px;
}
.app-body .main .reconciliation-heading {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
  min-width: 0;
  padding-bottom: 13px;
  border-bottom: 1px solid rgba(105,157,211,.15);
}
.app-body .main .reconciliation-heading h2 {
  color: #1b4269;
  font-size: 17px;
  font-weight: 820;
  letter-spacing: -.02em;
}
.app-body .main .reconciliation-heading .muted {
  margin-top: 4px;
  color: #7c91a8;
  font-size: 11px;
}
.app-body .main .module-facts {
  display: grid;
  grid-template-columns: repeat(3,minmax(0,1fr));
  gap: 10px;
  margin: 0;
}
.app-body .main .module-facts > div {
  display: grid;
  align-content: start;
  gap: 5px;
  min-width: 0;
  padding: 12px 14px;
  border: 1px solid rgba(255,255,255,.92);
  border-radius: 14px;
  background: rgba(255,255,255,.48);
  box-shadow: inset 0 1px 0 rgba(255,255,255,.9);
}
.app-body .main .module-facts dt {
  color: #7990a8;
  font-size: 11px;
  font-weight: 650;
}
.app-body .main .module-facts dd {
  margin: 0;
  color: #234766;
  font-size: 13px;
  font-weight: 750;
  line-height: 1.4;
  overflow-wrap: anywhere;
}
.app-body .main .module-facts .amount-emphasis {
  color: #1e5fa9;
  font-size: 17px;
  font-variant-numeric: tabular-nums;
}
.app-body .main .module-help {
  display: grid;
  gap: 9px;
  margin: 12px 0 16px;
  padding: 15px 17px;
  color: #607b98;
  font-size: 12px;
  line-height: 1.65;
  border: 1px solid rgba(255,255,255,.9);
  border-radius: 15px;
  background: rgba(229,241,255,.48);
}
.app-body .main .module-details {
  display: block;
  min-width: 0;
}
.app-body .main .module-details > summary {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  min-height: 40px;
  padding: 9px 12px;
  color: #315d87;
  font-size: 12px;
  font-weight: 730;
  border: 1px solid rgba(255,255,255,.94);
  border-radius: 12px;
  background: rgba(255,255,255,.58);
  cursor: pointer;
  list-style: none;
  transition: background .18s ease,border-color .18s ease;
}
.app-body .main .module-details > summary:hover {
  background: rgba(255,255,255,.84);
  border-color: rgba(110,169,231,.45);
}
.app-body .main .module-details > summary::after {
  content: "+";
  color: #3479bf;
  font-size: 18px;
  font-weight: 500;
  line-height: 1;
}
.app-body .main .module-details[open] > summary::after { content: "−"; }

/* All forms become deliberate form layouts, not loose text and native controls. */
.app-body .main .module-form,
.app-body .main .profile-form {
  display: grid;
  align-content: start;
  gap: 15px;
  min-width: 0;
}
/* FIELD GRID BASELINE FIX:
   Helper text may increase a field's height, but must not push its
   neighboring labels and controls down to the bottom of the row. */
.app-body .main .module-form-grid,
.app-body .main .form-row {
  display: grid;
  grid-template-columns: repeat(auto-fit,minmax(min(220px,100%),1fr));
  align-items: start;
  gap: 14px;
  min-width: 0;
}
.app-body .main .module-form-grid > *,
.app-body .main .form-row > * { min-width: 0; }
.app-body .main .module-form-grid > .field,
.app-body .main .form-row > .field {
  align-self: start;
  align-content: start;
  grid-auto-rows: max-content;
}
.app-body .main .module-form-grid > .field > label,
.app-body .main .form-row > .field > label {
  display: block;
  min-height: 17px;
  margin: 0;
  line-height: 1.35;
}
.app-body .main .module-form-grid > .form-actions {
  align-self: start;
  margin-top: 24px;
}
.app-body .main .field {
  display: grid;
  gap: 7px;
  min-width: 0;
  margin: 0;
}
.app-body .main .field > label,
.app-body .main label {
  color: #486580 !important;
  font-size: 12px;
  font-weight: 720;
  line-height: 1.4;
}
.app-body .main .field-hint {
  color: #7a91a9;
  font-size: 11px;
  line-height: 1.55;
}
.app-body .main .form-actions {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 9px;
  min-width: 0;
  margin: 0;
}
.app-body .main .form-actions .btn { min-height: 42px; }
.app-body .main .full-width { width: 100%; }
.app-body .main .filter-actions {
  display: flex;
  align-items: flex-end;
  flex-wrap: wrap;
  gap: 8px;
  min-width: 0;
}
.app-body .main .filter-actions .btn { min-height: 44px; }
.app-body .main .module-search-form,
.app-body .main .report-filter-form { min-width: 0; }

/* QRIS settings page: preview surface + a designed, accessible upload control. */
.app-body .main .qris-settings-card {
  display: grid;
  gap: 20px;
  padding: 22px;
  border-radius: 24px;
  background:
    radial-gradient(ellipse at 92% 0%,rgba(81,162,242,.15),transparent 38%),
    linear-gradient(145deg,rgba(255,255,255,.84),rgba(231,243,255,.58)) !important;
}
.app-body .main .qris-settings-header {
  display: flex;
  align-items: flex-start;
  gap: 15px;
  padding: 3px 2px 18px;
  border-bottom: 1px solid rgba(255,255,255,.82);
}
.app-body .main .qris-settings-mark {
  display: grid;
  place-items: center;
  flex: 0 0 48px;
  width: 48px;
  height: 48px;
  color: #fff;
  font-size: 13px;
  font-weight: 900;
  letter-spacing: -.05em;
  border: 1px solid rgba(255,255,255,.55);
  border-radius: 15px;
  background: linear-gradient(145deg,#4b9beb,#205fbd);
  box-shadow: 0 9px 20px rgba(37,104,187,.23),inset 0 1px 0 rgba(255,255,255,.42);
}
.app-body .main .qris-settings-heading {
  display: grid;
  gap: 5px;
  min-width: 0;
}
.app-body .main .qris-settings-eyebrow {
  color: #397bbb;
  font-size: 10px;
  font-weight: 850;
  letter-spacing: .14em;
}
.app-body .main .qris-settings-heading h2 {
  color: #1a4066;
  font-size: 19px;
  font-weight: 820;
  line-height: 1.25;
}
.app-body .main .qris-settings-heading p {
  max-width: 78ch;
  color: #7189a3;
  font-size: 12px;
  line-height: 1.6;
}
.app-body .main .qris-settings-body {
  display: grid;
  grid-template-columns: minmax(230px,.82fr) minmax(0,1.18fr);
  align-items: start;
  gap: 18px;
}
.app-body .main .qris-preview-panel {
  display: grid;
  align-content: start;
  gap: 15px;
  min-width: 0;
  padding: 17px;
  border: 1px solid rgba(255,255,255,.96);
  border-radius: 18px;
  background: linear-gradient(145deg,rgba(255,255,255,.78),rgba(225,239,255,.53));
  box-shadow: 0 10px 26px rgba(31,82,142,.065),inset 0 1px 0 rgba(255,255,255,.98);
}
.app-body .main .qris-preview-heading {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 10px;
}
.app-body .main .qris-preview-heading > div {
  display: grid;
  gap: 4px;
}
.app-body .main .qris-preview-heading strong {
  color: #294f74;
  font-size: 12px;
  font-weight: 800;
}
.app-body .main .qris-preview-heading span:not(.qris-status-active span) {
  color: #8196ac;
  font-size: 10px;
  line-height: 1.45;
}
.app-body .main .qris-status-active,
.app-body .main .qris-status-empty {
  display: inline-flex;
  align-items: center;
  flex: 0 0 auto;
  gap: 6px;
  padding: 5px 9px;
  color: #267c67;
  font-size: 10px;
  font-weight: 780;
  border: 1px solid rgba(255,255,255,.95);
  border-radius: 999px;
  background: rgba(226,248,240,.76);
}
.app-body .main .qris-status-active span {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #2aa77d;
  box-shadow: 0 0 0 3px rgba(42,167,125,.12);
}
.app-body .main .qris-status-empty {
  color: #8b6a31;
  background: rgba(255,246,224,.78);
}
.app-body .main .qris-preview-frame {
  display: grid;
  place-items: center;
  min-height: 250px;
  padding: 18px;
  border: 1px dashed rgba(93,151,211,.32);
  border-radius: 15px;
  background:
    linear-gradient(45deg,rgba(218,234,251,.34) 25%,transparent 25%,transparent 75%,rgba(218,234,251,.34) 75%),
    linear-gradient(45deg,rgba(218,234,251,.34) 25%,transparent 25%,transparent 75%,rgba(218,234,251,.34) 75%),
    rgba(255,255,255,.58);
  background-position: 0 0,8px 8px;
  background-size: 16px 16px;
}
.app-body .main .qris-preview-image {
  display: block;
  width: min(100%,210px);
  max-height: 250px;
  height: auto;
  object-fit: contain;
  padding: 10px;
  border: 1px solid rgba(255,255,255,.98);
  border-radius: 15px;
  background: #fff;
  box-shadow: 0 12px 26px rgba(22,61,105,.12);
}
.app-body .main .qris-empty-state {
  display: grid;
  justify-items: center;
  align-content: center;
  gap: 9px;
  min-height: 250px;
  padding: 20px;
  text-align: center;
  border: 1px dashed rgba(94,151,210,.34);
  border-radius: 15px;
  background: rgba(255,255,255,.40);
}
.app-body .main .qris-empty-icon {
  display: grid;
  place-items: center;
  width: 54px;
  height: 54px;
  color: #347ac0;
  font-size: 28px;
  border: 1px solid rgba(255,255,255,.96);
  border-radius: 16px;
  background: rgba(222,239,255,.78);
  box-shadow: inset 0 1px 0 #fff,0 7px 18px rgba(43,99,157,.08);
}
.app-body .main .qris-empty-state strong {
  color: #315577;
  font-size: 13px;
  font-weight: 800;
}
.app-body .main .qris-empty-state p {
  max-width: 30ch;
  color: #8096ac;
  font-size: 11px;
  line-height: 1.55;
}
.app-body .main .qris-upload-form {
  display: grid;
  align-content: start;
  gap: 13px;
  min-width: 0;
  padding: 18px;
  border: 1px solid rgba(255,255,255,.94);
  border-radius: 18px;
  background: rgba(255,255,255,.48);
  box-shadow: inset 0 1px 0 rgba(255,255,255,.92);
}
.app-body .main .qris-upload-heading {
  display: grid;
  gap: 5px;
}
.app-body .main .qris-upload-heading label {
  color: #315779 !important;
  font-size: 13px;
  font-weight: 800;
}
.app-body .main .qris-upload-heading span {
  color: #8297ad;
  font-size: 11px;
}
.app-body .main .qris-upload-zone {
  display: grid;
  grid-template-columns: 42px minmax(0,1fr);
  align-items: center;
  gap: 11px;
  min-width: 0;
  padding: 15px;
  border: 1px dashed rgba(78,145,215,.42);
  border-radius: 15px;
  background: linear-gradient(135deg,rgba(255,255,255,.86),rgba(231,243,255,.62));
}
.app-body .main .qris-upload-symbol {
  display: grid;
  place-items: center;
  width: 42px;
  height: 42px;
  color: #fff;
  font-size: 22px;
  font-weight: 600;
  border-radius: 13px;
  background: linear-gradient(145deg,#66a9ed,#2d6dc2);
  box-shadow: 0 7px 16px rgba(46,111,192,.20);
}
.app-body .main .qris-upload-copy {
  display: grid;
  gap: 4px;
  min-width: 0;
}
.app-body .main .qris-upload-copy strong {
  color: #315779;
  font-size: 12px;
  font-weight: 800;
}
.app-body .main .qris-upload-copy span {
  color: #8096ad;
  font-size: 10px;
  line-height: 1.45;
}
.app-body .main .qris-file-input {
  display: block;
  width: 100%;
  min-width: 0;
  min-height: 44px;
  grid-column: 1 / -1;
  padding: 7px;
  color: #617c98 !important;
  font-size: 11px !important;
  border: 1px solid rgba(255,255,255,.96) !important;
  border-radius: 11px !important;
  background: rgba(255,255,255,.70) !important;
  box-shadow: inset 0 1px 0 #fff !important;
}
.app-body .main .qris-file-input::file-selector-button {
  min-height: 30px;
  margin-right: 10px;
  padding: 0 12px;
  color: #fff;
  font-family: inherit;
  font-size: 11px;
  font-weight: 750;
  border: 1px solid rgba(255,255,255,.58);
  border-radius: 9px;
  background: linear-gradient(135deg,#4b94e5,#2563bd);
  box-shadow: 0 4px 10px rgba(37,99,190,.16);
  cursor: pointer;
}
.app-body .main .qris-file-input::file-selector-button:hover {
  background: linear-gradient(135deg,#387fcf,#1f55a6);
}
.app-body .main .qris-upload-note {
  display: flex;
  align-items: flex-start;
  gap: 8px;
  color: #7890a9;
  font-size: 11px;
  line-height: 1.55;
}
.app-body .main .qris-upload-note .icon {
  width: 15px;
  height: 15px;
  margin-top: 1px;
  color: #4386c8;
}
.app-body .main .qris-actions {
  padding-top: 5px;
}

/* Order list, order creation and detail components. */
.app-body .main .filter-toolbar {
  display: block;
  padding: 17px;
  border-radius: 19px;
}
.app-body .main .order-filters {
  display: grid;
  grid-template-columns: minmax(220px,1.2fr) minmax(190px,.8fr) auto;
  align-items: end;
  gap: 12px;
}
.app-body .main .filter-actions {
  display: flex;
  align-items: end;
  gap: 8px;
}
.app-body .main .order-line {
  display: grid;
  gap: 12px;
  min-width: 0;
  margin: 0;
  padding: 16px;
  border: 1px solid rgba(255,255,255,.96);
  border-radius: 16px;
  background: linear-gradient(145deg,rgba(255,255,255,.72),rgba(232,243,255,.50));
  box-shadow: inset 0 1px 0 rgba(255,255,255,.96),0 7px 18px rgba(32,80,139,.045);
}
.app-body .main .order-line legend {
  float: left;
  width: auto;
  padding: 0 9px;
  color: #3a6c9c;
  font-size: 11px;
  font-weight: 820;
}
/* The quantity field contains helper text; align the input rows,
   not the bottom edges of the field groups. */
.app-body .main .service-row-grid {
  display: grid;
  grid-template-columns: minmax(0,1fr) minmax(150px,.55fr) auto;
  align-items: start;
  gap: 12px;
  clear: both;
}
.app-body .main .service-row-grid > .field {
  align-self: start;
  align-content: start;
  grid-auto-rows: max-content;
  min-width: 0;
}
.app-body .main .service-row-grid > .field > label {
  display: block;
  min-height: 17px;
  margin: 0;
  line-height: 1.35;
}
.app-body .main .remove-service {
  min-height: 42px;
  align-self: start;
  margin-top: 24px;
  color: #b24e5c;
}
.app-body .main .service-rate {
  margin: 0;
  padding: 8px 10px;
  color: #6685a5;
  border-radius: 10px;
  background: rgba(220,238,255,.44);
}
.app-body .main .order-identity {
  color: #1c4e7d;
  font-size: clamp(20px,2vw,27px);
  font-weight: 850;
  letter-spacing: -.04em;
}
.app-body .main .coach-order-intro {
  align-items: center;
  padding: 17px 20px;
  border-radius: 20px;
}
.app-body .main .order-preview-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  min-width: 0;
  padding-bottom: 10px;
  border-bottom: 1px solid rgba(116,160,211,.16);
}
.app-body .main .order-preview-head > a {
  color: #1e5fa5;
  font-size: 14px;
  font-weight: 820;
}
.app-body .main .customer-name {
  margin: 10px 0 2px;
  color: #335878;
  font-size: 12px;
  font-weight: 700;
}
.app-body .main .order-timeline {
  display: grid;
  grid-template-columns: repeat(4,minmax(0,1fr));
  gap: 8px;
  margin: 0;
  padding: 5px 0 8px;
  list-style: none;
}
.app-body .main .order-timeline li {
  position: relative;
  display: grid;
  justify-items: center;
  align-content: start;
  gap: 8px;
  min-width: 0;
  padding: 0 4px;
  color: #8599af;
  text-align: center;
}
.app-body .main .order-timeline li::before {
  content: "";
  position: absolute;
  z-index: -1;
  top: 17px;
  left: 50%;
  width: 100%;
  height: 2px;
  background: rgba(123,158,195,.22);
}
.app-body .main .order-timeline li:last-child::before { display: none; }
.app-body .main .order-timeline .step-marker {
  display: grid;
  place-items: center;
  width: 35px;
  height: 35px;
  color: #7890a8;
  font-size: 11px;
  font-weight: 800;
  border: 1px solid rgba(255,255,255,.98);
  border-radius: 50%;
  background: rgba(232,242,253,.84);
  box-shadow: 0 5px 12px rgba(40,86,139,.07),inset 0 1px 0 #fff;
}
.app-body .main .order-timeline .step-reached .step-marker {
  color: #fff;
  background: linear-gradient(145deg,#69a9eb,#286ac0);
  box-shadow: 0 6px 14px rgba(43,108,191,.22),inset 0 1px 0 rgba(255,255,255,.44);
}
.app-body .main .order-timeline .step-current strong {
  color: #205e9e;
}
.app-body .main .order-timeline li > div {
  display: grid;
  gap: 3px;
}
.app-body .main .order-timeline strong {
  color: #486985;
  font-size: 11px;
  line-height: 1.35;
}
.app-body .main .order-timeline small {
  color: #91a3b6;
  font-size: 9px;
  line-height: 1.35;
}
.app-body .main .order-total {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-top: 13px;
  padding: 13px 15px;
  color: #466582;
  font-size: 12px;
  font-weight: 700;
  border: 1px solid rgba(255,255,255,.94);
  border-radius: 13px;
  background: rgba(222,239,255,.50);
}
.app-body .main .order-total strong {
  color: #1e5fa8;
  font-size: 18px;
  font-weight: 850;
  font-variant-numeric: tabular-nums;
}
.app-body .main .next-action {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
  margin-top: 13px;
  padding: 14px 16px;
  border: 1px solid rgba(255,255,255,.95);
  border-radius: 15px;
  background: rgba(226,241,255,.48);
}
.app-body .main .next-action > div { min-width: 0; }
.app-body .main .next-action strong {
  color: #315b81;
  font-size: 12px;
}
.app-body .main .next-action p {
  margin-top: 4px;
  color: #748ba3;
  font-size: 11px;
  line-height: 1.5;
}
.app-body .main .orders-cards { display: none; }
.app-body .main .cell-subtitle {
  display: block;
  margin-top: 3px;
  color: #8297ad;
  font-size: 10px;
  line-height: 1.45;
}

/* Pagination with explicit previous/next and page-number alignment. */
.app-body .main .operation-pagination {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 16px;
  padding: 10px 12px;
  border: 1px solid rgba(255,255,255,.90);
  border-radius: 15px;
  background: rgba(255,255,255,.50);
}
.app-body .main .operation-pagination > p {
  margin: 0 auto;
  color: #7890a8;
  font-size: 11px;
}
.app-body .main .operation-pagination > p strong { color: #315f8d; }
.app-body .main .pagination-pages {
  display: flex;
  align-items: center;
  flex-wrap: wrap;
  gap: 5px;
}
.app-body .main .pagination-pages .pagination-current,
.app-body .main .pagination-pages .pagination-ellipsis,
.app-body .main .pagination-pages .pagination-page {
  display: inline-grid;
  place-items: center;
  min-width: 31px;
  height: 31px;
  padding: 0 8px;
  color: #507292;
  font-size: 11px;
  font-weight: 750;
  border-radius: 9px;
}
.app-body .main .pagination-pages .pagination-current {
  color: #fff;
  border: 1px solid rgba(255,255,255,.55);
  background: linear-gradient(135deg,#4e99e9,#245eae);
  box-shadow: 0 5px 12px rgba(37,99,190,.18);
}
.app-body .main .pagination-disabled {
  display: inline-flex;
  align-items: center;
  min-height: 34px;
  padding: 0 11px;
  color: #9aabbd;
  font-size: 11px;
  border: 1px solid rgba(255,255,255,.78);
  border-radius: 10px;
  background: rgba(255,255,255,.36);
}

/* Inventory cards, stock status and movement history. */
.app-body .main .stock-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit,minmax(min(290px,100%),1fr));
  gap: 14px;
}
.app-body .main .stock-card {
  display: grid;
  align-content: start;
  gap: 14px;
  min-width: 0;
  padding: 17px;
  border-radius: 19px;
}
.app-body .main .stock-heading {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 10px;
  min-width: 0;
}
.app-body .main .stock-heading h3 {
  color: #244a6f;
  font-size: 14px;
  font-weight: 820;
}
.app-body .main .stock-heading p {
  margin-top: 4px;
  color: #8196ad;
  font-size: 10px;
  line-height: 1.4;
}
.app-body .main .stock-quantity {
  display: grid;
  grid-template-columns: repeat(2,minmax(0,1fr));
  gap: 9px;
  margin: 0;
}
.app-body .main .stock-quantity > div {
  display: grid;
  gap: 5px;
  padding: 12px;
  border: 1px solid rgba(255,255,255,.96);
  border-radius: 13px;
  background: rgba(255,255,255,.52);
}
.app-body .main .stock-quantity dt {
  color: #8096ac;
  font-size: 10px;
}
.app-body .main .stock-quantity dd {
  margin: 0;
  color: #245780;
  font-size: 17px;
  font-weight: 840;
  font-variant-numeric: tabular-nums;
}
.app-body .main .stock-quantity dd span {
  color: #7c92a9;
  font-size: 10px;
  font-weight: 650;
}
.app-body .main .stock-card .module-details > summary { min-height: 36px; }
.app-body .main .stock-card .module-form {
  margin-top: 10px;
  padding: 13px;
  border-radius: 13px;
  background: rgba(223,239,255,.42);
}

/* Profile and cashier setup pages. */
.app-body .main .profile-intro {
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 18px 20px;
  border: 1px solid rgba(255,255,255,.92);
  border-radius: 20px;
  background: linear-gradient(120deg,rgba(255,255,255,.76),rgba(224,239,255,.52));
  box-shadow: var(--glass-shadow);
}
.app-body .main .profile-avatar-large {
  width: 54px;
  height: 54px;
  color: #fff;
  font-size: 21px;
  border: 2px solid rgba(255,255,255,.82);
  background: linear-gradient(145deg,#4b9beb,#1c5daf);
  box-shadow: 0 8px 18px rgba(37,99,190,.21);
}
.app-body .main .profile-intro h1 {
  color: #20466a;
  font-size: 18px;
  font-weight: 820;
}
.app-body .main .profile-intro p {
  margin-top: 4px;
  color: #8196ad;
  font-size: 11px;
}
.app-body .main .profile-panels {
  display: grid;
  grid-template-columns: repeat(2,minmax(0,1fr));
  gap: 16px;
}
.app-body .main .profile-panel {
  padding: 20px;
}
.app-body .main .profile-panel-heading {
  padding-bottom: 13px;
  border-bottom: 1px solid rgba(255,255,255,.82);
}
.app-body .main .profile-panel-heading h3 {
  color: #244b70;
  font-size: 15px;
  font-weight: 820;
}
.app-body .main .profile-panel-heading p {
  margin-top: 4px;
  color: #8297ad;
  font-size: 11px;
}
.app-body .main .profile-form {
  max-width: none;
  gap: 9px;
  margin-top: 16px;
}
.app-body .main .profile-submit { justify-self: start; margin-top: 7px; }
.app-body .main .module-split {
  display: grid;
  grid-template-columns: repeat(2,minmax(0,1fr));
  align-items: start;
  gap: 16px;
}

/* Setup form: paired controls stay aligned and become one column on phones. */
.guest-body .setup-field-pair {
  display: grid;
  grid-template-columns: repeat(2,minmax(0,1fr));
  gap: 13px;
  margin-bottom: 13px;
}
.guest-body .setup-password-row { align-items: start; }
.guest-body .auth-card form {
  display: grid;
  gap: 13px;
}
.guest-body .auth-card form > .btn,
.guest-body .auth-card form > button:not(.icon-button) {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 100%;
  min-height: 46px;
  margin-top: 5px;
  border-radius: 13px;
}

.guest-body .auth-card .input-wrap.input-password {
  position: relative;
  display: block;
  width: 100%;
  min-width: 0;
}

.guest-body .auth-card .input-wrap.input-password > input {
  display: block;
  width: 100%;
  min-width: 0;
  min-height: 48px;
  padding: 0 48px 0 16px !important;
  border-radius: 14px !important;
}

.guest-body .auth-card .input-wrap.input-password > .password-toggle,
.guest-body .auth-card form .input-wrap .password-toggle {
  position: absolute !important;
  z-index: 2;
  top: 50% !important;
  right: 9px !important;
  left: auto !important;
  display: grid;
  place-items: center;
  flex: 0 0 34px;
  width: 34px !important;
  min-width: 34px !important;
  max-width: 34px !important;
  height: 34px !important;
  min-height: 34px !important;
  margin: 0 !important;
  padding: 0 !important;
  color: #426486 !important;
  background: rgba(255,255,255,.52) !important;
  border: 1px solid rgba(255,255,255,.68) !important;
  border-radius: 10px !important;
  box-shadow: none !important;
  transform: translateY(-50%);
}

.guest-body .auth-card form .input-wrap .password-toggle:hover {
  color: #185da8 !important;
  background: rgba(223,239,255,.82) !important;
}

/* Branch context, information notices and decision states. */
.app-body .main .notice,
.app-body .main .module-help {
  border: 1px solid rgba(255,255,255,.90);
  border-radius: 14px;
  background: rgba(226,240,255,.50);
  box-shadow: inset 0 1px 0 rgba(255,255,255,.9);
}
.app-body .main .notice {
  padding: 12px 14px;
  color: #5d7895;
  font-size: 11px;
  line-height: 1.6;
}
.app-body .main .notice strong { color: #315b80; }
.app-body .main .notice-danger {
  color: #9b5260;
  border-color: rgba(255,255,255,.92);
  background: rgba(255,232,237,.68);
}
.app-body .main .context-chip {
  display: inline-flex;
  align-items: center;
  justify-content: flex-start;
  min-height: 38px;
  max-width: 100%;
  padding: 0 12px;
  color: #3a648a;
  font-size: 11px;
  font-weight: 730;
  border: 1px solid rgba(255,255,255,.94);
  border-radius: 11px;
  background: rgba(255,255,255,.62);
  box-shadow: inset 0 1px 0 #fff;
}

/* KPI cards and empty states have a consistent visual rhythm. */
.app-body .main .module-kpis {
  display: grid;
  grid-template-columns: repeat(auto-fit,minmax(min(190px,100%),1fr));
  gap: 13px;
}
.app-body .main .kpi-card {
  min-width: 0;
  min-height: 130px;
  padding: 16px;
  border-radius: 18px;
}
.app-body .main .kpi-top p {
  color: #6e849c;
  font-size: 11px;
  font-weight: 700;
}
.app-body .main .kpi-number {
  color: #1d4b77;
  font-size: clamp(18px,1.75vw,24px);
  font-weight: 850;
  letter-spacing: -.035em;
  overflow-wrap: anywhere;
}
.app-body .main .kpi-context {
  color: #8a9db1;
  font-size: 10px;
  line-height: 1.45;
}
.app-body .main .empty-state {
  padding: 35px 18px;
}
.app-body .main .empty-state strong {
  color: #315878;
  font-size: 14px;
}
.app-body .main .empty-state p {
  color: #8196ac;
  font-size: 11px;
  line-height: 1.6;
}

/* Sidebar nav groups and fallback menu are visually complete. */
.sidebar.sidebar-desktop .sidebar-navigation-minimal {
  display: grid;
  align-content: start;
  gap: 7px;
}
.sidebar.sidebar-desktop .nav-group {
  min-width: 0;
}
.sidebar.sidebar-desktop .nav-group-title {
  min-height: 42px;
}
.sidebar.sidebar-desktop .nav-group-links {
  display: grid;
  gap: 4px;
  padding: 4px 0 5px 9px;
}
.navigation-fallback { display: none; }
.navigation-fallback > summary { cursor: pointer; }

/* Tables: dense data remains legible and scrolls inside its own glass frame. */
.app-body .main .table-wrap {
  width: 100%;
  max-width: 100%;
  overflow-x: auto;
  border: 1px solid rgba(255,255,255,.9);
  border-radius: 16px;
  background: rgba(255,255,255,.36);
  -webkit-overflow-scrolling: touch;
}
.app-body .main .table-wrap table {
  min-width: 680px;
}
.app-body .main table th,
.app-body .main table td {
  padding: 12px 14px;
  font-size: 11px;
  line-height: 1.45;
}
.app-body .main table thead th {
  color: #647f9c !important;
  font-size: 10px;
  font-weight: 820;
  letter-spacing: .045em;
  text-transform: uppercase;
  white-space: nowrap;
}
.app-body .main table tbody tr { height: auto; }
.app-body .main table tbody th[scope="row"] {
  color: #2a4e70;
  font-weight: 760;
}
.app-body .main table tbody th[scope="row"] small,
.app-body .main table tbody td small {
  display: block;
  margin-top: 4px;
  color: #8a9db1;
  font-size: 10px;
  font-weight: 500;
}

/* Buttons and links never look like unstyled browser controls. */
.app-body .main .btn,
.app-body .main button.btn {
  min-height: 40px;
  padding: 0 14px;
  border-radius: 12px !important;
  font-size: 11px;
  font-weight: 780;
  letter-spacing: 0;
  transition: transform .16s ease,box-shadow .16s ease,background .16s ease;
}
.app-body .main .btn:hover { transform: translateY(-1px); }
.app-body .main .btn:active { transform: translateY(0); }
.app-body .main .btn.full-width { width: 100%; }
.app-body .main a:not(.btn) { text-underline-offset: 3px; }

/* Responsive page-level layouts. */
@media (max-width: 1024px) {
  .app-body .main .qris-settings-body {
    grid-template-columns: minmax(0,1fr);
  }
  .app-body .main .qris-preview-panel { grid-template-columns: minmax(0,1fr); }
  .app-body .main .qris-preview-frame,
  .app-body .main .qris-empty-state { min-height: 210px; }
  .app-body .main .module-split,
  .app-body .main .profile-panels {
    grid-template-columns: minmax(0,1fr);
  }
  .app-body .main .order-filters {
    grid-template-columns: repeat(2,minmax(0,1fr));
  }
  .app-body .main .order-filters .field:first-child { grid-column: 1 / -1; }
  .app-body .main .filter-actions { grid-column: 1 / -1; }
}
@media (max-width: 760px) {
  .app-body .main > .page-heading {
    align-items: flex-start;
    flex-direction: column;
    min-height: 0;
    padding: 15px 17px;
    border-radius: 17px;
  }
  .app-body .main > .page-heading h1 {
    font-size: 21px !important;
  }
  .app-body .main > .page-heading .btn,
  .app-body .main > .page-heading .studio-page-primary {
    align-self: flex-start;
  }
  .app-body .main .reconciliation-hero {
    align-items: flex-start;
    flex-direction: column;
    padding: 18px;
  }
  .app-body .main .module-facts {
    grid-template-columns: minmax(0,1fr);
  }
  .app-body .main .module-facts > div {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .app-body .main .module-facts dd { text-align: right; }
  .app-body .main .order-timeline {
    grid-template-columns: repeat(2,minmax(0,1fr));
    row-gap: 16px;
  }
  .app-body .main .order-timeline li:nth-child(2)::before { display: none; }
  .app-body .main .order-composer { grid-template-columns: minmax(0,1fr); }
  .app-body .main .composer-summary { position: static; }
  .app-body .main .service-row-grid {
    grid-template-columns: minmax(0,1fr);
    gap: 12px;
  }
  .app-body .main .service-row-grid .remove-service {
    justify-self: start;
    align-self: start;
    margin-top: 0;
  }
  .app-body .main .order-filters {
    grid-template-columns: minmax(0,1fr);
  }
  .app-body .main .order-filters .field:first-child,
  .app-body .main .filter-actions {
    grid-column: auto;
  }
  .app-body .main .filter-actions .btn { flex: 1 1 auto; }
  .app-body .main .module-search-form {
    grid-template-columns: minmax(0,1fr);
  }
  .app-body .main .qris-settings-card { padding: 16px; }
  .app-body .main .qris-settings-header { gap: 11px; }
  .app-body .main .qris-settings-mark {
    flex-basis: 42px;
    width: 42px;
    height: 42px;
  }
  .app-body .main .qris-upload-zone {
    grid-template-columns: 36px minmax(0,1fr);
    padding: 12px;
  }
  .app-body .main .qris-upload-symbol {
    width: 36px;
    height: 36px;
  }
  .app-body .main .operation-pagination {
    justify-content: center;
  }
  .app-body .main .operation-pagination > p {
    flex: 1 0 100%;
    order: -1;
    text-align: center;
  }
  .guest-body .setup-field-pair { grid-template-columns: minmax(0,1fr); }
}
@media (max-width: 480px) {
  .app-body .main .qris-settings-header {
    align-items: flex-start;
  }
  .app-body .main .qris-actions {
    display: grid;
    grid-template-columns: minmax(0,1fr);
  }
  .app-body .main .qris-actions .btn { width: 100%; }
  .app-body .main .stock-quantity { grid-template-columns: minmax(0,1fr); }
  .app-body .main .order-timeline {
    grid-template-columns: minmax(0,1fr);
  }
  .app-body .main .order-timeline li {
    grid-template-columns: 35px minmax(0,1fr);
    justify-items: start;
    align-items: center;
    text-align: left;
  }
  .app-body .main .order-timeline li::before {
    top: 34px;
    left: 17px;
    width: 2px;
    height: calc(100% + 2px);
  }
  .app-body .main .order-timeline li:nth-child(2)::before { display: block; }
  .app-body .main .order-timeline li:last-child::before { display: none; }
  .app-body .main .order-timeline li > div { grid-column: 2; }
  .app-body .main .next-action {
    align-items: flex-start;
    flex-direction: column;
  }
}

/* QRIS, profile and report surfaces stay crisp on print. */
@media print {
  .app-body .main > .page-heading,
  .app-body .main .reconciliation-hero,
  .app-body .main .qris-settings-card,
  .app-body .main .qris-preview-panel,
  .app-body .main .qris-upload-form,
  .app-body .main .profile-intro {
    color: #000 !important;
    background: #fff !important;
    border-color: #aaa !important;
    box-shadow: none !important;
    -webkit-backdrop-filter: none !important;
    backdrop-filter: none !important;
  }
}



/* ============================================================
   DESKTOP SIDEBAR — expanded by default, collapse only on click
   ============================================================ */
@media (min-width: 1025px) {
  .app-shell,
  .app-shell.sidebar-expanded {
    grid-template-columns: var(--sidebar-active-width) minmax(0,1fr) !important;
  }

  .sidebar.sidebar-desktop {
    position: sticky !important;
    top: 12px !important;
    align-self: start !important;
    width: calc(100% - 18px) !important;
    min-width: 0 !important;
    height: calc(100dvh - 24px) !important;
    margin: 12px 8px 12px 10px !important;
    padding: 12px 0 18px !important;
    overflow-x: hidden !important;
    overflow-y: auto !important;
    border-radius: 22px !important;
  }

  .sidebar.sidebar-desktop .sidebar-brand,
  .sidebar.sidebar-desktop:hover .sidebar-brand,
  .sidebar.sidebar-desktop:focus-within .sidebar-brand {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    width: calc(100% - 22px) !important;
    min-height: 56px !important;
    height: 56px !important;
    margin: 4px 11px 22px !important;
    padding: 9px 12px !important;
    gap: 11px !important;
    border-radius: 15px !important;
  }

  .sidebar.sidebar-desktop .brand-mark {
    width: 32px !important;
    height: 32px !important;
  }

  .sidebar.sidebar-desktop .brand-word,
  .sidebar.sidebar-desktop:hover .brand-word,
  .sidebar.sidebar-desktop:focus-within .brand-word {
    display: inline !important;
    color: #214d78 !important;
    font-size: 15px !important;
    font-weight: 820 !important;
    white-space: nowrap !important;
  }

  .sidebar.sidebar-desktop .sidebar-nav,
  .sidebar.sidebar-desktop:not(:hover):not(:focus-within) .sidebar-nav {
    display: grid !important;
    align-items: stretch !important;
    gap: 6px !important;
    padding: 0 11px !important;
  }

  .sidebar.sidebar-desktop .nav-heading,
  .sidebar.sidebar-desktop:hover .nav-heading,
  .sidebar.sidebar-desktop:focus-within .nav-heading {
    display: block !important;
    margin: 0 0 3px !important;
    padding: 5px 11px !important;
    color: #7891ab !important;
    font-size: 9px !important;
    font-weight: 850 !important;
    letter-spacing: .13em !important;
  }

  .sidebar.sidebar-desktop .nav-link,
  .sidebar.sidebar-desktop .nav-group-title,
  .sidebar.sidebar-desktop:not(:hover):not(:focus-within) .nav-link,
  .sidebar.sidebar-desktop:not(:hover):not(:focus-within) .nav-group-title,
  .sidebar.sidebar-desktop:hover .nav-link,
  .sidebar.sidebar-desktop:hover .nav-group-title,
  .sidebar.sidebar-desktop:focus-within .nav-link,
  .sidebar.sidebar-desktop:focus-within .nav-group-title {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    width: 100% !important;
    min-height: 43px !important;
    height: auto !important;
    margin: 0 !important;
    padding: 0 12px !important;
    gap: 11px !important;
    border-radius: 13px !important;
    color: #587896 !important;
    font-size: 12px !important;
    font-weight: 690 !important;
    white-space: nowrap !important;
  }

  .sidebar.sidebar-desktop .nav-link > span:not(.nav-current),
  .sidebar.sidebar-desktop .nav-group-title > span,
  .sidebar.sidebar-desktop:hover .nav-link > span:not(.nav-current),
  .sidebar.sidebar-desktop:focus-within .nav-link > span:not(.nav-current),
  .sidebar.sidebar-desktop:hover .nav-group-title > span,
  .sidebar.sidebar-desktop:focus-within .nav-group-title > span {
    display: inline !important;
    opacity: 1 !important;
    visibility: visible !important;
  }

  .sidebar.sidebar-desktop .nav-link > .icon,
  .sidebar.sidebar-desktop .nav-group-title > .icon:first-child {
    display: block !important;
    flex: 0 0 19px !important;
    width: 19px !important;
    height: 19px !important;
    margin: 0 !important;
    color: #7c96b0 !important;
  }

  .sidebar.sidebar-desktop .nav-group-title > .icon:last-child,
  .sidebar.sidebar-desktop .nav-group-title .chevron {
    display: block !important;
    flex: 0 0 14px !important;
    width: 14px !important;
    height: 14px !important;
    margin-left: auto !important;
    color: #91a6bb !important;
  }

  .sidebar.sidebar-desktop .nav-group {
    display: grid !important;
    gap: 3px !important;
    min-width: 0 !important;
  }

  .sidebar.sidebar-desktop .nav-group-links,
  .sidebar.sidebar-desktop:hover .nav-group-links,
  .sidebar.sidebar-desktop:focus-within .nav-group-links {
    display: none !important;
    gap: 4px !important;
    margin: 2px 0 6px 15px !important;
    padding: 4px 0 4px 9px !important;
    border-left: 1px solid rgba(102,151,203,.22) !important;
  }

  .sidebar.sidebar-desktop .nav-group[open] > .nav-group-links {
    display: grid !important;
  }

  .sidebar.sidebar-desktop .nav-group-links .nav-link {
    min-height: 36px !important;
    padding-left: 11px !important;
    font-size: 11px !important;
  }

  .sidebar.sidebar-desktop .nav-link.is-active,
  .sidebar.sidebar-desktop .nav-link[aria-current="page"] {
    color: #175cb2 !important;
    background: linear-gradient(110deg,rgba(255,255,255,.98),rgba(218,236,255,.78)) !important;
    box-shadow: 0 5px 14px rgba(40,94,160,.09),inset 0 1px 0 #fff !important;
  }

  .sidebar.sidebar-desktop .nav-link.is-active .icon,
  .sidebar.sidebar-desktop .nav-link[aria-current="page"] .icon {
    color: #216bd0 !important;
  }

  /* Collapsed mode is opt-in through the logo toggle, never a hover default. */
  html.is-sidebar-collapsed .sidebar.sidebar-desktop .brand-word,
  html.is-sidebar-collapsed .sidebar.sidebar-desktop .nav-heading,
  html.is-sidebar-collapsed .sidebar.sidebar-desktop .nav-link > span:not(.nav-current),
  html.is-sidebar-collapsed .sidebar.sidebar-desktop .nav-group-title > span,
  html.is-sidebar-collapsed .sidebar.sidebar-desktop .nav-group-links,
  html.is-sidebar-collapsed .sidebar.sidebar-desktop .nav-group-title > .icon:last-child {
    display: none !important;
  }

  html.is-sidebar-collapsed .sidebar.sidebar-desktop .sidebar-brand,
  html.is-sidebar-collapsed .sidebar.sidebar-desktop .nav-link,
  html.is-sidebar-collapsed .sidebar.sidebar-desktop .nav-group-title {
    justify-content: center !important;
  }
}

@media (max-width: 1024px) {
  .sidebar.sidebar-desktop { display: none !important; }
}


/* ============================================================
   FINAL LAYOUT AUDIT — consistent spacing and aligned sections
   Applies to every authenticated page, including views that do
   not use .module-stack. Keeps the existing visual theme intact.
   ============================================================ */

.app-body .main {
  display: flex;
  flex-direction: column;
  align-items: stretch;
  gap: clamp(16px, 1.45vw, 22px);
  margin-inline: auto;
}

.app-body .main > * {
  min-width: 0;
}

.app-body .main > .page-heading {
  align-self: stretch;
  margin: 0;
}

.app-body .main > .operation-intro,
.app-body .main > .coach-order-intro,
.app-body .main > .composer-intro,
.app-body .main > .filter-toolbar {
  margin: 0;
}

.app-body .main > a.btn,
.app-body .main > button.btn {
  align-self: flex-start;
  width: auto;
}

.app-body .main .module-stack {
  width: 100%;
  min-width: 0;
  gap: clamp(18px, 1.55vw, 22px);
}

.app-body .main .module-split,
.app-body .main .module-two-column,
.app-body .main .detail-grid,
.app-body .main .profile-panels {
  width: 100%;
  min-width: 0;
  align-items: stretch;
  gap: clamp(18px, 1.5vw, 22px);
}

.app-body .main .module-split > *,
.app-body .main .module-two-column > *,
.app-body .main .detail-grid > *,
.app-body .main .profile-panels > * {
  min-width: 0;
  height: 100%;
}

.app-body .main .module-kpis {
  align-items: stretch;
  gap: 15px;
}

.app-body .main .module-kpis > *,
.app-body .main .bento > * {
  min-width: 0;
}

.app-body .main .bento {
  width: 100%;
  min-width: 0;
  gap: 16px;
}

.app-body .main .order-composer {
  grid-template-columns: minmax(0, 1.55fr) minmax(290px, .85fr);
  align-items: start;
  gap: 22px;
  width: 100%;
  min-width: 0;
}

.app-body .main .composer-fields {
  grid-template-columns: minmax(0, 1fr);
  align-content: start;
  gap: 20px;
  min-width: 0;
}

.app-body .main .composer-fields > .card,
.app-body .main .order-composer > .card {
  min-width: 0;
}

.app-body .main .composer-summary {
  position: sticky;
  top: 20px;
  align-self: start;
  min-width: 0;
  gap: 14px;
  padding: 20px;
}

.app-body .main .section-header {
  align-items: flex-start;
  gap: 10px 16px;
}

.app-body .main .section-header > *,
.app-body .main .section-header > div {
  min-width: 0;
}

.app-body .main .section-header p {
  line-height: 1.55;
  overflow-wrap: anywhere;
}

.app-body .main .card,
.app-body .main .bento-panel,
.app-body .main .kpi-card {
  min-width: 0;
}

.app-body .main .card > .table-wrap,
.app-body .main .card > .studio-table-wrap,
.app-body .main .table-wrap {
  width: 100%;
  max-width: 100%;
  min-width: 0;
}

@media (max-width: 1180px) {
  .app-body .main .order-composer {
    grid-template-columns: minmax(0, 1fr);
    gap: 18px;
  }

  .app-body .main .composer-summary {
    position: static;
    width: 100%;
  }
}

@media (max-width: 760px) {
  .app-body .main {
    gap: 16px;
  }

  .app-body .main .module-stack {
    gap: 17px;
  }

  .app-body .main .module-split,
  .app-body .main .module-two-column,
  .app-body .main .detail-grid,
  .app-body .main .profile-panels {
    grid-template-columns: minmax(0, 1fr);
    gap: 16px;
  }

  .app-body .main .bento {
    gap: 13px;
  }

  .app-body .main .composer-fields {
    gap: 16px;
  }

  .app-body .main .composer-summary {
    padding: 16px;
  }

  .app-body .main .section-header {
    align-items: flex-start;
  }

  .app-body .main .section-header .section-actions {
    width: 100%;
    justify-content: flex-start;
    margin-left: 0;
  }
}

@media (max-width: 420px) {
  .app-body .main {
    gap: 14px;
  }

  .app-body .main .module-stack {
    gap: 15px;
  }

  .app-body .main .module-split,
  .app-body .main .module-two-column,
  .app-body .main .detail-grid,
  .app-body .main .profile-panels {
    gap: 14px;
  }

  .app-body .main .bento {
    gap: 11px;
  }
}

/* ===== Premium dashboard chart polish ===== */
.app-body .main .bento-chart .bento-panel-head {
  align-items: center;
  margin-bottom: 16px;
}

.app-body .main .bento-chart .bento-area {
  gap: 8px;
  min-height: 250px;
}

.app-body .main .bento-chart .chart-plot {
  height: 168px;
  border-radius: 14px;
  background: linear-gradient(180deg, rgba(96, 165, 250, .075) 0%, rgba(96, 165, 250, .025) 58%, rgba(255, 255, 255, 0) 100%);
}

.app-body .main .bento-chart .bento-area-svg,
.app-body .main .bento-chart .chart-yaxis {
  height: 168px;
}

.app-body .main .bento-chart .chart-grid {
  stroke: #dce8f5;
  stroke-width: 1;
  stroke-dasharray: 3 6;
  opacity: .82;
}

.app-body .main .bento-chart .chart-area { opacity: 1; }

.app-body .main .bento-chart .chart-line {
  stroke-width: 3.2;
  filter: drop-shadow(0 2px 4px rgba(37, 99, 235, .16));
}

.app-body .main .bento-chart .chart-points { z-index: 2; }

.app-body .main .bento-chart .chart-point {
  width: 28px;
  height: 28px;
  margin-left: -14px;
  margin-top: -14px;
  z-index: 2;
}

.app-body .main .bento-chart .chart-dot {
  width: 10px;
  height: 10px;
  background: #2f80df;
  border: 2px solid #fff;
  box-shadow: 0 0 0 5px rgba(47, 128, 223, .14), 0 3px 9px rgba(20, 72, 130, .22);
}

.app-body .main .bento-chart .chart-point:hover .chart-dot,
.app-body .main .bento-chart .chart-point:focus-visible .chart-dot {
  background: #145fb8;
  box-shadow: 0 0 0 7px rgba(47, 128, 223, .16), 0 4px 12px rgba(20, 72, 130, .24);
}

.app-body .main .bento-chart .chart-yaxis span {
  color: #7188a5;
  font-size: 10px;
  font-weight: 650;
  letter-spacing: .01em;
}

.app-body .main .bento-chart .bento-area-days {
  height: 18px;
  margin-top: 3px;
  margin-bottom: 0;
  color: #8297b1;
  font-size: 10px;
  font-weight: 700;
}

.app-body .main .bento-chart .chart-tip {
  max-width: 230px;
  padding: 9px 12px;
  border: 1px solid rgba(255, 255, 255, .16);
  border-radius: 12px;
  background: linear-gradient(135deg, #12365e 0%, #1d5790 100%);
  box-shadow: 0 12px 28px rgba(18, 54, 94, .24), 0 2px 6px rgba(18, 54, 94, .14);
  color: #fff;
  font-size: 11px;
  font-weight: 700;
  line-height: 1.5;
  overflow: visible;
  z-index: 8;
}

.app-body .main .bento-chart .chart-tip[data-placement="below"] {
  transform: translate(-50%, 0);
}

.app-body .main .bento-chart .bento-chart-note {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  width: fit-content;
  max-width: 100%;
  margin: 13px 0 0;
  padding: 8px 11px;
  border: 1px solid rgba(47, 128, 223, .10);
  border-radius: 10px;
  background: rgba(47, 128, 223, .055);
  color: #547293;
  font-size: 11px;
  font-weight: 700;
}

.app-body .main .bento-chart .bento-chart-note::before {
  content: "";
  width: 7px;
  height: 7px;
  flex: 0 0 7px;
  border-radius: 50%;
  background: linear-gradient(135deg, #2f80df, #39afd1);
  box-shadow: 0 0 0 3px rgba(47, 128, 223, .10);
}

@media (max-width: 640px) {
  .app-body .main .bento-chart .bento-panel-head {
    align-items: flex-start;
    gap: 12px;
  }

  .app-body .main .bento-chart .chart-point {
    width: 30px;
    height: 30px;
    margin-left: -15px;
    margin-top: -15px;
  }

  .app-body .main .bento-chart .bento-chart-note { margin-top: 10px; }
}

/* Prevent the SVG intrinsic viewBox width from widening the mobile Bento grid. */
.app-body .main .bento-chart,
.app-body .main .bento-chart .bento-area,
.app-body .main .bento-chart .chart-plot {
  width: 100%;
  min-width: 0;
}

.app-body .main .bento-chart .chart-plot {
  flex: 0 0 168px;
}

.app-body .main .bento-chart .bento-area-svg,
.app-body .main .bento-chart .chart-points,
.app-body .main .bento-chart .bento-area-days {
  width: calc(100% - 44px);
  max-width: calc(100% - 44px);
  min-width: 0;
}

/* ============================================================
   LAUNDRYKU — GLOBAL PREMIUM MOTION SYSTEM
   One motion language for every application and guest page.
   ============================================================ */

:root {
  --motion-quick: 150ms;
  --motion-base: 240ms;
  --motion-smooth: 420ms;
  --motion-page: 620ms;
  --motion-ease: cubic-bezier(.2,.8,.2,1);
  --motion-spring: cubic-bezier(.22,1,.36,1);
}

@keyframes laundry-page-enter {
  from { opacity: 0; transform: translate3d(0, 9px, 0); }
  to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes laundry-content-enter {
  0% {
    opacity: 0;
    transform: translate3d(0, 18px, 0) scale(.987);
    filter: blur(2px);
  }
  65% { opacity: 1; filter: blur(0); }
  100% {
    opacity: 1;
    transform: translate3d(0, 0, 0) scale(1);
    filter: blur(0);
  }
}

@keyframes laundry-topbar-enter {
  from { opacity: 0; transform: translate3d(0, -12px, 0); }
  to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes laundry-sidebar-enter {
  from { opacity: 0; transform: translate3d(-12px, 0, 0); }
  to { opacity: 1; transform: translate3d(0, 0, 0); }
}

@keyframes laundry-dialog-backdrop {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes laundry-press {
  0% { transform: scale(1); }
  55% { transform: scale(.965); }
  100% { transform: scale(1); }
}

@keyframes laundry-icon-nudge {
  0%, 100% { transform: translateX(0) rotate(0); }
  45% { transform: translateX(3px) rotate(4deg); }
}

@keyframes laundry-feedback-enter {
  from { opacity: 0; transform: translate3d(0, -9px, 0) scale(.985); }
  to { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
}

/* Page shell: short, consistent entrance on every server-rendered route. */
html.js .app-body .workspace .topbar {
  animation: laundry-topbar-enter 520ms var(--motion-spring) both;
}

html.js .app-body .sidebar.sidebar-desktop {
  animation: laundry-sidebar-enter 560ms var(--motion-spring) both;
}

html.js .app-body .workspace > .main,
html.js .guest-body .auth-main {
  animation: laundry-page-enter 520ms var(--motion-spring) both;
}

/* IntersectionObserver adds the state only when the page is ready.
   Without JS, all content remains visible and usable. */
html.motion-ready [data-motion-state="pending"] {
  opacity: 0;
  transform: translate3d(0, 18px, 0) scale(.987);
  filter: blur(2px);
}

html.motion-ready [data-motion-state="visible"] {
  animation: laundry-content-enter 640ms var(--motion-spring) var(--motion-delay, 0ms) both;
  will-change: opacity, transform, filter;
}

/* Glass panels gain a little depth; only pointer devices receive lift motion. */
.card,
.kpi-card,
.bento-panel,
.bento-stat,
.order-preview,
.studio-customer-card,
.stock-card,
.qris-panel,
.shift-review,
.studio-panel,
.module-form-card,
.filter-toolbar,
.operation-intro,
.composer-summary,
.auth-card,
.setup-note {
  transition:
    transform 280ms var(--motion-spring),
    box-shadow 300ms var(--motion-ease),
    border-color 240ms var(--motion-ease),
    background-color 240ms var(--motion-ease);
}

@media (hover: hover) and (pointer: fine) {
  .app-body .main .card:hover,
  .app-body .main .kpi-card:hover,
  .app-body .main .bento-panel:hover,
  .app-body .main .bento-stat:hover,
  .app-body .main .order-preview:hover,
  .app-body .main .studio-customer-card:hover,
  .app-body .main .stock-card:hover,
  .app-body .main .qris-panel:hover,
  .app-body .main .shift-review:hover,
  .app-body .main .studio-panel:hover,
  .guest-body .auth-card:hover {
    transform: translate3d(0, -3px, 0);
  }
}

/* Primary action buttons: luminous gradient, restrained hover lift, tactile press. */
.app-body .btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger),
.guest-body .btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger) {
  background: linear-gradient(135deg, #177d99 0%, #2477bd 58%, #2d8fc1 100%);
  box-shadow: 0 7px 18px rgba(25, 112, 160, .18), inset 0 1px 0 rgba(255,255,255,.2);
  transition:
    transform 180ms var(--motion-spring),
    box-shadow 220ms var(--motion-ease),
    filter 220ms var(--motion-ease),
    background 220ms var(--motion-ease);
}

.app-body .btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger):hover,
.guest-body .btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger):hover {
  background: linear-gradient(135deg, #126b85 0%, #1b69ad 58%, #237eae 100%);
  box-shadow: 0 11px 24px rgba(25, 112, 160, .24), inset 0 1px 0 rgba(255,255,255,.24);
  filter: saturate(1.08);
  transform: translateY(-2px);
}

.app-body .btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger):active,
.guest-body .btn:not(.btn-secondary):not(.btn-ghost):not(.btn-danger):active {
  transform: translateY(0) scale(.975);
  box-shadow: 0 3px 9px rgba(25, 112, 160, .16);
}

.btn .icon,
.icon-button .icon,
.profile-trigger .icon,
.nav-link .icon,
.nav-group-title .icon {
  transition: transform 220ms var(--motion-spring), color 220ms var(--motion-ease);
}

@media (hover: hover) and (pointer: fine) {
  .btn:hover .icon,
  .icon-button:hover .icon { transform: translateX(2px); }

  .sidebar.sidebar-desktop .nav-link:hover .icon,
  .sidebar.sidebar-desktop .nav-group-title:hover .icon {
    transform: translateX(3px);
  }
}

/* Top navigation has a moving active underline and a clean focus response. */
.studio-primary-link {
  position: relative;
  transition:
    color 220ms var(--motion-ease),
    background-color 220ms var(--motion-ease),
    transform 220ms var(--motion-spring);
}

.studio-primary-link::after {
  content: "";
  position: absolute;
  left: 13px;
  right: 13px;
  bottom: 3px;
  height: 2px;
  border-radius: 999px;
  background: linear-gradient(90deg, #16849b, #328bd0);
  transform: scaleX(0);
  transform-origin: center;
  transition: transform 280ms var(--motion-spring);
}

.studio-primary-link.is-active::after,
.studio-primary-link[aria-current="page"]::after {
  transform: scaleX(1);
}

@media (hover: hover) and (pointer: fine) {
  .studio-primary-link:hover { transform: translateY(-1px); }
}

/* Form feedback, validation, and popovers arrive smoothly instead of popping in. */
.feedback,
.notice,
.error-list,
.form-feedback,
[role="alert"] {
  animation: laundry-feedback-enter 360ms var(--motion-spring) both;
}

.field > label,
.field > .field-label {
  transition: color 200ms var(--motion-ease), transform 200ms var(--motion-spring);
}

.field:focus-within > label,
.field:focus-within > .field-label {
  color: var(--color-primary);
  transform: translateX(2px);
}

.main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
.main select,
.main textarea,
.guest-body input,
.guest-body select,
.guest-body textarea {
  transition:
    border-color 200ms var(--motion-ease),
    box-shadow 220ms var(--motion-ease),
    background-color 220ms var(--motion-ease);
}

.main table tbody tr > td,
.main table tbody tr > th {
  transition: background-color 180ms var(--motion-ease), color 180ms var(--motion-ease);
}

@media (hover: hover) and (pointer: fine) {
  .main table tbody tr:hover > td,
  .main table tbody tr:hover > th {
    background-color: rgba(44, 132, 184, .055);
  }
}

.main .bento-row-action,
.main .cell-action a,
.main .table-action {
  transition: transform 200ms var(--motion-spring), background-color 200ms var(--motion-ease), box-shadow 200ms var(--motion-ease);
}

@media (hover: hover) and (pointer: fine) {
  .main .bento-row-action:hover,
  .main .cell-action a:hover,
  .main .table-action:hover {
    transform: translateX(3px);
    box-shadow: 0 5px 14px rgba(33, 112, 172, .12);
  }
}

/* Native dialogs and the mobile drawer use matching overlay and entrance motion. */
dialog::backdrop {
  background: rgba(12, 38, 58, .34);
  backdrop-filter: blur(3px);
}

dialog[open]::backdrop {
  animation: laundry-dialog-backdrop 260ms ease both;
}

#mobile-navigation[open] {
  animation: drawer-in 340ms var(--motion-spring) both;
}

#action-confirmation[open] {
  animation: modal-in 320ms var(--motion-spring) both;
}

.profile-menu[open] > .profile-popover {
  transform-origin: top right;
}

/* Fine hover for controls that are not large cards. */
.icon-button,
.profile-trigger,
.password-toggle,
.context-chip,
.remove-service {
  transition:
    transform 180ms var(--motion-spring),
    color 180ms var(--motion-ease),
    background-color 200ms var(--motion-ease),
    box-shadow 200ms var(--motion-ease);
}

@media (hover: hover) and (pointer: fine) {
  .icon-button:hover,
  .profile-trigger:hover,
  .context-chip:hover { transform: translateY(-1px); }

  .remove-service:hover { transform: translateX(2px); }
}

/* The document remains fully usable for people who request less motion. */
@media (prefers-reduced-motion: reduce) {
  html.motion-ready [data-motion-state="pending"],
  html.motion-ready [data-motion-state="visible"] {
    opacity: 1 !important;
    transform: none !important;
    filter: none !important;
    animation: none !important;
    will-change: auto !important;
  }

  html.js .app-body .workspace .topbar,
  html.js .app-body .sidebar.sidebar-desktop,
  html.js .app-body .workspace > .main,
  html.js .guest-body .auth-main,
  .feedback,
  .notice,
  .error-list,
  [role="alert"] {
    animation: none !important;
  }

  .card,
  .kpi-card,
  .bento-panel,
  .bento-stat,
  .order-preview,
  .studio-customer-card,
  .stock-card,
  .qris-panel,
  .shift-review,
  .studio-panel,
  .module-form-card,
  .filter-toolbar,
  .operation-intro,
  .composer-summary,
  .auth-card,
  .setup-note,
  .btn,
  .icon-button,
  .studio-primary-link,
  .studio-primary-link::after,
  .main table tbody tr > td,
  .main table tbody tr > th {
    transition: none !important;
    transform: none !important;
  }
}


/* Mobile Bento: keep statistic tiles equal, while hero and analytics span the card. */
@media (max-width: 560px) {
  .app-body .main .bento {
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
  }

  .app-body .main .bento > .bento-hero,
  .app-body .main .bento > .bento-panel,
  .app-body .main .bento > .bento-chart,
  .app-body .main .bento > .bento-attention {
    grid-column: 1 / -1 !important;
  }
}


/* ============================================================
   LAUNDRYKU — FULL PAGE MOTION COVERAGE
   Shared by dashboard, operational pages, reports, settings and guest flows.
   ============================================================ */

/* Progressive cross-document route transition (supported browsers only). */
@view-transition {
  navigation: auto;
}

::view-transition-group(root) {
  animation-duration: 420ms;
  animation-timing-function: var(--motion-spring);
}

::view-transition-old(root) {
  animation: laundry-view-old 190ms ease-out both;
}

::view-transition-new(root) {
  animation: laundry-view-new 420ms var(--motion-spring) both;
}

@keyframes laundry-view-old {
  to {
    opacity: 0;
    filter: blur(2px);
    transform: translate3d(0, 3px, 0) scale(.998);
  }
}

@keyframes laundry-view-new {
  from {
    opacity: 0;
    filter: blur(4px);
    transform: translate3d(0, 10px, 0) scale(.994);
  }
  to {
    opacity: 1;
    filter: blur(0);
    transform: translate3d(0, 0, 0) scale(1);
  }
}

/* Motion coverage for page families that do not use the generic .card class. */
.app-body .main .profile-panel,
.app-body .main .reconciliation-card,
.app-body .main .reconciliation-hero,
.app-body .main .payment-history,
.app-body .main .payment-form,
.app-body .main .order-timeline,
.app-body .main .studio-customer-panel,
.app-body .main .qris-settings-card,
.app-body .main .qris-preview-panel,
.app-body .main .qris-empty-state,
.app-body .main .empty-state,
.app-body .main .operation-pagination,
.guest-body .auth-flow li {
  transition:
    transform 300ms var(--motion-spring),
    box-shadow 320ms var(--motion-ease),
    border-color 240ms var(--motion-ease),
    background-color 240ms var(--motion-ease);
}

@media (hover: hover) and (pointer: fine) {
  .app-body .main .profile-panel:hover,
  .app-body .main .reconciliation-card:hover,
  .app-body .main .studio-customer-panel:hover,
  .app-body .main .qris-settings-card:hover,
  .app-body .main .qris-preview-panel:hover {
    transform: translate3d(0, -3px, 0);
    box-shadow: 0 16px 34px rgba(19, 68, 109, .10);
  }

  .app-body .main .qris-preview-image:hover {
    transform: scale(1.018);
  }

  .app-body .main .empty-state:hover .empty-state-icon {
    transform: translateY(-3px) rotate(-4deg);
  }

  .app-body .main .order-timeline > *:hover {
    transform: translateY(-2px);
  }
}

/* Accordion, profile popover and branch controls share one spring motion. */
.nav-group > .nav-group-links {
  transform-origin: top;
}

.nav-group[open] > .nav-group-links {
  animation: laundry-menu-reveal 260ms var(--motion-spring) both;
}

@keyframes laundry-menu-reveal {
  from { opacity: 0; transform: translate3d(0, -7px, 0) scaleY(.96); }
  to { opacity: 1; transform: translate3d(0, 0, 0) scaleY(1); }
}

.nav-group > .nav-group-title > .icon:last-child,
.profile-trigger > .icon:last-child,
.profile-popover-link > .icon:last-child,
.profile-menu details > summary > .icon:last-child {
  transition: transform 260ms var(--motion-spring), color 220ms var(--motion-ease);
}

.nav-group[open] > .nav-group-title > .icon:last-child,
.profile-menu[open] > .profile-trigger > .icon:last-child,
.profile-menu details[open] > summary > .icon:last-child {
  transform: rotate(180deg);
}

.profile-menu[open] > .profile-popover {
  animation: laundry-popover-in 280ms var(--motion-spring) both;
}

.profile-menu[open] details[open] .studio-location-form {
  animation: laundry-menu-reveal 240ms var(--motion-spring) both;
}

@keyframes laundry-popover-in {
  from { opacity: 0; transform: translate3d(0, -8px, 0) scale(.975); }
  to { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }
}

/* Form focus states feel responsive without shifting the form grid. */
.app-body .main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]):focus,
.app-body .main select:focus,
.app-body .main textarea:focus,
.guest-body input:focus,
.guest-body select:focus,
.guest-body textarea:focus {
  transform: translateY(-1px);
  box-shadow: 0 0 0 3px rgba(31, 126, 190, .13), 0 5px 14px rgba(31, 88, 135, .07);
}

.app-body .main input:not([type="checkbox"]):not([type="radio"]):not([type="hidden"]),
.app-body .main select,
.app-body .main textarea,
.guest-body input,
.guest-body select,
.guest-body textarea {
  transition:
    transform 180ms var(--motion-spring),
    border-color 200ms var(--motion-ease),
    box-shadow 220ms var(--motion-ease),
    background-color 220ms var(--motion-ease);
}

/* KPI, timeline and report grids get their own staggered entrance. */
.app-body .main .module-kpis > *,
.app-body .main .profile-panels > *,
.app-body .main .detail-grid > *,
.app-body .main .module-split > *,
.app-body .main .stock-grid > *,
.app-body .main .payment-grid > *,
.app-body .main .shift-balance-grid > *,
.app-body .main .order-timeline > * {
  transition:
    transform 260ms var(--motion-spring),
    box-shadow 280ms var(--motion-ease),
    border-color 220ms var(--motion-ease);
}

.app-body .main .module-kpis > :nth-child(2),
.app-body .main .profile-panels > :nth-child(2),
.app-body .main .detail-grid > :nth-child(2),
.app-body .main .module-split > :nth-child(2) {
  --motion-child-delay: 55ms;
}

.app-body .main .module-kpis > :nth-child(3),
.app-body .main .profile-panels > :nth-child(3),
.app-body .main .detail-grid > :nth-child(3) {
  --motion-child-delay: 110ms;
}

/* More expressive but short interaction states for all controls. */
.app-body .btn,
.guest-body .btn,
.app-body .icon-button,
.app-body .profile-trigger,
.app-body .pagination-page,
.app-body .context-chip,
.app-body .remove-service,
.app-body .bento-row-action,
.app-body .table-action {
  -webkit-tap-highlight-color: transparent;
  transform-origin: center;
  transition:
    transform 180ms var(--motion-spring),
    box-shadow 220ms var(--motion-ease),
    background-color 220ms var(--motion-ease),
    color 200ms var(--motion-ease),
    border-color 200ms var(--motion-ease);
}

.app-body .btn:active,
.guest-body .btn:active,
.app-body .icon-button:active,
.app-body .profile-trigger:active,
.app-body .pagination-page:active,
.app-body .context-chip:active,
.app-body .remove-service:active,
.app-body .bento-row-action:active,
.app-body .table-action:active {
  transform: translateY(1px) scale(.97);
  transition-duration: 90ms;
}

.app-body .btn:disabled,
.app-body .btn[aria-disabled="true"],
.app-body button:disabled {
  transform: none !important;
  filter: none !important;
  cursor: not-allowed;
}

/* Status/feedback/empty-state accents arrive once, not as endless loops. */
.app-body .main .empty-state-icon {
  animation: laundry-icon-arrive 560ms var(--motion-spring) both;
}

@keyframes laundry-icon-arrive {
  0% { opacity: 0; transform: translate3d(0, 8px, 0) scale(.82) rotate(-8deg); }
  70% { opacity: 1; transform: translate3d(0, -2px, 0) scale(1.04) rotate(2deg); }
  100% { opacity: 1; transform: translate3d(0, 0, 0) scale(1) rotate(0); }
}

.app-body .main .status-badge {
  transition: transform 200ms var(--motion-spring), box-shadow 200ms var(--motion-ease);
}

@media (hover: hover) and (pointer: fine) {
  .app-body .main .status-badge:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(18, 62, 101, .09);
  }
}

/* Keep motion useful on small screens: no large parallax or hover-only movement. */
@media (max-width: 640px) {
  .app-body .main .profile-panel:hover,
  .app-body .main .reconciliation-card:hover,
  .app-body .main .studio-customer-panel:hover,
  .app-body .main .qris-settings-card:hover,
  .app-body .main .qris-preview-panel:hover {
    transform: none;
  }

  .app-body .main .btn:active,
  .guest-body .btn:active {
    transform: scale(.985);
  }
}

/* Reduced-motion is a first-class mode, including the new route transition. */
@media (prefers-reduced-motion: reduce) {
  ::view-transition-old(root),
  ::view-transition-new(root),
  ::view-transition-group(root) {
    animation: none !important;
  }

  .app-body .main .profile-panel,
  .app-body .main .reconciliation-card,
  .app-body .main .reconciliation-hero,
  .app-body .main .payment-history,
  .app-body .main .payment-form,
  .app-body .main .order-timeline,
  .app-body .main .studio-customer-panel,
  .app-body .main .qris-settings-card,
  .app-body .main .qris-preview-panel,
  .app-body .main .qris-empty-state,
  .app-body .main .empty-state,
  .app-body .main .operation-pagination,
  .app-body .main input,
  .app-body .main select,
  .app-body .main textarea,
  .guest-body input,
  .guest-body select,
  .guest-body textarea,
  .app-body .main .empty-state-icon {
    animation: none !important;
    transition: none !important;
    transform: none !important;
  }
}

</style>