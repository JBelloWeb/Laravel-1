<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Editoriales de los libros (1:N con books).
 *
 * PK propia: publisher_id.
 *
 * @mixin IdeHelperPublisher
 */
class Publisher extends Model
{
    use HasFactory;

    protected $primaryKey = 'publisher_id';

    protected $fillable = ['name', 'country', 'website'];

    /**
     * Relación: una editorial publica muchos libros (1:N).
     */
    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'publisher_id');
    }
}
