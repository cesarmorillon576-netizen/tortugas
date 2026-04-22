import { api } from "@/network/Api";
import type { ApiResponse } from "@/interfaces/ApiResponse";
import type { Arma } from "@/interfaces/Arma";

export const armaService = {
    getArmas(){
        return api<ApiResponse<Arma[]>>("/armas").get().json();
    },
    getArma(id: number){
        return api<ApiResponse<Arma>>("/armas/" + id).get().json();
    },
    createArma(arma: Arma){
        return api<ApiResponse<Arma>>("/armas").post(arma).json();
    },
    updateArma(arma: Arma){
        return api<ApiResponse<Arma>>("/armas/" + arma.id).put(arma).json();
    },
    deleteArma(id: number){
        return api("/armas/" + id).delete().json();
    }
}