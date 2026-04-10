<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PriceController;
use App\Models\PriceLog;
use App\Models\AffiliateLink;
use App\Models\AffiliateClickLog;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public API endpoints with rate limiting (100 req/min per IP)
Route::middleware('throttle:100,1')->group(function () {
    // Price endpoints
    Route::get('/prices', [PriceController::class, 'index']);
    Route::get('/prices/{provider}/{type}', [PriceController::class, 'show']);
    Route::get('/market-news', [\App\Http\Controllers\MarketNewsController::class, 'index']);

    // Chart endpoints
    Route::get('/charts/{period}', function (Request $request, $period) {
        $validated = $request->validate([
            'period' => 'in:7d,30d,365d',
        ]);

        $days = match($period) {
            '7d' => 7,
            '30d' => 30,
            '365d' => 365,
            default => 7,
        };

        $endDate = today();
        $hasDataToday = PriceLog::where('effective_date', $endDate)->exists();
        
        if (!$hasDataToday) {
            $latest = PriceLog::max('effective_date');
            if ($latest) {
                $endDate = \Illuminate\Support\Carbon::parse($latest)->startOfDay();
            }
        }

        $startDate = (clone $endDate)->subDays($days);
        $prices = PriceLog::with(['provider', 'type'])
            ->whereBetween('effective_date', [$startDate, $endDate])
            ->orderBy('effective_date')
            ->get();

        // Group by date
        $groupedByDate = collect($prices)->groupBy(function ($price) {
            return $price->effective_date->toDateString();
        });

        $chartData = [];
        foreach ($groupedByDate as $date => $dayPrices) {
            $item = ['date' => $date];
            
            // For a daily chart, we take the average price of each type across providers
            $groupedByType = collect($dayPrices)->groupBy(function($p) { return $p->type->name; });
            
            foreach ($groupedByType as $typeName => $typePrices) {
                // Get average price across all providers for this type on this day
                $avgPrice = $typePrices->avg('price');
                $item[$typeName] = round($avgPrice, 2);
            }
            $chartData[] = $item;
        }

        // Sort by date ascending to ensure proper charting
        usort($chartData, function($a, $b) {
            return strtotime($a['date']) - strtotime($b['date']);
        });

        return response()->json($chartData);
    });

    // Calculator endpoint
    Route::post('/calculator', function (Request $request) {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'type' => 'required|in:baht,liters',
            'provider_id' => 'required|exists:oil_providers,id',
            'type_id' => 'required|exists:oil_types,id',
        ]);

        $targetDate = today();
        $hasDataToday = PriceLog::where('effective_date', $targetDate)->exists();
        
        if (!$hasDataToday) {
            $latest = PriceLog::max('effective_date');
            if ($latest) {
                $targetDate = \Illuminate\Support\Carbon::parse($latest)->startOfDay();
            }
        }

        $price = PriceLog::where('provider_id', $validated['provider_id'])
            ->where('type_id', $validated['type_id'])
            ->where('effective_date', $targetDate)
            ->first();

        if (!$price) {
            return response()->json(['message' => 'Price not found for the latest available date'], 404);
        }

        if ($validated['type'] === 'baht') {
            $liters = $validated['amount'] / $price->price;
            $baht = $validated['amount'];
        } else {
            $baht = $validated['amount'] * $price->price;
            $liters = $validated['amount'];
        }

        return response()->json([
            'baht' => round($baht, 2),
            'liters' => round($liters, 2),
        ]);
    });

    // Share image endpoint
    Route::post('/share-image', function (Request $request) {
        // Placeholder for POST /api/share-image endpoint
        return response()->json(['message' => 'POST /api/share-image endpoint']);
    });

    // Notification subscription endpoint
    Route::get('/notifications/subscribe', function (Request $request) {
        // Placeholder for GET /api/notifications/subscribe endpoint
        return response()->json(['message' => 'GET /api/notifications/subscribe endpoint']);
    });
});

// Admin API endpoints (authenticated + admin role check)
Route::middleware(['auth', 'admin'])->group(function () {
    // Price management CRUD
    Route::get('/admin/prices', function (Request $request) {
        // Placeholder for GET /admin/prices endpoint
        return response()->json(['message' => 'GET /admin/prices endpoint']);
    });

    Route::post('/admin/prices', function (Request $request) {
        // Placeholder for POST /admin/prices endpoint
        return response()->json(['message' => 'POST /admin/prices endpoint']);
    });

    Route::put('/admin/prices/{id}', function (Request $request, $id) {
        // Placeholder for PUT /admin/prices/{id} endpoint
        return response()->json(['message' => 'PUT /admin/prices/{id} endpoint']);
    });

    Route::delete('/admin/prices/{id}', function (Request $request, $id) {
        // Placeholder for DELETE /admin/prices/{id} endpoint
        return response()->json(['message' => 'DELETE /admin/prices/{id} endpoint']);
    });

    // Ad placement management
    Route::get('/admin/ad-placements', function (Request $request) {
        // Placeholder for GET /admin/ad-placements endpoint
        return response()->json(['message' => 'GET /admin/ad-placements endpoint']);
    });

    Route::post('/admin/ad-placements', function (Request $request) {
        // Placeholder for POST /admin/ad-placements endpoint
        return response()->json(['message' => 'POST /admin/ad-placements endpoint']);
    });

    Route::put('/admin/ad-placements/{id}', function (Request $request, $id) {
        // Placeholder for PUT /admin/ad-placements/{id} endpoint
        return response()->json(['message' => 'PUT /admin/ad-placements/{id} endpoint']);
    });

    // Error logs
    Route::get('/admin/errors', function (Request $request) {
        // Placeholder for GET /admin/errors endpoint
        return response()->json(['message' => 'GET /admin/errors endpoint']);
    });

    // Audit logs
    Route::get('/admin/audit-logs', function (Request $request) {
        // Placeholder for GET /admin/audit-logs endpoint
        return response()->json(['message' => 'GET /admin/audit-logs endpoint']);
    });

    // Affiliate links management
    Route::get('/admin/affiliate-links', function (Request $request) {
        // Placeholder for GET /admin/affiliate-links endpoint
        return response()->json(['message' => 'GET /admin/affiliate-links endpoint']);
    });

    Route::post('/admin/affiliate-links', function (Request $request) {
        // Placeholder for POST /admin/affiliate-links endpoint
        return response()->json(['message' => 'POST /admin/affiliate-links endpoint']);
    });

    Route::put('/admin/affiliate-links/{id}', function (Request $request, $id) {
        // Placeholder for PUT /admin/affiliate-links/{id} endpoint
        return response()->json(['message' => 'PUT /admin/affiliate-links/{id} endpoint']);
    });

    Route::delete('/admin/affiliate-links/{id}', function (Request $request, $id) {
        // Placeholder for DELETE /admin/affiliate-links/{id} endpoint
        return response()->json(['message' => 'DELETE /admin/affiliate-links/{id} endpoint']);
    });
});

// Affiliate tracking endpoint (public, no rate limiting)
Route::get('/affiliate/{id}', function (Request $request, $id) {
    $link = AffiliateLink::find($id);
    
    if (!$link) {
        return response()->json(['message' => 'Affiliate link not found'], 404);
    }
    
    // Log the click
    AffiliateClickLog::create([
        'affiliate_link_id' => $link->id,
        'source_page' => $request->header('referer'),
        'user_agent' => $request->header('user-agent'),
        'ip_address' => $request->ip(),
    ]);
    
    // Redirect to affiliate URL
    return redirect($link->url);
});
