<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

/**
 * Códigos numéricos de un solo uso (segundo factor del inicio de sesión y recuperación por SMS o llamada). Solo se
 * guarda el hash; vencen a los pocos minutos y se invalidan al usarse o al agotar los intentos.
 */
class OneTimeCodeService
{
    public const VERIFIED = 'verified';

    public const INVALID = 'invalid';

    /** El código venció, se agotaron los intentos o nunca se emitió. */
    public const EXPIRED = 'expired';

    /**
     * Genera un código nuevo para el propósito indicado; reemplaza al anterior.
     */
    public function issue(string $purpose, User $user): string
    {
        $minutes = $this->ttlMinutes();
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Cache::put($this->key($purpose, $user), [
            'hash' => Hash::make($code),
            'attempts' => 0,
            'expires_at' => now()->addMinutes($minutes)->getTimestamp(),
        ], now()->addMinutes($minutes));

        return $code;
    }

    /**
     * @return self::VERIFIED|self::INVALID|self::EXPIRED
     */
    public function verify(string $purpose, User $user, string $code): string
    {
        $key = $this->key($purpose, $user);
        $entry = Cache::get($key);

        if (! is_array($entry) || ($entry['expires_at'] ?? 0) < now()->getTimestamp()) {
            Cache::forget($key);

            return self::EXPIRED;
        }

        if (Hash::check(trim($code), (string) $entry['hash'])) {
            Cache::forget($key);

            return self::VERIFIED;
        }

        $entry['attempts'] = (int) $entry['attempts'] + 1;
        if ($entry['attempts'] >= (int) config('seibi.one_time_code.max_attempts')) {
            Cache::forget($key);

            return self::EXPIRED;
        }

        Cache::put($key, $entry, now()->setTimestamp((int) $entry['expires_at']));

        return self::INVALID;
    }

    public function forget(string $purpose, User $user): void
    {
        Cache::forget($this->key($purpose, $user));
    }

    public function ttlMinutes(): int
    {
        return (int) config('seibi.one_time_code.ttl_minutes');
    }

    private function key(string $purpose, User $user): string
    {
        return 'one-time-code:'.$purpose.':'.$user->getKey();
    }
}
