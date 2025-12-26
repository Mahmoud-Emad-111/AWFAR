<?php

namespace App\Http\Controllers;

use App\Models\Privacy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PrivacyController extends Controller
{
    //
    public function Store(Request $request){

        $errors = Validator::make($request->all(), [
            'privacy' => 'required',
            'about' => 'required',
        ]);
        if ($errors->fails()) {
            return response()->json($errors->errors(),422);
        }
        Privacy::create([
            'privacy' => $request->privacy,
            'about' => $request->about,
        ]);
        return $this->handelResponse('','The privacy and about was added successfully');

    }

    public function Get(){
        return Privacy::all();
    }

    public function Delete(Request $request){
        $errors = Validator::make($request->all(), [
            'id' => 'required|exists:privacies'
        ]);
        if ($errors->fails()) {
            return response()->json($errors->errors());
        }
        Privacy::find($request->id)->delete();
        return  $this->handelResponse('', 'The privacy and about has been delete successfully');

    }

}
