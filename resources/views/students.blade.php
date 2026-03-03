<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    @include('../components/navbar')

    <div class="max-w-7xl mx-auto px-6 py-8">

        <!-- Page Heading -->
        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            Students List
        </h1>
        <!-- Search Bar -->

        <!-- Search Bar -->
        <div class="mb-4 flex justify-end items-center space-x-2">
            <form action="/search" method="POST" class="flex w-full max-w-sm">
                @csrf
                <input
                    type="text"
                    name="search"
                    placeholder="Search students..."
                    class="flex-1 px-4 py-2 rounded-l-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    value="{{ request('search') }}">
                <button
                    type="submit"
                    class="bg-blue-500 text-white px-4 py-2 rounded-r-lg hover:bg-blue-600 transition shadow">
                    Search
                </button>
            </form>
        </div>

        <!-- Table Container -->
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-gray-600">
                    <!-- Table Header -->
                    <thead class="bg-gray-200 text-gray-700 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">ID</th>
                            <th class="px-6 py-3">Name</th>
                            <th class="px-6 py-3">Class</th>
                            <th class="px-6 py-3">Email</th>
                            <th class="px-6 py-3">School</th>
                            <th class="px-6 py-3 text-center">Delete</th>
                            <th class="px-6 py-3 text-center">Update</th>
                        </tr>
                    </thead>

                    <!-- Table Body -->
                    <tbody class="divide-y divide-gray-200">

                        @foreach($students as $student)
                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $student->studentid }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $student->studentname }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $student->class }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $student->email }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $student->school }}
                            </td>

                            <!-- Delete -->
                            <td class="px-6 py-4 text-center">
                                <form action="/delete" method="POST">
                                    @csrf
                                    <input type="hidden"
                                        value="{{ $student->studentid }}"
                                        name="id">

                                    <button
                                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition shadow">
                                        Delete
                                    </button>
                                </form>
                            </td>

                            <!-- Update -->
                            <td class="px-6 py-4 text-center">
                                <a href="update/{{ $student->studentid }}"
                                    class="bg-yellow-500 text-white px-4 py-2 rounded-lg hover:bg-yellow-600 transition shadow">
                                    Update
                                </a>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
                {{$students->links()}}
            </div>

        </div>

    </div>
    @include('../components/footer')
</body>

</html>