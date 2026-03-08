<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-xl shadow-md text-center" wire:poll.2s>
  <div class="mb-4">
    <h2 class="text-lg font-semibold text-gray-500">Nomor Antrian Anda</h2>
    <div class="text-6xl font-bold text-blue-600 my-2">{{ $queue->queue_number }}</div>
    <div class="text-xl text-gray-700">{{ $queue->counter->name }}</div>
  </div>

  <div class="mb-6 p-4 rounded-lg 
        @if($queue->status === 'waiting') bg-yellow-100 text-yellow-800 
        @elseif($queue->status === 'calling') bg-green-100 text-green-800 animate-pulse
        @elseif($queue->status === 'finished') bg-gray-100 text-gray-800
        @else bg-red-100 text-red-800 @endif
    ">
    <div class="text-sm font-medium uppercase tracking-wider">Status</div>
    <div class="text-2xl font-bold capitalize">{{ $queue->status }}</div>
  </div>

  @if($queue->status === 'waiting')
    <div class="bg-gray-50 p-4 rounded border">
      <div class="text-3xl font-bold text-gray-800">{{ $queuesAhead }}</div>
      <div class="text-sm text-gray-500">Orang di depan Anda</div>
    </div>
  @endif

  @if($queue->status === 'calling')
    <div class="p-4 bg-green-50 rounded border border-green-200 mt-4">
      <h3 class="text-green-800 font-semibold mb-2">Segera Menuju Loket!</h3>
      <p class="text-green-700 text-sm">Nomor Anda sedang dipanggil ke {{ $queue->counter->name }}.</p>
    </div>
  @endif

  <div class="mt-8">
    <a href="{{ route('take.queue') }}" class="text-blue-500 underline text-sm" wire:navigate>Kembali Ambil Antrian</a>
  </div>
</div>