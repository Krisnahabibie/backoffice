<?php

namespace App\Filament\Widgets;

use App\Models\Penjualan;
use App\Models\Pengeluaran;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PemasukanVsPengeluaranChart extends ChartWidget
{
    protected ?string $heading = 'Pemasukan vs Pengeluaran (6 Bulan Terakhir)';

    protected function getData(): array
    {
        // Ambil total pemasukan per bulan, 6 bulan ke belakang (termasuk bulan berjalan)
        $pemasukan = Penjualan::query()
            ->select(
                DB::raw("to_char(tanggal, 'YYYY-MM') as bulan"),
                DB::raw('SUM(total_pemasukan) as total')
            )
            ->where('tanggal', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $pengeluaran = Pengeluaran::query()
            ->select(
                DB::raw("to_char(tanggal, 'YYYY-MM') as bulan"),
                DB::raw('SUM(nominal) as total')
            )
            ->where('tanggal', '>=', now()->subMonths(5)->startOfMonth())
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        // Bangun label 6 bulan berurutan agar bulan tanpa transaksi tetap tampil (nilai 0)
        $bulanKeys = collect(range(5, 0))
            ->map(fn ($i) => now()->subMonths($i)->format('Y-m'));

        return [
            'datasets' => [
                [
                    'label' => 'Pemasukan',
                    'data' => $bulanKeys->map(fn ($bulan) => (float) ($pemasukan[$bulan] ?? 0))->toArray(),
                    'backgroundColor' => '#22c55e',
                    'borderColor' => '#16a34a',
                ],
                [
                    'label' => 'Pengeluaran',
                    'data' => $bulanKeys->map(fn ($bulan) => (float) ($pengeluaran[$bulan] ?? 0))->toArray(),
                    'backgroundColor' => '#ef4444',
                    'borderColor' => '#dc2626',
                ],
            ],
            'labels' => $bulanKeys->map(fn ($bulan) => Carbon::parse($bulan . '-01')->translatedFormat('M Y'))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}