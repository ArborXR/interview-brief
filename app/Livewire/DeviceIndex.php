<?php

namespace App\Livewire;

use App\Models\Device;
use Livewire\Component;

class DeviceIndex extends Component
{
    public string $search = '';

    public array $selectedDevices = [];

    public bool $selectAll = false;


    public function getStatusColor(string $status): string
    {
        return match ($status) {
            'online' => 'text-green-600',
            'offline' => 'text-gray-400',
            'idle' => 'text-yellow-500',
            default => 'text-gray-400',
        };
    }

    public function updatedSelectAll(bool $value): void
    {
        if ($value) {
            $this->selectedDevices = $this->getFilteredDevices()->pluck('id')->map(fn ($id) => (string) $id)->toArray();
        } else {
            $this->selectedDevices = [];
        }
    }

    public function updatedSelectedDevices(): void
    {
        $this->selectAll = count($this->selectedDevices) === $this->getFilteredDevices()->count()
            && count($this->selectedDevices) > 0;
    }

    public function updatedSearch(): void
    {
        // Reset selection when search changes
        $this->selectedDevices = [];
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

        return view('livewire.device-index', [
            'devices' => $devices,
        ])->title('Devices');
    }
}