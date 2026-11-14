<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AnalysisFilter;
use App\Http\Requests\Api\V1\ReplaceAnalysisRequest;
use App\Http\Requests\Api\V1\StoreAnalysisRequest;
use App\Http\Requests\Api\V1\UpdateAnalysisRequest;
use App\Http\Resources\V1\AnalysisResource;
use App\Models\Analysis;
use App\Models\User;
use App\Permissions\V1\Abilities;

/**
 * Analyses that belong to one user: /api/v1/users/{user}/analyses
 */
class UserAnalysesController extends APIController
{
    /**
     * GET /api/v1/users/{user}/analyses
     * Lists only this user's analyses. Regular users may only query themselves.
     */
    public function index(User $user, AnalysisFilter $filters)
    {
        if (
            request()->user()->id !== $user->id
            && ! request()->user()->tokenCan(Abilities::ViewAnalysis)
        ) {
            return $this->notAuthorized('You are not authorized to view that resource.');
        }

        return AnalysisResource::collection(
            Analysis::where('user_id', $user->id)->filter($filters)->paginate()
        );
    }

    /**
     * POST /api/v1/users/{user}/analyses
     * Creates an analysis for the user named in the URL (self or manager).
     */
    public function store(StoreAnalysisRequest $request, User $user)
    {
        if (
            $request->user()->id !== $user->id
            && ! $request->user()->tokenCan(Abilities::CreateAnalysis)
        ) {
            return $this->notAuthorized('You are not authorized to create that resource.');
        }

        if ($this->isAble('store', Analysis::class)) {
            $attributes = $request->mappedAttributes();
            unset($attributes['user_id']);

            if (! isset($attributes['status'])) {
                $attributes['status'] = 'pending';
            }

            return new AnalysisResource(
                $user->analyses()->create($attributes)
            );
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    public function replace(ReplaceAnalysisRequest $request, User $user, Analysis $analysis)
    {
        if ($this->isAble('replace', $analysis)) {
            $analysis->update($request->mappedAttributes());

            return new AnalysisResource($analysis);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    public function update(UpdateAnalysisRequest $request, User $user, Analysis $analysis)
    {
        if ($this->isAble('update', $analysis)) {
            $analysis->update($request->mappedAttributes());

            return new AnalysisResource($analysis);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }

    public function destroy(User $user, Analysis $analysis)
    {
        if ($this->isAble('delete', $analysis)) {
            $analysis->delete();

            return $this->ok('Analysis successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }
}
