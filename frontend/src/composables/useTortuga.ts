import { tortugaService } from "@/services/TortugaService";
import type { Tortuga } from "@/interfaces/Tortuga";
import { ref, computed } from "vue";

export function useTortuga(){
    const tortugas = ref<Tortuga[]>([]);
    const totalTortugas = computed(() => tortugas.value.length);
    const loading = ref<boolean>(false);
    const obtenerTortugas = async () => {
        try{
            loading.value = true;
            const { data, response } = await tortugaService.getTortugas();
            if(response.value){
                tortugas.value = data.value.data ?? [];
                console.log(data.value);
            }
        }catch(e){
            console.log(e);
        }finally{
            loading.value = false;
        }
    }

    const crearTortuga = async (tortuga: Tortuga) => {
        try{
            loading.value = true;
            const { data, response } = await tortugaService.createTortuga(tortuga);
            if(response.value){
                obtenerTortugas();
                console.log(data.value);
            }
        }catch(e){
            console.log(e);
        }finally{
            loading.value = false;
        }
    }

    const actualizarTortuga = async (tortuga: Tortuga) => {
        try{
            loading.value = true;
            const { data, response } = await tortugaService.updateTortuga(tortuga);
            if(response.value){
                obtenerTortugas();
                console.log(data.value);
            }
        }catch(e){
            console.log(e);
        }finally{
            loading.value = false;
        }
    }

    const eliminarTortuga = async (id: number) => {
        try{
            loading.value = true;
            const { data, response } = await tortugaService.deleteTortuga(id);
            if(response.value){
                obtenerTortugas();
                console.log(data.value);
            }
        }catch(e){
            console.log(e);
        }finally{
            loading.value = false;
        }
    }

    return {
        tortugas,
        totalTortugas,
        loading,
        obtenerTortugas,
        crearTortuga,
        actualizarTortuga,
        eliminarTortuga
    }
}
