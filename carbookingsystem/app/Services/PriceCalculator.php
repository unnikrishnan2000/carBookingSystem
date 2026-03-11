<?php

namespace App\Services;

use Carbon\Carbon;

class PriceCalculator
{

    public static function calculate($pricePerDay, $startDate, $endDate)
    {

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);

        $days = $start->diffInDays($end) + 1;

        $total = $days * $pricePerDay;

        $weekendDays = 0;

        for($date = $start; $date->lte($end); $date->addDay()){

            if($date->isSaturday() || $date->isSunday()){
                $weekendDays++;
            }
        }

        $weekendPrice = $weekendDays * $pricePerDay;

        $discount = $weekendPrice * 0.10;

        return $total - $discount;
    }
}