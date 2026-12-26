<?php

namespace App\Http\Controllers;

use App\Models\Sensor;
use App\Models\Laporan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SensorController extends Controller
{
    private const ENUMS = ['jenis_sensor' => ['kelembapan tanah', 'suhu', 'pH', 'curah hujan']];

    public function index(Request $request): JsonResponse
    {
        $query = Sensor::query();
        $search = trim((string) $request->query('search', ''));

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->orWhere('nama_sensor', 'like', "%{$search}%");
                $q->orWhere('jenis_sensor', 'like', "%{$search}%");
                $q->orWhere('lokasi_lahan', 'like', "%{$search}%");
            });
        }

        return response()->json(['data' => $query->orderByDesc('id')->get()]);
    }

    public function show(string $id): JsonResponse
    {
        return response()->json(['data' => Sensor::findOrFail($id)]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->normalizeEnums($request);

        $data = $request->validate([
            'nama_sensor' => ['required', 'string', 'max:255'],
            'jenis_sensor' => ['required', Rule::in(self::ENUMS['jenis_sensor'])],
            'lokasi_lahan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'ambang_batas' => ['nullable', 'integer', 'min:0', 'max:2147483647'],
        ]);

        $item = Sensor::create($data);

        return response()->json([
            'message' => 'Sensor berhasil ditambahkan.',
            'data' => $item->fresh(),
        ], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = Sensor::findOrFail($id);
        $this->normalizeEnums($request);

        $data = $request->validate([
            'nama_sensor' => ['sometimes', 'required', 'string', 'max:255'],
            'jenis_sensor' => ['sometimes', 'required', Rule::in(self::ENUMS['jenis_sensor'])],
            'lokasi_lahan' => ['sometimes', 'required', 'string', 'max:255'],
            'deskripsi' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'ambang_batas' => ['sometimes', 'nullable', 'integer', 'min:0', 'max:2147483647'],
        ]);

        $item->update($data);

        return response()->json([
            'message' => 'Sensor berhasil diperbarui.',
            'data' => $item->fresh(),
        ]);
    }

    public function destroy(string $id): JsonResponse
    {
        $item = Sensor::findOrFail($id);

        foreach ($item->laporan as $child) {
            $this->deleteFile($child->nama_file);
        }

        $item->delete();

        return response()->json(['message' => 'Sensor berhasil dihapus.']);
    }

    private function deleteFile(?string $name): void
    {
        if ($name) {
            @unlink(public_path('uploads/laporan/'.$name));
        }
    }

    private function normalizeEnums(Request $request): void
    {
        foreach (self::ENUMS as $field => $values) {
            $sent = $request->input($field);
            if (! is_string($sent)) {
                continue;
            }
            foreach ($values as $value) {
                if (mb_strtolower($value) === mb_strtolower(trim($sent))) {
                    $request->merge([$field => $value]);
                    break;
                }
            }
        }
    }
}
