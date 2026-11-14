<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Analysis;
use App\Http\Resources\V1\AnalysisResource;
use App\Http\Filters\V1\AnalysisFilter;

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
}
