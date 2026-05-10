<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ShortLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ShortLinkController extends Controller
{
    public function index()
    {
        $links = Cache::remember('short-links.index', 60, function () {
            return ShortLink::latest()->get()->toArray(); // IMPORTANT
        });

        return response()->json($links);
    }

    public function store(Request $request)
   {
    return response()->json(['status' => 'store reached']);
    }

    public function show($id)
    {
        return response()->json(ShortLink::findOrFail($id));
    }
}
