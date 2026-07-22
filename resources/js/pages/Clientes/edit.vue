<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';

interface Cliente {
    id: number;
    nombre: string;
    apellido: string;
    cedula: string;
    telefono: string;
    email: string;
    direccion: string;
    ciudad: string;
}

const props = defineProps<{
    cliente: Cliente;
}>();

const form = useForm({
    nombre: props.cliente.nombre,
    apellido: props.cliente.apellido,
    cedula: props.cliente.cedula,
    telefono: props.cliente.telefono,
    email: props.cliente.email,
    direccion: props.cliente.direccion,
    ciudad: props.cliente.ciudad,
});

const submit = () => {
    form.put(`/clientes/${props.cliente.id}`);
};
</script>

<template>
    <Head title="Editar Cliente" />

    <div class="p-6 max-w-2xl mx-auto">
        <div class="rounded-xl overflow-hidden shadow-2xl bg-gray-900">
            <div class="bg-gradient-to-r from-gray-800 to-gray-900 border-b-2 border-blue-600 px-6 py-4">
                <h1 class="text-2xl font-bold text-gray-100">Editar Cliente</h1>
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
                                placeholder="Nombre del cliente"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Apellido *</label>
                            <input
                                v-model="form.apellido"
                                type="text"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="Apellido del cliente"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Cédula *</label>
                            <input
                                v-model="form.cedula"
                                type="text"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="Ej: 1701234567"
                                maxlength="10"
                                required
                            >
                            <p class="text-xs text-gray-400 mt-1">Cédula ecuatoriana válida de 10 dígitos</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Teléfono *</label>
                            <input
                                v-model="form.telefono"
                                type="tel"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="Ej: +593 9 99999999"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Email *</label>
                            <input
                                v-model="form.email"
                                type="email"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="correo@ejemplo.com"
                                required
                            >
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">Ciudad *</label>
                            <input
                                v-model="form.ciudad"
                                type="text"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="Ciudad donde vive"
                                required
                            >
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Dirección *</label>
                            <textarea
                                v-model="form.direccion"
                                class="w-full px-4 py-2 bg-gray-800 border border-gray-700 rounded-lg text-gray-100 placeholder-gray-500 focus:border-blue-600 focus:outline-none transition"
                                placeholder="Dirección completa del cliente"
                                rows="3"
                                required
                            ></textarea>
                        </div>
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
                            href="/clientes"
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
