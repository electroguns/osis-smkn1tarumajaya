<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\PendaftarOsis;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Carbon\Carbon;

class OsisController extends Controller
{
    public function index(Request $request)
    {
        if (!in_array(Auth::user()->role, [
            'ketua',
            'wakil',
            'sekretaris',
            'bendahara',
            'ketua_divisi_humas',
            'anggota_divisi_humas'
        ])) {
            abort(403, 'Anda tidak memiliki akses untuk melihat halaman ini.');
        }

        $query = PendaftarOsis::where('status', 'approved');

        // 1. Filter Pencarian Teks (Nama)
        if ($request->filled('q')) {
            $query->where('nama', 'like', '%' . $request->q . '%');
        }

        // 2. Filter Berdasarkan Dropdown Dinamis
        $filterType = $request->input('filter_type');
        $filter = '';
        $value = '';

        if ($filterType === 'divisi' && $request->filled('divisi')) {
            $query->where('divisi', $request->divisi);
            $filter = 'divisi';
            $value = $request->divisi;
        } elseif ($filterType === 'kelas' && $request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
            $filter = 'kelas';
            $value = $request->kelas;
        } elseif ($filterType === 'tahun' && $request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
            $filter = 'tahun';
            $value = $request->tahun;
        }

        // 3. Global Default: Jika tidak sedang memfilter 'tahun', batasi data hanya untuk tahun ini
        if ($filterType !== 'tahun') {
            $query->whereYear('created_at', Carbon::now()->year);
        }

        // Ambil data untuk tabel
        $approvedMembers = $query->paginate(10)->withQueryString();

        // Data untuk isi dropdown filter (Ambil data tanpa batasan tahun untuk referensi lengkap)
        $divisiList = PendaftarOsis::where('status', 'approved')->distinct()->pluck('divisi')->filter();
        $kelasList  = PendaftarOsis::where('status', 'approved')->distinct()->pluck('kelas')->filter();
        $tahunList  = PendaftarOsis::where('status', 'approved')
            ->selectRaw('YEAR(created_at) as tahun')
            ->pluck('tahun')
            ->unique()
            ->sortDesc();

        $path = 'registration_status.json';
        $isRegistrationOpen = true;

        if (Storage::exists($path)) {
            $statusData = json_decode(Storage::get($path), true);
            $isRegistrationOpen = ($statusData['status'] ?? 'enable') === 'enable';
        }

        return view('osis.approved', compact('approvedMembers', 'divisiList', 'kelasList', 'tahunList', 'filter', 'value', 'isRegistrationOpen'));
    }

    public function history(Request $request)
    {
      
        if (Auth::check() && Str::startsWith(Auth::user()->role, 'anggota_divisi')) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat halaman riwayat ini.');
        }

        $search = $request->input('q');
        $query = PendaftarOsis::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('kelas', 'like', '%' . $search . '%')
                    ->orWhere('divisi', 'like', '%' . $search . '%')
                    ->orWhere('hard_skills', 'like', '%' . $search . '%')
                    ->orWhere('soft_skills', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%');
            });
        }
        $pendaftars = $query->latest('created_at')->paginate(6)->withQueryString();
        return view('osis.history', compact('pendaftars'));
    }

    public function showDetail($id)
    {
        $pendaftar = PendaftarOsis::findOrFail($id);

        $analisis = is_string($pendaftar->analisis_ai) ? json_decode($pendaftar->analisis_ai, true) : $pendaftar->analisis_ai;

        return response()->json([
            'nama' => $pendaftar->nama,
            'kelas' => $pendaftar->kelas,
            'motivasi' => $pendaftar->motivasi,
            'analisis' => $analisis['rekomendasi'] ?? 'PERLU DIWAWANCARA'
        ]);
    }

    public function store(Request $request)
    {
        $path = 'registration_status.json';
        if (Storage::exists($path)) {
            $statusData = json_decode(Storage::get($path), true);
            if (($statusData['status'] ?? 'enable') === 'disable') {
                return response()->json([
                    'success' => false,
                    'message' => 'Maaf, pendaftaran pengurus OSIS saat ini sudah ditutup!'
                ], 403);
            }
        }

        // Normalisasi nomor WhatsApp agar input seperti 0812-3456-789 atau +62 812... tetap diproses bersih
        if ($request->has('no_telp')) {
            $cleanPhone = preg_replace('/[^0-9]/', '', (string) $request->input('no_telp'));
            $request->merge(['no_telp' => $cleanPhone]);
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'kelas' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'no_telp' => ['required', 'regex:/^[0-9]{8,15}$/'],
            'divisi' => 'required|in:Ketua,Wakil Ketua,Sekretaris,Bendahara,Humas,ArtMedia,Keagamaan,Olahraga',
            'motivasi' => 'required|string|max:1000',
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'kelas.required' => 'Kelas wajib diisi.',
            'email.required' => 'Email aktif wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'no_telp.required' => 'Nomor WhatsApp wajib diisi.',
            'no_telp.regex' => 'Nomor WhatsApp harus berisi 8 hingga 15 digit angka.',
            'divisi.required' => 'Pilihan divisi wajib dipilih.',
            'divisi.in' => 'Pilihan divisi tidak valid.',
            'motivasi.required' => 'Motivasi pendaftaran wajib diisi.',
        ]);

        $aiContent = null;

        if (!empty(env('OPENROUTER_API_KEY'))) {
            try {
                $response = Http::timeout(12)->withHeaders([
                    'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
                    'Content-Type' => 'application/json',
                    'HTTP-Referer' => env('APP_URL', 'http://localhost'),
                ])->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => 'openai/gpt-4o-mini',
                    'response_format' => ['type' => 'json_object'],
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Anda adalah Sistem Pakar Rekrutmen Pengurus OSIS SMKN 1 Tarumajaya. Tugas Anda adalah menganalisis teks motivasi calon pengurus untuk menghitung probabilitas kelayakan mereka.

                            Sistem penilaian wajib didasarkan pada 5 parameter utama (Skala 1-100 untuk tiap parameter):
                            1. Kesesuaian Divisi (Divisi Pilihan: ' . $request->divisi . '): Seberapa cocok kompetensi/minat pendaftar dengan divisi ini.
                            2. Pengalaman: Adanya rekam jejak organisasi, kepanitiaan, atau proyek sebelumnya.
                            3. Kemampuan Bahasa: Kemampuan komunikasi visual, tulisan, verbal, atau bahasa asing.
                            4. Teamwork: Indikasi kolaborasi, empati, dan kemampuan bekerja dalam kelompok.
                            5. Komitmen: Tingkat dedikasi, tanggung jawab, dan kesiapan meluangkan waktu.

                            RUMUS PROBABILITAS TOTAL:
                            Probabilitas Kelayakan (%) = (Kesesuaian Divisi * 0.30) + (Pengalaman * 0.20) + (Teamwork * 0.20) + (Komitmen * 0.20) + (Kemampuan Bahasa * 0.10)

                            WAJIB Mengembalikan respon dalam format JSON murni tanpa markdown (tanpa ```json) dengan struktur berikut:
                            {
                                "analisis_parameter": {
                                    "kesesuaian_divisi": { "skor": 85, "alasan": "Alasan singkat berdasarkan teks" },
                                    "pengalaman": { "skor": 70, "alasan": "Alasan singkat berdasarkan teks" },
                                    "kemampuan_bahasa": { "skor": 75, "alasan": "Alasan singkat berdasarkan teks" },
                                    "teamwork": { "skor": 80, "alasan": "Alasan singkat berdasarkan teks" },
                                    "komitmen": { "skor": 90, "alasan": "Alasan singkat berdasarkan teks" }
                                },
                                "probabilitas_total": 80.5,
                                "rekomendasi": "TERIMA / PERLU DIWAWANCARA / TOLAK",
                                "hard_skills": ["Skill A", "Skill B"],
                                "soft_skills": ["Skill C", "Skill D"]
                            }'
                        ],
                        [
                            'role' => 'user',
                            'content' => "Analisis data pendaftar berikut:\n\nDivisi yang dituju: " . $request->divisi . "\nTeks Motivasi: " . $request->motivasi
                        ]
                    ],
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $rawContent = $data['choices'][0]['message']['content'] ?? '';
                    $cleanJson = str_replace(['```json', '```'], '', $rawContent);
                    $decoded = json_decode(trim($cleanJson), true);
                    if (is_array($decoded) && isset($decoded['probabilitas_total'])) {
                        $aiContent = $decoded;
                    }
                } else {
                    Log::warning('OpenRouter gagal saat pendaftaran OSIS, beralih ke penilaian otomatis lokal.', [
                        'status' => $response->status(),
                        'body' => substr($response->body(), 0, 300),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::warning('OpenRouter exception saat pendaftaran OSIS: ' . $e->getMessage());
            }
        }

        if (!is_array($aiContent)) {
            $aiContent = $this->buildFallbackAnalysis($request->divisi, $request->motivasi);
        }

        try {
            $pendaftar = \App\Support\DbInsert::createResilient(PendaftarOsis::class, [
                'nama' => $request->nama,
                'kelas' => $request->kelas,
                'email' => $request->email,
                'no_telp' => $request->no_telp,
                'divisi' => $request->divisi,
                'motivasi' => $request->motivasi,
                'status' => 'pending',
                'analisis_ai' => $aiContent,
                'hard_skills' => $aiContent['hard_skills'] ?? [],
                'soft_skills' => $aiContent['soft_skills'] ?? [],
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan data pendaftar OSIS: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data pendaftaran ke database: ' . $e->getMessage(),
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pendaftaran berhasil dikirim!',
            'data' => $pendaftar
        ]);
    }

    private function buildFallbackAnalysis(string $divisi, string $motivasi): array
    {
        $lower = mb_strtolower($motivasi);
        $len = mb_strlen(trim($motivasi));
        $baseBoost = $len >= 120 ? 15 : ($len >= 50 ? 10 : 5);

        $hasDivKw = str_contains($lower, mb_strtolower($divisi)) || preg_match('/pimpin|keuangan|surat|media|desain|olahraga|agama|komunikasi|humas|acara|proker/', $lower);
        $hasExpKw = (bool) preg_match('/pengalaman|pernah|panitia|organisasi|ekskul|lomba|ketua|mpk|pramuka|paskibra/', $lower);
        $hasTeamKw = (bool) preg_match('/tim|bersama|kolaborasi|kompak|kerjasama|kerja sama|teman|membantu|bantu/', $lower);
        $hasCommitKw = (bool) preg_match('/komitmen|tanggung jawab|siap|waktu|amanah|kontribusi|memajukan|berkembang/', $lower);

        $kesesuaian = min(92, 68 + $baseBoost + ($hasDivKw ? 10 : 0));
        $pengalaman = min(90, 62 + $baseBoost + ($hasExpKw ? 15 : 0));
        $bahasa = min(90, 66 + $baseBoost);
        $teamwork = min(92, 65 + $baseBoost + ($hasTeamKw ? 12 : 0));
        $komitmen = min(94, 68 + $baseBoost + ($hasCommitKw ? 12 : 0));

        $prob = round(($kesesuaian * 0.30) + ($pengalaman * 0.20) + ($teamwork * 0.20) + ($komitmen * 0.20) + ($bahasa * 0.10), 1);
        $rek = $prob >= 78 ? 'TERIMA' : ($prob >= 55 ? 'PERLU DIWAWANCARA' : 'TOLAK');

        return [
            'analisis_parameter' => [
                'kesesuaian_divisi' => ['skor' => $kesesuaian, 'alasan' => "Minat pendaftaran selaras dengan bidang {$divisi}."],
                'pengalaman' => ['skor' => $pengalaman, 'alasan' => $hasExpKw ? 'Menunjukkan rekam jejak kegiatan/organisasi.' : 'Potensi pengalaman perlu digali saat wawancara.'],
                'kemampuan_bahasa' => ['skor' => $bahasa, 'alasan' => 'Penyampaian motivasi cukup jelas dan terstruktur.'],
                'teamwork' => ['skor' => $teamwork, 'alasan' => $hasTeamKw ? 'Memiliki orientasi kerja sama tim yang baik.' : 'Siap beradaptasi dalam kerja kelompok.'],
                'komitmen' => ['skor' => $komitmen, 'alasan' => $hasCommitKw ? 'Menunjukkan kesungguhan berkontribusi di OSIS.' : 'Kesungguhan perlu dikonfirmasi saat wawancara.'],
            ],
            'probabilitas_total' => $prob,
            'rekomendasi' => $rek,
            'hard_skills' => ["Administrasi {$divisi}", 'Koordinasi Kegiatan'],
            'soft_skills' => ['Komunikasi', 'Kerja Sama Tim', 'Tanggung Jawab'],
        ];
    }

    public function approve($id)
    {
        if (!Auth::check() || !in_array(strtolower(Auth::user()->role), ['ketua', 'wakil'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Ketua atau Wakil yang memiliki otoritas ini.'
            ], 403);
        }

        $pendaftar = PendaftarOsis::findOrFail($id);

        \App\Services\ActivityLogger::log(
            'SETUJUI',
            'Pendaftaran OSIS',
            "Menyetujui pendaftaran calon pengurus OSIS: {$pendaftar->nama} (Kelas {$pendaftar->kelas} - Divisi {$pendaftar->divisi})",
            $pendaftar
        );

        $pendaftar->update([
            'status' => 'approved'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Selamat, calon pengurus ' . $pendaftar->nama . ' berhasil di-approve!'
        ]);
    }

    public function reject($id)
    {
        if (!Auth::check() || !in_array(strtolower(Auth::user()->role), ['ketua', 'wakil'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Ketua atau Wakil yang memiliki otoritas ini.'
            ], 403);
        }

        $pendaftar = PendaftarOsis::findOrFail($id);

        \App\Services\ActivityLogger::log(
            'TOLAK',
            'Pendaftaran OSIS',
            "Menolak pendaftaran calon pengurus OSIS: {$pendaftar->nama} (Kelas {$pendaftar->kelas} - Divisi {$pendaftar->divisi})",
            $pendaftar
        );

        $pendaftar->update([
            'status' => 'rejected'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status calon pengurus ' . $pendaftar->nama . ' diubah menjadi ditolak.'
        ]);
    }

    public function exportApprovedPdf(Request $request)
    {
        $auth = Auth::user();
        if (!$auth || $auth->role !== 'sekretaris') {
            abort(403, 'Anda tidak memiliki akses untuk mengunduh PDF ini.');
        }

        $query = PendaftarOsis::where('status', 'approved');

        if ($request->filled('q')) {
            $query->where('nama', 'like', '%' . $request->q . '%');
        }

        $filterType = $request->input('filter_type');
        if ($filterType === 'divisi' && $request->filled('divisi')) {
            $query->where('divisi', $request->divisi);
        } elseif ($filterType === 'kelas' && $request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        } elseif ($filterType === 'tahun' && $request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($filterType !== 'tahun') {
            $query->whereYear('created_at', Carbon::now()->year);
        }

        $approvedMembers = $query->get();

        return view('osis.export-approved-pdf', compact('approvedMembers'));
    }

    private function ensureSiteSettingsTable(): bool
    {
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('site_settings')) {
                \Illuminate\Support\Facades\Schema::create('site_settings', function ($table) {
                    $table->string('key', 100)->primary();
                    $table->text('value')->nullable();
                    $table->timestamps();
                });
            }
            return true;
        } catch (\Throwable $e) {
            Log::warning('site_settings table check failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getWhatsAppLink(): string
    {
        $defaultLink = 'https://chat.whatsapp.com/AbCdEfGhIjKlMnOpQrStUv';
        $link = null;

        if ($this->ensureSiteSettingsTable()) {
            try {
                $dbVal = \Illuminate\Support\Facades\DB::table('site_settings')
                    ->where('key', 'whatsapp_group_link')
                    ->value('value');
                if (is_string($dbVal) && str_starts_with(trim($dbVal), 'https://chat.whatsapp.com/')) {
                    $link = trim($dbVal);
                }
            } catch (\Throwable $e) {
                Log::warning('Failed reading whatsapp_group_link from DB: ' . $e->getMessage());
            }
        }

        if (!$link) {
            $path = 'whatsapp_links.json';
            if (Storage::exists($path)) {
                $links = json_decode(Storage::get($path), true);
                $candidate = trim((string) ($links['default'] ?? ''));
                if (str_starts_with($candidate, 'https://chat.whatsapp.com/')) {
                    $link = $candidate;
                }
            }
        }

        return $link ?: $defaultLink;
    }

    public function redirectWhatsAppLink()
    {
        return redirect()->away($this->getWhatsAppLink());
    }

    public function updateWhatsAppLink(Request $request)
    {
        if (!Auth::check() || !in_array(strtolower((string) Auth::user()->role), ['ketua', 'wakil', 'sekretaris', 'ketua_divisi_humas'])) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Anda tidak memiliki izin untuk memperbarui tautan grup WhatsApp.'], 403);
            }
            abort(403, 'Anda tidak memiliki izin untuk update link grup WhatsApp.');
        }

        $link = trim((string) $request->input('whatsapp_link', ''));
        $request->merge(['whatsapp_link' => $link]);

        $request->validate([
            'whatsapp_link' => 'required|url',
        ]);

        if (!str_starts_with($link, 'https://chat.whatsapp.com/')) {
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Tautan harus diawali https://chat.whatsapp.com/'], 422);
            }
            return back()->withErrors(['whatsapp_link' => 'Link harus berupa undangan grup WhatsApp yang valid (https://chat.whatsapp.com/...).'])->withInput();
        }

        if ($this->ensureSiteSettingsTable()) {
            try {
                \Illuminate\Support\Facades\DB::table('site_settings')->updateOrInsert(
                    ['key' => 'whatsapp_group_link'],
                    ['value' => $link, 'updated_at' => now(), 'created_at' => now()]
                );
            } catch (\Throwable $e) {
                Log::warning('Failed persisting whatsapp_group_link to DB: ' . $e->getMessage());
            }
        }

        Storage::put('whatsapp_links.json', json_encode(['default' => $link]));

        \App\Services\ActivityLogger::log(
            'UBAH',
            'Tautan WhatsApp',
            'Memperbarui tautan grup WhatsApp koordinasi pendaftaran OSIS',
            null,
            ['whatsapp_link' => $link]
        );

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Tautan grup WhatsApp berhasil diperbarui!',
                'whatsapp_link' => $link,
            ]);
        }

        return redirect()->back()->with('success', 'Tautan grup WhatsApp berhasil diperbarui!');
    }

    public function toggleRegistration(Request $request)
    {
        if (!Auth::check() || !in_array(strtolower(Auth::user()->role), ['ketua', 'wakil', 'sekretaris', 'ketua_divisi_humas'])) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Hanya Ketua atau Wakil yang memiliki otoritas ini.'
            ], 403);
        }

        $request->validate([
            'status' => 'required|in:enable,disable'
        ]);

        $path = 'registration_status.json';
        Storage::put($path, json_encode(['status' => $request->status]));

        $statusLabel = $request->status === 'enable' ? 'Terbuka' : 'Ditutup';
        \App\Services\ActivityLogger::log(
            'STATUS',
            'Pendaftaran OSIS',
            "Mengubah status gerbang pendaftaran calon pengurus OSIS menjadi: {$statusLabel}",
            null,
            ['status' => $request->status]
        );

        return response()->json([
            'success' => true,
            'message' => 'Status pendaftaran berhasil diubah menjadi: ' . ($request->status === 'enable' ? 'Terbuka' : 'Ditutup')
        ]);
    }
}
