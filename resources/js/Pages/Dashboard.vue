<script setup>
import { ref, computed, onMounted } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import VisitasFooter from '@/Components/VisitasFooter.vue';
import { Head } from '@inertiajs/vue3';
import { Bar, Pie } from 'vue-chartjs';
import axios from 'axios';
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
    ArcElement
} from 'chart.js';

ChartJS.register(Title, Tooltip, Legend, BarElement, CategoryScale, LinearScale, ArcElement);

const props = defineProps({
    visitas: { type: Object, required: true },
    cantUser: { type: Number },
    cantAdmin: { type: Number },
    cantCajero: { type: Number },
    cantCliente: { type: Number },
    pizzaMasVendida: { type: Object },
    pizzaMenosVendida: { type: Object },
    totalVentas: { type: String },
    chartData: { type: Object },
});

const chartTextColor = computed(() => getComputedStyle(document.documentElement).getPropertyValue('--text-color').trim());
const chartBgColor = computed(() => getComputedStyle(document.documentElement).getPropertyValue('--chart-bg-color').trim());
const chartBorderColor = computed(() => getComputedStyle(document.documentElement).getPropertyValue('--chart-border-color').trim());

const pedidosChartData = computed(() => ({
    labels: Object.keys(props.chartData.pedidos),
    datasets: [
        {
            label: 'Pedidos',
            data: Object.values(props.chartData.pedidos),
            backgroundColor: chartBgColor.value,
            borderColor: chartBorderColor.value,
            borderWidth: 1,
        },
    ],
}));

const pedidosChartOptions = computed(() => ({
    responsive: true,
    plugins: {
        legend: {
            labels: {
                color: chartTextColor.value
            }
        },
        tooltip: {
            bodyColor: chartTextColor.value,
            titleColor: chartTextColor.value
        }
    },
    scales: {
        x: {
            ticks: {
                color: chartTextColor.value,
                callback: function (value) {
                    return this.getLabelForValue(value);
                },
                maxRotation: 45,
                minRotation: 30
            },
            grid: {
                color: chartTextColor.value + '33'
            }
        },
        y: {
            ticks: {
                color: chartTextColor.value
            },
            grid: {
                color: chartTextColor.value + '33'
            }
        }
    }
}));

const pedidosPorVendedorPie = {
    labels: props.chartData.pedidosPorVendedor.map(item => item.nombre),
    datasets: [
        {
            label: 'Pedidos por Vendedor',
            data: props.chartData.pedidosPorVendedor.map(item => item.cantidad),
            backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'],
            borderColor: '#fff',
            borderWidth: 1,
        },
    ],
};

const pedidosPieOptions = computed(() => ({
    responsive: true,
    plugins: {
        legend: {
            labels: {
                color: chartTextColor.value
            }
        },
        tooltip: {
            bodyColor: chartTextColor.value,
            titleColor: chartTextColor.value
        }
    }
}));

const exportarPDF = () => {
    const canvas = document.querySelector('canvas');
    if (!canvas) {
        alert('No se encontró el gráfico');
        return;
    }
    const graficoBase64 = canvas.toDataURL('image/png');

    axios.post(route('reporte.ventas'), {
        grafico_base64: graficoBase64
    }, {
        responseType: 'blob'
    }).then(res => {
        const blob = new Blob([res.data], { type: 'application/pdf' });
        const link = document.createElement('a');
        link.href = window.URL.createObjectURL(blob);
        link.download = 'reporte_dashboard.pdf';
        link.click();
    }).catch(() => {
        alert('Error al generar el reporte');
    });
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-primary bg-primary px-4 py-2 rounded">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-card-background shadow-sm sm:rounded-lg">
                    <div class="p-6 lg:p-8 bg-background border-b border-gray-200">
                        <h3 class="font-semibold text-lg text-primary bg-primary px-4 py-2 rounded">
                            Estadísticas
                        </h3>

                        <!-- Estadísticas -->
                        <div class="flex flex-col md:flex-row gap-4">
                            <div class="bg-stat-card text-stat-card mt-5 p-3 rounded-lg flex flex-col justify-center w-full md:w-1/4">
                                <p class="font-bold">
                                    Producto más vendido:
                                    <span class="font-normal">{{ pizzaMasVendida?.producto?.nombre ?? 'N/A' }}</span>
                                </p>
                                <p>Vendido: <span>{{ pizzaMasVendida?.total_pedidos ?? 0 }}</span> veces</p>
                            </div>
                            <div class="bg-stat-card text-stat-card mt-5 p-3 rounded-lg flex flex-col justify-center w-full md:w-1/4">
                                <p class="font-bold">
                                    Producto menos vendido:
                                    <span class="font-normal">{{ pizzaMenosVendida?.producto?.nombre ?? 'N/A' }}</span>
                                </p>
                                <p>Vendido: <span>{{ pizzaMenosVendida?.total_pedidos ?? 0 }}</span> veces</p>
                            </div>
                            <div class="bg-stat-card text-stat-card mt-5 p-3 rounded-lg flex flex-col justify-center w-full md:w-1/4">
                                <p class="font-bold">
                                    Total de ganancia:
                                    <span class="font-normal">{{ totalVentas ?? '0' }} Bs.</span>
                                </p>
                            </div>
                            <div class="bg-stat-card text-stat-card mt-5 p-3 rounded-lg w-full md:w-1/4">
                                <p class="font-bold">Cantidad de usuarios: <span class="font-normal">{{ cantUser }}</span></p>
                                <p>Cantidad de supervisores: <span>{{ cantCliente }}</span></p>
                                <p>Cantidad de administradores: <span>{{ cantAdmin }}</span></p>
                                <p>Cantidad de vendedores: <span>{{ cantCajero }}</span></p>
                            </div>
                        </div>

                        <!-- Gráficos -->
                        <div class="flex flex-col md:flex-row gap-4">
                            <div class="bg-stat-card text-stat-card mt-5 p-3 rounded-lg w-full md:w-1/2">
                                <h3 class="font-semibold text-lg text-primary bg-primary px-4 py-2 rounded mb-2">
                                    Pedidos por día
                                </h3>
                                <Bar :data="pedidosChartData" :options="pedidosChartOptions" />
                            </div>
                            <div class="bg-stat-card text-stat-card mt-5 p-3 rounded-lg w-full md:w-1/2">
                                <h3 class="font-semibold text-lg text-primary bg-primary px-4 py-2 rounded mb-2">
                                    Pedidos por Vendedor
                                </h3>
                                <Pie :data="pedidosPorVendedorPie" :options="pedidosPieOptions" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <VisitasFooter :visitas="visitas.cant" />
    </AuthenticatedLayout>
</template>
