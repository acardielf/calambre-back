<?php

namespace App\Services;

use App\Exceptions\ErrorDtoFactory;
use App\Exceptions\Type\ApiError;

class SplitDates
{

    protected ValidateDateInterval $validateDateInterval;

    public function __construct(ValidateDateInterval $validateDateInterval)
    {
        $this->validateDateInterval = $validateDateInterval;
    }

    /**
     * @throws ApiError
     */
    public function toArray(?\DateTimeImmutable $start, ?\DateTimeImmutable $end) : array
    {
        $array = [];
        $daysByGroup = 60; //max days interval in Edis

        $this->validateDateInterval->validate($start, $end);

        $i = 0;

        do {
            $nStart = $start->add(new \DateInterval('P' . ($i * $daysByGroup) . 'D'));
            $tempEnd = $start->add(new \DateInterval('P' . (($i * $daysByGroup) + ($daysByGroup - 1)) . 'D'));
            $nEnd = ($tempEnd > $end) ? $end : $tempEnd;

            $array[] = [
                "start" => $nStart,
                "end" => $nEnd,
            ];

            $i++;
        } while ($nEnd < $end);


        return $array;

    }
}
