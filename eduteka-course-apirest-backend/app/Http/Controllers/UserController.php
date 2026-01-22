<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserrequest;

class UserController extends Controller
{
    public function index(Request $request)
    {

        $currentPage = $request->get('current_page') ?? 1;
        $regsPerPage = 3;

        $skip = ($currentPage -1) * $regsPerPage;

         $users = User::skip($skip)->take($regsPerPage)->orderByDesc('id')->get();

        return response()-> json($users->toResourceCollection(), 200);
    }

    public function store(StoreUserRequest $request)
    {
        $date = ($request->validated());

        try {
            $user = new User();
            $user-> fill($date);
            $user-> password = Hash::make(123);
            $user-> save();

            return response()-> json($user->toResource(), 201);
        } catch (\Exception  $ex) {
            return response()->json([
                'message' => 'Falha ao cadastrar usuario'
            ], 400);
        }

    }

    public function show(string $id)
    {
        try {
            $users = User::findOrFail($id);
            return response()-> json($users->toResource(), 200);
        } catch (\Exception  $ex) {
            return response()->json([
                'message' => 'Falha ao buscar usuario'
            ], 404);
        }

    }

    public function update(UpdateUserrequest $request, string $id)
    {
         $data = $request->validated();

        try {
            $user = User::findOrFail($id);

            $user-> update($data);

            return response()-> json($user, 200);
        } catch (\Exception  $ex) {
            return response()->json([
                'message' => 'Falha ao atualizar o usuario'
            ], 400);
        }
    }

    public function destroy(string $id)
    {

        try {
           $removed = User::destroy($id);
           if(!$removed){
            throw new \Exception();
           }

            return response()-> json(null, 200);
        } catch (\Exception  $ex) {
            return response()->json([
                'message' => 'Falha ao remover usuario'
            ], 400);
        }
    }
}
