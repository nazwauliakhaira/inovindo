@push('scripts')
<!-- Driver.js v1 JS -->
<script src="{{ asset('vendor/driverjs/driver.js.iife.js') }}"></script>
<script>
    window.startPortalTour = function () {
        if (!window.driver || !window.driver.js) return;

        const driverFn = window.driver.js.driver;

        const candidateSteps = [
            {
                element: '#btn-start-portal-tour',
                popover: {
                    title: 'Panduan Alur Portal',
                    description: 'Ini adalah tur interaktif untuk mengenal fitur dan alur penggunaan portal Inovindo Academy.',
                    side: 'bottom',
                    align: 'end',
                    nextBtnText: 'Oke, mulai!'
                }
            },
            {
                element: '#sidebar .nav',
                popover: {
                    title: 'Menu Navigasi Utama',
                    description: 'Gunakan menu di sisi kiri untuk berpindah antara Dashboard, Profil, Presensi, Briefing, Tugas, Leaderboard, hingga Performa.',
                    side: 'right',
                    align: 'start'
                }
            },
            {
                element: '.welcome-banner',
                popover: {
                    title: 'Ringkasan Harian Anda',
                    description: 'Cek status presensi masuk/pulang dan akses cepat ke pengisian briefing pagi atau sore langsung dari sini.',
                    side: 'bottom',
                    align: 'center'
                }
            },
            {
                element: '.summary-grid-student',
                popover: {
                    title: 'Statistik Performa & Kehadiran',
                    description: 'Pantau skor performa (mulai 100%, berkurang jika ada alpa/izin/sakit/telat), total kehadiran, peringkat, dan status briefing.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '.my-card-banner',
                popover: {
                    title: 'Posisi Peringkat Anda',
                    description: 'Banner ini menampilkan peringkat kedisiplinan Anda beserta total poin, hari hadir, dan ketepatan waktu.',
                    side: 'bottom',
                    align: 'center'
                }
            },
            {
                element: '.podium-container',
                popover: {
                    title: 'Podium 3 Besar',
                    description: 'Tiga peserta dengan poin kedisiplinan tertinggi tampil di podium utama.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '.iv-table-wrap',
                popover: {
                    title: 'Top 10 Papan Peringkat',
                    description: 'Daftar 10 peserta teratas berdasarkan kedisiplinan presensi pada periode yang dipilih.',
                    side: 'top',
                    align: 'center'
                }
            },
            {
                element: '.who-pill',
                popover: {
                    title: 'Profil Akun Aktif',
                    description: 'Menampilkan nama dan peran akun Anda yang sedang aktif. Anda dapat membuka kembali panduan ini kapan saja lewat tombol Panduan Alur.',
                    side: 'bottom',
                    align: 'end'
                }
            }
        ];

        const activeSteps = candidateSteps.filter(function (step) {
            const el = document.querySelector(step.element);
            return el && el.offsetParent !== null;
        });

        if (activeSteps.length === 0) return;

        const portalDriver = driverFn({
            showProgress: true,
            animate: true,
            allowClose: true,
            overlayOpacity: 0.72,
            stagePadding: 8,
            stageRadius: 12,
            popoverClass: 'driverjs-theme',
            progressText: '@{{current}} dari @{{total}}',
            prevBtnText: 'Sebelumnya',
            nextBtnText: 'Berikutnya',
            doneBtnText: 'Selesai',
            steps: activeSteps
        });

        portalDriver.drive();
    };
</script>
@endpush
