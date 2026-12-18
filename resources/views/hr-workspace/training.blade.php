@if($manage)
<details class="hr-box">
    <summary>Catat pelatihan atau sertifikat</summary>
    <form method="POST" action="{{ route('hr-workspace.training') }}" class="hr-form">
        @include('hr-workspace.training-form')
    </form>
</details>
@endif
<div class="hr-list">
@forelse($data['trainings'] as $training)
    <article class="hr-box">
        <h3>{{ $training->title }}</h3>
        <p>{{ $training->employee?->full_name }} · {{ $training->provider ?? '—' }}</p>
        <p>Selesai {{ \App\Support\Format::date($training->completed_date) }} · Berlaku sampai {{ \App\Support\Format::date($training->expires_on) }}</p>
        @if($training->certificate_number)<p>Nomor sertifikat · {{ $training->certificate_number }}</p>@endif
        @if($manage)
            <details><summary>Ubah catatan</summary>
                <form method="POST" action="{{ route('hr-workspace.training-update', $training) }}" class="hr-form">
                    @include('hr-workspace.training-form', ['training' => $training])
                </form>
            </details>
        @endif
    </article>
@empty
    <p class="hr-box">Belum ada pelatihan.</p>
@endforelse
{{ $data['trainings']->links() }}
</div>
