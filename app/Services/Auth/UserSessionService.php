<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Sesiones abiertas de un usuario en distintos dispositivos (driver de sesión «database»). Un usuario puede trabajar en
 * varios a la vez; él mismo o el administrador pueden cerrarlas, y cambiar la contraseña las cierra todas.
 *
 * El identificador real de la sesión nunca se muestra: en pantalla cada sesión se identifica por su hash.
 */
class UserSessionService
{
    /**
     * Sesiones vigentes (con actividad dentro del tiempo de vida configurado), la más reciente primero.
     *
     * @return Collection<int, array{reference: string, device: string, browser: string, platform: string, is_mobile: bool, ip_address: ?string, last_activity: Carbon, is_current: bool}>
     */
    public function active(User $user, ?string $currentSessionId = null): Collection
    {
        return $this->activeQuery($user)
            ->orderByDesc('last_activity')
            ->get(['id', 'ip_address', 'user_agent', 'last_activity'])
            ->map(function (object $session) use ($currentSessionId): array {
                $agent = $this->describeAgent($session->user_agent);

                return [
                    'reference' => $this->reference($session->id),
                    'device' => $agent['browser'].' en '.$agent['platform'],
                    'browser' => $agent['browser'],
                    'platform' => $agent['platform'],
                    'is_mobile' => $agent['is_mobile'],
                    'ip_address' => $session->ip_address,
                    'last_activity' => Carbon::createFromTimestamp((int) $session->last_activity),
                    'is_current' => $currentSessionId !== null && hash_equals($session->id, $currentSessionId),
                ];
            });
    }

    public function activeCount(User $user): int
    {
        return $this->activeQuery($user)->count();
    }

    /**
     * Cierra una sesión del usuario identificada por su referencia. Devuelve false si no existe o no es suya.
     */
    public function close(User $user, string $reference): bool
    {
        $sessionId = DB::table('sessions')
            ->where('user_id', $user->getKey())
            ->pluck('id')
            ->first(fn (string $id): bool => hash_equals($this->reference($id), $reference));

        return $sessionId !== null && DB::table('sessions')->where('id', $sessionId)->delete() > 0;
    }

    /**
     * Cierra todas las sesiones del usuario, salvo la indicada (la del propio dispositivo). Devuelve cuántas cerró.
     */
    public function closeAll(User $user, ?string $exceptSessionId = null): int
    {
        return DB::table('sessions')
            ->where('user_id', $user->getKey())
            ->when($exceptSessionId !== null, fn ($query) => $query->where('id', '!=', $exceptSessionId))
            ->delete();
    }

    public function reference(string $sessionId): string
    {
        return hash('sha256', $sessionId);
    }

    private function activeQuery(User $user): Builder
    {
        $since = now()->subMinutes((int) config('session.lifetime'))->getTimestamp();

        return DB::table('sessions')
            ->where('user_id', $user->getKey())
            ->where('last_activity', '>=', $since);
    }

    /**
     * Nombre legible del navegador y del sistema a partir del User-Agent; suficiente para reconocer el dispositivo.
     *
     * @return array{browser: string, platform: string, is_mobile: bool}
     */
    private function describeAgent(?string $userAgent): array
    {
        $agent = (string) $userAgent;

        $browser = match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'OPR/') || str_contains($agent, 'Opera') => 'Opera',
            str_contains($agent, 'SamsungBrowser') => 'Samsung Internet',
            str_contains($agent, 'Firefox/') || str_contains($agent, 'FxiOS') => 'Firefox',
            str_contains($agent, 'Chrome/') || str_contains($agent, 'CriOS') => 'Chrome',
            str_contains($agent, 'Safari/') => 'Safari',
            default => 'Navegador desconocido',
        };

        $platform = match (true) {
            str_contains($agent, 'iPhone') => 'iPhone',
            str_contains($agent, 'iPad') => 'iPad',
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Mac OS X') || str_contains($agent, 'Macintosh') => 'Mac',
            str_contains($agent, 'Linux') => 'Linux',
            default => 'dispositivo desconocido',
        };

        return [
            'browser' => $browser,
            'platform' => $platform,
            'is_mobile' => in_array($platform, ['iPhone', 'iPad', 'Android'], true) || str_contains($agent, 'Mobile'),
        ];
    }
}
