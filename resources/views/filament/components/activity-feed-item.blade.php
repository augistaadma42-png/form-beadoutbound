@props([
    'aktivitas',
    'showDetailLink' => true,
])

@php
    $tipe = $aktivitas->tipe;
    $icon = $tipe?->getIcon() ?? 'heroicon-o-bell';
    $badgeLabel = $tipe?->getBadgeLabel() ?? 'Aktivitas';

    $colorVariant = match ($tipe?->value) {
        'permintaan_baru' => 'blue',
        'data_diperbarui' => 'amber',
        'status_diperbarui' => 'green',
        'permintaan_dihapus' => 'red',
        default => 'blue',
    };
@endphp

<article class="bead-feed-item">
    <div class="bead-feed-icon bead-feed-icon--{{ $colorVariant }}">
        <x-filament::icon :icon="$icon" />
    </div>

    <div class="bead-feed-content">
        <div class="bead-feed-item-top">
            <div class="bead-feed-item-title-wrap">
                <h3 class="bead-feed-item-title">
                    {{ $aktivitas->judul }}
                </h3>
                <span class="bead-feed-badge bead-feed-badge--{{ $colorVariant }}">
                    {{ $badgeLabel }}
                </span>
            </div>

            <time class="bead-feed-time">
                {{ $aktivitas->waktu_formatted }}
            </time>
        </div>

        <p class="bead-feed-item-desc">
            {{ $aktivitas->keterangan }}
        </p>

        <div class="bead-feed-meta">
            <span>Nama: <strong>{{ $aktivitas->nama_pemohon }}</strong></span>
            <span class="bead-feed-meta-dot">&bull;</span>
            <span>Perusahaan: <strong>{{ $aktivitas->perusahaan }}</strong></span>

            @if (filled($aktivitas->admin_name))
                <span class="bead-feed-meta-dot">&bull;</span>
                <span>Admin: <strong>{{ $aktivitas->admin_name }}</strong></span>
            @endif

            @if ($showDetailLink && filled($aktivitas->permintaan_outbound_id))
                <span class="bead-feed-meta-dot">&bull;</span>
                <a
                    href="{{ \App\Filament\Resources\PermintaanOutbounds\PermintaanOutboundResource::getUrl('view', ['record' => $aktivitas->permintaan_outbound_id]) }}"
                    class="bead-feed-link"
                >
                    Lihat Permintaan &rarr;
                </a>
            @endif
        </div>
    </div>
</article>
