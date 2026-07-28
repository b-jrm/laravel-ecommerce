<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Document_country extends Model
{
    use HasFactory;

    protected $table = "documents_countries";
    protected $primaryKey = 'document_country_id';

    protected $fillable = [
        'document_id',
        'country_id',
        'active',
    ];

    public $timestamps = false;

    public function documents(): MorphToMany
    {
        return $this->morphToMany(Document::class, 'document_id');
    }

    public function countries(): MorphToMany
    {
        return $this->morphToMany(Country::class, 'country_id');
    }
}
