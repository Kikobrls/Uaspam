<div class="flex items-center gap-x-2">
    <a
        href="{{ route('switch-language', 'id') }}"
        class="text-sm font-medium {{ app()->getLocale() === 'id' ? 'text-primary-600 font-bold' : 'text-gray-500 hover:text-gray-700' }}"
    >
        Indonesia
    </a>
    <span class="text-gray-300">|</span>
    <a
        href="{{ route('switch-language', 'en') }}"
        class="text-sm font-medium {{ app()->getLocale() === 'en' ? 'text-primary-600 font-bold' : 'text-gray-500 hover:text-gray-700' }}"
    >
        English
    </a>
</div>
