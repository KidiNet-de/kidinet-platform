<div class="max-w-4xl w-full">
    <div class="text-center mb-12">
        <flux:heading size="xl" class="text-indigo-600 dark:text-indigo-400 mb-2">{{ __('Who is playing today?') }}</flux:heading>
        <flux:text>{{ __('Select your profile to start your adventure!') }}</flux:text>
    </div>

    @if(!$selectedChildId)
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            @foreach($children as $child)
                <button wire:click="selectChild('{{ $child->id }}')" class="group flex flex-col items-center space-y-4 p-6 bg-white dark:bg-zinc-900 rounded-3xl shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 border-4 border-transparent hover:border-indigo-400">
                    <flux:avatar src="https://ui-avatars.com/api/?name={{ urlencode($child->pseudonym) }}&color=7F9CF5&background=EBF4FF&size=128" class="w-32 h-32 rounded-2xl shadow-inner" />
                    <flux:heading size="lg" class="group-hover:text-indigo-600 transition">{{ $child->pseudonym }}</flux:heading>
                </button>
            @endforeach
        </div>
    @else
        <div class="max-w-md mx-auto bg-white dark:bg-zinc-900 p-8 rounded-3xl shadow-2xl border-4 border-indigo-400">
            <div class="flex flex-col items-center mb-8">
                <flux:avatar src="https://ui-avatars.com/api/?name={{ urlencode(\App\Models\ChildProfile::find($selectedChildId)->pseudonym) }}&color=7F9CF5&background=EBF4FF&size=128" class="w-24 h-24 mb-4" />
                <flux:heading size="lg">{{ __('Hi, :name!', ['name' => \App\Models\ChildProfile::find($selectedChildId)->pseudonym]) }}</flux:heading>
                <flux:text>{{ __('Enter your secret password') }}</flux:text>
            </div>

            <form wire:submit="login" class="space-y-6">
                <flux:field>
                    <flux:input type="password" wire:model="password" class="text-center text-2xl tracking-[1em]" autofocus />
                    @if($error)
                        <flux:error>{{ $error }}</flux:error>
                    @endif
                </flux:field>

                <div class="flex space-x-4">
                    <flux:button wire:click="$set('selectedChildId', null)" variant="ghost" class="flex-1">{{ __('Back') }}</flux:button>
                    <flux:button type="submit" variant="primary" class="flex-1">{{ __('Go!') }}</flux:button>
                </div>
            </form>
        </div>
    @endif
</div>
