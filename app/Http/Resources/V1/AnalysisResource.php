<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Response payload: transforms an Analysis model into the JSON structure our API returns.
 */
class AnalysisResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'analysis',
            'id' => $this->id,
            'attributes' => [
                'imagePath' => $this->image_path,
                // Shown on detail only: hidden on list endpoints
                'detections' => $this->when(
                    ! $request->routeIs(['analyses.index', 'users.analyses.index']),
                    $this->detections
                ),
                'severity' => $this->severity,
                'confidence' => $this->confidence,
                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],
            'relationships' => [
                'author' => [
                    'data' => [
                        'type' => 'user',
                        'id' => $this->user_id,
                    ],
                    'links' => [
                        'self' => route('authors.show', ['author' => $this->user_id]),
                    ],
                ],
            ],
            'includes' => new UserResource($this->whenLoaded('author')),
            'links' => [
                'self' => route('analyses.show', ['analysis' => $this->id]),
            ],
        ];
    }
}
