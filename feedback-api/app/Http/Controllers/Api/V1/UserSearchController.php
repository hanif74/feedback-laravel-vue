<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserSearchController extends Controller
{
    public function __invoke(Request $request): AnonymousResourceCollection
    {
        $q = trim($request->get('q', ''));
        $users = User::query()
            ->when($q, fn($qq) => $qq->where('username', 'ILIKE', "$q%")
                ->orWhere('name', 'ILIKE', "%$q%"))
            ->orderBy('username')->limit(10)->get(['id', 'name', 'username']);
        return UserResource::collection($users);
    }
}
