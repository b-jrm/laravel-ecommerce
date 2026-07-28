<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submodule extends Model
{
    use HasFactory;

    protected $table = "submodules";
    protected $primaryKey = 'submodule_id';

    protected $fillable = [
        'position',
        'icon',
        'name',
        'route',
        'description',
        'module_id',
        'active',
    ];

    public $timestamps = false;

    public function module(){
        return $this->belongsTo(Module::class, 'module_id', 'module_id');
    }
}
