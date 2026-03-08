<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\CounterSchedule;
use App\Models\Queue;

class TakeQueue extends Component
{
  public $appointment_date;
  public $counter_id;
  public $counters = [];
  public $success_queue_id = null;

  protected $rules = [
    'appointment_date' => 'required|date',
    'counter_id' => 'required|exists:counters,id',
  ];

  public function mount()
  {
    $this->appointment_date = date('Y-m-d');
    $this->loadCounters();
  }

  public function updatedAppointmentDate()
  {
    $this->counter_id = null;
    $this->loadCounters();
  }

  public function loadCounters()
  {
    $schedules = CounterSchedule::with('counter')
      ->where('date', $this->appointment_date)
      ->where('is_open', true)
      ->get();

    $this->counters = $schedules->map(function ($schedule) {
      $count = Queue::where('counter_id', $schedule->counter_id)
        ->where('appointment_date', $this->appointment_date)
        ->count();
      return [
        'id' => $schedule->counter_id,
        'name' => $schedule->counter->name,
        'available' => $schedule->max_quota - $count,
      ];
    })->filter(function ($counter) {
      return $counter['available'] > 0;
    });
  }

  public function submit()
  {
    $this->validate();

    $schedule = CounterSchedule::where('counter_id', $this->counter_id)
      ->where('date', $this->appointment_date)
      ->first();

    $currentCount = Queue::where('counter_id', $this->counter_id)
      ->where('appointment_date', $this->appointment_date)
      ->count();

    if ($currentCount >= $schedule->max_quota) {
      $this->addError('counter_id', 'The quota for this counter on this date is full.');
      return;
    }

    $lastQueue = Queue::where('counter_id', $this->counter_id)
      ->where('appointment_date', $this->appointment_date)
      ->max('queue_number');

    $queue = Queue::create([
      'counter_id' => $this->counter_id,
      'appointment_date' => $this->appointment_date,
      'queue_number' => $lastQueue ? $lastQueue + 1 : 1,
      'status' => 'waiting',
    ]);

    $this->success_queue_id = $queue->id;
  }

  public function render()
  {
    return view('livewire.take-queue')->layout('layouts.app');
  }
}
