<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Detail SPD') }} #{{ $spd->id }}
            </h2>

            <a href="{{ route('spds.export', $spd) }}"
               class="inline-flex items-center px-4 py-2 bg-green-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600">
                Download Excel
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded">
                    <div class="text-green-800 text-sm">{{ session('status') }}</div>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 space-y-6">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-xs text-gray-500">Nama</div>
                            <div class="font-semibold">{{ $spd->nama }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Jabatan</div>
                            <div class="font-semibold">{{ $spd->jabatan }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Tanggal</div>
                            <div class="font-semibold">{{ $spd->tanggal_text }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Tujuan</div>
                            <div class="font-semibold">{{ $spd->tujuan }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Penerima (User)</div>
                            <div class="font-semibold">{{ $spd->user?->name ?? '-' }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-gray-500">Dibuat Oleh</div>
                            <div class="font-semibold">{{ $spd->creator?->name ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <h3 class="text-md font-semibold mb-3">Rincian Pengajuan</h3>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                    <tr class="border-b bg-gray-50">
                                        <th class="text-left p-3">Item</th>
                                        <th class="text-left p-3">Kode</th>
                                        <th class="text-right p-3">Nominal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total = 0;
                                    @endphp
                                    @foreach($items as $kode => $label)
                                        @php
                                            $amount = $spd->amountByKode($kode);
                                            $total += $amount;
                                        @endphp
                                        <tr class="border-b">
                                            <td class="p-3">{{ $label }}</td>
                                            <td class="p-3 text-gray-500">{{ $kode }}</td>
                                            <td class="p-3 text-right">Rp {{ number_format($amount, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="border-t">
                                        <td class="p-3 font-semibold" colspan="2">Total Pengajuan</td>
                                        <td class="p-3 text-right font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="{{ route('spds.index') }}" class="text-gray-600 hover:underline">
                            Kembali ke daftar
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
