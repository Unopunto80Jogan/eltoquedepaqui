<div class="py-8 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 space-y-6">

        {{-- CABECERA --}}
        <div class="flex items-center gap-4">
            <a href="{{ route('dashboard') }}" class="bg-white border-2 border-gray-100 text-gray-700 p-3 rounded-2xl shadow-md flex items-center gap-2 font-bold text-sm active:scale-95 transition-all">
                ← Inicio
            </a>
            <h1 class="text-4xl font-black text-gray-800 tracking-tighter">📊 MI NEGOCIO</h1>
        </div>

        {{-- DATOS para JS (wire:ignore) --}}
        <div
            id="analytics-data"
            data-ingresos="{{ json_encode($ingresosPorMes) }}"
            data-clientes="{{ json_encode($topClientes) }}"
            data-servicios="{{ json_encode($distribucionServicios) }}"
            data-dias="{{ json_encode($pedidosPorDia) }}"
            wire:ignore
        ></div>

        {{-- PESTAÑAS --}}
        <div class="grid grid-cols-3 gap-2">
            <button
                wire:click="setTab('finanzas')"
                class="p-3 rounded-2xl font-black text-sm uppercase tracking-tighter transition-all active:scale-95 {{ $tab === 'finanzas' ? 'bg-pink-500 text-white shadow-lg' : 'bg-white text-gray-700 border-2 border-gray-100' }}"
            >💰 Finanzas</button>
            <button
                wire:click="setTab('estadisticas')"
                class="p-3 rounded-2xl font-black text-sm uppercase tracking-tighter transition-all active:scale-95 {{ $tab === 'estadisticas' ? 'bg-pink-500 text-white shadow-lg' : 'bg-white text-gray-700 border-2 border-gray-100' }}"
            >📈 Estadísticas</button>
            <button
                wire:click="setTab('pdf')"
                class="p-3 rounded-2xl font-black text-sm uppercase tracking-tighter transition-all active:scale-95 {{ $tab === 'pdf' ? 'bg-pink-500 text-white shadow-lg' : 'bg-white text-gray-700 border-2 border-gray-100' }}"
            >📄 PDF</button>
        </div>

        {{-- ===================== PESTAÑA FINANZAS ===================== --}}
        @if($tab === 'finanzas')

            {{-- FILTROS RÁPIDOS --}}
            <div class="bg-white rounded-3xl shadow-md p-4 space-y-4">
                <p class="font-black text-gray-700 text-sm uppercase tracking-tighter">Periodo</p>
                <div class="grid grid-cols-3 gap-2">
                    @foreach(['today'=>'HOY','week'=>'SEMANA','month'=>'MES','year'=>'AÑO','all'=>'TODO'] as $key=>$label)
                        <button
                            wire:click="setQuickFilter('{{ $key }}')"
                            class="p-3 rounded-2xl font-black text-xs uppercase tracking-tighter transition-all active:scale-95 {{ $quickFilter === $key ? 'bg-pink-500 text-white shadow-md' : 'bg-slate-100 text-gray-700' }}"
                        >{{ $label }}</button>
                    @endforeach
                </div>

                {{-- RANGO PERSONALIZADO --}}
                <div class="flex gap-2 items-center">
                    <input
                        type="date"
                        wire:model="dateFrom"
                        class="flex-1 p-3 border-2 border-gray-100 rounded-2xl text-sm text-gray-700 bg-slate-100"
                    >
                    <span class="text-gray-500 font-bold text-sm">—</span>
                    <input
                        type="date"
                        wire:model="dateTo"
                        class="flex-1 p-3 border-2 border-gray-100 rounded-2xl text-sm text-gray-700 bg-slate-100"
                    >
                    <button
                        wire:click="applyCustomFilter"
                        class="bg-pink-500 text-white px-4 p-3 rounded-2xl font-black text-sm uppercase tracking-tighter active:scale-95 transition-all shadow-md"
                    >OK</button>
                </div>
            </div>

            {{-- KPI CARDS - div#pdf-content --}}
            <div id="pdf-content">
                <div class="grid grid-cols-2 gap-4">
                    {{-- CAJA REAL --}}
                    <div class="bg-green-500 text-white p-6 rounded-3xl shadow-xl flex flex-col">
                        <span class="text-xs font-bold uppercase tracking-tighter opacity-90">💰 Caja Real</span>
                        <span class="text-3xl font-black tracking-tighter mt-2">{{ number_format($cajaReal, 2, ',', '.') }}€</span>
                        <span class="text-xs opacity-75 mt-1">Cobrado y entregado</span>
                    </div>

                    {{-- PREVISIÓN --}}
                    <div class="bg-orange-500 text-white p-6 rounded-3xl shadow-xl flex flex-col">
                        <span class="text-xs font-bold uppercase tracking-tighter opacity-90">📈 Previsión</span>
                        <span class="text-3xl font-black tracking-tighter mt-2">{{ number_format($previsionCobro, 2, ',', '.') }}€</span>
                        <span class="text-xs opacity-75 mt-1">Pendiente de cobrar</span>
                    </div>

                    {{-- TICKET MEDIO --}}
                    <div class="p-6 rounded-3xl shadow-xl flex flex-col text-white" style="background:#3b82f6;">
                        <span class="text-xs font-bold uppercase tracking-tighter opacity-90">🎫 Ticket Medio</span>
                        <span class="text-3xl font-black tracking-tighter mt-2">
                            @if($ticketMedio > 0)
                                {{ number_format($ticketMedio, 2, ',', '.') }}€
                            @else
                                —
                            @endif
                        </span>
                        <span class="text-xs opacity-75 mt-1">Por arreglo entregado</span>
                    </div>

                    {{-- ARREGLOS ENTREGADOS --}}
                    <div class="bg-pink-500 text-white p-6 rounded-3xl shadow-xl flex flex-col">
                        <span class="text-xs font-bold uppercase tracking-tighter opacity-90">📦 Entregados</span>
                        <span class="text-3xl font-black tracking-tighter mt-2">{{ $totalArreglosEntregados }}</span>
                        <span class="text-xs opacity-75 mt-1">Arreglos completados</span>
                    </div>
                </div>
            </div>

            {{-- GRÁFICO: Ingresos por mes --}}
            <div class="bg-white rounded-3xl shadow-md p-6 space-y-4">
                <h2 class="font-black text-gray-800 text-lg tracking-tighter">📅 Ingresos por mes</h2>
                <div wire:ignore>
                    <canvas id="chartIngresos" style="width:100%;max-height:280px;"></canvas>
                </div>
            </div>

            {{-- GRÁFICO: Top 5 clientes --}}
            <div class="bg-white rounded-3xl shadow-md p-6 space-y-4">
                <h2 class="font-black text-gray-800 text-lg tracking-tighter">🏆 Top 5 clientes</h2>
                @if(count($topClientes) > 0)
                    <div wire:ignore>
                        <canvas id="chartClientes" style="width:100%;max-height:280px;"></canvas>
                    </div>
                    <div class="space-y-2 mt-4">
                        @foreach($topClientes as $i => $cliente)
                            <div class="flex items-center gap-3">
                                <span class="w-6 h-6 rounded-full bg-pink-500 text-white text-xs font-black flex items-center justify-center">{{ $i+1 }}</span>
                                <span class="flex-1 font-bold text-gray-700 text-sm">{{ $cliente['nombre'] }}</span>
                                <span class="font-black text-gray-800 text-sm">{{ number_format($cliente['total'], 2, ',', '.') }}€</span>
                                <span class="text-xs text-gray-500">{{ $cliente['pedidos'] }} arreglos</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-sm text-center py-4">Sin datos aún</p>
                @endif
            </div>

        @endif

        {{-- ===================== PESTAÑA ESTADÍSTICAS ===================== --}}
        @if($tab === 'estadisticas')

            {{-- STAT CARDS de tiempo --}}
            <div class="grid grid-cols-1 gap-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-white rounded-3xl shadow-md p-6 flex flex-col items-center text-center">
                        <span class="text-2xl font-black text-gray-800">
                            @if($tiempoMedioProduccion !== null)
                                {{ $tiempoMedioProduccion }} días
                            @else
                                —
                            @endif
                        </span>
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-tighter mt-2">⏱ Producción</span>
                        <span class="text-xs text-gray-400 mt-1">Entrada → Listo</span>
                    </div>
                    <div class="bg-white rounded-3xl shadow-md p-6 flex flex-col items-center text-center">
                        <span class="text-2xl font-black text-gray-800">
                            @if($tiempoMedioRecogida !== null)
                                {{ $tiempoMedioRecogida }} días
                            @else
                                —
                            @endif
                        </span>
                        <span class="text-xs font-bold text-gray-500 uppercase tracking-tighter mt-2">📬 Recogida</span>
                        <span class="text-xs text-gray-400 mt-1">Listo → Recogido</span>
                    </div>
                </div>

                <div class="bg-white rounded-3xl shadow-md p-6 flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-white font-black text-2xl {{ $arreglosAtascados > 0 ? 'bg-red-500' : 'bg-green-500' }}">
                        {{ $arreglosAtascados }}
                    </div>
                    <div>
                        <p class="font-black text-gray-800">Arreglos atascados</p>
                        <p class="text-xs text-gray-500">En estado "Listo" hace más de 7 días sin recoger</p>
                    </div>
                </div>
            </div>

            {{-- GRÁFICO: Distribución de servicios --}}
            <div class="bg-white rounded-3xl shadow-md p-6 space-y-4">
                <h2 class="font-black text-gray-800 text-lg tracking-tighter">✂️ Tipos de arreglos</h2>
                @if(count($distribucionServicios) > 0)
                    <div wire:ignore>
                        <canvas id="chartServicios" style="width:100%;max-height:300px;"></canvas>
                    </div>
                @else
                    <p class="text-gray-500 text-sm text-center py-4">Sin datos aún</p>
                @endif
            </div>

            {{-- GRÁFICO: Pedidos por día de semana --}}
            <div class="bg-white rounded-3xl shadow-md p-6 space-y-4">
                <h2 class="font-black text-gray-800 text-lg tracking-tighter">📆 Actividad semanal</h2>
                <div wire:ignore>
                    <canvas id="chartDias" style="width:100%;max-height:240px;"></canvas>
                </div>
            </div>

            {{-- INVENTARIO --}}
            <div class="bg-white rounded-3xl shadow-md p-6 space-y-3">
                <h2 class="font-black text-gray-800 text-lg tracking-tighter">🧵 Estado del Inventario</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-red-500 text-white p-4 rounded-2xl text-center">
                        <p class="text-3xl font-black">{{ $materialesAgotados }}</p>
                        <p class="text-xs font-bold uppercase tracking-tighter opacity-90 mt-1">Agotados</p>
                    </div>
                    <div class="bg-yellow-400 text-white p-4 rounded-2xl text-center">
                        <p class="text-3xl font-black">{{ $materialesPoco }}</p>
                        <p class="text-xs font-bold uppercase tracking-tighter opacity-90 mt-1">Poco stock</p>
                    </div>
                </div>
                @if($materialesAgotados > 0 || $materialesPoco > 0)
                    <a href="{{ route('inventory.index') }}" class="block w-full text-center bg-slate-100 text-gray-700 p-3 rounded-2xl font-black text-sm uppercase tracking-tighter active:scale-95 transition-all">Ver inventario →</a>
                @else
                    <p class="text-green-500 font-bold text-sm text-center">✓ Todo el stock en orden</p>
                @endif
            </div>

        @endif

        {{-- ===================== PESTAÑA PDF ===================== --}}
        @if($tab === 'pdf')

            <div class="bg-white rounded-3xl shadow-md p-8 space-y-6 text-center">
                <div class="text-6xl">📄</div>
                <h2 class="font-black text-gray-800 text-2xl tracking-tighter">Informe de Negocio</h2>
                <p class="text-gray-500 text-sm">El informe PDF incluye:</p>
                <ul class="text-left text-gray-700 text-sm space-y-2 inline-block">
                    <li class="flex items-center gap-2"><span class="text-green-500 font-black">✓</span> Caja real y previsión de cobro</li>
                    <li class="flex items-center gap-2"><span class="text-green-500 font-black">✓</span> Ticket medio y arreglos entregados</li>
                    <li class="flex items-center gap-2"><span class="text-green-500 font-black">✓</span> Tiempos de producción y recogida</li>
                    <li class="flex items-center gap-2"><span class="text-green-500 font-black">✓</span> Estado del inventario</li>
                    <li class="flex items-center gap-2"><span class="text-green-500 font-black">✓</span> Fecha y hora de generación</li>
                </ul>
                <button
                    onclick="window.generarPDF()"
                    class="w-full bg-pink-500 text-white p-6 rounded-3xl font-black text-xl uppercase tracking-tighter shadow-xl active:scale-95 transition-all border-b-4 border-pink-700"
                    style="border-bottom-width:8px;border-bottom-color:#be185d;"
                >
                    📄 DESCARGAR INFORME PDF
                </button>
                <p class="text-xs text-gray-400">El archivo se guardará como "informe-paqui-[fecha].pdf"</p>
            </div>

            {{-- Datos visibles para html2canvas --}}
            <div id="pdf-export-block" class="bg-white rounded-3xl shadow-md p-6 space-y-4">
                <h3 class="font-black text-gray-800 text-lg tracking-tighter border-b-2 border-pink-100 pb-2">Resumen del negocio</h3>
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-green-500 text-white p-4 rounded-2xl">
                        <p class="text-xs font-bold uppercase opacity-90">Caja Real</p>
                        <p class="text-2xl font-black">{{ number_format($cajaReal, 2, ',', '.') }}€</p>
                    </div>
                    <div class="bg-orange-500 text-white p-4 rounded-2xl">
                        <p class="text-xs font-bold uppercase opacity-90">Previsión</p>
                        <p class="text-2xl font-black">{{ number_format($previsionCobro, 2, ',', '.') }}€</p>
                    </div>
                    <div class="p-4 rounded-2xl text-white" style="background:#3b82f6;">
                        <p class="text-xs font-bold uppercase opacity-90">Ticket Medio</p>
                        <p class="text-2xl font-black">{{ $ticketMedio > 0 ? number_format($ticketMedio, 2, ',', '.') . '€' : '—' }}</p>
                    </div>
                    <div class="bg-pink-500 text-white p-4 rounded-2xl">
                        <p class="text-xs font-bold uppercase opacity-90">Entregados</p>
                        <p class="text-2xl font-black">{{ $totalArreglosEntregados }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 mt-2">
                    <div class="bg-slate-100 p-4 rounded-2xl">
                        <p class="text-xs font-bold text-gray-500 uppercase">Tiempo producción</p>
                        <p class="text-xl font-black text-gray-800">{{ $tiempoMedioProduccion !== null ? $tiempoMedioProduccion . ' días' : '—' }}</p>
                    </div>
                    <div class="bg-slate-100 p-4 rounded-2xl">
                        <p class="text-xs font-bold text-gray-500 uppercase">Tiempo recogida</p>
                        <p class="text-xl font-black text-gray-800">{{ $tiempoMedioRecogida !== null ? $tiempoMedioRecogida . ' días' : '—' }}</p>
                    </div>
                </div>
            </div>

        @endif

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
(function () {
    let charts = {};

    function destroyCharts() {
        Object.values(charts).forEach(c => { try { c.destroy(); } catch(e){} });
        charts = {};
    }

    function getChartColors() {
        return ['#ec4899','#f97316','#22c55e','#3b82f6','#a855f7','#14b8a6','#f59e0b','#ef4444','#64748b'];
    }

    function initCharts() {
        destroyCharts();
        const dataEl = document.getElementById('analytics-data');
        if (!dataEl) return;

        const ingresos   = JSON.parse(dataEl.dataset.ingresos  || '[]');
        const clientes   = JSON.parse(dataEl.dataset.clientes  || '[]');
        const servicios  = JSON.parse(dataEl.dataset.servicios || '[]');
        const dias       = JSON.parse(dataEl.dataset.dias      || '[]');
        const colors     = getChartColors();

        // Gráfico: Ingresos por mes
        const ctxIngresos = document.getElementById('chartIngresos');
        if (ctxIngresos && ingresos.length > 0) {
            charts.ingresos = new Chart(ctxIngresos, {
                type: 'bar',
                data: {
                    labels: ingresos.map(r => r.mes),
                    datasets: [{
                        label: 'Ingresos (€)',
                        data: ingresos.map(r => r.total),
                        backgroundColor: '#ec4899',
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: v => v + '€' } }
                    }
                }
            });
        }

        // Gráfico: Top clientes
        const ctxClientes = document.getElementById('chartClientes');
        if (ctxClientes && clientes.length > 0) {
            charts.clientes = new Chart(ctxClientes, {
                type: 'bar',
                data: {
                    labels: clientes.map(c => c.nombre),
                    datasets: [{
                        label: 'Facturación (€)',
                        data: clientes.map(c => c.total),
                        backgroundColor: colors.slice(0, clientes.length),
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { beginAtZero: true, ticks: { callback: v => v + '€' } }
                    }
                }
            });
        }

        // Gráfico: Distribución de servicios (doughnut)
        const ctxServicios = document.getElementById('chartServicios');
        if (ctxServicios && servicios.length > 0) {
            charts.servicios = new Chart(ctxServicios, {
                type: 'doughnut',
                data: {
                    labels: servicios.map(s => s.label),
                    datasets: [{
                        data: servicios.map(s => s.count),
                        backgroundColor: colors.slice(0, servicios.length),
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                label: ctx => {
                                    const s = servicios[ctx.dataIndex];
                                    return ` ${s.label}: ${s.count} arreglos (${s.total.toFixed(2)}€)`;
                                }
                            }
                        }
                    }
                }
            });
        }

        // Gráfico: Pedidos por día de semana (bar)
        const ctxDias = document.getElementById('chartDias');
        if (ctxDias) {
            charts.dias = new Chart(ctxDias, {
                type: 'bar',
                data: {
                    labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
                    datasets: [{
                        label: 'Pedidos',
                        data: dias,
                        backgroundColor: ['#ec4899','#f97316','#22c55e','#3b82f6','#a855f7','#14b8a6','#f59e0b'],
                        borderRadius: 8,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', initCharts);
    document.addEventListener('livewire:navigated', initCharts);
    document.addEventListener('livewire:updated', () => setTimeout(initCharts, 50));

    // ---- PDF ----
    window.generarPDF = async function () {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF({ orientation: 'p', unit: 'mm', format: 'a4' });
        const today = new Date();
        const dateStr = today.toLocaleDateString('es-ES', { year:'numeric', month:'2-digit', day:'2-digit' });
        const dateFile = today.toISOString().slice(0,10);

        // Cabecera
        doc.setFontSize(22);
        doc.setFont('helvetica', 'bold');
        doc.setTextColor(236, 72, 153); // pink-500
        doc.text('{{ config('app.name') }}', 15, 20);

        doc.setFontSize(14);
        doc.setFont('helvetica', 'normal');
        doc.setTextColor(100, 100, 100);
        doc.text('Informe de Negocio', 15, 28);

        doc.setFontSize(10);
        doc.setTextColor(150, 150, 150);
        doc.text('Generado el ' + dateStr, 15, 35);

        doc.setDrawColor(236, 72, 153);
        doc.setLineWidth(0.5);
        doc.line(15, 38, 195, 38);

        // KPIs en texto
        const pdfBlock = document.getElementById('pdf-export-block');
        if (pdfBlock) {
            try {
                const canvas = await html2canvas(pdfBlock, { scale: 2, useCORS: true });
                const imgData = canvas.toDataURL('image/png');
                const imgWidth = 180;
                const imgHeight = (canvas.height * imgWidth) / canvas.width;
                doc.addImage(imgData, 'PNG', 15, 45, imgWidth, imgHeight);
            } catch(e) {
                doc.setFontSize(11);
                doc.setTextColor(50,50,50);
                doc.text('Error al generar imagen. Revisa la consola.', 15, 50);
            }
        }

        doc.save('informe-paqui-' + dateFile + '.pdf');
    };
})();
</script>
@endpush
