<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQueueTicketRequest;
use App\Models\Poli;
use App\Models\QueueTicket;
use App\Services\OperationalStatusService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class QueueController extends Controller
{
    public function __construct(
        private OperationalStatusService $statusService
    ) {}

    public function index(Request $request): View
    {
        $status = $this->statusService->getStatus();
        $today = now('Asia/Jakarta')->toDateString();

        $polis = Poli::query()
            ->aktif()
            ->withCount(['queueTickets as antrean_hari_ini' => function ($query) use ($today): void {
                $query->whereDate('tanggal_kunjungan', $today)
                    ->where('status', '!=', 'BATAL');
            }])
            ->orderBy('id')
            ->get();

        $cek = trim((string) $request->query('cek', ''));
        $searchResults = collect();

        if ($cek !== '') {
            $searchResults = QueueTicket::query()
                ->with('poli')
                ->where(function ($query) use ($cek): void {
                    $query->where('nik', $cek)
                        ->orWhere('nomor_antrean', 'like', "%{$cek}%")
                        ->orWhere('nama_pasien', 'like', "%{$cek}%");
                })
                ->latest()
                ->limit(10)
                ->get();
        }

        return view('public.antrean', compact('status', 'polis', 'cek', 'searchResults', 'today'));
    }

    public function store(StoreQueueTicketRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $ticket = DB::transaction(function () use ($validated): QueueTicket {
            /** @var Poli $poli */
            $poli = Poli::query()->lockForUpdate()->findOrFail($validated['poli_id']);

            if (! $poli->is_active) {
                throw ValidationException::withMessages([
                    'poli_id' => 'Poli yang dipilih sedang tidak aktif.',
                ]);
            }

            $existingCount = QueueTicket::query()
                ->where('poli_id', $poli->id)
                ->whereDate('tanggal_kunjungan', $validated['tanggal_kunjungan'])
                ->where('status', '!=', 'BATAL')
                ->count();

            if ($existingCount >= $poli->kuota_per_hari) {
                throw ValidationException::withMessages([
                    'poli_id' => "Maaf, kuota {$poli->nama} pada tanggal tersebut sudah penuh ({$poli->kuota_per_hari} pasien).",
                ]);
            }

            $sequence = $existingCount + 1;
            $nomorAntrean = $poli->kode.'-'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);

            while (
                QueueTicket::query()
                    ->where('nomor_antrean', $nomorAntrean)
                    ->whereDate('tanggal_kunjungan', $validated['tanggal_kunjungan'])
                    ->exists()
            ) {
                $sequence++;
                $nomorAntrean = $poli->kode.'-'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
            }

            return QueueTicket::create([
                'nomor_antrean' => $nomorAntrean,
                'nik' => $validated['nik'],
                'nama_pasien' => $validated['nama_pasien'],
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'no_hp' => $validated['no_hp'],
                'alamat' => $validated['alamat'] ?? null,
                'poli_id' => $poli->id,
                'user_id' => Auth::id(),
                'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
                'jenis_pasien' => $validated['jenis_pasien'],
                'no_bpjs' => $validated['jenis_pasien'] === 'BPJS' ? ($validated['no_bpjs'] ?? null) : null,
                'keluhan' => $validated['keluhan'] ?? null,
                'status' => 'MENUNGGU',
            ]);
        });

        return redirect()
            ->route('antrean.tiket', $ticket)
            ->with('success', 'Nomor antrean '.$ticket->nomor_antrean.' berhasil dibuat!');
    }

    public function tiket(QueueTicket $queueTicket): View
    {
        $status = $this->statusService->getStatus();
        $queueTicket->load('poli');

        $aheadCount = QueueTicket::query()
            ->where('poli_id', $queueTicket->poli_id)
            ->whereDate('tanggal_kunjungan', $queueTicket->tanggal_kunjungan)
            ->whereIn('status', ['MENUNGGU', 'DIPANGGIL'])
            ->where('id', '<', $queueTicket->id)
            ->count();

        return view('public.tiket', compact('status', 'queueTicket', 'aheadCount'));
    }

    public function pdf(QueueTicket $queueTicket): Response
    {
        $queueTicket->load('poli');
        $setting = $this->statusService->getStatus()['setting'];

        $pdf = Pdf::loadView('public.tiket-pdf', compact('queueTicket', 'setting'))
            ->setPaper('a5', 'portrait');

        return $pdf->download('tiket-antrean-'.$queueTicket->nomor_antrean.'.pdf');
    }
}
