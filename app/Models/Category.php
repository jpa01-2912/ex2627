<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    public function users() { return $this->belongsToMany(User::class)->withPivot('description', 'status', 'priority')->withTimestamps(); }

    // Binding personalitzat: cerca per ID o per name
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where(ctype_digit((string) $value) ? 'id' : 'name', $value)->firstOrFail();
    }
}
