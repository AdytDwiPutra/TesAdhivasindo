<?php

namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\Module;
use App\Models\Schedule;
use App\Models\Score;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ModuleController extends Controller
{

    public function index(Request $request)
    {
        $query = Module::with([
            'pemateri:id,name,avatar',
            'contents' => fn($q) => $q->orderBy('order')->limit(4)
        ])
            ->withCount('contents', 'enrollments')
            ->when(
                $request->search,
                fn($q) =>
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%")
            )
            ->when(
                isset($request->is_active),
                fn($q) =>
                $q->where('is_active', $request->is_active)
            )
            ->orderBy('created_at', 'desc');

        $modules = $query->paginate($request->per_page ?? 10);

        return response()->json([
            'success' => true,
            'data'    => $modules,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'thumbnail'   => 'nullable|image|max:2048',
            'is_active'   => 'boolean',
            'pemateri_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = [
            'title'       => $request->title,
            'description' => $request->description,
            'is_active'   => $request->is_active ?? true,
            'pemateri_id' => $request->pemateri_id,
        ];

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $module = Module::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Modul berhasil dibuat',
            'data'    => $module->load('pemateri:id,name,avatar'),
        ], 201);
    }

    public function show($id)
    {
        $module = Module::withCount('contents', 'enrollments')
            ->with(['contents' => fn($q) => $q->orderBy('order')])
            ->find($id);

        if (!$module) {
            return response()->json([
                'success' => false,
                'message' => 'Modul tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $module,
        ]);
    }

    public function update(Request $request, Module $module)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'thumbnail'   => 'nullable|image|max:2048',
            'is_active'   => 'boolean',
            'pemateri_id' => 'nullable|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        $data = [
            'title'       => $request->title       ?? $module->title,
            'description' => $request->description ?? $module->description,
            'is_active'   => $request->is_active   ?? $module->is_active,
            'pemateri_id' => $request->pemateri_id ?? $module->pemateri_id,
        ];

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $module->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Modul berhasil diupdate',
            'data'    => $module->load('pemateri:id,name,avatar'),
        ]);
    }
    
    public function destroy($id)
    {
        $module = Module::find($id);

        if (!$module) {
            return response()->json([
                'success' => false,
                'message' => 'Modul tidak ditemukan',
            ], 404);
        }

        if ($module->thumbnail) {
            Storage::disk('public')->delete($module->thumbnail);
        }

        $module->delete();

        return response()->json([
            'success' => true,
            'message' => 'Modul berhasil dihapus',
        ]);
    }
}
