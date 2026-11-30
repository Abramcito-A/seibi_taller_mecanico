<?php

namespace App\Services\Voice;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Llamada con Twilio Voice (POST /2010-04-01/Accounts/{sid}/Calls.json): el TwiML lee el mensaje en español de México.
 */
class TwilioVoiceCaller implements VoiceCaller
{
    public function __construct(private ?string $accountSid, private ?string $authToken, private ?string $from) {}

    public function call(string $recipient, string $message): void
    {
        if (blank($this->accountSid) || blank($this->authToken) || blank($this->from)) {
            throw new VoiceDeliveryException('Faltan TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN o TWILIO_FROM para realizar llamadas.');
        }

        try {
            $response = Http::withBasicAuth($this->accountSid, $this->authToken)
                ->asForm()
                ->acceptJson()
                ->timeout(10)
                ->post($this->endpoint(), [
                    'To' => '+'.ltrim($recipient, '+'),
                    'From' => $this->from,
                    'Twiml' => $this->twiml($message),
                ]);
        } catch (ConnectionException $exception) {
            throw new VoiceDeliveryException('No hubo conexión con Twilio para realizar la llamada.', previous: $exception);
        }

        if (! $response->successful()) {
            Log::warning('Twilio rechazó la llamada de recuperación.', [
                'estado' => $response->status(),
                'codigo' => $response->json('code'),
                'mensaje' => $response->json('message'),
            ]);

            throw new VoiceDeliveryException('Twilio rechazó la llamada (HTTP '.$response->status().').');
        }
    }

    public function endpoint(): string
    {
        return 'https://api.twilio.com/2010-04-01/Accounts/'.rawurlencode((string) $this->accountSid).'/Calls.json';
    }

    /**
     * El mensaje se lee dos veces, con una pausa, para que la persona alcance a anotar el código.
     */
    private function twiml(string $message): string
    {
        $text = htmlspecialchars($message, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<Response><Say language="es-MX">'.$text.'</Say><Pause length="1"/><Say language="es-MX">Repito. '.$text.'</Say></Response>';
    }
}
