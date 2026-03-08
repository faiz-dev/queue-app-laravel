<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Counter;

class PublicDisplay extends Component
{
  public function render()
  {
    $counters = Counter::where('is_active', true)->with([
      'queues' => function ($query) {
        $query->where('appointment_date', date('Y-m-d'))
          ->where('status', 'calling');
      }
    ])->get();

    return view('livewire.public-display', compact('counters'))
      ->layout('layouts.app');
  }
}
