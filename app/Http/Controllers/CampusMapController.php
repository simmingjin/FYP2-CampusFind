<?php

namespace App\Http\Controllers;


use App\Models\LostItem;
use App\Models\FoundItem;

class CampusMapController extends Controller
{
    public function index()
    {
        // Campus map coordinates (percentage)
        $locations = [
            'TCM Building' => ['x' => 28, 'y' => 10],
            'Lecturer Hostel' => ['x' => 47, 'y' => 12],
            'Car Park B' => ['x' => 22, 'y' => 28],
            'Library' => ['x' => 48, 'y' => 29],
            'Computer Lab' => ['x' => 48, 'y' => 35],
            'Car Park C' => ['x' => 70, 'y' => 26],
            'Multi-Purpose Hall' => ['x' => 22, 'y' => 49],
            'Main Building' => ['x' => 48, 'y' => 53],
            'Field' => ['x' => 63, 'y' => 52],
            'Sport Facilities' => ['x' => 86, 'y' => 50],
            'IEB Building' => ['x' => 17, 'y' => 72],
            'Canteen' => ['x' => 48, 'y' => 76],
            'Student Hostel' => ['x' => 28, 'y' => 88],
            'Garden' => ['x' => 62, 'y' => 86],
        ];

        $lostItems = LostItem::whereNotNull('location')
            ->latest()
            ->get()
            ->map(function ($item) use ($locations) {

                $coordinate = $locations[$item->location] ?? null;

                return [
                    'id' => $item->id,
                    'item_name' => $item->item_name,
                    'category' => $item->category,
                    'location' => $item->location,
                    'date' => $item->lost_date,
                    'x' => $coordinate['x'] ?? null,
                    'y' => $coordinate['y'] ?? null,
                ];
            });

            $foundItems = FoundItem::whereNotNull('location')
            ->where('status', 'available')
            ->latest()
            ->get()
            ->map(function ($item) use ($locations) {

                $coordinate = $locations[$item->location] ?? null;

                return [
                    'id' => $item->id,
                    'item_name' => $item->item_name,
                    'category' => $item->category,
                    'location' => $item->location,
                    'date' => $item->found_date,
                    'x' => $coordinate['x'] ?? null,
                    'y' => $coordinate['y'] ?? null,
                ];
            });

        return view(
            'campus_map.index',
            compact('lostItems', 'foundItems')
        );
    }
}
