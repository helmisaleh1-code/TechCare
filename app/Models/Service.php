<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Service extends Model {
    protected $fillable=['name','category','description','price','active'];
    protected function casts(): array {return ['price'=>'integer','active'=>'boolean'];}
}
