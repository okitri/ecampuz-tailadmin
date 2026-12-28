<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PeriodeController extends Controller
{
    /** Kolom yang boleh diurutkan lewat header tabel. */
    private const SORTABLE = ['id', 'tahun_akademik', 'semester', 'status'];

    /**
     * Halaman Periode hanya untuk admin eAdmisi. Dicek per action (bukan di
     * constructor) karena instance controller di-cache pada objek Route
     * selama satu proses, sehingga constructor hanya jalan sekali.
     */
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->isEadmisiAdmin(), 403);
    }

    public function index(): View
    {
        $this->ensureAdmin();

        return view('pages.eadmisi.periode', ['title' => __('periode.title')]);
    }

    /**
     * Data tabel untuk infinite scroll: 10 data per batch (halaman).
     * Urutan default mengikuti desain: tahun akademik terbaru, periode aktif
     * lebih dulu pada tahun yang sama, lalu semester.
     */
    public function data(Request $request): JsonResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'semester' => ['nullable', Rule::in([...Periode::SEMESTERS, 'all'])],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif', 'all'])],
            'sort' => ['nullable', Rule::in(self::SORTABLE)],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'page' => ['nullable', 'integer', 'min:1'],
            // Export CSV membaca seluruh data terfilter, bukan per batch.
            'per_page' => ['nullable', Rule::in(['10', 'all'])],
        ]);

        $query = Periode::query();

        $search = trim((string) ($validated['q'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('tahun_akademik', 'like', "%{$search}%")
                    ->orWhere('semester', 'like', "%{$search}%");
            });
        }

        if (($validated['semester'] ?? 'all') !== 'all') {
            $query->where('semester', $validated['semester']);
        }

        match ($validated['status'] ?? 'all') {
            'aktif' => $query->active(),
            'nonaktif' => $query->inactive(),
            default => null,
        };

        $sort = $validated['sort'] ?? null;
        $direction = $validated['direction'] ?? 'desc';

        if ($sort === null) {
            // Urutan default desain: tahun terbaru, periode aktif lebih dulu
            // pada tahun yang sama, lalu semester.
            $query->orderByDesc('tahun_akademik')
                ->orderByDesc('is_active')
                ->orderBy('semester')
                ->orderBy('id');
        } elseif ($sort === 'status') {
            $query->orderBy('is_active', $direction)->orderBy('id');
        } else {
            $query->orderBy($sort, $direction)->orderBy('id');
        }

        if (($validated['per_page'] ?? null) === 'all') {
            $rows = $query->get()
                ->map(fn (Periode $periode, int $index) => $periode->toRow($index + 1))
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

        $paginator = $query->paginate(Periode::PER_PAGE)
            ->withQueryString();

        $offset = ($paginator->currentPage() - 1) * Periode::PER_PAGE;

        return response()->json([
            'data' => $paginator->getCollection()
                ->map(fn (Periode $periode, int $index) => $periode->toRow($offset + $index + 1))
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
        $this->ensureAdmin();

        $validated = $this->validatePeriode($request);

        $periode = DB::transaction(function () use ($validated) {
            $periode = Periode::create($validated);

            if ($periode->is_active) {
                $periode->deactivateOthers();
            }

            return $periode;
        });

        return response()->json([
            'periode' => $periode->toRow(0),
            'message' => __('periode.messages.created'),
        ], 201);
    }

    public function update(Request $request, Periode $periode): JsonResponse
    {
        $this->ensureAdmin();

        $validated = $this->validatePeriode($request, $periode);

        DB::transaction(function () use ($periode, $validated) {
            $periode->update($validated);

            if ($periode->is_active) {
                $periode->deactivateOthers();
            }
        });

        return response()->json([
            'periode' => $periode->refresh()->toRow(0),
            'message' => __('periode.messages.updated'),
        ]);
    }

    public function activate(Periode $periode): JsonResponse
    {
        $this->ensureAdmin();

        $periode->activate();

        return response()->json([
            'periode' => $periode->refresh()->toRow(0),
            'message' => __('periode.messages.activated'),
        ]);
    }

    public function destroy(Periode $periode): JsonResponse
    {
        $this->ensureAdmin();

        if ($periode->is_active) {
            return response()->json([
                'message' => __('periode.messages.deleteActiveError'),
            ], 422);
        }

        $periode->delete();

        return response()->json([
            'message' => __('periode.messages.deleted'),
        ]);
    }

    /**
     * Mass action: hapus beberapa periode sekaligus.
     * Periode aktif tidak pernah ikut terhapus (dilewati), sama seperti hapus satuan.
     */
    public function massDestroy(Request $request): JsonResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', 'exists:periodes,id'],
        ]);

        $periodes = Periode::query()->whereIn('id', $validated['ids'])->get();
        $deletables = $periodes->reject->is_active;
        $skipped = $periodes->filter->is_active;

        if ($deletables->isEmpty()) {
            return response()->json([
                'message' => __('periode.messages.massDeleteActiveOnly'),
            ], 422);
        }

        DB::transaction(fn () => Periode::query()
            ->whereIn('id', $deletables->pluck('id'))
            ->delete());

        $message = __('periode.messages.massDeleted', ['count' => $deletables->count()]);

        if ($skipped->isNotEmpty()) {
            $message .= ' '.__('periode.messages.massDeletedSkipped', ['count' => $skipped->count()]);
        }

        return response()->json([
            'deleted_count' => $deletables->count(),
            'skipped_count' => $skipped->count(),
            'message' => $message,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePeriode(Request $request, ?Periode $periode = null): array
    {
        $validated = $request->validate([
            'tahun_akademik' => [
                'required',
                'string',
                'regex:/^\d{4}\/\d{4}$/',
                function (string $attribute, mixed $value, \Closure $fail) {
                    [$start, $end] = explode('/', (string) $value);
                    if ((int) $end !== (int) $start + 1) {
                        $fail(__('periode.validation.academicYearSequence'));
                    }
                },
                Rule::unique('periodes', 'tahun_akademik')
                    ->where(fn ($query) => $query->where('semester', $request->input('semester')))
                    ->ignore($periode?->getKey()),
            ],
            'semester' => ['required', Rule::in(Periode::SEMESTERS)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'tahun_akademik' => $validated['tahun_akademik'],
            'semester' => $validated['semester'],
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ];
    }
}
