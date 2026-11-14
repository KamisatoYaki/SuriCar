<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AnalysisFilter;
use App\Http\Requests\Api\V1\ReplaceAnalysisRequest;
use App\Http\Requests\Api\V1\StoreAnalysisRequest;
use App\Http\Requests\Api\V1\UpdateAnalysisRequest;
use App\Http\Resources\V1\AnalysisResource;
use App\Models\Analysis;
use App\Permissions\V1\Abilities;

/**
 * @group Analyses
 *
 * Create, read, update and delete vehicle-dirt analyses.
 */
class AnalysisController extends APIController
{
    /**
     * List analyses
     *
     * Returns a paginated list. Regular users only see their own; managers can see all.
     *
     * @queryParam status string Filter by status. Example: pending,completed
     * @queryParam severity string Filter by severity. Example: Low,Hard
     * @queryParam imagePath string Filter by image path. Use * as a wildcard. Example: *vehicle*
     * @queryParam createdAt string A date, or a range as from,to. Example: 2026-01-01,2026-12-31
     * @queryParam sort string Sort by status, severity, confidence, createdAt or updatedAt. Prefix with - for descending. Example: -createdAt
     * @queryParam include string Include related data. Example: author
     * @queryParam page integer The page number. Example: 1
     */
    public function index(AnalysisFilter $filters)
    {
        $query = Analysis::filter($filters);

        // Without analysis:view, only return the authenticated user's analyses
        if (! request()->user()->tokenCan(Abilities::ViewAnalysis)) {
            $query->where('user_id', request()->user()->id);
        }

        return AnalysisResource::collection($query->paginate());
    }

    /**
     * GET /api/v1/analyses/{analysis}
     */
    public function show(Analysis $analysis)
    {
        if (! $this->isAble('view', $analysis)) {
            return $this->notAuthorized('You are not authorized to view that resource.');
        }

        if ($this->include('author')) {
            return new AnalysisResource($analysis->load('author'));
        }

        return new AnalysisResource($analysis);
    }

    /**
     * Create an analysis
     *
     * Ownership is always the authenticated user. user_id is never taken from the body.
     */
    public function store(StoreAnalysisRequest $request)
    {
        if ($this->isAble('store', Analysis::class)) {
            $attributes = $request->mappedAttributes();
            unset($attributes['user_id']);

            if (! isset($attributes['status'])) {
                $attributes['status'] = 'pending';
            }

            $analysis = $request->user()->analyses()->create($attributes);

            return new AnalysisResource($analysis);
        }

        return $this->notAuthorized('You are not authorized to create that resource.');
    }

    /**
     * DELETE /api/v1/analyses/{analysis}
     */
    public function destroy(Analysis $analysis)
    {
        if ($this->isAble('delete', $analysis)) {
            $analysis->delete();

            return $this->ok('Analysis successfully deleted');
        }

        return $this->notAuthorized('You are not authorized to delete that resource.');
    }

    /**
     * PUT /api/v1/analyses/{analysis}
     */
    public function replace(ReplaceAnalysisRequest $request, Analysis $analysis)
    {
        if ($this->isAble('replace', $analysis)) {
            $analysis->update($request->mappedAttributes());

            return new AnalysisResource($analysis);
        }

        return $this->notAuthorized('You are not authorized to replace that resource.');
    }

    /**
     * PATCH /api/v1/analyses/{analysis}
     */
    public function update(UpdateAnalysisRequest $request, Analysis $analysis)
    {
        if ($this->isAble('update', $analysis)) {
            $analysis->update($request->mappedAttributes());

            return new AnalysisResource($analysis);
        }

        return $this->notAuthorized('You are not authorized to update that resource.');
    }
}
