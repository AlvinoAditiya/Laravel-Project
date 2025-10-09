<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="container mx-auto mt-10">
        <h1 class="text-2xl font-bold mb-5">Teacher List</h1>

        <table class="min-w-full bg-white border border-gray-300">
            <thead>
                <tr class="bg-black text-white text-center">
                    <th class="border px-4 py-2">No</th>
                    <th class="border px-4 py-2">NamaMapel</th>
                    <th class="border px-4 py-2">Deskripsi</th>
                    
                </tr>
            </thead>
            <tbody>
                @foreach ($menuSubjects as $menuSubject)
                    <tr>
                        <td class="border px-4 py-2">{{ $loop->iteration }}</td>
                        <td class="border px-4 py-2">{{ $menuSubject -> name }}</td>
                        <td class="border px-4 py-2">{{ $menuSubject -> description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
