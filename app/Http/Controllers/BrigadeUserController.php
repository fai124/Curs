<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachBrigadeUserRequest;
use App\Models\User;

class BrigadeUserController extends Controller
{
    public function attach(AttachBrigadeUserRequest $request, User $user)
    {
        $user->brigade_id = $request->brigade_id;
        $user->brigade_role = $request->brigade_role;
        $user->brigade_assigned_at = $request->brigade_assigned_at;
        $user->save();

        return ['message' => 'ok'];
    }

    public function detach(User $user)
    {
        $user->brigade_id = null;
        $user->brigade_role = null;
        $user->brigade_assigned_at = null;
        $user->save();

        return ['message' => 'ok'];
    }
}
