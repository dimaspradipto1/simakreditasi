<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>SIM Akreditasi - Menu Utama</title>
    <meta content="Sistem Informasi Akreditasi Universitas Ibnu Sina" name="description">

    <link href="{{ asset('assets/img/logouis.png') }}" rel="icon">
    <link href="{{ asset('assets/img/logouis.png') }}" rel="logo uis">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }

        /* ── Background ─────────────────────────────── */
        .bg-campus {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("{{ asset('assets/img/gedunguis.JPG') }}") no-repeat center center / cover;
            z-index: 0;
        }

        .bg-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(10, 30, 70, 0.55);
            z-index: 1;
        }

        /* ── Page wrapper ───────────────────────────── */
        .page-wrapper {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            padding: 32px 48px;
        }

        /* ── Main container (centered floating card) ─── */
        .main-container {
            width: 100%;
            max-width: 980px;
            max-height: calc(100vh - 64px);
            height: 100%;
            background: #f0f2f7;
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 32px 80px rgba(0, 0, 0, 0.5);
            animation: slideUp 0.45s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(24px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ── Top Header ─────────────────────────────── */
        .top-header {
            background: linear-gradient(135deg, #1a3a6e 0%, #1e52b8 100%);
            /* subtle pattern overlay */
            background-image: linear-gradient(135deg, #1a3a6e 0%, #1e52b8 100%),
                url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .brand-logo {
            width: 58px;
            height: 58px;
            background: white;
            border-radius: 50%;
            padding: 5px;
            object-fit: contain;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
        }

        .brand-text p {
            margin: 0;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.75);
            letter-spacing: .6px;
        }

        .brand-text h6 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #fff;
            letter-spacing: .4px;
        }

        .header-btns {
            display: flex;
            gap: 10px;
        }

        .btn-hdr {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 18px;
            background: rgba(255, 255, 255, 0.12);
            border: 1.5px solid rgba(255, 255, 255, 0.28);
            border-radius: 8px;
            color: #fff;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            transition: background .2s, transform .15s;
        }

        .btn-hdr:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #fff;
            transform: translateY(-1px);
        }

        /* ── Content area ───────────────────────────── */
        .content-area {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        /* ── LEFT PANEL – Module List ───────────────── */
        .panel-left {
            width: 540px;
            min-width: 380px;
            background: #fff;
            border-right: 1px solid #e2e6f0;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .panel-left-header {
            padding: 18px 24px 14px;
            border-bottom: 1px solid #edf0f7;
        }

        .panel-left-header h5 {
            font-size: 15px;
            font-weight: 700;
            color: #1a3a6e;
            margin: 0;
        }

        .modules-grid {
            padding: 18px 20px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            overflow-y: auto;
            flex: 1;
        }

        .module-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 18px 10px 16px;
            background: #fff;
            border: 1.5px solid #e8edf5;
            border-radius: 12px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            color: #444;
            transition: all .22s;
            gap: 10px;
            user-select: none;
        }

        .module-card:hover {
            border-color: #1a3a6e;
            background: #f0f4ff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 58, 110, .12);
            color: #1a3a6e;
        }

        .module-card.active {
            border-color: #1a3a6e;
            background: #e8efff;
            box-shadow: 0 4px 16px rgba(26, 58, 110, .18);
            color: #1a3a6e;
        }

        .mod-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            flex-shrink: 0;
        }

        .module-card span {
            font-size: 11px;
            font-weight: 500;
            line-height: 1.4;
        }

        /* Colors */
        .c-blue {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .c-green {
            background: #dcfce7;
            color: #16a34a;
        }

        .c-orange {
            background: #ffedd5;
            color: #ea580c;
        }

        .c-purple {
            background: #ede9fe;
            color: #7c3aed;
        }

        .c-teal {
            background: #ccfbf1;
            color: #0f766e;
        }

        .c-red {
            background: #fee2e2;
            color: #dc2626;
        }

        .c-yellow {
            background: #fef9c3;
            color: #a16207;
        }

        .c-pink {
            background: #fce7f3;
            color: #be185d;
        }

        .c-indigo {
            background: #e0e7ff;
            color: #4338ca;
        }

        /* ── RIGHT PANEL – Sub-menu ─────────────────── */
        .panel-right {
            flex: 1;
            background: #f4f6fb;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .panel-right-header {
            padding: 18px 24px 14px;
            border-bottom: 1px solid #e2e6f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-right-header .mod-icon-sm {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .panel-right-header h5 {
            font-size: 14px;
            font-weight: 700;
            color: #1a3a6e;
            margin: 0;
        }

        .sub-content {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
        }

        /* Empty state */
        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #b0b8cc;
            text-align: center;
            gap: 12px;
        }

        .empty-state i {
            font-size: 52px;
        }

        .empty-state p {
            font-size: 13px;
            font-weight: 500;
        }

        /* Sub-cards grid */
        .sub-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .sub-card {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 12px;
            padding: 16px;
            background: #fff;
            border: 1.5px solid #e2e6f0;
            border-radius: 12px;
            cursor: pointer;
            text-decoration: none;
            color: #333;
            transition: all .25s ease;
        }

        .sub-card:hover {
            border-color: #1a3a6e;
            background: #f8faff;
            color: #1a3a6e;
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(26, 58, 110, .08);
        }

        .sub-card .sc-icon {
            width: 100px;
            height: 100px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            flex-shrink: 0;
            overflow: hidden;
            background: #fff;
            padding: 6px;
        }

        .sub-card .sc-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sub-card .sc-text p {
            margin: 0 0 2px 0;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .sub-card .sc-text span {
            font-size: 10px;
            color: #778;
            line-height: 1.3;
            display: block;
        }

        /* Scrollbar */
        .modules-grid::-webkit-scrollbar,
        .sub-content::-webkit-scrollbar {
            width: 5px;
        }

        .modules-grid::-webkit-scrollbar-track,
        .sub-content::-webkit-scrollbar-track {
            background: transparent;
        }

        .modules-grid::-webkit-scrollbar-thumb,
        .sub-content::-webkit-scrollbar-thumb {
            background: #c8d0e0;
            border-radius: 10px;
        }

        /* ── Footer ─────────────────────────────────── */
        .bottom-footer {
            padding: 8px 24px;
            border-top: 1px solid #e2e6f0;
            background: #fff;
            font-size: 10.5px;
            color: #9aa;
            text-align: center;
            flex-shrink: 0;
        }
    </style>
</head>

<body>
    <div class="bg-campus"></div>
    <div class="bg-overlay"></div>

    <div class="page-wrapper">
        <div class="main-container">

            {{-- ═══ TOP HEADER ═══ --}}
            <div class="top-header">
                <div class="brand">
                    <img src="{{ asset('assets/img/logouis.png') }}" alt="Logo UIS" class="brand-logo">
                    <div class="brand-text">
                        <p>Sistem Informasi Akreditasi</p>
                        <h6>UNIVERSITAS IBNU SINA</h6>
                    </div>
                </div>
                <div class="header-btns">
                    <a href="{{ route('profile') }}" class="btn-hdr">
                        <i class="bi bi-person-circle"></i> Halaman Profil
                    </a>
                    <a href="{{ route('logout') }}" class="btn-hdr"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="bi bi-box-arrow-right"></i> Keluar
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="GET" style="display:none;"></form>
                </div>
            </div>

            {{-- ═══ CONTENT ═══ --}}
            <div class="content-area">

                {{-- Left panel --}}
                <div class="panel-left">
                    <div class="panel-left-header">
                        <h5><i class="bi bi-grid-3x3-gap me-2"></i>Daftar Modul</h5>
                    </div>
                    <div class="modules-grid">

                        <div class="module-card" onclick="loadSub(this,'dashboard')">
                            <div class="mod-icon c-blue"><i class="bi bi-speedometer2"></i></div>
                            <span>Dashboard</span>
                        </div>

                        <div class="module-card" onclick="loadSub(this,'users')">
                            <div class="mod-icon c-green"><i class="bi bi-people-fill"></i></div>
                            <span>Manajemen Pengguna</span>
                        </div>

                        <div class="module-card" onclick="loadSub(this,'akreditasi')">
                            <div class="mod-icon c-orange"><i class="bi bi-journal-richtext"></i></div>
                            <span>SIM Akreditasi</span>
                        </div>

                        <div class="module-card" onclick="loadSub(this,'unitkerja')">
                            <div class="mod-icon c-purple"><i class="bi bi-building"></i></div>
                            <span>Unit Kerja</span>
                        </div>

                        <div class="module-card" onclick="loadSub(this,'laporan')">
                            <div class="mod-icon c-teal"><i class="bi bi-bar-chart-fill"></i></div>
                            <span>Laporan & Pelaporan</span>
                        </div>

                        <div class="module-card" onclick="loadSub(this,'mutu')">
                            <div class="mod-icon c-red"><i class="bi bi-shield-check"></i></div>
                            <span>Penjaminan Mutu</span>
                        </div>

                        <div class="module-card" onclick="loadSub(this,'pegawai')">
                            <div class="mod-icon c-yellow"><i class="bi bi-person"></i></div>
                            <span>Data Pegawai</span>
                        </div>

                        <div class="module-card" onclick="loadSub(this,'helpdesk')">
                            <div class="mod-icon c-pink"><i class="bi bi-headset"></i></div>
                            <span>Support & Helpdesk</span>
                        </div>

                        <div class="module-card" onclick="loadSub(this,'pengaturan')">
                            <div class="mod-icon c-indigo"><i class="bi bi-gear-wide-connected"></i></div>
                            <span>Pengaturan Sistem</span>
                        </div>

                    </div>
                </div>

                {{-- Right panel --}}
                <div class="panel-right" id="panel-right">
                    <div class="panel-right-header" id="right-header" style="display:none;">
                        <div class="mod-icon-sm" id="right-icon"></div>
                        <h5 id="right-title"></h5>
                    </div>
                    <div class="sub-content">
                        <div class="empty-state" id="empty-state">
                            <i class="bi bi-hand-index-thumb"></i>
                            <p>Pilih modul di sebelah kiri<br>untuk melihat menu turunannya</p>
                        </div>
                        <div class="sub-grid" id="sub-grid" style="display:none;"></div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="bottom-footer">
                &copy; {{ date('Y') }} Universitas Ibnu Sina &mdash; Sistem Informasi Akreditasi
            </div>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <script>
        // Sub-menu data per module
        const subMenus = {
            dashboard: {
                title: 'Dashboard',
                icon: '<i class="bi bi-speedometer2"></i>',
                iconClass: 'c-blue',
                items: [{
                        icon: 'bi-house-fill',
                        cls: 'c-blue',
                        href: '{{ route('dashboard') }}',
                        label: 'Halaman Utama',
                        desc: 'Ringkasan data akreditasi'
                    },
                    {
                        icon: 'bi-graph-up-arrow',
                        cls: 'c-green',
                        href: '#',
                        label: 'Statistik',
                        desc: 'Grafik & analisis data'
                    },
                ]
            },
            users: {
                title: 'Manajemen Pengguna',
                icon: '<i class="bi bi-people-fill"></i>',
                iconClass: 'c-green',
                items: [{
                        icon: 'bi-person-lines-fill',
                        cls: 'c-green',
                        href: '{{ route('users.index') }}',
                        label: 'Data Pengguna',
                        desc: 'Kelola akun pengguna'
                    },
                    {
                        icon: 'bi-person-plus-fill',
                        cls: 'c-blue',
                        href: '{{ route('users.create') }}',
                        label: 'Tambah Pengguna',
                        desc: 'Daftarkan pengguna baru'
                    },
                    {
                        icon: 'bi-shield-lock',
                        cls: 'c-red',
                        href: '#',
                        label: 'Hak Akses',
                        desc: 'Atur role & permission'
                    },
                ]
            },
            akreditasi: {
                title: 'SIM Akreditasi',
                icon: '<i class="bi bi-journal-richtext"></i>',
                iconClass: 'c-orange',
                items: [{
                        img: '{{ asset("assets/img/logo-lam-ifokom.png") }}',
                        href: '#',
                        label: 'LAM INFOKOM',
                        desc: 'Lembaga Akreditasi Informatika & Komputer'
                    },
                    {
                        img: '{{ asset("assets/img/logo-lamemba.png") }}',
                        href: '#',
                        label: 'LAMEMBA',
                        desc: 'Lembaga Akreditasi Manajemen & Bisnis'
                    },
                    {
                        img: '{{ asset("assets/img/logo-lamptkes.png") }}',
                        href: '#',
                        label: 'LAM Kes',
                        desc: 'Lembaga Akreditasi Kesehatan'
                    },
                    {
                        img: '{{ asset("assets/img/logo-lam-teknik.png") }}',
                        href: '#',
                        label: 'LAM TEKNIK',
                        desc: 'Lembaga Akreditasi Teknik & Rekayasa'
                    },
                ]
            },
            unitkerja: {
                title: 'Unit Kerja',
                icon: '<i class="bi bi-building"></i>',
                iconClass: 'c-purple',
                items: [{
                        icon: 'bi-diagram-3',
                        cls: 'c-purple',
                        href: '#',
                        label: 'Struktur Organisasi',
                        desc: 'Bagan unit kerja'
                    },
                    {
                        icon: 'bi-list-check',
                        cls: 'c-blue',
                        href: '#',
                        label: 'Daftar Unit Kerja',
                        desc: 'Kelola divisi & prodi'
                    },
                ]
            },
            laporan: {
                title: 'Laporan & Pelaporan',
                icon: '<i class="bi bi-bar-chart-fill"></i>',
                iconClass: 'c-teal',
                items: [{
                        icon: 'bi-file-earmark-bar-graph',
                        cls: 'c-teal',
                        href: '#',
                        label: 'Laporan Kinerja',
                        desc: 'Rekapitulasi kinerja'
                    },
                    {
                        icon: 'bi-printer',
                        cls: 'c-blue',
                        href: '#',
                        label: 'Cetak Laporan',
                        desc: 'Export PDF / Excel'
                    },
                    {
                        icon: 'bi-bell',
                        cls: 'c-orange',
                        href: '#',
                        label: 'Notifikasi Laporan',
                        desc: 'Pengingat & tenggat waktu'
                    },
                ]
            },
            mutu: {
                title: 'Penjaminan Mutu',
                icon: '<i class="bi bi-shield-check"></i>',
                iconClass: 'c-red',
                items: [{
                        icon: 'bi-check2-circle',
                        cls: 'c-red',
                        href: '#',
                        label: 'Audit Internal',
                        desc: 'Pelaksanaan audit mutu'
                    },
                    {
                        icon: 'bi-arrow-repeat',
                        cls: 'c-orange',
                        href: '#',
                        label: 'Tindak Lanjut',
                        desc: 'Temuan & perbaikan'
                    },
                    {
                        icon: 'bi-stars',
                        cls: 'c-yellow',
                        href: '#',
                        label: 'Standar Mutu',
                        desc: 'Standar nasional pendidikan'
                    },
                ]
            },
            pegawai: {
                title: 'Data Pegawai',
                icon: '<i class="bi bi-person"></i>',
                iconClass: 'c-yellow',
                items: [{
                        icon: 'bi-person',
                        cls: 'c-yellow',
                        href: '#',
                        label: 'Data Dosen',
                        desc: 'Profil & kompetensi dosen'
                    },
                    {
                        icon: 'bi-briefcase',
                        cls: 'c-purple',
                        href: '#',
                        label: 'Data Tendik',
                        desc: 'Tenaga kependidikan'
                    },
                    {
                        icon: 'bi-mortarboard',
                        cls: 'c-blue',
                        href: '#',
                        label: 'Riwayat Pendidikan',
                        desc: 'Kualifikasi akademik'
                    },
                ]
            },
            helpdesk: {
                title: 'Support & Helpdesk',
                icon: '<i class="bi bi-headset"></i>',
                iconClass: 'c-pink',
                items: [{
                        icon: 'bi-ticket-perforated',
                        cls: 'c-pink',
                        href: '#',
                        label: 'Tiket Dukungan',
                        desc: 'Ajukan permintaan bantuan'
                    },
                    {
                        icon: 'bi-question-circle',
                        cls: 'c-blue',
                        href: '#',
                        label: 'FAQ',
                        desc: 'Pertanyaan yang sering diajukan'
                    },
                    {
                        icon: 'bi-chat-dots',
                        cls: 'c-teal',
                        href: '#',
                        label: 'Live Chat',
                        desc: 'Hubungi tim support'
                    },
                ]
            },
            pengaturan: {
                title: 'Pengaturan Sistem',
                icon: '<i class="bi bi-gear-wide-connected"></i>',
                iconClass: 'c-indigo',
                items: [{
                        icon: 'bi-sliders',
                        cls: 'c-indigo',
                        href: '#',
                        label: 'Konfigurasi Umum',
                        desc: 'Pengaturan dasar sistem'
                    },
                    {
                        icon: 'bi-database',
                        cls: 'c-teal',
                        href: '#',
                        label: 'Backup Database',
                        desc: 'Cadangkan data sistem'
                    },
                    {
                        icon: 'bi-envelope-at',
                        cls: 'c-orange',
                        href: '#',
                        label: 'Pengaturan Email',
                        desc: 'Konfigurasi SMTP & template'
                    },
                ]
            },
        };

        let activeCard = null;

        function loadSub(el, key) {
            // Toggle active card
            if (activeCard) activeCard.classList.remove('active');
            if (activeCard === el) {
                // clicked same card – close panel
                activeCard = null;
                document.getElementById('empty-state').style.display = 'flex';
                document.getElementById('sub-grid').style.display = 'none';
                document.getElementById('right-header').style.display = 'none';
                return;
            }
            el.classList.add('active');
            activeCard = el;

            const data = subMenus[key];
            if (!data) return;

            // Set right header
            const rHeader = document.getElementById('right-header');
            rHeader.style.display = 'flex';
            const iconEl = document.getElementById('right-icon');
            iconEl.className = 'mod-icon-sm ' + data.iconClass;
            iconEl.innerHTML = data.icon;
            document.getElementById('right-title').textContent = data.title;

            // Build sub-cards
            const grid = document.getElementById('sub-grid');
            grid.innerHTML = '';
            data.items.forEach(item => {
                const iconHtml = item.img
                    ? `<img src="${item.img}" alt="${item.label}">`
                    : `<i class="bi ${item.icon}"></i>`;
                const clsExtra = item.img ? '' : (item.cls || '');
                grid.innerHTML += `
                <a href="${item.href}" class="sub-card">
                    <div class="sc-icon ${clsExtra}">${iconHtml}</div>
                    <div class="sc-text">
                        <p>${item.label}</p>
                        <span>${item.desc}</span>
                    </div>
                </a>`;
            });

            document.getElementById('empty-state').style.display = 'none';
            grid.style.display = 'grid';
        }
    </script>
</body>

</html>
