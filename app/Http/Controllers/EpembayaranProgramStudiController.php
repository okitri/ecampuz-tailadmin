<?php

namespace App\Http\Controllers;

use App\Models\EpembayaranProgramStudi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Halaman Program Studi ePembayaran (menu Akademik -> Program Studi).
 *
 * Read-only: data program studi ditarik dari eAdmisi, sehingga controller
 * ini hanya menyediakan halaman list dan endpoint data tabel —
 * tidak ada store/update/destroy dan tidak ada mass action. Keempat
 * field (kode, nama, fakultas, status) sudah tampil penuh di tabel,
 * jadi tidak ada halaman/modal detail untuk halaman ini.
 */
class EpembayaranProgramStudiController extends Controller
{
    /** Kolom yang boleh diurutkan lewat header tabel. */
    private const SORTABLE = ['id', 'kode', 'nama', 'fakultas', 'status'];

    /**
     * Halaman Program Studi hanya untuk role dengan akses modul
     * ePembayaran (administrator & admin-admisi), sama seperti
     * dashboard ePembayaran.
     */
    private function ensureEpembayaranAccess(): void
    {
        abort_unless(Auth::user()?->hasModuleAccess('epembayaran'), 403);
    }

    public function index(): View
    {
        $this->ensureEpembayaranAccess();

        return view('pages.epembayaran.program-studi', ['title' => __('epembayaranProgramStudi.title')]);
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
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif', 'all'])],
            'fakultas' => ['nullable', 'string', 'max:150'],
            'sort' => ['nullable', Rule::in(self::SORTABLE)],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'page' => ['nullable', 'integer', 'min:1'],
            // Export CSV membaca seluruh data terfilter, bukan per batch.
            'per_page' => ['nullable', Rule::in(['10', 'all'])],
        ]);

        $query = EpembayaranProgramStudi::query();

        $search = trim((string) ($validated['q'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('fakultas', 'like', "%{$search}%");
            });
        }

        match ($validated['status'] ?? 'all') {
            'aktif' => $query->active(),
            'nonaktif' => $query->inactive(),
            default => null,
        };

        if (! empty($validated['fakultas'])) {
            $query->where('fakultas', $validated['fakultas']);
        }

        $sort = $validated['sort'] ?? null;
        $direction = $validated['direction'] ?? 'desc';

        if ($sort === null) {
            $query->orderBy('id');
        } elseif ($sort === 'status') {
            $query->orderBy('is_active', $direction)->orderBy('id');
        } else {
            $query->orderBy($sort, $direction)->orderBy('id');
        }

        if (($validated['per_page'] ?? null) === 'all') {
            $rows = $query->get()
                ->map(fn (EpembayaranProgramStudi $programStudi, int $index) => $programStudi->toRow($index + 1))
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

        $paginator = $query->paginate(EpembayaranProgramStudi::PER_PAGE)
            ->withQueryString();

        $offset = ($paginator->currentPage() - 1) * EpembayaranProgramStudi::PER_PAGE;

        return response()->json([
            'data' => $paginator->getCollection()
                ->map(fn (EpembayaranProgramStudi $programStudi, int $index) => $programStudi->toRow($offset + $index + 1))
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
