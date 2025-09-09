<?php

namespace App\Filament\Resources\CourseCategoryResource\Pages;

use App\Filament\Resources\CourseCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCourseCategory extends EditRecord
{
    protected static string $resource = CourseCategoryResource::class;
     public array $mediaFiles = [];

    // Pre-load existing data into repeater
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['media_files'] = $this->record->coursecategorydetailes->map(function ($detail) {
            return [
                'mediafile' => $detail->mediafile,
                'cd_thumbnail' => $detail->cd_thumbnail,
              'description' => $detail->description,
              'total_time' => $file['total_time'] ?? null,
                'sorting_order' => $detail->sorting_order,
                'allowdownload' => $detail->allowdownload,
            ];
        })->toArray();

        return $data;
    }

    // Intercept and clean before saving
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->mediaFiles = $data['media_files'] ?? [];
        unset($data['media_files']);
        return $data;
    }

    // Handle saving media_files manually
    protected function afterSave(): void
    {
        // Delete old records
        $this->record->coursecategorydetailes()->delete();

        // Recreate all from updated repeater
        foreach ($this->mediaFiles as $file) {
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

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
