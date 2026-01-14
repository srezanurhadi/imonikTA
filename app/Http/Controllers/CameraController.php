<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PDF;

class CameraController extends Controller
{
    public function index()
{
    $cam1 = Camera::where('sn', '20240911002')->orderByDesc('created_at')->paginate(10);
    $cam2 = Camera::where('sn', '20240911003')->orderByDesc('created_at')->paginate(10);

    $cam1->map(function ($camera) {
        $camera->hasil = $camera->hasil ?? 'Belum dianalisa'; 
    
        if ($camera->hasil !== 'Belum dianalisa') {
            // Pisahkan hasil menjadi bagian-bagian
            $parts = explode(', ', $camera->hasil);
            $maxPercentage = 0;
            $boldIndex = 0;
    
            // Cari persentase terbesar
            foreach ($parts as $index => $part) {
                preg_match('/\((.*?)%\)/', $part, $matches);
                $percentage = isset($matches[1]) ? (float) $matches[1] : 0;
                if ($percentage > $maxPercentage) {
                    $maxPercentage = $percentage;
                    $boldIndex = $index;
                }
            }
    
            // Format ulang string dengan bagian terbesar di-bold
            foreach ($parts as $index => &$part) {
                preg_match('/\((.*?)%\)/', $part, $matches);
                $percentage = isset($matches[1]) ? (float) $matches[1] : 0;
                if ($index == $boldIndex) {
                	if($boldIndex == 0){
                    	$part = '<strong style="color: #4CAF4F">' . $part . '</strong>';
                    } else {
                    	$part = '<strong style="color: #e81515">' . $part . '</strong>';
                    }
                }
            }
            $camera->hasil = implode(', ', $parts);
        }
    
        // Set warna badge
        switch ($camera->hasil) {
            case 'Bagus':
                $camera->badge = 'green'; 
                break;
            case 'Kurang pH':
                $camera->badge = 'yellow'; 
                break;
            case 'Rusak':
                $camera->badge = 'red'; 
                break;
            default:
                $camera->badge = 'gray'; 
                break;
        }
    
        $camera->foto_url = Storage::url($camera->foto);
        $camera->filename = basename($camera->foto);
        $camera->waktu = Carbon::parse($camera->created_at)->format('d-m-Y H:i:s');
        return $camera;
    });
    

    $cam2->map(function ($camera) {
        $camera->hasil = $camera->hasil ?? 'Belum dianalisa'; 
    
        if ($camera->hasil !== 'Belum dianalisa') {
            // Pisahkan hasil menjadi bagian-bagian
            $parts = explode(', ', $camera->hasil);
            $maxPercentage = 0;
            $boldIndex = 0;
    
            // Cari persentase terbesar
            foreach ($parts as $index => $part) {
                preg_match('/\((.*?)%\)/', $part, $matches);
                $percentage = isset($matches[1]) ? (float) $matches[1] : 0;
                if ($percentage > $maxPercentage) {
                    $maxPercentage = $percentage;
                    $boldIndex = $index;
                }
            }
    
            // Format ulang string dengan bagian terbesar di-bold
            foreach ($parts as $index => &$part) {
            	preg_match('/\((.*?)%\)/', $part, $matches);
                $percentage = isset($matches[1]) ? (float) $matches[1] : 0;
                if ($index == $boldIndex) {
                	if($boldIndex == 0){
                    	$part = '<strong style="color: #4CAF4F">' . $part . '</strong>';
                    } else {
                    	$part = '<strong style="color: #e81515">' . $part . '</strong>';
                    }
                }
            }
            $camera->hasil = implode(', ', $parts);
        }
    
        // Set warna badge
        switch ($camera->hasil) {
            case 'Bagus':
                $camera->badge = 'green'; 
                break;
            case 'Kurang pH':
                $camera->badge = 'yellow'; 
                break;
            case 'Rusak':
                $camera->badge = 'red'; 
                break;
            default:
                $camera->badge = 'gray'; 
                break;
        }
    
        $camera->foto_url = Storage::url($camera->foto);
        $camera->filename = basename($camera->foto);
        $camera->waktu = Carbon::parse($camera->created_at)->format('d-m-Y H:i:s');
        return $camera;
    });

    return view('page.camera.index', compact('cam1', 'cam2'));
}

    public function store(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'sn' => 'required|in:20240911002,20240911003',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'dgw' => 'required|date',
            'tgw' => 'required|date_format:H:i:s',
           	'hasil' => 'required|string',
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
        $validatedData['delay'] = $now->diffInSeconds($gatewayDateTime);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $timestamp = Carbon::now()->format('YmdHis');
            $fileName = $validatedData['sn'] . '_' . $timestamp . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/' . $fileName;
            $fileStoragePath = storage_path('app/public/' . $filePath);
    
            $fileSizeKb = $file->getSize() / 1024;
    
            if ($fileSizeKb > 500) {
                // Optimize dan simpan file baru
                Image::make($file)->encode($file->getClientOriginalExtension(), 70)
                    ->save($fileStoragePath);
            } else {
                // Simpan file tanpa optimasi
                $file->move(storage_path('app/public/uploads'), $fileName);
            }
    
            // Verifikasi penyimpanan file baru
            if (File::exists($fileStoragePath)) {
                $validatedData['foto'] = $filePath;
            } else {
                return response()->json([
                    'statusCode' => 500,
                    'message' => 'Failed to store image.',
                ], 500);
            }
        }
    
        $camera = Camera::create($validatedData);

        if(!$camera) {
            return response()->json([
                'statusCode' => 500,
                'message' => 'Failed to store data.',
            ], 500);
        }
    
        return response()->json([
            'message' => 'Data berhasil disimpan',
            'data' => $validatedData
        ], 200);
    }

    public function getLatestCamera()
    {
        $data = Camera::select('sn', 'foto', 'created_at')
        ->whereIn('id', function ($query) {
            $query->selectRaw('MAX(id)')
                  ->from('cameras')
                  ->groupBy('sn');
        })
        ->orderBy('created_at', 'desc')
        ->take(10)
        ->get()
        ->map(function ($item) {
            $item->foto_url = Storage::url($item->foto);
            $item->waktu = Carbon::parse($item->created_at)->format('d-m-Y H:i:s');
            return $item;
        })->toArray();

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

    public function exportExcel(Request $request)
    {
        $daterange = $request->input('daterangeExport');

        list($startDate, $endDate) = explode(' - ', $daterange);

        $startDate = Carbon::createFromFormat('d/m/Y', $startDate)->startOfDay();
        $endDate = Carbon::createFromFormat('d/m/Y', $endDate)->endOfDay();

        $data = Camera::whereBetween('created_at', [$startDate, $endDate])
        ->get()
        ->map(function($item){
            $item->foto_url = url(Storage::url($item->foto));
            $item->hasil = $item->hasil ?? 'Belum dianalisa'; 
            $item->dgw_format = Carbon::parse($item->dgw)->format('d/m/Y');
            $item->tgw_format = Carbon::parse($item->tgw)->format('H:i:s');
            return $item;
        })->toArray();

        $pdf = PDF::loadView('page.export.camera',['data' => $data])
        ->setPaper('a4', 'landscape');
        return $pdf->stream('Camera.pdf');
    }
}
