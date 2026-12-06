<?php
namespace App\Http\Controllers;
use App\Models\CashShift;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class CashShiftController extends Controller {
 private function scoped(Request $request){
  return app(\App\Services\ActiveBranchContext::class)->scope(CashShift::query(),$request);
 }
 public function index(Request $request){
  $query=$this->scoped($request)->when($request->user()->isCashier(),fn($q)=>$q->where('cashier_id',$request->user()->id));
  $shifts=$query->with(['branch','cashier'])->latest()->paginate(15);
  $open=$request->user()->isCashier()?$this->scoped($request)->where('cashier_id',$request->user()->id)->where('status','open')->first():null;
  $liveCash=[];
  // Read-only receipt aggregates, never recompute or persist a final shift balance.
  $active=$shifts->getCollection()->where('status','open')->keyBy('id');
  if($open)$active->put($open->id,$open);
  foreach($active as $shift){
   $totals=$shift->paidCashPayments()->selectRaw('COUNT(*) as receipt_count, COALESCE(SUM(amount),0) as receipt_total')->first();
   $liveCash[$shift->id]=['cash'=>(float)$totals->receipt_total,'count'=>(int)$totals->receipt_count,
    'expected'=>round((float)$shift->opening_cash+(float)$totals->receipt_total,2),
    'unreviewed'=>$shift->unreviewedHistoricalCash()->exists()];
  }
  return view('shifts.index',compact('shifts','open','liveCash'));
 }
 public function store(Request $request){
  abort_unless($request->user()->isCashier(),403);
  $data=$request->validate(['opening_cash'=>['required','numeric','min:0','max:999999999999.99','decimal:0,2']]);
  DB::transaction(function()use($request,$data){
   $user=$request->user();
   $user=\App\Models\User::whereKey($user->id)->lockForUpdate()->firstOrFail();
   abort_unless($user->branch?->is_active,403);
   if(CashShift::where('cashier_id',$user->id)->where('status','open')->exists()) throw ValidationException::withMessages(['opening_cash'=>'Kamu masih memiliki shift yang terbuka.']);
   $shift=CashShift::create(['business_id'=>$user->business_id,'branch_id'=>$user->branch_id,'cashier_id'=>$user->id,'opening_cash'=>$data['opening_cash'],'opened_at'=>now(),'status'=>'open']);
   AuditLog::create(['business_id'=>$user->business_id,'user_id'=>$user->id,'action'=>'shift.opened','subject_type'=>'cash_shift','subject_id'=>$shift->id,'details'=>['branch_id'=>$shift->branch_id,'opening_cash'=>$shift->opening_cash]]);
  });
  return back()->with('success','Shift berhasil dibuka.');
 }
 public function close(Request $request,int $shift){
  abort_unless($request->user()->isCashier(),403);
  $data=$request->validate(['closing_cash'=>['required','numeric','min:0','max:999999999999.99','decimal:0,2'],'notes'=>['nullable','string','max:2000']]);
  DB::transaction(function()use($request,$shift,$data){
   $s=$this->scoped($request)->lockForUpdate()->findOrFail($shift);
   abort_unless($s->cashier_id===$request->user()->id && $s->status==='open',403);
   // Jangan tutup dengan angka lebih kecil jika shift lama masih memuat
   // pembayaran sebelum pengaitan shift diperkenalkan. Tidak menebak pemiliknya.
   $unassigned=$s->unreviewedHistoricalCash()->exists();
   if($unassigned) throw ValidationException::withMessages(['closing_cash'=>'Ada pembayaran tunai lama tanpa shift pada periode ini. Minta Pemilik merekonsiliasi data sebelum menutup shift.']);
   $cash=$s->paidCashPayments()->selectRaw('COALESCE(SUM(amount),0) AS total')->lockForUpdate()->first()->total;
   $expected=\Brick\Math\BigDecimal::of($s->opening_cash)->plus($cash);
   if($expected->isGreaterThan('999999999999.99')) throw ValidationException::withMessages(['closing_cash'=>'Saldo kas yang diharapkan melebihi batas nominal shift. Hubungi Pemilik.']);
   $difference=\Brick\Math\BigDecimal::of($data['closing_cash'])->minus($expected);
   $s->update(['closing_cash'=>$data['closing_cash'],'expected_cash'=>(string)$expected,'difference'=>(string)$difference,'status'=>'submitted','closed_at'=>now(),'notes'=>$data['notes']??null]);
   AuditLog::create(['business_id'=>$s->business_id,'user_id'=>$request->user()->id,'action'=>'shift.closed','subject_type'=>'cash_shift','subject_id'=>$s->id,'details'=>['branch_id'=>$s->branch_id,'expected_cash'=>$s->expected_cash,'closing_cash'=>$s->closing_cash,'difference'=>$s->difference]]);
  });
  return back()->with('success','Penutupan shift berhasil dikirim untuk ditinjau.');
 }
 public function review(Request $request,int $shift){
  abort_unless($request->user()->isOwner(),403);
  DB::transaction(function()use($request,$shift){
   $s=$this->scoped($request)->lockForUpdate()->findOrFail($shift);
   abort_unless($s->status==='submitted',422);
   $s->update(['status'=>'reviewed','reviewed_by'=>$request->user()->id]);
   AuditLog::create(['business_id'=>$s->business_id,'user_id'=>$request->user()->id,'action'=>'shift.reviewed','subject_type'=>'cash_shift','subject_id'=>$s->id,'details'=>['branch_id'=>$s->branch_id,'difference'=>$s->difference]]);
  });
  return back()->with('success','Shift selesai ditinjau.');
 }
}
