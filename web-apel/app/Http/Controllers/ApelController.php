<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApelController extends Controller
{
    /**
     * Tampilkan halaman Home.
     */
    public function home()
    {
        return view('home');
    }

    /**
     * Tampilkan halaman Fun Fact tentang apel.
     */
    public function funfact()
    {
        return view('funfact');
    }

    /**
     * Tampilkan halaman pendeteksi apel.
     */
    public function index()
    {
        return view('deteksi');
    }

    /**
     * Kirim gambar yang diunggah ke API Flask YOLOv8 dan tampilkan hasilnya.
     */
    public function detect(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpeg,jpg,png,webp', 'max:10240'],
            'conf' => ['nullable', 'numeric', 'min:10', 'max:95'],
        ], [
            'image.required' => 'Silakan pilih gambar apel terlebih dahulu.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 10 MB.',
        ]);

        $file = $request->file('image');
        $confPercent = (float) $request->input('conf', 45);
        $confThreshold = round($confPercent / 100, 2);
        $apiUrl = rtrim(env('APPLE_API_URL', 'http://127.0.0.1:5000'), '/');

        try {
            $response = Http::timeout(60)
                ->attach(
                    'image',
                    file_get_contents($file->getRealPath()),
                    $file->getClientOriginalName()
                )
                ->post($apiUrl . '/predict', [
                    'conf' => (string) $confThreshold,
                ]);
        } catch (ConnectionException $e) {
            return back()
                ->withErrors(['api' => 'Gagal terhubung ke server AI (' . $apiUrl . '). Pastikan api.py sedang berjalan.'])
                ->withInput();
        }

        if (!$response->successful()) {
            $errorMsg = $response->json('error') ?? 'Terjadi kesalahan pada server AI (HTTP ' . $response->status() . ').';
            return back()
                ->withErrors(['api' => $errorMsg])
                ->withInput();
        }

        $result = $response->json();

        return view('deteksi', [
            'result' => $result,
            'originalName' => $file->getClientOriginalName(),
            'confPercent' => (int) $confPercent,
        ]);
    }
}
