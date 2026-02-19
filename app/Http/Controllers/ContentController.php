<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ContentController extends Controller
{

    public function index(Request $request)
    {
        $query = Content::with(['module:id,title', 'author:id,name,avatar'])
            ->when($request->search, fn($q) => $q->search($request->search))
            ->when($request->module_id, fn($q) => $q->where('module_id', $request->module_id))
            ->when($request->type, fn($q) => $q->where('type', $request->type))
            ->orderBy('order')
            ->orderBy('created_at', 'desc');

        $contents = $query->paginate($request->per_page ?? 10);

        return response()->json([
            'success' => true,
            'data'    => $contents,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'module_id'    => 'required|exists:modules,id',
            'title'        => 'required|string|max:255',
            'body'         => 'required|string',
            'type'         => 'required|in:materi,video,quiz',
            'thumbnail'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'order'        => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails/contents', 'public');
        }

        $content = Content::create([
            'module_id'    => $request->module_id,
            'created_by'   => auth('api')->id(),
            'title'        => $request->title,
            'body'         => $request->body,
            'type'         => $request->type,
            'thumbnail'    => $thumbnailPath,
            'order'        => $request->order ?? 0,
            'is_published' => $request->is_published ?? false,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Content berhasil dibuat',
            'data'    => $content->load(['module:id,title', 'author:id,name']),
        ], 201);
    }

    public function show($id)
    {
        $content = Content::with(['module:id,title', 'author:id,name,avatar'])->find($id);

        if (!$content) {
            return response()->json([
                'success' => false,
                'message' => 'Content tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $content,
        ]);
    }

    public function update(Request $request, $id)
    {
        $content = Content::find($id);

        if (!$content) {
            return response()->json([
                'success' => false,
                'message' => 'Content tidak ditemukan',
            ], 404);
        }

        $user = auth('api')->user();

        if ($content->created_by !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak punya akses',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'module_id'    => 'sometimes|exists:modules,id',
            'title'        => 'sometimes|string|max:255',
            'body'         => 'sometimes|string',
            'type'         => 'sometimes|in:materi,video,quiz',
            'thumbnail'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'order'        => 'nullable|integer|min:0',
            'is_published' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors(),
            ], 422);
        }

        if ($request->hasFile('thumbnail')) {
            if ($content->thumbnail) {
                Storage::disk('public')->delete($content->thumbnail);
            }
            $content->thumbnail = $request->file('thumbnail')->store('thumbnails/contents', 'public');
        }

        $content->fill($request->except('thumbnail'))->save();

        return response()->json([
            'success' => true,
            'message' => 'Content berhasil diupdate',
            'data'    => $content->fresh(['module:id,title', 'author:id,name']),
        ]);
    }

    public function destroy($id)
    {
        $content = Content::find($id);

        if (!$content) {
            return response()->json([
                'success' => false,
                'message' => 'Content tidak ditemukan',
            ], 404);
        }

        $user = auth('api')->user();

        if ($content->created_by !== $user->id && !$user->isAdmin()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak punya akses',
            ], 403);
        }

        if ($content->thumbnail) {
            Storage::disk('public')->delete($content->thumbnail);
        }

        $content->delete();

        return response()->json([
            'success' => true,
            'message' => 'Content berhasil dihapus',
        ]);
    }
}