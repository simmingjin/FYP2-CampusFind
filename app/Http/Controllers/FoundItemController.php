<?php

namespace App\Http\Controllers;

use App\Models\FoundItem;
use App\Models\Claim;
use Illuminate\Http\Request;

class FoundItemController extends Controller
{
    /**
     * Display a listing of available found items.
     */
    public function index(Request $request)
    {
        // Find Found Items whose claims have already been collected.
        $collectedFoundItemIds = Claim::whereHas('qrCode', function ($query) {
            $query->where('collection_status', 'collected');
        })->pluck('found_item_id');

        // Exclude collected items for both Admin and Students.
        $query = FoundItem::whereNotIn('id', $collectedFoundItemIds);

        // Search by item name.
        if ($request->filled('search')) {
            $query->where(
                'item_name',
                'like',
                '%' . $request->search . '%'
            );
        }

        // Filter by category.
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by campus location.
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        $items = $query->latest()->get();

        return view('found_items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('found_items.create');
    }

    /**
     * Store a newly created resource.
     */
    public function store(Request $request)
    {
        $request->validate([
            'item_name' => 'required',
            'category' => 'required',
            'location' => 'required',
            'found_date' => 'required|date|before_or_equal:today',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('found_items', 'public');
        }

        $foundItem = FoundItem::create([
            'user_id' => auth()->id(),
            'item_name' => $request->item_name,
            'category' => $request->category,
            'description' => $request->description,
            'location' => $request->location,
            'storage_location' => $request->storage_location,
            'found_date' => $request->found_date,
            'image' => $imagePath
        ]);

        return redirect()
            ->route('found-items.create')
            ->with('found_item_saved', [
                'storage_location' => $foundItem->storage_location
            ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(FoundItem $foundItem)
    {
        return view('found_items.show', compact('foundItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(FoundItem $foundItem)
    {
        return view('found_items.edit', compact('foundItem'));
    }

    /**
     * Update the specified resource.
     */
    public function update(Request $request, FoundItem $foundItem)
    {
        $data = $request->validate([
            'item_name' => 'required|string|max:255',
            'category' => 'required|string',
            'location' => 'required|string',
            'description' => 'nullable|string',
            'storage_location' => 'nullable|string',
            'found_date' => 'required|date|before_or_equal:today',
        ]);

        $foundItem->update($data);

        return redirect()
            ->route('found-items.index')
            ->with('success', 'Found item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(FoundItem $foundItem)
    {
        $foundItem->delete();

        return redirect()->route('found-items.index');
    }
}
