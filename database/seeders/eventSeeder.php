<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Events;
use Illuminate\Support\Facades\Http;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Menambahkan beberapa event dengan gambar random dari Unsplash
        for ($i = 0; $i < 3; $i++) {
            $image_url = $this->getRandomImageUrl(); // Mendapatkan URL gambar random

            Events::create([
                'nama_event' => 'Event ' . ($i + 1),
                'tanggal_event' => now()->addDays(rand(1, 30)),
                'lokasi_event' => 'Lokasi Event ' . ($i + 1),
                'harga_tiket' => rand(50000, 500000),
                'image' => $image_url, // Menyimpan URL gambar random
                'location' => 'City ' . rand(1, 5), // Lokasi random
            ]);
        }
    }

  private function getRandomImageUrl()
{
    // Menggunakan API Unsplash untuk mendapatkan gambar random
    $response = Http::get('https://api.unsplash.com/photos/random?client_id=fn2uE8hqGlkuRGcLViQeRy4XD8hLFLc5kSk8ob4hr0Y');

    // Cek apakah response berhasil
    if ($response->successful()) {
        // Mengambil URL gambar dari response JSON
        $imageData = $response->json(); // Mengonversi response menjadi array

        // Mengambil URL gambar (biasanya terdapat di 'urls' => 'regular')
        return $imageData[0]['urls']['regular'] ?? null;
    }

    return null; // Mengembalikan null jika tidak ada gambar
}
}
