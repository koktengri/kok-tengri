<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Tag extends Model
{
    protected $fillable = ['name', 'slug'];

    /** Etiketi bulur ya da oluşturur; adından geçerli bir URL üretilemiyorsa null döner. */
    public static function findOrCreateByName(string $name): ?self
    {
        $name = trim($name);
        $slug = Str::substr(Str::slug($name), 0, 100);

        if ($slug === '') {
            return null;
        }

        return self::query()->where('slug', $slug)->first()
            ?? self::query()->firstOrCreate(['name' => $name], ['slug' => $slug]);
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class);
    }
}
