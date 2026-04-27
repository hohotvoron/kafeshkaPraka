<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShiftResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $active = '';
        if($this->active){
            $active = 'смена активна';
        }else{
            $active = 'смена не активна';
        }
        return [
            'id'=>$this->id,
            'началало смены'=>$this->start,
            'конец смены'=>$this->end,
            'статус'=>$active,
            'работники смены'=>$this->whenLoaded('employees', function(){
                return $this->employees->map(function($employee){
                    return[
                        'id'=>$employee->id,
                        'сотрудник'=>$employee->name. ' '. $employee->surname,
                        'группа'=>$employee->group,
                    ];
                });
            })
        ];
    }
}
