<x-layouts.app title="Login">
    <div class="mx-auto w-full max-w-md py-4 md:py-10">
        <div class="rounded-lg border border-gray-200 bg-white shadow-sm p-5 sm:p-8">
            <h1 class="mb-6 text-center text-2xl font-bold text-gray-900 sm:text-3xl">Login</h1>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <x-form-input name="email" label="Email" type="email"
                              placeholder="Enter your email" required />
                <x-form-input name="password" label="Password" type="password"
                              placeholder="Enter your password" required />

                <button type="submit" class="mt-2 w-full inline-block cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center font-medium text-white hover:bg-blue-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Log In</button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Don’t have an account?
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">Register</a>
            </p>
        </div>
    </div>
</x-layouts.app>