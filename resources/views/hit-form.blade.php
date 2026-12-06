<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form - BeAD Outbound</title>
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            background: #e3f1fc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 34px; /* ruang untuk gelombang di atas kartu */
        }

        .main-container {
            width: 100%;
            max-width: 560px;
            margin: auto;
        }

        /* ===== KARTU DENGAN GELOMBANG DI ATAS ===== */
        .right-section {
            width: 100%;
            position: relative;
            background:
                linear-gradient(180deg, #ffffff 0%, rgba(255, 255, 255, 0) 14%),
                radial-gradient(circle at 10% 26%, rgba(168, 210, 250, .38) 0, transparent 36%),
                radial-gradient(circle at 92% 34%, rgba(196, 228, 253, .55) 0, transparent 38%),
                radial-gradient(circle at 18% 66%, rgba(208, 234, 254, .60) 0, transparent 40%),
                radial-gradient(circle at 88% 82%, rgba(156, 203, 246, .32) 0, transparent 38%),
                radial-gradient(circle at 48% 100%, rgba(190, 224, 251, .50) 0, transparent 44%),
                #ffffff;
            padding: 18px 32px 88px;
            border-radius: 0 0 34px 34px;
            /* drop-shadow supaya bayangan ikut bentuk gelombang */
            filter: drop-shadow(0 2px 4px rgba(20, 73, 120, .08)) drop-shadow(0 20px 40px rgba(20, 73, 120, .18));
        }

        .right-section::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: -80px;
            height: 81px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 90' preserveAspectRatio='none'%3E%3Cpath fill='%23ffffff' d='M0 90 L0 52 C0 28 10 18 24 22 C40 27 48 46 62 40 C76 34 80 8 92 10 C98 11 100 22 100 40 L100 90 Z'/%3E%3C/svg%3E") center / 100% 100% no-repeat;
            pointer-events: none;
        }

        /* GUNUNG & PINUS DI BAWAH KARTU */
        .right-section::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 100px;
            border-radius: 0 0 34px 34px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 600 100'%3E%3Cpolygon fill='%231765a8' opacity='.10' points='0,100 0,62 70,34 130,60 210,22 290,64 370,30 450,58 520,36 600,60 600,100'/%3E%3Cpolygon fill='%2312376e' opacity='.07' points='0,100 0,80 90,62 170,82 260,58 350,84 440,64 520,82 600,70 600,100'/%3E%3Cg fill='%23ff8a2b' opacity='.25'%3E%3Cpath d='M32 100 L40 68 L48 100z'/%3E%3Cpath d='M52 100 L58 78 L64 100z'/%3E%3Cpath d='M540 100 L548 72 L556 100z'/%3E%3Cpath d='M560 100 L568 62 L576 100z'/%3E%3C/g%3E%3C/svg%3E") bottom center / 100% auto no-repeat;
            pointer-events: none;
            z-index: 0;
        }

        /* LOGO */
        .form-logo {
            display: block;
            width: 155px;
            max-width: 70%;
            height: auto;
            object-fit: contain;
            margin: -22px auto 14px;
            position: relative;
            z-index: 1;
        }

        /* JUDUL */
        .form-header {
            position: relative;
            z-index: 1;
            margin-bottom: 20px;
            text-align: center;
        }

        .form-header h1 {
            font-size: 20.5px;
            font-weight: 800;
            letter-spacing: -.5px;
            color: #12376e;
            line-height: 1.3;
        }

        .form-header h1 span {
            color: #ff7a1a;
        }

        .orange-line {
            width: 110px;
            height: 4px;
            background: #ff8a2b;
            border-radius: 5px;
            margin: 14px auto 0;
        }

        /* ===== FIELD + IKON ===== */
        /* PANEL PEMBUNGKUS SEMUA FIELD */
        .form-panel {
            position: relative;
            z-index: 5;
            /* makin kecil angka terakhir = makin transparan */
            background: linear-gradient(135deg, rgba(255, 255, 255, .62), rgba(255, 255, 255, .28));
            border: 1px solid rgba(255, 255, 255, .85);
            border-radius: 20px;
            padding: 18px 16px 4px;
            box-shadow:
                0 12px 32px rgba(23, 101, 168, .16),
                inset 0 1px 0 rgba(255, 255, 255, .9);
            -webkit-backdrop-filter: blur(8px);
            backdrop-filter: blur(8px);
        }

        .form-panel .form-group::before {
            background-color: #ffffff;
            box-shadow: 0 1px 4px rgba(20, 73, 120, .10);
        }

        .form-group {
            margin-bottom: 13px;
            padding-left: 64px;
            position: relative;
            z-index: 1;
        }

        .form-group::before {
            content: "";
            position: absolute;
            left: 0;
            top: 19px;
            width: 48px;
            height: 48px;
            border-radius: 13px;
            background-color: #eef3fa;
            background-repeat: no-repeat;
            background-position: center;
            background-size: 23px 23px;
        }

        .form-group.ic-nama::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2312376e'%3E%3Ccircle cx='12' cy='7.5' r='4.5'/%3E%3Cpath d='M3.5 21c0-4.7 3.8-7.5 8.5-7.5s8.5 2.8 8.5 7.5z'/%3E%3C/svg%3E");
        }

        .form-group.ic-perusahaan::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2312376e'%3E%3Cpath d='M9 3h6a2 2 0 0 1 2 2v2h-2V5H9v2H7V5a2 2 0 0 1 2-2z'/%3E%3Cpath d='M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v3H3z'/%3E%3Cpath d='M3 13.5h7v1.5h4v-1.5h7V19a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z'/%3E%3C/svg%3E");
        }

        .form-group.ic-wa::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2312376e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M3 21l1.7-5A8.5 8.5 0 1 1 8 19.3z'/%3E%3Cpath d='M9 8.5c0 3.5 3 6.5 6.5 6.5l1-1.5-2-1-1 .8c-.9-.4-1.8-1.3-2.2-2.2l.8-1-1-2z'/%3E%3C/svg%3E");
        }

        .form-group.ic-peserta::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2312376e'%3E%3Ccircle cx='9' cy='8' r='3.7'/%3E%3Cpath d='M2 20c0-3.9 3.1-6.3 7-6.3s7 2.4 7 6.3z'/%3E%3Ccircle cx='17' cy='8.5' r='2.8'/%3E%3Cpath d='M17.5 13.8c3 .2 4.9 2.1 4.9 5.2h-4.2c0-2-.5-3.7-1.6-4.9z'/%3E%3C/svg%3E");
        }

        .form-group.ic-lokasi::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2312376e'%3E%3Cpath fill-rule='evenodd' d='M12 1.5a7.5 7.5 0 0 0-7.5 7.5c0 5.6 7.5 13.5 7.5 13.5s7.5-7.9 7.5-13.5A7.5 7.5 0 0 0 12 1.5zm0 10.2a2.7 2.7 0 1 1 0-5.4 2.7 2.7 0 0 1 0 5.4z'/%3E%3C/svg%3E");
        }

        .form-group.tanggal-mulai::before {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2312376e' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Crect x='3' y='5' width='18' height='16' rx='2'/%3E%3Cpath d='M16 3v4M8 3v4M3 11h18'/%3E%3C/svg%3E");
        }

        /* TANGGAL SELESAI: TANPA IKON, TAPI TETAP LURUS */
        .form-group.tanggal-selesai::before {
            display: none;
        }

        .form-group.dropdown-open {
            z-index: 30;
        }

        .form-group > label {
            display: block;
            color: #12376e;
            font-weight: 700;
            font-size: 13px;
            margin-bottom: 6px;
        }

        .form-group input:not([type="radio"]):not(.location-search) {
            width: 100%;
            height: 40px;
            padding: 0 16px;
            border: 1px solid #d9e0ea;
            border-radius: 10px;
            outline: none;
            background: #fff;
            color: #25344a;
            font-size: 13.5px;
            box-shadow: 0 1px 2px rgba(20, 73, 120, .06);
            transition: .2s;
        }

        .form-group input:not([type="radio"]):not(.location-search):focus {
            border-color: #1688c7;
            box-shadow: 0 0 0 3px rgba(22,136,199,.12);
        }

        .form-group input::placeholder {
            color: #8f98a8;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 6px;
        }

        .success {
            position: relative;
            z-index: 1;
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        .alert-error {
            position: relative;
            z-index: 1;
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 18px;
        }

        /* ===== DROPDOWN LOKASI ===== */
        .location-dropdown {
            position: relative;
            width: 100%;
        }

        .location-toggle {
            width: 100%;
            height: 40px;
            padding: 0 16px;
            background: #fff;
            border: 1px solid #d9e0ea;
            border-radius: 10px;
            color: #8a93a3;
            text-align: left;
            font-size: 13.5px;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 1px 2px rgba(20, 73, 120, .06);
            transition: .2s;
        }

        .location-toggle:hover,
        .location-toggle.active {
            border-color: #1688c7;
        }

        .location-toggle .arrow {
            width: 18px;
            height: 18px;
            flex: 0 0 18px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2312376e' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E") center / contain no-repeat;
            transition: transform .2s;
        }

        .location-toggle.active .arrow {
            transform: rotate(180deg);
        }

        .location-options {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            width: 100%;
            max-height: 220px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid #d4dce7;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(20, 73, 120, .12);
            z-index: 50;
            padding: 8px;
        }

        .location-options.show {
            display: block;
        }

        .location-search {
            position: sticky;
            top: 0;
            z-index: 2;
            width: 100%;
            height: 40px;
            padding: 0 12px;
            margin-bottom: 8px;
            border: 1px solid #d4dce7;
            border-radius: 7px;
            outline: none;
            font-size: 13px;
            color: #12376e;
            background: #fff;
        }

        .location-search:focus {
            border-color: #1688c7;
            box-shadow: 0 0 0 3px rgba(22, 136, 199, .10);
        }

        #noLocationFound {
            padding: 12px;
            color: #8a93a3;
            font-size: 13px;
            text-align: center;
        }

        .location-option {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-start;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 6px;
            cursor: pointer;
            color: #12376e;
            font-size: 14px;
        }

        .location-option:hover {
            background: #eaf6ff;
        }

        .location-option input[type="radio"] {
            width: 18px;
            height: 18px;
            min-width: 18px;
            margin: 0;
            cursor: pointer;
            accent-color: #ff902e;
        }

        .location-option label {
            flex: 1;
            margin: 0;
            cursor: pointer;
            color: #12376e;
            font-size: 14px;
            font-weight: 500;
        }

        /* ===== TURNSTILE ===== */
        .form-group.turnstile-group {
            padding-left: 0;
            margin-top: 16px;
            display: flex;
            justify-content: center;
        }

        .form-group.turnstile-group::before {
            display: none;
        }

        /* ===== TOMBOL KIRIM ===== */
        .submit-button {
            width: 100%;
            margin-top: 8px;
            padding: 13px;
            background: linear-gradient(90deg, #ff852e, #ff9a35);
            color: white;
            border: none;
            border-radius: 999px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: .25s;
            position: relative;
            z-index: 1;
            box-shadow: 0 6px 16px rgba(255,133,46,.3);
        }

        .submit-button::before {
            content: "";
            width: 20px;
            height: 20px;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white'%3E%3Cpath d='M2.5 11.2 21 3.2c.8-.3 1.5.5 1.2 1.3L15 21.2c-.4.9-1.6.9-2 0l-2.6-6.1-6.4-2.3c-1-.4-1-1.2-.1-1.6zm6.6 1.4 3.6 1.3 1 2.4 3.9-9.2z'/%3E%3C/svg%3E") center / contain no-repeat;
        }

        .submit-button:hover {
            background: #e87525;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(255,133,46,.4);
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 1000px) {
            body { padding: 105px 25px 30px; }
            .main-container { max-width: 560px; }
            .right-section { padding: 18px 28px 86px; }
        }

        @media (max-width: 480px) {
            body { padding: 75px 15px 20px; }

            .right-section {
                padding: 14px 20px 74px;
                border-radius: 0 0 24px 24px;
            }

            .right-section::after {
                height: 60px;
                border-radius: 0 0 24px 24px;
            }

            .right-section::before {
                top: -56px;
                height: 57px;
            }

            .form-logo { width: 135px; margin-top: -10px; }
            .form-panel { padding: 16px 12px 4px; }
            .form-header { margin-bottom: 20px; }
            .form-header h1 { font-size: 19px; }

            .form-group { padding-left: 0; }
            .form-group::before { display: none; }
            .form-group > label { font-size: 14px; }

            .location-option { padding: 10px; }
            .submit-button { font-size: 16px; }
        }
    </style>
</head>

<body>

<div class="main-container">

    <section class="right-section">

        <!-- LOGO -->
        <img src="{{ asset('images/logo_Bead.png') }}"
             alt="Logo BeAD Outbound"
             class="form-logo">

        <!-- JUDUL FORM -->
        <div class="form-header">
            <h1>Ajukan permintaan kegiatan<br>outbound bersama <span>BeAD!</span></h1>
            <div class="orange-line"></div>
        </div>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        <form action="{{ route('hit-form.store') }}" method="POST">
            @csrf

            <!-- PANEL FIELD -->
            <div class="form-panel">

            <div class="form-group ic-nama">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                    value="{{ old('nama') }}"
                    placeholder="Masukkan nama lengkap" required>
                @error('nama')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group ic-perusahaan">
                <label for="perusahaan">Nama Perusahaan</label>
                <input type="text" id="perusahaan" name="perusahaan"
                    value="{{ old('perusahaan') }}"
                    placeholder="Masukkan nama perusahaan" required>
                @error('perusahaan')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group ic-wa">
                <label for="whatsapp">Nomor WhatsApp</label>
                <input type="text" id="whatsapp" name="whatsapp"
                    value="{{ old('whatsapp') }}"
                    placeholder="Contoh: 081234567890" required>
                @error('whatsapp')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group ic-peserta">
                <label for="jumlah_peserta">Jumlah Peserta</label>
                <input type="number" id="jumlah_peserta" name="jumlah_peserta"
                    min="1"
                    value="{{ old('jumlah_peserta') }}"
                    placeholder="Masukkan jumlah peserta" required>
                @error('jumlah_peserta')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group ic-lokasi">
                <label>Lokasi</label>

                <div class="location-dropdown" id="locationDropdown">
                    <button type="button"
                            class="location-toggle"
                            id="locationToggle"
                            aria-expanded="false"
                            aria-controls="locationOptions">
                        <span id="locationText">Pilih lokasi yang diinginkan</span>
                        <span class="arrow"></span>
                    </button>

                    <div class="location-options" id="locationOptions">
                        <input
                            type="text"
                            id="locationSearch"
                            class="location-search"
                            placeholder="Cari lokasi..."
                            autocomplete="off"
                        >

                        <div id="noLocationFound" style="display: none;">
                            Lokasi tidak ditemukan.
                        </div>

                        @foreach($lokasis as $lokasi)
                            <div class="location-option">
                                <input
                                    type="radio"
                                    name="lokasi_ids[]"
                                    value="{{ $lokasi->id }}"
                                    id="lokasi{{ $lokasi->id }}"
                                    @checked(in_array($lokasi->id, old('lokasi_ids', [])))
                                >

                                <label for="lokasi{{ $lokasi->id }}">
                                    {{ $lokasi->nama_lokasi }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>

                @error('lokasi_ids')
                    <p class="error">{{ $message }}</p>
                @enderror

                @error('lokasi_ids.*')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <!-- TANGGAL RENCANA ACARA -->
            <div class="form-group tanggal-mulai">
                <label for="tanggal_mulai">Rencana Tanggal Mulai Acara</label>
                <input
                    type="date"
                    id="tanggal_mulai"
                    name="tanggal_mulai"
                    value="{{ old('tanggal_mulai') }}"
                    min="{{ date('Y-m-d') }}"
                    required
                >
                @error('tanggal_mulai')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group tanggal-selesai">
                <label for="tanggal_selesai">Rencana Tanggal Selesai Acara</label>
                <input
                    type="date"
                    id="tanggal_selesai"
                    name="tanggal_selesai"
                    value="{{ old('tanggal_selesai') }}"
                    min="{{ old('tanggal_mulai', date('Y-m-d')) }}"
                    required
                >
                @error('tanggal_selesai')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            </div>
            <!-- /PANEL FIELD -->

            <!-- CLOUDFLARE TURNSTILE -->
            <div class="form-group turnstile-group">
                <div class="cf-turnstile"
                    data-sitekey="{{ config('services.cloudflare.turnstile_site_key') }}">
                </div>
            </div>

            <button type="submit" class="submit-button">
                Kirim
            </button>
        </form>

    </section>

</div>

<script>
    const locationToggle = document.getElementById('locationToggle');
    const locationOptions = document.getElementById('locationOptions');
    const locationText = document.getElementById('locationText');
    const locationDropdown = document.getElementById('locationDropdown');
    const locationFormGroup = locationDropdown.closest('.form-group');
    const locationSearch = document.getElementById('locationSearch');
    const noLocationFound = document.getElementById('noLocationFound');

    function closeDropdown() {
        locationOptions.classList.remove('show');
        locationToggle.classList.remove('active');
        locationToggle.setAttribute('aria-expanded', 'false');
        locationFormGroup.classList.remove('dropdown-open');
    }

    // Buka atau tutup dropdown
    locationToggle.addEventListener('click', function () {
        const isOpen = locationOptions.classList.toggle('show');

        locationToggle.classList.toggle('active', isOpen);
        locationToggle.setAttribute('aria-expanded', isOpen);
        locationFormGroup.classList.toggle('dropdown-open', isOpen);

        if (isOpen) {
            locationSearch.value = '';
            filterLocations();
            locationSearch.focus();
        }
    });

    // Cari lokasi berdasarkan nama
    function filterLocations() {
        const keyword = locationSearch.value.toLowerCase().trim();
        const options = locationOptions.querySelectorAll('.location-option');
        let visibleCount = 0;

        options.forEach(function (option) {
            const name = option.querySelector('label').textContent.toLowerCase();

            if (name.includes(keyword)) {
                option.style.display = 'flex';
                visibleCount++;
            } else {
                option.style.display = 'none';
            }
        });

        noLocationFound.style.display = visibleCount === 0 ? 'block' : 'none';
    }

    locationSearch.addEventListener('input', filterLocations);

    // Perbarui teks sesuai lokasi terpilih
    function updateLocationText() {
        const selected = document.querySelector('input[name="lokasi_ids[]"]:checked');

        if (!selected) {
            locationText.textContent = 'Pilih lokasi yang diinginkan';
            locationText.style.color = '#8a93a3';
        } else {
            locationText.textContent = selected.closest('.location-option')
                .querySelector('label').textContent.trim();
            locationText.style.color = '#12376e';
        }
    }

    document.querySelectorAll('input[name="lokasi_ids[]"]').forEach(function (radio) {
        radio.addEventListener('change', function () {
            updateLocationText();
            closeDropdown();
        });
    });

    // Tutup dropdown jika klik di luar
    document.addEventListener('click', function (event) {
        if (!locationDropdown.contains(event.target)) {
            closeDropdown();
        }
    });

    updateLocationText();

    // Batas minimal tanggal selesai
    const tanggalMulai = document.getElementById('tanggal_mulai');
    const tanggalSelesai = document.getElementById('tanggal_selesai');

    tanggalMulai.addEventListener('change', function () {
        tanggalSelesai.min = tanggalMulai.value;

        if (tanggalSelesai.value && tanggalSelesai.value < tanggalMulai.value) {
            tanggalSelesai.value = '';
        }
    });
</script>

</body>
</html>