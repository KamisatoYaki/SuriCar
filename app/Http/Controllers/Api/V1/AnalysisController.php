<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Analysis;
use App\Traits\ApiResponses;

class AnalysisController extends Controller
{
    use ApiResponses;

    public function index()
    {
        return Analysis::all();
    }
}
