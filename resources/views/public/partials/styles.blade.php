{{-- resources/views/public/partials/styles.blade.php
     Di-include via @include('public.partials.styles') di tiap halaman public.
     Sengaja pakai <style> inline (bukan <link> ke file CSS terpisah) supaya
     dijamin ke-render walau public/css belum di-setup / ke-cache. --}}
<style>
:root {
    --nk-primary: #4f46e5;
    --nk-primary-dark: #4338ca;
    --nk-primary-light: #eef2ff;
    --nk-bg: #f7f7fb;
    --nk-surface: #ffffff;
    --nk-border: #e5e7eb;
    --nk-text: #111827;
    --nk-text-muted: #6b7280;
    --nk-star: #f59e0b;
    --nk-radius: 16px;
}

.nk-shell {
    max-width: 1080px;
    margin: 0 auto;
    padding: 24px 16px 48px;
}

.nk-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 22px;
    flex-wrap: wrap;
}

.nk-header h1 {
    font-size: 22px;
    font-weight: 700;
    color: var(--nk-text);
    margin: 0 0 4px;
}

.nk-header p {
    margin: 0;
    color: var(--nk-text-muted);
    font-size: 14px;
}

.nk-breadcrumb {
    font-size: 13px;
    color: var(--nk-text-muted);
    margin-bottom: 12px;
}

.nk-breadcrumb a {
    color: var(--nk-text-muted);
    text-decoration: none;
}

.nk-breadcrumb a:hover {
    color: var(--nk-primary);
}

/* ---------- Filter bar ---------- */
.nk-filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    background: var(--nk-surface);
    border: 1px solid var(--nk-border);
    border-radius: var(--nk-radius);
    padding: 14px;
    margin-bottom: 22px;
}

.nk-filter-bar input[type="text"],
.nk-filter-bar input[type="search"],
.nk-filter-bar select {
    border: 1px solid var(--nk-border);
    border-radius: 10px;
    padding: 9px 12px;
    font-size: 14px;
    color: var(--nk-text);
    background: var(--nk-bg);
    outline: none;
    min-width: 160px;
}

.nk-filter-bar input:focus,
.nk-filter-bar select:focus {
    border-color: var(--nk-primary);
    background: var(--nk-surface);
}

.nk-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: none;
    border-radius: 10px;
    padding: 9px 16px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: background .15s ease, opacity .15s ease;
}

.nk-btn-primary {
    background: var(--nk-primary);
    color: #fff;
}

.nk-btn-primary:hover {
    background: var(--nk-primary-dark);
}

.nk-btn-outline {
    background: var(--nk-surface);
    color: var(--nk-primary);
    border: 1px solid var(--nk-primary);
}

.nk-btn-outline:hover {
    background: var(--nk-primary-light);
}

.nk-btn[disabled] {
    opacity: .6;
    cursor: not-allowed;
}

/* ---------- Grid & cards ---------- */
.nk-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 16px;
}

.nk-card {
    background: var(--nk-surface);
    border: 1px solid var(--nk-border);
    border-radius: var(--nk-radius);
    padding: 18px;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    gap: 10px;
    transition: box-shadow .15s ease, transform .15s ease;
}

.nk-card:hover {
    box-shadow: 0 6px 18px rgba(16, 24, 40, .08);
    transform: translateY(-2px);
}

.nk-card-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    background: var(--nk-primary-light);
    color: var(--nk-primary);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 18px;
}

.nk-card-title {
    font-size: 15.5px;
    font-weight: 700;
    color: var(--nk-text);
}

.nk-card-sub {
    font-size: 13px;
    color: var(--nk-text-muted);
}

.nk-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    font-weight: 600;
    color: var(--nk-primary);
    background: var(--nk-primary-light);
    padding: 3px 10px;
    border-radius: 999px;
    width: fit-content;
}

.nk-badge-muted {
    color: var(--nk-text-muted);
    background: var(--nk-bg);
}

/* ---------- Tukang card ---------- */
.nk-tukang-card {
    background: var(--nk-surface);
    border: 1px solid var(--nk-border);
    border-radius: var(--nk-radius);
    padding: 16px;
    display: flex;
    gap: 14px;
    align-items: flex-start;
    text-decoration: none;
    color: inherit;
    transition: box-shadow .15s ease, transform .15s ease;
}

.nk-tukang-card:hover {
    box-shadow: 0 6px 18px rgba(16, 24, 40, .08);
    transform: translateY(-2px);
}

.nk-avatar {
    width: 56px;
    height: 56px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--nk-primary), #818cf8);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 20px;
    flex-shrink: 0;
    object-fit: cover;
}

.nk-avatar-sm {
    width: 38px;
    height: 38px;
    font-size: 14px;
}

.nk-tukang-body {
    flex: 1;
    min-width: 0;
}

.nk-tukang-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.nk-tukang-name {
    font-weight: 700;
    font-size: 15.5px;
    color: var(--nk-text);
    display: flex;
    align-items: center;
    gap: 6px;
}

.nk-verified {
    color: #10b981;
}

.nk-rating {
    display: flex;
    align-items: center;
    gap: 4px;
    color: var(--nk-star);
    font-weight: 700;
    font-size: 13.5px;
}

.nk-meta-row {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 6px;
    font-size: 12.5px;
    color: var(--nk-text-muted);
}

.nk-meta-row span {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.nk-price {
    font-weight: 700;
    color: var(--nk-primary);
    font-size: 14px;
}

.nk-online-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    background: #10b981;
    display: inline-block;
    flex-shrink: 0;
}

/* ---------- Detail page ---------- */
.nk-detail-hero {
    background: var(--nk-surface);
    border: 1px solid var(--nk-border);
    border-radius: var(--nk-radius);
    padding: 24px;
    display: flex;
    gap: 18px;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
}

.nk-section-title {
    font-size: 17px;
    font-weight: 700;
    color: var(--nk-text);
    margin: 28px 0 14px;
}

.nk-review-item {
    background: var(--nk-surface);
    border: 1px solid var(--nk-border);
    border-radius: 14px;
    padding: 14px 16px;
    margin-bottom: 10px;
}

.nk-review-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    margin-bottom: 6px;
}

.nk-review-name {
    font-weight: 600;
    font-size: 13.5px;
    color: var(--nk-text);
}

.nk-review-date {
    font-size: 12px;
    color: var(--nk-text-muted);
}

.nk-review-text {
    font-size: 13.5px;
    color: var(--nk-text);
    line-height: 1.5;
}

.nk-rating-bar-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: var(--nk-text-muted);
    margin-bottom: 6px;
}

.nk-rating-bar-track {
    flex: 1;
    height: 8px;
    background: var(--nk-bg);
    border-radius: 999px;
    overflow: hidden;
}

.nk-rating-bar-fill {
    height: 100%;
    background: var(--nk-star);
    border-radius: 999px;
}

.nk-empty {
    text-align: center;
    padding: 56px 20px;
    color: var(--nk-text-muted);
    background: var(--nk-surface);
    border: 1px solid var(--nk-border);
    border-radius: var(--nk-radius);
}

.nk-empty h3 {
    color: var(--nk-text);
    margin: 0 0 6px;
    font-size: 16.5px;
}

.nk-pagination-wrap {
    margin-top: 22px;
    display: flex;
    justify-content: center;
}

@media (max-width: 560px) {
    .nk-grid {
        grid-template-columns: 1fr 1fr;
    }

    .nk-tukang-card {
        flex-direction: column;
    }
}
</style>
