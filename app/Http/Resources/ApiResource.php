<?php

namespace App\Http\Resources;

use DateTimeInterface;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Базовый ресурс API: общий формат дат.
 * По спецификации — ISO-8601 с миллисекундами в UTC: 2032-01-31T21:59:35.000Z
 */
abstract class ApiResource extends JsonResource
{
    protected function iso(?DateTimeInterface $date): ?string
    {
        return $date?->setTimezone(new \DateTimeZone('UTC'))->format('Y-m-d\TH:i:s.v\Z');
    }
}
