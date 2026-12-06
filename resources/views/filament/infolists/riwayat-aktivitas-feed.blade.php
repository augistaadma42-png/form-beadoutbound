@php
    $record = $getRecord();
    $aktivitasList = $record
        ? $record->riwayatAktivitas()->orderByDesc('created_at')->orderByDesc('id')->get()
        : collect();
@endphp

@if ($aktivitasList->isEmpty())
    <div class="bead-feed-empty bead-feed-empty--compact">
        <div class="bead-feed-empty-icon">
            <x-filament::icon icon="heroicon-o-clock" />
        </div>
        <p class="bead-feed-empty-text" style="margin: 0;">
            Belum ada riwayat aktivitas untuk permintaan ini.
        </p>
    </div>
@else
    <div class="bead-feed-timeline-scroll">
        @foreach ($aktivitasList as $aktivitas)
            @include('filament.components.activity-feed-item', [
                'aktivitas' => $aktivitas,
                'showDetailLink' => false,
            ])
        @endforeach
    </div>
@endif
