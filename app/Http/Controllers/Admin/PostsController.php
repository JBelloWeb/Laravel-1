<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PostsController extends Controller
{
    /**
     * Listado de entradas del panel.
     */
    public function index()
    {
        return view('admin.posts.index', [
            'posts' => Post::with('categories')->latest()->paginate(10),
        ]);
    }

    /**
     * Formulario de alta.
     */
    public function create()
    {
        return view('admin.posts.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Guarda la entrada nueva.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:150',
            'summary' => 'required|string|max:255',
            'body' => 'required|string',
            'cover' => 'nullable|image|max:2048',
            'published_at' => 'nullable|date|after_or_equal:today',
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,category_id',
            'published' => 'boolean',
        ], [
            'title.required' => 'El título es obligatorio.',
            'title.max' => 'El título no puede superar los 150 caracteres.',
            'summary.required' => 'El resumen es obligatorio.',
            'summary.max' => 'El resumen no puede superar los 255 caracteres.',
            'body.required' => 'El cuerpo de la entrada es obligatorio.',
            'cover.image' => 'La portada tiene que ser una imagen (jpg, png, gif…).',
            'cover.max' => 'La portada pesa más de 2 MB.',
            'published_at.date' => 'La fecha de publicación no es válida.',
            'published_at.after_or_equal' => 'La fecha de publicación no puede ser anterior a hoy.',
            'categories.array' => 'Las categorías vienen en un formato incorrecto.',
            'categories.*' => 'Elegiste una categoría que no existe.',
        ]);

        $data['published'] = $request->boolean('published');
        $data['user_id'] = $request->user()->id;
        $data['published_at'] = $data['published_at'] ?? now()->toDateString();

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        $post = Post::create($data);
        $post->categories()->attach($data['categories'] ?? []);

        return redirect()
            ->route('admin.posts.index')
            ->with('feedback.message', 'La entrada ' . $post->title . ' se creó con éxito.')
            ->with('feedback.type', 'success');
    }

    /**
     * Formulario de edición.
     */
    public function edit(int $id)
    {
        $post = Post::findOrFail($id);

        return view('admin.posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
            'selectedCategoryIds' => $post->categories()->pluck('categories.category_id')->all(),
        ]);
    }

    /**
     * Actualiza la entrada.
     */
    public function update(int $id, Request $request)
    {
        $post = Post::findOrFail($id);

        // Una entrada vieja se puede editar sin cambiarle la fecha.
        $minDate = now()->toDateString();
        if ($post->published_at && $post->published_at->toDateString() < $minDate) {
            $minDate = $post->published_at->toDateString();
        }

        $data = $request->validate([
            'title' => 'required|string|max:150',
            'summary' => 'required|string|max:255',
            'body' => 'required|string',
            'cover' => 'nullable|image|max:2048',
            'published_at' => 'nullable|date|after_or_equal:' . $minDate,
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,category_id',
            'published' => 'boolean',
        ], [
            'title.required' => 'El título es obligatorio.',
            'title.max' => 'El título no puede superar los 150 caracteres.',
            'summary.required' => 'El resumen es obligatorio.',
            'summary.max' => 'El resumen no puede superar los 255 caracteres.',
            'body.required' => 'El cuerpo de la entrada es obligatorio.',
            'cover.image' => 'La portada tiene que ser una imagen (jpg, png, gif…).',
            'cover.max' => 'La portada pesa más de 2 MB.',
            'published_at.date' => 'La fecha de publicación no es válida.',
            'published_at.after_or_equal' => 'La fecha de publicación no puede ser anterior a hoy.',
            'categories.array' => 'Las categorías vienen en un formato incorrecto.',
            'categories.*' => 'Elegiste una categoría que no existe.',
        ]);

        $oldCover = $post->cover;

        $data['published'] = $request->boolean('published');
        $data['published_at'] = $data['published_at']
            ?? ($post->published_at?->toDateString() ?? now()->toDateString());

        if ($request->hasFile('cover')) {
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        } else {
            unset($data['cover']);
        }

        $post->update($data);
        $post->categories()->sync($data['categories'] ?? []);

        if (
            $request->hasFile('cover') &&
            $oldCover != null &&
            Storage::disk('public')->exists($oldCover)
        ) {
            Storage::disk('public')->delete($oldCover);
        }

        return redirect()
            ->route('admin.posts.index')
            ->with('feedback.message', 'La entrada ' . $post->title . ' se actualizó con éxito.')
            ->with('feedback.type', 'success');
    }

    /**
     * Confirmación de borrado.
     */
    public function delete(int $id)
    {
        return view('admin.posts.delete', [
            'post' => Post::findOrFail($id),
        ]);
    }

    /**
     * Elimina la entrada y su portada.
     */
    public function destroy(int $id)
    {
        $post = Post::findOrFail($id);

        try {
            DB::transaction(function () use ($post) {
                $post->categories()->detach();
                $post->delete();
            });

            if ($post->cover != null && Storage::disk('public')->exists($post->cover)) {
                Storage::disk('public')->delete($post->cover);
            }

            return redirect()
                ->route('admin.posts.index')
                ->with('feedback.message', 'La entrada ' . $post->title . ' se eliminó con éxito.')
                ->with('feedback.type', 'success');
        } catch (\Throwable $th) {
            return redirect()
                ->route('admin.posts.index')
                ->with('feedback.message', 'Ocurrió un error y la entrada ' . $post->title . ' no se pudo eliminar.')
                ->with('feedback.type', 'danger');
        }
    }
}
