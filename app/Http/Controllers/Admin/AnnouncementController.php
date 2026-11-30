<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Http\Requests\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /** @var list<string> */
    private const CATEGORIES = ['CKG', 'POSYANDU', 'VAKSINASI', 'DARURAT', 'JADWAL', 'EDUKASI', 'UMUM'];

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = $request->query('kategori');

        $announcements = Announcement::query()
            ->when($search !== '', fn ($query) => $query->where('judul', 'like', "%{$search}%"))
            ->when(! empty($kategori), fn ($query) => $query->where('kategori', $kategori))
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        $categories = self::CATEGORIES;

        return view('admin.pengumuman.index', compact('announcements', 'categories', 'search', 'kategori'));
    }

    public function create(): View
    {
        $categories = self::CATEGORIES;

        return view('admin.pengumuman.create', compact('categories'));
    }

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['judul']);
        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['penulis'] = trim((string) ($data['penulis'] ?? '')) ?: (Auth::user()?->name ?? 'Tim Promkes Puskesmas Cimanggung');
        $data['published_at'] = now();

        Announcement::create($data);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function edit(Announcement $pengumuman): View
    {
        $categories = self::CATEGORIES;

        return view('admin.pengumuman.edit', [
            'announcement' => $pengumuman,
            'categories' => $categories,
        ]);
    }

    public function update(UpdateAnnouncementRequest $request, Announcement $pengumuman): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['judul'], $pengumuman->id);
        $data['is_pinned'] = $request->boolean('is_pinned');
        $data['penulis'] = trim((string) ($data['penulis'] ?? '')) ?: $pengumuman->penulis;

        $pengumuman->update($data);

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function togglePin(Announcement $pengumuman): RedirectResponse
    {
        $pengumuman->update(['is_pinned' => ! $pengumuman->is_pinned]);

        return back()->with('success', 'Status sematan pengumuman diperbarui.');
    }

    public function destroy(Announcement $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return redirect()
            ->route('admin.pengumuman.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function generateUniqueSlug(string $judul, ?int $ignoreId = null): string
    {
        $base = Str::slug($judul);
        $slug = $base;
        $counter = 1;

        while (
            Announcement::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }
}
