@extends('layouts.app')
@section('title','QRIS usaha')
@section('content')
<div class="module-stack qris-settings-page">
 <x-ui.form-feedback/>
 @if(session('qris_cleanup_warning'))<x-ui.alert type="error">{{ session('qris_cleanup_warning') }}</x-ui.alert>@endif

 <section class="card module-form-card qris-settings-card">
  <header class="qris-settings-header">
   <div class="qris-settings-mark" aria-hidden="true">QR</div>
   <div class="qris-settings-heading">
    <span class="qris-settings-eyebrow">PEMBAYARAN DIGITAL</span>
    <h2>Atur kode QRIS usaha</h2>
    <p>Gambar QRIS berlaku untuk semua cabang usaha ini. Gambar hanya dicetak pada nota pembayaran QRIS yang menunggu konfirmasi.</p>
   </div>
  </header>

  <div class="qris-settings-body">
   <div class="qris-preview-panel">
    <div class="qris-preview-heading">
     <div><strong>Gambar QRIS saat ini</strong><span>Kode yang digunakan pada nota pembayaran</span></div>
     @if($qrisImage)<span class="qris-status-active"><span></span>Aktif</span>@else<span class="qris-status-empty">Belum tersedia</span>@endif
    </div>
    @if($qrisImage)
     <div class="qris-preview-frame">
      <img class="qris-preview-image" src="{{ $qrisImage }}" alt="Kode QRIS usaha saat ini" width="200" height="200">
     </div>
    @else
     <div class="qris-empty-state">
      <div class="qris-empty-icon" aria-hidden="true">▦</div>
      <strong>Belum ada gambar QRIS</strong>
      <p>Unggah kode QRIS usaha agar dapat ditampilkan pada nota QRIS yang menunggu konfirmasi.</p>
     </div>
    @endif
   </div>

   <form method="POST" action="{{ route('owner.qris.update') }}" enctype="multipart/form-data" class="module-form qris-upload-form">
    @csrf @method('PATCH')
    <div class="qris-upload-heading">
     <label for="qris-image">Unggah gambar QRIS</label>
     <span>PNG, JPEG, atau WebP · Maksimum 2 MB</span>
    </div>
    <div class="qris-upload-zone">
     <div class="qris-upload-symbol" aria-hidden="true">↑</div>
     <div class="qris-upload-copy">
      <strong>Pilih file gambar</strong>
      <span>Gunakan gambar QRIS yang jelas dan mudah dipindai.</span>
     </div>
     <input class="qris-file-input" id="qris-image" name="qris_image" type="file" accept="image/png,image/jpeg,image/webp" required @error('qris_image') aria-invalid="true" aria-describedby="qris-image-error" @enderror>
    </div>
    @error('qris_image')<p id="qris-image-error" class="error">{{ $message }}</p>@enderror
    <p class="qris-upload-note"><x-ui.icon name="info"/><span>Unggahan baru menggantikan gambar sebelumnya. Pembayaran tidak otomatis dinyatakan lunas.</span></p>
    <div class="form-actions qris-actions">
     <x-ui.button icon="check">Simpan QRIS</x-ui.button>
     <x-ui.button variant="ghost" :href="route('dashboard')">Kembali</x-ui.button>
    </div>
   </form>
  </div>
 </section>
</div>
@endsection
