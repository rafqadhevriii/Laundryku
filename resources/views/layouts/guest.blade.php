<!DOCTYPE html>
<html lang="id"><head><x-layout.head/></head>
<body class="guest-body coachpro-guest min-h-screen antialiased">
<a href="#main-content" class="skip-link">Lewati ke formulir</a>
<div class="auth-shell coachpro-auth-shell min-h-screen">
 <aside class="auth-story">
  <x-ui.brand/>
  <div class="auth-story-body">
   <p class="auth-eyebrow">Operasional laundry, satu tempat</p>
   <h2>Pesanan masuk, uang tercatat, stok terkendali.</h2>
   <p class="auth-story-text">Dari terima cucian sampai pelanggan mengambil, setiap langkah tercatat agar tidak ada yang terlewat.</p>
   <ol class="auth-flow">
    <li>Diterima</li>
    <li>Dicuci</li>
    <li>Disetrika</li>
    <li>Siap diambil</li>
   </ol>
  </div>
 </aside>
 <main id="main-content" class="auth-main coachpro-auth-main" tabindex="-1">
  
  <div class="auth-card coachpro-auth-card @if(request()->routeIs('setup.create')) auth-card-setup @endif">@yield('content')</div>
 </main>
</div>
</body></html>