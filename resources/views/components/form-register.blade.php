<form method="POST" action="{{ route('register.submit') }}">
    @csrf

    <div class="mb-4">
        <label for="username" class="block text-gray-700 font-bold mb-2">Username</label>
        <input type="text" name="username" id="username" required
               value="{{ old('username') }}"
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 @error('username') border-red-500 @enderror" />
        @error('username')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label for="phonenumber" class="block text-gray-700 font-bold mb-2">Phone number</label>
        <input type="text" name="phonenumber" id="phonenumber" required
               value="{{ old('phonenumber') }}"
               class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phonenumber') border-red-500 @enderror" />
        @error('phonenumber')
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
            class="w-full bg-blue-600 text-white font-bold py-2 px-4 rounded hover:bg-blue-700 transition duration-300">
        Register
    </button>
</form>
