@if($manage)
<details class="hr-box">
    <summary>Buat survei kepuasan</summary>
    <form method="POST" action="{{ route('hr-workspace.survey') }}" class="hr-form">
        @csrf
        <label class="hr-field">Judul survei <input name="title" maxlength="180" required></label>
        <label class="hr-field">Petunjuk <textarea name="description" maxlength="2000"></textarea></label>
        <label class="hr-field">Batas jawaban <input type="date" name="closes_on" required></label>
        <button>Terbitkan survei</button>
    </form>
</details>
@endif
<div class="hr-list">
@forelse($data['surveys'] as $survey)
    @php($open = $survey->closes_on->toDateString() >= now('Asia/Jakarta')->toDateString())
    <article class="hr-box">
        <h3>{{ $survey->title }}</h3>
        <p>{{ $open ? 'Terbuka' : 'Ditutup' }} · Batas {{ \App\Support\Format::date($survey->closes_on) }}</p>
        @if($survey->description)<p>{{ $survey->description }}</p>@endif
        @if($manage)
            <p>{{ $survey->responses_count }} jawaban
                @if($survey->responses_count >= 3) · Rata-rata {{ number_format($survey->responses_avg_rating, 1, ',', '.') }}/5
                @else · Ringkasan nilai muncul setelah minimal 3 jawaban @endif
            </p>
        @endif
        @if($data['responded']->contains($survey->id))
            <p>Jawaban Anda sudah tersimpan.</p>
        @elseif($open)
            <form method="POST" action="{{ route('hr-workspace.respond', $survey) }}" class="hr-inline">
                @csrf
                <label>Kepuasan 1–5
                    <select name="rating" required><option value="">Pilih nilai</option>
                        @foreach(range(1, 5) as $rating)<option value="{{ $rating }}">{{ $rating }}</option>@endforeach
                    </select>
                </label>
                <button>Kirim jawaban</button>
            </form>
        @endif
    </article>
@empty
    <p class="hr-box">Belum ada survei.</p>
@endforelse
{{ $data['surveys']->links() }}
</div>
