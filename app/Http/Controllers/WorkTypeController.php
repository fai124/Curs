<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreWorkTypeRequest;
use App\Http\Requests\UpdateWorkTypeRequest;
use App\Models\WorkType;

class WorkTypeController extends Controller
{
    public function work_types_list()
    {
        return WorkType::latest()->get();
    }

    public function work_type_addform(StoreWorkTypeRequest $request)
    {
        $workType = new WorkType;
        $workType->name = $request->name;
        $workType->description = $request->description;
        $workType->save();

        return ['id' => $workType->id];
    }

    public function work_type_edit(WorkType $workType)
    {
        return $workType;
    }

    public function work_type_editform(UpdateWorkTypeRequest $request, WorkType $workType)
    {
        $workType->name = $request->name;
        $workType->description = $request->description;
        $workType->save();

        return ['id' => $workType->id];
    }

    public function work_type_delete(WorkType $workType)
    {
        $workType->delete();

        return ['message' => 'ok'];
    }

    public function create()
    {
        //
    }

    public function edit(WorkType $workType)
    {
        //
    }
}
