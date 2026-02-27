<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuiDoitAQui extends Model
{
    use HasFactory;
    protected $fillable = ['colocation_id', 'doit_paye_id', 'a_user_id', 'montant', 'status'];
    protected $table = 'qui_doit_a_quis';
    public function colocation()
    {
        return $this->belongsTo(Colocation::class);
    }

    public function doitPaye()
    {
        return $this->belongsTo(User::class, 'doit_paye_id');
    }

    public function aUser()
    {
        return $this->belongsTo(User::class, 'a_user_id');
    }
}
