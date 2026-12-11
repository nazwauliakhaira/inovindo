<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presensi &amp; Lokasi - Inovindo Academy</title>
    <link rel="stylesheet" href="{{ asset('css/inovindo-theme.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
</head>
<body class="iv-body">
    @include('partials.mahasiswa-sidebar', ['active' => 'absensi'])

    <div class="iv-content">
        <div class="iv-topbar"><h1>📍 Presensi &amp; Titik Lokasi</h1></div>

        <div class="iv-main">
            @if (session('success')) <div class="iv-alert iv-alert-success">{{ session('success') }}</div> @endif
            @if (session('error')) <div class="iv-alert iv-alert-error">{{ session('error') }}</div> @endif

            <div style="display:grid; grid-template-columns:1.1fr .9fr; gap:24px;">
                <div class="iv-card">
                    <h3 style="margin-top:0;">Rekam Kehadiran Hari Ini</h3>

                    <form method="POST" action="{{ route('mahasiswa.absensi.checkin') }}" id="formCheckin">
                        @csrf
                        <div class="iv-form-group">
                            <label>Pilih Ruangan Tujuan</label>
                            <select name="ruangan_id" required>
                                <option value="">-- pilih ruangan --</option>
                                @foreach ($ruangans as $r)
                                    <option value="{{ $r->id }}">{{ $r->nama_ruangan }} ({{ $r->lokasi }})</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="latitude" id="latitude">
                        <input type="hidden" name="longitude" id="longitude">

                        <div id="mapBox" style="height:220px; border-radius:12px; margin-bottom:16px; background:var(--iv-green-soft);"></div>
                        <p id="statusLokasi" style="font-size:13px; color:var(--iv-text-muted);">Menunggu izin lokasi GPS...</p>

                        @if (!$hariIni || !$hariIni->jam_masuk)
                            <button type="submit" class="iv-btn">✅ Absen Masuk</button>
                        @else
                            <span class="iv-badge iv-badge-green">Sudah absen masuk pukul {{ \Illuminate\Support\Carbon::parse($hariIni->jam_masuk)->format('H:i') }}</span>
                        @endif
                    </form>

                    @if ($hariIni && $hariIni->jam_masuk && !$hariIni->jam_keluar)
                        <form method="POST" action="{{ route('mahasiswa.absensi.checkout') }}" style="margin-top:14px;">
                            @csrf
                            <button type="submit" class="iv-btn iv-btn-outline">🚪 Absen Pulang</button>
                        </form>
                    @endif
                </div>

                <div class="iv-card">
                    <h3 style="margin-top:0;">Riwayat Presensi</h3>
                    @if ($riwayat->isEmpty())
                        <div class="iv-empty"><div class="iv-empty-icon">🗓️</div>Belum ada riwayat presensi.</div>
                    @else
                        <table class="iv-table">
                            <thead><tr><th>Tanggal</th><th>Masuk</th><th>Keluar</th><th>Ruangan</th><th>Status</th></tr></thead>
                            <tbody>
                                @foreach ($riwayat as $a)
                                    <tr>
                                        <td>{{ $a->tanggal->format('d M Y') }}</td>
                                        <td>{{ $a->jam_masuk ? \Illuminate\Support\Carbon::parse($a->jam_masuk)->format('H:i') : '-' }}</td>
                                        <td>{{ $a->jam_keluar ? \Illuminate\Support\Carbon::parse($a->jam_keluar)->format('H:i') : '-' }}</td>
                                        <td>{{ $a->ruangan->nama_ruangan ?? '-' }}</td>
                                        <td><span class="iv-badge iv-badge-green">{{ ucfirst($a->status) }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const statusEl = document.getElementById('statusLokasi');
        let map, marker;
        let isSubmitting = false;

        function initMap(lat, lng) {
            if (!map) {
                map = L.map('mapBox').setView([lat, lng], 17);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
            } else {
                map.setView([lat, lng], 17);
            }
            if (marker) map.removeLayer(marker);
            marker = L.marker([lat, lng]).addTo(map).bindPopup("Koordinat Presisi: " + lat.toFixed(6) + ", " + lng.toFixed(6)).openPopup();
        }

        if (navigator.geolocation) {
            navigator.geolocation.watchPosition(function (pos) {
                document.getElementById('latitude').value = pos.coords.latitude;
                document.getElementById('longitude').value = pos.coords.longitude;
                if (statusEl) {
                    statusEl.textContent = 'Lokasi GPS Real-Time (' + pos.coords.latitude.toFixed(6) + ', ' + pos.coords.longitude.toFixed(6) + ') Akurasi: ±' + Math.round(pos.coords.accuracy) + 'm ✔';
                }
                initMap(pos.coords.latitude, pos.coords.longitude);
            }, function () {
                if (statusEl) statusEl.textContent = 'Gagal mendapatkan lokasi. Izinkan akses GPS lalu muat ulang halaman.';
            }, { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 });
        } else {
            if (statusEl) statusEl.textContent = 'Browser tidak mendukung GPS.';
        }

        document.getElementById('formCheckin').addEventListener('submit', function (e) {
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');

            if (!latInput.value || !lngInput.value) {
                e.preventDefault();
                alert('⚠️ Lokasi GPS Anda belum terdeteksi. Izinkan akses GPS pada browser Anda.');
                return false;
            }

            const btn = e.target.querySelector('button[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.textContent = '✓ Mengirim Presensi...';
            }
            // Direct submit instantly!
        });
    </script>
</body>
</html>
