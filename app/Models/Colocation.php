<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colocation extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'status',
        'owner_id'
    ];
    protected $cast = [
        'created_at' => 'datetime',
    ];
    protected $table = 'colocations';
    public function members()
    {
        return $this->belongsToMany(User::class)
            ->withPivot('role', 'joined_at', 'left_at')
            ->withTimestamps();
    }
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
    public static function create(array $attributes = [])
    {
        $colocation = new self($attributes);
        $colocation->save();
        return $colocation;
    }
    public function activeMembers()
    {
        return $this->members()->wherePivot('left_at', null);
    }
    public function category()
    {
        return $this->hasMany(category::class);
    }
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
    public function quiDoitAQui()
    {
        return $this->hasMany(QuiDoitAQui::class);
    }
}
