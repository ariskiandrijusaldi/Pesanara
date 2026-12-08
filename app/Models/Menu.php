<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


#[Fillable(['category_id', 'name', 'description', 'price', 'image', 'stock', 'is_available'])]
class Menu extends Model
{
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'is_available' => 'boolean',
        ];
    }

    /**
     * URL foto menu. Mengembalikan gambar default jika kosong atau file tidak ada.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): string {
            $defaultUrl = asset('images/no-image.png');
            $filename = trim((string) $this->image);

            if ($filename === '') {
                return $defaultUrl;
            }

            // Gambar baru: URL penuh dari Cloudinary.
            if (preg_match('#^https?://#i', $filename)) {
                return $filename;
            }

            // Gambar lama: nama file di public/images/menu.
            $path = public_path('images/menu/'.basename($filename));

            return is_file($path)
                ? asset('images/menu/'.rawurlencode(basename($filename)))
                : $defaultUrl;
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}