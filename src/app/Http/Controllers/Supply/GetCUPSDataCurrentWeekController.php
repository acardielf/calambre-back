<?php

namespace App\Http\Controllers\Supply;

use App\Http\Controllers\Controller;
use App\Models\Measure;
use App\Models\Supply;
use App\Services\API_Response\APISuccess;
use App\Services\ValidateDateInterval;

class GetCUPSDataCurrentWeekController extends AbstractControllerReturnDataForChartsController
{

    public function __invoke(Supply $supply)
    {
        $from = $start ? date_create_immutable_from_format("Y-m-d", $start) : null;
        $to = $end ? date_create_immutable_from_format("Y-m-d H:i:s", $end . " 23:59:59") : null;
        date("m/d/Y", strtotime("last week monday"));
        $this->validateDateInterval->validate($from, $to, 366);

        $measures = Measure::where('supply', $supply->id)
            ->whereBetween('date', [$from->format("Y-m-d"), $to->format("Y-m-d")])
            ->orderBy("startAt", "ASC")
            ->orderBy("hour", "ASC")
            ->get();

        $response = [
            'avg' => round(collect($measures)->avg('value'), 3),
            'max' => round(collect($measures)->max('value'), 3),
            'min' => round(collect($measures)->min('value'), 3),
            'total' => round(collect($measures)->sum('value'), 3),
            'data' => $measures,
        ];


        return response()->json(new APISuccess($response, [$start, $end]));
    }
}
