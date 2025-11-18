<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Task;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasUlids, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id';

    // ulid stuff
    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = ['email', 'username', 'password'];
    protected $hidden = ['password', 'remember_token'];

    public function list(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
