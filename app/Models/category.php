<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $fillable = ['name', 'colocation_id'];

    public function colocation()
    {
        return $this->belongsTo(Colocation::class);
    }
    public function create(array $attributes)
    {
        return static::create($attributes);
    }
}
