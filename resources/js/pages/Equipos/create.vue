<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Crear Equipo',
                href: dashboard(),
            },
        ],
    },
});

const form = useForm({
    nombre: '',
    problema: '',
    marca: '',
    modelo: '',
    numero_serie: '',
    f_ingreso: '',
    f_salida: '',
});

const submit = () => {
    form.post('/equipos');
};
</script>

<template>
    <Head title="Crear Equipo" />

    <div class="p-6">

        <h1 class="text-2xl font-bold mb-6">
            Crear Equipo
        </h1>

        <form @submit.prevent="submit" class="space-y-4">

            <div v-if="Object.keys(form.errors).length" class="bg-red-50 border border-red-200 p-3 rounded">
                <ul class="text-sm text-red-700">
                    <li v-for="(msg, key) in form.errors" :key="key">{{ msg }}</li>
                </ul>
            </div>
            <div>
                <label>Nombre</label>
                <input v-model="form.nombre" type="text" class="border rounded w-full p-2">
                <p v-if="form.errors.nombre" class="text-red-600 text-sm mt-1">{{ form.errors.nombre }}</p>
            </div>

            <div>
                <label>Problema</label>
                <textarea v-model="form.problema" class="border rounded w-full p-2"></textarea>
                <p v-if="form.errors.problema" class="text-red-600 text-sm mt-1">{{ form.errors.problema }}</p>
            </div>

            <div>
                <label>Marca</label>
                <input v-model="form.marca" type="text" class="border rounded w-full p-2">
                <p v-if="form.errors.marca" class="text-red-600 text-sm mt-1">{{ form.errors.marca }}</p>
            </div>

            <div>
                <label>Modelo</label>
                <input v-model="form.modelo" type="text" class="border rounded w-full p-2">
                <p v-if="form.errors.modelo" class="text-red-600 text-sm mt-1">{{ form.errors.modelo }}</p>
            </div>

            <div>
                <label>Número de Serie</label>
                <input v-model="form.numero_serie" type="text" class="border rounded w-full p-2">
                <p v-if="form.errors.numero_serie" class="text-red-600 text-sm mt-1">{{ form.errors.numero_serie }}</p>
            </div>

            <div>
                <label>Fecha de ingreso</label>
                <input v-model="form.f_ingreso" type="date" class="border rounded w-full p-2">
                <p v-if="form.errors.f_ingreso" class="text-red-600 text-sm mt-1">{{ form.errors.f_ingreso }}</p>
            </div>

            <div>
                <label>Fecha de salida</label>
                <input v-model="form.f_salida" type="date" class="border rounded w-full p-2">
                <p v-if="form.errors.f_salida" class="text-red-600 text-sm mt-1">{{ form.errors.f_salida }}</p>
            </div>

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded"
            >
                Guardar
            </button>

        </form>

    </div>
</template>