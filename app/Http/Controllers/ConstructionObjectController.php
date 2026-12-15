<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConstructionObjectRequest;
use App\Http\Requests\UpdateConstructionObjectRequest;
use App\Models\ConstructionObject;

class ConstructionObjectController extends Controller
{
    public function construction_objects_list()
    {
        $objects = ConstructionObject::with(['brigade'])
            ->latest()
            ->get();

        return $objects;
    }

    public function construction_object_addform(StoreConstructionObjectRequest $request)
    {
        $object = new ConstructionObject;
        $object->name = $request->name;
        $object->code = $request->code;
        $object->address = $request->address;
        $object->description = $request->description;
        $object->customer_name = $request->customer_name;
        $object->contract_number = $request->contract_number;
        $object->start_date = $request->start_date;
        $object->planned_end_date = $request->planned_end_date;
        $object->actual_end_date = $request->actual_end_date;
        $object->status = $request->status;
        $object->budget = $request->budget;
        $object->save();

        return ['id' => $object->id];
    }

    public function construction_object_edit(ConstructionObject $constructionObject)
    {
        $constructionObject->load(['brigade']);

        return $constructionObject;
    }

    public function construction_object_editform(UpdateConstructionObjectRequest $request, ConstructionObject $constructionObject)
    {
        $constructionObject->name = $request->name;
        $constructionObject->address = $request->address;
        $constructionObject->description = $request->description;
        $constructionObject->customer_name = $request->customer_name;
        $constructionObject->contract_number = $request->contract_number;
        $constructionObject->start_date = $request->start_date;
        $constructionObject->planned_end_date = $request->planned_end_date;
        $constructionObject->actual_end_date = $request->actual_end_date;
        $constructionObject->status = $request->status;
        $constructionObject->budget = $request->budget;
        $constructionObject->save();

        return ['id' => $constructionObject->id];
    }

    public function construction_object_delete(ConstructionObject $constructionObject)
    {
        $constructionObject->delete();

        return ['message' => 'ok'];
    }

    public function create()
    {
        //
    }

    public function edit(ConstructionObject $constructionObject)
    {
        //
    }
}
