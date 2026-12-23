<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MediaCoverage;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class MediaCoverageController extends Controller
{
    public function index()
    {
        return view('admin.media-coverage.index', ['items' => MediaCoverage::latest('id')->get()]);
    }

    public function create()
    {
        return view('admin.media-coverage.form', ['item' => new MediaCoverage()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = $this->saveImage($request->file('image'));
        MediaCoverage::create($data);

        return redirect()->route('admin.media-coverage.index')->with('success', 'Media coverage added.');
    }

    public function edit(MediaCoverage $media)
    {
        return view('admin.media-coverage.form', ['item' => $media]);
    }

    public function update(Request $request, MediaCoverage $media)
    {
        $data = $this->validated($request, false);
        $oldImage = null;
        if ($request->hasFile('image')) {
            $oldImage = $media->image;
            $data['image'] = $this->saveImage($request->file('image'));
        } else {
            unset($data['image']);
        }
        $media->update($data);
        $this->deleteImage($oldImage);

        return redirect()->route('admin.media-coverage.index')->with('success', 'Media coverage updated.');
    }

    public function destroy(MediaCoverage $media)
    {
        $image = $media->image;
        $media->delete();
        $this->deleteImage($image);

        return redirect()->route('admin.media-coverage.index')->with('success', 'Media coverage deleted.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        return $request->validate([
            'image'        => [$imageRequired ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'title'        => 'required|string|max:255',
            'newspaper'    => 'nullable|string|max:255',
            'published_on' => 'nullable|date',
            'description'  => 'nullable|string|max:1000',
        ]);
    }

    private function saveImage(UploadedFile $file): string
    {
        File::ensureDirectoryExists(public_path('media'));
        $name = uniqid('media-') . '.' . $file->extension();
        $file->move(public_path('media'), $name);

        // quality 88: small newspaper text must stay readable
        return 'media/' . basename(ImageOptimizer::shrink(public_path('media/' . $name), 2000, 88, true));
    }

    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'media/') && ! str_contains($path, '..')) {
            File::delete(public_path($path));
        }
    }
}
