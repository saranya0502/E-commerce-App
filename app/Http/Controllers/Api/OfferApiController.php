<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Product;
use App\Models\MainCategory;

class OfferApiController extends Controller
{
    // GET: all offers
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => Offer::orderBy('priority', 'asc')->get()
        ]);
    }

    // GET: offer by id
    public function show($id)
    {
        $offer = Offer::find($id);

        if (!$offer) {
            return response()->json([
                'status' => false,
                'message' => 'Offer not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'data' => $offer
        ]);
    }

    // DELETE: offer by id
    public function destroy($id)
    {
        $offer = Offer::find($id);

        if (!$offer) {
            return response()->json([
                'status' => false,
                'message' => 'Offer not found'
            ], 404);
        }

        $offer->delete();

        return response()->json([
            'status' => true,
            'message' => 'Offer deleted successfully'
        ]);
    }
}
