<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LGU extends Model
{

    protected $table = 'lgu';
    protected $primaryKey = 'LGU_ID';
    public $incrementing = false;
    protected $keyType = 'string';
    
    const CREATED_AT = 'Created_At';
    const UPDATED_AT = 'Updated_At';

    protected $fillable = [
        'LGU_ID',
        'LGU_Name',
        'LGU_Telephone_Number',
        'Income_Class',
        'LGU_Type_ID'
    ];

    // relationships

    public function type(): BelongsTo
    {
        return $this->belongsTo(LGUType::class, 'LGU_Type_ID', 'LGU_Type_ID');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'LGU_ID', 'LGU_ID');
    }


    //
}
