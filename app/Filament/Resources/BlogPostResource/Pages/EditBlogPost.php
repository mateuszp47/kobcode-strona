<?php

namespace App\Filament\Resources\BlogPostResource\Pages;

use App\Filament\Resources\BlogPostResource;
use Filament\Resources\Pages\EditRecord;

class EditBlogPost extends EditRecord
{
    protected static string $resource = BlogPostResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return BlogPostResource::publicationData($data);
    }

    protected function getRedirectUrl(): string
    {
        return BlogPostResource::getUrl('index');
    }
}
