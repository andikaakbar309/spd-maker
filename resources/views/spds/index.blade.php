<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar SPD') }}
            </h2>

            @if(auth()->user()->canCreateSpd())
                <a href="{{ route('spds.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Buat SPD
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded">
                    <div class="text-green-800 text-sm">{{ session('status') }}</div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="border-b bg-gray-50">
                                    <th class="text-left p-3">ID</th>
                                    <th class="text-left p-3">Nama</th>
                                    <th class="text-left p-3">Tujuan</th>
                                    <th class="text-left p-3">Tanggal</th>
                                    <th class="text-left p-3">Penerima</th>
                                    <th class="text-left p-3">Dibuat oleh</th>
                                    <th class="text-left p-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($spds as $spd)
                                    <tr class="border-b">
                                        <td class="p-3">{{ $spd->id }}</td>
                                        <td class="p-3">{{ $spd->nama }}</td>
                                        <td class="p-3">{{ $spd->tujuan }}</td>
                                        <td class="p-3">{{ $spd->tanggal_text }}</td>
                                        <td class="p-3">{{ $spd->user?->name ?? '-' }}</td>
                                        <td class="p-3">{{ $spd->creator?->name ?? '-' }}</td>
                                        <td class="p-3 space-x-2 whitespace-nowrap">
                                            <a href="{{ route('spds.show', $spd) }}"
                                               class="text-indigo-600 hover:underline">
                                                Detail
                                            </a>
                                            <a href="{{ route('spds.export', $spd) }}"
                                               class="text-green-700 hover:underline">
                                                Download Excel
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-4 text-gray-500">
                                            Belum ada data SPD.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $spds->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
