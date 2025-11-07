<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'parent_id', 'level'];

    public function parent()
    {
        return $this->belongsTo(Activity::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Activity::class, 'parent_id');
    }

    public function organizations()
    {
        return $this->belongsToMany(Organization::class);
    }

    // Рекурсивно получаем всех потомков
    public function getAllDescendants()
    {
        return $this->children()->with('allDescendants');
    }

    public function allDescendants()
    {
        return $this->getAllDescendants()->get()->flatMap(function ($activity) {
            return collect([$activity])->merge($activity->allDescendants());
        });
    }
}