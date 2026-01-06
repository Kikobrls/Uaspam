<div class="flex items-center space-x-4">
    <a href="{{ request()->fullUrlWithQuery(['locale' => 'id']) }}" class="{{ app()->getLocale() === 'id' ? 'font-bold' : '' }}">
        ID
    </a>
    <span class="text-gray-300">|</span>
    <a href="{{ request()->fullUrlWithQuery(['locale' => 'en']) }}" class="{{ app()->getLocale() === 'en' ? 'font-bold' : '' }}">
        EN
    </a>
</div>
