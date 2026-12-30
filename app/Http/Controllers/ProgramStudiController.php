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
    private const SORTABLE = ['id', 'kode', 'nama', 'jenjang', 'jurusan', 'status'];

    /**
     * Halaman Program Studi hanya untuk admin eAdmisi. Dicek per action agar
     * tidak bergantung pada cached controller instance milik Route.
     */
    private function ensureAdmin(): void
    {
        abort_unless(Auth::user()?->isEadmisiAdmin(), 403);
    }

    public function index(): View
    {
        $this->ensureAdmin();

        return view('pages.eadmisi.program-studi', ['title' => __('programStudi.title')]);
    }

    /**
     * Form tambah Program Studi (new page — Form Complexity-Based Pattern).
     * View bersama `form.blade.php` dipakai juga oleh edit().
     */
    public function create(): View
    {
        $this->ensureAdmin();

        return view('pages.eadmisi.program-studi.form', [
            'title' => __('programStudi.form.createTitle'),
            'programStudi' => null,
            'submitUrl' => route('program-studi.store'),
            'method' => 'POST',
        ]);
    }

    /**
     * Halaman detail Program Studi (new page — medium mengikuti form tambahnya:
     * form kompleks memakai new page, detailnya juga new page dengan layout
     * section yang sama; lihat Form Complexity-Based Pattern di design-rules.md).
     */
    public function show(ProgramStudi $programStudi): View
    {
        $this->ensureAdmin();

        return view('pages.eadmisi.program-studi.show', [
            'title' => __('programStudi.detailTitle'),
            'programStudi' => $programStudi,
        ]);
    }

    /** Form ubah Program Studi (new page). */
    public function edit(ProgramStudi $programStudi): View
    {
        $this->ensureAdmin();

        return view('pages.eadmisi.program-studi.form', [
            'title' => __('programStudi.form.editTitle'),
            'programStudi' => $programStudi,
            'submitUrl' => route('program-studi.update', $programStudi),
            'method' => 'PUT',
        ]);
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
                    ->orWhere('jurusan', 'like', "%{$search}%")
                    ->orWhere('label_nim', 'like', "%{$search}%");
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
                'regex:/^[A-Za-z0-9]+$/',
                Rule::unique('program_studis', 'kode')->ignore($programStudi?->getKey()),
            ],
            'label_nim' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9]+$/'],
            'label_no_pendaftaran' => ['nullable', 'string', 'max:20', 'regex:/^[A-Za-z0-9]+$/'],
            'nama' => ['required', 'string', 'max:150'],
            'jurusan' => ['required', 'string', 'max:150'],
            'jenjang' => ['required', Rule::in(ProgramStudi::JENJANGS)],
            'program' => ['required', Rule::in(ProgramStudi::PROGRAMS)],
            'kelompok' => ['required', Rule::in(ProgramStudi::KELOMPOKS)],
            'passing_grade' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $passingGrade = isset($validated['passing_grade']) ? (int) $validated['passing_grade'] : null;

        return [
            'kode' => strtoupper(trim($validated['kode'])),
            'label_nim' => strtoupper(trim($validated['label_nim'])),
            'label_no_pendaftaran' => ! empty($validated['label_no_pendaftaran'] ?? null)
                ? strtoupper(trim($validated['label_no_pendaftaran']))
                : null,
            'nama' => trim($validated['nama']),
            'jurusan' => trim($validated['jurusan']),
            'jenjang' => $validated['jenjang'],
            'program' => $validated['program'],
            'kelompok' => $validated['kelompok'],
            // Kosong/0 berarti fallback ke passing grade jalur.
            'passing_grade' => $passingGrade ?: null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
        ];
    }
}
