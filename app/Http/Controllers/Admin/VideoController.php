<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VideoRequest;
use App\Models\Video;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class VideoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('admin/videos/Index', [
            'videos' => Video::query()->latest('published_at')->paginate(10),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/videos/Create');
    }

    public function store(VideoRequest $request): RedirectResponse
    {
        Video::query()->create($this->payload($request));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Video berhasil ditambahkan.']);

        return to_route('admin.videos.index');
    }

    public function edit(Video $video): Response
    {
        return Inertia::render('admin/videos/Edit', [
            'video' => $video,
        ]);
    }

    public function update(VideoRequest $request, Video $video): RedirectResponse
    {
        $video->update($this->payload($request));

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Video berhasil diperbarui.']);

        return back();
    }

    public function destroy(Video $video): RedirectResponse
    {
        $video->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Video berhasil dihapus.']);

        return to_route('admin.videos.index');
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(VideoRequest $request): array
    {
        $data = $request->validated();

        return [
            ...$data,
            'youtube_id' => (string) Video::youtubeId((string) $data['youtube_url']),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }
}
