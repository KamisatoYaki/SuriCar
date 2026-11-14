<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\AuthorFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;

/**
 * Read-only view of users who own at least one analysis (the "authors").
 */
class AuthorsController extends APIController
{
    /**
     * GET /api/v1/authors
     * Lists only users who own at least one analysis, 15 per page.
     */
    public function index(AuthorFilter $filters)
    {
        return UserResource::collection(
            User::has('analyses')->filter($filters)->paginate()
        );
    }

    /**
     * GET /api/v1/authors/{author}
     */
    public function show(User $author)
    {
        if ($this->include('analyses')) {
            return new UserResource($author->load('analyses'));
        }

        return new UserResource($author);
    }
}
