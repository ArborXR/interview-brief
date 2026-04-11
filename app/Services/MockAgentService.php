<?php

namespace App\Services;

class MockAgentService
{
    /**
     * Send a message to the mock AI agent and receive a canned response.
     *
     * @param  string  $message  The user's message text.
     * @param  array  $deviceIds  Optional array of device IDs for context.
     * @return array  A single message array with id, content, timestamp, and optional actions.
     */
    public function sendMessage(string $message, array $deviceIds = []): array
    {
        // Simulate network latency (200ms–800ms)
        usleep(rand(200000, 800000));

        $normalized = strtolower($message);

        if ($this->isConfirmation($normalized)) {
            return $this->buildResponse($this->confirmationResponse());
        }

        if (str_contains($normalized, 'deploy')) {
            return $this->buildResponse(
                $this->deployResponse($deviceIds),
                ['Confirm deployment', 'Cancel'],
            );
        }

        if (str_contains($normalized, 'reboot')) {
            return $this->buildResponse(
                $this->rebootResponse($deviceIds),
                ['Reboot now', 'Schedule for later', 'Cancel'],
            );
        }

        if (str_contains($normalized, 'update') || str_contains($normalized, 'firmware')) {
            return $this->buildResponse(
                $this->firmwareResponse($deviceIds),
                ['Update all', 'Update selected', 'Skip'],
            );
        }

        if (str_contains($normalized, 'status')) {
            return $this->buildResponse($this->statusResponse());
        }

        return $this->buildResponse($this->fallbackResponse());
    }

    /**
     * Build a standardized response array.
     */
    private function buildResponse(string $content, array $actions = []): array
    {
        $response = [
            'id'        => 'msg_' . uniqid(),
            'content'   => $content,
            'timestamp' => now()->toDateTimeString(),
        ];

        if (! empty($actions)) {
            $response['actions'] = $actions;
        }

        return $response;
    }

    /**
     * Check if the message is a confirmation or action button label.
     */
    private function isConfirmation(string $normalized): bool
    {
        $confirmationPhrases = [
            'confirm',
            'confirm deployment',
            'reboot now',
            'schedule for later',
            'update all',
            'update selected',
            'cancel',
            'skip',
        ];

        foreach ($confirmationPhrases as $phrase) {
            if (str_contains($normalized, $phrase)) {
                return true;
            }
        }

        return false;
    }

    private function deployResponse(array $deviceIds): string
    {
        $count = count($deviceIds);
        $target = $count > 0
            ? "{$count} selected device" . ($count > 1 ? 's' : '')
            : 'all devices in the fleet';

        return "I'll prepare a deployment to {$target}. This will push the latest approved APK configuration from your ArborXR library. The deployment will happen in stages to minimize disruption — devices in active sessions will be queued for update after their current session ends.\n\nWould you like to proceed?";
    }

    private function rebootResponse(array $deviceIds): string
    {
        $count = count($deviceIds);
        $target = $count > 0
            ? "{$count} selected device" . ($count > 1 ? 's' : '')
            : 'the targeted devices';

        return "I can schedule a reboot for {$target}. Rebooting will take approximately 60–90 seconds per device. Any active VR sessions will be interrupted, so I recommend scheduling this during off-hours if possible.\n\nHow would you like to proceed?";
    }

    private function firmwareResponse(array $deviceIds): string
    {
        $count = count($deviceIds);
        $target = $count > 0
            ? "{$count} device" . ($count > 1 ? 's' : '')
            : 'devices with pending updates';

        return "Firmware update v62.0.0.481 is available for {$target}. This update includes security patches, performance improvements, and updated Guardian boundary handling. The update requires a stable Wi-Fi connection and at least 30% battery. Devices will restart automatically after installation.\n\nHow would you like to handle the update?";
    }

    private function statusResponse(): string
    {
        $devices = \App\Models\Device::all();
        $online = $devices->where('status', 'online')->count();
        $offline = $devices->where('status', 'offline')->count();
        $idle = $devices->where('status', 'idle')->count();
        $total = $devices->count();

        return "Here's your fleet overview:\n\n"
            . "• **{$total} total devices** across all groups\n"
            . "• **{$online} online** — actively connected and reporting\n"
            . "• **{$idle} idle** — connected but no active session\n"
            . "• **{$offline} offline** — not responding or powered down\n\n"
            . "All online devices are running on schedule. "
            . ($offline > 0 ? "I'd recommend checking on the {$offline} offline device" . ($offline > 1 ? 's' : '') . " — they may need a manual power cycle or Wi-Fi reconnection." : "Everything looks healthy across the fleet.");
    }

    private function confirmationResponse(): string
    {
        $responses = [
            "Done! The action has been queued and will begin processing shortly. I'll monitor the progress and let you know if anything needs attention.",
            "Got it — action confirmed and submitted. You should see changes reflected across your devices within the next few minutes.",
            "Understood, the request has been processed successfully. All targeted devices have been notified.",
        ];

        return $responses[array_rand($responses)];
    }

    private function fallbackResponse(): string
    {
        return "I'm your ArborXR fleet assistant. Here's what I can help you with:\n\n"
            . "• **Deploy apps** — Push APK configurations to your devices\n"
            . "• **Reboot devices** — Schedule or trigger immediate reboots\n"
            . "• **Firmware updates** — Roll out the latest firmware to your fleet\n"
            . "• **Status check** — Get a real-time overview of all device statuses\n\n"
            . "You can also select specific devices from the fleet panel before sending a command to target them directly. What would you like to do?";
    }
}
