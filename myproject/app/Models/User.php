<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'User_ID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = 'Created_At';
    const UPDATED_AT = 'Updated_At';

    protected $fillable = [
        'User_ID',
        'First_Name',
        'Middle_Name',
        'Surname',
        'Suffix_Name',
        'Email',
        'User_Address',
        'Phone_Number',
        'Password',
        'User_Role_ID',
        'LGU_ID',
        'Created_At',
        'Updated_At',
        'Failed_Attempt_Count',
        'Locked_Until',
        'Account_Status',
    ];

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'Created_At' => 'datetime',
            'Updated_At' => 'datetime',
            'Locked_Until' => 'datetime',
            'Password' => 'hashed',
        ];
    }

    public function getAuthPassword(): string
    {
        return $this->Password;
    }

    // relationships

    public function role(): BelongsTo
    {
        return $this->belongsTo(UserRole::class, 'User_Role_ID', 'User_Role_ID');
    }

    public function lgu(): BelongsTo
    {
        return $this->belongsTo(LGU::class, 'LGU_ID', 'LGU_ID');
    }
    
}
