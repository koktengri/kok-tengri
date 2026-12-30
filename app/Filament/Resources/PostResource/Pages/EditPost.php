<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\PostResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPost extends EditRecord
{
    protected static string $resource = PostResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Düz metin gönderiler zengin editöre satırları korunarak aktarılır.
        if (($data['body_format'] ?? 'text') !== 'html') {
            $data['body'] = collect(preg_split('/\R{2,}/', trim($data['body'])))
                ->map(fn (string $paragraph): string => '<p>'.preg_replace('/\R/', '<br>', e($paragraph)).'</p>')
                ->implode('');
        }

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return [...$data, 'body_format' => 'html'];
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
