@props(['type' => 'success'])

@if(session($type))
    <!-- Display session alert message -->
    <div role="alert" class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
        {{ session($type) }}
    </div>
@endif