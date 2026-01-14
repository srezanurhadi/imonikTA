<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CameraController;
use App\Http\Controllers\DataController;
use App\Http\Controllers\MonitoringController;
use App\Models\Fertigation;
use App\Http\Controllers\ControllingController;
use App\Models\Goat;
use App\Models\Control;
use App\Models\Monitoring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('getToken', [AuthController::class, 'getToken']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('monitor/store', [MonitoringController::class, 'store'])->name('monitor.store');
    Route::post('camera/store', [CameraController::class, 'store'])->name('camera.store');
});
// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
// Route::prefix('modal')->group(function () {
//     Route::get('kel-tanah/{id}/{sensor}', [MonitoringController::class, 'kelembapanTanah']);
//     Route::get('suhu-udara/{id}', [MonitoringController::class, 'suhuUdara']);
//     Route::get('kel-udara/{id}', [MonitoringController::class, 'kelUdara']);
//     Route::get('cahaya', [MonitoringController::class, 'cahaya']);
//     Route::get('keruh-air', [MonitoringController::class, 'keruh']);
//     Route::get('suhu-air', [MonitoringController::class, 'suhuAir']);
//     Route::get('level', [MonitoringController::class, 'level']);
//     Route::get('amonia/{node}', [MonitoringController::class, 'amonia']);
//     Route::get('get-filter/{start}/{end}/{type}', [MonitoringController::class, 'filter']);
// });
// Route::prefix('slider')->group(function () {
//     Route::get('update-ui/{id}/{val}', [ControllingController::class, 'updateUi']);
//     Route::get('get-data', [ControllingController::class, 'getData']);
// });

// Route::get('get-data', [MonitoringController::class,'getData']);
// Route::get('get-data/goat', [MonitoringController::class, 'getDataGoat']);
// Route::post('/insert', [MonitoringController::class, 'insert']);
// Route::post('/insert-goat', [MonitoringController::class, 'insertGoat']);
// Route::post('/insert-ferti', [MonitoringController::class, 'insertFerti']);

// Route::get('data-gh', [DataController::class, 'dataGh']);
// Route::get('data-ft', [DataController::class, 'dataFt']);
// Route::get('data-goat', [DataController::class, 'dataGoat']);

// Route::get('/post-coba', function () {
//     $url = "https://monitoring.internshipomahiot.site/api/insert-goat";
//     $data = [
//         'gh_id' => 2,
//         'amonia' => 345,
//         'suhu_udara' => 342,
//         'lembab_udara' => 654,
//         'node_id' => 1
//     ];
//     $req = Http::post($url, $data);
//     if ($req) {
//         return $req;
//     }
// });
// Route::get('coba-baru', function () {
//     $getData = Monitoring::orderBy('created_at', 'desc')->where('lembab_tanah', '!=', null)->first();
//     $data['trs'] = Control::all();
//     $lt1 = 0;
//     $lt2 = 0;
//     $lt3 = 0;
//     $lt4 = 0;
//     $lt5 = 0;
//     $lt6 = 0;
//     $lt7 = 0;
//     $lt8 = 0;
//     foreach ($data['trs'] as $a) {
//         switch ($a->id) {
//             case 1:
//                 $lt1 = $a->nilai;
//                 break;
//             case 2:
//                 $lt2 = $a->nilai;
//                 break;
//             case 3:
//                 $lt3 = $a->nilai;
//                 break;
//             case 4:
//                 $lt4 = $a->nilai;
//                 break;
//             case 5:
//                 $lt5 = $a->nilai;
//                 break;
//             case 6:
//                 $lt6 = $a->nilai;
//                 break;
//             case 7:
//                 $lt7 = $a->nilai;
//                 break;
//             default:
//                 $lt8 = $a->nilai;
//                 break;
//         }
//     }
//     $data = [
//         'lembab_1' => $lt1,
//         'lembab_2' => $lt2,
//         'lembab_3' => $lt3,
//         'lembab_4' => $lt4,
//         'lembab_5' => $lt5,
//         'lembab_6' => $lt6,
//         'lembab_7' => $lt7,
//         'lembab_8' => $lt8,
//     ];
//     $col = collect($getData)->prepend($data, 'trs');
//     return $col;
// });

// Route::get('/selada', [Controller::class, 'selada']);
// Route::post('/microhydro', [Controller::class, 'microhydro']);
// Route::post('/weather', [Controller::class, 'weather']);
// Route::post('/controlling', [Controller::class, 'controlling']);
// Route::get('/controlling', [Controller::class, 'getControlling']);
// Route::post('/nutrient', [Controller::class, 'nutrient']);
// Route::get('/olahselada', [Controller::class, 'olahselada']);
// Route::post('/panelsurya', [Controller::class, 'panelsurya']);
// Route::get('/panelselada', [Controller::class, 'panelselada']);
// Route::get('/melon', [Controller::class, 'melon']);
// Route::get('/getSelada2', [Controller::class, 'getSelada2']);
