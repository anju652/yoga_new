<?php

namespace App\Filament\Resources\CourseCategoryResource\Pages;

use App\Filament\Resources\CourseCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Log;

class CreateCourseCategory extends CreateRecord
{
    protected static string $resource = CourseCategoryResource::class;

   
 public array $mediaFiles = [];

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->mediaFiles = $data['media_files'] ?? [];
        unset($data['media_files']); // remove before saving main model
        return $data;
    }
 protected function mutateFormDataBeforeSave(array $data): array
{
    unset($data['media_files']); // 💥 Prevent saving it directly
    return $data;
}
    protected function afterCreate(): void
    {
         Log::info('mediaFiles content', $this->mediaFiles);

    foreach ($this->mediaFiles as $file) {
        Log::info('File detail:', $file);
       
            $this->record->coursecategorydetailes()->create([
                'mediafile' => $file['mediafile'] ?? null,
              'description' => $file['description'] ?? null,
              'total_time' => $file['total_time'] ?? null,
                'cd_thumbnail' => $file['cd_thumbnail'] ?? null,
                'sorting_order' => $file['sorting_order'] ?? 1,
                'allowdownload' => $file['allowdownload'] ?? false,
            ]);
        }
    }
    protected function afterSave(): void
{
    // Optional: delete old media first
    $this->record->details()->delete();

    foreach ($this->mediaFiles as $file) {
        $this->record->coursecategorydetailes()->create([
            'video_path' => $file['mediafile'] ?? null,
          'description' => $file['description'] ?? null,
          'total_time' => $file['total_time'] ?? null,
            'cd_thumbnail' => $file['cd_thumbnail'] ?? null,
            'sorting_order' => $file['sorting_order'] ?? 1,
            'allowdownload' => $file['allowdownload'] ?? false,
        ]);
    }
}
 protected function getRedirectUrl(): string
    {
        return static::$resource::getUrl('edit', ['record' => $this->record]);
    }
}
    




