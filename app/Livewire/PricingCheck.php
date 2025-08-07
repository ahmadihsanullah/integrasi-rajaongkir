<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Http;
use Livewire\Component;

class PricingCheck extends Component
{
    public $destination;
    public $result;
    public $selectedLocationId;
    public $tariffs = [];

    public function searchDestination()
    {
        $response = Http::withHeader('key', config('rajaongkir.api_key'))
            ->get("https://rajaongkir.komerce.id/api/v1/destination/domestic-destination?search={$this->destination}&limit=5&offset=0");

        $this->result = $response->json('data');
    }

    public function selectLocation($locationId)
    {
        $this->selectedLocationId = $locationId;
        $this->checkPrice();
    }

    public function checkPrice()
    {
        $originId = config('rajaongkir.origin_id'); // misal 501
        $weight = 500; 

        $response = Http::withHeader('key', config('rajaongkir.api_key'))
            ->asForm()
            ->post('https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost', [
                'origin' => $originId,
                'destination' => $this->selectedLocationId,
                'weight' => $weight,
                'courier' => 'jne:sicepat:jnt',
                'price' => 'lowest'
            ]);
        
            $this->tariffs = $response->json('data') ?? [];
    }

    public function render()
    {
        return view('livewire.pricing-check');
    }
}
