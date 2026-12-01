@extends('layout')
@section('title','AI Diagnostic Center')
@section('content')
<div class="page-head"><div><span class="eyebrow">TECHCARE V2.0 / ADMIN CONSOLE</span><h1>AI Diagnostic Center</h1><p>Pemeriksaan laptop terpusat · Akses admin saja</p></div></div>
@include('admin.nav')
<section class="stats" aria-label="Statistik diagnosis">
    @foreach($stats as $label => $value)
    <div class="panel stat"><span>{{ $label }}</span><strong>{{ $value }}</strong></div>
    @endforeach
</section>
<section class="panel section">
    <div class="section-head"><div><span class="eyebrow">SECURE INTAKE</span><h2>Kode pemeriksaan</h2><p>Buat kode untuk satu pemeriksaan yang telah disetujui pelanggan. Berlaku 30 menit.</p></div>
        <form action="{{ route('admin.diagnostics.codes') }}" method="POST">@csrf<button class="btn">+ Buat kode pemeriksaan</button></form>
    </div>
    @if(session('diagnostic_token'))
    <div class="notice success"><strong>Kode baru — salin sekarang. Jangan publikasikan.</strong>
        <label>Kode sekali pakai<input type="text" readonly value="{{ session('diagnostic_token') }}" autocomplete="off" spellcheck="false" onclick="this.select()"></label>
        <small>Gunakan hanya pada pemeriksaan yang diizinkan pelanggan. Kode tidak membuka laporan.</small>
    </div>
    @endif
    <p>Pengiriman memerlukan persetujuan dan kode yang valid. Hasil yang masuk adalah laporan awal, bukan diagnosis kerusakan yang pasti.</p>
</section>
<section class="panel section table-scroll">
    <div class="section-head"><div><h2>Hasil diagnostik masuk</h2><p>Periksa laporan dan berikan catatan teknisi.</p></div>
        <form class="actions" method="GET" action="{{ route('admin.diagnostics.index') }}"><label>Status<select name="status"><option value="">Semua status</option>@foreach($statuses as $key=>$label)<option value="{{ $key }}" @selected(request('status')===$key)>{{ $label }}</option>@endforeach</select></label><button class="btn outline small">Filter</button></form>
    </div>
    <table><thead><tr><th>Kode laporan</th><th>Perangkat</th><th>RAM</th><th>Storage</th><th>Status</th><th>Diterima</th><th>Aksi</th></tr></thead><tbody>
    @forelse($diagnostics as $d)
        <tr><td><small>{{ $d->diagnostic_code }}</small></td><td>{{ $d->report['device_model'] ?? $d->report['os'] }}</td><td>{{ $d->report['ram_percent'] }}%</td><td>{{ $d->report['storage_percent'] }}%</td><td><span class="status {{ ['pending'=>'pending','reviewing'=>'in_progress','reviewed'=>'completed'][$d->status] ?? '' }}">{{ $statuses[$d->status] ?? $d->status }}</span></td><td>{{ $d->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td><td><a class="btn small outline" href="{{ route('admin.diagnostics.show',$d) }}">Detail</a></td></tr>
    @empty
        <tr><td colspan="7" class="empty">Belum ada laporan sesuai filter. Buat kode dan kirim laporan uji untuk memulai.</td></tr>
    @endforelse
    </tbody></table>
    @include('pagination',['pager'=>$diagnostics])
</section>
@endsection
