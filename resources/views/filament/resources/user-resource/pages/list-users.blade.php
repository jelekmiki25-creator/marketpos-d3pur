
<x-filament-panels::page>
    <div class="user-page-design">

        <div class="user-banner">
            <div>
                <h2>Manajemen User</h2>
                <p>Kelola data pengguna dan hak akses sistem D3 PUR</p>
            </div>
            <div class="user-banner-icon">
                <x-heroicon-o-users />
            </div>
        </div>

        <div class="user-table-card">
            {{ $this->table }}
        </div>

    </div>

    <style>
        .user-page-design {
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .user-banner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 28px 32px;
            border-radius: 16px;
            color: white;
            background: linear-gradient(
                115deg,
                #08285f 0%,
                #104783 55%,
                #1766a8 100%
            );
            box-shadow: 0 8px 22px rgba(8, 40, 95, 0.18);
        }

        .user-banner h2 {
            color: white;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .user-banner p {
            color: #dceaff;
            font-size: 14px;
        }

        .user-banner-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.16);
        }

        .user-banner-icon svg {
            width: 32px;
            height: 32px;
            color: white;
        }

        .user-table-card {
            background: white;
            border: 1px solid #dce8f7;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 18px rgba(8, 40, 95, 0.07);
        }

        .dark .user-table-card {
            background: #172b49;
            border-color: #304866;
        }

        @media (max-width: 640px) {
            .user-banner {
                padding: 22px;
            }

            .user-banner h2 {
                font-size: 20px;
            }

            .user-table-card {
                padding: 12px;
            }
        }
    </style>
</x-filament-panels::page>
