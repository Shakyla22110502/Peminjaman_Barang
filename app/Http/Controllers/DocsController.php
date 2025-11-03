<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use League\CommonMark\CommonMarkConverter;
use Illuminate\Support\Facades\Storage;

class DocsController extends Controller
{
    public function show($slug = 'index')
    {
        $path = "{$slug}.md";

        if (!Storage::disk('prezet_docs')->exists($path)) {
            abort(404, "Halaman dokumentasi tidak ditemukan.");
        }

        $markdown = Storage::disk('prezet_docs')->get($path);
        $converter = new CommonMarkConverter();
        $content = $converter->convertToHtml($markdown);

        return view('docs', compact('content'));
    }
}
