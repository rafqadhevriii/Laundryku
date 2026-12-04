<section class="card branch-required"><x-ui.icon name="building"/>
@if(config('features.multi_branch'))
<h2>Pilih lokasi kerja</h2><p>Untuk membuat transaksi baru, pilih lokasi kerja dari menu akun di kanan atas.</p><x-ui.button type="button" variant="ghost" data-open-branch data-create-route="{{ request()->route()?->getName() }}">Pilih lokasi kerja</x-ui.button>
@else
<h2>Lokasi kerja belum tersedia</h2><p>Tidak ada tepat satu cabang aktif untuk usaha ini. Pembuatan data baru belum dapat digunakan sampai lokasi kerja diperbaiki. Fitur multi-cabang belum dapat digunakan.</p>
@endif
</section>
