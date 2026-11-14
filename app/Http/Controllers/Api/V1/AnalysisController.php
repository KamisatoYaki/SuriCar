<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Analysis;
use App\Http\Resources\V1\AnalysisResource;
use App\Http\Filters\V1\AnalysisFilter;
use App\Http\Requests\Api\V1\StoreAnalysisRequest;
use App\Http\Requests\Api\V1\ReplaceAnalysisRequest;
use App\Http\Requests\Api\V1\UpdateAnalysisRequest;

class AnalysisController extends APIController
{
    public function index(AnalysisFilter $filters)
    {
        return AnalysisResource::collection(
            Analysis::filter($filters)->paginate()
        );
    }

    public function show(Analysis $analysis)
    {
        if ($this->include('author')) {
            return new AnalysisResource($analysis->load('author'));
        }

        return new AnalysisResource($analysis);
    }

    public function store(StoreAnalysisRequest $request)
    {
        $attributes = $request->mappedAttributes();
        unset($attributes['user_id']);
        if (! isset($attributes['status'])) {
            $attributes['status'] = 'pending';
        }

        return new AnalysisResource(
            $request->user()->analyses()->create($attributes)
        );
    }

    public function destroy(Analysis $analysis)
    {
        $analysis->delete();

        return $this->ok('Analysis successfully deleted');
    }

    public function replace(ReplaceAnalysisRequest $request, Analysis $analysis)
    {
        $analysis->update($request->mappedAttributes());

        return new AnalysisResource($analysis);
    }

    public function update(UpdateAnalysisRequest $request, Analysis $analysis)
    {
        $analysis->update($request->mappedAttributes());

        return new AnalysisResource($analysis);
    }
}
