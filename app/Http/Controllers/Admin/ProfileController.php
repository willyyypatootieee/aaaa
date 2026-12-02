<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    public function update(ProfileRequest $request): RedirectResponse
    {
        Profile::updatePhoto($request->validated('photo_url'), $request->file('photo'));

        return redirect()->route('admin.dashboard')->with('success', 'Foto profil berhasil diperbarui.');
    }
}
