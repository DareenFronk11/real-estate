<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller as Controller;

class Basecontroller extends Controller
{
    public function sendResponse($result , $message)
    {
        $response = [
            'success' => true,
            'data' => $result,
            'message' => $message,
        ];
        return response()->json($result/*response*/ , 200);
    }

    public function sendError($error , $errormessage=[] , $code = 404)
    {
        $response = [
            'success' => false,
            'data' => $error,
        ];
        if(!empty($errormessage)){
            $response['data'] = $errormessage;
        }
        return response()->json($response , $code);
    }

}
