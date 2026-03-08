<div class="max-w-md mx-auto mt-10 p-6 bg-white rounded-xl shadow-md">
  <h2 class="text-2xl font-bold mb-6 text-center text-gray-800">Ambil Antrian</h2>

  @if($success_queue_id)
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
      <strong class="font-bold">Sukses!</strong>
      <span class="block sm:inline">Antrian Anda berhasil dibuat.</span>
    </div>
    <div class="text-center mt-4">
      <a href="{{ route('queue.status', $success_queue_id) }}"
        class="inline-block bg-blue-600 border border-transparent rounded-md py-2 px-4 text-white font-medium hover:bg-blue-700"
        wire:navigate>Check Status Antrian</a>
      <button wire:click="$set('success_queue_id', null)" class="mt-4 text-sm text-gray-600 underline">Ambil Antrian
        Lagi</button>
    </div>
  @else
    <form wire:submit.prevent="submit" class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Tanggal Kedatangan</label>
        <input type="date" wire:model.live="appointment_date"
          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border"
          min="{{ date('Y-m-d') }}">
        @error('appointment_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Pilih Loket</label>
        <select wire:model="counter_id"
          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 p-2 border">
          <option value="">-- Pilih Loket --</option>
          @foreach($counters as $counter)
            <option value="{{ $counter['id'] }}">{{ $counter['name'] }} (Sisa Quota: {{ $counter['available'] }})</option>
          @endforeach
        </select>
        @error('counter_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
      </div>

      <button type="submit"
        class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
        Ambil Antrian
      </button>
    </form>
  @endif
</div>