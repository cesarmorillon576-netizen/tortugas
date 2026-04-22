<script setup lang="ts">
import { useArma } from '@/composables/useArma';
import { useTortuga } from '@/composables/useTortuga';
import { onMounted, ref,computed } from 'vue';
import Form from '@/components/Form.vue';
import type { Tortuga } from '@/interfaces/Tortuga';
import type { Arma } from '@/interfaces/Arma';
const { armas, totalArmas, obtenerArmas, crearArma, actualizarArma, eliminarArma } = useArma();
const { tortugas, totalTortugas, obtenerTortugas, crearTortuga, actualizarTortuga, eliminarTortuga } = useTortuga();

const mostrarForm = ref(false);
const tipoForm = ref<'arma' | 'tortuga'>('arma');
const formData = ref<any>(null);
const searchArma = ref<string>('');
const searchTortuga = ref<string>('');  

const armasFiltradas = computed( () => {
  return armas.value.filter((arma: any) => arma.nombre.toLowerCase().includes(searchArma.value.toLowerCase()));
});

const tortugasFiltradas = computed(() => {
  return tortugas.value.filter((tortuga: any) => tortuga.nombre.toLowerCase().includes(searchTortuga.value.toLowerCase()));
});

onMounted(async () => {
  await obtenerArmas();
  await obtenerTortugas();
});

const nuevo = (tipo: 'arma' | 'tortuga') => {
  tipoForm.value = tipo;
  mostrarForm.value = true;

  if (tipo === 'arma') {
    formData.value = { nombre: '', tipo: '', daño: 0  };
  } else {
    formData.value = { nombre: '', edad: 0, color_antifaz: '', arma_id: null };
  }
};

const editarArma = (arma: Arma) => {
  tipoForm.value = 'arma';
  mostrarForm.value = true;
  formData.value = { ...arma };
};

const editarTortuga = (t: Tortuga) => {
  tipoForm.value = 'tortuga';
  mostrarForm.value = true;

  formData.value = {
    id: t.id,
    nombre: t.nombre,
    color_antifaz: t.color_antifaz,
    edad: t.edad,
    arma_id: t.arma?.id ?? null
  };
};


const guardar = async (data: any) => {
  if (tipoForm.value === 'arma') {
    console.log(data);
    data.id ? await actualizarArma(data) : await crearArma(data);
    console.log(data);
  } else {
    data.id ? await actualizarTortuga(data) : await crearTortuga(data);
  }

  mostrarForm.value = false;
};

const eliminar = async (id: number) => {
  if (tipoForm.value === 'arma') {
    await eliminarArma(id);
  } else {
    await eliminarTortuga(id);
  }
};
</script>

<template>
  <div v-if="mostrarForm">
    <Form
      :tipo="tipoForm"
      :armas="armas"
      v-model="formData"
      @close="mostrarForm = false"
      @accept="guardar"
    />
  </div>

  <div v-else>
    <h3>TOTAL DE ARMAS: {{ totalArmas }}</h3>
    <input v-model="searchArma" placeholder="Buscar arma..." />
    <div v-for="arma in armasFiltradas" :key="arma.id">
      {{ arma.nombre }} - {{ arma.tipo }} - {{ arma.daño }}
      <button @click="editarArma(arma)">Editar</button>
      <button @click="eliminar(arma.id)">Eliminar</button>
    </div>

    <h3>TOTAL DE TORTUGAS: {{ totalTortugas }}</h3>
    <input v-model="searchTortuga" placeholder="Buscar tortuga...">
    <div v-for="t in tortugasFiltradas" :key="t.id">
      {{ t.nombre }} - {{ t.edad }} - {{ t.color_antifaz }} - {{ t.arma?.nombre ?? "Sin arma" }} 
      <button @click="editarTortuga(t)">Editar</button>
      <button @click="eliminar(t.id)">Eliminar</button>
    </div>

    <button @click="nuevo('arma')">Nueva arma</button>
    <button @click="nuevo('tortuga')">Nueva tortuga</button>
  </div>
</template>