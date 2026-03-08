<div class="max-w-7xl mx-auto mt-10 p-6" wire:poll.2s>
  <div class="text-center mb-10">
    <h1 class="text-4xl font-extrabold text-gray-800 uppercase tracking-widest">Antrian Hari Ini</h1>
    <p class="text-gray-500 mt-2">{{ date('d M Y') }}</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($counters as $counter)
      <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-gray-100 flex flex-col items-center">
        <div class="w-full bg-blue-600 py-4 text-center">
          <h2 class="text-2xl font-bold text-white">{{ $counter->name }}</h2>
        </div>
        <div class="py-12 flex flex-col items-center justify-center w-full">
          @php
            $callingQueue = $counter->queues->first();
          @endphp

          @if($callingQueue)
            <div class="text-8xl font-black text-gray-800 animate-pulse">
              {{ $callingQueue->queue_number }}
            </div>
            <div class="mt-4 text-green-600 font-medium">Sedang dilayani</div>
          @else
            <div class="text-6xl font-bold text-gray-300">
              -
            </div>
            <div class="mt-4 text-gray-400 font-medium">Tidak ada antrian</div>
          @endif
        </div>
      </div>
    @endforeach
  </div>
</div>