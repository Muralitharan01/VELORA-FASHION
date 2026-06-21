<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(private ImageService $imageService)
    {
    }

    public function index(): JsonResponse
    {
        return response()->json(Setting::all()->keyBy('key')->map->value);
    }

    public function update(Request $request): JsonResponse
    {
        $settings = $request->except(['_token', 'logo', 'favicon']);

        foreach ($settings as $key => $value) {
            Setting::set($key, $value);
        }

        if ($request->hasFile('logo')) {
            $path = $this->imageService->store($request->file('logo'), 'settings');
            Setting::set('logo', $path);
        }

        if ($request->hasFile('favicon')) {
            $path = $this->imageService->store($request->file('favicon'), 'settings');
            Setting::set('favicon', $path);
        }

        return response()->json(['message' => 'Settings updated successfully.']);
    }
}