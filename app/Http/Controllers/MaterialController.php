<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMaterialRequest;
use App\Http\Requests\UpdateMaterialRequest;
use App\Models\Material;

class MaterialController extends Controller
{
    public function materials_list()
    {
        return Material::latest()->get();
    }

    public function material_addform(StoreMaterialRequest $request)
    {
        $material = new Material;
        $material->name = $request->name;
        $material->code = $request->code;
        $material->unit = $request->unit;
        $material->description = $request->description;
        $material->save();

        return ['id' => $material->id];
    }

    public function material_edit(Material $material)
    {
        return $material;
    }

    public function material_editform(UpdateMaterialRequest $request, Material $material)
    {
        $material->name = $request->name;
        $material->unit = $request->unit;
        $material->description = $request->description;
        $material->save();

        return ['id' => $material->id];
    }

    public function material_delete(Material $material)
    {
        $material->delete();

        return ['message' => 'ok'];
    }

    public function create()
    {
        //
    }

    public function edit(Material $material)
    {
        //
    }
}
