<script setup>
defineProps({
    pedidos: {
        type: Array,
        required: true
    }
});

const emit = defineEmits(['showDetalles']);
</script>

<template>
    <div
        class="p-4 sm:p-6 lg:p-8 bg-[var(--bg-color)] border-b border-gray-200 text-[var(--text-color)] transition-colors">
        <div class="bg-[var(--card-background)] rounded-lg overflow-x-auto shadow-sm transition-colors">
            <table class="w-full min-w-[900px] text-xs sm:text-sm">
                <thead>
                    <tr class="text-[var(--primary-text-color)] bg-[var(--header-color)] transition-colors">
                        <th class="px-3 py-3">#</th>
                        <th class="px-3 py-3">Fecha</th>
                        <th class="px-3 py-3">Total</th>
                        <th class="px-3 py-3">Método de pago</th>
                        <th class="px-3 py-3">Estado</th>
                        <th class="px-3 py-3">Estado del pago</th>
                        <th class="px-3 py-3">Detalles</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="pedido in pedidos" :key="pedido.id"
                        class="border-t border-gray-300 hover:bg-[var(--hover-background)] transition duration-200 text-[var(--text-color)]">
                        <td class="px-4 py-2 text-center">{{ pedido.id }}</td>
                        <td class="px-4 py-2 text-center">{{ pedido.fecha_literal }}</td>
                        <td class="px-4 py-2 text-center">{{ pedido.total }}</td>
                        <td class="px-4 py-2 text-center">{{ pedido.pago_metodo.nombre }}</td>
                        <td class="px-4 py-2 text-center">{{ pedido.pedido_estado.nombre }}</td>
                        <td class="px-4 py-2 text-center">{{ pedido.pago_estado.nombre }}</td>
                        <td class="px-4 py-2 text-center">
                            <div class="flex flex-wrap justify-center gap-2">
                                <!-- Botón Ver -->
                                <button
                                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors"
                                    @click="$emit('showDetalles', {
                                        detalles: pedido.detalles,
                                        nombre_cliente: pedido.nombre_cliente,
                                        total: pedido.total,
                                        pago_estado_id: pedido.pago_estado_id,
                                        qr_base64: pedido.qr_base64
                                    })">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path
                                            d="M10 3C5 3 1.73 7.11 1 10c.73 2.89 4 7 9 7s8.27-4.11 9-7c-.73-2.89-4-7-9-7zm0 12a5 5 0 110-10 5 5 0 010 10zm0-8a3 3 0 100 6 3 3 0 000-6z" />
                                    </svg>
                                    Ver
                                </button>

                                <!-- Botón PDF -->
                                <a :href="route('pedidos.comprobante', pedido.id)" target="_blank"
                                    class="inline-flex items-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-white"
                                        viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M3 14a1 1 0 011-1h3v-4H5.414a1 1 0 00-.707 1.707l4.293 4.293a1 1 0 001.414 0l4.293-4.293A1 1 0 0014.586 9H13v4h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    PDF
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
