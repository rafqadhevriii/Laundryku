@extends('layouts.app')
@section('title','QRIS usaha')
@section('content')
<div class="module-stack">
 <x-ui.section-header title="QRIS usaha"/>
 <x-ui.form-feedback/>
 @if(session('qris_cleanup_warning'))<x-ui.alert type="error">{{ session('qris_cleanup_warning') }}</x-ui.alert>@endif
 <section class="card module-form-card">
  <p>Gambar QRIS berlaku untuk semua cabang usaha ini. Gambar hanya dicetak pada nota pembayaran QRIS yang menunggu konfirmasi.</p>
  @if($qrisImage)
   <p>QRIS saat ini:</p>
   <img src="{{ $qrisImage }}" alt="Kode QRIS usaha saat ini" width="200" height="200" style="width:200px;max-width:100%;height:auto;object-fit:contain">
  @else
   <p>Belum ada gambar QRIS. Unggah gambar untuk menampilkannya pada nota QRIS tertunda.</p>
  @endif
  <form method="POST" action="{{ route('owner.qris.update') }}" enctype="multipart/form-data" class="module-form">
   @csrf @method('PATCH')
   <label for="qris-image">Gambar QRIS (PNG, JPEG, atau WebP, maksimum 2 MB)</label>
   <input id="qris-image" name="qris_image" type="file" accept="image/png,image/jpeg,image/webp" required @error('qris_image') aria-invalid="true" aria-describedby="qris-image-error" @enderror>
   @error('qris_image')<p id="qris-image-error" class="error">{{ $message }}</p>@enderror
   <p>Unggahan baru menggantikan gambar sebelumnya. Pembayaran tidak otomatis dinyatakan lunas.</p>
   <div class="form-actions"><x-ui.button icon="check">Simpan QRIS</x-ui.button><x-ui.button variant="ghost" :href="route('dashboard')">Kembali</x-ui.button></div>
  </form>
 </section>
</div>
@endsection
