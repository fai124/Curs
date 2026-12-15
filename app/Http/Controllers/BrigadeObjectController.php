<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttachBrigadeObjectRequest;
use App\Models\ConstructionObject;

class BrigadeObjectController extends Controller
{
    public function attach(AttachBrigadeObjectRequest $request, ConstructionObject $constructionObject)
    {
        $constructionObject->brigade_id = $request->brigade_id;
        $constructionObject->save();

        return ['message' => 'ok'];
    }

    public function detach(ConstructionObject $constructionObject)
    {
        $constructionObject->brigade_id = null;
        $constructionObject->save();

        return ['message' => 'ok'];
    }
}
