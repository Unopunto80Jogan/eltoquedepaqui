<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Client extends Model {
    protected $fillable = ['name','phone','notes','chest','waist','hips','length'];
    public function jobs() { return $this->hasMany(Job::class); }
}
