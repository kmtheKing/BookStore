@if(app()->environment('local'))
    <div class="text-xs text-gray-500 dark:text-gray-400 hidden sm:block">
        <span class="font-medium">Dev:</span>
        <a href="{{ route('_debug.switch-user', 'admin') }}" 
           class="ml-1 text-yellow-700 dark:text-yellow-300 hover:underline {{ auth()->check() && auth()->user()->role?->value === 'admin' ? 'font-bold' : '' }}">admin</a> /
        <a href="{{ route('_debug.switch-user', 'seller') }}" 
           class="text-yellow-700 dark:text-yellow-300 hover:underline {{ auth()->check() && auth()->user()->role?->value === 'seller' ? 'font-bold' : '' }}">seller</a> /
        <a href="{{ route('_debug.switch-user', 'customer') }}" 
           class="text-yellow-700 dark:text-yellow-300 hover:underline {{ auth()->check() && auth()->user()->role?->value === 'customer' ? 'font-bold' : '' }}">customer</a>
    </div>
@endif