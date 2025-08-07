<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-2xl shadow-md">
    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Cek Ongkir</h2>

    <form wire:submit.prevent="searchDestination" class="flex flex-col space-y-4">
        <div>
            <label for="postalCode" class="block text-sm font-medium text-gray-700 mb-1">Kode Pos Tujuan</label>
            <input type="text" id="postalCode" wire:model.defer="destination" placeholder="Masukkan kode pos"
                class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                required />
        </div>

        <button type="submit"
            class="bg-blue-600 text-white font-semibold py-2 rounded-xl hover:bg-blue-700 transition-all">
            Cek Ongkir
        </button>
    </form>

    @if ($result)
        <div class="mt-6">
            <h3 class="text-lg font-semibold mb-2 text-gray-800">Hasil Wilayah dengan Kode Pos {{ $destination }}:</h3>
            <ul class="space-y-2">
                @foreach ($result as $item)
                    <li class="p-4 bg-gray-50 border border-gray-200 rounded-xl shadow-sm">
                        <div class="font-medium text-gray-900">{{ $item['label'] }}</div>
                        <div class="text-sm text-gray-600">Kode Pos: {{ $item['zip_code'] }}</div>

                        <button wire:click="selectLocation({{ $item['id'] }})" wire:loading.attr="disabled"
                            class="mt-2 text-sm text-blue-600 hover:underline">
                            Pilih Wilayah Ini

                            <svg wire:loading wire:target="checkPrice" class="animate-spin h-5 w-5 mr-2 text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="checkPrice">Cek Ongkir</span>
                            <span wire:loading wire:target="checkPrice">Memuat...</span>
                        </button>

                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($tariffs)
        <div class="mt-6">
            <h3 class="text-lg font-semibold mb-2 text-gray-800">Harga Ongkir dari berbagai Kurir:</h3>

            <ul class="space-y-4">
                @foreach ($tariffs as $tarif)
                    <li class="p-4 bg-white border border-gray-200 rounded-xl shadow">
                        <div class="text-base font-bold text-gray-900">
                            {{ $tarif['name'] }} - {{ $tarif['service'] }}
                        </div>
                        <div class="text-sm text-gray-600 italic mb-1">
                            {{ $tarif['description'] }}
                        </div>
                        <div class="flex items-center justify-between text-sm text-gray-700">
                            <span class="font-semibold">Rp{{ number_format($tarif['cost'], 0, ',', '.') }}</span>
                            <span class="text-sm">⏱️ Estimasi: {{ $tarif['etd'] ?: 'Tidak tersedia' }}</span>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
