<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<style>
body{font-family:DejaVu Sans,sans-serif;color:#17392a;font-size:10px}
h1{font-size:18px}table{width:100%;border-collapse:collapse}
th,td{border:1px solid #ccd9cf;padding:6px;text-align:left}
th{background:#e5f0e8}thead{display:table-header-group}tr{page-break-inside:avoid}
</style></head><body>
<h1>{{ $title }}</h1>
<p>PIS HRIS · Pesantren Imam Syafi'i</p>
<table><thead><tr>@foreach($headings as $heading)<th>{{ $heading }}</th>@endforeach</tr></thead>
<tbody>@forelse($rows as $row)<tr>@foreach($row as $index => $cell)<td>{{ in_array($index, $currencyColumns ?? [], true) && is_numeric($cell) ? 'Rp '.number_format((float) $cell, 0, ',', '.') : ($cell ?? '—') }}</td>@endforeach</tr>
@empty<tr><td colspan="{{ count($headings) }}">Belum ada data.</td></tr>@endforelse</tbody></table>
</body></html>
