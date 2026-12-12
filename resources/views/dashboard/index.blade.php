@extends('layouts.app')
@section('title','Beranda')
@section('content')
@php
$metricMap=collect($stats)->keyBy('label');
$val = fn($key) => $metricMap->get($key)['value'] ?? 0;
$revenue = $val('Pembayaran diterima hari ini');
$ordersToday = $val('Pesanan hari ini');
$inProgress = $val('Sedang diproses');
$ready = $val('Siap diambil');
$cards=[
 ['label'=>'Pesanan hari ini','value'=>$ordersToday,'icon'=>'bag','tone'=>'blue','hint'=>'Masuk hari ini','href'=>route('orders.index')],
 ['label'=>'Sedang diproses','value'=>$inProgress,'icon'=>'clock','tone'=>'warning','hint'=>'Sedang dikerjakan','href'=>route('orders.index')],
 ['label'=>'Siap diambil','value'=>$ready,'icon'=>'check','tone'=>'success','hint'=>'Menunggu diambil','href'=>route('orders.index')],
];
$needsAttention=$overdue->count()+$lowStock->count();
$totalToday = (int) preg_replace('/\D/','', (string) $ordersToday);
$peak = 0; $peakDay = null;
foreach ($revenueHistory as $d) { if ($d['total'] > $peak) { $peak = $d['total']; $peakDay = $d['dayName']; } }
@endphp
<div class="bento {{ $user->isOwner() ? 'bento-cols-4' : 'bento-cols-3' }}">

 {{-- Hero: sapaan, aksi utama, ilustrasi --}}
 <section class="bento-hero">
  <div class="bento-hero-copy">
   <h1 class="bento-hero-title">Selamat datang, {{ Str::before($user->name,' ') }}</h1>
   <p class="bento-hero-sub">{{ $user->isOwner() ? 'Pantau pesanan dan pendapatan usaha Anda dalam satu tampilan.' : 'Pantau pesanan yang perlu Anda kerjakan hari ini.' }}</p>
  </div>
  
  <div class="bento-hero-action">
   @if($user->isOwner() && $activeBranchId===null)
   <x-ui.button type="button" icon="plus" class="bento-cta" data-open-branch>Buat pesanan</x-ui.button>
   @else
   <x-ui.button :href="route('orders.create')" icon="plus" class="bento-cta">Buat pesanan</x-ui.button>
   @endif
  </div>
  </section>

 {{-- Primary statistik: gradient biru --}}
 @if($user->isOwner())
 <a href="{{ route('owner.reports.index') }}" class="bento-stat bento-stat-primary" aria-label="Pendapatan hari ini: {{ $revenue }}. Buka laporan">
  <span class="bento-stat-head">
   <span class="bento-stat-label">Pendapatan hari ini</span>
   <span class="bento-icon bento-icon-light"><x-ui.icon name="chart"/></span>
  </span>
  <span class="bento-stat-value">{{ $revenue }}</span>
  <span class="bento-stat-foot" aria-hidden="true"><x-ui.icon name="arrow"/></span>
 </a>
 @else
 <a href="{{ route('orders.index') }}" class="bento-stat bento-stat-primary" aria-label="Siap diambil: {{ $ready }}. Buka daftar pesanan">
  <span class="bento-stat-head">
   <span class="bento-stat-label">Siap diambil</span>
   <span class="bento-icon bento-icon-light"><x-ui.icon name="check"/></span>
  </span>
  <span class="bento-stat-value">{{ $ready }}</span>
  <span class="bento-stat-foot" aria-hidden="true"><x-ui.icon name="arrow"/></span>
 </a>
 @endif

 {{-- Statistik lain: kartu putih, ikon semantik --}}
 @php
  /* Kasir: "Siap diambil" sudah jadi kartu utama, jadi tidak diulang. */
  $sideCards = $user->isOwner() ? $cards : array_values(array_filter($cards, fn($c) => $c['label'] !== 'Siap diambil'));
 @endphp
 @foreach($sideCards as $card)
 <a href="{{ $card['href'] }}" class="bento-stat bento-stat-plain is-{{ $card['tone'] }}" aria-label="{{ $card['label'] }}: {{ $card['value'] }}. Buka {{ $card['href'] === route('orders.index') ? 'daftar pesanan' : 'laporan' }}">
  <span class="bento-stat-head">
   <span class="bento-stat-label">{{ $card['label'] }}</span>
   <span class="bento-icon tone-{{ $card['tone'] }}"><x-ui.icon :name="$card['icon']"/></span>
  </span>
  <span class="bento-stat-value">{{ $card['value'] }}</span>
  <span class="bento-stat-foot" aria-hidden="true"><x-ui.icon name="arrow"/></span>
 </a>
 @endforeach

 {{-- Analitik: area chart (kiri lebar) --}}
 @if($user->isOwner())
 <section class="bento-panel bento-chart {{ $needsAttention ? '' : 'bento-chart-wide' }}" aria-labelledby="chart-title">
  <header class="bento-panel-head">
   <div>
    <h2 id="chart-title">Tren pendapatan</h2>
    <p>7 hari terakhir</p>
   </div>
   <a class="bento-link" href="{{ route('owner.reports.index') }}">Laporan <x-ui.icon name="arrow"/></a>
  </header>
  @if($maxRevenue>0)
  @php
   /* Grafik dari revenueHistory. Plot SVG dan layer marker HTML memakai
      lebar koordinat yang sama agar kurva, titik, sumbu, dan label tetap sejajar. */
   $labels = count($revenueHistory);
   $w = 520; $hgt = 168;
   $padL = 46; $padR = 12; $padT = 18; $padB = 22;

   $rawMax = max(1, $maxRevenue);
   $step = 10000;
   foreach ([10000, 25000, 50000, 100000, 250000, 500000, 1000000] as $cand) {
       if ($rawMax / $cand <= 4) { $step = $cand; break; }
       $step = $cand;
   }
   $axisMax = max($step, (int) (ceil($rawMax / $step) * $step));
   $ticks = [];
   for ($tv = 0; $tv <= $axisMax; $tv += $step) { $ticks[] = $tv; }

   $plotW = $w - $padL - $padR;
   $plotH = $hgt - $padT - $padB;
   /* Titik menempel di tepi plot (bukan tengah slot) agar garis mengisi
      seluruh lebar panel; label hari memakai kolom yang sama lebarnya. */
   $step = $labels > 1 ? $plotW / ($labels - 1) : 0;
   $pts = [];
   foreach ($revenueHistory as $idx => $day) {
       $x = $padL + $step * $idx;
       $y = $padT + $plotH - (($day['total'] / $axisMax) * $plotH);
       $pts[] = ['x' => round($x, 2), 'y' => round($y, 2), 'iso' => $day['iso'],
                 'day' => $day['day'], 'dayName' => $day['dayName'],
                 'date' => $day['date'], 'total' => $day['total']];
   }
   /*
    * Use a cubic Bézier segment between every real data point.
    * Horizontal handles keep the curve smooth at each point without
    * overshooting the recorded daily values or changing tooltip positions.
    */
   $linePath = '';
   if (count($pts) > 0) {
       $linePath = 'M '.$pts[0]['x'].' '.$pts[0]['y'];
       for ($i = 0; $i < count($pts) - 1; $i++) {
           $from = $pts[$i];
           $to = $pts[$i + 1];
           $handle = ($to['x'] - $from['x']) * 0.36;
           $linePath .= ' C '
               .round($from['x'] + $handle, 2).' '.round($from['y'], 2).' '
               .round($to['x'] - $handle, 2).' '.round($to['y'], 2).' '
               .$to['x'].' '.$to['y'];
       }
   }
   $lastPoint = $pts[count($pts) - 1];
   $baseline = $padT + $plotH;
   $areaPath = $linePath.' L '.$lastPoint['x'].' '.$baseline
       .' L '.$pts[0]['x'].' '.$baseline.' Z';
   $fmtShort = fn($v) => $v >= 1000000 ? number_format($v/1000000, 1, ',', '.').' jt'
                     : ($v >= 1000 ? number_format($v/1000, 0, ',', '.').' rb' : (string) $v);
  @endphp
  <div class="bento-area" role="group" aria-label="Grafik pendapatan tujuh hari terakhir">
   {{-- ViewBox dimulai pada padL dan memakai lebar plot sebenarnya.
        Marker HTML dan label hari menggunakan persentase pada lebar yang sama. --}}
   <div class="chart-plot">
   <svg class="bento-area-svg" viewBox="{{ $padL }} 0 {{ $plotW }} {{ $hgt }}" preserveAspectRatio="none" role="img"
        aria-label="Pendapatan harian tujuh hari terakhir. @foreach($pts as $p){{ $p['date'] }}: Rp {{ number_format($p['total'],0,',','.') }}. @endforeach">
    <defs>
     <linearGradient id="chartFill" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0" stop-color="#3B82F6" stop-opacity="0.22"/>
      <stop offset="0.6" stop-color="#60A5FA" stop-opacity="0.12"/>
      <stop offset="1" stop-color="#BFDBFE" stop-opacity="0.03"/>
     </linearGradient>
     <linearGradient id="chartStroke" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0" stop-color="#2563EB"/>
      <stop offset="1" stop-color="#38A6DC"/>
     </linearGradient>
    </defs>
    {{-- Gridline saja. Label sumbu Y dirender sebagai HTML agar tidak
         ikut melar horizontal saat preserveAspectRatio="none". --}}
    @foreach($ticks as $tv)
    @php $gy = $padT + $plotH - (($tv / $axisMax) * $plotH); @endphp
    <line class="chart-grid" x1="{{ $padL }}" y1="{{ $gy }}" x2="{{ $w - $padR }}" y2="{{ $gy }}"/>
    @endforeach
    <path class="chart-area" d="{{ $areaPath }}" fill="url(#chartFill)"/>
    <path class="chart-line" d="{{ $linePath }}" fill="none" stroke="url(#chartStroke)"
          stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
   </svg>
   <div class="chart-yaxis" aria-hidden="true">
    @foreach($ticks as $tv)
    @php $gyPct = (($padT + $plotH - (($tv / $axisMax) * $plotH)) / $hgt) * 100; @endphp
    <span style="top: {{ round($gyPct, 2) }}%">{{ $fmtShort($tv) }}</span>
    @endforeach
   </div>
   <div class="chart-points">
    @foreach($pts as $k => $p)
    @php
        /* Titik digambar sebagai HTML, bukan SVG: sumbu X SVG melar
           (preserveAspectRatio=none) sehingga <circle> akan menjadi elips. */
        $leftPct = (($p['x'] - $padL) / max(1, $plotW)) * 100;
        $topPct = ($p['y'] / $hgt) * 100;
    @endphp
    <a class="chart-point" tabindex="0" role="button" href="#"
       style="left: {{ round($leftPct, 3) }}%; top: {{ round($topPct, 2) }}%"
       data-tip="{{ $p['dayName'] }}, {{ \Illuminate\Support\Carbon::parse($p['iso'])->locale('id')->translatedFormat('d M Y') }}&#10;Rp {{ number_format($p['total'],0,',','.') }}"
       aria-label="{{ $p['date'] }}: Rp {{ number_format($p['total'],0,',','.') }}">
     <span class="chart-dot"></span>
    </a>
    @endforeach
   </div>
   <div class="bento-area-days" aria-hidden="true" style="margin-left:44px">
    @foreach($pts as $p)
    {{-- Persentase relatif terhadap lebar plot, sama dengan koordinat SVG. --}}
    <span style="left: {{ round((($p['x'] - $padL) / max(1, $plotW)) * 100, 3) }}%">{{ $p['day'] }}</span>
    @endforeach
   </div>
   <div class="chart-tip" role="status" aria-live="polite" hidden></div>
  </div>

  <p class="bento-chart-note">Tertinggi {{ $peakDay }} · Rp {{ number_format($peak,0,',','.') }}</p>
  @else
  <div class="bento-empty">
   <x-ui.icon name="chart"/>
   <span>Belum ada pembayaran lunas minggu ini.</span>
  </div>
  @endif
 </section>
 @endif

 {{-- Perlu dicek --}}
 @if($needsAttention)
 <section class="bento-panel bento-attention" aria-labelledby="attn-title">
  <header class="bento-panel-head">
   <div>
    <h2 id="attn-title">Perlu dicek</h2>
    <p>{{ $needsAttention }} hal</p>
   </div>
  </header>
  <ul class="bento-attention-list">
   @foreach($overdue as $order)
   <li>
    <span class="bento-icon tone-warning"><x-ui.icon name="clock"/></span>
    <span class="bento-attention-text"><a href="{{ route('orders.show',$order) }}">{{ $order->order_number }}</a><small>Lewat estimasi</small></span>
   </li>
   @endforeach
   @foreach($lowStock as $item)
   <li>
    <span class="bento-icon tone-danger"><x-ui.icon name="box"/></span>
    <span class="bento-attention-text"><a href="{{ route('inventory.index') }}">{{ $item->name }}</a><small>Stok {{ number_format($item->quantity,2,',','.') }} {{ $item->unit }}</small></span>
   </li>
   @endforeach
  </ul>
 </section>
 @endif

 {{-- Pesanan terbaru: bentang penuh --}}
 <section class="bento-panel bento-orders" aria-labelledby="orders-title">
  <header class="bento-panel-head">
   <div>
    <h2 id="orders-title">Pesanan terbaru</h2>
    <p>Terakhir masuk · {{ $recent->count() }} pesanan</p>
   </div>
   <a class="bento-link" href="{{ route('orders.index') }}">Semua pesanan <x-ui.icon name="arrow"/></a>
  </header>
  @if($recent->isEmpty())
  <div class="bento-empty">
   <x-ui.icon name="bag"/>
   <span>Belum ada pesanan. Mulai dengan membuat pesanan baru.</span>
  </div>
  @else
  <div class="table-wrap bento-table"><table>
   <caption class="sr-only">Daftar pesanan terbaru</caption>
   <thead><tr><th scope="col">Pesanan</th><th scope="col">Pelanggan</th><th scope="col">Status</th><th scope="col" class="money">Total</th><th scope="col" aria-label="Aksi"></th></tr></thead>
   <tbody>@foreach($recent as $order)
   <tr>
    <th scope="row"><a href="{{ route('orders.show',$order) }}">{{ $order->order_number }}</a></th>
    <td>{{ $order->customer?->name ?? 'Tanpa nama' }}</td>
    <td><x-ui.status-badge :status="$order->status"/></td>
    <td class="money">Rp {{ number_format($order->total,0,',','.') }}</td>
    <td class="cell-action"><a class="bento-row-action" href="{{ route('orders.show',$order) }}" aria-label="Buka pesanan {{ $order->order_number }}"><x-ui.icon name="arrow"/></a></td>
   </tr>
   @endforeach</tbody>
  </table></div>
  @endif
 </section>
</div>
@endsection