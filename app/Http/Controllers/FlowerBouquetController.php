<?php

namespace App\Http\Controllers;

use App\Models\Bouquet;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class FlowerBouquetController extends Controller
{
    public function Show(Request $request): View
    {
        $bouquet = Bouquet::query()
            ->with(['wrap', 'flowers'])
            ->where('session_id', $request->session()->getId())
            ->latest('id')
            ->firstOrFail();

        return view('FinalPage', compact('bouquet'));
    }

    public function ShowShared(string $shareToken): View
    {
        $bouquet = Bouquet::query()
            ->with(['wrap', 'flowers'])
            ->where('share_token', $shareToken)
            ->firstOrFail();

        return view('FinalPage', compact('bouquet'));
    }
}
