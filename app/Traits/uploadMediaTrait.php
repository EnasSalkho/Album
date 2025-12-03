<?php

namespace App\Traits;
use Illuminate\Support\Facades\Storage;
use App\Models\Album;
trait uploadMediaTrait
{
    public function uploadMedia($file)
    {
        $extension = $file->getClientOriginalExtension();
        $fileName = time() . '.' . $extension;
        $originalName = $file->getClientOriginalName();
        $type = $file->getClientMimeType();
        $size = $file->getSize();
        $file->storeAs('public/media', $fileName);
        $url = asset('storage/media/' . $fileName);
        return Album::create([
            'file_name' => $fileName,
            'original_name' => $originalName,
            'type' => $type,
            'size' => $size,
            'url' => $url,
            'path' => 'public/media/' . $fileName,
        ]);
    }
    public function updateMedia(Album $album, $newfile)
    {
        Storage::delete($album->path);
        $extension = $newfile->getClientOriginalExtension();
        $fileName = time() . '.' . $extension;
        $originalName = $newfile->getClientOriginalName();
        $type = $newfile->getClientMimeType();
        $size = $newfile->getSize();
        $newfile->storeAs('public/media', $fileName);
        $url = asset('storage/media/' . $fileName);
        $album = Album::update([
            'file_name' => $fileName,
            'original_name' => $originalName,
            'type' => $type,
            'size' => $size,
            'url' => $url,
            'path' => 'public/media/' . $fileName,
        ]);
        return $album;
    }
}
