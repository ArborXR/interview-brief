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
            @if (count($selectedDevices) > 0)
                <span class="text-xs tabular-nums text-zinc-500">
                    {{ count($selectedDevices) }} selected
                </span>
            @endif

            <flux:button
                variant="primary"
                size="sm"
                icon="sparkles"
                :disabled="count($selectedDevices) === 0"
                class="transition-opacity"
                :class="count($selectedDevices) === 0 ? 'opacity-50 cursor-not-allowed' : ''"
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
                    <th scope="col" class="hidden px-3 py-3 text-left text-xs
 font-medium uppercase tracking-wider text-zinc-400 xl:table-cell">
                        Serial
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($devices as $device)
                    <tr
                        wire:key="device-{{ $device->id }}"
                        class="group transition-colors hover:bg-zinc-50/60 {{ in_array((string) $device->id, $selectedDevices) ? 'bg-accent-50/40' : '' }}"
                    >
                        <td class="py-3 pl-4 pr-1">
                            <flux:checkbox
                                wire:model.live="selectedDevices"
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
</div>
