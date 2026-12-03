<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">{{ $event->exists ? 'Ubah' : 'Tambah' }} Kegiatan</h2>
    </x-slot>

    <div class="py-6 max-w-3xl mx-auto px-4">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}"
              class="bg-white shadow rounded p-6 space-y-4">
            @csrf
            @if ($event->exists)
                @method('PUT')
            @endif

            <div>
                <x-input-label for="title" value="Judul kegiatan" />
                <x-text-input id="title" name="title" class="block mt-1 w-full" :value="old('title', $event->title)" required />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="type" value="Jenis kegiatan" />
                <select id="type" name="type" class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">
                    @foreach (['lentera' => 'Lentera Project', 'seminar_mpr' => 'Seminar MPR', 'bimtek' => 'Bimbingan Teknis', 'seminar_nasional' => 'Seminar Nasional Dosen MKWK'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('type', $event->type) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('type')" class="mt-2" />
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="starts_at" value="Tanggal kegiatan" />
                    <input id="starts_at" type="datetime-local" name="starts_at" required
                           class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                           value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}">
                    <x-input-error :messages="$errors->get('starts_at')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="registration_deadline" value="Pendaftaran ditutup" />
                    <input id="registration_deadline" type="datetime-local" name="registration_deadline" required
                           class="block mt-1 w-full border-gray-300 rounded-md shadow-sm"
                           value="{{ old('registration_deadline', $event->registration_deadline?->format('Y-m-d\TH:i')) }}">
                    <x-input-error :messages="$errors->get('registration_deadline')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="quota" value="Kuota" />
                <x-text-input id="quota" type="number" name="quota" class="block mt-1 w-full" :value="old('quota', $event->quota)" required />
                <x-input-error :messages="$errors->get('quota')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="Deskripsi" />
                <textarea id="description" name="description" rows="4"
                          class="block mt-1 w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $event->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="poster" value="Poster (JPG atau PNG, maksimal 2 MB)" />
                <input id="poster" type="file" name="poster" accept="image/png,image/jpeg" class="block mt-1 w-full text-sm">
                <x-input-error :messages="$errors->get('poster')" class="mt-2" />
                @if ($event->poster_path)
                    <img src="{{ asset('storage/'.$event->poster_path) }}" alt="Poster" class="mt-2 h-32 rounded">
                @endif
            </div>

            <div>
                <input type="hidden" name="is_open" value="0">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_open" value="1" class="rounded border-gray-300"
                           @checked(old('is_open', $event->exists ? $event->is_open : true))>
                    <span class="ms-2 text-sm text-gray-600">Pendaftaran dibuka</span>
                </label>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.events.index') }}" class="px-4 py-2 text-sm text-gray-600 underline">Batal</a>
                <x-primary-button>Simpan</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>