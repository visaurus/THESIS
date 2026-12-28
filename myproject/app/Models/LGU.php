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
    
    // removed the const created at and updated at
    public $timestamps = false;

    protected $fillable = [
        'LGU_ID',
        'LGU_Name',
        'LGU_Telephone_Number',
        'Income_Class',
        'LGU_Type_ID',
        'LGU_Parent_ID',
    ];

    // relationships

    public function type(): BelongsTo
    {
        return $this->belongsTo(LGUType::class, 'LGU_Type_ID', 'LGU_Type_ID');
    }

    public function parentLgu(): BelongsTo
    {
        return $this->belongsTo(self::class, 'LGU_Parent_ID', 'LGU_ID');
    }

    public function childLgus(): HasMany
    {
        return $this->hasMany(self::class, 'LGU_Parent_ID', 'LGU_ID');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'LGU_ID', 'LGU_ID');
    }


    //
}
