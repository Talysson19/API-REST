<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use \App\Models\User;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UserCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        //return parent::toArray($request);
    $totalUser = User::count();

       return [
            'data' => $this->collection,
            'infos' => [
                'total_users' => $totalUser,
            ],
        ];
    }
}
