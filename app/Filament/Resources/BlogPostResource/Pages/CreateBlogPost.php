<?php

namespace App\Filament\Resources\BlogPostResource\Pages;

use App\Filament\Resources\BlogPostResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBlogPost extends CreateRecord
{
    protected static string $resource = BlogPostResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return BlogPostResource::publicationData($data);
    }

    protected function getRedirectUrl(): string
    {
        return BlogPostResource::getUrl('index');
    }
}
