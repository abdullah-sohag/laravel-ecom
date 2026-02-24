<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ControleFile extends Controller
{
    public function iageReturn($e=''){
        $path = "/images/".$e;

        if(!Storage::exists($path)){
            abort(404);
        }

        return response(Storage::get($path),200)->header("Content-Type",Storage::mimeType($path));
    }
}
