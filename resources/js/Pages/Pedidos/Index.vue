<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import Pedidos from './Components/Pedidos.vue';
import Detalles from './Components/Detalles.vue';
import CustomModal from '@/Components/CustomModal.vue';
import { ref } from 'vue';
import VisitasFooter from '@/Components/VisitasFooter.vue';

defineProps({
    pedidos: {
        type: Array,
        required: true
    },
    visitas: {
        type: Object,
        required: true
    }
});

const detalles = ref([]);
const nombre_cliente = ref('');
const total = ref(0);
const showModal = ref(false);
const pago_estado_id = ref(0);
const qr_base64 = ref('');

const showDetalles = ({ nombre_cliente: cliente, detalles: detallesRec, total: totalRec, pago_estado_id: estadoIdRec, qr_base64: qrRec }) => {
    nombre_cliente.value = cliente;
    detalles.value = detallesRec;
    total.value = parseFloat(totalRec);
    pago_estado_id.value = estadoIdRec;
    qr_base64.value = qrRec;
    showModal.value = true;
};

const cerrarModal = () => {
    showModal.value = false;
    detalles.value = [];
    total.value = 0;
};
</script>

<template>

    <Head title="Pedidos" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Pedidos
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-[var(--card-background)] shadow-sm sm:rounded-lg transition-colors">
                    <div class="p-6 text-[var(--text-color)] transition-colors">

                            <Link
                            :href="route('pedidos.create')"
                            class="block w-full sm:w-auto bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-500 transition-colors text-center mb-4"
                        >
                            + Nuevo Pedido
                        </Link>

                        <!-- Listado de pedidos -->
                        <div class="overflow-x-auto">
                            <Pedidos :pedidos="pedidos" @showDetalles="showDetalles" />
                        </div>

                        <!-- Modal con detalles -->
                        <CustomModal :show="showModal" @close="cerrarModal">
                            <Detalles :nombre_cliente="nombre_cliente" :detalles="detalles" :total="total"
                                :pago_estado_id="pago_estado_id" :qr_base64="qr_base64" />

                            <div class="text-right mt-4">
                                <button @click="cerrarModal"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded transition-colors">
                                    Cerrar
                                </button>
                            </div>
                        </CustomModal>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>

    <VisitasFooter :visitas="visitas.cant" />
</template>
