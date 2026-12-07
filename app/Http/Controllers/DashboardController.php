<?php
namespace App\Http\Controllers;
use App\Models\CashShift;
use App\Models\Expense;
use App\Models\InventoryItem;
use App\Models\Order;
use App\Models\Payment;
use App\Support\LocalTime;
use Illuminate\Http\Request;

class DashboardController extends Controller {
 public function index(Request $request) {
  $user=$request->user()->loadMissing('business','branch');
  $branch=app(\App\Services\ActiveBranchContext::class)->id($request);
  $orders=Order::where('business_id',$user->business_id)->when($branch,fn($q)=>$q->where('branch_id',$branch));
  $payments=Payment::whereHas('order',fn($q)=>$q->where('business_id',$user->business_id)->when($branch,fn($q)=>$q->where('branch_id',$branch)));
  $expenses=Expense::where('business_id',$user->business_id)->when($branch,fn($q)=>$q->where('branch_id',$branch));
  $stock=InventoryItem::where('business_id',$user->business_id)->when($branch,fn($q)=>$q->where('branch_id',$branch));
  // Hari operasional WIB; batas dikonversi ke UTC untuk kolom TIMESTAMP.
  [$todayStart,$todayEnd]=LocalTime::dayBounds();
  $today=LocalTime::today();
  $stats=[
   ['label'=>'Pesanan hari ini','value'=>(clone $orders)->whereBetween('created_at',[$todayStart,$todayEnd])->count()],
   ['label'=>'Sedang diproses','value'=>(clone $orders)->where('status','processing')->count()],
   ['label'=>'Siap diambil','value'=>(clone $orders)->where('status','ready')->count()],
   ['label'=>'Belum lunas','value'=>(clone $orders)->where('status','!=','cancelled')->whereDoesntHave('payment',fn($q)=>$q->where('status','paid'))->count()],
   ['label'=>'Pesanan terlambat','value'=>(clone $orders)->whereIn('status',['received','processing'])->where('estimated_at','<',now())->count()],
   ['label'=>'Stok menipis','value'=>(clone $stock)->whereColumn('quantity','<=','minimum_quantity')->count()],
   ['label'=>'Pembayaran diterima hari ini','value'=>'Rp '.number_format((clone $payments)->where('status','paid')->whereBetween('paid_at',[$todayStart,$todayEnd])->sum('amount'),0,',','.')],
   // expense_date adalah kolom DATE murni: bandingkan dengan tanggal WIB apa adanya.
   ['label'=>'Pengeluaran hari ini','value'=>'Rp '.number_format((clone $expenses)->whereDate('expense_date',$today)->sum('amount'),0,',','.')],
  ];
  if($user->isOwner())array_unshift($stats,['label'=>'Cabang aktif','value'=>$user->business->branches()->where('is_active',true)->when($branch,fn($q)=>$q->whereKey($branch))->count()]);
  else $stats[]=['label'=>'Shift berjalan','value'=>app(\App\Services\ActiveBranchContext::class)->scope(CashShift::query(),$request)->where('cashier_id',$user->id)->where('status','open')->exists()?'Aktif':'Belum dibuka'];
  $recent=(clone $orders)->with('customer')->latest()->limit(5)->get();
  $overdue=(clone $orders)->with('customer','branch')->whereIn('status',['received','processing'])->whereNotNull('estimated_at')->where('estimated_at','<',now())->orderBy('estimated_at')->limit(3)->get();
  $ready=(clone $orders)->with('customer','branch')->where('status','ready')->oldest('updated_at')->limit(3)->get();
  $lowStock=(clone $stock)->with('branch')->whereColumn('quantity','<=','minimum_quantity')->orderBy('quantity')->limit(3)->get();

  // Pembayaran yang sudah diterima, mengikuti usaha dan cabang aktif. Bukan omzet pesanan.
  $revenueHistory=[];
  $maxRevenue=0;
  if($user->isOwner()){
   /* Periode 7 hari mengikuti hari operasional WIB, bukan UTC. */
   $dates=LocalTime::lastDays(7);
   [$rangeStart,$rangeEnd]=LocalTime::periodBounds($dates[0],$dates[6]);
   $byDate=(clone $payments)->where('status','paid')->whereBetween('paid_at',[$rangeStart,$rangeEnd])
    ->get(['paid_at','amount'])
    ->groupBy(fn($payment)=>LocalTime::toDate($payment->paid_at));
   foreach($dates as $day){
    $date=\Illuminate\Support\Carbon::parse($day,LocalTime::TZ);
    $total=(float)($byDate->get($day)?->sum('amount')??0);
    $revenueHistory[]=['day'=>$date->locale('id')->translatedFormat('D'),'dayName'=>$date->locale('id')->translatedFormat('l'),'date'=>$date->locale('id')->translatedFormat('d F Y'),'iso'=>$day,'total'=>$total];
    $maxRevenue=max($maxRevenue,$total);
   }
  }
  return view('dashboard.index',compact('user','stats','recent','overdue','ready','lowStock','revenueHistory','maxRevenue'));
 }
}
