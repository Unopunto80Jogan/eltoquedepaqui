<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
class Job extends Model implements HasMedia {
    use InteractsWithMedia;
    protected $fillable = ['client_id','title','description','status','price','delivery_date','notes','ready_at','delivered_at'];
    protected $casts = [
        'delivery_date' => 'date',
        'ready_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];
    public function client() { return $this->belongsTo(Client::class); }
}
