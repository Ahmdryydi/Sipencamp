<?php

namespace App\Http\Controllers;

use App\Models\Mpaket;
use App\Models\Mpembayaran;
use App\Models\Mpenyewaan;
use App\Models\MpenyewaanDetail;
use App\Models\Mperalatan;
use App\Models\Mulasan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CKeranjang extends Controller
{
    public function setJadwal(Request $request)
    {
        session([
            'tgl_ambil' => $request->tgl_ambil ?? session('tgl_ambil'),
            'durasi' => (int) ($request->durasi ?? session('durasi', 2)),
            'tgl_kembali' => $request->tgl_kembali ?? session('tgl_kembali'),
        ]);

        return response()->json(['status' => 'ok', 'durasi' => session('durasi')]);
    }

    public function add(Request $request)
    {
        if ($request->filled('durasi')) {
            session([
                'tgl_ambil' => $request->tgl_ambil ?? session('tgl_ambil'),
                'durasi' => (int) $request->durasi,
                'tgl_kembali' => $request->tgl_kembali ?? session('tgl_kembali'),
            ]);
        }

        $cart = session()->get('cart', []);
        $id = $request->id;
        $namaProduk = trim((string) $request->name);
        $qtyBaru = ($cart[$id]['quantity'] ?? 0) + 1;

        $stokMaks = $this->cekStokMaksimalProduk($namaProduk);
        if ($stokMaks !== null && $qtyBaru > $stokMaks) {
            $pesan = $stokMaks <= 0
                ? "Maaf, stok {$namaProduk} saat ini sedang habis."
                : "Maksimal penyewaan untuk {$namaProduk} adalah {$stokMaks} unit sesuai stok tersedia.";

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 'error', 'message' => $pesan], 422);
            }

            return redirect()->back()->with('error', $pesan);
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $qtyBaru;
        } else {
            $cart[$id] = [
                'name' => $namaProduk,
                'price' => $request->price,
                'quantity' => 1,
            ];
        }

        session()->put('cart', $cart);
        $totalItem = collect($cart)->sum('quantity');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => $namaProduk . ' berhasil ditambahkan ke keranjang!',
                'total_item' => $totalItem,
            ]);
        }

        return redirect()->back()->with('success', $namaProduk . ' berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        $id = $request->id;

        if (isset($cart[$id])) {
            $qty = (int) $request->quantity;
            if ($qty > 0) {
                $stokMaks = $this->cekStokMaksimalProduk($cart[$id]['name']);
                if ($stokMaks !== null && $qty > $stokMaks) {
                    return redirect()->back()->with('error', "Stok {$cart[$id]['name']} hanya tersedia {$stokMaks} unit.");
                }
                $cart[$id]['quantity'] = $qty;
            } else {
                unset($cart[$id]);
            }
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Jumlah peralatan berhasil diperbarui!');
    }

    public function index()
    {
        return view('user.katalog.cart');
    }

    public function checkout()
    {
        if (!session('cart') || count(session('cart')) == 0) {
            return redirect()->route('katalog.products')->with('error', 'Keranjang Anda masih kosong!');
        }

        return view('user.katalog.checkout');
    }

    public function prosesCheckout(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('katalog.products')->with('error', 'Keranjang Anda masih kosong!');
        }

        $request->validate([
            'nama_penyewa' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'setuju_identitas' => 'accepted',
            'metode_pembayaran' => 'required|in:COD,QRIS,E-Wallet,Transfer Bank',
            'detail_metode' => 'nullable|string|max:100',
            'bukti_bayar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'catatan' => 'nullable|string|max:500',
        ], [
            'setuju_identitas.accepted' => 'Anda wajib menyetujui syarat foto bersama KTP/kartu identitas saat pengambilan alat.',
        ]);

        // Validasi ketersediaan stok sebelum transaksi dibuat
        foreach ($cart as $details) {
            $stokMaks = $this->cekStokMaksimalProduk($details['name']);
            if ($stokMaks !== null && $details['quantity'] > $stokMaks) {
                return redirect()->route('cart.index')
                    ->with('error', "Stok {$details['name']} tidak mencukupi (tersedia {$stokMaks} unit). Silakan sesuaikan jumlah.");
            }
        }

        // Sinkronkan biodata ke akun user yang sedang login
        $user = Auth::user();
        if (Schema::hasColumn('users', 'nama')) {
            $user->nama = $request->nama_penyewa;
        }
        if (Schema::hasColumn('users', 'name')) {
            $user->name = $request->nama_penyewa;
        }
        if (Schema::hasColumn('users', 'no_hp')) {
            $user->no_hp = $request->no_hp;
        }
        if (Schema::hasColumn('users', 'alamat')) {
            $user->alamat = $request->alamat;
        }
        $user->save();

        $tglAmbil = session('tgl_ambil', Carbon::now()->toDateString());
        $durasi = (int) session('durasi', 2);
        $tglKembaliRencana = Carbon::parse($tglAmbil)->addDays($durasi)->toDateString();

        $totalPerHari = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $totalBiaya = $totalPerHari * $durasi;

        // Nomor Otomatis Penyewaan & Pembayaran
        $tanggalPrefix = Carbon::now()->format('Ymd');
        $urutanSewa = Mpenyewaan::whereDate('created_at', Carbon::today())->count() + 1;
        $kodePenyewaan = 'SW-' . $tanggalPrefix . '-' . str_pad($urutanSewa, 4, '0', STR_PAD_LEFT);

        $urutanBayar = Mpembayaran::whereDate('created_at', Carbon::today())->count() + 1;
        $kodePembayaran = 'PAY-' . $tanggalPrefix . '-' . str_pad($urutanBayar, 4, '0', STR_PAD_LEFT);

        $pathBukti = null;
        if ($request->hasFile('bukti_bayar')) {
            $pathBukti = $request->file('bukti_bayar')->store('bukti_bayar', 'public');
        }

        $labelMetode = in_array($request->metode_pembayaran, ['E-Wallet', 'Transfer Bank']) && $request->filled('detail_metode')
            ? $request->metode_pembayaran . ' (' . $request->detail_metode . ')'
            : $request->metode_pembayaran;

        DB::transaction(function () use ($cart, $kodePenyewaan, $kodePembayaran, $tglAmbil, $tglKembaliRencana, $durasi, $totalBiaya, $request, $labelMetode, $pathBukti) {
            $penyewaan = Mpenyewaan::create([
                'kode_penyewaan' => $kodePenyewaan,
                'user_id' => Auth::id(),
                'tanggal_sewa' => $tglAmbil,
                'tanggal_kembali_rencana' => $tglKembaliRencana,
                'status' => 'pending',
                'total_biaya' => $totalBiaya,
                'denda' => 0,
                'catatan' => $request->catatan,
            ]);

            foreach ($cart as $details) {
                $namaProduk = trim($details['name']);
                $peralatan = Mperalatan::where('nama_peralatan', $namaProduk)->first()
                    ?? Mperalatan::where('nama_peralatan', 'LIKE', '%' . $namaProduk . '%')->first();

                $paket = null;
                if (!$peralatan) {
                    $paket = Mpaket::where('nama_paket', $namaProduk)->first()
                        ?? Mpaket::where('nama_paket', 'LIKE', '%' . $namaProduk . '%')->first();
                }

                MpenyewaanDetail::create([
                    'penyewaan_id' => $penyewaan->id,
                    'peralatan_id' => $peralatan?->id,
                    'paket_id' => $paket?->id,
                    'nama_item' => $namaProduk,
                    'jumlah' => $details['quantity'],
                    'harga_satuan' => $details['price'],
                    'subtotal' => $details['price'] * $details['quantity'] * $durasi,
                ]);
            }

            Mpembayaran::create([
                'penyewaan_id' => $penyewaan->id,
                'kode_pembayaran' => $kodePembayaran,
                'metode_pembayaran' => $labelMetode,
                'jumlah_bayar' => $totalBiaya,
                'bukti_bayar' => $pathBukti,
                'status' => 'menunggu_verifikasi',
                'tanggal_bayar' => Carbon::now(),
            ]);
        });

        session()->forget('cart');

        return redirect()->route('pesanan.show', $kodePenyewaan)
            ->with('success', "Pesanan $kodePenyewaan berhasil dibuat!");
    }

    public function riwayatPesanan()
    {
        $daftarPesanan = Mpenyewaan::with(['details.peralatan', 'details.paket'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('user.katalog.pesanan_index', compact('daftarPesanan'));
    }

    public function showPesanan($kode)
    {
        $penyewaan = Mpenyewaan::with(['user', 'details.peralatan', 'details.paket'])
            ->where('kode_penyewaan', $kode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $pembayaran = Mpembayaran::where('penyewaan_id', $penyewaan->id)->first();

        return view('user.katalog.pesanan_detail', compact('penyewaan', 'pembayaran'));
    }

    public function cekStatusPesanan($kode)
    {
        $penyewaan = Mpenyewaan::where('kode_penyewaan', $kode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return response()->json([
            'status' => $penyewaan->status,
        ]);
    }

    public function simpanRating(Request $request, $kode)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
        ]);

        $penyewaan = Mpenyewaan::with('details')
            ->where('kode_penyewaan', $kode)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Simpan ke tabel ulasan untuk setiap item yang disewa (agar tampil di Admin & Katalog)
        $hasPenyewaanId = Schema::hasColumn('ulasan', 'penyewaan_id');

        if ($penyewaan->details->isNotEmpty()) {
            foreach ($penyewaan->details as $detail) {
                $payload = [
                    'user_id' => Auth::id(),
                    'peralatan_id' => $detail->peralatan_id,
                    'paket_id' => $detail->paket_id,
                    'rating' => $request->rating,
                    'komentar' => $request->komentar,
                ];

                if ($hasPenyewaanId) {
                    $payload['penyewaan_id'] = $penyewaan->id;
                }

                Mulasan::create($payload);
            }
        } else {
            $payload = [
                'user_id' => Auth::id(),
                'rating' => $request->rating,
                'komentar' => $request->komentar,
            ];

            if ($hasPenyewaanId) {
                $payload['penyewaan_id'] = $penyewaan->id;
            }

            Mulasan::create($payload);
        }

        // Simpan juga ke catatan transaksi
        $teksUlasan = "[Rating Layanan: {$request->rating}/5 ★]" . ($request->filled('komentar') ? " - {$request->komentar}" : "");
        $penyewaan->catatan = trim(($penyewaan->catatan ? $penyewaan->catatan . ' | ' : '') . $teksUlasan);
        $penyewaan->save();

        session()->put("rated_{$kode}", [
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return back()->with('success', 'Terima kasih atas penilaian Anda terhadap layanan SipenCamp!');
    }

    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        if ($request->id && isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }

        $totalItem = collect($cart)->sum('quantity');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Barang berhasil dihapus dari keranjang!',
                'total_item' => $totalItem,
            ]);
        }

        return redirect()->back()->with('success', 'Barang berhasil dihapus dari keranjang!');
    }

    /**
     * Menghitung maksimal unit yang bisa dipesan berdasarkan stok_tersedia di database
     * (mendukung peralatan satuan maupun paket bundling via paket_item).
     */
    private function cekStokMaksimalProduk(string $namaProduk): ?int
    {
        $namaProduk = trim($namaProduk);

        $peralatan = Mperalatan::where('nama_peralatan', $namaProduk)->first()
            ?? Mperalatan::where('nama_peralatan', 'LIKE', '%' . $namaProduk . '%')->first();

        if ($peralatan) {
            return (int) $peralatan->stok_tersedia;
        }

        $paket = Mpaket::where('nama_paket', $namaProduk)->first()
            ?? Mpaket::where('nama_paket', 'LIKE', '%' . $namaProduk . '%')->first();

        if ($paket) {
            $komponen = DB::table('paket_item')
                ->join('peralatan', 'paket_item.peralatan_id', '=', 'peralatan.id')
                ->where('paket_item.paket_id', $paket->id)
                ->select('paket_item.jumlah', 'peralatan.stok_tersedia')
                ->get();

            if ($komponen->isEmpty()) {
                return null;
            }

            $kuotaPaket = PHP_INT_MAX;
            foreach ($komponen as $row) {
                $qtyPerPaket = max(1, (int) $row->jumlah);
                $bisaDibuat = intdiv((int) $row->stok_tersedia, $qtyPerPaket);
                $kuotaPaket = min($kuotaPaket, $bisaDibuat);
            }

            return $kuotaPaket === PHP_INT_MAX ? 0 : $kuotaPaket;
        }

        return null;
    }
}