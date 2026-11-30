<?php

namespace App\Services\Sms;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * SMS transaccional con la API de Brevo (POST /v3/transactionalSMS/sms).
 */
class BrevoSmsSender implements SmsSender
{
    private const ENDPOINT = 'https://api.brevo.com/v3/transactionalSMS/sms';

    public function __construct(private ?string $apiKey, private string $sender) {}

    public function send(string $recipient, string $message): void
    {
        if (blank($this->apiKey)) {
            throw new SmsDeliveryException('Falta BREVO_API_KEY para enviar SMS.');
        }

        try {
            $response = Http::withHeaders(['api-key' => $this->apiKey])
                ->acceptJson()
                ->timeout(10)
                ->post(self::ENDPOINT, [
                    'sender' => $this->sender,
                    'recipient' => $recipient,
                    'content' => $message,
                    'type' => 'transactional',
                ]);
        } catch (ConnectionException $exception) {
            throw new SmsDeliveryException('No hubo conexión con Brevo para enviar el SMS.', previous: $exception);
        }

        if (! $response->successful()) {
            Log::warning('Brevo rechazó el SMS de recuperación.', [
                'estado' => $response->status(),
                'codigo' => $response->json('code'),
                'mensaje' => $response->json('message'),
            ]);

            throw new SmsDeliveryException('Brevo rechazó el SMS (HTTP '.$response->status().').');
        }
    }
}
