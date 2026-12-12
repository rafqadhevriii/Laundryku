@props(['action','start','end','branch','branches'])
<section class="card report-filter-panel"><x-ui.section-header class="report-filter-heading" title="Periode & cakupan laporan" description="Atur rentang tanggal dan lokasi untuk memperbarui rincian laporan."/>
<form method="GET" action="{{ $action }}" class="report-filter-form">
<x-ui.form-control name="start" label="Dari tanggal" type="date" :value="$start" required/>
<x-ui.form-control name="end" label="Sampai tanggal" type="date" :value="$end" required/>
@if(config('features.multi_branch') && $activeBranchId===null)<x-ui.select name="branch_id" label="Cabang laporan"><option value="">Semua cabang</option>@foreach($branches as $b)<option value="{{ $b->id }}" @selected($branch==$b->id)>{{ $b->name }}</option>@endforeach</x-ui.select>
@else<div class="field"><p class="field-label">Lokasi laporan</p><p class="context-chip">{{ $activeBranchId===null?'Belum tersedia':$activeBranchLabel }}</p></div>@endif
<div class="form-actions"><x-ui.button icon="search">Tampilkan</x-ui.button></div>
</form><div class="report-downloads"><span>Unduh laporan:</span>{{ $slot }}</div>
</section>
