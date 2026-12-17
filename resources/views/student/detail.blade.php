<x-layouts.app title="Student Details">
    <div class="mx-auto w-full max-w-3xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Student Details</h1>

        <dl class="grid grid-cols-1 gap-5 rounded-lg border border-gray-200 bg-white shadow-sm p-4 sm:p-6 md:grid-cols-2">
            <div>
                <dt class="text-sm text-gray-500">ID</dt>
                <dd class="mt-1 break-words text-lg font-medium text-gray-900">{{ $student->id }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Name</dt>
                <dd class="mt-1 break-words text-lg font-medium text-gray-900">{{ $student->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Email</dt>
                <dd class="mt-1 break-words text-lg font-medium text-gray-900">{{ $student->email }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Phone</dt>
                <dd class="mt-1 break-words text-lg font-medium text-gray-900">{{ $student->phone }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm text-gray-500">Address</dt>
                <dd class="mt-1 break-words text-lg font-medium text-gray-900">{{ $student->address }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Date of Birth</dt>
                <dd class="mt-1 break-words text-lg font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-gray-500">Age</dt>
                <dd class="mt-1 break-words text-lg font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Edit Student</a>
            <a href="{{ route('students.index') }}" class="inline-block cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-center font-medium text-gray-700 hover:bg-gray-100">Back to Students</a>
        </div>
    </div>
</x-layouts.app>