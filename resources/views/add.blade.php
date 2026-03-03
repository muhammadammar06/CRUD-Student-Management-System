<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    @include('../components/navbar')

    <div class="flex justify-center items-center py-12 px-4">

        <div class="w-full max-w-lg bg-white shadow-lg rounded-xl p-8">

            <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                Add New Student
            </h2>

            <form action="/add" method="POST" class="space-y-5">
                @csrf

                <!-- Student Name -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Student Name
                    </label>
                    <input type="text" 
                           name="studentname"
                           placeholder="Enter student name"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- Class -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Class
                    </label>
                    <input type="text" 
                           name="class"
                           placeholder="Enter class"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        Email
                    </label>
                    <input type="email" 
                           name="email"
                           placeholder="Enter email"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- School -->
                <div>
                    <label class="block text-gray-700 font-medium mb-2">
                        School
                    </label>
                    <input type="text" 
                           name="school"
                           placeholder="Enter school"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition shadow">
                        Add Student
                    </button>
                </div>

            </form>

        </div>

    </div>
    @include('../components/footer')
</body>
</html>