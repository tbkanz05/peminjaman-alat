<x-guest-layout>

    <div class="w-full max-w-md bg-gray-900 border border-gray-800 rounded-2xl shadow-2xl p-8">
        
        <h1 class="text-3xl font-bold text-center text-white mb-6">
            Login
        </h1>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-gray-300 mb-1">Email</label>
                <input type="email" name="email" required
                    class="w-full px-4 py-2 bg-gray-800 text-white rounded-lg border border-gray-700 focus:border-red-600 focus:ring focus:ring-red-600/40 outline-none transition">
            </div>

            <div>
                <label class="block text-gray-300 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2 bg-gray-800 text-white rounded-lg border border-gray-700 focus:border-red-600 focus:ring focus:ring-red-600/40 outline-none transition">
            </div>

            <button type="submit"
                class="w-full py-2 bg-red-700 hover:bg-red-600 text-white font-semibold rounded-lg transition">
                Sign In
            </button>
        </form>

    </div>

</x-guest-layout>