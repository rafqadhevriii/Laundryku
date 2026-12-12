@php
$topTabs = [
 ['label'=>'Overview','route'=>'dashboard','pattern'=>'dashboard'],
 ['label'=>'Activity','route'=>'orders.index','pattern'=>'orders.*'],
 ['label'=>'Manage','route'=>'customers.index','pattern'=>'customers.*'],
 ['label'=>'Operasional','route'=>'shifts.index','pattern'=>'shifts.*'],
];
if (auth()->user()->isOwner()) {
    $topTabs[] = ['label'=>'Reports','route'=>'owner.reports.index','pattern'=>'owner.reports.*'];
}
$topTabs[] = ['label'=>'Account','route'=>'profile.edit','pattern'=>'profile.*'];
@endphp
<header class="topbar" data-workspace-content>
 <div class="topbar-left">
  <button type="button" class="icon-button mobile-menu-button" data-nav-open aria-label="Buka menu navigasi" aria-controls="mobile-navigation" aria-expanded="false"><x-ui.icon name="menu"/></button>
  <a class="studio-topbrand" href="{{ route('dashboard') }}" aria-label="Laundryku — Beranda">
   <img src="{{ asset('brand/laundryku-logo.svg') }}" alt="" width="142" height="32">
  </a>
  <strong class="studio-mobile-wordmark" aria-hidden="true">Laundryku</strong>
 </div>
 <nav class="studio-primary-nav" aria-label="Navigasi utama">
  @foreach($topTabs as $tab)
   @php($tabActive=request()->routeIs($tab['pattern']))
   <a href="{{ route($tab['route']) }}" class="studio-primary-link {{ $tabActive?'is-active':'' }}" @if($tabActive) aria-current="page" @endif>{{ $tab['label'] }}</a>
  @endforeach
 </nav>
 <div class="topbar-right">
  @unless(request()->routeIs('orders.index'))
  <form action="{{ route('orders.index') }}" method="GET" class="studio-quick-search" role="search">
   <label for="studio-global-search" class="sr-only">Cari pesanan</label>
   <x-ui.icon name="search"/>
   <input id="studio-global-search" name="search" type="search" placeholder="Search…" autocomplete="off" aria-label="Cari pesanan">
   <kbd aria-hidden="true">/</kbd>
  </form>
  @endunless
  <div class="topbar-live-clock" data-live-clock role="timer" aria-label="Tanggal dan waktu Indonesia Barat">
   <span data-clock-date>{{ now()->locale('id')->translatedFormat('d F Y') }}</span>
   <strong data-clock-time>--:-- WIB</strong>
  </div>
  <details class="profile-menu" data-profile-menu>
   <summary class="profile-trigger" aria-label="Buka menu profil {{ auth()->user()->name }}">
    <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->name,0,1)) }}</span>
    <span class="profile-trigger-label"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->isOwner()?'Pemilik':'Kasir' }}</small></span>
    <x-ui.icon name="chevron"/>
   </summary>
   <div class="profile-popover">
    <div class="profile-popover-heading"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->email ?: auth()->user()->username }}</small></div>
    <a href="{{ route('profile.edit') }}" class="profile-popover-link"><x-ui.icon name="badge"/> Profil & akun</a>
    @if(auth()->user()->isOwner())
    <details class="studio-location-details">
     <summary class="profile-popover-link"><x-ui.icon name="building"/> Cabang kerja <x-ui.icon name="chevron"/></summary>
     <div class="studio-location-form"><x-layout.branch-switcher/></div>
    </details>
    @endif
    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="profile-popover-link profile-logout"><x-ui.icon name="logout"/> Keluar akun</button></form>
   </div>
  </details>
 </div>
</header>
