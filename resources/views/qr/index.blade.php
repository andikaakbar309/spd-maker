<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Generate QR Code') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('status'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 rounded">
                    <div class="text-green-800 text-sm">{{ session('status') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded">
                    <div class="text-red-800 text-sm font-semibold mb-2">Terjadi kesalahan:</div>
                    <ul class="list-disc pl-5 text-red-800 text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('qr.download') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="url" class="block text-sm font-medium text-gray-700">
                                Link / URL
                            </label>
                            <input
                                id="url"
                                name="url"
                                type="url"
                                required
                                value="{{ old('url') }}"
                                placeholder="https://youtube.com/"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            >
                            <p class="mt-2 text-xs text-gray-500">
                                QR akan diunduh dalam format PNG.
                            </p>
                        </div>

                        <div class="flex items-center gap-3">
                            <button
                                type="submit"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700"
                            >
                                Download QR (PNG)
                            </button>

                            <a
                                href="{{ route('qr.index') }}"
                                class="text-sm text-gray-600 hover:underline"
                            >
                                Reset
                            </a>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
