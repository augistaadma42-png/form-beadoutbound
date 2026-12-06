<style>
    /* BeAD Outbound — Navy Blue, Blue & White Identity */
    body.fi-body {
        background-color: #f4f7fb !important;
    }

    .fi-sidebar {
        background-color: #4A90C8 !important;
        border-inline-end: 1px solid rgba(255, 255, 255, 0.1) !important;
    }

    .fi-sidebar-header {
        background-color: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        min-height: 4rem;
    }

    .fi-sidebar-nav-groups {
        padding-top: 0.75rem;
    }

    .fi-sidebar-item-btn {
        border-radius: 0.625rem !important;
        transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease !important;
    }

    /* Inactive Sidebar Items: High-contrast light text & icons on dark navy background */
    .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn {
        background-color: transparent !important;
        color: #f1f5f9 !important;
    }

    .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn .fi-sidebar-item-label {
        color: #f1f5f9 !important;
        font-weight: 500;
    }

    .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn .fi-sidebar-item-icon {
        color: #bfdbfe !important;
    }

    .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn:hover,
    .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn:focus-visible {
        background-color: rgba(255, 255, 255, 0.14) !important;
        color: #ffffff !important;
    }

    .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
    .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn:focus-visible .fi-sidebar-item-label,
    .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn:hover .fi-sidebar-item-icon,
    .fi-sidebar-item:not(.fi-active) > .fi-sidebar-item-btn:focus-visible .fi-sidebar-item-icon {
        color: #ffffff !important;
    }

    /* Active Sidebar Item: Crisp white background with navy blue text & icon */
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background-color: #ffffff !important;
        color: #12376e !important;
        box-shadow: 0 2px 8px rgba(8, 22, 48, 0.22) !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn:hover,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn:focus-visible {
        background-color: #eff6ff !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-icon {
        color: #12376e !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn .fi-sidebar-item-label {
        font-weight: 600;
    }

    .fi-sidebar-group-label {
        color: #bfdbfe !important;
        letter-spacing: 0.04em;
    }

    .fi-topbar {
        background-color: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        box-shadow: 0 1px 2px rgba(15, 45, 92, 0.04) !important;
    }

    .fi-section,
    .fi-ta-ctn,
    .fi-wi-stats-overview-stat {
        border-radius: 0.875rem !important;
        border-color: #e2e8f0 !important;
        box-shadow: 0 1px 3px rgba(15, 45, 92, 0.05) !important;
    }

    .fi-simple-main {
        border-top: 4px solid #12376e !important;
        border-radius: 1rem !important;
    }

    /* ===== Riwayat Aktivitas — Notification Activity Feed ===== */
    .bead-feed-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        box-shadow: 0 1px 3px rgba(15, 45, 92, 0.06);
        overflow: hidden;
    }

    .bead-feed-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #e2e8f0;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    }

    .bead-feed-title {
        margin: 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: #12376e;
        line-height: 1.35;
    }

    .bead-feed-subtitle {
        margin: 0.25rem 0 0;
        font-size: 0.875rem;
        color: #64748b;
        line-height: 1.45;
    }

    .bead-feed-count {
        display: inline-flex;
        align-items: center;
        padding: 0.3125rem 0.875rem;
        border-radius: 9999px;
        background-color: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #12376e;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .bead-feed-body {
        padding: 1.25rem 1.5rem;
    }

    .bead-feed-list {
        display: flex;
        flex-direction: column;
        gap: 0.875rem;
    }

    .bead-feed-timeline-scroll {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        max-height: 23rem;
        overflow-y: auto;
        padding-right: 0.25rem;
    }

    .bead-feed-item {
        display: flex;
        align-items: flex-start;
        gap: 0.875rem;
        padding: 1rem 1.125rem;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.875rem;
        box-shadow: 0 1px 2px rgba(15, 45, 92, 0.04);
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    .bead-feed-item:hover {
        border-color: #bfdbfe;
        background-color: #f8fbff;
        box-shadow: 0 4px 12px rgba(18, 55, 110, 0.07);
    }

    .bead-feed-icon {
        width: 2.625rem;
        height: 2.625rem;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .bead-feed-icon svg {
        width: 1.25rem;
        height: 1.25rem;
    }

    .bead-feed-icon--blue {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }

    .bead-feed-icon--amber {
        background-color: #fff7ed;
        color: #d97706;
        border: 1px solid #fed7aa;
    }

    .bead-feed-icon--green {
        background-color: #ecfdf5;
        color: #059669;
        border: 1px solid #a7f3d0;
    }

    .bead-feed-icon--red {
        background-color: #fff1f2;
        color: #e11d48;
        border: 1px solid #fecdd3;
    }

    .bead-feed-content {
        min-width: 0;
        flex: 1;
    }

    .bead-feed-item-top {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.375rem 0.75rem;
    }

    .bead-feed-item-title-wrap {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.5rem;
    }

    .bead-feed-item-title {
        margin: 0;
        font-size: 0.9375rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.35;
    }

    .bead-feed-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.125rem 0.625rem;
        border-radius: 9999px;
        font-size: 0.7rem;
        font-weight: 600;
        line-height: 1.4;
    }

    .bead-feed-badge--blue {
        background-color: #dbeafe;
        color: #1e40af;
    }

    .bead-feed-badge--amber {
        background-color: #ffedd5;
        color: #9a3412;
    }

    .bead-feed-badge--green {
        background-color: #d1fae5;
        color: #065f46;
    }

    .bead-feed-badge--red {
        background-color: #ffe4e6;
        color: #9f1239;
    }

    .bead-feed-time {
        font-size: 0.75rem;
        font-weight: 500;
        color: #64748b;
        white-space: nowrap;
    }

    .bead-feed-item-desc {
        margin: 0.375rem 0 0;
        font-size: 0.85rem;
        line-height: 1.55;
        color: #475569;
    }

    .bead-feed-meta {
        margin-top: 0.625rem;
        padding-top: 0.5rem;
        border-top: 1px dashed #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.375rem 0.625rem;
        font-size: 0.75rem;
        color: #64748b;
    }

    .bead-feed-meta strong {
        font-weight: 600;
        color: #334155;
    }

    .bead-feed-meta-dot {
        color: #cbd5e1;
    }

    .bead-feed-link {
        color: #12376e;
        font-weight: 600;
        text-decoration: none;
    }

    .bead-feed-link:hover {
        color: #1d4ed8;
        text-decoration: underline;
    }

    .bead-feed-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2.5rem 1.5rem;
        border-radius: 0.875rem;
        border: 1px dashed #cbd5e1;
        background-color: #f8fafc;
    }

    .bead-feed-empty--compact {
        flex-direction: row;
        text-align: left;
        justify-content: flex-start;
        gap: 0.75rem;
        padding: 1rem 1.125rem;
    }

    .bead-feed-empty-icon {
        width: 2.75rem;
        height: 2.75rem;
        border-radius: 9999px;
        background-color: #eff6ff;
        color: #12376e;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .bead-feed-empty-icon svg {
        width: 1.375rem;
        height: 1.375rem;
    }

    .bead-feed-empty-title {
        margin: 0.75rem 0 0;
        font-size: 0.9375rem;
        font-weight: 600;
        color: #0f172a;
    }

    .bead-feed-empty-text {
        margin: 0.25rem 0 0;
        font-size: 0.85rem;
        color: #64748b;
        max-width: 26rem;
    }

    .bead-feed-pagination {
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid #e2e8f0;
    }

    @media (max-width: 640px) {
        .bead-feed-header,
        .bead-feed-body {
            padding: 1rem;
        }

        .bead-feed-item {
            padding: 0.875rem;
            gap: 0.75rem;
        }

        .bead-feed-icon {
            width: 2.25rem;
            height: 2.25rem;
        }
    }
</style>
