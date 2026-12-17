<x-layouts.app title="Create Student">
    <div class="mx-auto w-full max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold text-gray-900 sm:text-3xl">Create Student</h1>

        <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-4 sm:p-6">
            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                <x-students.form :student="new \App\Models\Student()" />

                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <button type="submit" class="inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Create Student</button>
                    <a href="{{ route('students.index') }}" class="inline-block cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-center font-medium text-gray-700 hover:bg-gray-100">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>