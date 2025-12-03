<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use App\Traits\UploadMediaTrait;
use Illuminate\Support\Facades\Storage;
class AlbumController extends Controller
{
    use uploadMediaTrait;
    public function index()
    { return Album::all();}
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:5000',
        ]);
        $album = $this->uploadMedia($request->file('file'));
        return response()->json([
            'message' => 'success',
            'album' => $album,
        ], 200);
    }
    public function show($id)
    {return Album::findOrFail($id);}
    public function update(Request $request, $id)
    {
        $request->validate([
            'file' => 'required|file|max:5000',
        ]);
        $album = Album::findOrFail($id);
        return $this->updateMedia($album,$request->file('file'));
    }
    public function destroy($id)
    {
        $album = Album::findOrFail($id);
        Storage::delete($album->path);
        $album->delete();
        return response()->json([
            'message' => 'success delete album',
        ]);
    }
}
