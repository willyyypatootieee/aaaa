<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Skill;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __invoke(): View
    {
        return view('portfolio', [
            'skills' => Skill::orderBy('id')->get(),
            'experiences' => Experience::orderBy('id')->get(),
            'profile' => array_replace(config('portfolio'), ['photo' => Profile::photoUrl()]),
        ]);
    }
}
