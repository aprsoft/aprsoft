<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Freshwork\ChileanBundle\Rut;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $guarded = ['id'];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // 'password' => 'hashed',
        ];
    }

  

    //------------------ Accesor/Mutator --------------------//

	public function getFullNameAttribute() 
    {
		return $this->name.' '. $this->first_surname.' '. $this->second_surname;
	}

	public function getRutFormatAttribute()
    {
        return Rut::parse($this->rut)->format();
    }

	public function setRutAttribute($value)
    {     
        $this->attributes['rut'] = Rut::parse($value)->normalize();
		// Rut::parse('12.345.678-5')->normalize(); //return '123456785'
    }

}
