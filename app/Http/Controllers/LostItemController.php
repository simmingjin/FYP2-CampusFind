<?php

namespace App\Http\Controllers;

use App\Models\LostItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class LostItemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
{
    $query = LostItem::query();

    if($request->search)
    {
        $query->where(
            'item_name',
            'like',
            '%'.$request->search.'%'
        );
    }

    if($request->category)
    {
        $query->where(
            'category',
            $request->category
        );
    }

    if($request->location)
    {
        $query->where(
            'location',
            $request->location
        );
    }

    $items = $query->latest()->get();

    return view(
        'lost_items.index',
        compact('items')
    );
}
    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    return view('lost_items.create');
}

    /**
     * Store a newly created resource in storage.
     */
  
public function store(Request $request)
{
    // Validate Lost Item Information
    $request->validate([
        'item_name'   => 'required|string|max:255',
        'category'    => 'required|string',
        'description' => 'required|string',
        'location'    => 'required|string',
        'lost_date' => ['required','date','before_or_equal:' . Carbon::now('Asia/Kuala_Lumpur')->toDateString()
],
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
    ]);

    // Upload Image
    $imagePath = $request->file('image')
                         ->store('lost_items', 'public');

    // Save Lost Item
    $lostItem = LostItem::create([

        'user_id'     => auth()->id(),
        'item_name'   => $request->item_name,
        'category'    => $request->category,
        'description' => $request->description,
        'location'    => $request->location,
        'lost_date'   => $request->lost_date,
        'image'       => $imagePath

    ]);

    // Redirect with Success Popup Data
    return redirect()
        ->route('lost-items.create')
        ->with('lost_item_saved', [
            'item_name' => $lostItem->item_name,
            'location'  => $lostItem->location,
        ]);
}

    public function show(LostItem $lostItem)
{
    return view(
        'lost_items.show',
        compact('lostItem')
    );
}
    /**
     * Show the form for editing the specified resource.
     */
   public function edit(LostItem $lostItem)
{
    // Only the original owner can edit this item
    abort_unless(
        (int) $lostItem->user_id === (int) auth()->id(),
        403
    );

    return view('lost_items.edit', compact('lostItem'));
}

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, LostItem $lostItem)
{

    // Only the original owner can update this item
    abort_unless(
        (int) $lostItem->user_id === (int) auth()->id(),
        403
    );

    $data = $request->validate([
        'item_name' => 'required|string|max:255',
        'category' => 'required|string',
        'description' => 'required|string',
        'location' => 'required|string',
        'lost_date' => [
            'required',
            'date',
            'before_or_equal:' . Carbon::now('Asia/Kuala_Lumpur')->toDateString()
        ],
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:10240',
    ]);

    // Keep the old image path.
    $oldImagePath = $lostItem->image;

    // Upload a new image only if the user selected one.
    if ($request->hasFile('image')) {

        $data['image'] = $request->file('image')
            ->store('lost_items', 'public');
    }

        // Update database first.
    $lostItem->update($data);

    // Delete old image after successful database update.
    if ($request->hasFile('image') && $oldImagePath) {
        Storage::disk('public')->delete($oldImagePath);
    }

    // Redirect to Lost Item Details page.
    return redirect()
        ->route('lost-items.show', $lostItem->id)
        ->with('success', 'Lost item updated successfully.');
}
    /**
     * Remove the specified resource from storage.
     */
   
     public function destroy(LostItem $lostItem)
{
    // Only the original owner can cancel this report
    abort_unless(
        (int) $lostItem->user_id === (int) auth()->id(),
        403
    );

    // Delete the stored image
    if ($lostItem->image) {
        Storage::disk('public')->delete($lostItem->image);
    }

    // Delete the database record
    $lostItem->delete();

    return redirect()
        ->route('lost-items.index')
        ->with('success', 'Lost item report cancelled successfully.');
}
}
