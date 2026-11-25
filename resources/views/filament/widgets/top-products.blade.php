<x-filament-widgets::widget>

    <x-filament::section>

        <h2 class="text-lg font-bold mb-4">
            🏆 Produk Terlaris
        </h2>


        <table class="w-full text-sm">

            <thead>
                <tr>
                    <th class="text-left">
                        Produk
                    </th>

                    <th>
                        Terjual
                    </th>
                </tr>
            </thead>


            <tbody>

                @foreach($this->getTopProducts() as $item)

                <tr>
                    <td>
                        {{ $item->product->nama_produk ?? '-' }}
                    </td>

                    <td class="text-center">
                        {{ $item->total_qty }}
                    </td>
                </tr>

                @endforeach

            </tbody>

        </table>

    </x-filament::section>

</x-filament-widgets::widget>