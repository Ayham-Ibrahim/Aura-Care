<?php

namespace App\Services;

use App\Models\ManageSubservice;
use App\Models\Subservice;
use App\Models\Service;

class SubserviceService extends Service
{
    public function getAllSubservices()
    {
        return Subservice::select('id', 'name', 'service_id', 'center_id')
            ->with('service:id,name', 'center:id,name')
            ->get();
    }

    /**
     * Return subservices grouped by their parent main service
     *
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getSubservicesGroupedByService()
    {
        return Service::select('id', 'name', 'image')
            ->with(['subservices' => function ($q) {
                $q->select('id', 'name', 'service_id', 'center_id')->with('center:id,name')->orderBy('name');
            }])
            ->orderBy('name')
            ->get();
    }

    public function getSubservicesByServiceForUser($serviceId)
    {
        return Subservice::where('service_id', $serviceId)
            ->select('id', 'name')
            ->get();
    }

    public function getSubservicesByIdForUser(ManageSubservice $manageSubservice)
    {
        $manageSubservice->load(['subservice:id,name', 'images', 'offers' => function ($query) {
            $query->with('manageSubservices')->where('from', '<=', now())
                ->where('to', '>=', now());
        }]);
        $offer = $manageSubservice->offers->map(function ($offer) use ($manageSubservice) {
            $count = $offer->manageSubservices->count();
            if ($count == 1) {
                return $offer;
            }
        })->filter()->first();
        $has_offer = false;
        if ($offer) {
            $has_offer = true;
        }

        $has_points = $manageSubservice->activating_points && $manageSubservice->points > 0 && $manageSubservice->from <= now() && $manageSubservice->to >= now();
        return [
            'id' => $manageSubservice->id,
            'name' => $manageSubservice->subservice->name,
            'price' => $manageSubservice->price,
            'is_active' => $manageSubservice->is_active,
            'has_points' => $has_points,
            'activating_points' => $manageSubservice->activating_points,
            'points' => $manageSubservice->points,
            'from' => $manageSubservice->from,
            'to' => $manageSubservice->to,
            'description' => $manageSubservice->description,
            'completion_time' => $manageSubservice->completion_time,
            'equipment' => $manageSubservice->equipment,
            'has_offer' => $has_offer,
            'offer' => $has_offer ? [
                'id' => $offer->id,
                'discount_value' => $offer->discount_value,
                'from' => $offer->from,
                'to' => $offer->to,
                'image' => $offer->image,
                'description' => $offer->description,
            ] : null,
            'images' => $manageSubservice->images->map(function ($image) {
                return [
                    'id' => $image->id,
                    'image' => $image->image,
                ];
            }),
        ];
    }
}
