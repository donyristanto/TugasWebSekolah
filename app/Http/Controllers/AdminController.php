<?php

namespace App\Http\Controllers;

use App\Models\BukuTamu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function create(): View
    {
        return view('User.form', [
            'recipientOptions' => $this->recipientOptions(),
        ]);
    }

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $entries = BukuTamu::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama', 'like', "%{$search}%")
                        ->orWhere('status_pengunjung', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%")
                        ->orWhere('pihak_yg_dituju', 'like', "%{$search}%")
                        ->orWhere('tujuan', 'like', "%{$search}%")
                        ->orWhere('keterangan', 'like', "%{$search}%");
                });
            })
            ->latest('waktu_kunjungan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.buku-tamu', compact('entries', 'search'));
    }

    public function createAdmin(): View
    {
        return view('admin.form-buku-tamu', [
            'entry' => new BukuTamu(),
            'recipientOptions' => $this->recipientOptions(),
        ]);
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $data = $this->normalizeRecipient($this->validatedEntry($request));
        BukuTamu::create($data + ['waktu_kunjungan' => now()]);

        return redirect()
            ->route('admin.guestbook.index')
            ->with('success', 'Data tamu berhasil ditambahkan.');
    }

    public function editAdmin(BukuTamu $entry): View
    {
        return view('admin.form-buku-tamu', [
            'entry' => $entry,
            'recipientOptions' => $this->recipientOptions(),
        ]);
    }

    public function updateAdmin(Request $request, BukuTamu $entry): RedirectResponse
    {
        $entry->update($this->normalizeRecipient($this->validatedEntry($request)));

        return redirect()
            ->route('admin.guestbook.index')
            ->with('success', 'Data tamu berhasil diperbarui.');
    }

    public function destroyAdmin(BukuTamu $entry): RedirectResponse
    {
        $entry->delete();

        return redirect()
            ->route('admin.guestbook.index')
            ->with('success', 'Data tamu berhasil dihapus.');
    }

    public function storePublic(Request $request): RedirectResponse
    {
        BukuTamu::create($this->normalizeRecipient($this->validatedEntry($request)) + ['waktu_kunjungan' => now()]);

        return redirect()
            ->route('home')
            ->with('success', 'Data kunjungan berhasil dikirim. Terima kasih telah mengisi buku tamu.');
    }

    public function dashboard(): View
    {
        $today = now()->startOfDay();
        $lastSevenDays = BukuTamu::query()
            ->whereBetween('waktu_kunjungan', [$today->copy()->subDays(6), now()])
            ->selectRaw('DATE(waktu_kunjungan) as visit_date, COUNT(*) as total')
            ->groupBy('visit_date')
            ->pluck('total', 'visit_date');

        $chartLabels = [];
        $chartValues = [];

        for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
            $date = $today->copy()->subDays($daysAgo);
            $chartLabels[] = $date->translatedFormat('D');
            $chartValues[] = (int) ($lastSevenDays[$date->toDateString()] ?? 0);
        }

        $recipientCounts = BukuTamu::query()
            ->select('pihak_yg_dituju')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('pihak_yg_dituju')
            ->orderBy('pihak_yg_dituju')
            ->pluck('total', 'pihak_yg_dituju');

        return view('admin.dashboard', [
            'totalEntries' => BukuTamu::count(),
            'todayEntries' => BukuTamu::query()->whereDate('waktu_kunjungan', $today)->count(),
            'monthEntries' => BukuTamu::query()
                ->whereBetween('waktu_kunjungan', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
            'chartLabels' => $chartLabels,
            'chartValues' => $chartValues,
            'recipientChartLabels' => $recipientCounts->keys()->values(),
            'recipientChartValues' => $recipientCounts->values()->map(fn ($total) => (int) $total),
        ]);
    }

    private function validatedEntry(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'status_pengunjung' => ['required', 'string', 'max:80'],
            'alamat' => ['required', 'string', 'max:1000'],
            'pihak_yg_dituju' => ['required', 'string', Rule::in(array_keys($this->recipientOptions()))],
            'pihak_yg_lainnya' => ['required_if:pihak_yg_dituju,__other__', 'nullable', 'string', 'max:120'],
            'tujuan' => ['required', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    private function normalizeRecipient(array $data): array
    {
        if ($data['pihak_yg_dituju'] === '__other__') {
            $data['pihak_yg_dituju'] = trim($data['pihak_yg_lainnya']);
        }

        unset($data['pihak_yg_lainnya']);

        return $data;
    }

    private function recipientOptions(): array
    {
        $commonRecipients = [
            'Kepala Sekolah' => 'Kepala Sekolah',
            'Wakil Kepala Sekolah' => 'Wakil Kepala Sekolah',
            'Guru' => 'Guru',
            'Tata Usaha' => 'Tata Usaha',
            'Bimbingan Konseling (BK)' => 'Bimbingan Konseling (BK)',
        ];

        $savedRecipients = BukuTamu::query()
            ->whereNotNull('pihak_yg_dituju')
            ->where('pihak_yg_dituju', '<>', '')
            ->orderBy('pihak_yg_dituju')
            ->pluck('pihak_yg_dituju')
            ->reject(function (string $host) {
                $host = strtolower(trim($host));

                foreach (['firiyal', 'pak haryono', 'bu haji nur'] as $excludedName) {
                    if (str_contains($host, $excludedName)) {
                        return true;
                    }
                }

                return false;
            })
            ->mapWithKeys(fn (string $host) => [$host => $host])
            ->all();

        return $commonRecipients + $savedRecipients + ['__other__' => 'Lainnya'];
    }
}
