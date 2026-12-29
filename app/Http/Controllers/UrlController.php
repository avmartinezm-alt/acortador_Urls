<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Url;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    private function generateShortUrl($url){
        $shortUrl = Str::random(6);

        while (Url::where('codigo_url', $shortUrl)->exists()){
            $shortUrl = Str::random(6);
        }
        return $shortUrl;
    }

    public function storeShortUrl(){
        $url = request('original_url');
        $codigo = $this->generateShortUrl($url);

        $urls = new Url();
        $urls->original_url = $url;
        $urls->codigo_url = $codigo;
        $urls->save();
        $enlace = url("/$codigo");
        return view("result", ["enlace" => $enlace]);
    }

    public function rediccionShortUrl($codigo){
        $url = Url::where('codigo_url', $codigo)->first();

        if($url == null){
            abort(404);
        } else {
            $url->clicks_count += 1;
            $url->save();
            return redirect($url->original_url);
        }
    }
}
