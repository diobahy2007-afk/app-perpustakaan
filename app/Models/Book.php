<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Book extends Model
{
    use HasFactory;
    protected $fillable = [
    'judul', 'penulis', 'penerbit', 'tahun_terbit',
    'isbn', 'stok', 'category_id', 'sampul',
];

        // Satu buku termasuk dalam satu kategori
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    // Satu buku bisa muncul di banyak item peminjaman
    public function loanItems(): HasMany
    {
        return $this->hasMany(LoanItem::class);
    }
}
