<?php

namespace App\Http\Filters\V1;

/**
 * The filters allowed on the analyses endpoints.
 */
class AnalysisFilter extends QueryFilter
{
    protected array $sortable = [
        'status',
        'severity',
        'confidence',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    public function createdAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('created_at', $dates);
        }

        return $this->builder->whereDate('created_at', $value);
    }

    public function updatedAt($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('updated_at', $dates);
        }

        return $this->builder->whereDate('updated_at', $value);
    }

    /**
     * ?include=author loads the owning user.
     */
    public function include($value)
    {
        $allowed = array_intersect(explode(',', $value), ['author', 'user']);

        // Map "user" include to the author() relationship alias
        $relations = array_map(
            fn (string $name) => $name === 'user' ? 'author' : $name,
            $allowed
        );

        return $this->builder->with(array_unique($relations));
    }

    /**
     * ?status=pending  or  ?status=pending,completed
     */
    public function status($value)
    {
        return $this->builder->whereIn('status', explode(',', $value));
    }

    /**
     * ?severity=Low  or  ?severity=Low,Hard
     */
    public function severity($value)
    {
        return $this->builder->whereIn('severity', explode(',', $value));
    }

    /**
     * ?imagePath=*vehicle*  (wildcard LIKE search)
     */
    public function imagePath($value)
    {
        $likeStr = str_replace('*', '%', $value);

        return $this->builder->where('image_path', 'like', $likeStr);
    }
}
