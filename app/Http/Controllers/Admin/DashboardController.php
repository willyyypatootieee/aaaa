<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'skills' => Skill::orderBy('id')->get(),
            'experiences' => Experience::orderBy('id')->get(),
            'messages' => ContactMessage::latest('id')->limit(3)->get(),
            'unreadCount' => ContactMessage::whereNull('read_at')->count(),
            'photoUrl' => Profile::photoUrl(),
        ]);
    }
}
