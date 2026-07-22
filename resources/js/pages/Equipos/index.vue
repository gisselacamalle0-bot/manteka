<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { dashboard } from '@/routes';
import { ref } from 'vue';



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

defineProps<{
    equipos: Equipo[];
}>();

const showDeleteModal = ref(false);
const equipoToDelete = ref<Equipo | null>(null);

const openDeleteModal = (equipo: Equipo) => {
    equipoToDelete.value = equipo;
    showDeleteModal.value = true;
};

const confirmDelete = () => {
    if (equipoToDelete.value) {
        router.delete(`/equipos/${equipoToDelete.value.id}`, {
            onFinish: () => {
                showDeleteModal.value = false;
                equipoToDelete.value = null;
            }
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    equipoToDelete.value = null;
};

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Equipos',
                href: dashboard(),
            },
        ],
    },
});
</script>


<template>
    <Head title="Equipos" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Gestión de Equipos</h1>

            <Link
                href="/equipos/create"
                class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700"
            >
                Nuevo Equipo
            </Link>
        </div>

<div class="rounded-xl overflow-hidden shadow-2xl bg-gray-900">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-gray-800 to-gray-900 border-b-2 border-blue-600">
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Marca</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Modelo</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Ingreso</th>
                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-100 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-700">
                <tr
                    v-for="equipo in equipos"
                    :key="equipo.id"
                    class="bg-gray-850 hover:bg-gray-800 transition-colors duration-200 ease-in-out"
                >
                    <td class="px-6 py-4 text-sm text-gray-200 font-medium">{{ equipo.nombre }}</td>
                    <td class="px-6 py-4 text-sm text-gray-300">{{ equipo.marca || '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-300">{{ equipo.modelo || '-' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-300">{{ equipo.f_ingreso }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex justify-center gap-2">
                            <Link
                                :href="`/equipos/${equipo.id}/edit`"
                                class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-150"
                            >
                                Editar
                            </Link>

                            <button
                                @click="openDeleteModal(equipo)"
                                class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-medium text-white bg-red-600 hover:bg-red-700 transition-colors duration-150"
                            >
                                Eliminar
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

            <div v-if="equipos.length === 0" class="mt-6">
                <PlaceholderPattern />
            </div>

        </div>

        <!-- Modal de Confirmación de Eliminación -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-gray-900 rounded-xl shadow-2xl max-w-md w-full border border-gray-800 animate-in fade-in zoom-in duration-300">
                <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-6 py-4 border-b border-gray-800">
                    <h2 class="text-xl font-bold text-gray-100 flex items-center gap-2">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4v2m0 4v2m0-16a9 9 0 110 18 9 9 0 010-18z" />
                        </svg>
                        Confirmar Eliminación
                    </h2>
                </div>

                <div class="px-6 py-4">
                    <p class="text-gray-300 mb-2">
                        ¿Estás seguro de que deseas eliminar el equipo?
                    </p>
                    <p class="text-blue-400 font-semibold text-lg bg-gray-800 p-3 rounded-lg">
                        {{ equipoToDelete?.nombre }}
                    </p>
                    <p class="text-gray-400 text-sm mt-3">
                        Esta acción no se puede deshacer.
                    </p>
                </div>

                <div class="bg-gray-800 px-6 py-4 flex gap-3 border-t border-gray-700">
                    <button
                        @click="cancelDelete"
                        class="flex-1 px-4 py-2 bg-gray-700 text-gray-100 font-medium rounded-lg hover:bg-gray-600 transition-colors duration-150"
                    >
                        Cancelar
                    </button>
                    <button
                        @click="confirmDelete"
                        class="flex-1 px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors duration-150"
                    >
                        Eliminar
                    </button>
                </div>
            </div>
        </div>

    
</template>