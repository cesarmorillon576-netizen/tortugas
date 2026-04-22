import { armaService } from "@/services/ArmaService";
import type { Arma } from "@/interfaces/Arma";
import { ref, computed } from "vue";
export function useArma() {
    const armas = ref<Arma[]>([]);
    const totalArmas = computed(() => armas.value.length);
    const loading = ref<boolean>(false);
    const obtenerArmas = async () => {
        try{
            loading.value = true;
            const { data, response } = await armaService.getArmas();
            if(response.value){
                armas.value = data.value.data ?? [];
                console.log(data.value);
            }
        }catch(e){
            console.log(e);
        }finally{
            loading.value = false;
        }
    }

    const crearArma = async (arma: Arma) => {
        try{
            loading.value = true;
            const { data, response } = await armaService.createArma(arma);
            if(response.value){
                obtenerArmas();
                console.log(data.value);
            }
        }catch(e){
            console.log(e);
        }finally{
            loading.value = false;
        }
    }

    const actualizarArma = async (arma: Arma) => {
        try{
            loading.value = true;
            const { data, response } = await armaService.updateArma(arma);
            if(response.value){
                obtenerArmas();
                console.log(data.value);
            }
        }catch(e){
            console.log(e);
        }finally{
            loading.value = false;
        }
    }

    const eliminarArma = async (id: number) => {
        try{
            loading.value = true;
            const { data, response } = await armaService.deleteArma(id);
            if(response.value){
                obtenerArmas();
                console.log(data.value);
            }
        }catch(e){
            console.log(e);
        }finally{
            loading.value = false;
        }
    }

    return {
        armas,
        totalArmas,
        loading,
        obtenerArmas,
        crearArma,
        actualizarArma,
        eliminarArma
    };
}
