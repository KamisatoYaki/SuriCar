<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Analysis;
use App\Http\Resources\V1\AnalysisResource;

class AnalysisController extends APIController
{
    public function index()
    {
        return AnalysisResource::collection(Analysis::paginate());
    }

    public function show(Analysis $analysis)
    {
        if ($this->include('author')) {
            return new AnalysisResource($analysis->load('author'));
        }

        return new AnalysisResource($analysis);
    }
}
