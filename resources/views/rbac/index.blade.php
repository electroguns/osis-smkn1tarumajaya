<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Matriks Hak Akses Semua Jabatan - OSIS SMKN 1 Tarumajaya</title>
    @vite('resources/css/app.css')
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .liquid-glass-card {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.92);
            box-shadow: 0 20px 50px -12px rgba(190, 18, 60, 0.08);
        }
        .rbac-pill {
            width: 136px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 0 8px;
            border-radius: 9999px;
            font-size: 10.5px;
            line-height: 1;
            white-space: nowrap;
            transition: transform 0.15s ease, box-shadow 0.15s ease, opacity 0.2s ease;
            cursor: pointer;
        }
        .rbac-pill:hover {
            transform: translateY(-1px) scale(1.02);
        }
        .rbac-dimmed {
            opacity: 0.34;
        }
        .rbac-col-active {
            background-color: rgba(255, 241, 242, 0.92) !important;
            box-shadow: inset 2px 0 0 #e11d48, inset -2px 0 0 #e11d48;
        }
        .rbac-th-active {
            background: linear-gradient(180deg, #e11d48 0%, #9f1239 100%) !important;
            box-shadow: inset 0 -3px 0 #fde047, 0 4px 14px rgba(225, 29, 72, 0.35);
        }
        .rbac-row-active > td {
            background-color: rgba(255, 241, 242, 0.65);
        }
        .rbac-row-active > td:first-child {
            background-color: #fff1f2 !important;
            box-shadow: inset 4px 0 0 #e11d48, 3px 0 8px rgba(0, 0, 0, 0.05);
        }
        .rbac-pill-ring {
            outline: 2px solid #e11d48;
            outline-offset: 2px;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('scrollbar.css') }}">
</head>

<body class="min-h-screen bg-gradient-to-br from-rose-100 via-slate-50 to-pink-50 bg-fixed font-[Plus_Jakarta_Sans] antialiased text-slate-800">

    {{-- Pemanggilan Komponen Navigasi Samping --}}
    @include('dini')

    @php
        $renderRoleIcon = function (string $iconType, string $classes = 'w-4 h-4') {
            return match ($iconType) {
                // Ketua OSIS: Mahkota
                'ketua' => '<svg class="' . $classes . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 18h18l-1.5-10-4.5 4-3-6-3 6-4.5-4L3 18z"/><path d="M5 21h14"/></svg>',
                // Wakil Ketua: Perisai Bintang
                'wakil' => '<svg class="' . $classes . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m12 8 1.2 2.4 2.6.4-1.9 1.8.5 2.6-2.4-1.3-2.4 1.3.5-2.6-1.9-1.8 2.6-.4z"/></svg>',
                // Sekretaris: Dokumen & Pena
                'sekretaris' => '<svg class="' . $classes . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
                // Bendahara: Dompet Keuangan
                'bendahara' => '<svg class="' . $classes . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12V7H5a2 2 0 0 1 0-4h14v4"/><path d="M3 5v14a2 2 0 0 0 2 2h16v-5"/><path d="M18 12a2 2 0 0 0 0 4h4v-4Z"/></svg>',
                // Semua Ketua Divisi (Kadiv): Logo Pimpinan Divisi yang SAMA untuk keempat Kadiv
                'kadiv' => '<svg class="' . $classes . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/><path d="m9 14 2 2 4-4"/></svg>',
                // Semua Anggota Divisi: Logo Staf Anggota yang seragam
                default => '<svg class="' . $classes . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
            };
        };

        $whatsappHolders = [
            ['key' => 'ketua', 'tier' => 'full', 'label' => 'Kendali Tautan', 'desc' => 'Mengubah tautan grup & buka/tutup daftar kapan saja.'],
            ['key' => 'wakil', 'tier' => 'manage', 'label' => 'Ubah Tautan', 'desc' => 'Mengubah tautan grup & status pendaftaran kapan saja.'],
            ['key' => 'sekretaris', 'tier' => 'manage', 'label' => 'Ubah Tautan', 'desc' => 'Penanggung jawab teknis tautan pendaftaran OSIS.'],
            ['key' => 'ketua_divisi_humas', 'tier' => 'scope', 'label' => 'Ubah Tautan', 'desc' => 'Pengelola komunikasi dan alur calon anggota baru.'],
        ];
    @endphp

    <div class="relative overflow-hidden py-8 sm:py-12">
        {{-- Pencahayaan Latar --}}
        <div class="absolute top-10 left-1/4 w-[500px] h-[500px] bg-rose-500/10 rounded-full blur-[140px] pointer-events-none -z-10"></div>
        <div class="absolute bottom-10 right-1/4 w-[450px] h-[450px] bg-[#571319]/10 rounded-full blur-[140px] pointer-events-none -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">

            {{-- Navigasi & Tombol Kembali --}}
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <nav class="flex items-center gap-2 text-xs font-semibold text-slate-500">
                    <a href="{{ url('/') }}" class="hover:text-rose-600 transition flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dasbor Utama</span>
                    </a>
                    <span>/</span>
                    <span class="text-rose-700 font-bold">Matriks Hak Akses</span>
                </nav>

                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 hover:text-rose-700 hover:border-rose-300 text-xs font-bold shadow-sm transition hover:shadow">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    <span>Kembali ke Dasbor Utama</span>
                </a>
            </div>

            {{-- Header Halaman Matriks Hak Akses --}}
            <div class="liquid-glass-card rounded-[2.5rem] p-6 sm:p-10 mb-8 border border-white shadow-xl relative overflow-hidden">
                <div class="absolute -top-24 -right-24 w-80 h-80 bg-gradient-to-br from-rose-500/20 via-pink-400/10 to-transparent rounded-full blur-3xl pointer-events-none"></div>

                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
                    <div class="max-w-3xl">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-rose-100 border border-rose-200 text-rose-800 text-[11px] font-black tracking-widest uppercase mb-3 shadow-sm">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-600 animate-pulse"></span>
                            <span>Panel Khusus Ketua OSIS</span>
                        </div>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                            Matriks Hak Akses &amp; Wewenang Seluruh Jabatan
                        </h1>
                        <p class="text-slate-600 text-sm sm:text-base mt-2.5 leading-relaxed">
                            Peta wewenang operasional menyeluruh untuk <strong>12 Jabatan Resmi Kepengurusan OSIS SMKN 1 Tarumajaya</strong>. Tekan salah satu jabatan atau nama fitur pada tabel untuk menyorot izin dan membaca artinya.
                        </p>
                    </div>
                </div>
            </div>

            {{-- ================= SOROTAN KHUSUS: PENGELOLA TAUTAN WHATSAPP ================= --}}
            <div class="liquid-glass-card rounded-[2.5rem] p-6 sm:p-8 mb-8 border border-emerald-200/80 bg-gradient-to-r from-emerald-500/[0.04] via-teal-500/[0.02] to-white/90 shadow-xl">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6 pb-4 border-b border-emerald-100">
                    <div class="flex items-center gap-3.5">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-teal-700 text-white flex items-center justify-center shrink-0 shadow-md">
                            <span class="text-2xl">📱</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 border border-emerald-200">
                                Otoritas Integrasi WhatsApp
                            </span>
                            <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-1">
                                Siapa Saja yang Bisa Menambahkan atau Mengubah Tautan WhatsApp?
                            </h2>
                        </div>
                    </div>

                    <span class="text-xs font-bold px-3 py-1 rounded-full bg-white border border-emerald-200 text-emerald-800 shadow-sm self-start md:self-auto">
                        4 Jabatan Diberikan Izin
                    </span>
                </div>

                <p class="text-xs sm:text-sm text-slate-600 mb-6 leading-relaxed">
                    Fitur ini dipakai untuk memperbarui tautan undangan grup WhatsApp resmi pada formulir pendaftaran calon pengurus OSIS. Berdasarkan aturan pengendali sistem, hanya <strong>4 jabatan berikut</strong> yang memiliki hak akses:
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach ($whatsappHolders as $wa)
                        @php
                            $rMeta = $roles[$wa['key']];
                            $tMeta = $tiers[$wa['tier']];
                        @endphp
                        <button type="button" onclick="selectRbacRole('{{ $wa['key'] }}')"
                            class="text-left p-4 rounded-2xl bg-white border border-emerald-200 hover:border-rose-400 shadow-sm hover:shadow-md flex items-start gap-3 transition cursor-pointer group">
                            <span class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-700 group-hover:bg-rose-600 group-hover:text-white transition flex items-center justify-center shrink-0">
                                {!! $renderRoleIcon($rMeta['icon_type'], 'w-4 h-4') !!}
                            </span>
                            <div class="min-w-0">
                                <div class="text-[10px] font-black uppercase text-emerald-700">{{ $rMeta['badge'] }}</div>
                                <div class="font-black text-slate-900 text-sm">{{ $rMeta['name'] }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">{{ $wa['desc'] }}</div>
                                <span class="mt-2 rbac-pill {{ $tMeta['pill_class'] }}">
                                    <span>{{ $tMeta['symbol'] }}</span>
                                    <span>{{ $wa['label'] }}</span>
                                </span>
                            </div>
                        </button>
                    @endforeach
                </div>

                <div class="mt-4 p-3 rounded-xl bg-slate-100/80 border border-slate-200 flex items-center justify-between text-[11px] text-slate-600">
                    <span class="font-medium">
                        🚫 <strong>Jabatan Lainnya (Bendahara, Kadiv Agama, Kadiv Olahraga, Kadiv Seni &amp; Media, serta seluruh Anggota Divisi)</strong>: Akses otomatis terkunci (ditolak server 403).
                    </span>
                    <span class="font-mono text-emerald-700 font-bold hidden sm:inline">POST /admin/osis/whatsapp-link</span>
                </div>
            </div>

            {{-- ================= PANEL LEGENDA & ARTI IKON (URUTAN DARI PALING TEBAL) ================= --}}
            <div class="liquid-glass-card rounded-[2.5rem] p-6 sm:p-8 mb-8 border border-white shadow-xl">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-slate-200/70">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded-full bg-rose-100 text-rose-800 border border-rose-200">
                            Panduan Membaca Matriks
                        </span>
                        <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight mt-1">
                            Legenda Ikon, Warna, dan Arti Tingkat Wewenang
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Disusun berurutan dari <strong>warna paling tebal (prioritas tertinggi / paling penting)</strong> hingga paling pudar.
                        </p>
                    </div>
                    <span class="text-[11px] font-bold px-3 py-1.5 rounded-full bg-slate-900 text-white self-start sm:self-auto">
                        Tebal = Paling Penting
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3.5">
                    @foreach ($tiers as $tKey => $tInfo)
                        <div class="p-4 rounded-2xl border bg-white/95 border-slate-200/90 flex flex-col justify-between gap-2.5 shadow-sm">
                            <div class="space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wide text-slate-500">{{ $loop->iteration }}. {{ $tInfo['importance'] }}</span>
                                </div>
                                <div>
                                    <span class="rbac-pill {{ $tInfo['pill_class'] }}" style="cursor:default; transform:none;">
                                        <span>{{ $tInfo['symbol'] }}</span>
                                        @if ($tKey !== 'locked')
                                            <span>{{ $tInfo['name'] }}</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="text-xs font-black text-slate-900">
                                    Ikon {{ $tInfo['symbol'] }} : {{ $tInfo['name'] }}
                                </div>
                                <p class="text-[11px] text-slate-600 leading-relaxed">
                                    {{ $tInfo['meaning'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Penjelasan Perbedaan Khusus Bendahara & Logo Jabatan --}}
                <div class="mt-4 grid grid-cols-1 lg:grid-cols-2 gap-3">
                    <div class="p-3.5 rounded-2xl bg-gradient-to-r from-indigo-50 via-amber-50/70 to-white border border-amber-200 text-xs text-slate-700 leading-relaxed">
                        <strong class="text-slate-900">Catatan Akses Bendahara:</strong>
                        Bendahara memegang <span class="font-bold text-rose-800">★ Kendali Kas</span> pada Infaq Keuangan (verifikasi tahap 1), <span class="font-bold text-emerald-800">✓ Kelola Dokumen</span> pada Pelacakan Dokumen, dan <span class="font-bold text-amber-800">⊙ Tinjau/Lihat Inti</span> pada Calon OSIS, Struktur Inti, Berita, Arsip, serta Agenda — warnanya dibedakan tegas agar tidak tertukar dengan status terkunci (<span class="font-bold text-slate-500">✕</span>).
                    </div>
                    <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-700 leading-relaxed flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-rose-100 text-rose-700 flex items-center justify-center shrink-0">
                            {!! $renderRoleIcon('kadiv', 'w-5 h-5') !!}
                        </span>
                        <div>
                            <strong class="text-slate-900">Penyeragaman Logo Jabatan:</strong>
                            Seluruh <strong>4 Ketua Divisi</strong> memakai logo lencana kepemimpinan divisi yang sama, dan seluruh <strong>4 Anggota Divisi</strong> memakai logo staf yang seragam, sementara Jabatan Inti (Ketua, Wakil, Sekretaris, Bendahara) memiliki logo masing-masing.
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= TABEL MATRIKS HAK AKSES 12 JABATAN RESMI ================= --}}
            <div class="liquid-glass-card rounded-[2.5rem] p-6 sm:p-10 mb-8 border border-white shadow-xl">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 pb-4 border-b border-slate-200/70">
                    <div>
                        <div class="inline-flex items-center gap-2 text-xs font-black text-slate-800 uppercase tracking-wider mb-1">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-600"></span>
                            <span>Pemetaan Interaktif 12 Jabatan × 12 Modul</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">
                            Tabel Matriks Hak Akses 12 Jabatan Resmi Kepengurusan
                        </h2>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                        <span class="px-3 py-1 rounded-full bg-rose-50 text-rose-700 border border-rose-200">12 Jabatan Resmi</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200">12 Modul Sistem</span>
                        <button type="button" id="rbac-reset-btn" onclick="resetRbacHighlight()"
                            class="hidden px-3 py-1 rounded-full bg-rose-600 text-white hover:bg-rose-700 shadow-sm transition cursor-pointer">
                            ✕ Atur Ulang Sorotan
                        </button>
                    </div>
                </div>

                {{-- Pemilih Cepat Jabatan (Klik untuk Highlight Kolom + Fitur Terkait) --}}
                <div class="mb-5">
                    <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-2.5">
                        Tekan Jabatan untuk Menyorot Role &amp; Fitur yang Bisa Diakses:
                    </div>
                    <div class="flex flex-wrap gap-2" id="rbac-role-chips">
                        @foreach ($roles as $rKey => $rMeta)
                            <button type="button" data-role-chip="{{ $rKey }}" onclick="selectRbacRole('{{ $rKey }}')"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold bg-white border border-slate-200 text-slate-700 hover:border-rose-400 hover:text-rose-700 shadow-sm transition cursor-pointer">
                                <span class="text-rose-700 shrink-0">{!! $renderRoleIcon($rMeta['icon_type'], 'w-3.5 h-3.5') !!}</span>
                                <span>{{ $rMeta['short'] }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- Panel Ringkasan Dinamis Saat Role / Fitur / Sel Dipilih --}}
                <div id="rbac-inspector-panel" class="hidden mb-6 p-5 rounded-3xl bg-gradient-to-r from-rose-50/90 via-white to-amber-50/50 border-2 border-rose-200 shadow-md">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 mb-3 border-b border-rose-200/70">
                        <div class="flex items-center gap-3">
                            <div id="inspector-icon" class="w-10 h-10 rounded-2xl bg-rose-700 text-white flex items-center justify-center shrink-0 shadow"></div>
                            <div>
                                <div id="inspector-kicker" class="text-[10px] font-black uppercase tracking-widest text-rose-700"></div>
                                <h3 id="inspector-title" class="text-base sm:text-lg font-black text-slate-900"></h3>
                                <p id="inspector-subtitle" class="text-xs text-slate-600"></p>
                            </div>
                        </div>
                        <button type="button" onclick="resetRbacHighlight()"
                            class="self-start sm:self-auto px-3 py-1.5 rounded-xl bg-white border border-rose-200 text-rose-700 hover:bg-rose-600 hover:text-white text-xs font-bold transition cursor-pointer">
                            Tutup Sorotan
                        </button>
                    </div>
                    <div id="inspector-body" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5 text-xs"></div>
                </div>

                {{-- Tabel Responsif Scroll Horizontal --}}
                <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-sm bg-white">
                    <table id="rbac-matrix-table" class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-gradient-to-r from-rose-950 via-[#571319] to-rose-950 text-white font-black uppercase tracking-wider text-[10.5px]">
                                <th class="py-4 px-4 sticky left-0 z-30 bg-[#571319] min-w-[235px] shadow-[3px_0_8px_rgba(0,0,0,0.18)]">
                                    <div>Modul / Fitur Sistem</div>
                                    <div class="text-[9px] font-normal normal-case tracking-normal text-rose-200 mt-0.5">Klik fitur atau jabatan untuk menyorot</div>
                                </th>
                                @foreach ($roles as $rKey => $rMeta)
                                    <th data-role-col="{{ $rKey }}" onclick="selectRbacRole('{{ $rKey }}')"
                                        title="Klik untuk menyorot semua hak akses {{ $rMeta['name'] }}"
                                        class="py-3.5 px-2.5 min-w-[148px] text-center border-l border-rose-800/60 cursor-pointer hover:bg-rose-800/70 transition select-none {{ str_starts_with($rKey, 'ketua_divisi_') ? 'bg-rose-900/40' : '' }}">
                                        <div class="flex flex-col items-center gap-1.5">
                                            <span class="w-7 h-7 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center text-white shadow-sm">
                                                {!! $renderRoleIcon($rMeta['icon_type'], 'w-4 h-4') !!}
                                            </span>
                                            <span class="leading-tight">{{ $rMeta['short'] }}</span>
                                            <span class="text-[9px] font-semibold normal-case tracking-normal text-rose-200/90">{{ $rMeta['badge'] }}</span>
                                        </div>
                                    </th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                            @foreach ($modules as $mod)
                                <tr data-feature-row="{{ $mod['id'] }}"
                                    class="hover:bg-slate-50/90 transition {{ !empty($mod['highlight_row']) ? 'bg-emerald-50/25' : ($loop->even ? 'bg-slate-50/30' : '') }}">
                                    <td onclick="selectRbacFeature('{{ $mod['id'] }}')"
                                        title="Klik untuk menyorot jabatan yang mengakses {{ $mod['title'] }}"
                                        class="py-3.5 px-4 font-bold text-slate-900 sticky left-0 {{ !empty($mod['highlight_row']) ? 'bg-emerald-50/95' : 'bg-white' }} z-20 shadow-[3px_0_8px_rgba(0,0,0,0.04)] cursor-pointer hover:bg-rose-50/80 transition">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-7 h-7 rounded-lg {{ $mod['icon_bg'] }} font-black flex items-center justify-center text-xs shrink-0">
                                                {{ $mod['icon'] }}
                                            </span>
                                            <div>
                                                <div class="text-xs font-black">{{ $mod['title'] }}</div>
                                                <div class="text-[10px] text-slate-500 font-normal">{{ $mod['subtitle'] }}</div>
                                            </div>
                                        </div>
                                    </td>

                                    @foreach ($roles as $rKey => $rMeta)
                                        @php
                                            $perm = $mod['permissions'][$rKey];
                                            $tierKey = $perm['tier'];
                                            $tierInfo = $tiers[$tierKey];
                                            $isLocked = $tierKey === 'locked';
                                        @endphp
                                        <td data-role-col="{{ $rKey }}" data-tier="{{ $tierKey }}"
                                            class="py-3 px-2.5 text-center border-l border-slate-100 {{ str_starts_with($rKey, 'ketua_divisi_') ? 'bg-slate-50/40' : '' }}">
                                            <button type="button"
                                                onclick="inspectRbacCell('{{ $mod['id'] }}', '{{ $rKey }}', this)"
                                                title="{{ $rMeta['name'] }} — {{ $mod['title'] }}: {{ $perm['meaning'] }}"
                                                class="rbac-pill {{ $tierInfo['pill_class'] }}">
                                                <span class="{{ $isLocked ? 'text-xs font-black' : '' }}">{{ $tierInfo['symbol'] }}</span>
                                                @if (!$isLocked)
                                                    <span>{{ $perm['label'] }}</span>
                                                @endif
                                            </button>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Catatan Kaki Ringkas --}}
                <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-slate-200/90 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-600">
                    <div class="flex flex-wrap items-center gap-4">
                        <span class="font-bold text-slate-800">Keterangan Simbol:</span>
                        <span><strong class="text-rose-900">★</strong> Kendali Penuh (Paling Penting)</span>
                        <span><strong class="text-emerald-800">✓</strong> Akses Kelola Penuh / Divisi</span>
                        <span><strong class="text-amber-800">⊙</strong> Tinjau / Lihat / Draf Terbatas</span>
                        <span><strong class="text-slate-500">✕</strong> Terkunci</span>
                    </div>
                    <div class="text-[11px] text-slate-500 font-semibold italic">
                        * Seluruh aturan hak akses diproteksi langsung di level pengendali &amp; perantara server Laravel.
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const RBAC_ROLES = @json($roles);
        const RBAC_TIERS = @json($tiers);
        const RBAC_MODULES = @json($modules);

        const ROLE_SVGS = {
            ketua: `{!! $renderRoleIcon('ketua', 'w-5 h-5') !!}`,
            wakil: `{!! $renderRoleIcon('wakil', 'w-5 h-5') !!}`,
            sekretaris: `{!! $renderRoleIcon('sekretaris', 'w-5 h-5') !!}`,
            bendahara: `{!! $renderRoleIcon('bendahara', 'w-5 h-5') !!}`,
            kadiv: `{!! $renderRoleIcon('kadiv', 'w-5 h-5') !!}`,
            anggota: `{!! $renderRoleIcon('anggota', 'w-5 h-5') !!}`,
        };

        let activeRoleKey = null;
        let activeFeatureId = null;

        function clearVisualStates() {
            document.querySelectorAll('[data-role-col]').forEach(el => {
                el.classList.remove('rbac-col-active', 'rbac-th-active', 'rbac-dimmed');
            });
            document.querySelectorAll('[data-feature-row]').forEach(row => {
                row.classList.remove('rbac-row-active', 'rbac-dimmed');
            });
            document.querySelectorAll('[data-role-chip]').forEach(chip => {
                chip.classList.remove('bg-rose-600', 'text-white', 'border-rose-600', 'ring-2', 'ring-rose-300');
                chip.classList.add('bg-white', 'text-slate-700', 'border-slate-200');
                const iconSpan = chip.querySelector('span:first-child');
                if (iconSpan) {
                    iconSpan.classList.add('text-rose-700');
                    iconSpan.classList.remove('text-white');
                }
            });
            document.querySelectorAll('.rbac-pill-ring').forEach(p => p.classList.remove('rbac-pill-ring'));
        }

        function resetRbacHighlight() {
            activeRoleKey = null;
            activeFeatureId = null;
            clearVisualStates();
            const panel = document.getElementById('rbac-inspector-panel');
            const resetBtn = document.getElementById('rbac-reset-btn');
            if (panel) panel.classList.add('hidden');
            if (resetBtn) resetBtn.classList.add('hidden');
        }

        function selectRbacRole(roleKey) {
            if (activeRoleKey === roleKey && !activeFeatureId) {
                resetRbacHighlight();
                return;
            }
            activeRoleKey = roleKey;
            activeFeatureId = null;
            clearVisualStates();

            const role = RBAC_ROLES[roleKey];
            if (!role) return;

            // Highlight chip terpilih
            const chip = document.querySelector(`[data-role-chip="${roleKey}"]`);
            if (chip) {
                chip.classList.remove('bg-white', 'text-slate-700', 'border-slate-200');
                chip.classList.add('bg-rose-600', 'text-white', 'border-rose-600', 'ring-2', 'ring-rose-300');
                const iconSpan = chip.querySelector('span:first-child');
                if (iconSpan) {
                    iconSpan.classList.remove('text-rose-700');
                    iconSpan.classList.add('text-white');
                }
            }

            // Sorot kolom role dan redupkan kolom lainnya
            document.querySelectorAll('#rbac-matrix-table [data-role-col]').forEach(cell => {
                if (cell.dataset.roleCol === roleKey) {
                    cell.classList.add(cell.tagName === 'TH' ? 'rbac-th-active' : 'rbac-col-active');
                } else {
                    cell.classList.add('rbac-dimmed');
                }
            });

            // Sorot baris fitur yang bisa diakses role ini, redupkan yang terkunci
            const counts = { full: 0, manage: 0, scope: 0, limited: 0, locked: 0 };
            const cardsHtml = [];

            RBAC_MODULES.forEach(mod => {
                const perm = mod.permissions[roleKey];
                const tier = RBAC_TIERS[perm.tier];
                counts[perm.tier]++;

                const row = document.querySelector(`tr[data-feature-row="${mod.id}"]`);
                if (row) {
                    if (perm.tier === 'locked') {
                        row.classList.add('rbac-dimmed');
                    } else {
                        row.classList.add('rbac-row-active');
                    }
                }

                if (perm.tier !== 'locked') {
                    cardsHtml.push(`
                        <div class="p-3 rounded-2xl border ${tier.summary_class} flex flex-col gap-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-black text-xs">${mod.icon} ${mod.title}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black border border-current/20 bg-white/85 text-slate-900 shrink-0">${tier.symbol} ${perm.label}</span>
                            </div>
                            <p class="text-[11px] opacity-90 leading-snug">${perm.meaning}</p>
                        </div>
                    `);
                }
            });

            // Tampilkan panel ringkasan
            const panel = document.getElementById('rbac-inspector-panel');
            const resetBtn = document.getElementById('rbac-reset-btn');
            document.getElementById('inspector-icon').innerHTML = ROLE_SVGS[role.icon_type] || ROLE_SVGS.anggota;
            document.getElementById('inspector-kicker').textContent = `${role.category} • ${role.level}`;
            document.getElementById('inspector-title').textContent = `Sorotan Hak Akses: ${role.name}`;
            document.getElementById('inspector-subtitle').textContent =
                `${counts.full} Kendali Penuh (★) • ${counts.manage + counts.scope} Akses Kelola (✓) • ${counts.limited} Tinjau/Terbatas (⊙) • ${counts.locked} Terkunci (✕)`;
            document.getElementById('inspector-body').innerHTML = cardsHtml.join('');

            panel.classList.remove('hidden');
            resetBtn.classList.remove('hidden');
        }

        function selectRbacFeature(featureId) {
            if (activeFeatureId === featureId && !activeRoleKey) {
                resetRbacHighlight();
                return;
            }
            activeFeatureId = featureId;
            activeRoleKey = null;
            clearVisualStates();

            const mod = RBAC_MODULES.find(m => m.id === featureId);
            if (!mod) return;

            document.querySelectorAll('tr[data-feature-row]').forEach(row => {
                if (row.dataset.featureRow === featureId) {
                    row.classList.add('rbac-row-active');
                } else {
                    row.classList.add('rbac-dimmed');
                }
            });

            const cardsHtml = [];
            Object.entries(RBAC_ROLES).forEach(([rKey, rMeta]) => {
                const perm = mod.permissions[rKey];
                const tier = RBAC_TIERS[perm.tier];
                if (perm.tier === 'locked') {
                    document.querySelectorAll(`#rbac-matrix-table [data-role-col="${rKey}"]`).forEach(el => el.classList.add('rbac-dimmed'));
                } else {
                    cardsHtml.push(`
                        <div class="p-3 rounded-2xl border ${tier.summary_class} flex flex-col gap-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-black text-xs flex items-center gap-1.5">
                                    <span>${ROLE_SVGS[rMeta.icon_type] || ''}</span>
                                    <span>${rMeta.short}</span>
                                </span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black border border-current/20 bg-white/85 text-slate-900 shrink-0">${tier.symbol} ${perm.label}</span>
                            </div>
                            <p class="text-[11px] opacity-90 leading-snug">${perm.meaning}</p>
                        </div>
                    `);
                }
            });

            const panel = document.getElementById('rbac-inspector-panel');
            const resetBtn = document.getElementById('rbac-reset-btn');
            document.getElementById('inspector-icon').innerHTML = `<span class="text-lg font-black">${mod.icon}</span>`;
            document.getElementById('inspector-kicker').textContent = 'Sorotan Fitur / Modul Sistem';
            document.getElementById('inspector-title').textContent = `${mod.title} — ${mod.subtitle}`;
            document.getElementById('inspector-subtitle').textContent = `Menampilkan ${cardsHtml.length} jabatan yang memiliki izin akses serta artinya.`;
            document.getElementById('inspector-body').innerHTML = cardsHtml.join('');

            panel.classList.remove('hidden');
            resetBtn.classList.remove('hidden');
        }

        function inspectRbacCell(featureId, roleKey, btnEl) {
            if (activeRoleKey !== roleKey || activeFeatureId) {
                selectRbacRole(roleKey);
            } else {
                document.querySelectorAll('.rbac-pill-ring').forEach(p => p.classList.remove('rbac-pill-ring'));
            }
            if (btnEl) {
                btnEl.classList.add('rbac-pill-ring');
            }
            const mod = RBAC_MODULES.find(m => m.id === featureId);
            const role = RBAC_ROLES[roleKey];
            if (mod && role) {
                const perm = mod.permissions[roleKey];
                const tier = RBAC_TIERS[perm.tier];
                document.getElementById('inspector-subtitle').innerHTML =
                    `<strong class="text-rose-800">[${role.name} → ${mod.title}: ${tier.symbol} ${perm.label || 'Terkunci'}]</strong> ${perm.meaning}`;
            }
        }
    </script>

</body>
</html>
