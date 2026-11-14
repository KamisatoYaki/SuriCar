<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'is_manager'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
        /**
     * The value stored inside the token to identify the user (the user id).
     */
        /**
     * Extra data stored in the token payload: the user's abilities.
     * They are written into the JWT every time the user logs in.
     */
        /**
     * Query scope: User::filter($filters) applies the filters sent in the URL.
     */
        /**
     * Checks an ability stored in the current JWT, for example 'analysis:update'.
     * Sanctum's own tokenCan() does not read JWT claims, so we implement it here.
     */
    }