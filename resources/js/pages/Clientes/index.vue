<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import PlaceholderPattern from '@/components/PlaceholderPattern.vue';
import { dashboard } from '@/routes';
import { ref } from 'vue';

interface Cliente {
    id: number;
    codigo: string;
    nombre: string;
    apellido: string;
    cedula: string;
    telefono: string;
    email: string;
    direccion: string;
    ciudad: string;
}

defineProps<{
    clientes: Cliente[];
}>();

// Delete modal state
const showDeleteModal = ref(false);
const clienteToDelete = ref<Cliente | null>(null);

const openDeleteModal = (cliente: Cliente) => {
    clienteToDelete.value = cliente;
    showDeleteModal.value = true;
};

const confirmDelete = () => {
    if (clienteToDelete.value) {
        router.delete(`/clientes/${clienteToDelete.value.id}`, {
            onFinish: () => {
                showDeleteModal.value = false;
                clienteToDelete.value = null;
            }
        });
    }
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    clienteToDelete.value = null;
};

// Create modal + form (inline)
const showCreateModal = ref(false);
const form = useForm({
    nombre: '',
    apellido: '',
    cedula: '',
    telefono: '',
    email: '',
    direccion: '',
    ciudad: '',
});

const openCreateModal = () => {
    form.reset();
    showCreateModal.value = true;
};

const cancelCreate = () => {
    showCreateModal.value = false;
    form.reset();
};

const submitCreate = () => {
    form.post('/clientes', {
        onSuccess: () => {
            showCreateModal.value = false;
            form.reset();
            router.get('/clientes');
        }
    });
};

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Clientes',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Clientes" />

    <div class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Gestión de Clientes</h1>

  <Link
    :href="'/clientes/create'"
    class="rounded bg-blue-600 px-4 py-2 text-white hover:bg-blue-700 transition-colors inline-flex items-center justify-center"
>
    Nuevo Cliente
</Link>
        </div>

        <div class="rounded-xl overflow-hidden shadow-2xl bg-gray-900">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-gradient-to-r from-gray-800 to-gray-900 border-b-2 border-blue-600">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Código</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Nombre</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Cédula</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Teléfono</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-100 uppercase tracking-wider">Ciudad</th>
                            <th class="px-6 py-4 text-center text-sm font-semibold text-gray-100 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-700">
                        <tr
                            v-for="cliente in clientes"
                            :key="cliente.id"
                            class="bg-gray-850 hover:bg-gray-800 transition-colors duration-200 ease-in-out"
                        >
                            <td class="px-6 py-4 text-sm text-blue-400 font-mono font-bold">{{ cliente.codigo }}</td>
                            <td class="px-6 py-4 text-sm text-gray-200 font-medium">{{ cliente.nombre }} {{ cliente.apellido }}</td>
                            <td class="px-6 py-4 text-sm text-gray-300">{{ cliente.cedula }}</td>
                            <td class="px-6 py-4 text-sm text-gray-300">{{ cliente.telefono }}</td>
                            <td class="px-6 py-4 text-sm text-gray-300">{{ cliente.email }}</td>
                            <td class="px-6 py-4 text-sm text-gray-300">{{ cliente.ciudad }}</td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex justify-center gap-2">
                                    <Link
                                        :href="`/clientes/${cliente.id}/edit`"
                                        class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 transition-colors duration-150"
                                    >
                                        Editar
                                    </Link>

                                    <button
                                        @click="openDeleteModal(cliente)"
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

        <div v-if="clientes.length === 0" class="relative mt-6">
    <PlaceholderPattern />
</div>

        <!-- Modal Crear Cliente (inline) -->
        <div v-if="showCreateModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
            <div class="bg-gray-900 rounded-xl shadow-2xl max-w-2xl w-full border border-gray-800 animate-in fade-in zoom-in duration-300">
                <div class="bg-gradient-to-r from-gray-800 to-gray-900 px-6 py-4 border-b border-gray-800">
                    <h2 class="text-xl font-bold text-gray-100">Nuevo Cliente</h2>
                </div>

                <div class="px-6 py-4">
                    <!-- Error summary -->
                    <div v-if="Object.keys(form.errors).length > 0" class="mb-4 p-3 bg-red-900 border border-red-700 rounded-lg">
                        <p class="text-red-200 text-sm font-semibold">Por favor, corrija los siguientes errores:</p>
                        <ul class="text-red-300 text-sm mt-2 ml-4 list-disc">
                            <li v-for="(error, field) in form.errors" :key="field">{{ error }}</li>
                        </ul>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm text-gray-300">Nombre</label>
                            <input v-model="form.nombre" type="text" class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100" :disabled="form.processing" />
                        </div>

                        <div>
                            <label class="text-sm text-gray-300">Apellido</label>
                            <input v-model="form.apellido" type="text" class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100" :disabled="form.processing" />
                        </div>

                        <div>
                            <label class="text-sm text-gray-300">Cédula</label>
                            <input v-model="form.cedula" type="text" class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100" :disabled="form.processing" />
                        </div>

                        <div>
                            <label class="text-sm text-gray-300">Teléfono</label>
                            <input v-model="form.telefono" type="text" class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100" :disabled="form.processing" />
                        </div>

                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-300">Email</label>
                            <input v-model="form.email" type="email" class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100" :disabled="form.processing" />
                        </div>

                        <div class="md:col-span-2">
                            <label class="text-sm text-gray-300">Dirección</label>
                            <input v-model="form.direccion" type="text" class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100" :disabled="form.processing" />
                        </div>

                        <div>
                            <label class="text-sm text-gray-300">Ciudad</label>
                            <input v-model="form.ciudad" type="text" class="mt-1 w-full rounded-lg bg-gray-800 border border-gray-700 px-3 py-2 text-gray-100" :disabled="form.processing" />
                        </div>
                    </div>
                </div>

                <div class="bg-gray-800 px-6 py-4 flex gap-3 border-t border-gray-700">
                    <button
                        @click="cancelCreate"
                        class="flex-1 px-4 py-2 bg-gray-700 text-gray-100 font-medium rounded-lg hover:bg-gray-600 transition-colors duration-150 disabled:opacity-60"
                        type="button"
                        :disabled="form.processing"
                    >
                        Cancelar
                    </button>
                    <button
                        @click="submitCreate"
                        :disabled="form.processing"
                        class="flex-1 px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors duration-150 disabled:opacity-60 flex items-center justify-center gap-2"
                        type="button"
                    >
                        <span v-if="!form.processing">Crear</span>
                        <span v-else class="flex items-center gap-2">
                            <svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z" />
                            </svg>
                            Creando...
                        </span>
                    </button>
                </div>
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
                        ¿Estás seguro de que deseas eliminar este cliente?
                    </p>
                    <p class="text-blue-400 font-semibold text-lg bg-gray-800 p-3 rounded-lg">
                        {{ clienteToDelete?.nombre }} {{ clienteToDelete?.apellido }}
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
    </div>
</template>
