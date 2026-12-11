@extends('layouts.app')

@section('title', 'Platform Briefing Pagi & Sore')
@section('subtitle', 'Media pembinaan rutin: rencana kerja harian, pelaporan progres, kendala & evaluasi mentor')

@push('styles')
<style>
    .briefing-split {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        margin-bottom: 28px;
    }

    .briefing-card {
        border-radius: var(--radius-lg);
        background: var(--card);
        border: 1px solid var(--line);
        box-shadow: var(--shadow);
        padding: 24px;
        position: relative;
        overflow: hidden;
    }

    .briefing-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; height: 3.5px;
    }
    .briefing-pagi::before { background: linear-gradient(90deg, #d97706, #f59e0b); }
    .briefing-sore::before { background: linear-gradient(90deg, #166b51, #10b981); }

    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(7, 25, 20, 0.6);
        backdrop-filter: blur(8px);
        z-index: 100;
        overflow-y: auto;
        padding: 40px 20px;
    }

    .modal-dialog {
        background: #ffffff;
        border-radius: var(--radius-xl);
        max-width: 520px;
        width: 100%;
        margin: 40px auto;
        padding: 28px;
        box-shadow: 0 24px 48px -12px rgba(7, 25, 20, 0.25);
        border: 1px solid var(--line);
        position: relative;
    }

    @media (max-width: 900px) {
        .briefing-split { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')

@if (auth()->user()->role === 'mahasiswa')
    <!-- TAMPILAN MAHASISWA: FORM BRIEFING PAGI & SORE -->
    <div class="briefing-split">

        <!-- 1. FORM BRIEFING PAGI -->
        <div class="briefing-card briefing-pagi">
            <div class="card-head">
                <div>
                    <h2 style="font-size:18px;"><i class="bi bi-sun-fill text-warning me-2"></i>Briefing Pagi: Rencana Kerja</h2>
                    <p class="lead" style="font-size:12.5px; margin-top:2px;">Tuliskan target prioritas dan rencana tugas Anda hari ini.</p>
                </div>
                <span class="tag gold">{{ date('d M Y') }}</span>
            </div>

            @if ($briefingPagiHariIni)
                <div style="background:#fffbeb; border:1px solid #fef08a; border-radius:var(--radius); padding:16px; margin-bottom:14px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span class="iv-badge iv-badge-green"><i class="bi bi-check2-circle me-1"></i> Terkirim Pukul {{ substr($briefingPagiHariIni->jam, 0, 5) }} WIB</span>
                        @if ($briefingPagiHariIni->sync_tugas)
                            <span class="iv-badge iv-badge-blue"><i class="bi bi-card-checklist me-1"></i> Tersinkron ke Manajemen Tugas</span>
                        @endif
                    </div>
                    <div style="font-size:13.5px; color:var(--text); white-space:pre-line; line-height:1.6;">
                        <strong>Target Kerja Hari Ini:</strong>
                        {{ $briefingPagiHariIni->rencana_kerja }}
                    </div>

                    @if ($briefingPagiHariIni->checklist_tasks)
                        @php
                            $savedTasks = json_decode($briefingPagiHariIni->checklist_tasks, true) ?? [];
                        @endphp
                        @if(!empty($savedTasks))
                            <div style="margin-top:12px; background:#ffffff; border:1px solid #e2e8f0; border-radius:8px; padding:10px 14px;">
                                <strong style="font-size:12px; color:#475569; display:block; margin-bottom:6px;"><i class="bi bi-check2-square me-1"></i> Checklist Progres Tugas (Trello Card):</strong>
                                <ul style="margin:0; padding-left:18px; font-size:12px; color:#1e293b;">
                                    @foreach($savedTasks as $tItem)
                                        <li>{{ $tItem }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    @endif

                    @if ($briefingPagiHariIni->catatan_mentor)
                        <div style="margin-top:12px; padding:10px 14px; background:#fff; border-radius:8px; border-left:3px solid var(--jade); font-size:12.5px;">
                            <strong><i class="bi bi-chat-dots-fill text-primary me-1"></i> Umpan Balik Mentor:</strong> {{ $briefingPagiHariIni->catatan_mentor }}
                        </div>
                    @endif
                </div>
            @elseif (!$isPagiOpen)
                <!-- Form Tertutup Sesuai Waktu (09:00 - 11:00 WIB) -->
                <div style="background:#fef2f2; border:1.5px solid #fca5a5; border-radius:var(--radius); padding:20px; text-align:center;">
                    <div style="font-size:32px; margin-bottom:8px;"><i class="bi bi-lock-fill text-danger"></i></div>
                    <h3 style="font-size:16px; color:#991b1b; margin-bottom:6px;">
                        {{ $isPagiBelumBuka ? 'Briefing Pagi Belum Dibuka' : 'Waktu Briefing Pagi Telah Ditutup' }}
                    </h3>
                    <p style="font-size:12.5px; color:#7f1d1d; line-height:1.5; margin:0 auto; max-width:420px;">
                        Briefing pagi ditetapkan pada pukul <strong>{{ $pagiMulai ?? '09:00' }} s/d {{ $pagiSelesai ?? '11:00' }} WIB</strong>.
                        @if($isPagiSudahTutup)
                            Lewat dari pukul {{ $pagiSelesai ?? '11:00' }} WIB, formulir tertutup secara otomatis dan <strong>tidak dapat diisi lagi</strong> untuk hari ini.
                        @else
                            Silakan kembali pada pukul {{ $pagiMulai ?? '09:00' }} WIB untuk mengisi rencana kerja Anda.
                        @endif
                    </p>
                    <div style="margin-top:12px;">
                        <span class="iv-badge iv-badge-warn">Jam Sekarang: {{ $jamSekarang }} WIB</span>
                    </div>
                </div>
            @else
                <!-- Form Briefing Pagi Aktif (09:00 - 11:00 WIB) -->
                <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; padding:8px 12px; margin-bottom:14px; display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-size:12px; color:#15803d; font-weight:700;"><i class="bi bi-record-circle-fill text-success me-1"></i> Briefing Pagi Buka ({{ $pagiMulai ?? '09:00' }} – {{ $pagiSelesai ?? '11:00' }} WIB)</span>
                    <span style="font-size:11px; color:#166534;">Batas tutup: {{ $pagiSelesai ?? '11:00' }} WIB</span>
                </div>

                <form method="POST" action="{{ route('mahasiswa.briefing.pagi') }}">
                    @csrf
                    <div class="iv-form-group">
                        <label for="rencana_kerja">Rencana &amp; Target Kerja Hari Ini <span style="color:var(--danger)">*</span></label>
                        <textarea name="rencana_kerja" id="rencana_kerja" required class="iv-input" rows="3" placeholder="Tuliskan target pekerjaan yang akan diselesaikan hari ini..."></textarea>
                    </div>

                    <!-- FITUR CHECKBOX TRELLO: Sinkronisasi ke Manajemen Tugas -->
                    <div style="background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:12px; padding:14px; margin-bottom:16px;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                            <label style="display:flex; align-items:center; gap:8px; cursor:pointer; font-size:13px; font-weight:700; color:var(--text-main); margin:0;">
                                <input type="checkbox" name="sync_tugas" value="1" checked id="checkboxSyncTrello" style="width:16px; height:16px; accent-color:var(--primary);">
                                <span><i class="bi bi-kanban me-1"></i> Otomatis masukkan target ini ke Manajemen Tugas (ala Trello)</span>
                            </label>
                        </div>
                        <p style="font-size:11.5px; color:var(--text-muted); margin:0 0 10px 0; line-height:1.4;">
                            Centang checkbox di atas agar rencana briefing Anda otomatis menjadi Card Tugas baru pada board manajemen tugas Anda.
                        </p>

                        <!-- Sub-Checklist Item Tugas -->
                        <div id="checklistTaskContainer" style="display:flex; flex-direction:column; gap:6px; margin-bottom:8px;">
                            <div style="display:flex; gap:6px;">
                                <span style="font-size:12px; color:var(--text-muted); align-self:center;"><i class="bi bi-check-square"></i></span>
                                <input type="text" name="checklist_tasks[]" class="iv-input" style="padding:6px 10px; font-size:12.5px;" placeholder="Poin tugas 1 (Misal: Desain antarmuka fitur baru)">
                            </div>
                            <div style="display:flex; gap:6px;">
                                <span style="font-size:12px; color:var(--text-muted); align-self:center;"><i class="bi bi-check-square"></i></span>
                                <input type="text" name="checklist_tasks[]" class="iv-input" style="padding:6px 10px; font-size:12.5px;" placeholder="Poin tugas 2 (Misal: Integrasi API dan pengetesan)">
                            </div>
                        </div>
                        <button type="button" onclick="tambahPoinTugas()" style="background:none; border:none; color:var(--primary-dark); font-size:11.5px; font-weight:700; cursor:pointer; padding:2px 0;">
                            <i class="bi bi-plus-circle me-1"></i> Tambah Poin Tugas Lainnya
                        </button>
                    </div>

                    <!-- Checklist Tugas Aktif yang Sedang Dikerjakan -->
                    @if(isset($ongoingTasks) && $ongoingTasks->isNotEmpty())
                        <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px; padding:12px 14px; margin-bottom:16px;">
                            <div style="font-size:12.5px; font-weight:700; color:#1e40af; margin-bottom:6px;">
                                <i class="bi bi-bullseye me-1"></i> Tandai Tugas Berjalan yang Diselesaikan Hari Ini:
                            </div>
                            <div style="display:flex; flex-direction:column; gap:6px;">
                                @foreach($ongoingTasks as $ot)
                                    <label style="display:flex; align-items:center; gap:8px; font-size:12px; color:#1e293b; cursor:pointer;">
                                        <input type="checkbox" name="selesaikan_tugas_ids[]" value="{{ $ot->id }}" style="accent-color:#2563eb;">
                                        <span>{{ $ot->judul_tugas }} <span style="color:var(--text-muted); font-size:11px;">({{ ucfirst($ot->status) }})</span></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="iv-form-group">
                        <label for="catatan">Catatan / Estimasi Waktu (Opsional)</label>
                        <input type="text" name="catatan" id="catatan" class="iv-input" placeholder="Misal: Target selesai pukul 16.00 WIB">
                    </div>

                    <button type="submit" class="btn" style="width:100%; justify-content:center; background:linear-gradient(135deg, #d97706 0%, #b45309 100%);">
                        <i class="bi bi-sun-fill me-1"></i> Kirim Rencana Kerja &amp; Sinkronkan Tugas
                    </button>
                </form>
            @endif
        </div>

        <!-- 2. FORM BRIEFING SORE -->
        <div class="briefing-card briefing-sore">
            <div class="card-head">
                <div>
                    <h2 style="font-size:18px;"><i class="bi bi-moon-stars-fill text-primary me-2"></i>Briefing Sore: Laporan & Kendala</h2>
                    <p class="lead" style="font-size:12.5px; margin-top:2px;">Laporkan hasil pencapaian kerja dan kendala yang dihadapi.</p>
                </div>
                <span class="tag">{{ date('d M Y') }}</span>
            </div>

            @if ($briefingSoreHariIni)
                <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:var(--radius); padding:16px; margin-bottom:14px;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                        <span class="iv-badge iv-badge-green"><i class="bi bi-check2-circle me-1"></i> Terkirim Pukul {{ substr($briefingSoreHariIni->jam, 0, 5) }} WIB</span>
                        @if ($briefingSoreHariIni->nilai_review)
                            <span class="iv-badge iv-badge-blue">Skor Mentor: {{ $briefingSoreHariIni->nilai_review }}/100</span>
                        @endif
                    </div>
                    <div style="font-size:13.5px; color:var(--text); white-space:pre-line; line-height:1.6;">
                        <strong>Hasil Kerja Selesai:</strong>
                        {{ $briefingSoreHariIni->rencana_kerja }}
                    </div>

                    @if ($briefingSoreHariIni->kendala)
                        <div style="margin-top:10px; font-size:13px; color:#b91c1c; background:#fef2f2; padding:8px 12px; border-radius:8px;">
                            <strong><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i> Kendala / Hambatan:</strong> {{ $briefingSoreHariIni->kendala }}
                        </div>
                    @endif

                    @if ($briefingSoreHariIni->catatan_mentor)
                        <div style="margin-top:12px; padding:10px 14px; background:#fff; border-radius:8px; border-left:3px solid var(--jade); font-size:12.5px;">
                            <strong><i class="bi bi-chat-dots-fill text-primary me-1"></i> Umpan Balik Mentor:</strong> {{ $briefingSoreHariIni->catatan_mentor }}
                        </div>
                    @endif
                </div>
            @elseif ($isSoreOpen)
                <form method="POST" action="{{ route('mahasiswa.briefing.sore') }}">
                    @csrf
                    <div class="iv-form-group">
                        <label for="rencana_sore">Ringkasan Hasil Kerja Selesai <span style="color:var(--danger)">*</span></label>
                        <textarea name="rencana_kerja" id="rencana_sore" required class="iv-input" rows="3" placeholder="Jelaskan progres tugas apa saja yang berhasil diselesaikan hari ini..."></textarea>
                    </div>

                    <div class="iv-form-group">
                        <label for="kendala">Kendala / Hambatan Yang Dihadapi</label>
                        <textarea name="kendala" id="kendala" class="iv-input" rows="2" placeholder="Tuliskan jika ada kendala teknis atau kebutuhan bantuan dari mentor..."></textarea>
                    </div>

                    <button type="submit" class="btn" style="width:100%; justify-content:center;">
                        <i class="bi bi-moon-stars-fill me-1"></i> Kirim Laporan Kerja Sore
                    </button>
                </form>
            @elseif ($isSoreBelumBuka)
                <div style="background:#fffbe0; border:1px solid #fef08a; border-radius:var(--radius-lg); padding:20px; text-align:center;">
                    <div style="font-size:36px; margin-bottom:8px;"><i class="bi bi-lock-fill text-muted"></i></div>
                    <h3 style="font-size:15px; font-weight:700; color:#92400e; margin-bottom:6px;">Form Briefing Sore Belum Dibuka</h3>
                    <p style="font-size:13px; color:#b45309; margin-bottom:12px; line-height:1.5;">
                        Pengisian Briefing Sore hanya dapat dilakukan pada jam <strong>{{ $soreMulai ?? '17:00' }} s/d {{ $soreSelesai ?? '19:00' }} WIB</strong>.<br>
                        Waktu sistem saat ini: <strong>{{ $jamSekarang }} WIB</strong>.
                    </p>
                    <span class="iv-badge iv-badge-warn" style="font-weight:600; padding:6px 14px;">
                        <i class="bi bi-clock-history me-1"></i> Dibuka Pukul {{ $soreMulai ?? '17:00' }} - {{ $soreSelesai ?? '19:00' }} WIB
                    </span>
                </div>
            @else
                <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:var(--radius-lg); padding:20px; text-align:center;">
                    <div style="font-size:36px; margin-bottom:8px;"><i class="bi bi-lock-fill text-muted"></i></div>
                    <h3 style="font-size:15px; font-weight:700; color:#991b1b; margin-bottom:6px;">Batas Waktu Briefing Sore Telah Berakhir</h3>
                    <p style="font-size:13px; color:#b91c1c; margin-bottom:12px; line-height:1.5;">
                        Form Briefing Sore telah dikunci untuk hari ini (Batas pengisian <strong>{{ $soreMulai ?? '17:00' }} s/d {{ $soreSelesai ?? '19:00' }} WIB</strong>).<br>
                        Waktu sistem saat ini: <strong>{{ $jamSekarang }} WIB</strong>.
                    </p>
                    <span class="iv-badge iv-badge-danger" style="font-weight:600; padding:6px 14px; background:#fee2e2; color:#991b1b;">
                        <i class="bi bi-slash-circle-fill me-1"></i> Pengisian Ditutup
                    </span>
                </div>
            @endif
        </div>

    </div>

    <!-- Riwayat Briefing Pribadi -->
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Riwayat Catatan Briefing Harian Anda</h2>
                <p class="lead" style="font-size:12.5px; margin-top:2px;">Dokumentasi historis rencana dan progres kerja harian magang</p>
            </div>
            <span class="tag">Arsip Evaluasi</span>
        </div>

        @if ($riwayatPribadi->isEmpty())
            <div class="empty">
                <strong>Belum Ada Arsip Briefing</strong>
                Isi formulir briefing pagi dan sore di atas untuk mendokumentasikan progres magang Anda.
            </div>
        @else
            <div class="iv-table-wrap">
                <table class="iv-table">
                    <thead>
                        <tr>
                            <th>Tanggal & Waktu</th>
                            <th>Sesi</th>
                            <th>Uraian Target / Laporan Kerja</th>
                            <th>Kendala / Hambatan</th>
                            <th>Feedback & Review Mentor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayatPribadi as $rb)
                            <tr>
                                <td>
                                    <strong>{{ $rb->tanggal->format('d M Y') }}</strong>
                                    <div style="font-size:12px; color:var(--muted);">{{ substr($rb->jam, 0, 5) }} WIB</div>
                                </td>
                                <td>
                                    <span class="iv-badge {{ $rb->jenis === 'pagi' ? 'iv-badge-warn' : 'iv-badge-blue' }}">
                                        {!! $rb->jenis === 'pagi' ? '<i class="bi bi-sun-fill text-warning me-1"></i> Pagi' : '<i class="bi bi-moon-stars-fill text-primary me-1"></i> Sore' !!}
                                    </span>
                                </td>
                                <td style="max-width:320px; font-size:13px; line-height:1.5;">
                                    {{ Str::limit($rb->rencana_kerja, 140) }}
                                </td>
                                <td style="max-width:200px; font-size:13px;">
                                    {{ $rb->kendala ? Str::limit($rb->kendala, 100) : '-' }}
                                </td>
                                <td>
                                    @if ($rb->catatan_mentor)
                                        <div style="font-size:12.5px; color:var(--jade); font-weight:600;">{{ $rb->catatan_mentor }}</div>
                                        @if($rb->nilai_review)
                                            <span class="iv-badge iv-badge-green" style="margin-top:2px;">Nilai: {{ $rb->nilai_review }}</span>
                                        @endif
                                    @else
                                        <span style="color:var(--muted); font-size:12px;">Menunggu review</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top:18px;">
                {{ $riwayatPribadi->links() }}
            </div>
        @endif
    </div>

    <!-- Agenda Briefing Tatap Muka -->
    <div class="card" style="margin-top:24px; border-top:4px solid var(--gold);">
        <div class="card-head">
            <div>
                <h2 style="font-size:18px;"><i class="bi bi-megaphone-fill text-warning me-2"></i>Agenda Briefing Tatap Muka</h2>
                <p class="lead" style="font-size:12.5px; margin-top:2px;">Jadwal pemaparan materi, evaluasi sprint, atau bimbingan tatap muka dari mentor</p>
            </div>
            <span class="tag gold">Briefing Tatap Muka</span>
        </div>

        @if ($agendaBriefings->isEmpty())
            <div class="empty">
                <strong>Belum Ada Agenda Briefing Terjadwal</strong>
                Belum ada jadwal briefing bersama atau tatap muka yang dijadwalkan oleh mentor.
            </div>
        @else
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:16px;">
                @foreach ($agendaBriefings as $ag)
                    <div style="border:1px solid var(--line); border-radius:var(--radius-lg); padding:18px; background:#fefce8; border-left:4px solid #f59e0b;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
                            <span class="iv-badge iv-badge-warn">{{ strtoupper($ag->jenis) }}</span>
                            <span style="font-size:12px; font-weight:700; color:#b45309;"><i class="bi bi-calendar3 me-1"></i> {{ $ag->tanggal->isoFormat('D MMMM Y') }}</span>
                        </div>
                        <h4 style="font-family:'Outfit',sans-serif; font-size:16px; font-weight:700; margin-bottom:6px; color:var(--ink);">{{ $ag->topik }}</h4>
                        <div style="font-size:13px; color:var(--text); margin-bottom:4px; display:flex; align-items:center; gap:6px;">
                            <i class="bi bi-clock me-1"></i> <strong>Waktu:</strong> {{ substr($ag->jam_mulai, 0, 5) }} - {{ substr($ag->jam_selesai, 0, 5) }} WIB
                        </div>
                        <div style="font-size:13px; color:var(--text); margin-bottom:6px; display:flex; align-items:center; gap:6px;">
                            <i class="bi bi-building me-1"></i> <strong>Lokasi:</strong> {{ $ag->ruangan->nama_ruangan ?? 'Ruang Inovindo' }}
                        </div>
                        <div style="font-size:12.5px; color:var(--ink); font-weight:600; margin-top:8px; padding-top:8px; border-top:1px dashed #fef08a;">
                            <i class="bi bi-person-fill me-1"></i> Pemateri / Mentor: {{ $ag->pemateri }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

@else
    <!-- TAMPILAN ADMIN / MENTOR: REKAP BRIEFING & AGENDA BERSAMA -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <div>
            <h2 style="font-size:20px;">Rekapitulasi Briefing Peserta Magang</h2>
            <p class="lead" style="font-size:13px; margin-top:2px;">Tinjau rencana target kerja pagi dan laporan hasil serta kendala peserta harian.</p>
        </div>

        <button type="button" class="btn btn-sm" onclick="document.getElementById('modalAgenda').style.display='block'">
            + Jadwalkan Briefing Tatap Muka
        </button>
    </div>

    <!-- Filter Tanggal & Institusi -->
    <div class="card" style="margin-bottom:22px; padding:16px 20px;">
        <form method="GET" action="{{ route('admin.briefing.index') }}" style="display:flex; flex-wrap:wrap; align-items:center; gap:16px;">
            <div style="display:flex; align-items:center; gap:10px;">
                <label style="font-size:13px; font-weight:600; color:var(--muted);">Tanggal:</label>
                <input type="date" name="tanggal" value="{{ $filterTanggal }}" class="iv-input" style="width:auto; padding:7px 12px;" onchange="this.form.submit()">
            </div>

            <div style="display:flex; align-items:center; gap:10px;">
                <label style="font-size:13px; font-weight:600; color:var(--muted);">Sesi:</label>
                <select name="jenis" class="iv-input" style="width:auto; padding:7px 12px;" onchange="this.form.submit()">
                    <option value="semua">Semua Sesi</option>
                    <option value="pagi" {{ request('jenis') === 'pagi' ? 'selected' : '' }}>Pagi</option>
                    <option value="sore" {{ request('jenis') === 'sore' ? 'selected' : '' }}>Sore</option>
                </select>
            </div>

            <div style="display:flex; align-items:center; gap:10px;">
                <label style="font-size:13px; font-weight:600; color:var(--muted);">Institusi / Sekolah:</label>
                <select name="institusi" class="iv-input" style="width:auto; padding:7px 12px; min-width:180px;" onchange="this.form.submit()">
                    <option value="semua">Semua Institusi</option>
                    @foreach($institusis as $inst)
                        <option value="{{ $inst }}" {{ request('institusi') === $inst ? 'selected' : '' }}>{{ $inst }}</option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>

    <!-- Rekap Briefing Side-by-Side: Briefing Pagi (Kiri/Pagi) & Briefing Sore (Kanan/Sore) -->
    <div class="briefing-split">
        <!-- 1. BRIEFING PAGI (Rencana Target Kerja) -->
        <div class="card briefing-pagi" style="border-top: 4px solid #d97706; margin-bottom: 0;">
            <div class="card-head" style="margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--line);">
                <div>
                    <h3 style="font-size:16.5px; font-weight:700; color:var(--ink); display:flex; align-items:center; gap:8px;">
                        <span><i class="bi bi-sun-fill text-warning"></i></span> Briefing Pagi (Target Kerja)
                    </h3>
                    <p style="font-size:12px; color:var(--muted); margin-top:2px;">Rencana target kerja harian peserta magang</p>
                </div>
                <span class="tag gold">{{ $rekapPagi->count() }} Laporan</span>
            </div>

            @if ($rekapPagi->isEmpty())
                <div class="empty" style="padding: 28px 16px;">
                    <div style="font-size: 28px; margin-bottom: 8px;"><i class="bi bi-sun-fill text-warning"></i></div>
                    <strong style="font-size:13.5px;">Belum Ada Briefing Pagi</strong>
                    <div style="font-size:12px; color:var(--muted); margin-top:4px;">Tidak ada rencana kerja pagi pada tanggal {{ Carbon\Carbon::parse($filterTanggal)->format('d M Y') }}.</div>
                </div>
            @else
                <div class="iv-table-wrap" style="overflow-x:auto;">
                    <table class="iv-table" style="font-size:12.5px;">
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Jam</th>
                                <th>Rencana Target Kerja</th>
                                <th>Feedback</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekapPagi as $bp)
                                <tr>
                                    <td style="min-width:120px;">
                                        <strong style="color:var(--ink);">{{ $bp->user->pesertaMagang->nama ?? $bp->user->name }}</strong>
                                        <div style="font-size:11px; color:var(--muted);">{{ $bp->user->pesertaMagang->program ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <span class="iv-badge iv-badge-warn" style="font-size:11px; padding:3px 8px;">
                                            {{ substr($bp->jam, 0, 5) }} WIB
                                        </span>
                                    </td>
                                    <td style="max-width:220px; line-height:1.45;">
                                        <div style="white-space:pre-line; color:var(--text);">{{ $bp->rencana_kerja }}</div>
                                        @if($bp->catatan)
                                            <div style="font-size:11px; color:var(--muted); margin-top:4px;"><i class="bi bi-pin-angle-fill me-1"></i> {{ $bp->catatan }}</div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($bp->catatan_mentor)
                                            <div style="font-size:11.5px; color:var(--jade); font-weight:600;">{{ $bp->catatan_mentor }}</div>
                                            @if($bp->nilai_review)
                                                <span class="iv-badge iv-badge-green" style="margin-top:2px; font-size:10.5px;">Skor: {{ $bp->nilai_review }}</span>
                                            @endif
                                        @else
                                            <span style="color:var(--muted); font-size:11px;">Belum dinilai</span>
                                        @endif
                                    </td>
                                    <td style="text-align:center;">
                                        <button type="button" class="btn btn-sm btn-ghost" style="padding:4px 8px; font-size:11px;" onclick="bukaModalReview({{ $bp->id }}, '{{ addslashes($bp->catatan_mentor ?? '') }}', '{{ $bp->nilai_review ?? '' }}')">
                                            <i class="bi bi-pencil-square me-1"></i> Feedback
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- 2. BRIEFING SORE (Laporan Hasil Kerja & Kendala) -->
        <div class="card briefing-sore" style="border-top: 4px solid #10b981; margin-bottom: 0;">
            <div class="card-head" style="margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid var(--line);">
                <div>
                    <h3 style="font-size:16.5px; font-weight:700; color:var(--ink); display:flex; align-items:center; gap:8px;">
                        <span><i class="bi bi-moon-stars-fill text-primary"></i></span> Briefing Sore (Hasil & Kendala)
                    </h3>
                    <p style="font-size:12px; color:var(--muted); margin-top:2px;">Hasil pencapaian & kendala yang dihadapi peserta</p>
                </div>
                <span class="tag" style="background:#e6f4ea; color:#137333;">{{ $rekapSore->count() }} Laporan</span>
            </div>

            @if ($rekapSore->isEmpty())
                <div class="empty" style="padding: 28px 16px;">
                    <div style="font-size: 28px; margin-bottom: 8px;"><i class="bi bi-moon-stars-fill text-primary"></i></div>
                    <strong style="font-size:13.5px;">Belum Ada Briefing Sore</strong>
                    <div style="font-size:12px; color:var(--muted); margin-top:4px;">Tidak ada laporan hasil kerja sore pada tanggal {{ Carbon\Carbon::parse($filterTanggal)->format('d M Y') }}.</div>
                </div>
            @else
                <div class="iv-table-wrap" style="overflow-x:auto;">
                    <table class="iv-table" style="font-size:12.5px;">
                        <thead>
                            <tr>
                                <th>Peserta</th>
                                <th>Jam</th>
                                <th>Hasil & Kendala</th>
                                <th>Feedback</th>
                                <th style="text-align:center;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekapSore as $bs)
                                <tr>
                                    <td style="min-width:120px;">
                                        <strong style="color:var(--ink);">{{ $bs->user->pesertaMagang->nama ?? $bs->user->name }}</strong>
                                        <div style="font-size:11px; color:var(--muted);">{{ $bs->user->pesertaMagang->program ?? '-' }}</div>
                                    </td>
                                    <td>
                                        <span class="iv-badge iv-badge-blue" style="font-size:11px; padding:3px 8px;">
                                            {{ substr($bs->jam, 0, 5) }} WIB
                                        </span>
                                    </td>
                                    <td style="max-width:220px; line-height:1.45;">
                                        <div style="white-space:pre-line; color:var(--text); font-weight:500;">{{ $bs->rencana_kerja }}</div>
                                        @if ($bs->kendala)
                                            <div style="margin-top:6px; font-size:11px; color:#b91c1c; background:#fef2f2; padding:5px 8px; border-radius:6px; border-left:3px solid #ef4444;">
                                                <strong><i class="bi bi-exclamation-triangle-fill text-danger me-1"></i> Kendala:</strong> {{ $bs->kendala }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($bs->catatan_mentor)
                                            <div style="font-size:11.5px; color:var(--jade); font-weight:600;">{{ $bs->catatan_mentor }}</div>
                                            @if($bs->nilai_review)
                                                <span class="iv-badge iv-badge-green" style="margin-top:2px; font-size:10.5px;">Skor: {{ $bs->nilai_review }}</span>
                                            @endif
                                        @else
                                            <span style="color:var(--muted); font-size:11px;">Belum dinilai</span>
                                        @endif
                                    </td>
                                    <td style="text-align:center;">
                                        <button type="button" class="btn btn-sm btn-ghost" style="padding:4px 8px; font-size:11px;" onclick="bukaModalReview({{ $bs->id }}, '{{ addslashes($bs->catatan_mentor ?? '') }}', '{{ $bs->nilai_review ?? '' }}')">
                                            <i class="bi bi-pencil-square me-1"></i> Feedback
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Agenda Briefing Tatap Muka -->
    <div class="card">
        <div class="card-head">
            <div>
                <h2>Agenda Briefing Tatap Muka</h2>
                <p style="font-size:12.5px; color:var(--muted); margin-top:2px;">Jadwal pemaparan materi, evaluasi sprint, atau bimbingan tatap muka</p>
            </div>
            <span class="tag gold">Briefing Tatap Muka</span>
        </div>

        @if ($agendaBriefings->isEmpty())
            <div class="empty">
                <strong>Belum Ada Agenda Briefing Terjadwal</strong>
                Klik tombol "+ Jadwalkan Briefing Bersama" untuk membuat agenda pengarahan kelompok.
            </div>
        @else
            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:16px;">
                @foreach ($agendaBriefings as $ag)
                    <div style="border:1px solid var(--line); border-radius:var(--radius); padding:16px; background:#fafcfa;">
                        <span class="iv-badge iv-badge-blue" style="margin-bottom:8px;">{{ strtoupper($ag->jenis) }} · {{ $ag->tanggal->format('d M Y') }}</span>
                        <h4 style="font-family:'Outfit',sans-serif; font-size:16px; margin-bottom:6px; color:var(--ink);">{{ $ag->topik }}</h4>
                        <div style="font-size:13px; color:var(--muted); margin-bottom:4px;">
                            <i class="bi bi-clock me-1"></i> {{ substr($ag->jam_mulai, 0, 5) }} - {{ substr($ag->jam_selesai, 0, 5) }} WIB
                        </div>
                        <div style="font-size:13px; color:var(--muted); margin-bottom:4px;">
                            <i class="bi bi-building me-1"></i> {{ $ag->ruangan->nama_ruangan ?? 'Ruang Inovindo' }}
                        </div>
                        <div style="font-size:12.5px; color:var(--ink); font-weight:600; margin-top:8px;">
                            Pemateri: {{ $ag->pemateri }}
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Modal Review Mentor (Mentor Cukup Memberikan Feedback Saja) -->
    <div id="modalReview" class="modal-overlay">
        <div class="modal-dialog">
            <h3 style="font-family:'Outfit',sans-serif; font-size:19px; font-weight:700; margin-bottom:4px; color:var(--ink);"><i class="bi bi-chat-quote-fill text-primary me-2"></i>Beri Umpan Balik Mentor</h3>
            <p style="font-size:12px; color:var(--text-muted); margin-bottom:14px;">Mentor cukup memberikan catatan umpan balik, masukan teknis, atau apresiasi untuk memotivasi peserta.</p>

            <form id="formReview" method="POST" action="">
                @csrf
                <div class="iv-form-group">
                    <label for="modal_catatan_mentor">Catatan / Umpan Balik Mentor <span style="color:var(--danger)">*</span></label>
                    
                    <!-- Quick Feedback Chips -->
                    <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:8px;">
                        <span style="font-size:11px; font-weight:700; color:var(--text-muted); align-self:center;">Pintasan:</span>
                        <button type="button" onclick="setFeedbackText('Kerja bagus! Rencana kerja sangat jelas, terstruktur, dan realistis.')" style="background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; padding:2px 8px; border-radius:12px; font-size:11px; cursor:pointer;">
                            <i class="bi bi-hand-thumbs-up-fill me-1"></i> Target Sangat Jelas
                        </button>
                        <button type="button" onclick="setFeedbackText('Progres baik! Utamakan fitur inti dan lakukan pengetesan teliti.')" style="background:#eff6ff; border:1px solid #bfdbfe; color:#1e40af; padding:2px 8px; border-radius:12px; font-size:11px; cursor:pointer;">
                            <i class="bi bi-bullseye me-1"></i> Utamakan Fitur Inti
                        </button>
                        <button type="button" onclick="setFeedbackText('Mohon perhatikan dokumentasi kode serta koordinasi bersama rekan seruangan.')" style="background:#fffbeb; border:1px solid #fde68a; color:#b45309; padding:2px 8px; border-radius:12px; font-size:11px; cursor:pointer;">
                            <i class="bi bi-lightbulb-fill me-1"></i> Perhatikan Dokumentasi
                        </button>
                    </div>

                    <textarea name="catatan_mentor" id="modal_catatan_mentor" required class="iv-input" rows="4" placeholder="Tuliskan catatan umpan balik, arahan perbaikan, atau apresiasi di sini..."></textarea>
                </div>
                
                <input type="hidden" name="nilai_review" id="modal_nilai_review" value="95">

                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:18px;">
                    <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalReview').style.display='none'">Batal</button>
                    <button type="submit" class="btn btn-sm"><i class="bi bi-floppy me-1"></i> Kirim Feedback Mentor</button>
                </div>
            </form>
        </div>
            </form>
        </div>
    </div>

    <!-- Modal Agenda Briefing -->
    <div id="modalAgenda" class="modal-overlay">
        <div class="modal-dialog">
            <h3 style="font-family:'Outfit',sans-serif; font-size:20px; font-weight:700; margin-bottom:14px; color:var(--ink);">Jadwalkan Briefing Tatap Muka</h3>
            <form method="POST" action="{{ route('admin.briefing.agenda') }}">
                @csrf
                <div class="iv-form-group">
                    <label>Topik / Tema Briefing <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="topik" required class="iv-input" placeholder="Misal: Sprint Planning & Evaluasi Portofolio">
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div class="iv-form-group">
                        <label>Sesi</label>
                        <select name="jenis" class="iv-input" required>
                            <option value="pagi">Pagi</option>
                            <option value="sore">Sore</option>
                        </select>
                    </div>
                    <div class="iv-form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" required value="{{ date('Y-m-d') }}" class="iv-input">
                    </div>
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <div class="iv-form-group">
                        <label>Jam Mulai</label>
                        <input type="time" name="jam_mulai" required value="08:30" class="iv-input">
                    </div>
                    <div class="iv-form-group">
                        <label>Jam Selesai</label>
                        <input type="time" name="jam_selesai" required value="09:30" class="iv-input">
                    </div>
                </div>
                <div class="iv-form-group">
                    <label>Ruangan / Lokasi</label>
                    <select name="ruangan_id" required class="iv-input">
                        @foreach ($ruangans as $r)
                            <option value="{{ $r->id }}">{{ $r->nama_ruangan }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="iv-form-group">
                    <label>Pemateri / Mentor Penanggung Jawab</label>
                    <input type="text" name="pemateri" required class="iv-input" placeholder="Misal: Mentor Tim Web Development">
                </div>
                <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:20px;">
                    <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('modalAgenda').style.display='none'">Batal</button>
                    <button type="submit" class="btn btn-sm">Jadwalkan</button>
                </div>
            </form>
        </div>
    </div>
@endif

@endsection

@push('scripts')
<script>
    function bukaModalReview(id, catatan, nilai) {
        document.getElementById('formReview').action = '/admin/briefing/' + id + '/review';
        document.getElementById('modal_catatan_mentor').value = catatan || '';
        document.getElementById('modal_nilai_review').value = nilai || 95;
        document.getElementById('modalReview').style.display = 'block';
    }

    function setFeedbackText(text) {
        var el = document.getElementById('modal_catatan_mentor');
        el.value = text;
        el.focus();
    }

    function tambahPoinTugas() {
        var container = document.getElementById('checklistTaskContainer');
        if (!container) return;
        var div = document.createElement('div');
        div.style.display = 'flex';
        div.style.gap = '6px';
        div.innerHTML = '<span style="font-size:12px; color:var(--text-muted); align-self:center;"><i class="bi bi-check-square"></i></span>' +
                        '<input type="text" name="checklist_tasks[]" class="iv-input" style="padding:6px 10px; font-size:12.5px;" placeholder="Poin tugas berikutnya...">' +
                        '<button type="button" onclick="this.parentElement.remove()" style="background:none; border:none; color:#ef4444; font-size:14px; cursor:pointer;">&times;</button>';
        container.appendChild(div);
    }
</script>
@endpush
