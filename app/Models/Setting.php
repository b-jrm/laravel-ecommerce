<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $table = "settings";
    protected $primaryKey = 'setting_id';

    protected $fillable = [
        'name_store',
        'logo_store',
        'language_id',
        'currency_id',
    ];

    public $timestamps = false;

    public function language(): HasOne
    {
        return $this->hasOne(Language::class, 'language_id');
    }

    public function currency(): HasOne
    {
        return $this->hasOne(Currency::class, 'currency_id');
    }
}
