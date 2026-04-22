<?php

namespace App;

trait ApiResponse
{
    public function respuesta($data = null, $message = null, $status = 200, $error = null){
        return response()->json([
            'data' => $data,
            'message' => $message,
            'error' => $error
        ], $status);
    }
}
