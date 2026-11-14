<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AnalysisFilter;
use App\Http\Resources\V1\AnalysisResource;
use App\Models\Analysis;
use App\Models\User;

class UserAnalysesController extends APIController
{
    public function index(User $user, AnalysisFilter $filters)
    {
        return AnalysisResource::collection(
            Analysis::where('user_id', $user->id)->filter($filters)->paginate()
        );
    }
}
