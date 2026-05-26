<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        /*Relacion 1 a 1
        return [
            'name' => $this->name,
            'email' => $this->email,
            'telefono' => [
                'prefix' => $this->phone->prefix ?? null,
                'number' => $this->phone->number ?? null,
            ],
            'direccion' => $this->adress,

            'message' => 'Mama Pinga'
        ];*/
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phones' => $this->phones->map(function ($phone) {
                return [
                    'prefix' => $phone->prefix,
                    'number' => $phone->number
                ];
            }),
            'adresses' => $this->adresses->map(function ($adress) {
                return [
                    'direccion' => $adress->adress,
                    'cp' => $adress->postal_code,
                    'Poblacion' => $adress->poblation
                ];
            }),
            'message' => 'Mama Pinga'
        ];
    }
}
