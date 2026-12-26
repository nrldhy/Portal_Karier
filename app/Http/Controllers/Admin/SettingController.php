<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Support\HandlesImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    use HandlesImageUpload;

    public function edit(): View
    {
        $settings = Setting::getAllKeyed();
        $missions = json_decode($settings['mission_items'] ?? '[]', true);
        if (! is_array($missions)) {
            $missions = [];
        }

        return view('admin.settings.edit', [
            'settings' => $settings,
            'missionText' => implode("\n", $missions),
        ]);
    }

    public function update(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $existingPhoto = Setting::query()->where('key', 'greeting_photo')->value('value');

        $photoPath = $this->storePublicImage($request->file('greeting_photo'), 'settings', $existingPhoto);

        $missions = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $data['mission_text']) ?: []),
            fn (string $line) => $line !== ''
        ));

        $pairs = [
            'greeting_subtitle' => $data['greeting_subtitle'],
            'greeting_title' => $data['greeting_title'],
            'greeting_body' => $data['greeting_body'],
            'greeting_author' => $data['greeting_author'],
            'greeting_role' => $data['greeting_role'],
            'greeting_photo' => $photoPath ?? $existingPhoto,
            'vision_text' => $data['vision_text'],
            'mission_items' => json_encode($missions, JSON_UNESCAPED_UNICODE),
        ];

        foreach ($pairs as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('status', 'Teks sambutan dan visi-misi berhasil diperbarui.');
    }
}
