
<x-filament-panels::page>
    <style>
        .stok-tabs {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            margin: 15px auto 25px;
        }

        .stok-tab-button {
            min-width: 175px;
            padding: 15px 28px;
            border-radius: 12px;
            background: linear-gradient(
                135deg,
                #08285f 0%,
                #104783 55%,
                #1766a8 100%
            );
            color: white !important;
            font-size: 16px;
            font-weight: 700;
            box-shadow: 0 4px 10px rgba(8, 40, 95, .20);
            transition: all .2s ease;
            border: none;
        }

        .stok-tab-button:hover {
            background: linear-gradient(
                135deg,
                #1766a8,
                #3989dc,
                #75b8f5
            );
            transform: translateY(-3px);
            box-shadow: 0 7px 15px rgba(8, 40, 95, .25);
        }

        .stok-tab-button.active {
            background: linear-gradient(
                135deg,
                #3989dc 0%,
                #1766a8 55%,
                #08285f 100%
            );
            outline: 3px solid #9bcaff;
            outline-offset: 2px;
        }

        @media (max-width: 640px) {
            .stok-tab-button {
                min-width: 130px;
                padding: 12px 16px;
            }
        }
    </style>

    <div class="stok-tabs">
        <button
            type="button"
            wire:click="$set('activeTab', 'data')"
            class="stok-tab-button {{ $activeTab === 'data' ? 'active' : '' }}"
        >
            Data Stok
        </button>

        <button
            type="button"
            wire:click="$set('activeTab', 'masuk')"
            class="stok-tab-button {{ $activeTab === 'masuk' ? 'active' : '' }}"
        >
            Stok Masuk
        </button>

        <button
            type="button"
            wire:click="$set('activeTab', 'keluar')"
            class="stok-tab-button {{ $activeTab === 'keluar' ? 'active' : '' }}"
        >
            Stok Keluar
        </button>
    </div>

    {{ $this->table }}
</x-filament-panels::page>
