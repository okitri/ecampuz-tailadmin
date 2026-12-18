<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProgramStudiController extends Controller
{
    /** Kolom yang boleh diurutkan lewat header tabel. */
    private const SORTABLE = ['id', 'kode', 'nama', 'jenjang', 'fakultas', 'status'];

    /**
     * Halaman Program Studi hanya untuk admin eAdmisi. Dicek per action agar
     * tidak bergantung pada cached controller instance milik Route.
     */
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->role === 'admin', 403);
    }

    public function index(): View
    {
        $this->ensureAdmin();

        return view('pages.eadmisi.program-studi', ['title' => __('programStudi.title')]);
    }

    /**
     * Data tabel untuk infinite scroll: 10 data per batch (halaman).
     * Urutan default: kode program studi menaik.
     */
    public function data(Request $request): JsonResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'jenjang' => ['nullable', Rule::in([...ProgramStudi::JENJANGS, 'all'])],
            'status' => ['nullable', Rule::in(['aktif', 'nonaktif', 'all'])],
            'sort' => ['nullable', Rule::in(self::SORTABLE)],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'page' => ['nullable', 'integer', 'min:1'],
            // Export CSV membaca seluruh data terfilter, bukan per batch.
            'per_page' => ['nullable', Rule::in(['10', 'all'])],
        ]);

        $query = ProgramStudi::query();

        $search = trim((string) ($validated['q'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('kode', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('jenjang', 'like', "%{$search}%")
                    ->orWhere('fakultas', 'like', "%{$search}%");
            });
        }

        if (($validated['jenjang'] ?? 'all') !== 'all') {
            $query->where('jenjang', $validated['jenjang']);
        }

        match ($validated['status'] ?? 'all') {
            'aktif' => $query->active(),
            'nonaktif' => $query->inactive(),
            default => null,
        };

        $sort = $validated['sort'] ?? null;
        $direction = $validated['direction'] ?? 'desc';

        if ($sort === null) {
            $query->orderBy('kode')->orderBy('id');
        } elseif ($sort === 'status') {
            $query->orderBy('is_active', $direction)->orderBy('kode');
        } else {
            $query->orderBy($sort, $direction)->orderBy('id');
        }

        if (($validated['per_page'] ?? null) === 'all') {
            $rows = $query->get()
                ->map(fn (ProgramStudi $programStudi, int $index) => $programStudi->toRow($index + 1))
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

        $paginator = $query->paginate(ProgramStudi::PER_PAGE)
            ->withQueryString();

        $offset = ($paginator->currentPage() - 1) * ProgramStudi::PER_PAGE;

        return response()->json([
            'data' => $paginator->getCollection()
                ->map(fn (ProgramStudi $programStudi, int $index) => $programStudi->toRow($offset + $index + 1))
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

        $validated = $this->validateProgramStudi($request);

        $programStudi = ProgramStudi::create($validated);

        return response()->json([
            'program_studi' => $programStudi->toRow(0),
            'message' => __('programStudi.messages.created'),
        ], 201);
    }

    public function update(Request $request, ProgramStudi $programStudi): JsonResponse
    {
        $this->ensureAdmin();

        $validated = $this->validateProgramStudi($request, $programStudi);

        $programStudi->update($validated);

        return response()->json([
            'program_studi' => $programStudi->refresh()->toRow(0),
            'message' => __('programStudi.messages.updated'),
        ]);
    }

    public function destroy(ProgramStudi $programStudi): JsonResponse
    {
        $this->ensureAdmin();

        $programStudi->delete();

        return response()->json([
            'message' => __('programStudi.messages.deleted'),
        ]);
    }

    /**
     * Mass action: hapus beberapa program studi sekaligus.
     */
    public function massDestroy(Request $request): JsonResponse
    {
        $this->ensureAdmin();

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct', 'exists:program_studis,id'],
        ]);

        $deleted = DB::transaction(fn () => ProgramStudi::query()
            ->whereIn('id', $validated['ids'])
            ->delete());

        return response()->json([
            'deleted_count' => $deleted,
            'message' => __('programStudi.messages.massDeleted', ['count' => $deleted]),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProgramStudi(Request $request, ?ProgramStudi $programStudi = null): array
    {
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('program_studis', 'kode')->ignore($programStudi?->getKey()),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'jenjang' => ['required', Rule::in(ProgramStudi::JENJANGS)],
            'fakultas' => ['required', 'string', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        return [
            'kode' => strtoupper(trim($validated['kode'])),
            'nama' => trim($validated['nama']),
            'jenjang' => $validated['jenjang'],
            'fakultas' => trim($validated['fakultas']),
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ];
    }
}
