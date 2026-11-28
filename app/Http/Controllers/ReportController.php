<?php

namespace App\Http\Controllers;

use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    // every paid order line, limited to the admin's own college
    private function lines($u)
    {
        return DB::table('order_items as oi')
            ->join('orders as o', 'o.id', '=', 'oi.order_id')
            ->join('product_sizes as ps', 'ps.id', '=', 'oi.product_size_id')
            ->join('products as p', 'p.id', '=', 'ps.product_id')
            ->whereNotIn('o.status', ['Pending', 'Cancelled'])
            ->when($u->role == 'college_admin', fn ($q) => $q->where('p.college_id', $u->college_id));
    }

    // monthly sales chart
    public function index(Request $request)
    {
        $data = $this->lines($request->user())
            ->selectRaw("DATE_FORMAT(o.created_at,'%Y-%m') as ym,
                         DATE_FORMAT(o.created_at,'%b %Y') as label,
                         SUM(oi.quantity * oi.unit_price) as total")
            ->groupBy('ym', 'label')
            ->orderByDesc('ym')
            ->limit(6)
            ->get()
            ->reverse()      // oldest month first
            ->values();

        $max = $data->max('total') ?: 1;      // the tallest bar is 100%

        return view('admin.reports', compact('data', 'max'));
    }

    // items at or below 15 in stock
    public function stockAlerts(Request $request)
    {
        $u = $request->user();

        $sizes = ProductSize::with('product')
            ->where('stock', '<=', 15)
            ->when($u->role == 'college_admin', fn ($q) =>
                $q->whereHas('product', fn ($p) => $p->where('college_id', $u->college_id)))
            ->orderBy('stock')
            ->get();

        return view('admin.stock-alerts', compact('sizes'));
    }

    // sales grouped by college, with a date filter, CSV export and print
    public function sales(Request $request)
    {
        $request->validate(['from' => 'nullable|date', 'to' => 'nullable|date']);

        $from = $request->query('from', now()->startOfMonth()->toDateString());
        $to   = $request->query('to', now()->toDateString());

        $rows = $this->lines($request->user())
            ->leftJoin('colleges as c', 'c.id', '=', 'p.college_id')
            ->whereDate('o.created_at', '>=', $from)
            ->whereDate('o.created_at', '<=', $to)
            ->selectRaw("COALESCE(c.name, 'All colleges (uniforms)') as college,
                         o.order_code, p.name as item, oi.quantity as qty,
                         oi.quantity * oi.unit_price as amount")
            ->orderBy('college')
            ->orderBy('o.id')
            ->get();

        // the Export button sends a CSV file instead of the page
        if ($request->has('export')) {
            return response()->streamDownload(function () use ($rows) {
                $out = fopen('php://output', 'w');
                fputcsv($out, ['College', 'Order', 'Item', 'Qty', 'Amount']);
                foreach ($rows as $r) {
                    fputcsv($out, [$r->college, $r->order_code, $r->item, $r->qty, $r->amount]);
                }
                fclose($out);
            }, 'sales-report.csv', ['Content-Type' => 'text/csv']);
        }

        return view('admin.sales-report', [
            'groups' => $rows->groupBy('college'),
            'grand'  => $rows->sum('amount'),
            'from'   => $from,
            'to'     => $to,
        ]);
    }
}