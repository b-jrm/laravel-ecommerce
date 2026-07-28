<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Continent extends Model
{
    use HasFactory;

    protected $table = "continents";
    protected $primaryKey = 'continent_id';

    protected $fillable = [
        'name',
    ];

    protected $alias = [
        'continent_id' => 'id',
        'name' => 'nombre',
    ];

    public $timestamps = false;

    public function getAlias(){
        
        foreach($this->attributes as $attribute => $value){
            if( !empty($this->alias[$attribute]) ){
                unset($this->attributes[$attribute]);
                $this->attributes[$this->alias[$attribute]] = $value;
            }
        }
        
    }
}
