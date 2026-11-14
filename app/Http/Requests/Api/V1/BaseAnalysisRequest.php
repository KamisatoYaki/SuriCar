<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Shared by every analysis request (store, replace, update).
 */
class BaseAnalysisRequest extends FormRequest
{
    /**
     * Converts the nested JSON:API payload into database columns.
     * user_id is never mapped from the body on create — ownership comes from auth.
     */
    public function mappedAttributes(array $otherAttributes = []): array
    {
        $attributeMap = array_merge([
            'data.attributes.imagePath' => 'image_path',
            'data.attributes.severity' => 'severity',
            'data.attributes.detections' => 'detections',
            'data.attributes.confidence' => 'confidence',
            'data.attributes.status' => 'status',
            'data.relationships.user.data.id' => 'user_id',
        ], $otherAttributes);

        $attributesToUpdate = [];

        foreach ($attributeMap as $key => $attribute) {
            if ($this->has($key)) {
                $attributesToUpdate[$attribute] = $this->input($key);
            }
        }

        return $attributesToUpdate;
    }

    public function messages(): array
    {
        return [
            'data.attributes.status.in' => 'The data.attributes.status value is invalid. Please use pending, processing, completed, or failed.',
            'data.attributes.severity.in' => 'The data.attributes.severity value is invalid. Please use Low, Medium, or Hard.',
        ];
    }
}
