<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('SPD') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded">
                    <div class="text-red-800 text-sm font-semibold mb-2">Terdapat kesalahan input:</div>
                    <ul class="list-disc ml-5 text-red-700 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('spds.store') }}" class="space-y-6">
                        @csrf

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Penerima SPD</label>
                            <select name="user_id" class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="">-- pilih user --</option>
                                @foreach($users as $u)
                                    <option
                                        value="{{ $u->id }}"
                                        data-name="{{ $u->name }}"
                                        data-role="{{ $u->role }}"
                                        @selected(old('user_id') == $u->id)
                                    >
                                        {{ $u->name }} ({{ $u->email }}) - {{ $u->role == 0 ? 'Engineer' : 'Chief Engineer' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Nama</label>
                                <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                                       class="mt-1 block w-full rounded-md border-gray-400 bg-gray-300" placeholder="Nama" readonly />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Jabatan</label>
                                <input type="text" id="jabatan" name="jabatan" value="{{ old('jabatan') }}"
                                       class="mt-1 block w-full rounded-md border-gray-400 bg-gray-300" placeholder="Jabatan" readonly />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tanggal</label>
                                <input type="text" name="tanggal_text" value="{{ old('tanggal_text') }}"
                                       placeholder="contoh: 2-4 Oktober 2025"
                                       class="mt-1 block w-full rounded-md border-gray-300" />
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Tujuan</label>
                                <input type="text" name="tujuan" value="{{ old('tujuan') }}"
                                       class="mt-1 block w-full rounded-md border-gray-300" />
                            </div>
                        </div>

                        <div class="border-t pt-6">
                            <h3 class="text-md font-semibold mb-3">Nominal Pengajuan</h3>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @foreach($items as $kode => $label)
                                    <div class="flex flex-col">
                                        <label class="text-sm font-medium text-gray-700">
                                            {{ $label }}
                                        </label>
                                        <input type="number" min="0" step="1"
                                               name="amount[{{ $kode }}]"
                                               value="{{ old('amount.'.$kode, 0) }}"
                                               class="mt-1 block w-full rounded-md border-gray-300" />
                                    </div>
                                @endforeach
                            </div>

                            <div class="text-xs text-gray-500 mt-2">
                                Kosong / tidak diisi akan dianggap 0.
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <button type="submit"
                                    class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                                Submit
                            </button>

                            <a href="{{ route('spds.index') }}" class="text-gray-600 hover:underline">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const select = document.querySelector('select[name="user_id"]');
            const namaInput = document.getElementById('nama');
            const jabatanInput = document.getElementById('jabatan');

            const roleToJabatan = {0: 'Engineer', 1: 'Chief Engineer', 2: 'Admin'};

            function applySelectedUser() {
                const opt = select.options[select.selectedIndex];
                if (!opt) return;

                const name = opt.dataset.name || '';
                const role = opt.dataset.role || '';

                if (name) namaInput.value = name;
                if (role !== '') jabatanInput.value = roleToJabatan[role] ?? '';
            }

            applySelectedUser();
            select.addEventListener('change', applySelectedUser);
        });
    </script>
</x-app-layout>
