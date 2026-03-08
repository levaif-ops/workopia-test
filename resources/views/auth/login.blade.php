<x-layout>
    <div class="bg-white rounded-lg shadow-md w-full md:max-w-xl mx-auto mt-12 p-8 py-12">
        <h2 class="text-4xl text-center font-bold mb-4">Login</h2>
        <form action="{{ route('login.authenticate') }}" method="POST">
            @csrf
            <x-inputs.text
                id="email"
                name="email"
                placeholder="Email address"
                type="email"
            />
            <x-inputs.text
                id="password"
                name="password"
                placeholder="Password"
                type="password"
            />
            <button type="submit" class="w-full bg-blue-500 text-white py-2 px-4 rounded 
                focus:outline-none">
                Login
            </button>
            <p class="text-center mt-4 text-gray-600">
                Don't have an account? 
                <a href="{{ route('register') }}" class="text-blue-900">Register here</a>
        </form>
    </div>
</x-layout>