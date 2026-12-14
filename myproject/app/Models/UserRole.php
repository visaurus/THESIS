<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserRole extends Model
{

    protected $table = 'user_roles';
    protected $primaryKey = 'User_Role_ID';
    public $incrementing = false;
    protected $keyType = 'string';

    const CREATED_AT = null;
    const UPDATED_AT = 'Updated_At';

    protected $fillable = [
        'User_Role_ID',
        'Role_Name',
        'Role_Description',
        'Updated_At'
    ];

    // SETTING UP THE RELATIONSHIP 

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'User_Role_ID', 'User_Role_ID');
    }
    //
}
