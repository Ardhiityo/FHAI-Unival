<?php

namespace App\Http\Controllers;

use App\Models\NewsSection;
use Illuminate\Contracts\View\View;

class NewsSectionController extends Controller
{
    public function show(NewsSection $newsSection): View
    {
        abort_unless($newsSection->is_public, 404);

        return view('news-detail', compact('newsSection'));
    }
}
