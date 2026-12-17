<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\ActivityPhoto;
use App\Support\MediaHelper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kategori = $request->string('kategori')->trim()->toString();

        $activities = Activity::withCount('photos')
            ->when($search !== '', fn ($q) => $q->where('judul', 'like', "%{$search}%"))
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Activity::select('kategori')->distinct()->orderBy('kategori')->pluck('kategori');

        return view('admin.kegiatan.index', compact('activities', 'categories', 'search', 'kategori'));
    }

    public function create(): View
    {
        return view('admin.kegiatan.form', [
            'activity' => new Activity([
                'tanggal' => now()->toDateString(),
                'is_published' => true,
            ]),
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateActivity($request);
        $data['slug'] = $this->uniqueSlug($data['judul']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('foto_utama')) {
            $data['foto_utama_path'] = MediaHelper::storeImage($request->file('foto_utama'), 'kegiatan');
        }

        unset($data['foto_utama'], $data['galeri_fotos']);
        $activity = Activity::create($data);

        $this->storeGalleryPhotos($request, $activity);

        return redirect()
            ->route('admin.kegiatan.edit', $activity)
            ->with('success', 'Kegiatan sekolah berhasil ditambahkan beserta foto dokumentasinya.');
    }

    public function edit(Activity $activity): View
    {
        $activity->load('photos');

        return view('admin.kegiatan.form', [
            'activity' => $activity,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $data = $this->validateActivity($request);

        if ($activity->judul !== $data['judul']) {
            $data['slug'] = $this->uniqueSlug($data['judul'], $activity->id);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('foto_utama')) {
            MediaHelper::deleteUploaded($activity->foto_utama_path);
            $data['foto_utama_path'] = MediaHelper::storeImage($request->file('foto_utama'), 'kegiatan');
        }

        unset($data['foto_utama'], $data['galeri_fotos']);
        $activity->update($data);

        $this->storeGalleryPhotos($request, $activity);

        return back()->with('success', 'Kegiatan sekolah berhasil diperbarui.');
    }

    public function toggle(Activity $activity): RedirectResponse
    {
        $activity->update(['is_published' => ! $activity->is_published]);

        return back()->with('success', 'Status publikasi kegiatan berhasil diubah.');
    }

    public function destroy(Activity $activity): RedirectResponse
    {
        $activity->load('photos');
        MediaHelper::deleteUploaded($activity->foto_utama_path);

        foreach ($activity->photos as $photo) {
            MediaHelper::deleteUploaded($photo->foto_path);
        }

        $activity->delete();

        return redirect()
            ->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan beserta seluruh foto dokumentasinya berhasil dihapus.');
    }

    public function updatePhoto(Request $request, ActivityPhoto $photo): RedirectResponse
    {
        $data = $request->validate([
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $photo->update($data);

        return back()->with('success', 'Keterangan foto berhasil diperbarui.');
    }

    public function destroyPhoto(ActivityPhoto $photo): RedirectResponse
    {
        MediaHelper::deleteUploaded($photo->foto_path);
        $photo->delete();

        return back()->with('success', 'Foto dokumentasi berhasil dihapus.');
    }

    private function validateActivity(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'kategori' => ['required', 'string', 'max:80'],
            'tanggal' => ['required', 'date'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'ringkasan' => ['nullable', 'string', 'max:600'],
            'deskripsi' => ['required', 'string', 'max:10000'],
            'foto_utama' => ['nullable', 'image', 'max:6144'],
            'galeri_fotos' => ['nullable', 'array', 'max:20'],
            'galeri_fotos.*' => ['image', 'max:6144'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }

    private function storeGalleryPhotos(Request $request, Activity $activity): void
    {
        if (! $request->hasFile('galeri_fotos')) {
            return;
        }

        $nextOrder = ($activity->photos()->max('urutan') ?? 0) + 1;

        foreach ($request->file('galeri_fotos') as $file) {
            $path = MediaHelper::storeImage($file, 'kegiatan/galeri');
            $activity->photos()->create([
                'foto_path' => $path,
                'urutan' => $nextOrder++,
            ]);
        }
    }

    private function uniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul) ?: 'kegiatan';
        $slug = $base;
        $counter = 2;

        while (Activity::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
