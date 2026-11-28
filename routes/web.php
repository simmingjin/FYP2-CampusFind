<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LostItemController;
use App\Models\LostItem;
use App\Models\FoundItem;
use App\Http\Controllers\FoundItemController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\AiMatchingController;
use App\Http\Controllers\CampusMapController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\QRCodeController;
use App\Http\Controllers\AdminQRCodeController;
use App\Models\Claim;


Route::get('/', function () {

    $lostCount = LostItem::count();

    // Get Found Item IDs that have already been collected.
    $collectedFoundItemIds = Claim::whereHas(
        'qrCode',
        function ($query) {
            $query->where('collection_status', 'collected');
        }
    )->pluck('found_item_id');

    // Count only Found Items that have not been collected.
    $foundCount = FoundItem::whereNotIn(
        'id',
        $collectedFoundItemIds
    )->count();

    return view(
        'welcome',
        compact(
            'lostCount',
            'foundCount'
        )
    );

});


Route::get('/dashboard', function () {

    $lostCount = LostItem::count();

    // Exclude Found Items that have already been collected.
    $collectedFoundItemIds = \App\Models\Claim::whereHas(
        'qrCode',
        function ($query) {
            $query->where('collection_status', 'collected');
        }
    )->pluck('found_item_id');

    $foundCount = FoundItem::whereNotIn(
        'id',
        $collectedFoundItemIds
    )->count();

    $lostItems = LostItem::latest()
        ->take(5)
        ->get();

    return view(
        'dashboard',
        compact(
            'lostCount',
            'foundCount',
            'lostItems'
        )
    );

})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/my-qr-code/{qrCode}', [QRCodeController::class, 'show'])->name('my-qr-code.show');
});

require __DIR__.'/auth.php';

// Campus Map
Route::middleware(['auth'])->group(function () {
    Route::get('/campus-map', [CampusMapController::class, 'index'])
        ->name('campus-map');
});


Route::middleware(['auth'])->group(function () {

    Route::resource(
        'lost-items',
        LostItemController::class
    );

});

Route::middleware(['auth'])->group(function () {

    Route::get(
        '/lost-items/{lostItem}/ai-matches',
        [AiMatchingController::class, 'show']
    )->name('lost-items.ai-matches');

});

Route::middleware(['auth'])->group(function () {

    Route::resource(
        'found-items',
        FoundItemController::class
    );

    
});

Route::middleware(['auth'])->group(function () {

    // Notification System
Route::get('/notifications', [NotificationController::class, 'index'])
    ->name('notifications.index');

Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
    ->name('notifications.read');

Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
    ->name('notifications.read-all');

    Route::delete('/notifications/clear-all',
    [NotificationController::class, 'clearAll']
)->name('notifications.clear-all');
    
});

Route::middleware(['auth'])->group(function () {
    // Submit a claim for a found item
    Route::post('/found-items/{foundItem}/claims',
        [ClaimController::class, 'store']
    )->name('claims.store');

    // View claims submitted by the logged-in user
    Route::get('/my-claims',
        [ClaimController::class, 'myClaims']
    )->name('my-claims.index');

    Route::delete('/my-claims/{claim}',
    [ClaimController::class, 'destroyMyClaim']
)->name('my-claims.destroy');

});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Admin claim management
        Route::get('/claims',
            [ClaimController::class, 'adminIndex']
        )->name('claims.index');

        // Approve a claim
        Route::patch('/claims/{claim}/approve',
            [ClaimController::class, 'approve']
        )->name('claims.approve');

        // Reject a claim
        Route::patch('/claims/{claim}/reject',
            [ClaimController::class, 'reject']
        )->name('claims.reject');

        // View ownership proof
        Route::get('/claims/{claim}/proof',
            [ClaimController::class, 'proof']
        )->name('claims.proof');

        // Admin QR Code Scanner
        Route::get('/qr-scanner', 
        [AdminQRCodeController::class, 'index']
        )->name('qr-scanner.index');

        // Verify scanned QR Code
        Route::post('/qr-scanner/verify',
        [AdminQRCodeController::class, 'verify']
        )->name('qr-scanner.verify');

        // Confirm item collection
        Route::post('/qr-scanner/confirm',
        [AdminQRCodeController::class, 'confirmCollection']
        )->name('qr-scanner.confirm');

        Route::delete('/claims/{claim}',
        [ClaimController::class, 'adminDestroy']
        )->name('claims.destroy');

        
    });

