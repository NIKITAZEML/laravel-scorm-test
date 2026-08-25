<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Peopleaps\Scorm\Facade\ScormManager;
use Peopleaps\Scorm\Model\ScormModel;

class LessonController extends Controller
{
    public function show(): View
    {
        $scorm = ScormModel::with('scos')->latest()->first();
        $sco = null;
        if ($scorm) {
            $sco = $scorm->scos()
                ->whereHas('scoTrackings', fn ($q) => $q->where('user_id', auth()->id()))
                ->with(['scoTrackings' => fn ($q) => $q->where('user_id', auth()->id())->latest('updated_at')])
                ->get()->sortByDesc(fn ($item) => optional($item->scoTrackings->first())->updated_at)->first();
            $sco = $sco ?: $scorm->scos->firstWhere('entry_url', $scorm->entry_url) ?: $scorm->scos->first();
        }
        return view('lesson', compact('scorm', 'sco'));
    }

    public function upload(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->name === 'admin', 403);
        $request->validate(['file' => ['required', 'file', 'mimes:zip', 'max:512000']]);
        ScormManager::uploadScormArchive($request->file('file'));
        return back()->with('success', 'SCORM-курс загружен.');
    }

    public function launch(string $uuid): JsonResponse
    {
        $sco = ScormManager::getScoByUuid($uuid);
        $tracking = ScormManager::createScoTracking($uuid, auth()->id(), auth()->user()->name);
        return response()->json(['version' => $sco->scorm->version, 'tracking' => [
            'uuid' => $tracking->getUuid(), 'suspend_data' => $tracking->getSuspendData(),
            'lesson_location' => $tracking->getLessonLocation(), 'lesson_status' => $tracking->getLessonStatus(),
            'completion_status' => $tracking->getCompletionStatus(), 'details' => $tracking->getDetails() ?: [],
        ]]);
    }

    public function progress(Request $request, string $uuid): JsonResponse
    {
        $data = $request->validate(['data' => ['required', 'array']]);
        $tracking = ScormManager::updateScoTracking($uuid, auth()->id(), $data['data']);
        return response()->json(['ok' => true, 'tracking_uuid' => $tracking->uuid]);
    }

    public function content(string $scormUuid, string $path)
    {
        abort_if(Str::contains($path, ['..', '\\']), 404);
        $relative = trim($scormUuid . '/' . $path, '/');
        $disk = Storage::disk(config('scorm.disk'));
        abort_unless($disk->exists($relative), 404);
        $filePath = $disk->path($relative);
        $headers = [];
        $mimeTypes = [
            'css' => 'text/css',
            'js' => 'application/javascript',
            'json' => 'application/json',
            'svg' => 'image/svg+xml',
            'woff' => 'font/woff',
            'woff2' => 'font/woff2',
            'ttf' => 'font/ttf',
        ];
        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        if (isset($mimeTypes[$extension])) {
            $headers['Content-Type'] = $mimeTypes[$extension];
        }

        if (Str::endsWith(strtolower($path), ['.html', '.htm'])) {
            $header = file_get_contents($filePath, false, null, 0, 4096);
            if ($header !== false && Str::contains(strtolower($header), ['windows-1251', 'cp1251'])) {
                $headers['Content-Type'] = 'text/html; charset=windows-1251';
            }
        }

        return response()->file($filePath, $headers);
    }
}
