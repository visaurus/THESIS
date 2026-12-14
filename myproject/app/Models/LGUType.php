<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LGUType extends Model
{

    protected $table = 'lgu_types';
    protected $primaryKey = 'LGU_Type_ID';
    public $incrementing = true;
    protected $keyType = 'int';

    const CREATED_AT = null;
    const UPDATED_AT = null;

    protected $fillable = [
        'Type_Name'
    ];

    // relationships

    public function lgus(): HasMany
    {
        return $this->hasMany(LGU::class, 'LGU_Type_ID', 'LGU_Type_ID');
    }



    //
}
