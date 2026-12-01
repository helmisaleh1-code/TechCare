@extends('layout')
@section('title','Detail diagnosis')
@section('content')
<div class="page-head"><div><span class="eyebrow">PRIVATE DIAGNOSTIC REPORT</span><h1>Detail pemeriksaan</h1><p>Kode: {{ $diagnostic->diagnostic_code }}</p></div><a class="btn outline" href="{{ route('admin.diagnostics.index') }}">← Kembali</a></div>
@include('admin.nav')
@php($data = $diagnostic->report)
<section class="stats">
    @foreach(['cpu_percent'=>'CPU usage','ram_percent'=>'RAM usage','storage_percent'=>'Storage used','battery_percent'=>'Battery charge'] as $field=>$label)
    <div class="panel stat"><span>{{ $label }}</span><strong>{{ isset($data[$field]) ? $data[$field].'%' : 'N/A' }}</strong></div>
    @endforeach
</section>
<div class="two-col section">
    <div class="stack">
        <section class="panel table-scroll"><h2>Informasi perangkat</h2><table><tbody>
            @foreach(['device_model'=>'Model laptop','os'=>'Sistem operasi','architecture'=>'Arsitektur','processor'=>'Processor','logical_cores'=>'Logical cores','bios_version'=>'Versi BIOS','ram_total_gib'=>'RAM (GiB)','storage_total_gib'=>'Storage (GiB)'] as $field=>$label)
            <tr><th scope="row">{{ $label }}</th><td>{{ $data[$field] ?? 'Tidak tersedia' }}</td></tr>
            @endforeach
            <tr><th scope="row">Charger terhubung</th><td>{{ isset($data['battery_plugged']) ? ($data['battery_plugged'] ? 'Ya' : 'Tidak') : 'Tidak tersedia' }}</td></tr>
            <tr><th scope="row">Persetujuan dicatat server</th><td>{{ $diagnostic->consented_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</td></tr>
        </tbody></table></section>
        <section class="panel"><h2>Keluhan pengguna</h2><div style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $data['complaint'] ?? 'Tidak disertakan' }}</div></section>
        <section class="panel"><span class="eyebrow">ANALISIS AWAL</span><h2>Hasil analisis</h2><p>Mode yang dilaporkan aplikasi: {{ ['ai'=>'AI lokal','manual'=>'Manual / aturan / data uji','unavailable'=>'Tidak tersedia'][$data['analysis_mode']] ?? 'Tidak tersedia' }}</p><div style="white-space:pre-wrap;overflow-wrap:anywhere">{{ $data['ai_analysis'] ?? 'Belum ada analisis.' }}</div><div class="notice" style="margin-top:16px">Data berasal dari perangkat pengirim dan belum diverifikasi teknisi. Penggunaan CPU/RAM, ruang penyimpanan, dan persentase daya tidak membuktikan kerusakan fisik.</div></section>
    </div>
    <div class="stack">
        <section class="panel"><h2>Review teknisi</h2><form class="stack" method="POST" action="{{ route('admin.diagnostics.update',$diagnostic) }}">@csrf @method('PATCH')
            <label>Status<select name="status">@foreach($statuses as $key=>$label)<option value="{{ $key }}" @selected(old('status',$diagnostic->status)===$key)>{{ $label }}</option>@endforeach</select></label>
            <label>Catatan dan rekomendasi<textarea name="technician_note" rows="8" maxlength="3000">{{ old('technician_note',$diagnostic->technician_note) }}</textarea></label>
            <button class="btn">Simpan hasil review</button>
        </form></section>
        <section class="panel"><h3>Hapus laporan</h3><p>Gunakan jika laporan tidak lagi diperlukan atau pelanggan meminta penghapusan.</p><form method="POST" action="{{ route('admin.diagnostics.destroy',$diagnostic) }}" onsubmit="return confirm('Hapus laporan ini secara permanen?')">@csrf @method('DELETE')<button class="btn outline">Hapus laporan</button></form></section>
    </div>
</div>
@endsection
