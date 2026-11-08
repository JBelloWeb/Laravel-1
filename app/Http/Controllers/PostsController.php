<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PostsController extends Controller
{
    /**
     * Listado público del blog (solo publicadas).
     */
    public function index(): View
    {
        $posts = Post::with('categories')
            ->visible()
            ->latest('published_at')
            ->paginate(9);

        return view('posts.index', compact('posts'));
    }

    /**
     * Entrada completa.
     */
    public function show(string $id): View
    {
        $post = Post::with(['categories', 'user'])->findOrFail($id);

        // Borradores y programadas: 404 para el público,
        // pero el admin del panel puede previsualizar (botón "Ver").
        $esVisible = $post->published && ! $post->isScheduled();
        $esAdmin = Auth::check() && Auth::user()->role === 'admin';
        abort_unless($esVisible || $esAdmin, 404);

        return view('posts.show', compact('post'));
    }
}
