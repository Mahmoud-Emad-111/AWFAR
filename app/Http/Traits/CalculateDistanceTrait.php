<?php

namespace App\Http\Traits;

use Illuminate\Support\Facades\DB;

trait CalculateDistanceTrait{



    public function nearDrivers($lang,$lat,$distance){
        $data = DB::table("drivers")
        ->select("drivers.id"
            ,DB::raw("6371 * acos(cos(radians(" . $lat . "))
            * cos(radians(drivers.latitude))
            * cos(radians(drivers.longitude) - radians(" . $lang. "))
            + sin(radians(" .$lat. "))
            * sin(radians(drivers.latitude))) AS distance"))

            ->havingRaw("distance  <  ".$distance)

            ->get();

      return  $data;

    }



}
