<?php

namespace App\Http\Controllers;

use App\Models\Mpaket;
use App\Models\Mperalatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CAiChat extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $userMessage = trim($request->input('message'));
        $apiKey = config('services.gemini.key') ?: env('GEMINI_API_KEY');

        if (empty($apiKey)) {
            return response()->json([
                'reply' => 'Kunci API Gemini belum dikonfigurasi di file <b>.env</b> (<code>GEMINI_API_KEY</code>).'
            ]);
        }

        // Ambil daftar peralatan aktif & stok tersedia secara real-time dari database
        $daftarAlat = Mperalatan::where('status', 'aktif')
            ->orderBy('nama_peralatan', 'asc')
            ->get(['kode_peralatan', 'nama_peralatan', 'harga_sewa_harian', 'stok_tersedia'])
            ->map(function ($a) {
                $harga = number_format($a->harga_sewa_harian, 0, ',', '.');
                $statusStok = $a->stok_tersedia > 0 ? "stok {$a->stok_tersedia}" : "HABIS";
                return "- {$a->nama_peralatan} ({$a->kode_peralatan}): Rp {$harga}/hari [{$statusStok}]";
            })
            ->implode("\n");

        // Ambil daftar paket hemat aktif beserta komposisi itemnya dari database
        $daftarPaket = Mpaket::where('status', 'aktif')
            ->orderBy('harga_paket', 'asc')
            ->get()
            ->map(function ($p) {
                $harga = number_format($p->harga_paket, 0, ',', '.');
                $isi = $p->items->count() > 0
                    ? $p->items->map(fn($it) => "{$it->jumlah}x {$it->nama_peralatan}")->implode(', ')
                    : ($p->deskripsi ?: '-');
                return "- {$p->nama_paket} ({$p->kode_paket}): Rp {$harga}/hari | Isi: {$isi}";
            })
            ->implode("\n");

        $promptLengkap = <<<PROMPT
Kamu adalah SipenCamp AI Planner, asisten virtual ramah untuk penyewaan peralatan camping SipenCamp di Banjarbaru (area STMIK Banjarbaru & Kalimantan Selatan).

KATALOG PERALATAN AKTIF SAAT INI (DATA REAL-TIME):
{$daftarAlat}

DAFTAR PAKET HEMAT AKTIF SAAT INI:
{$daftarPaket}

ATURAN JAWABAN:
1. Gunakan gaya bahasa santai, ramah, dan membantu khas mahasiswa/anak gunung.
2. Rekomendasikan hanya peralatan atau paket yang ada di daftar di atas, utamakan yang stoknya masih tersedia (jangan sarankan barang yang berstatus HABIS).
3. Jika user menyebutkan jumlah orang dan durasi hari (misal: "4 orang 2 hari"), buatkan rincian rekomendasi item/paket beserta hitungan total estimasi biayanya dengan akurat.
4. Arahkan user untuk langsung klik tombol '+' atau 'Sewa' pada kartu produk/paket yang direkomendasikan.
5. Jawab ringkas, terstruktur, dan mudah dibaca (maksimal 2–3 paragraf pendek atau poin singkat).

Pertanyaan User: {$userMessage}
PROMPT;

        // Ambil otomatis daftar model yang mendukung generateContent dari API Key ini
        $candidateModels = ['gemini-3.8-flash', 'gemini-3-flash-preview', 'gemini-2.5-flash-lite'];
        try {
            $listResp = Http::timeout(10)->get("https://generativelanguage.googleapis.com/v1beta/models?key={$apiKey}");
            if ($listResp->successful()) {
                $apiModels = collect($listResp->json('models', []))
                    ->filter(fn($m) => in_array('generateContent', $m['supportedGenerationMethods'] ?? []))
                    ->map(fn($m) => str_replace('models/', '', $m['name']))
                    ->filter(fn($name) => str_contains($name, 'flash') || str_contains($name, 'pro'))
                    ->values()
                    ->all();

                if (!empty($apiModels)) {
                    $candidateModels = array_values(array_unique(array_merge($apiModels, $candidateModels)));
                }
            }
        } catch (\Exception $e) {
            // Gunakan daftar default jika endpoint list models gagal
        }

        $errors = [];

        foreach ($candidateModels as $model) {
            try {
                $response = Http::timeout(20)
                    ->withHeaders(['Content-Type' => 'application/json'])
                    ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                        'contents' => [
                            [
                                'role' => 'user',
                                'parts' => [
                                    ['text' => $promptLengkap]
                                ]
                            ]
                        ]
                    ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $reply = $data['candidates'][0]['content']['parts'][0]['text']
                        ?? 'Maaf, AI belum bisa merangkum jawaban. Coba ulangi pertanyaanmu ya!';

                    $replyHtml = e($reply);
                    $replyHtml = preg_replace('/\*\*(.*?)\*\*/', '<b>$1</b>', $replyHtml);
                    $replyHtml = preg_replace('/\*(.*?)\*/', '<i>$1</i>', $replyHtml);
                    $replyHtml = preg_replace('/^[\*\-]\s+/m', '• ', $replyHtml);
                    $replyHtml = nl2br($replyHtml);

                    return response()->json(['reply' => $replyHtml]);
                }

                $errorBody = $response->json('error.message') ?? $response->body();
                $errors[] = "[{$model}] ({$response->status()}): {$errorBody}";
            } catch (\Exception $e) {
                $errors[] = "[{$model}]: " . $e->getMessage();
            }
        }

        return response()->json(['reply' => implode('<br>', array_slice($errors, 0, 3))]);
    }
}