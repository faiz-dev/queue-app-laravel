<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Queue;

class MyQueueStatus extends Component
{
  public $queue_id;

  public function mount($id)
  {
    $this->queue_id = $id;
  }

  public function render()
  {
    $queue = Queue::with('counter')->findOrFail($this->queue_id);

    // Find how many people are waiting before this queue
    $queuesAhead = 0;
    if ($queue->status === 'waiting') {
      $queuesAhead = Queue::where('counter_id', $queue->counter_id)
        ->where('appointment_date', $queue->appointment_date)
        ->where('status', 'waiting')
        ->where('queue_number', '<', $queue->queue_number)
        ->count();
    }

    return view('livewire.my-queue-status', compact('queue', 'queuesAhead'))
      ->layout('layouts.app');
  }
}
