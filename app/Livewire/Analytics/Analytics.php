<?php
namespace App\Livewire\Analytics;

use Livewire\Component;
use App\Models\Job;
use App\Models\Material;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class Analytics extends Component
{
    public string $dateFrom = '';
    public string $dateTo = '';
    public string $quickFilter = 'all';
    public string $tab = 'finanzas';

    public function setQuickFilter(string $period): void
    {
        $this->quickFilter = $period;
        $today = Carbon::today();

        switch ($period) {
            case 'today':
                $this->dateFrom = $today->toDateString();
                $this->dateTo   = $today->toDateString();
                break;
            case 'week':
                $this->dateFrom = $today->copy()->startOfWeek(Carbon::MONDAY)->toDateString();
                $this->dateTo   = $today->toDateString();
                break;
            case 'month':
                $this->dateFrom = $today->copy()->startOfMonth()->toDateString();
                $this->dateTo   = $today->toDateString();
                break;
            case 'year':
                $this->dateFrom = $today->copy()->startOfYear()->toDateString();
                $this->dateTo   = $today->toDateString();
                break;
            case 'all':
            default:
                $this->dateFrom = '';
                $this->dateTo   = '';
                break;
        }
    }

    public function applyCustomFilter(): void
    {
        $this->quickFilter = 'custom';
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab;
    }

    public function render()
    {
        // ---- Base query for delivered jobs (with optional date filter) ----
        $deliveredQuery = Job::where('status', 'delivered');
        $hasDateFilter = $this->quickFilter !== 'all'
            && !empty($this->dateFrom)
            && !empty($this->dateTo);

        if ($hasDateFilter) {
            $from = Carbon::parse($this->dateFrom)->startOfDay();
            $to   = Carbon::parse($this->dateTo)->endOfDay();
            $deliveredQuery->whereBetween('delivered_at', [$from, $to]);
        }

        $deliveredJobs = $deliveredQuery->get();

        // ---- KPIs ----
        $cajaReal                  = $deliveredJobs->sum('price');
        $previsionCobro            = Job::whereIn('status', ['pending', 'sewing', 'ready'])->sum('price');
        $ticketMedio               = $deliveredJobs->count() > 0
                                        ? $deliveredJobs->avg('price')
                                        : 0;
        $totalArreglosEntregados   = $deliveredJobs->count();

        // ---- Ingresos por mes (últimos 12 meses) ----
        $ingresosPorMes = [];
        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $label = $month->translatedFormat('M y');
            // Fallback if translation not available
            $spanishMonths = ['Jan'=>'Ene','Feb'=>'Feb','Mar'=>'Mar','Apr'=>'Abr','May'=>'May',
                              'Jun'=>'Jun','Jul'=>'Jul','Aug'=>'Ago','Sep'=>'Sep','Oct'=>'Oct',
                              'Nov'=>'Nov','Dec'=>'Dic'];
            $engLabel = $month->format('M');
            $year2    = $month->format('y');
            $esLabel  = ($spanishMonths[$engLabel] ?? $engLabel) . ' ' . $year2;

            $total = Job::where('status', 'delivered')
                ->whereYear('delivered_at', $month->year)
                ->whereMonth('delivered_at', $month->month)
                ->sum('price');

            $ingresosPorMes[] = ['mes' => $esLabel, 'total' => (float) $total];
        }

        // ---- Top 5 clientes ----
        $topClientes = Job::where('status', 'delivered')
            ->with('client')
            ->select('client_id', DB::raw('SUM(price) as total'), DB::raw('COUNT(*) as pedidos'))
            ->groupBy('client_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get()
            ->map(function ($row) {
                return [
                    'nombre'  => $row->client?->name ?? '—',
                    'total'   => (float) $row->total,
                    'pedidos' => (int) $row->pedidos,
                ];
            })
            ->toArray();

        // ---- Distribución de servicios ----
        $keywords = [
            'bajo'       => 'Bajos',
            'cremallera' => 'Cremalleras',
            'vestido'    => 'Vestidos',
            'pantalon'   => 'Pantalones',
            'falda'      => 'Faldas',
            'chaqueta'   => 'Chaquetas',
            'abrigo'     => 'Abrigos',
            'manga'      => 'Mangas',
        ];

        $allJobs = Job::select('title', 'price')->get();
        $serviciosMap = array_fill_keys(array_keys($keywords), ['count' => 0, 'total' => 0.0]);
        $serviciosMap['otros'] = ['count' => 0, 'total' => 0.0];

        foreach ($allJobs as $job) {
            $titleLower = mb_strtolower($job->title);
            $matched    = false;
            foreach ($keywords as $key => $label) {
                if (str_contains($titleLower, $key)) {
                    $serviciosMap[$key]['count']++;
                    $serviciosMap[$key]['total'] += (float) $job->price;
                    $matched = true;
                    break;
                }
            }
            if (!$matched) {
                $serviciosMap['otros']['count']++;
                $serviciosMap['otros']['total'] += (float) $job->price;
            }
        }

        $distribucionServicios = [];
        foreach ($serviciosMap as $key => $data) {
            if ($data['count'] > 0) {
                $distribucionServicios[] = [
                    'label' => $keywords[$key] ?? 'Otros',
                    'count' => $data['count'],
                    'total' => round($data['total'], 2),
                ];
            }
        }

        // ---- Tiempos medios ----
        $tiempoMedioProduccion = null;
        $avgProd = Job::whereNotNull('ready_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(DAY, created_at, ready_at)) as avg_days')
            ->value('avg_days');
        if ($avgProd !== null) {
            $tiempoMedioProduccion = round((float) $avgProd, 1);
        }

        $tiempoMedioRecogida = null;
        $avgRec = Job::whereNotNull('ready_at')
            ->whereNotNull('delivered_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(DAY, ready_at, delivered_at)) as avg_days')
            ->value('avg_days');
        if ($avgRec !== null) {
            $tiempoMedioRecogida = round((float) $avgRec, 1);
        }

        // ---- Arreglos atascados (ready > 7 días) ----
        $arreglosAtascados = Job::where('status', 'ready')
            ->where('updated_at', '<', Carbon::now()->subDays(7))
            ->count();

        // ---- Pedidos por día de semana ----
        // MySQL DAYOFWEEK: 1=Dom, 2=Lun, ... 7=Sáb
        // We want Mon(2), Tue(3), Wed(4), Thu(5), Fri(6), Sat(7), Sun(1)
        $dayRows = Job::selectRaw('DAYOFWEEK(created_at) as dow, COUNT(*) as cnt')
            ->groupBy('dow')
            ->pluck('cnt', 'dow')
            ->toArray();

        // Build array indexed [Lun, Mar, Mié, Jue, Vie, Sáb, Dom]
        $dowMap = [2 => 0, 3 => 1, 4 => 2, 5 => 3, 6 => 4, 7 => 5, 1 => 6];
        $pedidosPorDia = [0, 0, 0, 0, 0, 0, 0];
        foreach ($dayRows as $dow => $cnt) {
            $idx = $dowMap[$dow] ?? null;
            if ($idx !== null) {
                $pedidosPorDia[$idx] = (int) $cnt;
            }
        }

        // ---- Inventario ----
        $materialesAgotados = Material::where('stock_status', 'critical')->count();
        $materialesPoco     = Material::where('stock_status', 'warning')->count();

        return view('livewire.analytics.analytics', compact(
            'cajaReal',
            'previsionCobro',
            'ticketMedio',
            'totalArreglosEntregados',
            'ingresosPorMes',
            'topClientes',
            'distribucionServicios',
            'tiempoMedioProduccion',
            'tiempoMedioRecogida',
            'arreglosAtascados',
            'pedidosPorDia',
            'materialesAgotados',
            'materialesPoco'
        ))->layout('layouts.app');
    }
}
