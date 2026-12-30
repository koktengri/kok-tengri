<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->string('body_format', 10)->default('text');
        });

        // Paneldeki zengin editörle yazılmış mevcut gönderiler.
        DB::table('posts')->where(function ($query): void {
            foreach (['p', 'h1', 'h2', 'h3', 'ul', 'ol', 'blockquote', 'pre'] as $tag) {
                $query->orWhere('body', 'like', "<{$tag}>%</%")->orWhere('body', 'like', "<{$tag} %</%");
            }
        })->update(['body_format' => 'html']);

        // Boş URL adıyla kaydedilmiş etiket /tags sayfasını çökertiyordu.
        foreach (DB::table('tags')->where('slug', '')->pluck('id') as $id) {
            DB::table('tags')->where('id', $id)->update(['slug' => 'etiket-'.$id]);
        }
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table): void {
            $table->dropColumn('body_format');
        });
    }
};
