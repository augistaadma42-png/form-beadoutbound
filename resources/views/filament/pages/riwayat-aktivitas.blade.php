<x-filament-panels::page>
    @php
        $aktivitasList = $this->aktivitasList;
    @endphp

    <div class="bead-feed-card">
        <div class="bead-feed-header">
            <div>
                <h2 class="bead-feed-title">
                    Feed Aktivitas Terbaru
                </h2>
                <p class="bead-feed-subtitle">
                    Memantau permintaan masuk, pembaruan data, perubahan status, dan penghapusan data secara otomatis.
                </p>
            </div>

            <span class="bead-feed-count">
                Total {{ number_format($aktivitasList->total(), 0, ',', '.') }} aktivitas
            </span>
        </div>

        <div class="bead-feed-body">
            @if ($aktivitasList->isEmpty())
                <div class="bead-feed-empty">
                    <div class="bead-feed-empty-icon">
                        <x-filament::icon icon="heroicon-o-bell" />
                    </div>
                    <h3 class="bead-feed-empty-title">
                        Belum ada riwayat aktivitas
                    </h3>
                    <p class="bead-feed-empty-text">
                        Aktivitas permintaan baru, pembaruan data, perubahan status, dan penghapusan akan tercatat otomatis di sini.
                    </p>
                </div>
            @else
                <div class="bead-feed-list">
                    @foreach ($aktivitasList as $aktivitas)
                        @include('filament.components.activity-feed-item', [
                            'aktivitas' => $aktivitas,
                            'showDetailLink' => true,
                        ])
                    @endforeach
                </div>

                @if ($aktivitasList->hasPages())
                    <div class="bead-feed-pagination">
                        {{ $aktivitasList->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-filament-panels::page>
