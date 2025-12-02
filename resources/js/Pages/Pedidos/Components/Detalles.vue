<script setup>
defineProps({
    nombre_cliente: {
        type: String,
        required: true
    },
    detalles: {
        type: Array,
        required: true
    },
    total: {
        type: Number,
        required: true
    },
    pago_estado_id: {
        type: Number,
        required: false,
        default: 0
    },
    qr_base64: {
        type: String,
        required: false,
        default: ''
    }
});
</script>

<template>
    <div
        class="p-6 lg:p-8 bg-[var(--card-background)] border-b border-gray-200 text-[var(--text-color)] transition-colors">
        <div class="bg-[var(--header-color)] rounded-lg p-4 transition-colors">
            <h3 class="text-lg font-bold mb-2">Cliente: {{ nombre_cliente }}</h3>
            <div class="overflow-y-auto max-h-80">
                <table class="w-full">
                    <thead>
                        <tr class="text-[var(--primary-text-color)] bg-[var(--header-color)]">
                            <th class="px-3 py-3">Producto</th>
                            <th class="px-3 py-3">Cantidad</th>
                            <th class="px-3 py-3">Precio Unitario</th>
                            <th class="px-3 py-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="detalle in detalles" :key="detalle.id"
                            class="border-t border-gray-300 hover:bg-[var(--bg-color)] transition text-[var(--text-color)]">
                            <td class="px-6 py-4 text-center">{{ detalle.producto.nombre }}</td>
                            <td class="px-6 py-4 text-center">{{ detalle.cantidad }}</td>
                            <td class="px-6 py-4 text-center">{{ detalle.producto.precio }} Bs.</td>
                            <td class="px-6 py-4 text-center">{{ detalle.subtotal }} Bs.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 flex justify-end">
            <div class="bg-[var(--header-color)] p-3 rounded-lg">
                <p>
                    <span class="font-bold">Total: </span>
                    <span>{{ total }} Bs.</span>
                </p>
            </div>
        </div>

        <div v-if="pago_estado_id === 1 && qr_base64" class="mt-6 text-center">
            <p class="font-semibold mb-2">Escanea el siguiente QR para realizar el pago:</p>
            <img :src="qr_base64" alt="Código QR de pago"
                class="mx-auto w-64 h-64 object-contain transition duration-500 ease-in-out transform hover:scale-105" />
        </div>
    </div>
</template>
