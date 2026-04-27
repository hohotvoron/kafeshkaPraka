<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Employee extends Authenticatable
{
    use HasFactory, HasApiTokens, Notifiable;
    
    protected $table = 'employees';
    public function getAuthIdentifierName()
    {
        return 'login';
    }
    protected $fillable = [
        'name', 'surname', 'patronymic', 'login',
        'password', 'status', 'group',
    ];
    protected $hidden = [
        'password',
    ];
    public function shifts(){
        return $this->belongsToMany(Shift::class, 'shifts_employees');
    }
}
