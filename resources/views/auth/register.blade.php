
<x-layouts.app title="Register">

    <h1 class="page-title">Register</h1>

    <!-- Display validation errors -->
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach
    @endif

    <!-- Submit registration details -->
    <form method="POST" action="{{ route('register') }}">

        @csrf

        <!-- Name input -->
        <div class="form-group">
            <label>Name</label>
            <input
                type="text"
                name="name"
                value="{{ old('name') }}"
                placeholder="Enter your name"
                required
            >
        </div>

        <!-- Email input -->
        <div class="form-group">
            <label>Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
            >
        </div>

        <!-- Password input -->
        <div class="form-group">
            <label>Password</label>
            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >
        </div>

        <!-- Password confirmation -->
        <div class="form-group">
            <label>Confirm Password</label>
            <input
                type="password"
                name="password_confirmation"
                placeholder="Confirm your password"
                required
            >
        </div>

        <!-- Submit registration form -->
        <button type="submit" class="btn">
            Register
        </button>

    </form>

</x-layouts.app>
