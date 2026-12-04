@extends('layouts.app')
@section('title','Riwayat Aktivitas')
@section('content')
<div class="module-stack">


<section class="card"><x-ui.section-header title="Riwayat aktivitas" description="Catatan tindakan penting yang dilakukan pengguna di aplikasi ini."/>
@if($logs->isEmpty())<x-ui.empty-state title="Belum ada aktivitas." description="Tindakan penting akan muncul setelah dilakukan oleh pengguna." icon="clock"/>
@else
<x-ui.data-table label="Riwayat aktivitas sistem"><thead><tr><th scope="col">Waktu & pengguna</th><th scope="col">Aktivitas</th><th scope="col">Keterangan</th><th scope="col">Rincian</th></tr></thead><tbody>
@foreach($logs as $log)<tr><td>{{ \App\Support\ActivityDescription::time($log->created_at) }}<span class="cell-subtext">{{ $log->user?->name??'Pengguna tidak tersedia' }}</span></td><th scope="row">{{ \App\Support\ActivityDescription::title($log->action) }}<span class="cell-subtext">{{ \App\Support\ActivityDescription::subjectLabel($log->subject_type) }}</span></th><td>{{ \App\Support\ActivityDescription::summary($log->details) }}</td><td>@php($fields=\App\Support\ActivityDescription::fields($log->details,$log->action))@if($fields)<details class="module-details"><summary>Lihat rincian<span class="sr-only"> aktivitas #{{ $log->id }}</span></summary><dl class="identity-list">@foreach($fields as [$label,$value])<div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>@endforeach</dl></details>@else<span class="cell-subtext">Tidak ada</span>@endif</td></tr>@endforeach
</tbody></x-ui.data-table>
@endif
{{ $logs->links('components.ui.pagination') }}
</section></div>
@endsection
