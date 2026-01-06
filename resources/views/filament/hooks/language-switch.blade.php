<div class="flex items-center space-x-4">
    <x-filament::dropdown placement="bottom-end">
        <x-slot name="trigger">
            <button class="flex items-center space-x-2 text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
                <span>{{ strtoupper(app()->getLocale()) }}</span>
                <x-filament::icon
                    icon="heroicon-m-chevron-down"
                    class="h-4 w-4"
                />
            </button>
        </x-slot>

        <x-filament::dropdown.list>
            <x-filament::dropdown.list.item
                href="{{ route('switch-language', 'id') }}"
                tag="a"
            >
                Bahasa Indonesia
            </x-filament::dropdown.list.item>

            <x-filament::dropdown.list.item
                href="{{ route('switch-language', 'en') }}"
                tag="a"
            >
                English
            </x-filament::dropdown.list.item>
        </x-filament::dropdown.list>
    </x-filament::dropdown>
</div>
