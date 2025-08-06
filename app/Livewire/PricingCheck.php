<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Http;
use Livewire\Component;

class PricingCheck extends Component
{
    public $destination;
    public $result;

    public function searchDestination()
    {
        $response = Http::withHeader('key', config('rajaongkir.api_key'))
            ->get("https://rajaongkir.komerce.id/api/v1/destination/domestic-destination?search={$this->destination}&limit=5&offset=0");

        $this->result = $response->json('data');
    }
    public function render()
    {
        return view('livewire.pricing-check');
    }
}
