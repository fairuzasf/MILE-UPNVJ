<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Profil Saya</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="card-mkwk">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-gray-500">Nama</dt>
                        <dd class="font-medium text-gray-900">{{ $user->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Email</dt>
                        <dd class="font-medium text-gray-900">{{ $user->email }}</dd>
                    </div>
                    <div>
                        <dt class="text-gray-500">Peran</dt>
                        <dd><span class="badge-kegiatan">{{ ucfirst($user->role) }}</span></dd>
                    </div>
                </dl>

                <p class="mt-4 text-xs text-gray-500">
                    Akun ini masuk lewat Google UPNVJ, jadi nama dan email mengikuti akun Google dan tidak dapat diubah di sini.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>