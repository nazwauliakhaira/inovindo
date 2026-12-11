@extends('layouts.app')

@section('title', $ruangan->exists ? 'Edit Ruangan' : 'Tambah Ruangan Baru')
@section('subtitle', 'Atur data master ruangan kantor, titik koordinat GPS presensi, dan radius geofence')

@section('content')

<div style="max-width:860px; margin:0 auto;">
    <div class="card">
        <div class="card-head">
            <h2>{{ $ruangan->exists ? 'Edit Data Ruangan: ' . $ruangan->nama_ruangan : 'Formulir Tambah Ruangan' }}</h2>
            <a href="{{ route('admin.ruangan.index') }}" class="btn btn-sm btn-ghost">← Kembali</a>
        </div>

        <form method="POST" action="{{ $ruangan->exists ? route('admin.ruangan.update', $ruangan) : route('admin.ruangan.store') }}">
            @csrf
            @if ($ruangan->exists)
                @method('PUT')
            @endif

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="iv-form-group">
                    <label for="nama_ruangan">Nama Ruangan <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nama_ruangan" id="nama_ruangan" required value="{{ old('nama_ruangan', $ruangan->nama_ruangan) }}" class="iv-input" placeholder="Misal: Ruang Workshop Utama">
                </div>

                <div class="iv-form-group">
                    <label for="lokasi">Lokasi / Gedung</label>
                    <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi', $ruangan->lokasi) }}" class="iv-input" placeholder="Misal: Gedung A Lt. 1">
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="iv-form-group">
                    <label for="kapasitas">Kapasitas Orang</label>
                    <input type="number" name="kapasitas" id="kapasitas" min="1" value="{{ old('kapasitas', $ruangan->kapasitas ?? 20) }}" class="iv-input">
                </div>

                <div class="iv-form-group">
                    <label for="radius_meter">Radius Toleransi Geofence (Meter) <span style="color:var(--danger)">*</span></label>
                    <input type="number" name="radius_meter" id="radius_meter" min="10" max="2000" required value="{{ old('radius_meter', $ruangan->radius_meter ?? 50) }}" class="iv-input" onchange="updateCircle()">
                    <div style="display:flex; align-items:center; gap:6px; margin-top:6px; flex-wrap:wrap;">
                        <span style="font-size:11.5px; color:var(--muted); font-weight:600;">Preset Radius:</span>
                        <button type="button" class="btn btn-xs btn-ghost" onclick="setRadiusPreset(30)" style="font-size:11px; padding:2px 8px; border-radius:4px; border:1px solid var(--line);">30 m</button>
                        <button type="button" class="btn btn-xs btn-ghost" onclick="setRadiusPreset(40)" style="font-size:11px; padding:2px 8px; border-radius:4px; border:1px solid var(--line);">40 m</button>
                        <button type="button" class="btn btn-xs btn-ghost" onclick="setRadiusPreset(50)" style="font-size:11px; padding:2px 8px; border-radius:4px; border:1px solid #166b51; color:#166b51; background:#ecfdf5; font-weight:700;">50 m (Rekomendasi)</button>
                    </div>
                    <small style="color:var(--muted); font-size:11.5px; display:block; margin-top:4px;">Rentang ideal: <strong>30–50 meter</strong> untuk verifikasi akurat di area gedung kantor.</small>
                </div>
            </div>

            <div class="iv-form-group">
                <label for="fasilitas">Fasilitas Ruangan</label>
                <input type="text" name="fasilitas" id="fasilitas" value="{{ old('fasilitas', $ruangan->fasilitas ?? 'AC, WiFi, Proyektor') }}" class="iv-input" placeholder="Misal: AC, WiFi 100 Mbps, Smart TV, Whiteboard">
            </div>

            <div class="iv-form-group">
                <label for="deskripsi">Deskripsi / Peruntukan</label>
                <textarea name="deskripsi" id="deskripsi" class="iv-input" rows="2" placeholder="Catatan kegunaan ruangan...">{{ old('deskripsi', $ruangan->deskripsi) }}</textarea>
            </div>

            <!-- Bagian Titik Lokasi GPS & Peta Interaktif -->
            <div style="margin-top:22px; padding-top:18px; border-top:1px solid var(--line);">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                    <div>
                        <h3 style="font-size:16px; color:var(--ink);">Titik Koordinat GPS (Latitude & Longitude)</h3>
                        <p class="lead" style="font-size:12.5px; margin-top:2px;">Klik pada peta untuk memilih titik lokasi presensi yang tepat.</p>
                    </div>
                    <button type="button" class="btn btn-sm btn-ghost" onclick="getCurrentAdminLocation()"><i class="bi bi-crosshair me-1"></i> Gunakan Posisi Saya Saat Ini</button>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:14px;">
                    <div class="iv-form-group">
                        <label for="latitude">Latitude</label>
                        <input type="text" name="latitude" id="latitude" value="{{ old('latitude', $ruangan->latitude ?? -0.9471) }}" class="iv-input" onchange="syncFromInput()">
                    </div>

                    <div class="iv-form-group">
                        <label for="longitude">Longitude</label>
                        <input type="text" name="longitude" id="longitude" value="{{ old('longitude', $ruangan->longitude ?? 100.4172) }}" class="iv-input" onchange="syncFromInput()">
                    </div>
                </div>

                <div id="pickerMap" style="height:300px; border-radius:var(--radius); border:1px solid var(--line); z-index:1;"></div>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:12px; margin-top:24px;">
                <a href="{{ route('admin.ruangan.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn"><i class="bi bi-floppy me-1"></i> Simpan Data Ruangan</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    let map, marker, circle;

    document.addEventListener('DOMContentLoaded', function() {
        const initialLat = parseFloat(document.getElementById('latitude').value) || -0.9471;
        const initialLng = parseFloat(document.getElementById('longitude').value) || 100.4172;
        const radius = parseInt(document.getElementById('radius_meter').value) || 50;

        map = L.map('pickerMap').setView([initialLat, initialLng], 17);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        marker = L.marker([initialLat, initialLng], { draggable: true }).addTo(map);
        circle = L.circle([initialLat, initialLng], {
            color: '#1f7a5c',
            fillColor: '#1f7a5c',
            fillOpacity: 0.15,
            radius: radius
        }).addTo(map);

        marker.on('dragend', function(e) {
            const pos = e.target.getLatLng();
            updateInputs(pos.lat, pos.lng);
        });

        map.on('click', function(e) {
            updateInputs(e.latlng.lat, e.latlng.lng);
        });
    });

    function setRadiusPreset(meter) {
        document.getElementById('radius_meter').value = meter;
        updateCircle();
    }

    function updateInputs(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(6);
        document.getElementById('longitude').value = lng.toFixed(6);
        marker.setLatLng([lat, lng]);
        circle.setLatLng([lat, lng]);
    }

    function updateCircle() {
        if (!circle) return;
        const rad = parseInt(document.getElementById('radius_meter').value) || 50;
        circle.setRadius(rad);
    }

    function syncFromInput() {
        const lat = parseFloat(document.getElementById('latitude').value);
        const lng = parseFloat(document.getElementById('longitude').value);
        if (!isNaN(lat) && !isNaN(lng) && map) {
            updateInputs(lat, lng);
            map.setView([lat, lng]);
        }
    }

    function getCurrentAdminLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(pos) {
                updateInputs(pos.coords.latitude, pos.coords.longitude);
                map.setView([pos.coords.latitude, pos.coords.longitude], 17);
            });
        }
    }
</script>
@endpush
