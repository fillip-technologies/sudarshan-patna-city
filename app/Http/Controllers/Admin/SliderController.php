<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use App\Support\ImageOptimizer;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class SliderController extends Controller
{
    private const VIDEO_EXTENSIONS = ['mp4', 'webm', 'ogg', 'mov', 'm4v'];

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
            'slider_img'   => ['required', 'array', 'max:6'],
            'slider_img.*' => ['file', 'mimes:mp4,webm,ogg,mov,m4v,jpg,jpeg,png,webp', 'max:51200'],
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $files = $request->file('slider_img');
        foreach ($files as $file) {
            Slider::create([
                'slider_img'  => $this->saveMedia($file),
                'title'       => $request->input('title') ?: 'Hero Media',
                'description' => $request->input('description') ?: '',
            ]);
        }

        return redirect()->route('admin.slider.index')->with('success', count($files) . ' file(s) uploaded successfully.');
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
            'slider_img'  => ['nullable', 'file', 'mimes:mp4,webm,ogg,mov,m4v,jpg,jpeg,png,webp', 'max:51200'],
        ]);

        if ($request->hasFile('slider_img')) {
            $this->deleteOldFile($slider->slider_img);
            $slider->slider_img = $this->saveMedia($request->file('slider_img'));
        }

        $slider->title = $request->input('title') ?: 'Hero Media';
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

    private function saveMedia(UploadedFile $file): string
    {
        $ext = strtolower($file->getClientOriginalExtension());
        $safeName = uniqid() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());

        if (in_array($ext, self::VIDEO_EXTENSIONS, true)) {
            File::ensureDirectoryExists(public_path('video'));
            $file->move(public_path('video'), $safeName);
            return 'video/' . $safeName;
        }

        File::ensureDirectoryExists(public_path('image/Home Page'));
        $file->move(public_path('image/Home Page'), $safeName);

        return 'image/Home Page/' . basename(
            ImageOptimizer::shrink(public_path('image/Home Page/' . $safeName), 1920, 82, true)
        );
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
