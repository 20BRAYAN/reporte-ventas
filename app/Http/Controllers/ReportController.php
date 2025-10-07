<?php


namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ReportController extends Controller
{
    public function ventasPorProducto(Request $request)
    {
        // Query: ventas agregadas por producto
        $report = DB::table('orders as o')
            ->join('products as p', 'o.product_id', '=', 'p.id')
            ->select('p.name as producto', 'p.reference as referencia', DB::raw('SUM(o.quantity) as cantidad'), DB::raw('SUM(o.total) as total'))
            ->groupBy('p.name', 'p.reference')
            ->orderByDesc('total')
            ->get();


        // Total general
        $totalGeneral = $report->sum('total');


        return view('reports.ventas_por_producto', compact('report', 'totalGeneral'));
    }
}
