<div class="space-y-4">
    {{-- Toolbar: search + actions --}}
    <div class="flex items-center justify-between gap-4">
        <div class="w-full max-w-xs">
            <flux:input
                wire:model.live.debounce.200ms="search"
                placeholder="Search devices..."
                icon="magnifying-glass"
                clearable
            />
        </div>

        <div class="flex items-center gap-2">
            @if (count($selectedDevicesIds) > 0)
                <span class="text-xs tabular-nums text-zinc-500">
                    {{ count($selectedDevicesIds) }} selected
                </span>
            @endif

            <flux:button
                variant="primary"
                size="sm"
                icon="sparkles"
                :disabled="count($selectedDevicesIds) === 0"
                class="transition-opacity"
                :class="count($selectedDevicesIds) === 0 ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer'"
                wire:click="openAiDrawer"
            >
                Ask Agent
            </flux:button>
        </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-lg border border-zinc-200 bg-white shadow-xs">
        <table class="min-w-full divide-y divide-zinc-200">
            <thead>
                <tr class="bg-zinc-50/80">
                    <th scope="col" class="w-10 py-3 pl-4 pr-1">
                        <flux:checkbox
                            wire:model.live="selectAll"
                        />
                    </th>
                    <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">
                        Device
                    </th>
                    <th scope="col" class="px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400">
                        Status
                    </th>
                    <th scope="col" class="hidden px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400 md:table-cell">
                        Model
                    </th>
                    <th scope="col" class="hidden px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400 lg:table-cell">
                        Group
                    </th>
                    <th scope="col" class="hidden px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400 xl:table-cell">
                        Firmware
                    </th>
                    <th scope="col" class="hidden px-3 py-3 text-left text-xs font-medium uppercase tracking-wider text-zinc-400 xl:table-cell">
                        Serial
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($devices as $device)
                    <tr
                        wire:key="device-{{ $device->id }}"
                        class="group transition-colors hover:bg-zinc-50/60 {{ in_array((string) $device->id, $selectedDevicesIds) ? 'bg-accent-50/40' : '' }}"
                    >
                        <td class="py-3 pl-4 pr-1">
                            <flux:checkbox
                                wire:model.live="selectedDevicesIds"
                                value="{{ $device->id }}"
                            />
                        </td>
                        <td class="whitespace-nowrap px-3 py-3">
                            <div class="flex items-center gap-3">
                                <img src="/imgs/quest_device.jpg" alt="" class="size-10 rounded-md object-cover" />
                                <span class="text-sm font-medium text-zinc-900">{{ $device->name }}</span>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-3">
                            <span class="inline-flex items-center gap-1.5 text-sm {{ $this->getStatusColor($device->status) }}">
                                <span class="inline-block size-1.5 rounded-full
                                    {{ $device->status === 'online' ? 'bg-green-500' : '' }}
                                    {{ $device->status === 'offline' ? 'bg-zinc-300' : '' }}
                                    {{ $device->status === 'idle' ? 'bg-yellow-400' : '' }}
                                "></span>
                                {{ ucfirst($device->status) }}
                            </span>
                        </td>
                        <td class="hidden whitespace-nowrap px-3 py-3 text-sm text-zinc-500 md:table-cell">
                            {{ $device->model }}
                        </td>
                        <td class="hidden whitespace-nowrap px-3 py-3 lg:table-cell">
                            <span class="inline-flex items-center rounded-md bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-600">
                                {{ $device->assigned_group }}
                            </span>
                        </td>
                        <td class="hidden whitespace-nowrap px-3 py-3 font-mono text-xs text-zinc-400 xl:table-cell">
                            {{ $device->firmware_version }}
                        </td>
                        <td class="hidden whitespace-nowrap px-3 py-3 font-mono text-xs text-zinc-400 xl:table-cell">
                            {{ $device->serial_number }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-3 py-12 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <flux:icon name="magnifying-glass" class="size-5 text-zinc-300" />
                                <p class="text-sm text-zinc-400">No devices match your search.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Footer count --}}
    <div class="flex items-center justify-between text-xs text-zinc-400">
        <span>{{ $devices->count() }} {{ Str::plural('device', $devices->count()) }}</span>
    </div>

    {{-- Chat Dialog --}}
    <div class="fixed inset-y-0 right-0 z-50 flex w-full max-w-md flex-col border-l border-zinc-200 bg-white shadow-lg transition-transform duration-150 ease-in-out {{ $isAiDrawerOpen ? 'translate-x-0' : 'translate-x-full' }}">

        {{-- Header --}}
        <div class="flex items-center justify-between border-b border-zinc-200 px-4 h-14">
            <div class="flex items-center gap-3">
                <div class="flex size-8 items-center justify-center rounded-md text-white bg-blue-500 gradient">
                    <flux:icon name="chat-bubble-left-right" variant="mini" class="size-4" />
                </div>
                <div>
                    <h2 class="text-sm text-zinc-600 font-bold italic cursor-default">AI Agent</h2>
                    <p class="text-xs text-zinc-400">
                        {{ count($selectedDevicesIds) }} {{ Str::plural('device', count($selectedDevicesIds)) }} selected
                    </p>
                </div>
            </div>
            <button wire:click="closeAiDrawer" class="rounded-md p-1.5 text-zinc-400 hover:bg-zinc-100 hover:text-zinc-600 cursor-pointer transition" title="Close">
                <flux:icon name="x-mark" variant="mini" class="size-4" />
            </button>
        </div>

        {{-- Selected devices --}}
        @if ($selectedDevices->isNotEmpty())
            <div class="relative border-b border-zinc-100 px-4 py-2.5">
                <div class="max-h-20 overflow-y-auto [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-zinc-300 [&::-webkit-scrollbar-track]:bg-transparent"
                    x-ref="badgeScroll"
                    x-data="{ overflowing: false }"
                    x-init="overflowing = $refs.badgeScroll.scrollHeight > $refs.badgeScroll.clientHeight"
                    x-effect="overflowing = $refs.badgeScroll.scrollHeight > $refs.badgeScroll.clientHeight"
                >
                    <div class="flex flex-wrap gap-1.5">
                        @foreach ($selectedDevices as $device)
                            <flux:tooltip content="{{ ucfirst($device->status) }}">
                                <span class="inline-flex gap-1 items-center bg-zinc-100 text-zinc-700 text-xs rounded-full px-1.5 py-0.5 cursor-default">
                                    <span class="inline-block size-1.5 rounded-full {{ [
                                            'online'  => 'bg-green-500',
                                            'offline' => 'bg-zinc-300',
                                            'idle'    => 'bg-yellow-400',
                                        ][$device->status] ?? 'bg-zinc-300' }}"
                                    >
                                    </span>
                                    <small>{{ $device->name }}</small>
                                    <flux:badge.close class="cursor-pointer" wire:click="removeItem({{ $device->id }})" title="Remove"/>
                                </span>
                            </flux:tooltip>
                        @endforeach
                    </div>
                </div>
                <div x-show="overflowing" class="absolute bottom-0 left-0 right-0 h-6 bg-gradient-to-t from-white to-transparent pointer-events-none"></div>
            </div>
        @endif

        {{-- Chat Dialog --}}
        <div class="flex-1 overflow-y-auto px-4 py-4 space-y-4" id="chat-messages">

            {{-- Intro Message --}}
            @if (count($dialogMessages) === 0)
                <div class="flex h-full flex-col items-center justify-center text-center">
                    <div class="mb-3 flex size-12 items-center justify-center rounded-full bg-accent-50">
                        <flux:icon name="rocket-launch" class="size-6 text-accent-500" />
                    </div>
                    <flux:heading size="sm">
                        Ai Agent Chat
                    </flux:heading>
                    <flux:subheading size="sm">
                        <span class="text-zinc-800 leading-relaxed whitespace-break-spaces text-xs">
                            {!! Str::markdown($introMessage) !!}
                        </span>
                    </flux:subheading>

                </div>
            @else

                {{-- Dialog Started --}}
                <div class="flex-1 overflow-y-auto px-4 py-3">
                    @foreach ($dialogMessages as $message)

                        @if ($message['role'] === 'user')

                            <div class="flex justify-end mb-2">
                                <div class="max-w-[80%] rounded-2xl rounded-br-none bg-accent-500 px-3.5 py-2.5 text-sm text-white">
                                    {{ $message['content'] }}
                                </div>
                            </div>

                        @else

                            <div class="flex justify-start gap-2.5 mb-2">
                                <div class="max-w-[85%] space-y-2.5">
                                    <div class="rounded-2xl rounded-bl-none bg-zinc-100 text-sm text-zinc-800 overflow-hidden">
                                        <div class="px-3.5 py-2.5 whitespace-pre-line *:my-0">
                                            {!! Str::markdown($message['content']) !!}
                                        </div>
                                    </div>

                                    @if (!empty($message['actions']))
                                        <flux:button.group class="w-full">
                                            @foreach ($message['actions'] as $action)
                                                <flux:button
                                                    size="xs"
                                                    wire:click="autoSendAiAction('{{ addslashes($action) }}')"
                                                    class="cursor-pointer flex-1"
                                                >
                                                    {{ $action }}
                                                </flux:button>
                                            @endforeach
                                        </flux:button.group>
                                    @endif
                                </div>
                            </div>

                        @endif

                    @endforeach

                </div>

            @endif
        </div>

        {{-- Chat Inpt --}}
        {{-- flux:composer was not available :( - https://fluxui.dev/components/composer --}}
        <div class="mt-auto border-t border-zinc-200 px-4 py-3">
            <form wire:submit="sendMessageToAi" class="flex items-end gap-2">
                <div class="flex-1">
                    <flux:textarea
                        wire:model.live="aiMessageInput"
                        placeholder="What can i do for you?"
                        rows="1"
                        resize="none"
                        class="text-sm"
                        wire:keydown.enter.prevent="sendMessageToAi"
                    />
                </div>
                @if(empty($aiMessageInput))
                    <flux:button type="submit" variant="subtle" icon="paper-airplane" class="h-11.5" disabled />
                @else
                    <flux:button type="submit" variant="subtle" icon="paper-airplane" class="h-11.5 cursor-pointer" />
                @endif
            </form>
        </div>
    </div>

</div>

@script
    <script>
        const el = document.getElementById('chat-messages');
        el.scrollTop = el.scrollHeight;
        $wire.on('chat-updated', () => el.scrollTop = el.scrollHeight);
    </script>
@endscript
