<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Services\OpenFoodFactsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProdukController extends Controller
{
    public function __construct(
        private OpenFoodFactsService $openFoodFacts
    ) {}

    // -------------------------------------------------------------------------
    // GET /api/products
    // Tampilkan semua produk
    // -------------------------------------------------------------------------
    public function index(): JsonResponse
    {
        $produks = Produk::orderBy('nama_produk')->get();

        return response()->json([
            'status' => 'success',
            'total'  => $produks->count(),
            'data'   => $produks,
        ]);
    }

    // -------------------------------------------------------------------------
    // GET /api/products/{id}
    // Detail satu produk
    // -------------------------------------------------------------------------
    public function show(int $id): JsonResponse
    {
        $produk = Produk::find($id);

        if (!$produk) {
            return $this->notFound();
        }

        return response()->json([
            'status' => 'success',
            'data'   => $produk,
        ]);
    }

    // -------------------------------------------------------------------------
    // GET /api/products/lookup/{barcode}
    // Lookup ke Open Food Facts API
    // -------------------------------------------------------------------------
    public function lookup(string $barcode): JsonResponse
    {
        $result = $this->openFoodFacts->lookup($barcode);

        if (!$result) {
            return response()->json([
                'status'  => 'not_found',
                'message' => 'Produk dengan barcode tersebut tidak ditemukan di Open Food Facts.',
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'barcode' => $barcode,
            'data'    => $result,
        ]);
    }

    // -------------------------------------------------------------------------
    // POST /api/products
    // Tambah produk baru
    // -------------------------------------------------------------------------
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'barcode'     => 'nullable|string|max:30|unique:produks,barcode',
            'nama_produk' => 'required_without:barcode|string|max:150',
            'brand'       => 'required_without:barcode|string|max:100',
            'jenis'       => 'required_without:barcode|string|max:100',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = $request->only(['barcode', 'nama_produk', 'brand', 'jenis', 'stok', 'harga']);

        // Jika ada barcode, coba ambil data dari Open Food Facts
        if (!empty($data['barcode'])) {
            $apiData = $this->openFoodFacts->lookup($data['barcode']);

            if ($apiData) {
                $data['nama_produk'] = $data['nama_produk'] ?? $apiData['nama_produk'];
                $data['brand']       = $data['brand']       ?? $apiData['brand'];
                $data['jenis']       = $data['jenis']       ?? $apiData['jenis'];
            }
        }

        // Validasi manual: nama_produk, brand, jenis wajib ada setelah enrichment
        if (empty($data['nama_produk']) || empty($data['brand']) || empty($data['jenis'])) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Barcode tidak ditemukan di Open Food Facts. Harap isi nama_produk, brand, dan jenis secara manual.',
            ], 422);
        }

        $produk = Produk::create($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil ditambahkan.',
            'data'    => $produk,
        ], 201);
    }

    // -------------------------------------------------------------------------
    // PUT /api/products/{id}/stok
    // Update stok produk
    // -------------------------------------------------------------------------
    public function updateStok(Request $request, int $id): JsonResponse
    {
        $produk = Produk::find($id);
        if (!$produk) return $this->notFound();

        $validator = Validator::make($request->all(), [
            'stok' => 'required|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $produk->update(['stok' => $request->stok]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Stok berhasil diupdate.',
            'data'    => $produk->fresh(),
        ]);
    }

    // -------------------------------------------------------------------------
    // PUT /api/products/{id}/brand
    // Update brand produk
    // -------------------------------------------------------------------------
    public function updateBrand(Request $request, int $id): JsonResponse
    {
        $produk = Produk::find($id);
        if (!$produk) return $this->notFound();

        $validator = Validator::make($request->all(), [
            'brand' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $produk->update(['brand' => $request->brand]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Brand berhasil diupdate.',
            'data'    => $produk->fresh(),
        ]);
    }

    // -------------------------------------------------------------------------
    // PUT /api/products/{id}/harga
    // Update harga produk
    // -------------------------------------------------------------------------
    public function updateHarga(Request $request, int $id): JsonResponse
    {
        $produk = Produk::find($id);
        if (!$produk) return $this->notFound();

        $validator = Validator::make($request->all(), [
            'harga' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $produk->update(['harga' => $request->harga]);

        return response()->json([
            'status'  => 'success',
            'message' => 'Harga berhasil diupdate.',
            'data'    => $produk->fresh(),
        ]);
    }

    // -------------------------------------------------------------------------
    // DELETE /api/products/{id}
    // Hapus produk
    // -------------------------------------------------------------------------
    public function destroy(int $id): JsonResponse
    {
        $produk = Produk::find($id);
        if (!$produk) return $this->notFound();

        $nama = $produk->nama_produk;
        $produk->delete();

        return response()->json([
            'status'  => 'success',
            'message' => "Produk \"{$nama}\" berhasil dihapus.",
        ]);
    }

    // -------------------------------------------------------------------------
    // Helper: 404 response
    // -------------------------------------------------------------------------
    private function notFound(): JsonResponse
    {
        return response()->json([
            'status'  => 'error',
            'message' => 'Produk tidak ditemukan.',
        ], 404);
    }
}
