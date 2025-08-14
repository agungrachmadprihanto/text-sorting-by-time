<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Route::post('/save-text', function (Request $request) {
//     $request->validate([
//         'datetime' => 'required|string|regex:/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}[+-]\d{2}:\d{2}$/',
//         'head' => 'required|string',
//         'text' => 'required|string'
//     ]);

//     $filePath = 'data.txt';

//     // Check if file exists and datetime already in file
//     if (Storage::exists($filePath)) {
//         $contents = Storage::get($filePath);
//         if (strpos($contents, "[{$request->datetime}]") !== false) {
//             return back()->with('error', 'Data with the same date & time already exists!');
//         }
//     }

//     // Format entry
//     $entry = "[{$request->datetime}][{$request->head}] \n {$request->text}\n";

//     // Append to file
//     Storage::append($filePath, $entry);

//     return back()->with('success', 'Text saved successfully!');
// });


// Route::post('/save-text', function (Request $request) {
//     $request->validate([
//         'datetime' => 'required|string|regex:/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}(:\d{2}(\.\d+)?)?[+-]\d{2}:\d{2}$/',
//         'text' => 'required|string'
//     ]);

//     $filePath = 'data.txt';

//     // Parse datetime and keep only date + hour + minute
//     try {
//         $date = new DateTime($request->datetime);
//     } catch (Exception $e) {
//         return back()->with('error', 'Invalid datetime format');
//     }
//     $dateKey = $date->format('Y-m-d\TH:i:s.vP'); // YYYY-MM-DDTHH:MM+TZ

//     // Load file contents into an array
//     $entries = [];
//     if (Storage::exists($filePath)) {
//         $lines = explode("\n", trim(Storage::get($filePath)));
//         foreach ($lines as $line) {
//             if (preg_match('/^\[(.+?)\]\s*(.*)$/', $line, $matches)) {
//                 $entries[] = [
//                     'datetime' => $matches[1],
//                     'text' => $matches[2],
//                     'timestamp' => strtotime($matches[1])
//                 ];
//             }
//         }
//     }

//     // Check duplicate minute
//     foreach ($entries as $entry) {
//         if ($entry['datetime'] === $dateKey) {
//             return back()->with('error', 'Entry for this minute already exists!');
//         }
//     }

//     // Add new entry
//         $entries[] = [
//             'datetime' => $dateKey,
//             'text' => $request->text,
//             'timestamp' => $date->getTimestamp()
//         ];

//         echo '<pre>';
//         print_r($date->getTimestamp());
//         echo '</pre>';

//         // Sort entries by timestamp
//         usort($entries, function ($a, $b) {
//             return $a['timestamp'] <=> $b['timestamp'];
//         });

//     // Save back to file
//     $lines = array_map(function ($e) {
//         return "[{$e['datetime']}] {$e['text']}";
//     }, $entries);
//     Storage::put($filePath, implode("\n", $lines) . "\n");

//     return back()->with('success', 'Text saved successfully in correct order!');
// });


Route::post('/save-text', function (Request $request) {
    // 1️⃣ Validasi format lengkap dengan milidetik
    $request->validate([
        'datetime' => 'required|string|regex:/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}:\d{2}\.\d{3}[+-]\d{2}:\d{2}$/',
        'text' => 'required|string'
    ]);

    $filePath = 'data.txt';

    // 2️⃣ Parsing datetime
    try {
        $date = new DateTime($request->datetime);
    } catch (Exception $e) {
        return back()->with('error', 'Invalid datetime format');
    }

    // Simpan string asli & timestamp float (detik + milidetik)
    $dateKey = $date->format('Y-m-d\TH:i:s.vP');
    $timestampMs = (float) $date->format('U.v'); // contoh: 1732320904.150

    // 3️⃣ Load file lama
    $entries = [];
    if (Storage::exists($filePath)) {
        $lines = explode("\n", trim(Storage::get($filePath)));
        foreach ($lines as $line) {
            if (preg_match('/^\[(.+?)\]\s*(.*)$/', $line, $matches)) {
                $dt = new DateTime($matches[1]);
                $entries[] = [
                    'datetime' => $matches[1],
                    'text' => $matches[2],
                    'timestamp' => (float) $dt->format('U.v')
                ];
            }
        }
    }

    // 4️⃣ Cek duplikat sampai milidetik
    foreach ($entries as $entry) {
        if (abs($entry['timestamp'] - $timestampMs) < 0.000001) { // beda < 1 mikrodetik
            return back()->with('error', 'Entry for this exact time already exists!');
        }
    }

    // 5️⃣ Tambahkan data baru
    $entries[] = [
        'datetime' => $dateKey,
        'text' => $request->text,
        'timestamp' => $timestampMs
    ];

    // 6️⃣ Urutkan berdasarkan waktu (termasuk milidetik)
    usort($entries, fn($a, $b) => $a['timestamp'] <=> $b['timestamp']);

    // 7️⃣ Simpan ke file
    $lines = array_map(fn($e) => "[{$e['datetime']}] {$e['text']}", $entries);
    Storage::put($filePath, implode("\n", $lines) . "\n");

    return back()->with('success', 'Text saved successfully with millisecond precision!');
});


