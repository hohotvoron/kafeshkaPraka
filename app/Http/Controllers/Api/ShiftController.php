<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Shift;
use App\Http\Requests\Shift\UpdateShiftRequest;
use App\Http\Requests\Shift\StoreShiftRequest;
use App\Http\Resources\ShiftResource;
use App\Models\Employee;

class ShiftController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $shifts = Shift::with('employees')->get();
        return ShiftResource::collection($shifts);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreShiftRequest $request)
    {
        $data=$request->validated();
        $shift=Shift::create($data);
        return new ShiftResource($shift);
    }

    /**
     * Display the specified resource.
     */
    public function show(Shift $shift)
    {
        $shift->load('employees');
        return new ShiftResource($shift);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateShiftRequest $request, Shift $shift)
    {
        $data = $request->validated();
        $shift->update($data);
        return new ShiftResource($shift);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Shift $shift)
    {   
        $shift->delete();
        return response()->json([
            'message'=>'cмена удаленная!',
        ]);
    }

    public function addEmployee($id, $id_e){
        $shift = Shift::findOrFail($id);
        $employee = Employee::findOrFail($id_e);
        if($shift->employees()->where('employee_id','=',$id_e)->exists()){
            return response()->json([
                'message'=>'работник уже добавлен на эту смену!'
            ], 422);
        }
        $shift->employees()->attach($id_e);
        return response()->json([
            'message'=>'работник с id '. $id_e.' добавлен на смену номер '. $id, 
        ]);
    }
    public function deleteEmployee($id, $id_e){
        $shift = Shift::findOrFail($id);
        $employee = Employee::findOrFail($id_e);
        if(!($shift->employees()->where('employee_id','=',$id_e)->exists())){
            return response()->json([
                'message'=>'такого работника с этой смене нет!'
            ], 422);
        }    
        $shift->employees()->detach($id_e);
        return response()->json([
            'message'=>'работник с id '. $id_e.' удалён из смены номер '. $id, 
        ]);
    }
}
