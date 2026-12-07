<?php
namespace App\Models;
use App\Models\Concerns\ShowsLocalTime;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
class BusinessSetting extends Model {
 use ShowsLocalTime;
    protected $fillable = ['business_id','timezone','currency','tax_enabled','tax_rate','qris_image_path'];
    protected function casts(): array { return ['tax_enabled'=>'boolean','tax_rate'=>'decimal:2']; }
    public function business(): BelongsTo { return $this->belongsTo(Business::class); }
    public function qrisDataUri(): ?string {
        $path = $this->qris_image_path;
        if (! $path || ! preg_match('~^qris/'.preg_quote((string) $this->business_id, '~').'/[a-zA-Z0-9_-]+\\.(?:png|jpe?g|webp)$~', $path)
            || ! Storage::disk('local')->exists($path)) return null;
        $mime = Storage::disk('local')->mimeType($path);
        if (! in_array($mime, ['image/png','image/jpeg','image/webp'], true)) return null;
        return 'data:'.$mime.';base64,'.base64_encode(Storage::disk('local')->get($path));
    }
}
