<form method="GET" class="hr-inline hr-box">
    <input type="hidden" name="tab" value="analytics">
    <label>Tahun <input type="number" name="year" min="2000" max="2100" value="{{ $data['year'] }}" required></label>
    <button>Tampilkan</button>
</form>
<section class="hr-box">
    <h3>Pegawai masuk dan keluar · {{ $data['year'] }}</h3>
    <p>Berdasarkan tanggal masuk dan tanggal berakhir yang tercatat pada profil pegawai.</p>
    <div class="hr-table-wrap"><table class="hr-table"><thead><tr><th>Bulan</th><th>Masuk</th><th>Keluar</th></tr></thead>
        <tbody>
        @foreach($data['months'] as $month)
            <tr><td>{{ \Illuminate\Support\Carbon::create(2000, $month['month'], 1)->locale('id')->translatedFormat('F') }}</td>
                <td>{{ $month['hires'] }}</td><td>{{ $month['exits'] }}</td></tr>
        @endforeach
        </tbody>
    </table></div>
</section>
<section class="hr-box">
    <h3>Kehadiran per unit · {{ $data['year'] }}</h3>
    <p>Jumlah pegawai aktif saat ini dan catatan tidak hadir pada tahun terpilih.</p>
    <div class="hr-table-wrap"><table class="hr-table"><thead><tr><th>Unit</th><th>Aktif</th><th>Catatan tidak hadir</th></tr></thead>
        <tbody>
        @forelse($data['unitCounts'] as $id => $count)
            <tr><td>{{ $data['unitNames'][$id] ?? 'Tanpa unit' }}</td><td>{{ $count }}</td><td>{{ $data['absences'][$id] ?? 0 }}</td></tr>
        @empty
            <tr><td colspan="3">Belum ada data unit.</td></tr>
        @endforelse
        </tbody>
    </table></div>
</section>
