<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    public function index()
    {
        $sliders = Slider::orderBy('id')->get();
        return view('admin.slider.index', compact('sliders'));
    }

    public function fetch_slider_img()
    {
        $sliders = Slider::all();
        return response()->json([
            'success' => true,
            'data' => $sliders,
        ]);
    }

    public function create()
    {
        return view('admin.slider.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'slider_img'  => ['required', 'file', 'mimes:mp4,webm,ogg,mov,m4v', 'max:51200'],
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        Slider::create([
            'slider_img'  => $this->saveVideo($request->file('slider_img')),
            'title'       => $request->input('title') ?: 'Hero Video',
            'description' => $request->input('description') ?: '',
        ]);

        return redirect()->route('admin.slider.index')->with('success', 'Hero video uploaded. It now plays on the homepage.');
    }

    public function edit($id)
    {
        $slider = Slider::findOrFail($id);
        return view('admin.slider.edit', compact('slider'));
    }

    public function update(Request $request, $id)
    {
        $slider = Slider::findOrFail($id);

        $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'slider_img'  => ['nullable', 'file', 'mimes:mp4,webm,ogg,mov,m4v', 'max:51200'],
        ]);

        if ($request->hasFile('slider_img')) {
            $oldFile = $slider->slider_img;
            $slider->slider_img = $this->saveVideo($request->file('slider_img'));
            $this->deleteOldFile($oldFile);
        }

        $slider->title = $request->input('title') ?: 'Hero Video';
        $slider->description = $request->input('description') ?: '';
        $slider->save();

        return redirect()->route('admin.slider.index')->with('success', 'Hero media updated successfully!');
    }

    public function destroy(Slider $slider)
    {
        $this->deleteOldFile($slider->slider_img);
        $slider->delete();

        return redirect()->route('admin.slider.index')->with('success', 'Hero media deleted.');
    }

    private function saveVideo(UploadedFile $file): string
    {
        $safeName = uniqid() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());

        File::ensureDirectoryExists(public_path('video'));
        $file->move(public_path('video'), $safeName);

        return 'video/' . $safeName;
    }

    private function deleteOldFile(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $path = ltrim((string) parse_url($relativePath, PHP_URL_PATH), '/');
        $fullPath = public_path($path);

        if ($path && is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
