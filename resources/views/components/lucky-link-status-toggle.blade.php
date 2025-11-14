@props(['isActive', 'token'])

@if($isActive)
    <form method="POST" action="{{ route('link.deactivate', $token) }}" class="inline">
        @csrf
        <label class="relative inline-flex items-center cursor-pointer">
            <input
                type="checkbox"
                class="sr-only peer"
                checked
                onchange="this.form.submit()"
            />
            <div class="w-11 h-6 bg-green-600 rounded-full transition peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
            <span class="ml-3 text-sm font-medium text-green-600">
                Active
            </span>
        </label>
    </form>
@else
    <div class="inline-flex items-center">
        <div class="w-11 h-6 bg-gray-300 rounded-full"></div>
        <span class="ml-3 text-sm font-medium text-gray-600">
            Inactive
        </span>
    </div>
@endif
