<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Benefit extends Model
{
    protected $guarded=['id'];


    //------------------- Functions -------------------------------------//

        
        public static function activeBenefitForMeter(int $meterId): ?self
        {
            return static::where('estado_subsidio', 'VIGENTE')
                ->where('meter_id',$meterId)
                ->first();
        }

}
