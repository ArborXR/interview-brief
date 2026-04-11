<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Sushi\Sushi;

class Device extends Model
{
    use Sushi;

    protected $rows = [
        [
            'id' => 1,
            'name' => 'Meta Quest 3 - Lobby A',
            'serial_number' => '1WMHH815DK1024',
            'model' => 'Meta Quest 3',
            'status' => 'online',
            'last_seen_at' => '2025-06-28T14:32:10Z',
            'firmware_version' => '62.0.0.481',
            'assigned_group' => 'Lobby',
        ],
        [
            'id' => 2,
            'name' => 'Meta Quest 3 - Lobby B',
            'serial_number' => '1WMHH815DK1037',
            'model' => 'Meta Quest 3',
            'status' => 'online',
            'last_seen_at' => '2025-06-28T14:31:55Z',
            'firmware_version' => '62.0.0.481',
            'assigned_group' => 'Lobby',
        ],
        [
            'id' => 3,
            'name' => 'Meta Quest Pro - Training 1',
            'serial_number' => '1WMQP920AB2048',
            'model' => 'Meta Quest Pro',
            'status' => 'online',
            'last_seen_at' => '2025-06-28T14:30:42Z',
            'firmware_version' => '62.0.0.481',
            'assigned_group' => 'Training Room',
        ],
        [
            'id' => 4,
            'name' => 'Meta Quest Pro - Training 2',
            'serial_number' => '1WMQP920AB2051',
            'model' => 'Meta Quest Pro',
            'status' => 'idle',
            'last_seen_at' => '2025-06-28T13:45:18Z',
            'firmware_version' => '62.0.0.481',
            'assigned_group' => 'Training Room',
        ],
        [
            'id' => 5,
            'name' => 'Pico 4 Enterprise - Showroom 1',
            'serial_number' => 'PA7E22F00198',
            'model' => 'Pico 4 Enterprise',
            'status' => 'online',
            'last_seen_at' => '2025-06-28T14:29:33Z',
            'firmware_version' => '5.11.2.300058',
            'assigned_group' => 'Showroom',
        ],
        [
            'id' => 6,
            'name' => 'Pico 4 Enterprise - Showroom 2',
            'serial_number' => 'PA7E22F00204',
            'model' => 'Pico 4 Enterprise',
            'status' => 'offline',
            'last_seen_at' => '2025-06-25T09:12:07Z',
            'firmware_version' => '5.10.1.200041',
            'assigned_group' => 'Showroom',
        ],
        [
            'id' => 7,
            'name' => 'Meta Quest 3 - Warehouse A',
            'serial_number' => '1WMHH815DK1089',
            'model' => 'Meta Quest 3',
            'status' => 'idle',
            'last_seen_at' => '2025-06-28T12:15:44Z',
            'firmware_version' => '61.0.0.432',
            'assigned_group' => 'Training Room',
        ],
        [
            'id' => 8,
            'name' => 'Meta Quest 3 - Lobby C',
            'serial_number' => '1WMHH815DK1102',
            'model' => 'Meta Quest 3',
            'status' => 'online',
            'last_seen_at' => '2025-06-28T14:28:59Z',
            'firmware_version' => '62.0.0.481',
            'assigned_group' => 'Lobby',
        ],
        [
            'id' => 9,
            'name' => 'Meta Quest Pro - Executive Demo',
            'serial_number' => '1WMQP920AB2077',
            'model' => 'Meta Quest Pro',
            'status' => 'offline',
            'last_seen_at' => '2025-06-22T16:40:22Z',
            'firmware_version' => '61.0.0.432',
            'assigned_group' => 'Showroom',
        ],
        [
            'id' => 10,
            'name' => 'Pico 4 Enterprise - Training 3',
            'serial_number' => 'PA7E22F00217',
            'model' => 'Pico 4 Enterprise',
            'status' => 'online',
            'last_seen_at' => '2025-06-28T14:27:11Z',
            'firmware_version' => '5.11.2.300058',
            'assigned_group' => 'Training Room',
        ],
        [
            'id' => 11,
            'name' => 'Meta Quest 3 - Showroom 3',
            'serial_number' => '1WMHH815DK1145',
            'model' => 'Meta Quest 3',
            'status' => 'idle',
            'last_seen_at' => '2025-06-28T11:02:36Z',
            'firmware_version' => '62.0.0.481',
            'assigned_group' => 'Showroom',
        ],
        [
            'id' => 12,
            'name' => 'Meta Quest 3 - Lobby D',
            'serial_number' => '1WMHH815DK1158',
            'model' => 'Meta Quest 3',
            'status' => 'offline',
            'last_seen_at' => '2025-06-20T08:55:03Z',
            'firmware_version' => '60.0.0.391',
            'assigned_group' => 'Lobby',
        ],
        [
            'id' => 13,
            'name' => 'Meta Quest Pro - R&D Lab',
            'serial_number' => '1WMQP920AB2093',
            'model' => 'Meta Quest Pro',
            'status' => 'online',
            'last_seen_at' => '2025-06-28T14:33:01Z',
            'firmware_version' => '62.0.0.481',
            'assigned_group' => 'Training Room',
        ],
        [
            'id' => 14,
            'name' => 'Pico 4 Enterprise - Lobby E',
            'serial_number' => 'PA7E22F00231',
            'model' => 'Pico 4 Enterprise',
            'status' => 'online',
            'last_seen_at' => '2025-06-28T14:26:48Z',
            'firmware_version' => '5.11.2.300058',
            'assigned_group' => 'Lobby',
        ],
    ];

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'online' => 'text-green-600',
            'offline' => 'text-gray-400',
            'idle' => 'text-yellow-500',
            default => 'text-gray-400',
        };
    }
}
