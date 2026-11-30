<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model {
    public const STATUSES=['pending'=>'Menunggu','confirmed'=>'Dikonfirmasi','in_progress'=>'Dikerjakan','completed'=>'Selesai','cancelled'=>'Dibatalkan'];
    public const TRANSITIONS=['pending'=>['confirmed','cancelled'],'confirmed'=>['in_progress','cancelled'],'in_progress'=>['completed','cancelled'],'completed'=>[],'cancelled'=>[]];
    protected $fillable=['code','user_id','service_id','device','complaint','visit_date','estimated_price','status','admin_note'];
    protected function casts(): array {return ['visit_date'=>'date','estimated_price'=>'integer'];}
    public function user(){return $this->belongsTo(User::class);}
    public function service(){return $this->belongsTo(Service::class);}
}
