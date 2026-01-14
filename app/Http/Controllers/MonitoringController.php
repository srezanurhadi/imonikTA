<?php

namespace App\Http\Controllers;

use App\Models\Monitoring;
use PDF;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function index()
    {
        return view('page.monitoring.index');
    }

    public function store(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'light' => 'required|integer',
            'ph' => 'required|numeric',
            'tds' => 'required|integer',
            'temperature' => 'required|numeric',
            'water_level' => 'required|integer',
            'humidity' => 'required|numeric',
            'dgw' => 'required|date',
            'tgw' => 'required|date_format:H:i:s',
            'delay' => 'required|integer',
            'suhu_nutrisi' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $validatedData = $validator->validated();

        $dgw = $validatedData['dgw'];
        $tgw = $validatedData['tgw'];

        $gatewayDateTime = Carbon::createFromFormat('Y-m-d H:i:s', $dgw . ' ' . $tgw);

        $now = Carbon::now();
        $delayInSeconds = $now->diffInSeconds($gatewayDateTime);

        // Create a new sensor data record
        $monitoring = Monitoring::create([
            'sn' => '20240911001',
            'light' => $validatedData['light'],
            'ph' => $validatedData['ph'],
            'tds' => $validatedData['tds'],
            'temperature' => $validatedData['temperature'],
            'water_level' => $validatedData['water_level'],
            'humidity' => $validatedData['humidity'],
            'dgw' => $validatedData['dgw'],
            'tgw' => $validatedData['tgw'],
            'delay' => $delayInSeconds,
            'suhu_nutrisi' => $validatedData['suhu_nutrisi'],
        ]);

        if (!$monitoring) {
            return response()->json([
                'statusCode' => 500,
                'message' => 'Failed to store data.',
            ], 500);
        }
        return response()->json([
            'statusCode' => 201,
            'message' => 'Data stored successfully!',
            'data' => $monitoring
        ], 201);
    }

    public function getLatestMonitoring()
    {
        $data = Monitoring::latest()->first();
        $data->waktu = Carbon::parse($data->created_at)->format('d-m-Y H:i:s');

        if (!$data) {
            return response()->json([
                'statusCode' => 404,
                'message' => 'No data found.',
            ], 404);
        }

        return response()->json([
            'statusCode' => 200,
            'data' => $data,
        ], 200);
    }

    public function chart($type, Request $request)
{
    // Validasi type untuk menghindari SQL Injection
    $validTypes = ['light', 'temperature', 'humidity', 'ph', 'tds', 'water_level', 'suhu_nutrisi'];
    if (!in_array($type, $validTypes)) {
        return response()->json([
            'statusCode' => 400,
            'message' => 'Invalid type.',
        ], 400);
    }

    // Ambil tanggal dari request atau gunakan hari ini
    $dateInput = $request->input('date');
    try {
        $date = $dateInput ? Carbon::parse($dateInput) : Carbon::today();
    } catch (\Exception $e) {
        return response()->json([
            'statusCode' => 400,
            'message' => 'Invalid date format.',
        ], 400);
    }

    // Debug tanggal yang diterima
    \Log::info('Tanggal Terpilih: ' . $date->format('Y-m-d'));

    // Query data berdasarkan tanggal
    $data = DB::table('monitorings')
        ->select(DB::raw('HOUR(tgw) as hour'), DB::raw('AVG(' . $type . ') as average'))
        ->whereDate('dgw', $date)
        ->groupBy(DB::raw('HOUR(tgw)'))
        ->orderBy('hour')
        ->get();

    if ($data->isEmpty()) {
        return response()->json([
            'statusCode' => 404,
            'message' => 'No data found.',
        ], 404);
    }

    $labels = [];
    $values = [];

    foreach ($data as $entry) {
        $labels[] = $entry->hour;
        $values[] = number_format($entry->average, 2);
    }

    return response()->json([
        'statusCode' => 200,
        'date' => $date->format('d-m-Y'),
        'labels' => $labels,
        'values' => $values,
    ], 200);
}


    public function exportExcel(Request $request)
    {
        $daterange = $request->input('daterangeExport');

        list($startDate, $endDate) = explode(' - ', $daterange);

        $startDate = Carbon::createFromFormat('d/m/Y', $startDate)->startOfDay();
        $endDate = Carbon::createFromFormat('d/m/Y', $endDate)->endOfDay();

        $data = Monitoring::whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->map(function ($item) {
                $item->dgw_format = Carbon::parse($item->dgw)->format('d/m/Y');
                $item->tgw_format = Carbon::parse($item->tgw)->format('H:i:s');
                return $item;
            })->toArray();

        $pdf = PDF::loadView('page.export.monitoring', ['data' => $data])
            ->setPaper('a4', 'landscape');
        return $pdf->stream('Monitoring.pdf');
    }
}
