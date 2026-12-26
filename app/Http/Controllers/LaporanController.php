<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LaporanController extends Controller
{
    private const ENUMS = [];

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Laporan::query()->with($this->relation());

        if ($user->role === 'admin') {
            $query->with(['user' => fn ($q) => $q->select('id', 'name')]);
        } else {
            $query->where('user_id', $user->id);
        }

        return response()->json(['data' => $query->orderByDesc('id')->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        $this->normalizeEnums($request);

        $data = $request->validate([
            'sensor_id' => ['required', 'integer', 'exists:sensor,id'],
            'deskripsi_laporan' => ['required', 'string', 'max:2000'],
            'file_bukti' => ['nullable', 'file', 'extensions:jpg,jpeg,png,pdf', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $payload = collect($data)->except('file_bukti')->all();
        $payload['user_id'] = $request->user()->id;

        if ($request->hasFile('file_bukti')) {
            $payload['nama_file'] = $this->storeFile($request->file('file_bukti'));
        }

        $item = Laporan::create($payload)->load($this->relation());

        return response()->json(['message' => 'Laporan berhasil dikirim.', 'data' => $item], 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $item = Laporan::findOrFail($id);

        if ($item->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Anda tidak berhak mengubah laporan milik pengguna lain.'], 403);
        }

        $this->normalizeEnums($request);

        $data = $request->validate([
            'sensor_id' => ['sometimes', 'required', 'integer', 'exists:sensor,id'],
            'deskripsi_laporan' => ['sometimes', 'required', 'string', 'max:2000'],
            'file_bukti' => ['nullable', 'file', 'extensions:jpg,jpeg,png,pdf', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $payload = collect($data)->except('file_bukti')->all();

        if ($request->hasFile('file_bukti')) {
            $this->deleteFile($item->nama_file);
            $payload['nama_file'] = $this->storeFile($request->file('file_bukti'));
        }

        $item->update($payload);
        $item->load($this->relation());

        return response()->json(['message' => 'Laporan berhasil diperbarui.', 'data' => $item]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $item = Laporan::findOrFail($id);
        $user = $request->user();

        if ($user->role !== 'admin' && $item->user_id !== $user->id) {
            return response()->json(['message' => 'Anda tidak berhak menghapus laporan ini.'], 403);
        }

        $this->deleteFile($item->nama_file);
        $item->delete();

        return response()->json(['message' => 'Laporan berhasil dihapus.']);
    }

    private function relation(): array
    {
        return ['sensor' => fn ($q) => $q->select('id', 'nama_sensor', 'lokasi_lahan')];
    }

    private function storeFile(UploadedFile $file): string
    {
        $name = now()->format('YmdHis').'_'.Str::lower(Str::random(8)).'.'.(strtolower($file->getClientOriginalExtension()) ?: $file->guessExtension());
        $file->move(public_path('uploads/laporan'), $name);

        return $name;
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
