<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Pesan Sukses --}}
            @if (session('success'))
                <div class="bg-green-100 text-green-800 px-4 py-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Form Upload Berkas --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Form Upload Berkas</h3>

                    <form action="{{ route('upload.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-4">
                            <input type="file" name="file" class="block w-full border border-gray-300 rounded p-2">
                            @error('file')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            Upload
                        </button>
                    </form>
                </div>
            </div>

            {{-- Daftar File --}}
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold mb-4">Daftar File</h3>

                    <table class="table-auto w-full border-collapse border border-gray-400">
                        <thead>
                            <tr class="bg-gray-200 dark:bg-gray-700">
                                <th class="border border-gray-400 px-4 py-2">No</th>
                                <th class="border border-gray-400 px-4 py-2">Nama File</th>
                                <th class="border border-gray-400 px-4 py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($uploads as $index => $upload)
                                <tr>
                                    <td class="border border-gray-400 px-4 py-2">{{ $index + 1 }}</td>
                                    <td class="border border-gray-400 px-4 py-2">{{ $upload->filename }}</td>
                                    <td class="border border-gray-400 px-4 py-2 text-center">
                                        @if ($upload->user_id === Auth::id() || Auth::user()->isAdmin())
                                            <form action="{{ route('upload.destroy', $upload->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus file ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded">
                                                    Hapus
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-gray-400 italic">Tidak bisa dihapus</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Daftar User (Hanya untuk Admin) --}}
            @if (Auth::user()->role === 'admin')
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mt-6">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <h3 class="text-lg font-semibold mb-4">Daftar User</h3>

                        <table class="table-auto w-full border-collapse border border-gray-400">
                            <thead>
                                <tr class="bg-gray-200 dark:bg-gray-700">
                                    <th class="border border-gray-400 px-4 py-2">No</th>
                                    <th class="border border-gray-400 px-4 py-2">Nama</th>
                                    <th class="border border-gray-400 px-4 py-2">Email</th>
                                    <th class="border border-gray-400 px-4 py-2">Role</th>
                                    <th class="border border-gray-400 px-4 py-2">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $index => $user)
                                    <tr>
                                        <td class="border border-gray-400 px-4 py-2">{{ $index + 1 }}</td>
                                        <td class="border border-gray-400 px-4 py-2">{{ $user->name }}</td>
                                        <td class="border border-gray-400 px-4 py-2">{{ $user->email }}</td>
                                        <td class="border border-gray-400 px-4 py-2">{{ $user->role }}</td>
                                        <td class="border border-gray-400 px-4 py-2 text-center">
                                            @if ($user->id !== Auth::id())
                                                <form action="{{ route('users.destroy', $user->id) }}" method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                        class="bg-red-500 hover:bg-red-700 text-white px-3 py-1 rounded">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-gray-400 italic">Tidak bisa dihapus</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
