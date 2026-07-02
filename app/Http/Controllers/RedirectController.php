<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    public function __invoke(Request $request, string $shortCode): RedirectResponse
    {
        $link = Link::where('short_code', $shortCode)->firstOrFail();

        $link->clicks()->create([
            'ip_address' => $request->ip(),
        ]);

        return redirect()->away($link->original_url);
    }
}
