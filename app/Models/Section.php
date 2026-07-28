<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $table = "sections";
    protected $primaryKey = 'section_id';

    protected $fillable = [
        'warehouse_id',
        'name',
        'capacity',
        'active',
    ];

    public $timestamps = false;

    public function warehouse(){
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }
}
