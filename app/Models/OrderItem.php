<?php
namespace App\Models;
use App\Models\Concerns\ShowsLocalTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class OrderItem extends Model {
 use ShowsLocalTime;
 protected $fillable=['order_id','service_id','service_name','unit','quantity','unit_price','subtotal'];
 protected function casts(): array { return ['quantity'=>'decimal:2','unit_price'=>'decimal:2','subtotal'=>'decimal:2']; }
 public function order(): BelongsTo { return $this->belongsTo(Order::class); }
 public function service(): BelongsTo { return $this->belongsTo(Service::class); }
}
