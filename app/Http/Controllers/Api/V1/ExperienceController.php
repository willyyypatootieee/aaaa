<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExperienceRequest;
use App\Http\Resources\ExperienceResource;
use App\Models\Experience;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ExperienceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ExperienceResource::collection(Experience::orderBy('id')->paginate(15));
    }

    public function store(ExperienceRequest $request): ExperienceResource
    {
        return new ExperienceResource(Experience::create($request->validated()));
    }

    public function show(Experience $experience): ExperienceResource
    {
        return new ExperienceResource($experience);
    }

    public function update(ExperienceRequest $request, Experience $experience): ExperienceResource
    {
        $experience->update($request->validated());

        return new ExperienceResource($experience);
    }

    public function destroy(Experience $experience): Response
    {
        $experience->delete();

        return response()->noContent();
    }
}
