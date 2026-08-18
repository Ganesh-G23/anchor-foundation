<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait HasGeoLocation
{
    public function scopeDistanceFrom(Builder $query, $latitude, $longitude, $unit = 'km')
    {
        $earthRadius = $unit === 'km' ? 6371 : 3959;

        if ($query->getQuery()->columns === null) {
            $query->select($this->getTable() . '.*');
        } else {
            $query->select($query->getQuery()->columns);
        }

        // Use selectRaw and pass bindings as array

        $qu = $query->selectRaw("
            ROUND((
                {$earthRadius} * acos(
                    cos(radians(?)) *
                    cos(radians(latitude)) *
                    cos(radians(longitude) - radians(?)) +
                    sin(radians(?)) *
                    sin(radians(latitude))
                )
            ), 2) AS distance
        ", [
            $latitude, $longitude, $latitude, // for distance
        ]);

        return $qu;
    }

    public function scopeWithinRadius($query, $latitude, $longitude, $radius, $unit = 'km')
    {
        return $query->distanceFrom($latitude, $longitude, $unit)->having('distance', '<=', $radius);
    }
}
