<x-layouts::app>
    <div class="flex h-full w-full flex-col gap-4 p-4">
        @if(!auth()->user()->family_id)
            <livewire:parent.family-setup />
        @else
            <div class="grid auto-rows-min gap-4 md:grid-cols-3">
                <div class="relative overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 bg-white dark:bg-zinc-900 shadow-sm">
                    <flux:heading size="lg" class="mb-2">{{ __('Family Unit') }}</flux:heading>
                    <flux:text>{{ auth()->user()->family->name }}</flux:text>
                    <div class="mt-4 flex -space-x-2">
                        @foreach(auth()->user()->family->childProfiles as $child)
                            <flux:avatar src="https://ui-avatars.com/api/?name={{ urlencode($child->pseudonym) }}&color=7F9CF5&background=EBF4FF" size="sm" class="ring-2 ring-white dark:ring-zinc-900" />
                        @endforeach
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 bg-white dark:bg-zinc-900 shadow-sm">
                    <flux:heading size="lg" class="mb-2">{{ __('Quick Actions') }}</flux:heading>
                    <div class="flex flex-col space-y-2">
                        <flux:button href="{{ route('parent.children.index') }}" variant="ghost" size="sm" icon="users">{{ __('Manage Children') }}</flux:button>
                        <flux:button href="{{ route('parent.security.parent-codes') }}" variant="ghost" size="sm" icon="key">{{ __('Generate Parent Code') }}</flux:button>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 bg-white dark:bg-zinc-900 shadow-sm">
                    <flux:heading size="lg" class="mb-2">{{ __('System Status') }}</flux:heading>
                    <div class="flex items-center space-x-2">
                        <div class="h-2 w-2 rounded-full bg-green-500"></div>
                        <flux:text size="sm">{{ __('Walled Garden Active') }}</flux:text>
                    </div>
                    <flux:text size="xs" variant="subtle" class="mt-2">{{ __('All child traffic is being routed through the secure proxy.') }}</flux:text>
                </div>
            </div>

            <div class="relative min-h-[15rem] flex-1 overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-800 p-6 bg-white dark:bg-zinc-900 shadow-sm">
                <flux:heading size="lg" class="mb-4">{{ __('Recent Activity') }}</flux:heading>
                <div class="space-y-4">
                    @php
                        $recentActivity = auth()->user()->family->childProfiles()
                            ->with(['activityLogs' => fn($q) => $q->latest()->limit(5)])
                            ->get()
                            ->flatMap->activityLogs
                            ->sortByDesc('created_at')
                            ->take(5);
                    @endphp

                    @forelse($recentActivity as $log)
                        <div class="flex items-center justify-between text-sm">
                            <div class="flex items-center space-x-3">
                                <flux:avatar src="https://ui-avatars.com/api/?name={{ urlencode($log->childProfile->pseudonym) }}&color=7F9CF5&background=EBF4FF" size="xs" />
                                <flux:text>
                                    <span class="font-medium">{{ $log->childProfile->pseudonym }}</span>
                                    {{ __('performed') }}
                                    <span class="italic">{{ str_replace('_', ' ', $log->activity_type) }}</span>
                                </flux:text>
                            </div>
                            <flux:text variant="subtle" size="xs">{{ $log->created_at->diffForHumans() }}</flux:text>
                        </div>
                    @empty
                        <div class="flex h-full items-center justify-center py-8">
                            <flux:text variant="subtle">{{ __('No recent activity to show.') }}</flux:text>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</x-layouts::app>
