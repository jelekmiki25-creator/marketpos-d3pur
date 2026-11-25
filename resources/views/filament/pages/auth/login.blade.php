
<x-filament-panels::page.simple>
    <div class="pos-login-wrapper">
        <div class="pos-login-card">

            {{-- PANEL KIRI --}}
            <div class="pos-left">

                <div class="pos-brand">
                    <img src="{{ asset('images/logo-d3-pur.png') }}" alt="Logo Toko D3 Pur">
                </div>

                <h1>MarketPOS</h1>
                <h3>Point of Sale System</h3>

                <p class="pos-description">
                    Kelola transaksi dan pantau perkembangan penjualan
                    Toko D3 Pur dengan lebih mudah.
                </p>

                {{-- ILUSTRASI POS --}}
                <div class="dashboard-art">

                    {{-- GRAFIK --}}
                    <div class="art-sales">
                        <div class="art-heading">
                            <svg viewBox="0 0 24 24">
                                <path d="M3 3v18h18M7 14l4-4 4 3 6-7"
                                    fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"/>
                            </svg>
                            <span>Grafik Penjualan</span>
                        </div>

                        <div class="chart">
                            <div class="chart-grid">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>

                            <div class="chart-bars">
                                <i style="height:35%"></i>
                                <i style="height:55%"></i>
                                <i style="height:43%"></i>
                                <i style="height:75%"></i>
                                <i style="height:60%"></i>
                                <i style="height:92%"></i>
                                <i style="height:72%"></i>
                            </div>
                        </div>

                        <div class="chart-labels">
                            <span>Sen</span><span>Sel</span><span>Rab</span>
                            <span>Kam</span><span>Jum</span><span>Sab</span>
                            <span>Min</span>
                        </div>
                    </div>

                    {{-- DUA KARTU SEJAJAR --}}
                    <div class="art-bottom">

                        <div class="art-item">
                            <svg viewBox="0 0 24 24">
                                <path d="M5 3h14v18l-3-2-4 2-4-2-3 2V3Z"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="M8 8h8M8 12h8M8 16h4"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                            <div>
                                <strong>Transaksi</strong>
                                <small>Penjualan tercatat</small>
                            </div>
                        </div>

                        <div class="art-item">
                            <svg viewBox="0 0 24 24">
                                <path d="m12 3 9 5-9 5-9-5 9-5Z"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="M3 8v9l9 5 9-5V8M12 13v9"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.8" stroke-linejoin="round"/>
                            </svg>
                            <div>
                                <strong>Stok Barang</strong>
                                <small>Data produk terkelola</small>
                            </div>
                        </div>

                    </div>

                    {{-- KERANJANG --}}
                    <div class="cart-decoration">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 3h2l2.2 12.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 8H6"
                                fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round"/>
                            <circle cx="10" cy="21" r="1.5" fill="currentColor"/>
                            <circle cx="18" cy="21" r="1.5" fill="currentColor"/>
                        </svg>
                    </div>

                </div>

                <div class="pos-store">TOKO D3 PUR</div>
            </div>

            {{-- PANEL KANAN --}}
            <div class="pos-right">

                <div class="pos-login-heading">
                    <span class="pos-label">ADMIN LOGIN</span>
                    <h2>Selamat Datang</h2>
                    <p>
                        Silakan masuk menggunakan akun Anda
                        untuk melanjutkan ke sistem MarketPOS.
                    </p>
                </div>

                <x-filament-panels::form wire:submit="authenticate">
                    {{ $this->form }}

                    <x-filament-panels::form.actions
                        :actions="$this->getCachedFormActions()"
                        :full-width="$this->hasFullWidthFormActions()"
                    />
                </x-filament-panels::form>

                <div class="pos-security">
                    🔒 Akses khusus pengguna terdaftar
                </div>

            </div>
        </div>
    </div>

    <style>
        .fi-simple-main {
            width: 100% !important;
            max-width: 1100px !important;
        }

        .fi-simple-page {
            padding: 0 !important;
        }

        .pos-login-wrapper {
            width: 100%;
            min-height: 85vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            background: #edf1f6;
        }

        .pos-login-card {
            width: 100%;
            max-width: 1100px;
            min-height: 680px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            overflow: hidden;
            border-radius: 20px;
            background: white;
            box-shadow: 0 15px 45px rgba(30,58,90,.12);
        }

        /* PANEL KIRI */
        .pos-left {
            background: linear-gradient(135deg, #254b78, #356b9f 55%, #477fae);
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 28px 45px;
            position: relative;
            overflow: hidden;
        }

        .pos-left::before,
        .pos-left::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.045);
            pointer-events: none;
        }

        .pos-left::before {
            width: 300px;
            height: 300px;
            top: -140px;
            left: -120px;
        }

        .pos-left::after {
            width: 260px;
            height: 260px;
            bottom: -130px;
            right: -100px;
        }

        .pos-left > * {
            position: relative;
            z-index: 1;
        }

        /* LOGO */
        .pos-brand {
            width: 220px;
            height: 220px;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .pos-brand img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .pos-left h1 {
            color: white;
            font-size: 34px;
            font-weight: 800;
            line-height: 1.15;
            margin: -5px 0 5px;
        }

        .pos-left h3 {
            color: #e3edf7;
            font-size: 14px;
            font-weight: 500;
            margin: 0 0 10px;
        }

        .pos-description {
            max-width: 340px;
            color: #e6eff8;
            font-size: 13px;
            line-height: 1.6;
            margin: 0 0 15px;
        }

        /* ILUSTRASI */
        .dashboard-art {
            width: 100%;
            max-width: 365px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            margin: 5px auto 15px;
        }

        /* GRAFIK UTAMA */
        .art-sales {
            width: 100%;
            padding: 12px 15px;
            text-align: left;
            background: transparent;
        }

        .art-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        .art-heading svg {
            width: 23px;
            height: 23px;
            color: white;
        }

        .chart {
            height: 90px;
            position: relative;
            margin-top: 10px;
        }

        .chart-grid {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .chart-grid span {
            border-top: 1px dashed rgba(255,255,255,.35);
        }

        .chart-bars {
            position: absolute;
            inset: 0 5px;
            display: flex;
            align-items: end;
            justify-content: space-around;
            gap: 10px;
        }

        .chart-bars i {
            display: block;
            width: 10%;
            min-height: 10px;
            border-radius: 4px 4px 0 0;
            background: linear-gradient(180deg, #d5e9fa, #91b9dd);
        }

        .chart-labels {
            display: flex;
            justify-content: space-around;
            color: #e3edf7;
            font-size: 8px;
            margin-top: 5px;
        }

        /* TRANSAKSI DAN STOK */
        .art-bottom {
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            align-items: center;
        }

        .art-item {
            min-width: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 9px 4px;
            text-align: left;
            color: white;
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .art-item svg {
            width: 29px;
            height: 29px;
            flex-shrink: 0;
            color: white;
        }

        .art-item strong {
            display: block;
            color: white;
            font-size: 11px;
            white-space: nowrap;
        }

        .art-item small {
            display: block;
            color: #e3edf7;
            font-size: 9px;
            margin-top: 4px;
            white-space: nowrap;
        }

        /* KERANJANG */
        .cart-decoration {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            color: white;
            opacity: .9;
        }

        .cart-decoration svg {
            width: 32px;
            height: 32px;
        }

        .pos-store {
            color: white;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 3px;
            border-top: 1px solid rgba(255,255,255,.35);
            padding-top: 12px;
            width: 65%;
        }

        /* PANEL KANAN */
        .pos-right {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px;
            background: #fff;
        }

        .pos-login-heading {
            margin-bottom: 32px;
        }

        .pos-label {
            display: inline-block;
            color: #315d87;
            background: #eaf0f6;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 2px;
            padding: 8px 13px;
            border-radius: 5px;
            margin-bottom: 18px;
        }

        .pos-login-heading h2 {
            color: #254b78;
            font-size: 32px;
            font-weight: 800;
            margin: 0 0 10px;
        }

        .pos-login-heading p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.7;
            margin: 0;
        }

        .pos-right .fi-input-wrp {
            border-radius: 8px;
            border-color: #d7dee8;
        }

        .pos-right .fi-btn {
            border-radius: 8px;
            min-height: 45px;
        }

        .pos-security {
            margin-top: 35px;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            color: #94a3b8;
            font-size: 12px;
            text-align: center;
        }

        /* RESPONSIVE */
        @media (max-width: 800px) {
            .pos-login-wrapper {
                padding: 12px;
            }

            .pos-login-card {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .pos-left {
                padding: 25px 20px;
            }

            .pos-brand {
                width: 185px;
                height: 185px;
            }

            .pos-left h1 {
                font-size: 28px;
                margin-top: -5px;
            }

            .dashboard-art {
                max-width: 340px;
            }

            .pos-right {
                padding: 35px 25px;
            }

            .pos-login-heading h2 {
                font-size: 26px;
            }
        }

        @media (max-width: 380px) {
            .art-bottom {
                gap: 5px;
            }

            .art-item {
                gap: 6px;
            }

            .art-item svg {
                width: 24px;
                height: 24px;
            }

            .art-item strong {
                font-size: 10px;
            }

            .art-item small {
                font-size: 8px;
            }
        }
    </style>
</x-filament-panels::page.simple>
