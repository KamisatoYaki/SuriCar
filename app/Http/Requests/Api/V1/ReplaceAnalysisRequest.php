<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

/**
 * Validates the body of PUT /analyses/{analysis}: every field is required.
 */
class ReplaceAnalysisRequest extends BaseAnalysisRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.imagePath' => 'required|string',
            'data.attributes.severity' => 'nullable|string|in:Low,Medium,Hard',
            'data.attributes.detections' => 'nullable|array',
            'data.attributes.confidence' => 'nullable|numeric|min:0|max:1',
            'data.attributes.status' => 'required|string|in:pending,processing,completed,failed',
            // Default: ownership may not be reassigned via the body
            'data.relationships.user.data.id' => 'prohibited',
        ];

        // Managers with replace ability may reassign the owner
        if ($this->user()?->tokenCan(Abilities::ReplaceAnalysis)) {
            $rules['data.relationships.user.data.id'] = 'sometimes|integer|exists:users,id';
        }

        return $rules;
    }
}
