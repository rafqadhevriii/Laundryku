<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\PaymentFixtures;
use Tests\TestCase;

class UiShellTest extends TestCase {
 use RefreshDatabase,PaymentFixtures;
 protected function setUp():void {parent::setUp();config()->set('features.multi_branch',true);}
 public function test_login_uses_local_assets_and_preserves_invalid_username_with_associated_errors():void {
  $this->get(route('login'))->assertOk()->assertSee('favicon.svg')->assertSee('/build/assets/',false)->assertSee('autocomplete="current-password"',false);
  $response=$this->from(route('login'))->post(route('login.store'),['username'=>'tidak-ada','password'=>'test-password']);
  $response->assertRedirect(route('login'))->assertSessionHasErrors('username');
  $this->get(route('login'))->assertOk()->assertSee('value="tidak-ada"',false)->assertSee('id="username-error"',false)->assertSee('aria-invalid="true"',false)->assertDontSee('test-password');
 }
 public function test_setup_retains_fields_and_server_validation_without_creating_user_on_failure():void {
  $this->get(route('setup.create'))->assertOk()->assertSee('autocomplete="new-password"',false)->assertSee('name="business_name"',false)->assertSee('name="password_confirmation"',false);
  $this->from(route('setup.create'))->post(route('setup.store'),['business_name'=>'Usaha Uji','owner_name'=>'Pemilik Uji','username'=>'pemilik','email'=>'invalid','password'=>'short','password_confirmation'=>'different'])->assertSessionHasErrors(['email','password']);
  $this->get(route('setup.create'))->assertOk()->assertSee('value="Usaha Uji"',false)->assertSee('id="email-error"',false)->assertDontSee('value="short"',false);
  $this->assertDatabaseCount('users',0);
 }
 public function test_owner_navigation_contains_existing_routes_and_active_page_indicator():void {
  config()->set('features.multi_branch',true);
  $this->paymentFixtures();
  $response=$this->actingAs($this->owner)->get(route('owner.reconciliation.index'))->assertOk()->assertSee('aria-current="page"',false)->assertSee('aria-controls="mobile-navigation"',false);
  foreach(['owner.reports.index','owner.operational.index','owner.reconciliation.index','owner.audit.index','owner.services.index','owner.cashiers.index'] as $route)$response->assertSee(route($route),false);
 }
 public function test_cashier_navigation_omits_owner_routes_and_keeps_operational_routes():void {
  $this->paymentFixtures();
  $response=$this->actingAs($this->cashier)->get(route('dashboard'))->assertOk()->assertDontSee('name="active_branch"',false);
  foreach(['orders.index','customers.index','shifts.index','expenses.index','inventory.index'] as $route)$response->assertSee(route($route),false);
  foreach(['owner.reports.index','owner.reconciliation.index','owner.cashiers.index'] as $route)$response->assertDontSee(route($route),false);
  $this->get(route('owner.reconciliation.index'))->assertForbidden();
 }
 public function test_application_styles_are_native_css_and_not_dependent_on_tailwind_cdn():void {
  $this->paymentFixtures();
  $response=$this->actingAs($this->owner)->get(route('shifts.index'))->assertOk();
  $response->assertSee('<style>',false)
   ->assertDontSee('text/tailwindcss',false)
   ->assertSee('https://cdn.tailwindcss.com',false)
   ->assertSee('.app-body .main .operation-intro',false)
   ->assertSee('.app-body .main .shift-form-grid',false)
   ->assertSee('.app-body .main > .page-heading h1',false);
 }
 public function test_report_and_customer_filters_use_dedicated_form_layouts():void {
  $this->paymentFixtures();
  $report=$this->actingAs($this->owner)->get(route('owner.reports.index'))->assertOk();
  $report->assertSee('report-filter-panel',false)
   ->assertSee('report-filter-heading',false)
   ->assertSee('report-filter-form',false)
   ->assertDontSee('class="report-filter"',false);
  $customers=$this->actingAs($this->owner)->get(route('customers.index'))->assertOk();
  $customers->assertSee('module-search-form',false)
   ->assertDontSee('class="module-search"',false);
 }
 public function test_reconciliation_and_qris_pages_use_composed_page_components():void {
  $this->paymentFixtures();
  $reconciliation=$this->actingAs($this->owner)->get(route('owner.reconciliation.index'))->assertOk();
  $reconciliation->assertSee('reconciliation-hero',false)
   ->assertSee('reconciliation-hero-heading',false)
   ->assertSee('module-context',false);
  $qris=$this->actingAs($this->owner)->get(route('owner.qris.edit'))->assertOk();
  $qris->assertSee('qris-settings-card',false)
   ->assertSee('qris-preview-panel',false)
   ->assertSee('qris-upload-form',false)
   ->assertSee('qris-file-input',false)
   ->assertSee('file-selector-button',false);
 }
 public function test_desktop_sidebar_defaults_to_expanded_and_keeps_menu_labels_visible():void {
  $this->paymentFixtures();
  $response=$this->actingAs($this->owner)->get(route('dashboard'))->assertOk();
  $response->assertSee('class="sidebar sidebar-desktop"',false)
   ->assertSee('class="brand-word">Laundryku</span>',false)
   ->assertSee('sidebar-active-width',false)
   ->assertSee('localStorage.removeItem(\'laundryku-sidebar\')',false)
   ->assertSee('min-height: 43px !important',false)
   ->assertSee('--sidebar-width:224px',false)
   ->assertSee('--sidebar-width-collapsed:76px',false)
   ->assertSee('--sidebar-active-width:var(--sidebar-width)',false)
   ->assertSee('grid-template-columns: var(--sidebar-active-width) minmax(0,1fr) !important',false)
   ->assertSee('width: calc(100% - 18px) !important',false)
   ->assertSee('display: inline !important',false);
 }
 public function test_login_password_toggle_stays_compact_at_the_right_of_its_input():void {
  $response=$this->get(route('login'))->assertOk();
  $response->assertSee('.guest-body .auth-card form > button:not(.icon-button)',false)
   ->assertSee('.guest-body .auth-card form .input-wrap .password-toggle',false)
   ->assertSee('width: 34px !important',false)
   ->assertSee('right: 9px !important',false)
   ->assertDontSee('.guest-body .auth-card form button {',false);
 }
 public function test_form_fields_with_hints_keep_their_labels_and_controls_on_the_same_baseline():void {
  $response=$this->get(route('login'))->assertOk();
  $response->assertSee('FIELD GRID BASELINE FIX',false)
   ->assertSee('.app-body .main .module-form-grid',false)
   ->assertSee('align-items: start;',false)
   ->assertSee('.app-body .main .module-form-grid > .field',false)
   ->assertSee('.app-body .main .service-row-grid',false)
   ->assertSee('margin-top: 24px;',false)
   ->assertDontSee('align-items: start !important;',false);
 }
 public function test_global_motion_system_is_shared_by_authenticated_and_guest_pages():void {
  $this->get(route('login'))->assertOk()
   ->assertSee('GLOBAL PREMIUM MOTION SYSTEM',false)
   ->assertSee('html.motion-ready [data-motion-state="pending"]',false)
   ->assertSee('laundry-content-enter',false)
   ->assertSee('prefers-reduced-motion: reduce',false);
  $this->paymentFixtures();
  $dashboard=$this->actingAs($this->owner)->get(route('dashboard'))->assertOk();
  $dashboard->assertSee('Tren pendapatan')
   ->assertSee('class="bento-panel',false)
   ->assertSee('/build/assets/',false);
  $script=file_get_contents(resource_path('js/app.js'));
  $this->assertStringContainsString('IntersectionObserver',$script);
  $this->assertStringContainsString('data-motion-state',$script);
  $this->assertStringContainsString("window.matchMedia('(prefers-reduced-motion: reduce)')",$script);
  $this->assertStringContainsString('line.getTotalLength()',$script);
  $this->assertStringContainsString('strokeDashoffset',$script);
  $this->assertStringContainsString('laundry-feedback-enter',file_get_contents(resource_path('views/components/layout/styles.blade.php')));
 }
 public function test_dashboard_revenue_chart_uses_smooth_bezier_paths_and_keeps_real_data_points():void {
  $this->paymentFixtures();
  $this->legacy();
  $response=$this->actingAs($this->owner)->get(route('dashboard'))->assertOk();
  $response->assertSee('<path class="chart-area" d="M ',false)
   ->assertSee('<path class="chart-line" d="M ',false)
   ->assertSee('viewBox="46 0 462 168"',false)
   ->assertSee(' C ',false)
   ->assertSee('stroke-linecap="round"',false)
   ->assertSee('class="chart-point"',false)
   ->assertSee('height: 168px;',false)
   ->assertDontSee('<polyline',false);

  $script=file_get_contents(resource_path('js/app.js'));
  $this->assertStringContainsString("const plot = chart && chart.querySelector('.chart-plot');",$script);
  $this->assertStringContainsString('const pointBox = point.getBoundingClientRect();',$script);
  $this->assertStringContainsString('tip.dataset.placement = placement;',$script);
  $this->assertStringNotContainsString("dot.getAttribute('cx')",$script);
 }
 public function test_form_and_report_cards_use_the_shared_section_heading_spacing():void {
  $this->paymentFixtures();
  $branchSession='active_branch_context.'.$this->owner->id.'.'.$this->owner->business_id;
  $expenses=$this->actingAs($this->owner)->withSession([$branchSession=>$this->branch->id])
   ->get(route('expenses.index'))->assertOk();
  $expenses->assertSee('Catat pengeluaran')
   ->assertSee('class="section-header"',false)
   ->assertSee('Kategori (wajib)');
  $cashiers=$this->actingAs($this->owner)->get(route('owner.cashiers.index'))->assertOk();
  $cashiers->assertSee('Tambah kasir')
   ->assertSee('class="section-header"',false);
  $operational=$this->actingAs($this->owner)->get(route('owner.operational.index'))->assertOk();
  foreach(['Pesanan terlambat','Stok menipis saat ini','Riwayat shift kasir','Aktivitas stok pada periode'] as $title){
   $operational->assertSee($title)
    ->assertSee('class="section-header"',false);
  }
 }
 public function test_global_motion_system_covers_all_page_families_and_guest_flows():void {
  $guest=$this->get(route('login'))->assertOk();
  $guest->assertSee('::view-transition-new(root)',false)
   ->assertSee('.guest-body .auth-flow li',false)
   ->assertSee('.guest-body .auth-card',false)
   ->assertSee('laundry-view-new',false)
   ->assertSee('prefers-reduced-motion: reduce',false);
  $this->paymentFixtures();
  $dashboard=$this->actingAs($this->owner)->get(route('dashboard'))->assertOk();
  $dashboard->assertSee('@view-transition',false)
   ->assertSee('::view-transition-new(root)',false)
   ->assertSee('laundry-menu-reveal',false)
   ->assertSee('laundry-popover-in',false)
   ->assertSee('prefers-reduced-motion: reduce',false);
  $script=file_get_contents(resource_path('js/app.js'));
  foreach([
   '.app-body .main .reconciliation-hero',
   '.app-body .main .profile-panel',
   '.app-body .main .payment-history',
   '.app-body .main .order-timeline',
   '.app-body .main .qris-preview-panel',
   '.app-body .main .operation-pagination',
   '.guest-body .auth-flow li',
  ] as $selector)$this->assertStringContainsString($selector,$script);
  $this->assertStringContainsString("dataset.motionState = 'settled'",$script);
  $this->assertStringContainsString('getPropertyValue(\'--motion-child-delay\')',$script);
 }
 public function test_authenticated_pages_share_consistent_section_spacing_and_grid_alignment():void {
  $this->paymentFixtures();$order=$this->makeOrder();
  $pages=[
   route('dashboard'),
   route('orders.index'),
   route('orders.create'),
   route('orders.show',$order->id),
   route('shifts.index'),
   route('customers.index'),
   route('inventory.index'),
   route('owner.reports.index'),
   route('owner.operational.index'),
   route('owner.audit.index'),
   route('expenses.index'),
   route('owner.cashiers.index'),
   route('owner.services.index'),
   route('owner.qris.edit'),
   route('profile.edit'),
  ];
  foreach($pages as $uri){
   $this->actingAs($this->owner)->get($uri)->assertOk()
    ->assertSee('FINAL LAYOUT AUDIT — consistent spacing and aligned sections',false)
    ->assertSee('gap: clamp(16px, 1.45vw, 22px);',false)
    ->assertSee('align-items: stretch;',false);
  }
  $this->actingAs($this->owner)->get(route('orders.create'))->assertOk()
   ->assertSee('grid-template-columns: minmax(0, 1.55fr) minmax(290px, .85fr);',false)
   ->assertSee('gap: 20px;',false);
 }
 public function test_receipt_stays_independent_of_application_shell_and_vite_assets():void {
  $this->paymentFixtures();$order=$this->makeOrder();
  foreach([58,80] as $width){
   $this->actingAs($this->cashier)->get(route('orders.receipt',$order->id).'?paper='.$width)->assertOk()->assertSee('@media print',false)->assertSee('width:'.$width.'mm',false)->assertDontSee('mobile-navigation')->assertDontSee('/build/assets/',false);
  }
 }
}
