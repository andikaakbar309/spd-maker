<?php

namespace App\Http\Controllers;

use App\Models\Spd;
use App\Models\SpdPengajuanItem;
use App\Models\User;
use App\Services\SpdExcelExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class SpdController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $q = Spd::query()->with(['user', 'creator'])->latest();

        if ($user->role === User::ROLE_ENGINEER) {
            $q->where('user_id', $user->id);
        }

        $spds = $q->paginate(15);

        return view('spds.index', compact('spds'));
    }

    public function create()
    {
        Gate::authorize('manage-spd');

        $users = User::query()
            ->whereIn('role', [User::ROLE_ENGINEER, User::ROLE_CHIEF_ENGINEER])
            ->orderBy('role')
            ->orderBy('name')
            ->get(['id','name','email','role']);

        $items = config('spd.items');

         $roleLabels = [
            User::ROLE_ENGINEER => 'Engineer',
            User::ROLE_ADMIN => 'Admin',
            User::ROLE_CHIEF_ENGINEER => 'Chief Engineer',
        ];

        return view('spds.create', compact('users', 'items'));
    }

    public function store(Request $request)
    {
        Gate::authorize('manage-spd');

        $items = array_keys(config('spd.items'));

        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['required', 'string', 'max:255'],
            'tanggal_text' => ['required', 'string', 'max:255'],
            'tujuan' => ['required', 'string', 'max:255'],

            'amount' => ['required', 'array'],
            'amount.*' => ['nullable', 'numeric', 'min:0'],
        ]);

        $spd = DB::transaction(function () use ($request, $validated, $items) {
            $spd = Spd::create([
                'user_id' => $validated['user_id'],
                'nama' => $validated['nama'],
                'jabatan' => $validated['jabatan'],
                'tanggal_text' => $validated['tanggal_text'],
                'tujuan' => $validated['tujuan'],
                'created_by' => $request->user()->id,
            ]);

            foreach ($items as $kode) {
                $amount = (int) ($validated['amount'][$kode] ?? 0);

                SpdPengajuanItem::create([
                    'spd_id' => $spd->id,
                    'kode_item' => $kode,
                    'amount' => $amount,
                ]);
            }
            return $spd;
        });
        return redirect()->route('spds.show', $spd)->with('status', 'SPD berhasil dibuat.');
    }

    public function show(Spd $spd)
    {
        Gate::authorize('view-spd', $spd);

        $spd->load(['user', 'creator', 'items']);
        $items = config('spd.items');

        return view('spds.show', compact('spd', 'items'));
    }

    public function export(Request $request, Spd $spd, SpdExcelExporter $exporter)
    {
        Gate::authorize('view-spd', $spd);

        $path = $exporter->export($spd);

        return response()->download($path, basename($path));
    }
}
