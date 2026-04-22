<script setup lang="ts">
import { ref, watch } from 'vue';

const props = defineProps<{
  modelValue: any;
  tipo: 'arma' | 'tortuga';
  armas: any[];
}>();

const emit = defineEmits([
  'close',
  'accept',
  'update:modelValue'
]);

const form = ref({ ...props.modelValue });

watch(
  () => props.modelValue,
  (newVal) => {
    form.value = { ...newVal };
    console.log(form.value);
  },
  { deep: true }
);

const guardar = () => {
  emit('accept', form.value);
};
</script>

<template>
  <form @submit.prevent>
    <h2 v-if="tipo === 'arma'">Formulario Arma</h2>
    <h2 v-else>Formulario Tortuga</h2>

    <div v-if="tipo === 'arma'">
      <input v-model="form.nombre" placeholder="Nombre" :required="true"/>

      <input v-model="form.tipo" placeholder="Tipo" :required="true"/>

      <input v-model="form.daño" placeholder="Daño" type="number" min="0" :required="true"/>
    </div>

    <div v-else>
      <input v-model="form.nombre" type="text" placeholder="Nombre" :required="true"/>

      <input v-model="form.color_antifaz" type="text" placeholder="Color de antifaz" :required="true"/>

      <input v-model="form.edad" type="number" min="0" placeholder="Edad" :required="true"/>

      <select v-model="form.arma_id">
        <option :value="null">Sin arma</option>
        <option v-for="a in armas" :key="a.id" :value="a.id">
          {{ a.nombre }}
        </option>
      </select>
    </div>

    <button type="button" @click="guardar">Guardar</button>
    <button type="button" @click="$emit('close')">Cancelar</button>
  </form>
</template>
