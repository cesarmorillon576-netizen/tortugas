<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ArmaRequest;
use App\Http\Resources\ArmaResource;
use App\Models\Arma;
use App\ApiResponse;

class ArmaController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $armas = Arma::all();
            return $this->respuesta(
                ArmaResource::collection($armas),
                'Armas obtenidas correctamente',
                200
            );
        }catch(\Exception $e){
            return $this->respuesta(
                null,
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ArmaRequest $request)
    {
        try{
            $arma = Arma::create($request->all());
            return $this->respuesta(
              new ArmaResource($arma),
              'Arma creada correctamente',
              201  
            );
        }catch(\Exception $e){
            return $this->respuesta(
              null,
              $e->getMessage(),
              500  
            );
        }
    }

     
    public function show(string $id)
    {
        try{
            $arma = Arma::findOrFail($id);
            return $this->respuesta(
                new ArmaResource($arma),
                'Arma obtenida correctamente',
                200
            );
        }catch(\Exception $e){
            return $this->respuesta(
                null,
                $e->getMessage(),
                500
            );
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        
        try{
            $arma = Arma::findOrFail($id);
            $arma->update($request->all());
            return $this->respuesta(
                new ArmaResource($arma),
                'Arma actualizada correctamente',
                200
            );
        }catch(\Exception $e){
            return $this->respuesta(
                null,
                $e->getMessage(),
                500
            );
        }
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $arma = Arma::findOrFail($id);
            $arma->delete();
            return $this->respuesta(
                null,
                'Arma eliminada correctamente',
                204
            );
        }catch(\Exception $e){
            return $this->respuesta(
                null,
                $e->getMessage(),
                500
            );
        }
    }
}
