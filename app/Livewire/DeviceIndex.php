<?php

namespace App\Livewire;

use App\Models\Device;
use App\Services\MockAgentService;
use Livewire\Attributes\Validate;
use Livewire\Component;

class DeviceIndex extends Component
{
    public string $search = '';
    public array $selectedDevicesIds = [];
    public bool $selectAll = false;
    public bool $isAiDrawerOpen = false;
    public string $introMessage = '';
    public array $dialogMessages = [];

    #[Validate('required|min:1|max:256', message: 'I need to know what I can help you with')]
    public string $aiMessageInput = '';

    public function mount()
    {
        $this->introMessage = $this->getIntroMessage();
    }

    public function getStatusColor(string $status): string
    {
        return match ($status) {
            'online'    => 'text-green-600',
            'offline'   => 'text-gray-400',
            'idle'      => 'text-yellow-500',
            default     => 'text-gray-400',
        };
    }

    public function updatedSelectAll(bool $value): void
    {
        if ($value) {
            $this->selectedDevicesIds = $this->getFilteredDevices()->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        } else {
            $this->selectedDevicesIds = [];
        }
    }

    public function updatedSelectedDevicesIds(): void
    {
        $this->selectAll = count($this->selectedDevicesIds) === $this->getFilteredDevices()->count()
            && count($this->selectedDevicesIds) > 0;
    }

    public function updatedSearch(): void
    {
        // Reset selection when search changes
        $this->selectedDevicesIds = [];
        $this->selectAll = false;
    }

    public function getFilteredDevices()
    {
        $query = Device::query();

        if ($this->search !== '') {
            $searchTerm = strtolower($this->search);

            $query->where(function ($q) use ($searchTerm) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$searchTerm}%"])
                  ->orWhereRaw('LOWER(serial_number) LIKE ?', ["%{$searchTerm}%"])
                  ->orWhereRaw('LOWER(model) LIKE ?', ["%{$searchTerm}%"])
                  ->orWhereRaw('LOWER(assigned_group) LIKE ?', ["%{$searchTerm}%"])
                  ->orWhereRaw('LOWER(status) LIKE ?', ["%{$searchTerm}%"]);
            });
        }

        return $query->orderBy('name')->get();
    }

    public function render()
    {
        $devices = $this->getFilteredDevices();
        $selectedDevices = collect($devices)->whereIn('id', $this->selectedDevicesIds);

        return view('livewire.device-index', [
            'devices'           => $devices,
            'selectedDevices'   => $selectedDevices,
        ])->title('Devices');
    }

    public function openAiDrawer()
    {
        $this->isAiDrawerOpen = true;
    }

    public function closeAiDrawer()
    {
        $this->isAiDrawerOpen = false;
    }

    public function removeItem($id)
    {
        $this->selectedDevicesIds = array_values(array_filter($this->selectedDevicesIds, fn ($d) => $d != $id));

        if (count($this->selectedDevicesIds) == 0) {
            $this->closeAiDrawer();
        }
    }

    public function getIntroMessage()
    {
        $agent = new MockAgentService;
        $response = $agent->sendMessage('',[]);
        return $response['content'];
    }

    public function sendMessageToAi()
    {
        $this->validate();

        $this->dialogMessages[] = [
            'role'      => 'user',
            'content'   => $this->aiMessageInput,
            'id'        => 'user_msg_id_' . uniqid(),
            'timestamp' => now()->toDateTimeString(),
            'actions'   => [],
        ];

        $agent = new MockAgentService;
        $response = $agent->sendMessage(
            $this->aiMessageInput,
            collect($this->selectedDevicesIds)->map(fn ($id) => (int) $id)->toArray()
        );

        $this->dialogMessages[] = [
            'role'      => 'agent',
            'content'   => $response['content'],
            'id'        => $response['id'],
            'timestamp' => $response['timestamp'],
            'actions'   => $response['actions'] ?? [],
        ];

        $this->clearMessage();

        $this->dispatch('chat-updated');
    }

    public function autoSendAiAction(string $action)
    {
        $this->dialogMessages[] = [
            'role'      => 'user',
            'content'   => $action,
            'id'        => 'user_msg_id_' . uniqid(),
            'timestamp' => now()->toDateTimeString(),
            'actions'   => [],
        ];

        $agent = new MockAgentService;
        $response = $agent->sendMessage(
            $action,
            collect($this->selectedDevicesIds)->map(fn ($id) => (int) $id)->toArray()
        );

        $this->dialogMessages[] = [
            'role'      => 'agent',
            'content'   => $response['content'],
            'id'        => $response['id'],
            'timestamp' => $response['timestamp'],
            'actions'   => $response['actions'] ?? [],
        ];

        $this->clearMessage();

        $this->dispatch('chat-updated');
    }

    public function clearMessage()
    {
        $this->aiMessageInput= '';
    }
}
