<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ApiResponse;
use App\Models\Tortuga;
use App\Http\Resources\TortugaResource;
use App\Http\Requests\TortugaRequest;
use App\Models\Arma;
class TortugaController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $tortugas = Tortuga::all()->load('arma');
            return $this->respuesta(
                TortugaResource::collection($tortugas),
                'Tortugas obtenidas correctamente',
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
    public function store(TortugaRequest $request)
    {
        try{
            $tortuga = Tortuga::create($request->all());
            return $this->respuesta(
                new TortugaResource($tortuga),
                'Tortuga creada correctamente',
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

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        try{
            $tortuga = Tortuga::findOrFail($id);
            return $this->respuesta(
                new TortugaResource($tortuga),
                'Tortuga obtenida correctamente',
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
    public function update(TortugaRequest $request, $id)
    {
        try{
            $tortuga = Tortuga::findOrFail($id);
            $tortuga->update($request->all());
            return $this->respuesta(
                new TortugaResource($tortuga),
                'Tortuga actualizada correctamente',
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
            $tortuga = Tortuga::findOrFail($id);
            $tortuga->delete();
            return $this->respuesta(
                null,
                'Tortuga eliminada correctamente',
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
