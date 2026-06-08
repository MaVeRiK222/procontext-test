<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class LinkController extends Controller
{
    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function create_link(Request $request)
    {
        $request->validate([
            'url' => 'required|url'
        ]);
        $url = $request->only('url')['url'];
        $link = Link::firstOrCreate(
            ['full_url' => $url],
            ['short_code' => $this->create_short_code()]
        );
        return response()->json([
            'code' => $link->short_code,
            'short_url' => URL::to('/' . $link->short_code)
        ]);

    }

    /**
     * @param $short_code
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Foundation\Application|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function url_redirect($short_code)
    {
        $link = Link::where('short_code', $short_code)->firstOrFail();
        $link->update(['clicks' => $link->clicks++]);
        return redirect($link->full_url);
    }

    /**
     * @param $short_code
     * @return \Illuminate\Http\JsonResponse
     */
    public function stats($short_code)
    {
        $link = Link::where('short_code', $short_code)->firstOrFail();
        return response()->json([
            'url' => $link->full_url,
            'code' => $link->short_code,
            'clicks' => $link->clicks,
            "created_at" => $link->created_at->format('Y-m-d\TH:i:s\Z')
        ]);
    }

    /**
     * Генерирует цифро-буквенный код длиной $length символов.
     * @param $length - длина возвращаемого кода
     * @return string
     */
    private function create_short_code($length = 6, $max_attempts = 100): string
    {
        $chars = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $attempt = 1;
        do {
            $result = '';
            $max = strlen($chars) - 1;

            for ($i = 0; $i < $length; $i++) {
                $result .= $chars[random_int(0, $max)];
            }
            $attempt++;
        } while (Link::where('short_code', $result)->exists() && $attempt < $max_attempts);


        return $result;
    }

}
