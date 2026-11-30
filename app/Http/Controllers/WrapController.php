<?php

namespace App\Http\Controllers;

use App\Models\Bouquet;
use App\Models\Wrap;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WrapController extends Controller
{
    public function Show(): View
    {
        $wrap = Wrap::all();

        return view('ChooseWrap', compact('wrap'));
    }

    public function Store(Request $request): RedirectResponse
    {
        $request->merge([
            'flowers' => $request->session()->get('selectedFlowers'),
        ]);

        $validated = $request->validate([
            'wrap_id' => ['required', 'exists:wraps,id'],
            'flowers' => ['required', 'array', 'min:1', 'max:5'],
            'flowers.*' => ['required', 'integer', 'distinct', 'exists:flowers,id'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $bouquet = new Bouquet;
            $bouquet->wrap_id = $validated['wrap_id'];
            $bouquet->session_id = $request->session()->getId();
            $bouquet->share_token = (string) Str::uuid();
            $bouquet->save();
            $bouquet->flowers()->sync($validated['flowers']);
        });

        return redirect()->route('FinalStore')->with('success', 'Wrap selection saved successfully.');
    }
}
