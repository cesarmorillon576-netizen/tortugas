import type { ApiResponse } from "@/interfaces/ApiResponse";
import type { Tortuga } from "@/interfaces/Tortuga";
import { api } from "@/network/Api";

export const tortugaService = {
    getTortugas(){
        return api<ApiResponse<Tortuga[]>>("/tortugas").get().json();
    },
    getTortuga(id: number){
        return api<ApiResponse<Tortuga>>("/tortugas/" + id).get().json();
    },
    updateTortuga(tortuga: Tortuga){
        return api<ApiResponse<Tortuga>>("/tortugas/" + tortuga.id).put(tortuga).json();
    },
    createTortuga(tortuga: Tortuga){
        return api<ApiResponse<Tortuga>>("/tortugas").post(tortuga).json();
    },
    deleteTortuga(id: number){
        return api("/tortugas/" + id).delete().json();
    }
}