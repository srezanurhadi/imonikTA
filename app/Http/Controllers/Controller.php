<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    
    public function selada(Request $request)
    {
        $response = Http::get('https://omahiot.com/assets/inc/api_selada2.php', [
            'dgw' => $request->input('dgw'),
            'tgw' => $request->input('tgw'),
            'delay_gw_server' => $request->input('delay_gw_server'),
            'light' => $request->input('light'),
            'ph' => $request->input('ph'),
            'jsn' => $request->input('jsn'),
            'ec' => $request->input('ec'),
            'dsl8' => $request->input('dsl8'),
            'hum' => $request->input('hum'),
            'temp' => $request->input('temp'),
            'shumidity1' => $request->input('shumidity1'),
            'shumidity2' => $request->input('shumidity2'),
            'shumidity3' => $request->input('shumidity3'),
            'shumidity4' => $request->input('shumidity4'),
            'tempbox' => $request->input('tempbox'),
            'sn' => $request->input('sn'),
        ]);

        if ($response->successful()) {
            $data = $request->validate([
                'dgw' => 'required',
                'tgw' => 'required',
                'delay_gw_server' => 'required',
                'light' => 'required',
                'ph' => 'required',
                'jsn' => 'required',
                'ec' => 'required',
                'dsl8' => 'required',
                'hum' => 'required',
                'temp' => 'required',
                'shumidity1' => 'required',
                'shumidity2' => 'required',
                'shumidity3' => 'required',
                'shumidity4' => 'required',
                'tempbox' => 'required',
                'sn' => 'required',
            ]);

            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }
    }
    
    public function panelselada(Request $request)
    {
        $response = Http::get('https://omahiot.com/assets/inc/api_panel.php', [
            'dgw' => $request->input('dgw'),
            'tgw' => $request->input('tgw'),
            'delay_gw_server' => $request->input('delay_gw_server'),
            'cahaya' => $request->input('cahaya'),
            'hum' => $request->input('hum'),
            'temp' => $request->input('temp'),
            'arus_pv' => $request->input('arus_pv'),
            'teg_pv' => $request->input('teg_pv'),
            'arus_baterai' => $request->input('arus_baterai'),
            'teg_baterai' => $request->input('teg_baterai'),
            'arus_beban' => $request->input('arus_beban'),
            'teg_beban' => $request->input('teg_beban'),
            'sn' => $request->input('sn'),
        ]);

        if ($response->successful()) {
            $data = $request->validate([
                'dgw' => 'required',
                'tgw' => 'required',
                'delay_gw_server' => 'required',
                'cahaya' => 'required',
                'hum' => 'required',
                'temp' => 'required',
                'arus_pv' => 'required',
                'teg_pv' => 'required',
                'arus_baterai' => 'required',
                'teg_baterai' => 'required',
                'arus_beban' => 'required',
                'teg_beban' => 'required',
                'sn' => 'required',
                ]);

            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }
    }
    
    public function microhydro(Request $request)
    {
        $response = Http::post('https://hydroponic.omahiot.com/api/microhydro', [
            'gh_id' => $request->input('gh_id'),
            'vol_microhydro' => $request->input('vol_microhydro'),
            'current_microhydro' => $request->input('current_microhydro'),
            'vol_accu' => $request->input('vol_accu'),
            'current_accu' => $request->input('current_accu'),
            'flowrate' => $request->input('flowrate'),
            'volume' => $request->input('volume'),
            'power' => $request->input('power'),
            'waktu_ntp' => $request->input('waktu_ntp'),
            'rssi' => $request->input('rssi'),
        ]);

        if ($response->successful()) {
            $data = $request->validate([
                'gh_id' => 'required',
                'vol_microhydro' => 'required',
                'current_microhydro' => 'required',
                'vol_accu' => 'required',
                'current_accu' => 'required',
                'flowrate' => 'required',
                'volume' => 'required',
                'power' => 'required',
                'waktu_ntp' => 'required|date_format:H:i:s',
                'rssi' => 'required',
            ]);


            $data['waktu'] = now();

            return response()->json($data, 201);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }
    }

    public function nutrient(Request $request)
    {
        $response = Http::post('https://hydroponic.omahiot.com/api/nutrient', [
            'gh_id' => $request->input('gh_id'),
            'ph' => $request->input('ph'),
            'tds' => $request->input('tds'),
            'level_nutrient' => $request->input('level_nutrient'),
            'delay' => $request->input('delay'),
            'temperature' => $request->input('temperature'),
        ]);

        if ($response->successful()) {
            $data = $request->validate([
                'gh_id' => 'required',
                'ph' => 'required',
                'tds' => 'required',
                'level_nutrient' => 'required',
                'delay' => 'required',
                'temperature' => 'required',
            ]);

            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }
    }

    public function weather(Request $request) 
    {
        $response = Http::post('https://hydroponic.omahiot.com/api/weather', [
            // 'server_time'=> $request->input('server_time'),
            'node' => $request->input('node'),
            'temperature' => $request->input('temperature'),
            'humidity' => $request->input('humidity'),
            'light' => $request->input('light'),
            'gh_id' => $request->input('gh_id'),
            'rssi' => $request->input('rssi'),
            'tgl_kirim' => $request->input('tgl_kirim'),
            'waktu_kirim' => $request->input('waktu_kirim'),
            'data_ke' => $request->input('data_ke'),
        ]);

        if ($response->successful()) {
            $data = $request->validate([
                // 'server_time' => 'required',
                'node' => 'required',
                'temperature' => 'required',
                'humidity' => 'required',
                'light' => 'required',
                'gh_id' => 'required',
                'rssi' => 'required',
                'tgl_kirim' => 'required',
                'waktu_kirim' => 'required',
                'data_ke' => 'required',
            ]);

            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }
    }

    public function controlling(Request $request) 
    {
        $response = Http::post('https://hydroponic.omahiot.com/api/controlling', [
            'gh_id' => $request->input('gh_id'),
            'suhu_max' => $request->input('suhu_max'),
            'ph_max' => $request->input('ph_max'),
            'tds_max' => $request->input('tds_max'),
        ]);

        if ($response->successful()) {
            $data = $request->validate([
                'gh_id' => 'required',
                'suhu_max' => 'required',
                'ph_max' => 'required',
                'tds_max' => 'required',
            ]);
            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }

    }
    
    public function getControlling(Request $request) {
         $response = Http::get('https://hydroponic.omahiot.com/api/getControlling',[
            'gh_id' => $request->gh_id,
            ]);
        if($response->successful()) {
            $data = $response->json();
            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }
        
    }
    
    public function olahselada(Request $request)
    {
    try {
        $response = Http::get('https://omahiot.com/assets/inc/olahSelada.php', [
            'p' => 'all',
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }
    } catch (\Exception $e) {
        return response()->json(['message' => 'Terjadi kesalahan saat menghubungi API eksternal'], 500);
    }
    }
    
    public function melon(Request $request)
    {
    try {
        $response = Http::get('https://omahiot.com/assets/inc/olah3.php', [
            'p' => 'melon',
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }
    } catch (\Exception $e) {
        return response()->json(['message' => 'Terjadi kesalahan saat menghubungi API eksternal'], 500);
    }
    }

     public function panelsurya(Request $request) 
    {
        $response = Http::post('https://hydroponic.omahiot.com/api/panelsurya', [
            'gh_id' => $request->input('gh_id'),
            'arus_pv' => $request->input('arus_pv'),
            'teg_pv' => $request->input('teg_pv'),
            'arus_baterai' => $request->input('arus_baterai'),
            'teg_baterai' => $request->input('teg_baterai'),
            'arus_beban' => $request->input('arus_beban'),
            'teg_beban' => $request->input('teg_beban'),
        ]);

        if ($response->successful()) {
            $data = $request->validate([
                'gh_id' => 'required',
                'arus_pv' => 'required',
                'teg_pv' => 'required',
                'arus_baterai' => 'required',
                'teg_baterai' => 'required',
                'arus_beban' => 'required',
                'teg_beban' => 'required',
            ]);
            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }

    }
    public function getSelada2(Request $request)
    {
        $response = Http::get('https://omahiot.com/assets/inc/olahSelada2.php', [
            'p' => 'getSelada2',
        ]);
        if ($response->successful()) {
            $data = $response->json();
            return response()->json($data, 200);
        } else {
            return response()->json(['message' => 'Gagal melakukan permintaan ke API eksternal'], $response->status());
        }
    }

}
