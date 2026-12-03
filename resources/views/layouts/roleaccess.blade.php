<section id="role-panel" class="relative overflow-hidden py-10 {{ Auth::check() ? '' : 'hidden' }}">
    <!-- Background Decor Grid & Apple Ambient Liquid Blobs -->
    <div
        class="absolute top-0 left-1/2 -translate-x-1/2 inset-0 pointer-events-none overflow-hidden bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:28px_28px] [mask-image:radial-gradient(ellipse_60%_60%_at_50%_50%,#000_70%,transparent_100%)]">
    </div>

    {{-- Subtle Apple Ambient Liquid Light behind the whole section --}}
    <div class="absolute top-10 left-1/4 w-[500px] h-[500px] bg-rose-500/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>
    <div class="absolute bottom-10 right-1/4 w-[450px] h-[450px] bg-[#571319]/10 rounded-full blur-[130px] pointer-events-none -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 relative z-10 overflow-x-hidden">
        @auth
            @php
                $user = auth()->user();
                $currentRole = $user ? $user->role : null;

                $roleLabels = [
                    'ketua' => 'Ketua OSIS',
                    'wakil' => 'Wakil Ketua OSIS',
                    'sekretaris' => 'Sekretaris',
                    'bendahara' => 'Bendahara',
                    'ketua_divisi_humas' => 'Ketua Divisi Humas',
                    'ketua_divisi_agama' => 'Ketua Divisi Agama',
                    'ketua_divisi_olahraga' => 'Ketua Divisi Olahraga',
                    'ketua_divisi_artmedia' => 'Ketua Divisi Seni & Media',
                    'anggota_divisi_humas' => 'Anggota Divisi Humas',
                    'anggota_divisi_agama' => 'Anggota Divisi Agama',
                    'anggota_divisi_olahraga' => 'Anggota Divisi Olahraga',
                    'anggota_divisi_artmedia' => 'Anggota Divisi Seni & Media',
                ];

                $allPengurusRoles = array_keys($roleLabels);

                $dashboardAccess = [
                    'finance' => [
                        'title' => 'Infaq Keuangan',
                        'allowed' => ['ketua', 'wakil', 'sekretaris', 'bendahara', 'ketua_divisi_humas', 'ketua_divisi_agama', 'ketua_divisi_olahraga', 'ketua_divisi_artmedia'],
                    ],
                    'admin_osis' => [
                        'title' => 'Manajemen OSIS',
                        'allowed' => ['ketua', 'wakil', 'sekretaris', 'bendahara', 'ketua_divisi_humas', 'anggota_divisi_humas'],
                    ],
                    'calon_osis' => [
                        'title' => 'Data Calon OSIS',
                        'allowed' => ['ketua', 'wakil', 'sekretaris', 'bendahara', 'ketua_divisi_humas', 'ketua_divisi_agama', 'ketua_divisi_olahraga', 'ketua_divisi_artmedia'],
                    ],
                    'event' => [
                        'title' => 'Manajemen Acara',
                        'allowed' => $allPengurusRoles,
                    ],
                    'reports' => [
                        'title' => 'Pelacakan Dokumen',
                        'allowed' => $allPengurusRoles,
                    ],
                    'visionmission' => [
                        'title' => 'Visi & Misi',
                        'allowed' => ['ketua', 'wakil', 'sekretaris'],
                    ],
                    'struktur' => [
                        'title' => 'Struktur Pengurus',
                        'allowed' => $allPengurusRoles,
                    ],
                    'suara' => [
                        'title' => 'Kotak Suara Siswa',
                        'allowed' => ['ketua', 'wakil', 'sekretaris', 'ketua_divisi_humas', 'anggota_divisi_humas'],
                    ],
                    'berita' => [
                        'title' => 'Berita & Kegiatan',
                        'allowed' => null,
                    ],
                    'arsip_index' => [
                        'title' => 'Arsip Foto Kenangan',
                        'allowed' => null,
                    ],
                    'arsip_create' => [
                        'title' => 'Unggah Kenangan Baru',
                        'allowed' => ['ketua', 'wakil', 'sekretaris', 'ketua_divisi_humas', 'ketua_divisi_artmedia', 'anggota_divisi_humas', 'anggota_divisi_artmedia'],
                    ],
                    'logbook' => [
                        'title' => 'Catatan Aktivitas',
                        'allowed' => ['ketua', 'wakil'],
                    ],
                ];

                $canAccess = function($key) use ($dashboardAccess, $currentRole) {
                    $allowed = $dashboardAccess[$key]['allowed'] ?? null;
                    return ($allowed === null) || ($currentRole && in_array($currentRole, $allowed));
                };

                $getAllowedLabels = function($key) use ($dashboardAccess, $roleLabels) {
                    $allowed = $dashboardAccess[$key]['allowed'] ?? [];
                    if (!$allowed) return [];
                    return array_map(function($r) use ($roleLabels) {
                        return $roleLabels[$r] ?? ucwords(str_replace('_', ' ', $r));
                    }, $allowed);
                };

                $isFullAccess = in_array($currentRole, ['ketua', 'wakil']);
            @endphp

            {{-- ================= HEADER DASBOR PENGELOLA ================= --}}
            <div class="mb-8">
                <div class="max-w-xl">
                    <div class="apple-glass-pill mb-3">
                        <span class="flex h-2.5 w-2.5 rounded-full bg-rose-500 animate-pulse"></span>
                        <span class="text-[11px] font-extrabold tracking-[0.2em] uppercase text-rose-700">
                            Pengelola
                        </span>
                    </div>

                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                        Dasbor
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-rose-600 via-rose-700 to-[#571319]">
                            Pengelola
                        </span>
                    </h2>

                    <p class="text-slate-600 mt-2.5 text-sm sm:text-base leading-relaxed">
                        Selamat datang,
                        <span class="font-bold text-rose-600">
                            {{ Auth::user()->name }}
                        </span>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-rose-100/80 border border-rose-200/50 text-rose-700 uppercase tracking-wide ml-1">
                            {{ $roleLabels[$currentRole] ?? str_replace('_', ' ', Auth::user()->role ?? 'Admin') }}
                        </span>.
                        Semua sistem validasi dan pemantauan organisasi aktif.
                    </p>
                </div>
            </div>

            {{-- ================= INFO OTORITAS: WARNING BAR SEBARIS SENDIRI ================= --}}
            <div class="apple-glass-card mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3 px-5 py-3.5 rounded-2xl text-amber-950 !bg-gradient-to-r !from-amber-500/[0.08] !via-rose-500/[0.05] !to-white/60 !border-amber-300/40">
                <div class="flex items-center gap-2.5 shrink-0">
                    <span class="flex h-2 w-2 rounded-full bg-amber-500 animate-pulse"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-amber-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span class="text-[11px] font-black uppercase tracking-wider text-amber-900">Info Otoritas</span>
                </div>
                <div class="h-3.5 w-px bg-amber-300/60 hidden sm:block shrink-0"></div>
                <p class="text-xs text-slate-700 font-medium leading-relaxed flex-1">
                    Jabatan akun Anda adalah <strong class="text-rose-700">{{ $roleLabels[$currentRole] ?? ucfirst(str_replace('_', ' ', $currentRole)) }}</strong>. Akses fitur dasbor disesuaikan dengan wewenang resmi organisasi Anda. Modul yang terkunci dapat diklik untuk melihat informasi izin jabatan.
                </p>
                <span class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-white/90 border border-amber-200/80 text-amber-900 uppercase tracking-widest shrink-0 self-start sm:self-auto shadow-sm">
                    {{ $isFullAccess ? 'Akses Penuh' : ($roleLabels[$currentRole] ?? 'Akses Terbatas') }}
                </span>
            </div>

            @php
                $canManageWhatsappLink = $currentRole && in_array(strtolower($currentRole), ['ketua', 'wakil', 'sekretaris', 'ketua_divisi_humas']);
                $currentWaGroupLink = app(\App\Http\Controllers\OsisController::class)->getWhatsAppLink();
                $waAllowedLabels = ['Ketua OSIS', 'Wakil Ketua OSIS', 'Sekretaris', 'Ketua Divisi Humas'];
            @endphp

            @if (session('success'))
                <div class="mb-6 px-5 py-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold flex items-center gap-2.5 shadow-sm">
                    <span>✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->has('whatsapp_link'))
                <div class="mb-6 px-5 py-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs sm:text-sm font-bold flex items-center gap-2.5 shadow-sm">
                    <span>⚠</span>
                    <span>{{ $errors->first('whatsapp_link') }}</span>
                </div>
            @endif

            {{-- ================= PUSAT KENDALI & MODUL TERPADU (ALL-IN-ONE 3-KOLOM LIQUID GLASS) ================= --}}
            <div class="mb-12">
                <div class="apple-glass-panel group relative rounded-[2.5rem] p-6 sm:p-10 overflow-hidden transition-all">
                    {{-- Specular Highlight Hairline --}}
                    <div class="apple-glass-specular"></div>

                    {{-- Liquid Glass Ambient Background Decor --}}
                    <div class="absolute -top-28 -right-28 w-96 h-96 bg-gradient-to-br from-rose-500/15 via-rose-300/10 to-transparent rounded-full blur-3xl pointer-events-none"></div>
                    <div class="absolute -bottom-28 -left-28 w-96 h-96 bg-gradient-to-tr from-[#571319]/15 via-rose-400/10 to-transparent rounded-full blur-3xl pointer-events-none"></div>

                    <div class="relative z-10">
                        {{-- Header Pusat Kendali --}}
                        <div class="mb-6">
                            <div class="apple-glass-pill mb-2.5">
                                <span class="w-2 h-2 rounded-full bg-rose-500 shadow-sm shadow-rose-500/50"></span>
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-rose-700">Pusat Kontrol</span>
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                                <span>⚡ Pusat Kendali & Modul Terpadu</span>
                            </h3>
                            <p class="text-slate-500 text-xs sm:text-sm mt-2 max-w-2xl leading-relaxed">
                                Akses terpadu ke seluruh modul pemantauan organisasi, keuangan, administrasi anggota, aspirasi siswa, kearsipan foto, hingga pratinjau halaman publik.
                            </p>
                        </div>

                        {{-- Panel Pengaturan Cepat Tautan Grup Koordinasi WhatsApp --}}
                        <div class="apple-glass-card rounded-3xl p-5 sm:p-6 mb-6 border border-white">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                                <div class="flex items-start gap-4">
                                    <div class="apple-icon-squircle shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" viewBox="0 0 16 16" class="text-white">
                                            <path d="M13.601 2.326A7.854 7.854 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.933 7.933 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.898 7.898 0 0 0 13.6 2.326zM7.994 14.521a6.573 6.573 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.557 6.557 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="font-bold text-slate-900 text-sm sm:text-base">
                                                Tautan Grup Koordinasi WhatsApp Pendaftaran
                                            </h4>
                                            @if ($canManageWhatsappLink)
                                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-800 border border-emerald-200 uppercase tracking-wider">
                                                    Akses Kelola
                                                </span>
                                            @else
                                                <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700 border border-rose-200 uppercase tracking-wider">
                                                    <span>Terkunci</span>
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                            Calon pendaftar yang selesai mengisi formulir publik akan diarahkan ke tautan undangan grup ini tanpa perlu login.
                                        </p>
                                    </div>
                                </div>

                                @if ($canManageWhatsappLink)
                                    <form id="dashboard-wa-form" action="{{ route('admin.osis.whatsapp.update') }}" method="POST" onsubmit="return submitDashboardWaForm(event)"
                                        style="flex: 1 1 360px;"
                                        class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                                        @csrf
                                        <input id="dashboard-wa-input" name="whatsapp_link" type="url" required
                                            value="{{ old('whatsapp_link', $currentWaGroupLink) }}"
                                            placeholder="https://chat.whatsapp.com/..."
                                            class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-900 text-xs sm:text-sm outline-none focus:border-rose-500 focus:ring-2 focus:ring-rose-500/20">
                                        <div class="flex items-center gap-2 shrink-0">
                                            <button type="submit" id="dashboard-wa-submit"
                                                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-rose-600 to-[#571319] hover:from-rose-500 hover:to-rose-800 text-white text-xs font-bold shadow-md transition cursor-pointer whitespace-nowrap">
                                                Simpan Tautan WA
                                            </button>
                                            <a href="{{ route('osis.whatsapp.join') }}" target="_blank" rel="noopener noreferrer"
                                                title="Uji buka tautan grup WhatsApp"
                                                class="px-3.5 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition whitespace-nowrap">
                                                Uji Grup
                                            </a>
                                        </div>
                                    </form>
                                @else
                                    <div class="flex flex-wrap items-center gap-2.5">
                                        <span style="max-width: 260px;" class="px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs text-slate-500 truncate" title="{{ $currentWaGroupLink }}">
                                            {{ $currentWaGroupLink }}
                                        </span>
                                        <button type="button" onclick="openRoleDeniedModal('Tautan Grup WhatsApp', {{ json_encode($waAllowedLabels) }})"
                                            class="px-4 py-2 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold hover:bg-rose-100 transition cursor-pointer">
                                            Tautan WA (Terkunci)
                                        </button>
                                    </div>
                                @endif
                            </div>
                            <div id="dashboard-wa-feedback" class="hidden mt-3 px-4 py-2.5 rounded-xl text-xs font-bold"></div>
                        </div>

                        {{-- Grid 3 Kolom ke Kanan (Liquid Glass Style dengan Aksen Merah) --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                            <!-- 1. Review Keuangan -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <span class="text-xl font-black font-mono">$</span>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Review Keuangan
                                            </h4>
                                        </div>
                                        @if(!$canAccess('finance'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>

                                    @php
                                        $percentage = ($totalIncome ?? 0) > 0 ? min(100, max(0, (($balance ?? 0) / $totalIncome) * 100)) : 0;
                                    @endphp

                                    <div class="apple-glass-subcard my-2">
                                        <div class="flex justify-between items-end mb-1.5">
                                            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Saldo Saat Ini</span>
                                            <span class="text-base font-black text-emerald-600">Rp {{ number_format($balance ?? 0, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="w-full h-1.5 bg-slate-200/80 rounded-full overflow-hidden mb-2">
                                            <div class="h-full bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full transition-all duration-700 shadow-sm" style="width: {{ $percentage }}%"></div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 text-[10px] pt-1.5 border-t border-slate-200/50">
                                            <div>
                                                <span class="text-slate-400 block font-medium">Masuk</span>
                                                <span class="font-bold text-cyan-600">Rp {{ number_format($totalIncome ?? 0, 0, ',', '.') }}</span>
                                            </div>
                                            <div>
                                                <span class="text-slate-400 block font-medium">Keluar</span>
                                                <span class="font-bold text-rose-600">Rp {{ number_format($totalExpense ?? 0, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('finance'))
                                        <a href="{{ route('finance.index') }}" aria-label="Lihat Infaq Keuangan" class="apple-glass-btn">
                                            <span>Infaq Keuangan</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['finance']['title']) }}', {{ json_encode($getAllowedLabels('finance')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Infaq Keuangan (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 2. Manajemen OSIS -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <line x1="12" y1="20" x2="12" y2="10" />
                                                    <line x1="18" y1="20" x2="18" y2="4" />
                                                    <line x1="6" y1="20" x2="6" y2="16" />
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Manajemen OSIS
                                            </h4>
                                        </div>
                                        @if(!$canAccess('admin_osis'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Perbarui susunan divisi, anggota terverifikasi, dan program kerja kepengurusan.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('admin_osis'))
                                        <a href="{{ route('admin.osis.approved') }}" aria-label="Lihat Data OSIS" class="apple-glass-btn">
                                            <span>Data OSIS</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['admin_osis']['title']) }}', {{ json_encode($getAllowedLabels('admin_osis')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Data OSIS (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 3. Data Calon OSIS -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2" />
                                                    <circle cx="9" cy="7" r="4" />
                                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Data Calon OSIS
                                            </h4>
                                        </div>
                                        @if(!$canAccess('calon_osis'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Analisis pendaftar otomatis, seleksi berkas, dan sistem penilaian berbasis kecerdasan buatan.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('calon_osis'))
                                        <a href="{{ route('admin.osis.history') }}" aria-label="Lihat Data Calon OSIS" class="apple-glass-btn">
                                            <span>Data Calon OSIS</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['calon_osis']['title']) }}', {{ json_encode($getAllowedLabels('calon_osis')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Data Calon OSIS (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 4. Manajemen Event -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Manajemen Acara
                                            </h4>
                                        </div>
                                        @if(!$canAccess('event'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Kelola agenda kegiatan, absensi kehadiran kode QR, dan pantau rekapitulasi.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('event'))
                                        <a href="{{ route('event.index') }}" aria-label="Lihat Manajemen Acara" class="apple-glass-btn">
                                            <span>Manajemen Acara</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['event']['title']) }}', {{ json_encode($getAllowedLabels('event')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Manajemen Acara (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 5. Pelacakan Dokumen -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                                    <polyline points="14 2 14 8 20 8"></polyline>
                                                    <line x1="16" y1="13" x2="8" y2="13"></line>
                                                    <line x1="16" y1="17" x2="8" y2="17"></line>
                                                    <polyline points="10 9 9 9 8 9"></polyline>
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Pelacakan Dokumen
                                            </h4>
                                        </div>
                                        @if(!$canAccess('reports'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Lacak status alur proposal, surat pengesahan, dan laporan kegiatan organisasi.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('reports'))
                                        <a href="{{ route('reports.index') }}" aria-label="Lihat Pelacakan Laporan" class="apple-glass-btn">
                                            <span>Pelacakan Laporan</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['reports']['title']) }}', {{ json_encode($getAllowedLabels('reports')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Pelacakan Laporan (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 6. Visi & Misi -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <circle cx="12" cy="12" r="10"></circle>
                                                    <circle cx="12" cy="12" r="6"></circle>
                                                    <circle cx="12" cy="12" r="2"></circle>
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Visi & Misi
                                            </h4>
                                        </div>
                                        @if(!$canAccess('visionmission'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Kelola rumusan visi, misi, dan sasaran strategis program kepengurusan OSIS.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('visionmission'))
                                        <a href="{{ route('visionmission.index') }}" aria-label="Lihat Visi & Misi" class="apple-glass-btn">
                                            <span>Kelola Visi Misi</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['visionmission']['title']) }}', {{ json_encode($getAllowedLabels('visionmission')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Kelola Visi Misi (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 7. Struktur Pengurus -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="9" cy="7" r="4"></circle>
                                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Struktur Pengurus
                                            </h4>
                                        </div>
                                        @if(!$canAccess('struktur'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Bagan organisasi, susunan pengurus tiap divisi, dan pencetakan kartu identitas pengurus.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('struktur'))
                                        <a href="{{ route('struktur.index') }}" aria-label="Lihat Struktur Pengurus" class="apple-glass-btn">
                                            <span>Struktur Organisasi</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['struktur']['title']) }}', {{ json_encode($getAllowedLabels('struktur')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Struktur Organisasi (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 8. Kotak Suara Siswa -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Kotak Suara Siswa
                                            </h4>
                                        </div>
                                        @if(!$canAccess('suara'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Pantau saran anonim, aspirasi, dan kritik membangun dari seluruh siswa.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('suara'))
                                        <a href="{{ route('suara.index') }}" aria-label="Lihat Kotak Suara" class="apple-glass-btn">
                                            <span>Kotak Aspirasi</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['suara']['title']) }}', {{ json_encode($getAllowedLabels('suara')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Kotak Aspirasi (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 9. Berita & Kegiatan -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M19 20H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v1m2 13a2 2 0 0 1-2-2V7m2 13a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Berita & Kegiatan
                                            </h4>
                                        </div>
                                        @if(!$canAccess('berita'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Publikasikan pengumuman resmi, artikel dokumentasi, dan warta kegiatan sekolah.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('berita'))
                                        <a href="{{ route('berita.index') }}" aria-label="Lihat Berita" class="apple-glass-btn">
                                            <span>Kelola Berita</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['berita']['title']) }}', {{ json_encode($getAllowedLabels('berita')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Kelola Berita (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 10. Arsip Foto Kenangan -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                    <polyline points="21 15 16 10 5 21"></polyline>
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Arsip Foto Kenangan
                                            </h4>
                                        </div>
                                        @if(!$canAccess('arsip_index'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Galeri dokumentasi momen kebersamaan dan kenangan OSIS setiap periode.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('arsip_index'))
                                        <a href="{{ route('arsip.index') }}" aria-label="Lihat Arsip Foto" class="apple-glass-btn">
                                            <span>Galeri Foto</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['arsip_index']['title']) }}', {{ json_encode($getAllowedLabels('arsip_index')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Galeri Foto (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>


                            <!-- 11. Upload Kenangan Baru -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 4v16m8-8H4"></path>
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Unggah Kenangan Baru
                                            </h4>
                                        </div>
                                        @if(!$canAccess('arsip_create'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Unggah momen dokumentasi atau kegiatan baru langsung ke dalam galeri arsip.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('arsip_create'))
                                        <a href="{{ route('arsip.create') }}" aria-label="Tambah Kenangan Baru" class="apple-glass-btn">
                                            <span>Tambah Kenangan</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['arsip_create']['title']) }}', {{ json_encode($getAllowedLabels('arsip_create')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Tambah Kenangan (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <!-- 11. Logbook Aktivitas (Audit Trail) -->
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Catatan Aktivitas
                                            </h4>
                                        </div>
                                        @if(!$canAccess('logbook'))
                                            <span class="apple-lock-badge inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100/90 text-rose-700 border border-rose-200 shadow-sm shrink-0" title="Akses Terkunci">
                                                <svg width="11" height="11" style="width:11px;height:11px;min-width:11px;max-width:11px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                <span>Terkunci</span>
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Pantau rekam jejak aksi pengurus secara otomatis, riwayat ubah data, verifikasi persetujuan, dan perubahan sistem.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    @if($canAccess('logbook'))
                                        <a href="{{ route('logbook.index') }}" aria-label="Buka Catatan Aktivitas" class="apple-glass-btn">
                                            <span>Buka Catatan</span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M5 12h14M12 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    @else
                                        <button type="button" onclick="openRoleDeniedModal('{{ addslashes($dashboardAccess['logbook']['title']) }}', {{ json_encode($getAllowedLabels('logbook')) }})" class="apple-glass-btn-locked" title="Akses terbatas untuk jabatan Anda">
                                            <svg width="14" height="14" style="width:14px;height:14px;min-width:14px;max-width:14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                            <span>Buka Catatan (Terkunci)</span>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <!-- 12. Matriks Hak Akses -->
                            @if($currentRole === 'ketua' || (Auth::check() && Auth::user()->email === '15240006@nusamandiri.ac.id'))
                            <div class="apple-glass-card group/card relative overflow-hidden rounded-[2rem] p-6 flex flex-col justify-between border-rose-300/40">
                                <div class="apple-glass-specular"></div>
                                <div class="absolute -top-10 -right-10 w-28 h-28 bg-gradient-to-br from-rose-500/15 via-rose-400/5 to-transparent rounded-full blur-2xl pointer-events-none group-hover/card:scale-150 transition-transform duration-500"></div>

                                <div class="relative z-10">
                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <div class="flex items-center gap-4">
                                            <div class="apple-icon-squircle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 stroke-white" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                                                </svg>
                                            </div>
                                            <h4 class="font-bold text-slate-900 text-base group-hover/card:text-[#571319] transition-colors leading-snug">
                                                Matriks Hak Akses
                                            </h4>
                                        </div>
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-rose-100 text-rose-700 border border-rose-200 shrink-0">
                                            Khusus Ketua
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-4">
                                        Tinjau peta wewenang seluruh 12 jabatan kepengurusan, hak akses tiap modul, dan otoritas tautan WhatsApp.
                                    </p>
                                </div>

                                <div class="relative z-10 mt-auto pt-4">
                                    <a href="{{ route('rbac.index') }}" aria-label="Buka Matriks Hak Akses" class="apple-glass-btn">
                                        <span>Buka Matriks Hak Akses</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-white shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M5 12h14M12 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>

            {{-- ===== FLOATING PREVIEW WIDGET (Apple Liquid Glass Control Center) ===== --}}
            <div id="fpv-widget" class="apple-control-center" style="position:fixed;bottom:20px;right:20px;z-index:9999;width:130px;border-radius:20px;overflow:hidden;background:linear-gradient(150deg, #e11d48 0%, #be123c 50%, #700b1d 100%) !important;box-shadow:0 16px 40px -8px rgba(190,18,60,0.65), 0 4px 14px rgba(0,0,0,0.3) !important;border:1.5px solid rgba(255,255,255,0.4) !important;color:#ffffff !important;padding:10px 8px 8px;display:flex;flex-direction:column;gap:7px;">
                {{-- Specular Highlight --}}
                <div class="apple-glass-specular" style="position:absolute;top:0;left:8%;right:8%;height:1px;background:linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.9) 50%, transparent 100%);pointer-events:none;"></div>

                {{-- Label --}}
                <div style="display:flex; align-items:center; justify-content:center; gap:6px;">
                    <span style="width:7px;height:7px;border-radius:50%;background:#34d399;display:inline-block;animation:fpvPulse 1.5s infinite;flex-shrink:0;box-shadow:0 0 8px rgba(52,211,153,0.9);"></span>
                    <span style="font-size:10px;font-weight:900;letter-spacing:0.14em;text-transform:uppercase;color:#ffffff !important;text-shadow:0 1px 3px rgba(0,0,0,0.5);">Pratinjau</span>
                </div>

                {{-- Switcher Komputer / Ponsel --}}
                <div style="display:flex;gap:5px;">
                    <button type="button" id="fpv-desktop" onclick="fpvSet('desktop')" title="Tampilan Komputer" class="fpv-switch-btn fpv-active" style="flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;padding:6px 4px;border-radius:10px;cursor:pointer;background:#ffffff !important;color:#9f1239 !important;border:none !important;outline:none !important;box-shadow:0 3px 8px rgba(0,0,0,0.25) !important;">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color:inherit !important;">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"/>
                            <line x1="8" y1="21" x2="16" y2="21"/>
                            <line x1="12" y1="17" x2="12" y2="21"/>
                        </svg>
                        <span style="font-size:8px;font-weight:800;line-height:1;color:inherit !important;">Komputer</span>
                    </button>
                    <button type="button" id="fpv-mobile" onclick="fpvSet('mobile')" title="Tampilan Ponsel" class="fpv-switch-btn fpv-inactive" style="flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;padding:6px 4px;border-radius:10px;cursor:pointer;background:rgba(0,0,0,0.3) !important;color:#ffffff !important;border:1px solid rgba(255,255,255,0.3) !important;outline:none !important;">
                        <svg width="15" height="15" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="color:inherit !important;">
                            <rect x="6" y="2" width="12" height="20" rx="2" ry="2"/>
                            <line x1="12" y1="18" x2="12.01" y2="18"/>
                        </svg>
                        <span style="font-size:8px;font-weight:700;line-height:1;color:inherit !important;">Ponsel</span>
                    </button>
                </div>

                {{-- Launch Button --}}
                <button type="button" onclick="fpvLaunch()" class="fpv-launch-btn" style="width:100%;height:28px;border-radius:10px;border:none !important;outline:none !important;cursor:pointer;background:#ffffff !important;color:#9f1239 !important;font-size:11px;font-weight:800;box-shadow:0 3px 10px rgba(0,0,0,0.25) !important;display:flex;align-items:center;justify-content:center;gap:5px;">
                    <svg width="13" height="13" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" style="color:inherit !important;">
                        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                        <polyline points="15 3 21 3 21 9"/>
                        <line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                    <span style="color:inherit !important;">Buka</span>
                </button>
            </div>

            {{-- ================= APPLE LIQUID GLASS STYLES ================= --}}
            <style>
                /* Apple Frosted Glass Panel */
                .apple-glass-panel {
                    background: linear-gradient(155deg, rgba(255, 255, 255, 0.72) 0%, rgba(255, 255, 255, 0.48) 50%, rgba(255, 255, 255, 0.32) 100%);
                    -webkit-backdrop-filter: blur(32px) saturate(190%);
                    backdrop-filter: blur(32px) saturate(190%);
                    border: 1px solid rgba(255, 255, 255, 0.85);
                    box-shadow: 0 30px 70px -15px rgba(87, 19, 25, 0.08), 0 4px 16px -2px rgba(0, 0, 0, 0.02), inset 0 1.5px 1.5px 0 rgba(255, 255, 255, 1);
                }

                /* Apple Liquid Glass Cards */
                .apple-glass-card {
                    background: linear-gradient(145deg, rgba(255, 255, 255, 0.78) 0%, rgba(255, 255, 255, 0.50) 50%, rgba(255, 255, 255, 0.34) 100%);
                    -webkit-backdrop-filter: blur(24px) saturate(190%);
                    backdrop-filter: blur(24px) saturate(190%);
                    border: 1px solid rgba(255, 255, 255, 0.8);
                    box-shadow: 0 12px 32px -10px rgba(0, 0, 0, 0.04), 0 20px 40px -15px rgba(87, 19, 25, 0.06), inset 0 1px 1px 0 rgba(255, 255, 255, 0.95), inset 0 -1px 1px 0 rgba(0, 0, 0, 0.02);
                    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.35s cubic-bezier(0.16, 1, 0.3, 1);
                }

                .apple-glass-card:hover {
                    transform: translateY(-4px);
                    border-color: rgba(225, 29, 72, 0.4);
                    box-shadow: 0 24px 50px -10px rgba(87, 19, 25, 0.15), 0 8px 20px -4px rgba(0, 0, 0, 0.04), inset 0 1.5px 2px 0 rgba(255, 255, 255, 1);
                }

                /* Apple Signature Specular Hairline */
                .apple-glass-specular {
                    position: absolute;
                    top: 0;
                    left: 8%;
                    right: 8%;
                    height: 1px;
                    background: linear-gradient(90deg, transparent 0%, rgba(255, 255, 255, 0.95) 45%, rgba(255, 255, 255, 0.95) 55%, transparent 100%);
                    pointer-events: none;
                }

                /* Apple Icon Squircles */
                .apple-icon-squircle {
                    width: 3rem;
                    height: 3rem;
                    flex-shrink: 0;
                    border-radius: 16px;
                    background: linear-gradient(145deg, #f43f5e 0%, #be123c 45%, #7a1921 80%, #571319 100%);
                    border: 1px solid rgba(255, 255, 255, 0.3);
                    box-shadow: 0 8px 20px -4px rgba(122, 25, 33, 0.35), inset 0 1px 1.5px 0 rgba(255, 255, 255, 0.45), inset 0 -1px 2px 0 rgba(0, 0, 0, 0.25);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    color: #ffffff;
                    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.35s cubic-bezier(0.16, 1, 0.3, 1);
                }

                .apple-glass-card:hover .apple-icon-squircle {
                    transform: scale(1.06);
                    box-shadow: 0 12px 24px -4px rgba(190, 18, 60, 0.45), inset 0 1px 1.5px 0 rgba(255, 255, 255, 0.6);
                }

                /* Apple Liquid Glass CTA Buttons */
                .apple-glass-btn {
                    width: 100%;
                    height: 2.75rem;
                    border-radius: 14px;
                    background: linear-gradient(145deg, #e11d48 0%, #be123c 40%, #881337 75%, #571319 100%);
                    color: #ffffff !important;
                    font-size: 0.75rem;
                    font-weight: 700;
                    border: 1px solid rgba(255, 255, 255, 0.25);
                    box-shadow: 0 4px 14px 0 rgba(190, 18, 60, 0.3), inset 0 1px 1px 0 rgba(255, 255, 255, 0.4);
                    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.5rem;
                    padding-left: 1rem;
                    padding-right: 1rem;
                    white-space: nowrap;
                    text-decoration: none;
                }

                .apple-glass-btn:hover {
                    background: linear-gradient(145deg, #f43f5e 0%, #e11d48 40%, #9f1239 75%, #7a1921 100%);
                    box-shadow: 0 8px 22px 0 rgba(190, 18, 60, 0.45), inset 0 1px 1.5px 0 rgba(255, 255, 255, 0.55);
                    transform: translateY(-1px);
                    color: #ffffff !important;
                }

                .apple-glass-btn:active {
                    transform: scale(0.98);
                }

                /* Apple Liquid Glass Locked CTA Button (Restricted Role) */
                .apple-glass-btn-locked {
                    width: 100%;
                    height: 2.75rem;
                    border-radius: 14px;
                    background: linear-gradient(145deg, rgba(244, 63, 94, 0.08) 0%, rgba(190, 18, 60, 0.04) 100%);
                    color: #9f1239 !important;
                    font-size: 0.75rem;
                    font-weight: 700;
                    border: 1.5px dashed rgba(225, 29, 72, 0.35);
                    box-shadow: 0 2px 8px 0 rgba(190, 18, 60, 0.06), inset 0 1px 1px 0 rgba(255, 255, 255, 0.8);
                    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 0.5rem;
                    padding-left: 1rem;
                    padding-right: 1rem;
                    white-space: nowrap;
                    cursor: pointer;
                    text-decoration: none;
                }

                .apple-glass-btn-locked:hover {
                    background: linear-gradient(145deg, rgba(244, 63, 94, 0.16) 0%, rgba(190, 18, 60, 0.10) 100%);
                    border-color: rgba(225, 29, 72, 0.65);
                    color: #be123c !important;
                    box-shadow: 0 4px 14px 0 rgba(190, 18, 60, 0.12), inset 0 1px 1.5px 0 rgba(255, 255, 255, 0.95);
                    transform: translateY(-1px);
                }

                .apple-glass-btn-locked:active {
                    transform: scale(0.98);
                }

                .apple-glass-btn-locked svg {
                    width: 14px !important;
                    height: 14px !important;
                    min-width: 14px !important;
                    max-width: 14px !important;
                    min-height: 14px !important;
                    max-height: 14px !important;
                    flex-shrink: 0 !important;
                    display: inline-block !important;
                    stroke: currentColor !important;
                    vertical-align: middle !important;
                }

                .apple-lock-badge svg {
                    width: 11px !important;
                    height: 11px !important;
                    min-width: 11px !important;
                    max-width: 11px !important;
                    min-height: 11px !important;
                    max-height: 11px !important;
                    flex-shrink: 0 !important;
                    display: inline-block !important;
                    stroke: currentColor !important;
                    vertical-align: middle !important;
                }

                /* Apple Glass Pill Badges */
                .apple-glass-pill {
                    display: inline-flex;
                    align-items: center;
                    gap: 0.5rem;
                    padding: 0.375rem 0.875rem;
                    border-radius: 9999px;
                    background: rgba(255, 255, 255, 0.65);
                    -webkit-backdrop-filter: blur(16px);
                    backdrop-filter: blur(16px);
                    border: 1px solid rgba(255, 255, 255, 0.8);
                    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03), inset 0 1px 1px rgba(255, 255, 255, 0.9);
                }

                /* Apple Glass Sub-card */
                .apple-glass-subcard {
                    padding: 0.875rem;
                    border-radius: 18px;
                    background: rgba(255, 255, 255, 0.65);
                    -webkit-backdrop-filter: blur(14px);
                    backdrop-filter: blur(14px);
                    border: 1px solid rgba(255, 255, 255, 0.85);
                    box-shadow: inset 0 1px 2px rgba(0, 0, 0, 0.02), 0 2px 8px rgba(0, 0, 0, 0.02);
                }

                /* Apple Control Center Floating Widget */
                .apple-control-center {
                    position: fixed;
                    bottom: 20px;
                    right: 20px;
                    z-index: 9999;
                    width: 130px;
                    border-radius: 20px;
                    overflow: hidden;
                    background: linear-gradient(150deg, rgba(225, 29, 72, 0.95) 0%, rgba(190, 18, 60, 0.95) 50%, rgba(122, 25, 33, 0.96) 100%);
                    -webkit-backdrop-filter: blur(28px) saturate(200%);
                    backdrop-filter: blur(28px) saturate(200%);
                    box-shadow: 0 16px 40px -8px rgba(190, 18, 60, 0.6), 0 4px 12px rgba(0, 0, 0, 0.25), inset 0 1px 1.5px rgba(255, 255, 255, 0.55);
                    border: 1.5px solid rgba(255, 255, 255, 0.35);
                    font-family: inherit;
                    color: #fff;
                    padding: 10px 8px 8px;
                    display: flex;
                    flex-direction: column;
                    gap: 7px;
                }

                .fpv-switch-btn {
                    flex: 1;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    gap: 3px;
                    padding: 6px 4px;
                    border-radius: 10px;
                    cursor: pointer;
                    font-family: inherit;
                    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                }

                .fpv-switch-btn.fpv-active {
                    background: #ffffff;
                    color: #9f1239;
                    border: none;
                    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.25), inset 0 1px 1px rgba(255, 255, 255, 0.9);
                }

                .fpv-switch-btn.fpv-inactive {
                    background: rgba(0, 0, 0, 0.28);
                    color: #ffffff;
                    border: 1px solid rgba(255, 255, 255, 0.25);
                }

                .fpv-switch-btn.fpv-inactive:hover {
                    background: rgba(0, 0, 0, 0.4);
                }

                .fpv-launch-btn {
                    width: 100%;
                    height: 28px;
                    border-radius: 10px;
                    border: none;
                    cursor: pointer;
                    background: #ffffff;
                    color: #9f1239;
                    font-size: 11px;
                    font-weight: 800;
                    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.25), inset 0 1px 1px rgba(255, 255, 255, 0.9);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    gap: 5px;
                    font-family: inherit;
                    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
                }

                .fpv-launch-btn:hover {
                    opacity: 0.92;
                    transform: translateY(-1px);
                    box-shadow: 0 5px 14px rgba(0, 0, 0, 0.3);
                }

                .fpv-launch-btn:active {
                    transform: scale(0.96);
                }

                @keyframes fpvPulse {
                    0%, 100% { opacity: 1; transform: scale(1); }
                    50%       { opacity: 0.5; transform: scale(0.85); }
                }
            </style>

            <script>
                let _fpvMode = 'desktop';
                function fpvSet(mode) {
                    _fpvMode = mode;
                    const desk = document.getElementById('fpv-desktop');
                    const mob  = document.getElementById('fpv-mobile');
                    if (!desk || !mob) return;
                    
                    const activeCss = 'flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;padding:6px 4px;border-radius:10px;cursor:pointer;background:#ffffff !important;color:#9f1239 !important;border:none !important;outline:none !important;box-shadow:0 3px 8px rgba(0,0,0,0.25) !important;';
                    const inactiveCss = 'flex:1;display:flex;flex-direction:column;align-items:center;gap:3px;padding:6px 4px;border-radius:10px;cursor:pointer;background:rgba(0,0,0,0.3) !important;color:#ffffff !important;border:1px solid rgba(255,255,255,0.3) !important;outline:none !important;';
                    
                    if (mode === 'desktop') {
                        desk.style.cssText = activeCss;
                        mob.style.cssText = inactiveCss;
                    } else {
                        mob.style.cssText = activeCss;
                        desk.style.cssText = inactiveCss;
                    }
                }
                function fpvLaunch() {
                    const url = '{{ url('/?preview=1') }}';
                    if (_fpvMode === 'mobile') {
                        window.open(url, 'PreviewMobile', 'width=390,height=844,resizable=yes,scrollbars=yes');
                    } else {
                        window.open(url, '_blank');
                    }
                }

                async function submitDashboardWaForm(event) {
                    event.preventDefault();
                    const formEl = event.target;
                    const inputEl = document.getElementById('dashboard-wa-input');
                    const btnEl = document.getElementById('dashboard-wa-submit');
                    const feedbackEl = document.getElementById('dashboard-wa-feedback');
                    if (!formEl || !inputEl) return false;

                    const link = inputEl.value.trim();
                    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                    const csrf = window.csrfToken || (csrfMeta ? csrfMeta.getAttribute('content') : '');
                    const origText = btnEl ? btnEl.textContent : 'Simpan Tautan WA';

                    if (btnEl) {
                        btnEl.disabled = true;
                        btnEl.textContent = 'Menyimpan...';
                    }
                    if (feedbackEl) {
                        feedbackEl.className = 'hidden mt-3 px-4 py-2.5 rounded-xl text-xs font-bold';
                        feedbackEl.removeAttribute('style');
                    }

                    try {
                        const res = await fetch(formEl.action, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest',
                                ...(csrf ? { 'X-CSRF-TOKEN': csrf } : {}),
                            },
                            body: JSON.stringify({ whatsapp_link: link }),
                        });
                        const data = await res.json().catch(() => ({}));
                        if (res.ok && data.success) {
                            if (data.whatsapp_link) inputEl.value = data.whatsapp_link;
                            if (feedbackEl) {
                                feedbackEl.textContent = '✓ ' + (data.message || 'Tautan grup WhatsApp berhasil diperbarui!');
                                feedbackEl.className = 'mt-3 px-4 py-2.5 rounded-xl text-xs font-bold border';
                                feedbackEl.style.cssText = 'background:#ecfdf5;border-color:#a7f3d0;color:#065f46;';
                            }
                        } else {
                            const msg = (data.errors && Object.values(data.errors).flat()[0]) || data.message || 'Gagal memperbarui tautan WhatsApp.';
                            if (feedbackEl) {
                                feedbackEl.textContent = '⚠ ' + msg;
                                feedbackEl.className = 'mt-3 px-4 py-2.5 rounded-xl text-xs font-bold border';
                                feedbackEl.style.cssText = 'background:#fff1f2;border-color:#fecdd3;color:#be123c;';
                            }
                        }
                    } catch (err) {
                        if (feedbackEl) {
                            feedbackEl.textContent = '⚠ Terjadi gangguan jaringan saat menyimpan tautan WhatsApp.';
                            feedbackEl.className = 'mt-3 px-4 py-2.5 rounded-xl text-xs font-bold border';
                            feedbackEl.style.cssText = 'background:#fff1f2;border-color:#fecdd3;color:#be123c;';
                        }
                    } finally {
                        if (btnEl) {
                            btnEl.disabled = false;
                            btnEl.textContent = origText;
                        }
                    }
                    return false;
                }

                // Fallback jika dini.blade.php tidak termuat atau modal dipanggil independen
                if (typeof window.openRoleDeniedModal === 'undefined') {
                    window.openRoleDeniedModal = function(menuTitle, allowedRoles) {
                        const modal = document.getElementById('roleDeniedModal');
                        if (modal) {
                            const titleEl = document.getElementById('deniedMenuTitle');
                            const listEl = document.getElementById('deniedAllowedRolesList');
                            if (titleEl) titleEl.textContent = `"${menuTitle}"`;
                            if (listEl && allowedRoles && allowedRoles.length > 0) {
                                listEl.innerHTML = '';
                                allowedRoles.forEach(r => {
                                    const pill = document.createElement('span');
                                    pill.className = 'role-pill';
                                    pill.innerHTML = `<svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="width:12px;height:12px;display:inline-block;margin-right:4px;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>${r}`;
                                    listEl.appendChild(pill);
                                });
                            }
                            modal.classList.add('active');
                            const backdrop = document.getElementById('roleDeniedBackdrop');
                            if (backdrop) backdrop.classList.add('active');
                            document.body.style.overflow = 'hidden';
                            return;
                        }

                        if (typeof Swal !== 'undefined') {
                            let roleHtml = '<div style="display:flex;flex-wrap:wrap;gap:6px;justify-content:center;margin-top:12px;">';
                            (allowedRoles || []).forEach(r => {
                                roleHtml += `<span style="background:rgba(225,29,72,0.1);color:#be123c;border:1px solid rgba(225,29,72,0.25);border-radius:9999px;padding:4px 10px;font-size:11px;font-weight:600;">${r}</span>`;
                            });
                            roleHtml += '</div>';

                            Swal.fire({
                                icon: 'warning',
                                title: '<span style="color:#e2e8f0;font-size:18px;font-weight:700;">Akses Modul Terbatas</span>',
                                html: `<p style="color:#cbd5e1;font-size:13px;line-height:1.5;">Anda tidak memiliki otoritas untuk mengakses modul <b>${menuTitle}</b>.</p><p style="color:#94a3b8;font-size:11px;margin-top:10px;text-transform:uppercase;letter-spacing:0.05em;font-weight:700;">Role Yang Memiliki Akses:</p>${roleHtml}`,
                                background: '#5f1319',
                                confirmButtonColor: '#be123c',
                                confirmButtonText: 'Saya Mengerti',
                                customClass: {
                                    popup: 'rounded-2xl border border-rose-800/40 shadow-2xl'
                                }
                            });
                        } else {
                            alert(`Akses Terbatas: Anda tidak memiliki akses ke modul "${menuTitle}".`);
                        }
                    };
                }
            </script>
        @endauth
    </div>
</section>
