<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

/**
 * Validates the body of PATCH /analyses/{analysis}: only the fields sent are checked.
 */
class UpdateAnalysisRequest extends BaseAnalysisRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'data.attributes.imagePath' => 'sometimes|string',
            'data.attributes.severity' => 'sometimes|nullable|string|in:Low,Medium,Hard',
            'data.attributes.detections' => 'sometimes|nullable|array',
            'data.attributes.confidence' => 'sometimes|nullable|numeric|min:0|max:1',
            'data.attributes.status' => 'sometimes|string|in:pending,processing,completed,failed',
            // Least privilege: nobody may change the owner via the body by default
            'data.relationships.user.data.id' => 'prohibited',
        ];

        if ($this->user()?->tokenCan(Abilities::UpdateAnalysis)) {
            $rules['data.relationships.user.data.id'] = 'sometimes|integer|exists:users,id';
        }

        return $rules;
    }

    public function bodyParameters(): array
    {
        return [
            'data.attributes.imagePath' => [
                'description' => 'Uploaded vehicle image location.',
                'example' => 'analyses/vehicle-001.jpg',
            ],
            'data.attributes.severity' => [
                'description' => 'Dirt severity: Low, Medium, or Hard.',
                'example' => 'Hard',
            ],
            'data.attributes.detections' => [
                'description' => 'Dirt categories and detected locations.',
                'example' => [['category' => 'dust', 'location' => 'hood']],
            ],
            'data.attributes.confidence' => [
                'description' => 'AI prediction confidence from 0 to 1.',
                'example' => 0.87,
            ],
            'data.attributes.status' => [
                'description' => 'Processing status: pending, processing, completed, or failed.',
                'example' => 'completed',
            ],
        ];
    }
}
