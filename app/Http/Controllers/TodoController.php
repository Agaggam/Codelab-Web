<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    /**
     * Menampilkan semua todo.
     */
    public function index()
    {
        // Mengambil data terbaru terlebih dahulu
        $todos = Todo::latest()->get();

        return response()->json([
            'message' => 'Success fetch all todos',
            'data'    => $todos
        ]);
    }

    /**
     * Menyimpan todo baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => 'required|string|max:150',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:pending,in_progress,done',
            'due_date'    => 'nullable|date',
            'priority'    => 'nullable|integer|min:1|max:3',
            'category'    => 'nullable|in:personal,work,study,others',
            'file'        => 'nullable|file|max:10240', // Maksimal 10MB
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            // Simpan di storage/app/public/todos
            $filePath = $file->storeAs('todos', $fileName, 'public');
            $data['file_path'] = $filePath;
        }

        $todo = Todo::create($data);

        return response()->json([
            'message' => 'Todo created successfully',
            'data'    => $todo
        ], 201);
    }

    /**
     * Menampilkan detail satu todo.
     * Menggunakan Route Model Binding.
     */
    public function show(Todo $todo)
    {
        return response()->json([
            'message' => 'Success fetch todo',
            'data'    => $todo
        ]);
    }

    /**
     * Mengupdate todo.
     */
    public function update(Request $request, Todo $todo)
    {
        $data = $request->validate([
            'title'       => 'sometimes|required|string|max:150',
            'description' => 'sometimes|nullable|string',
            'status'      => 'sometimes|in:pending,in_progress,done',
            'due_date'    => 'sometimes|nullable|date',
            'priority'    => 'sometimes|integer|min:1|max:3',
            'category'    => 'sometimes|in:personal,work,study,others',
            'file'        => 'nullable|file|max:10240',
        ]);

        // Handle file upload
        if ($request->hasFile('file')) {
            // Hapus file lama jika ada
            if ($todo->file_path && Storage::disk('public')->exists($todo->file_path)) {
                Storage::disk('public')->delete($todo->file_path);
            }

            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('todos', $fileName, 'public');
            $data['file_path'] = $filePath;
        }

        $todo->update($data);

        return response()->json([
            'message' => 'Todo updated successfully',
            'data'    => $todo
        ]);
    }

    /**
     * Menghapus todo (Soft Delete).
     */
    public function destroy(Todo $todo)
    {
        // Karena menggunakan SoftDeletes di Model,
        // kita TIDAK menghapus file fisiknya di sini agar bisa di-restore.
        $todo->delete();

        return response()->json([
            'message' => 'Todo deleted successfully'
        ]);
    }
}
