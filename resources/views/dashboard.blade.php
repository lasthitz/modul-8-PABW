<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 text-red-800 px-4 py-2 rounded">{{ session('error') }}</div>
        @endif

        <!-- Form Upload -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="file" name="file" class="border rounded p-2">
                @error('file') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Upload</button>
            </form>
        </div>

        <!-- Daftar File -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <table class="min-w-full border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-2 border">Nama File</th>
                        <th class="px-4 py-2 border">Link</th>
                        <th class="px-4 py-2 border">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($uploads as $upload)
                        <tr class="odd:bg-white even:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $upload->filename }}</td>
                            <td class="px-4 py-2 border">
                                @php $url = Storage::disk('public')->url($upload->filepath); @endphp
                                <a href="{{ $url }}" target="_blank" class="text-blue-600 underline">Lihat</a>
                            </td>
                            <td class="px-4 py-2 border">
                                <form action="{{ route('upload.destroy', $upload->id) }}" method="POST" onsubmit="return confirm('Yakin hapus file ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 bg-red-600 text-white rounded text-sm">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-6 text-center text-gray-500">Belum ada file.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
