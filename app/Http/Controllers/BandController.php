<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BandController extends Controller
{
    //
    public function getAll(){

       $bands = $this->getBand();
       return response()->json([
           $bands
       ]);
    }   

    protected function getBand(){
        return [
            ['id'=>1, 'name'=>'Linkin Park', 'genre'=>'Rock'],
            ['id'=>2, 'name'=>'Metallica', 'genre'=>'Metal'],
            ['id'=>3, 'name'=>'Queen', 'genre'=>'Pop Rock'],
            ['id'=>4, 'name'=>'Pink Floyd', 'genre'=>'Pop Rock'],
            ['id'=>5, 'name'=>'Coldplay', 'genre'=>'Pop Rock']
        ];
    }

    protected function getById($id){
        $bands = $this->getBand();
        $_band= null;
        foreach ($bands as $band) {
            if ($band['id'] == $id) {
                $_band = $band;
            }
        }
        return  $_band ? response()->json($_band) : abort(404);
    }

    protected function getByGender($gender)
    {
        $bands = $this->getBand();
        $_band= null;

        foreach ($bands as $band) {
            if ($band['genre'] === $gender) {
                  $_band = $band;
            }
        }

        return  $_band ? response()->json($_band) : abort(404);
    }

   public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'   => 'required|integer', 
            'name' => 'required|min:3'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        return response()->json($request->all(), 200);
    }
}
