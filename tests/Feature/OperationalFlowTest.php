<?php
namespace Tests\Feature;
use App\Models\{Business,Branch,User,Customer,Order,Payment,InventoryItem,CashShift,Service};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
class OperationalFlowTest extends TestCase {
 use RefreshDatabase;
 private Business $business; private Branch $branch; private User $owner; private User $cashier; private Order $order;
 protected function setUp():void {
  parent::setUp();
  Storage::fake('local');
  $this->business=Business::create(['name'=>'Usaha Test','code'=>'FLOW']);
  $this->branch=Branch::create(['business_id'=>$this->business->id,'name'=>'Cabang Test','code'=>'CT']);
  $this->owner=User::create(['business_id'=>$this->business->id,'name'=>'Pemilik','username'=>'ownerflow','email'=>'ownerflow@example.test','password'=>'password','role'=>'owner','is_active'=>true]);
  $this->cashier=User::create(['business_id'=>$this->business->id,'branch_id'=>$this->branch->id,'name'=>'Kasir','username'=>'cashierflow','email'=>'cashierflow@example.test','password'=>'password','role'=>'cashier']);
  $customer=Customer::create(['business_id'=>$this->business->id,'branch_id'=>$this->branch->id,'name'=>'Pelanggan']);
  $this->order=Order::create(['business_id'=>$this->business->id,'branch_id'=>$this->branch->id,'customer_id'=>$customer->id,'created_by'=>$this->cashier->id,'order_number'=>'FLOW-001','status'=>'ready','subtotal'=>24000,'total'=>24000]);
 }
 public function test_cash_payment_is_paid_and_cannot_be_recorded_twice():void {
  $this->actingAs($this->cashier);
  $this->post(route('shifts.store'),['opening_cash'=>0])->assertRedirect();
  $this->post(route('payments.store',$this->order->id),['method'=>'cash'])->assertRedirect();
  $this->assertDatabaseHas('payments',['order_id'=>$this->order->id,'status'=>'paid','amount'=>24000]);
  $this->post(route('payments.store',$this->order->id),['method'=>'cash'])->assertSessionHasErrors('method');
  $this->assertDatabaseCount('payments',1);
 }
 public function test_pickup_requires_full_payment():void {
  $this->actingAs($this->cashier);
  $this->post(route('shifts.store'),['opening_cash'=>0])->assertRedirect();
  $this->patch(route('orders.status',$this->order->id),['status'=>'picked_up'])->assertSessionHasErrors('status');
  $this->assertDatabaseHas('orders',['id'=>$this->order->id,'status'=>'ready']);
  $this->post(route('payments.store',$this->order->id),['method'=>'cash'])->assertRedirect();
  $this->patch(route('orders.status',$this->order->id),['status'=>'picked_up'])->assertRedirect();
  $this->assertDatabaseHas('orders',['id'=>$this->order->id,'status'=>'picked_up']);
 }
 public function test_transfer_requires_verification_note_before_owner_confirmation():void {
  $this->actingAs($this->cashier)->post(route('payments.store',$this->order->id),['method'=>'transfer','reference'=>'TRX123','proof'=>UploadedFile::fake()->image('transfer.png')])->assertSessionHasNoErrors()->assertRedirect();
  $this->assertDatabaseHas('payments',['order_id'=>$this->order->id,'status'=>'pending']);
  $payment=Payment::where('order_id',$this->order->id)->sole();
  $proof=$payment->attempts()->sole()->proof_path;
  $this->assertNotEmpty($proof);
  Storage::disk('local')->assertExists($proof);
  $this->actingAs($this->owner)->patch(route('payments.confirm',$this->order->id))->assertSessionHasErrors('verification_note');
  $this->assertDatabaseHas('payments',['id'=>$payment->id,'status'=>'pending','confirmed_by'=>null]);
  $note='Transfer TRX123 terlihat di mutasi rekening penerima.';
  $this->patch(route('payments.confirm',$this->order->id),['verification_note'=>$note])->assertSessionHasNoErrors()->assertRedirect();
  $this->assertDatabaseHas('payments',['order_id'=>$this->order->id,'status'=>'paid','confirmed_by'=>$this->owner->id]);
  $this->assertDatabaseHas('payment_attempts',['payment_id'=>$payment->id,'status'=>'paid','proof_path'=>$proof,'verification_note'=>$note,'confirmed_by'=>$this->owner->id]);
  $this->assertDatabaseHas('audit_logs',['action'=>'payment.confirmed','user_id'=>$this->owner->id,'subject_id'=>$payment->id]);
  $this->assertSame($note,\App\Models\AuditLog::where('action','payment.confirmed')->sole()->details['verification_note']);
 }
 public function test_cash_shift_reconciles_cash_payment():void {
  $this->actingAs($this->cashier)->post(route('shifts.store'),['opening_cash'=>100000])->assertRedirect();
  $shift=CashShift::firstOrFail();
  $this->actingAs($this->cashier)->post(route('payments.store',$this->order->id),['method'=>'cash'])->assertRedirect();
  $this->actingAs($this->cashier)->patch(route('shifts.close',$shift->id),['closing_cash'=>123000])->assertRedirect();
  $this->assertDatabaseHas('cash_shifts',['id'=>$shift->id,'status'=>'submitted','expected_cash'=>124000,'closing_cash'=>123000,'difference'=>-1000]);
  $this->actingAs($this->owner)->patch(route('shifts.review',$shift->id))->assertRedirect();
  $this->assertDatabaseHas('cash_shifts',['id'=>$shift->id,'status'=>'reviewed']);
 }
 public function test_order_rejects_a_total_larger_than_the_database_amount_column():void {
  $service=Service::create(['business_id'=>$this->business->id,'name'=>'Layanan besar','unit'=>'kg','price'=>'9999999999.99','estimated_hours'=>24,'is_active'=>true]);
  $customer=Customer::where('business_id',$this->business->id)->firstOrFail();
  $this->actingAs($this->cashier)->post(route('orders.store'),[
   'customer_id'=>$customer->id,'items'=>[['service_id'=>$service->id,'quantity'=>'999999']],
  ])->assertSessionHasErrors('items');
  $this->assertDatabaseCount('orders',1);
  $this->assertDatabaseCount('order_items',0);
  $this->assertDatabaseCount('audit_logs',0);
 }
 public function test_order_accepts_the_exact_maximum_total_without_rounding_up():void {
  $large=Service::create(['business_id'=>$this->business->id,'name'=>'Layanan besar','unit'=>'kg','price'=>'9999999999.99','estimated_hours'=>24,'is_active'=>true]);
  $small=Service::create(['business_id'=>$this->business->id,'name'=>'Layanan kecil','unit'=>'kg','price'=>'0.99','estimated_hours'=>24,'is_active'=>true]);
  $customer=Customer::where('business_id',$this->business->id)->firstOrFail();
  $this->actingAs($this->cashier)->post(route('orders.store'),[
   'customer_id'=>$customer->id,'items'=>[['service_id'=>$large->id,'quantity'=>'100'],['service_id'=>$small->id,'quantity'=>'1']],
  ])->assertSessionHasNoErrors()->assertRedirect();
  $created=Order::where('order_number','!=','FLOW-001')->sole();
  $this->assertSame('999999999999.99',$created->total);
  $this->assertSame(['999999999999.00','0.99'],$created->items()->orderBy('id')->pluck('subtotal')->map(fn($amount)=>(string)$amount)->all());
 }
 public function test_order_rejects_multiple_lines_that_exceed_the_total_limit():void {
  $large=Service::create(['business_id'=>$this->business->id,'name'=>'Layanan besar','unit'=>'kg','price'=>'9999999999.99','estimated_hours'=>24,'is_active'=>true]);
  $small=Service::create(['business_id'=>$this->business->id,'name'=>'Layanan kecil','unit'=>'kg','price'=>'1.00','estimated_hours'=>24,'is_active'=>true]);
  $customer=Customer::where('business_id',$this->business->id)->firstOrFail();
  $this->actingAs($this->cashier)->post(route('orders.store'),[
   'customer_id'=>$customer->id,'items'=>[['service_id'=>$large->id,'quantity'=>'100'],['service_id'=>$small->id,'quantity'=>'1']],
  ])->assertSessionHasErrors('items');
  $this->assertDatabaseCount('orders',1);
  $this->assertDatabaseCount('order_items',0);
 }
 public function test_cashier_stock_adjustment_waits_for_owner_approval():void {
  $item=InventoryItem::create(['business_id'=>$this->business->id,'branch_id'=>$this->branch->id,'name'=>'Sabun','category'=>'Deterjen','unit'=>'liter','quantity'=>10,'minimum_quantity'=>2]);
  $this->actingAs($this->cashier)->post(route('inventory.move',$item->id),['type'=>'adjustment','quantity'=>7,'notes'=>'Hitung ulang'])->assertRedirect();
  $this->assertDatabaseHas('inventory_items',['id'=>$item->id,'quantity'=>10]);
  $this->assertDatabaseHas('inventory_movements',['inventory_item_id'=>$item->id,'status'=>'pending','quantity'=>7]);
  $movement=$item->movements()->firstOrFail();
  $this->actingAs($this->owner)->patch(route('inventory.review',$movement->id),['decision'=>'approve'])->assertRedirect();
  $this->assertDatabaseHas('inventory_items',['id'=>$item->id,'quantity'=>7]);
  $this->assertDatabaseHas('inventory_movements',['id'=>$movement->id,'status'=>'approved']);
 }
}
