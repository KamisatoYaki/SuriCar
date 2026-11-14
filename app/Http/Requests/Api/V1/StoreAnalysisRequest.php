<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates the body of POST /analyses and POST /users/{user}/analyses.
 * Granular permissions: never accepts user_id from the request body.
 */
class StoreAnalysisRequest extends BaseAnalysisRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.imagePath' => 'required|string',
            'data.attributes.severity' => 'sometimes|nullable|string|in:Low,Medium,Hard',
            'data.attributes.detections' => 'sometimes|nullable|array',
            'data.attributes.confidence' => 'sometimes|nullable|numeric|min:0|max:1',
            'data.attributes.status' => 'sometimes|string|in:pending,processing,completed,failed',
            // Ownership is taken from the authenticated user (or nested URL), never the body
            'data.relationships' => 'prohibited',
            'data.relationships.user' => 'prohibited',
            'data.relationships.user.data' => 'prohibited',
            'data.relationships.user.data.id' => 'prohibited',
        ];
    }

    /**
     * Descriptions and examples that Scribe shows in the documentation.
     */
    public function bodyParameters(): array
    {
        return [
            'data.attributes.imagePath' => [
                'description' => 'Uploaded vehicle image location (storage path or URL).',
                'example' => 'analyses/vehicle-001.jpg',
            ],
            'data.attributes.severity' => [
                'description' => 'Dirt severity: Low, Medium, or Hard.',
                'example' => 'Medium',
            ],
            'data.attributes.detections' => [
                'description' => 'Dirt categories and detected locations (JSON array).',
                'example' => [['category' => 'mud', 'location' => 'bumper']],
            ],
            'data.attributes.confidence' => [
                'description' => 'AI prediction confidence from 0 to 1.',
                'example' => 0.92,
            ],
            'data.attributes.status' => [
                'description' => 'Processing status: pending, processing, completed, or failed.',
                'example' => 'pending',
            ],
        ];
    }
}
