<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Diagnostic extends Model {
    public const STATUSES = [
        'pending' => 'Menunggu pemeriksaan',
        'reviewing' => 'Sedang diperiksa',
        'reviewed' => 'Sudah diperiksa',
    ];
    protected $fillable = ['diagnostic_code', 'diagnostic_code_id', 'report', 'consented_at', 'status', 'technician_note'];
    protected function casts(): array {
        return ['report' => 'array', 'consented_at' => 'datetime'];
    }
}
