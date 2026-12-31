<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

/** CRUD banner pada dashboard ibu bapa. */
class BannerController extends Controller
{
    public function index(Request $request): Response
    {
        $cari = trim((string) $request->query('cari', ''));

        $senarai = Banner::query()
            ->when($cari !== '', fn ($q) => $q->where('tajuk', 'like', "%{$cari}%"))
            ->orderBy('susunan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString()
            ->through(fn (Banner $b) => [
                ...$b->only(['id', 'label', 'tajuk', 'teks', 'pautan', 'susunan']),
                'aktif' => $b->aktif ? '1' : '0',
                'gambar' => $b->urlGambar(),
            ]);

        return Inertia::render('Banner/Index', [
            'senarai' => $senarai,
            'tapis' => ['cari' => $cari],
            'jumlah' => ['semua' => Banner::count(), 'aktif' => Banner::where('aktif', true)->count()],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Banner::create($this->sahkan($request));

        return back()->with('success', 'Banner ditambah.');
    }

    public function update(Request $request, Banner $banner): RedirectResponse
    {
        $data = $this->sahkan($request, $banner);

        if (isset($data['gambar'])) {
            $this->padamGambar($banner);
        }

        $banner->update($data);

        return back()->with('success', 'Banner dikemas kini.');
    }

    public function destroy(Banner $banner): RedirectResponse
    {
        $this->padamGambar($banner);
        $banner->delete();

        return back()->with('success', 'Banner dipadam.');
    }

    private function sahkan(Request $request, ?Banner $banner = null): array
    {
        $data = $request->validate([
            'label' => ['nullable', 'string', 'max:40'],
            // Tajuk boleh kosong jika tulisan sudah ada dalam gambar
            'tajuk' => [$banner?->gambar ? 'nullable' : 'required_without:gambar', 'nullable', 'string', 'max:80'],
            'teks' => ['nullable', 'string', 'max:120'],
            // Halaman dalam sistem (/user/bayaran) atau laman luar (https://...)
            'pautan' => ['nullable', 'string', 'max:255', 'regex:~^(/(?!/)|https?://)~'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'aktif' => ['required', 'boolean'],
            'susunan' => ['required', 'integer', 'min:1', 'max:999'],
        ], ['pautan.regex' => 'Pautan mesti bermula dengan / atau https://', 'tajuk.required_without' => 'Isi tajuk atau pilih gambar.']);

        // Tiada gambar baru = kekalkan gambar lama
        unset($data['gambar']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('banner', 'public');
        }

        return $data;
    }

    private function padamGambar(Banner $banner): void
    {
        if ($banner->gambar) {
            Storage::disk('public')->delete($banner->gambar);
        }
    }
}
