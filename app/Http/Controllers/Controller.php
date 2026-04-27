<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use App\Models;
use App\Models\Profile;
use App\Models\User;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    //8
    public function Eight(){
        //3
         $user = User::find(1);
        // dump($user->profiles->surname);
        //4-5
        $user2 = User::all();
        $profiles = Profile::all();

        return view('pra8.pra')->with(['user'=>$user,'user2'=>$user2, 'profiles'=>$profiles ]);
    }
}
