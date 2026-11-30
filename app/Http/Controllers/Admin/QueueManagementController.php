<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use App\Models\QueueTicket;
use App\Services\OperationalStatusService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class QueueManagementController extends Controller
{
    public function __construct(
        private OperationalStatusService $statusService
    ) {}

    public function index(Request $request): View
    {
        $tanggal = $request->query('tanggal', now('Asia/Jakarta')->toDateString());
        $poliId = $request->query('poli_id');
        $statusFilter = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $queues = QueueTicket::query()
            ->with('poli')
            ->when(! empty($tanggal), fn ($query) => $query->whereDate('tanggal_kunjungan', $tanggal))
            ->when(! empty($poliId), fn ($query) => $query->where('poli_id', (int) $poliId))
            ->when(! empty($statusFilter), fn ($query) => $query->where('status', $statusFilter))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('nomor_antrean', 'like', "%{$search}%")
                        ->orWhere('nama_pasien', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at')
            ->paginate(15)
            ->withQueryString();

        $polis = Poli::query()->orderBy('nama')->get();

        return view('admin.antrean.index', compact('queues', 'polis', 'tanggal', 'poliId', 'statusFilter', 'search'));
    }

    public function updateStatus(Request $request, QueueTicket $queueTicket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:MENUNGGU,DIPANGGIL,SELESAI,BATAL'],
        ]);

        $payload = ['status' => $validated['status']];

        if ($validated['status'] === 'DIPANGGIL') {
            $payload['called_at'] = now();
        } elseif ($validated['status'] === 'SELESAI') {
            $payload['called_at'] = $queueTicket->called_at ?? now();
            $payload['completed_at'] = now();
        }

        $queueTicket->update($payload);

        return back()->with('success', "Status antrean {$queueTicket->nomor_antrean} diperbarui menjadi {$validated['status']}.");
    }

    public function destroy(QueueTicket $queueTicket): RedirectResponse
    {
        $nomor = $queueTicket->nomor_antrean;
        $queueTicket->delete();

        return back()->with('success', "Data antrean {$nomor} berhasil dihapus.");
    }

    public function exportPdf(Request $request): Response
    {
        $tanggal = $request->query('tanggal', now('Asia/Jakarta')->toDateString());
        $setting = $this->statusService->getStatus()['setting'];

        $queues = QueueTicket::query()
            ->with('poli')
            ->when(! empty($tanggal), fn ($query) => $query->whereDate('tanggal_kunjungan', $tanggal))
            ->orderBy('poli_id')
            ->orderBy('created_at')
            ->get();

        $pdf = Pdf::loadView('admin.antrean.pdf', [
            'queues' => $queues,
            'tanggal' => $tanggal,
            'setting' => $setting,
        ])->setPaper('a4', 'landscape');

        return $pdf->download('rekap-antrean-'.$tanggal.'.pdf');
    }
}
