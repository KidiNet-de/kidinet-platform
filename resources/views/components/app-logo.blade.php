@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="KidiNet" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-indigo-600 text-white">
            <flux:icon icon="shield-check" class="size-5" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="KidiNet" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-indigo-600 text-white">
            <flux:icon icon="shield-check" class="size-5" />
        </x-slot>
    </flux:brand>
@endif
