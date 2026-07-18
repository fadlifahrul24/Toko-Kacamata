<?php

namespace App\Http\Controllers;

use App\Models\Kacamata;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Penjualan::query()->with(['kacamata', 'pelanggan']);

        if ($request->filled('year')) $query->whereYear('tanggal_transaksi', $request->year);
        if ($request->filled('brand')) {
            $query->whereHas('kacamata', fn($item) => $item->where('merk', $request->brand));
        }
        if ($request->filled('type')) {
            $query->whereHas('kacamata', fn($item) => $item->where('jenis', $request->type));
        }
        if ($request->filled('gender')) {
            $query->whereHas('pelanggan', fn($item) => $item->where('jenis_kelamin', $request->gender));
        }

        $data = $query->get();
        $brandSales = $data->groupBy(fn($item) => $item->kacamata?->merk ?? 'Tanpa merek')->map->sum('total_harga')->sortDesc();
        $typeSales = $data->groupBy(fn($item) => $item->kacamata?->jenis ?? 'Tanpa jenis')->map->sum('total_harga')->sortDesc();

        $summary = [
            'total_sales' => $data->sum('total_harga'),
            'total_customer' => $data->pluck('id_pelanggan')->filter()->unique()->count(),
            'total_transaksi' => $data->count(),
            'cabang_terbaik' => $brandSales->keys()->first() ?? '-',
        ];

        $charts = [
            'monthly' => $this->formatMonthly($data),
            'branch' => $brandSales,
            'category' => $typeSales,
            'payment' => $data->groupBy(fn($item) => $this->genderLabel($item->pelanggan?->jenis_kelamin))->map->count(),
            'employee' => $data->groupBy(fn($item) => $item->pelanggan?->nama ?? 'Tanpa nama')->map->sum('jumlah_beli')->sortDesc()->take(5),
            'top_branch_trans' => $data->groupBy(fn($item) => $item->kacamata?->merk ?? 'Tanpa merek')->map->count()->sortDesc()->take(5),
        ];

        $filters = [
            'years' => Penjualan::query()
                ->selectRaw('YEAR(tanggal_transaksi) as year')
                ->distinct()
                ->orderByDesc('year')
                ->pluck('year'),
            'branches' => Kacamata::query()->distinct()->orderBy('merk')->pluck('merk'),
            'categories' => Kacamata::query()->distinct()->orderBy('jenis')->pluck('jenis'),
            'methods' => Pelanggan::query()->distinct()->orderBy('jenis_kelamin')->pluck('jenis_kelamin'),
        ];

        return view('dashboard', compact('summary', 'charts', 'filters'));
    }

    private function formatMonthly($data)
    {
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        $mapped = $data->groupBy(fn($item) => $item->tanggal_transaksi->format('F'))->map->sum('total_harga');

        return collect($months)->mapWithKeys(fn($m) => [$m => $mapped[$m] ?? 0]);
    }

    private function genderLabel(?string $gender): string
    {
        return match ($gender) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => 'Tidak diketahui',
        };
    }
}
