<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Halaman Mahasiswa ePembayaran (menu Akademik -> Mahasiswa).
 *
 * Read-only: data mahasiswa ditarik dari eAdmisi, sehingga controller
 * ini hanya menyediakan halaman list dan endpoint data tabel —
 * tidak ada store/update/destroy dan tidak ada mass action.
 */
class MahasiswaController extends Controller
{
    /** Kolom yang boleh diurutkan lewat header tabel. */
    private const SORTABLE = [
        'id', 'nim', 'no_tes', 'no_pendaftaran', 'nama', 'status',
        'periode', 'program_studi', 'gelombang', 'waktu_kuliah', 'ukt',
    ];

    /**
     * Halaman Mahasiswa hanya untuk role dengan akses modul ePembayaran
     * (administrator & admin-admisi), sama seperti dashboard ePembayaran.
     */
    private function ensureEpembayaranAccess(): void
    {
        abort_unless(Auth::user()?->hasModuleAccess('epembayaran'), 403);
    }

    public function index(): View
    {
        $this->ensureEpembayaranAccess();

        return view('pages.epembayaran.mahasiswa', ['title' => __('epembayaranMahasiswa.title')]);
    }

    /**
     * Halaman detail mahasiswa (new page). Medium detail mengikuti jumlah
     * fieldnya yang > 6 dan terbagi beberapa section logis (Form
     * Complexity-Based Pattern, design-rules.md §4) — sama seperti detail
     * Program Studi. Read-only: tidak ada tombol Ubah karena data berasal
     * dari eAdmisi.
     */
    public function show(Mahasiswa $mahasiswa): View
    {
        $this->ensureEpembayaranAccess();

        return view('pages.epembayaran.mahasiswa.show', [
            'title' => __('epembayaranMahasiswa.detailTitle'),
            'mahasiswa' => $mahasiswa,
        ]);
    }

    /**
     * Data tabel untuk pagination/infinite scroll: 10 data per batch.
     * Urutan default mengikuti urutan data tarikan dari eAdmisi (id naik).
     */
    public function data(Request $request): JsonResponse
    {
        $this->ensureEpembayaranAccess();

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in([...Mahasiswa::STATUSES, 'all'])],
            'periode' => ['nullable', 'string', 'max:30'],
            'sort' => ['nullable', Rule::in(self::SORTABLE)],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'page' => ['nullable', 'integer', 'min:1'],
            // Export CSV membaca seluruh data terfilter, bukan per batch.
            'per_page' => ['nullable', Rule::in(['10', 'all'])],
        ]);

        $query = Mahasiswa::query();

        $search = trim((string) ($validated['q'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('nim', 'like', "%{$search}%")
                    ->orWhere('no_tes', 'like', "%{$search}%")
                    ->orWhere('no_pendaftaran', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('program_studi', 'like', "%{$search}%");
            });
        }

        match ($validated['status'] ?? 'all') {
            'aktif' => $query->active(),
            'calon' => $query->calon(),
            default => null,
        };

        if (! empty($validated['periode'])) {
            $query->where('periode', $validated['periode']);
        }

        $sort = $validated['sort'] ?? null;
        $direction = $validated['direction'] ?? 'desc';

        if ($sort === null) {
            $query->orderBy('id');
        } else {
            $query->orderBy($sort, $direction)->orderBy('id');
        }

        if (($validated['per_page'] ?? null) === 'all') {
            $rows = $query->get()
                ->map(fn (Mahasiswa $mahasiswa, int $index) => $mahasiswa->toRow($index + 1))
                ->all();

            return response()->json([
                'data' => $rows,
                'meta' => [
                    'total' => count($rows),
                    'per_page' => count($rows),
                    'current_page' => 1,
                    'last_page' => 1,
                    'has_more' => false,
                ],
            ]);
        }

        $paginator = $query->paginate(Mahasiswa::PER_PAGE)
            ->withQueryString();

        $offset = ($paginator->currentPage() - 1) * Mahasiswa::PER_PAGE;

        return response()->json([
            'data' => $paginator->getCollection()
                ->map(fn (Mahasiswa $mahasiswa, int $index) => $mahasiswa->toRow($offset + $index + 1))
                ->all(),
            'meta' => [
                'total' => $paginator->total(),
                'per_page' => $paginator->perPage(),
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'has_more' => $paginator->currentPage() < $paginator->lastPage(),
            ],
        ]);
    }
}
