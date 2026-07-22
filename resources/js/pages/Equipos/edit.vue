<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';

interface Equipo {
    id: number;
    nombre: string;
    descripcion: string | null;
    marca: string | null;
    modelo: string | null;
    numero_serie: string | null;
    propetario: string;
    f_ingreso: string;
    f_salida: string | null;
}

const props = defineProps<{
    equipo: Equipo;
}>();

const form = useForm({
    nombre: props.equipo.nombre,
    descripcion: props.equipo.descripcion ?? '',
    marca: props.equipo.marca ?? '',
    modelo: props.equipo.modelo ?? '',
    numero_serie: props.equipo.numero_serie ?? '',
    f_ingreso: props.equipo.f_ingreso,
    f_salida: props.equipo.f_salida ?? '',
});

const submit = () => {
    form.put(`/equipos/${props.equipo.id}`);
};
</script>

<template>
    <Head title="Editar Equipo" />

    <div class="p-6 max-w-2xl mx-auto">
        <div class="rounded-xl overflow-hidden shadow-2xl bg-gray-900">
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 border-b-2 border-blue-600 px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-100">Editar Equipo</h1>
            </div>

            <div class="p-6">
                <form @submit.prevent="submit" class="space-y-4">
                    <div v-if="Object.keys(form.errors).length" class="bg-red-900/20 border border-red-600 p-4 rounded-lg">
                        <ul class="text-sm text-red-300">
                            <li v-for="(msg, key) in form.errors" :key="key" class="mb-1">
                                <strong>{{ key }}:</strong> {{ msg }}
                            </li>
                        </ul>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Nombre *</label>
                            <input
                                v-model="form.nombre"
                                type="text"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="Nombre del equipo"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Marca</label>
                            <input
                                v-model="form.marca"
                                type="text"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="Marca"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Modelo</label>
                            <input
                                v-model="form.modelo"
                                type="text"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="Modelo"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Número de Serie</label>
                            <input
                                v-model="form.numero_serie"
                                type="text"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="Número de serie"
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Fecha de Ingreso *</label>
                            <input
                                v-model="form.f_ingreso"
                                type="date"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 focus:border-blue-600 focus:outline-none transition"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Fecha de Salida</label>
                            <input
                                v-model="form.f_salida"
                                type="date"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 focus:border-blue-600 focus:outline-none transition"
                            >
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Descripción</label>
                        <textarea
                            v-model="form.descripcion"
                            class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                            placeholder="Descripción"
                            rows="4"
                        ></textarea>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="flex-1 px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 disabled:bg-blue-800 transition-colors duration-150"
                        >
                            {{ form.processing ? 'Guardando...' : 'Guardar Cambios' }}
                        </button>

                        <a
                            href="/equipos"
                            class="flex-1 px-4 py-2 bg-gray-700 text-gray-100 font-medium rounded-lg hover:bg-gray-600 transition-colors duration-150 text-center"
                        >
                            Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>
