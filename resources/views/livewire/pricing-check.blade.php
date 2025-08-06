<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-2xl shadow-md">
  <h2 class="text-2xl font-semibold mb-4 text-gray-800">Cek Ongkir</h2>
  
  <form wire:submit.prevent="searchDestination" class="flex flex-col space-y-4">
    <div>
      <label for="postalCode" class="block text-sm font-medium text-gray-700 mb-1">Kode Pos Tujuan</label>
      <input 
        type="text" 
        id="postalCode" 
        wire:model.defer="destination"
        placeholder="Masukkan kode pos" 
        class="w-full px-4 py-2 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
        required
      />
    </div>

    <button 
      type="submit" 
      class="bg-blue-600 text-white font-semibold py-2 rounded-xl hover:bg-blue-700 transition-all"
    >
      Cek Ongkir
    </button>
  </form>

  @if($result)
  <div class="mt-6">
    <h3 class="text-lg font-semibold mb-2 text-gray-800">Hasil Wilayah dengan Kode Pos {{ $destination }}:</h3>
    
    <ul class="space-y-2">
      @foreach($result as $item)
        <li class="p-4 bg-gray-50 border border-gray-200 rounded-xl shadow-sm">
          <div class="font-medium text-gray-900">{{ $item['label'] }}</div>
          <div class="text-sm text-gray-600">Kode Pos: {{ $item['zip_code'] }}</div>
        </li>
      @endforeach
    </ul>
  </div>
@endif

</div>
