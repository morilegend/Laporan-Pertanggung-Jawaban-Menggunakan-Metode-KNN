<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\File;
use App\Models\FilePrediction;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class KnnController extends Controller
{
    public function predict(File $file)
    {
        $k = 3;

        $createdTimestamp = $file->created_at->timestamp;
        $historicalFiles = File::where('status', 'Diterima')
            ->where('id', '!=', $file->id)
            ->whereNotNull('tanggal_diterima')
            ->get()
            ->map(function ($f) {
                return [
                    'tanggal_diterima_ts' => Carbon::parse($f->tanggal_diterima)->timestamp,
                    'lama_diterima' => $f->created_at->diffInDays($f->tanggal_diterima),
                ];
            });
        // dd($historicalFiles);

        if ($historicalFiles->count() < $k) {
            return response()->json(['error' => 'Data historis tidak cukup untuk prediksi.'], 400);
        }

        // Hitung jarak berdasarkan tanggal_diterima
        $distances = $historicalFiles->map(function ($row) use ($createdTimestamp) {
            $distance = abs($row['tanggal_diterima_ts'] - $createdTimestamp);
            return [
                'distance' => $distance,
                'lama_diterima' => $row['lama_diterima'],
            ];
        });

        // Ambil K
        $nearest = $distances->sortBy('distance')->take($k);
        $predictedDays = round($nearest->pluck('lama_diterima')->avg());

        // Hitung tanggal prediksi
        $predictedDate = $file->created_at->copy()->addDays($predictedDays);

        // Simpan hasil prediksi
        $prediction = FilePrediction::updateOrCreate(
            ['file_id' => $file->id],
            [
                'prediksi_lama_diterima' => $predictedDays,
                'prediksi_tanggal_diterima' => $predictedDate,
            ]
        );

        return response()->json($prediction);
    }
}
