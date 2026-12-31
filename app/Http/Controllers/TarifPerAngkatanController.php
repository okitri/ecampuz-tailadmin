<?php

namespace App\Http\Controllers;

use App\Models\TarifPerAngkatan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Tarif per Angkatan ePembayaran (Pengaturan -> Tarif & Potongan ->
 * Tarif per Angkatan). Dikelola langsung di ePembayaran: tambah &
 * ubah memakai new page (10 field / 3 section — Form Complexity-Based
 * Pattern), detail mengikutinya sebagai new page. Tidak ada hapus
 * massal (tombol Hapus di samping Tambah pada sistem asal diabaikan);
 * tidak ada endpoint hapus sama sekali di controller ini.
 */
class TarifPerAngkatanController extends Controller
{
    /** Kolom yang boleh diurutkan lewat header tabel. */
    private const SORTABLE = [
        'id', 'angkatan', 'jenis_pembayaran', 'gelombang', 'program_studi',
        'jalur_masuk', 'pembayaran_awal', 'pembayaran_akhir', 'waktu_kuliah',
        'tarif', 'skema_cicilan',
    ];

    /**
     * Halaman Tarif per Angkatan hanya untuk role dengan akses modul
     * ePembayaran (administrator & admin-admisi).
     */
    private function ensureEpembayaranAccess(): void
    {
        abort_unless(Auth::user()?->hasModuleAccess('epembayaran'), 403);
    }

    public function index(): View
    {
        $this->ensureEpembayaranAccess();

        return view('pages.epembayaran.tarif-per-angkatan', ['title' => __('epembayaranTarifPerAngkatan.title')]);
    }

    /** Form tambah tarif (new page). View bersama `form.blade.php` dipakai juga oleh edit(). */
    public function create(): View
    {
        $this->ensureEpembayaranAccess();

        return view('pages.epembayaran.tarif-per-angkatan.form', [
            'title' => __('epembayaranTarifPerAngkatan.form.createTitle'),
            'tarifPerAngkatan' => null,
            'submitUrl' => route('epembayaran.tarifPerAngkatan.store'),
            'method' => 'POST',
        ]);
    }

    /** Halaman detail tarif (new page — medium mengikuti form tambahnya). */
    public function show(TarifPerAngkatan $tarifPerAngkatan): View
    {
        $this->ensureEpembayaranAccess();

        return view('pages.epembayaran.tarif-per-angkatan.show', [
            'title' => __('epembayaranTarifPerAngkatan.detailTitle'),
            'tarifPerAngkatan' => $tarifPerAngkatan,
        ]);
    }

    /** Form ubah tarif (new page). */
    public function edit(TarifPerAngkatan $tarifPerAngkatan): View
    {
        $this->ensureEpembayaranAccess();

        return view('pages.epembayaran.tarif-per-angkatan.form', [
            'title' => __('epembayaranTarifPerAngkatan.form.editTitle'),
            'tarifPerAngkatan' => $tarifPerAngkatan,
            'submitUrl' => route('epembayaran.tarifPerAngkatan.update', $tarifPerAngkatan),
            'method' => 'PUT',
        ]);
    }

    /**
     * Data tabel untuk pagination/infinite scroll: 10 data per batch.
     * Urutan default mengikuti urutan data (id naik).
     */
    public function data(Request $request): JsonResponse
    {
        $this->ensureEpembayaranAccess();

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'angkatan' => ['nullable', 'string', 'max:30'],
            'jenis_pembayaran' => ['nullable', 'string', 'max:100'],
            'sort' => ['nullable', Rule::in(self::SORTABLE)],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'page' => ['nullable', 'integer', 'min:1'],
            // Export CSV membaca seluruh data terfilter, bukan per batch.
            'per_page' => ['nullable', Rule::in(['10', 'all'])],
        ]);

        $query = TarifPerAngkatan::query();

        $search = trim((string) ($validated['q'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('angkatan', 'like', "%{$search}%")
                    ->orWhere('jenis_pembayaran', 'like', "%{$search}%")
                    ->orWhere('gelombang', 'like', "%{$search}%")
                    ->orWhere('program_studi', 'like', "%{$search}%")
                    ->orWhere('jalur_masuk', 'like', "%{$search}%");
            });
        }

        if (! empty($validated['angkatan'])) {
            $query->where('angkatan', $validated['angkatan']);
        }

        if (! empty($validated['jenis_pembayaran'])) {
            $query->where('jenis_pembayaran', $validated['jenis_pembayaran']);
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
                ->map(fn (TarifPerAngkatan $tarif, int $index) => $tarif->toRow($index + 1))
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

        $paginator = $query->paginate(TarifPerAngkatan::PER_PAGE)
            ->withQueryString();

        $offset = ($paginator->currentPage() - 1) * TarifPerAngkatan::PER_PAGE;

        return response()->json([
            'data' => $paginator->getCollection()
                ->map(fn (TarifPerAngkatan $tarif, int $index) => $tarif->toRow($offset + $index + 1))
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

    public function store(Request $request): JsonResponse
    {
        $this->ensureEpembayaranAccess();

        $tarif = TarifPerAngkatan::create($this->validateTarif($request));

        return response()->json([
            'tarif_per_angkatan' => $tarif->toRow(0),
            'message' => __('epembayaranTarifPerAngkatan.messages.created'),
        ], 201);
    }

    public function update(Request $request, TarifPerAngkatan $tarifPerAngkatan): JsonResponse
    {
        $this->ensureEpembayaranAccess();

        $tarifPerAngkatan->update($this->validateTarif($request));

        return response()->json([
            'tarif_per_angkatan' => $tarifPerAngkatan->refresh()->toRow(0),
            'message' => __('epembayaranTarifPerAngkatan.messages.updated'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTarif(Request $request): array
    {
        $validated = $request->validate([
            'angkatan' => ['required', 'string', 'max:30'],
            'jenis_pembayaran' => ['required', 'string', 'max:100'],
            'gelombang' => ['required', 'string', 'max:100'],
            'program_studi' => ['required', 'string', 'max:150'],
            'jalur_masuk' => ['required', 'string', 'max:100'],
            'pembayaran_awal' => ['required', 'date'],
            'pembayaran_akhir' => ['required', 'date', 'after_or_equal:pembayaran_awal'],
            'waktu_kuliah' => ['required', Rule::in(TarifPerAngkatan::WAKTU_KULIAH)],
            'tarif' => ['required', 'integer', 'min:0'],
            'skema_cicilan' => ['nullable', 'boolean'],
        ]);

        $validated['skema_cicilan'] = (bool) ($validated['skema_cicilan'] ?? false);

        return $validated;
    }
}
