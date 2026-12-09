<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Machine extends Model
{
    //
    public function personne():BelongsTo{
        return $this-> belongsTo(Personne::class);
    }
    public function interventions():HasMany{
        return $this->hasMany(Intervention::class);
    }
}
