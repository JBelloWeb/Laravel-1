<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Entradas del blog.
 *
 * PK propia: post_id. "published" es un interruptor (borrador /
 * publicada) y "published_at" la fecha que se muestra en el sitio.
 *
 * @mixin IdeHelperPost
 */
class Post extends Model
{
    use HasFactory;

    protected $primaryKey = 'post_id';

    protected $fillable = [
        'title',
        'summary',
        'body',
        'cover',
        'published',
        'published_at',
        'user_id',
    ];

    /**
     * Conversión de tipos.
     * - published como booleano real (true/false), no "0"/"1".
     * - published_at como fecha (Carbon): las vistas usan
     *   ->format('d/m/Y') y ->translatedFormat(...).
     */
    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'published_at' => 'date',
        ];
    }

    /**
     * Entradas que el público puede ver: publicadas y con fecha
     * de hoy o anterior (las de fecha futura quedan programadas).
     *
     * @param  Builder<Post>  $query
     * @return Builder<Post>
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published', true)
            ->whereDate('published_at', '<=', now()->toDateString());
    }

    /**
     * Indica si la entrada está publicada pero con fecha futura.
     */
    public function isScheduled(): bool
    {
        return $this->published
            && $this->published_at !== null
            && $this->published_at->isFuture();
    }

    /**
     * Relación: la entrada la escribió un usuario (N:1).
     * En la vista se usa como $post->user?->name (si el usuario
     * fue borrado, muestra "Equipo Sempere").
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relación N:N: una entrada tiene muchas categorías y una
     * categoría tiene muchas entradas, resuelta en el pivote
     * category_post.
     *
     * Parámetros de belongsToMany(qué modelo, tabla pivote,
     * columna que apunta a ESTE modelo, columna que apunta al otro):
     *   Post -> category_post(post_id, category_id)
     */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            Category::class,
            'category_post',
            'post_id',
            'category_id',
        );
    }
}
