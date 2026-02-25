<?php

namespace App\Models;

use App\Traits\HasHashId;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Laratrust\Traits\HasRolesAndPermissions;
use Laratrust\Traits\LaratrustUserTrait;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasHashId, HasApiTokens, HasFactory, Notifiable, Notifiable, HasRolesAndPermissions;

    protected $fillable = [
        'tenant_id', 'name', 'email', 'password', 'type', 'image', 'locale', 'dark_mode', 'menu_collapsed',
    ];

    protected $appends = ['image_path'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts()
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];

    }//end of casts

    //atr
    public function getNameAttribute($value)
    {
        return ucfirst($value);

    }// end of getNameAttribute

    public function getImagePathAttribute()
    {
        if ($this->image) {
            return Storage::url('uploads/' . $this->image);
        }

        return asset('images/default.jpg');

    }// end of getImagePathAttribute

    //scope
    public function scopeWhenRoleId($query, $roleId)
    {
        return $query->when($roleId, function ($q) use ($roleId) {

            return $q->whereHas('roles', function ($qu) use ($roleId) {

                return $qu->where('id', $roleId);

            });

        });

    }// end of scopeWhenRoleId

    //rel
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);

    }// end of tenant

    //fun
    public function receivesBroadcastNotificationsOn()
    {
        return 'users.' . $this->hash_id;
    }

    protected static function booted()
    {
        // static::created(function ($user) {
        //     $user->api_token = Str::random(60);
        //     $user->save();
        // });

    }//end of booted

}//end of model
