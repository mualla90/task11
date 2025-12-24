<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function success($data,$message){
        return response()->json([
            'data'=>$data,
            'message'=>$message,
        ]);
    }
    public function error($message){
        return response()->json([
            'message'=>$message,
        ],400);
    }
}
