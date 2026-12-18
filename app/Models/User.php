<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Concerns\PunyaPreferensi;

class User extends Authenticatable
{
    use Notifiable, PunyaPreferensi;

    protected $fillable = ['name', 'email', 'password', 'role_id', 'telepon', 'alamat', 'foto'];
    protected $hidden = ['password', 'remember_token'];
    protected function casts(): array { return ['password' => 'hashed']; }
    public function role() { return $this->belongsTo(Role::class); }
}