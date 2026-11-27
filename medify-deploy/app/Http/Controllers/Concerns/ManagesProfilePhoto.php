<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait ManagesProfilePhoto
{
    protected function replacePhoto(Request $request, Model $model, string $directory): void
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=200,min_height=200'],
        ], [
            'photo.max' => 'The photo must be 2 MB or smaller.',
            'photo.dimensions' => 'The photo must be at least 200 x 200 pixels.',
        ]);

        $newPath = $request->file('photo')->store($directory, 'public');

        if ($model->photo_path) {
            Storage::disk('public')->delete($model->photo_path);
        }

        $model->update(['photo_path' => $newPath]);
    }

    protected function removePhoto(Model $model): void
    {
        if ($model->photo_path) {
            Storage::disk('public')->delete($model->photo_path);
            $model->update(['photo_path' => null]);
        }
    }
}