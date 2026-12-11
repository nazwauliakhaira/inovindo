@extends('layouts.app')

@section('title', 'Kirim Masukan & Feedback')
@section('subtitle', 'Sampaikan masukan, saran, dan pengalaman kamu untuk perbaikan program magang Inovindo Academy')

@push('styles')
<style>
    .star-rating {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 6px;
        margin-top: 4px;
    }

    .star-rating input { display: none; }

    .star-rating label {
        font-size: 24px;
        color: #cbd5e1;
        cursor: pointer;
        transition: color 0.15s ease;
    }

    .star-rating input:checked ~ label,
    .star-rating label:hover,
    .star-rating label:hover ~ label {
        color: #f59e0b;
    }

    .feedback-history-card {
        border-top: 3px solid var(--jade);
        margin-top: 24px;
    }

    .reply-box {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: var(--radius);
        padding: 12px 16px;
        margin-top: 10px;
        font-size: 13px;
        color: #166534;
    }
</style>
@endpush

@section('content')

<div style="display:grid; grid-template-columns:1.2fr 1fr; gap:24px;">

    @if ($hasSubmitted ?? $feedbacks->isNotEmpty())
        <!-- Konfirmasi Testimoni Sudah Diisi (Maksimal 1 Kali) -->
        <div class="card" style="border-top: 3.5px solid var(--primary);">
            <div style="text-align:center; padding: 24px 12px;">
                <div style="width:58px; height:58px; border-radius:50%; background:#dcfce7; color:#15803d; font-size:28px; display:flex; align-items:center; justify-content:center; margin:0 auto 14px; box-shadow:0 4px 14px rgba(22, 163, 74, 0.2);">
                    ✓
                </div>
                <h2 style="font-size:19px; margin-bottom:6px; color:var(--text-main);">Testimoni &amp; Masukan Anda Telah Tercatat</h2>
                <p style="font-size:13px; color:var(--text-muted); max-width:460px; margin:0 auto 22px; line-height:1.55;">
                    Terima kasih atas kontribusi Anda. Sesuai ketentuan, <strong>pengisian formulir testimoni / feedback hanya diperbolehkan 1 kali</strong> per peserta magang untuk menjamin keaslian dan objektivitas data.
                </p>

                @if(isset($myFeedback) && $myFeedback)
                    <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:18px; text-align:left; max-width:500px; margin:0 auto; box-shadow:0 2px 8px rgba(0,0,0,0.03);">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                            <span class="iv-badge iv-badge-blue" style="font-weight:700;">{{ $myFeedback->kategori }}</span>
                            <span style="color:#f59e0b; font-size:15px; font-weight:800;">
                                @for($i=1; $i<=($myFeedback->rating ?? 5); $i++)★@endfor
                            </span>
                        </div>
                        <p style="font-size:13px; color:#1e293b; font-style:italic; margin:0 0 10px 0; line-height:1.6;">
                            “{{ $myFeedback->pesan }}”
                        </p>
                        <div style="display:flex; justify-content:space-between; align-items:center; font-size:11.5px; color:var(--text-muted); border-top:1px dashed #e2e8f0; padding-top:8px;">
                            <span>Dikirim: {{ $myFeedback->created_at->translatedFormat('d F Y, H:i') }} WIB</span>
                            @if($myFeedback->status === 'ditindaklanjuti')
                                <span class="iv-badge iv-badge-green" style="font-size:10.5px;">✓ Ditindaklanjuti</span>
                            @else
                                <span class="iv-badge iv-badge-warn" style="font-size:10.5px;">⏳ Diterima Admin</span>
                            @endif
                        </div>
                        @if($myFeedback->balasan_admin)
                            <div class="reply-box" style="margin-top:12px;">
                                <strong>Tanggapan Admin Inovindo:</strong>
                                <p style="margin:4px 0 0 0; line-height:1.5;">{{ $myFeedback->balasan_admin }}</p>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @else
        <!-- Form Kirim Masukan Pertama Kali -->
        <div class="card">
            <div class="card-head">
                <div>
                    <h2>Kirim Testimoni &amp; Masukan</h2>
                    <p class="lead" style="font-size:12.5px; margin-top:2px;">Satu kesempatan masukan kamu untuk perbaikan program dan kualitas bimbingan magang.</p>
                </div>
                <span class="tag gold">Maksimal 1 Kali</span>
            </div>

            <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; padding:10px 14px; margin-bottom:18px; font-size:12px; color:#1e40af;">
                ℹ️ <strong>Ketentuan:</strong> Testimoni hanya dapat diisi <strong>1 kali</strong> per peserta magang. Pastikan masukan dan rating yang Anda berikan sudah sesuai.
            </div>

            <form method="POST" action="{{ route('mahasiswa.feedback.store') }}">
                @csrf

                <div class="iv-form-group">
                    <label>Pilih Kategori Masukan <span style="color:var(--danger)">*</span></label>
                    <select name="kategori" required class="iv-input">
                        <option value="Program Magang">🎓 Program &amp; Kurikulum Magang</option>
                        <option value="Ruangan & Fasilitas">🏢 Ruangan &amp; Fasilitas Kantor</option>
                        <option value="Sistem Absensi">📍 Sistem Absensi &amp; Geofencing GPS</option>
                        <option value="Mentor & Bimbingan">👨‍🏫 Bimbingan Mentor &amp; Mentoring</option>
                        <option value="Tugas & Proyek">💼 Tugas Proyek &amp; Evaluasi</option>
                        <option value="Lainnya">💡 Saran &amp; Apresiasi Lainnya</option>
                    </select>
                </div>

                <div class="iv-form-group">
                    <label>Tingkat Kepuasan / Rating Program</label>
                    <div class="star-rating">
                        <input type="radio" id="star5" name="rating" value="5" checked><label for="star5" title="Sangat Baik">★</label>
                        <input type="radio" id="star4" name="rating" value="4"><label for="star4" title="Baik">★</label>
                        <input type="radio" id="star3" name="rating" value="3"><label for="star3" title="Cukup">★</label>
                        <input type="radio" id="star2" name="rating" value="2"><label for="star2" title="Kurang">★</label>
                        <input type="radio" id="star1" name="rating" value="1"><label for="star1" title="Sangat Kurang">★</label>
                    </div>
                </div>

                <div class="iv-form-group">
                    <label for="pesan">Detail Testimoni &amp; Masukan Kamu <span style="color:var(--danger)">*</span></label>
                    <textarea id="pesan" name="pesan" rows="5" required placeholder="Tuliskan pengalaman, saran perbaikan, atau apresiasi kamu secara jujur..." class="iv-input" style="background:#fcfdfc;"></textarea>
                </div>

                <div style="margin-bottom:18px;">
                    <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-size:13px; color:var(--muted);">
                        <input type="checkbox" name="is_anonim" value="1">
                        <span>Kirim sebagai <strong>Anonim</strong> (Nama &amp; email disembunyikan dari publik)</span>
                    </label>
                </div>

                <button type="submit" class="btn" style="width:100%; padding:12px; font-weight:700;">
                    🚀 Kirim Testimoni &amp; Masukan
                </button>
            </form>
        </div>
    @endif

    <!-- Riwayat Masukan Kamu -->
    <div class="card feedback-history-card">
        <div class="card-head">
            <div>
                <h2>Riwayat Masukan Kamu</h2>
                <p style="font-size:12px; color:var(--muted); margin-top:2px;">Status tanggapan tim Inovindo Academy</p>
            </div>
            <span class="tag">{{ $feedbacks->count() }} Masukan</span>
        </div>

        @if ($feedbacks->isEmpty())
            <div class="empty" style="padding:30px 10px;">
                <strong>Belum Ada Masukan Dikirimpkan</strong>
                Suara dan saran kamu sangat berharga untuk kemajuan bersama.
            </div>
        @else
            <div style="display:flex; flex-direction:column; gap:14px; max-height:480px; overflow-y:auto; padding-right:4px;">
                @foreach ($feedbacks as $fb)
                    <div style="background:#f8faf8; border:1px solid var(--line); border-radius:var(--radius); padding:14px;">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:6px;">
                            <div>
                                <span class="iv-badge iv-badge-blue" style="font-size:11px;">{{ $fb->kategori }}</span>
                                @if ($fb->is_anonim)
                                    <span class="iv-badge" style="background:#e2e8f0; color:#475569; font-size:10px; margin-left:4px;">Anonim</span>
                                @endif
                            </div>
                            <span style="font-size:11px; color:var(--muted);">{{ $fb->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        <div style="margin-bottom:6px;">
                            <span style="color:#f59e0b; font-size:13px;">{{ str_repeat('★', $fb->rating) }}</span>
                        </div>

                        <p style="font-size:13px; color:var(--ink); line-height:1.5; white-space:pre-line; margin-bottom:8px;">{{ $fb->pesan }}</p>

                        <div style="display:flex; justify-content:space-between; align-items:center;">
                            @if ($fb->status === 'ditindaklanjuti')
                                <span class="iv-badge iv-badge-green">✔ Ditindaklanjuti</span>
                            @else
                                <span class="iv-badge iv-badge-warn">⏳ Menunggu Tanggapan</span>
                            @endif
                        </div>

                        @if ($fb->balasan_admin)
                            <div class="reply-box">
                                <strong>💬 Tanggapan Admin/Mentor:</strong>
                                <div style="margin-top:4px; white-space:pre-line;">{{ $fb->balasan_admin }}</div>
                                <div style="font-size:10.5px; color:#15803d; margin-top:4px; text-align:right;">
                                    Dibalas pada {{ $fb->dibalas_pada ? $fb->dibalas_pada->format('d M Y H:i') : '' }}
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>

@endsection
