<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Models\Profile;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{
    public function show(): ProfileResource
    {
        return new ProfileResource(Profile::find(Profile::PRIMARY_ID) ?? new Profile);
    }

    public function update(ProfileRequest $request): JsonResponse
    {
        $profile = Profile::updatePhoto($request->validated('photo_url'), $request->file('photo'));

        return (new ProfileResource($profile))->response()->setStatusCode(200);
    }
}
