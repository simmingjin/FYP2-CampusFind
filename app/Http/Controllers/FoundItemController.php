<?php

namespace App\Http\Controllers;

use App\Models\FoundItem;
use App\Models\Claim;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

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
            'item_name' => 'required|string|max:255',
            'category' => 'required|string',
            'location' => 'required|string',
            'description' => 'required|string',
            'storage_location' => 'required|string',
            'found_date' => ['required', 'date','before_or_equal:' . Carbon::now('Asia/Kuala_Lumpur')->toDateString()
],
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
        ]);

        $imagePath = $request->file('image')
            ->store('found_items', 'public');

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
    // Only the original owner can edit this item
    abort_unless(
        (int) $foundItem->user_id === (int) auth()->id(),
        403
    );

    return view('found_items.edit', compact('foundItem'));
}

    /**
     * Update the specified resource.
     */
    public function update(Request $request, FoundItem $foundItem)
{

 abort_unless(
        (int) $foundItem->user_id === (int) auth()->id(),
        403
    );

    $data = $request->validate([
        'item_name' => 'required|string|max:255',
        'category' => 'required|string',
        'location' => 'required|string',
        'description' => 'required|string',
        'storage_location' => 'required|string',
        'found_date' => [
            'required',
            'date',
            'before_or_equal:' . Carbon::now('Asia/Kuala_Lumpur')->toDateString()
        ],
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
    ]);


        // Keep the old image path.
        $oldImagePath = $foundItem->image;

        // Upload a new image only if the user selected one.
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')
                ->store('found_items', 'public');
        }

        // Update the database first.
        $foundItem->update($data);

        // Delete the old image after successful database update.
        if ($request->hasFile('image') && $oldImagePath) {
            Storage::disk('public')->delete($oldImagePath);
        }

        // Redirect to Found Item Details page.
        return redirect()
            ->route('found-items.show', $foundItem->id)
            ->with('success', 'Found item updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    
    public function destroy(FoundItem $foundItem)
{
    // Only the original owner can cancel this report
    abort_unless(
        (int) $foundItem->user_id === (int) auth()->id(),
        403
    );

    // Delete the stored image
    if ($foundItem->image) {
        Storage::disk('public')->delete($foundItem->image);
    }

    // Delete the database record
    $foundItem->delete();

    return redirect()
        ->route('found-items.index')
        ->with('success', 'Found item report cancelled successfully.');
}

}
