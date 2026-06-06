<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Url;
use Illuminate\Support\Str;


class UrlController extends Controller
{
    //
    public function index()
    {
        $urls = Url::where('session_id', session()->getId())->latest()->get();
        return view('home', compact('urls'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'original_url' => [
                'required',
                'url',
                'max:2048',
                function ($attr, $value, $fail) {
                    if (str_contains($value, config('app.url'))) {
                        $fail('Não é permitido encurtar links do próprio encurtador.');
                    }
                }
            ],
        ]);

       $url = Url::firstOrCreate(
            [
                'original_url' => $request->original_url,
                'session_id'   => session()->getId(), // deduplica só dentro da mesma sessão
            ],
            [
                'code' => Str::random(6),
            ]
        );

        return back()->with('short', url($url->code));
    }

    public function redirect($code)
    {
        $url = Url::where('code', $code)->firstOrFail();
        Url::where('id', $url->id)->increment('clicks');
        return redirect($url->original_url, 301);
    }
}
