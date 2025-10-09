<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class FileUploadController extends Controller
{
    public function index(Request $request)
    {
        $documents = $request->user()->getMedia('documents')->map(function ($media) {
            return [
                'id' => $media->id,
                'name' => $media->file_name,
                'url' => $media->getUrl(),
                'size' => $media->size,
                'type' => $media->mime_name,
            ];
        });
        return Inertia::render('settings/Documents', [
            'documents' => $documents,
        ]);
    }
    public function store(Request $request)
    {
        $request->validate([
            'files' => 'required|array',
            'files.*' => 'file|max:10240',
        ]);

        foreach ($request->file('files') as $file) {
            $request->user()
                ->addMedia($file)
                ->toMediaCollection('documents');
        }

        return back();
    }

    public function destroy(Media $document) {
        $document->delete();

        return redirect()->back();
    }
}
