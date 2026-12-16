<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = ['role_id', 'first_name', 'last_name', 'dni', 'phone', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed'];
    }

    protected function firstName(): Attribute { return Attribute::make(set: fn ($v) => mb_strtoupper($v)); }
    protected function lastName(): Attribute { return Attribute::make(set: fn ($v) => mb_strtoupper($v)); }
    protected function email(): Attribute { return Attribute::make(set: fn ($v) => mb_strtolower($v)); }
    // Perquè les vistes de Breeze continuïn funcionant
    protected function name(): Attribute { return Attribute::make(get: fn () => "$this->first_name $this->last_name"); }

    public function role() { return $this->belongsTo(Role::class); }
    public function categories() { return $this->belongsToMany(Category::class)->withPivot('description', 'status', 'priority')->withTimestamps(); }

    // Binding personalitzat: cerca per ID o per email
    public function resolveRouteBinding($value, $field = null)
    {
        return $this->where(ctype_digit((string) $value) ? 'id' : 'email', mb_strtolower($value))->firstOrFail();
    }
}
