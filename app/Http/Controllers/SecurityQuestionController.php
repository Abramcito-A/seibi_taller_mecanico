<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Pregunta secreta del propio usuario. Solo se pide en el primer acceso o cuando el administrador la reactiva; mientras
 * esté configurada, el usuario no puede verla ni cambiarla (el administrador nunca conoce la respuesta).
 */
class SecurityQuestionController extends Controller
{
    public function edit(Request $request): View|RedirectResponse
    {
        if ($this->alreadyConfigured($request)) {
            return redirect()->route('dashboard');
        }

        return view('seguridad.pregunta', ['questions' => User::SECURITY_QUESTIONS]);
    }

    public function update(Request $request): RedirectResponse
    {
        if ($this->alreadyConfigured($request)) {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            'pregunta_secreta' => ['required', 'string', Rule::in(User::SECURITY_QUESTIONS)],
            'respuesta_secreta' => ['required', 'string', 'min:3', 'max:150', 'confirmed'],
        ], [
            'pregunta_secreta.required' => 'Elige una pregunta.',
            'pregunta_secreta.in' => 'Elige una de las preguntas de la lista.',
            'respuesta_secreta.required' => 'Escribe tu respuesta.',
            'respuesta_secreta.min' => 'La respuesta debe tener al menos 3 caracteres.',
            'respuesta_secreta.confirmed' => 'Las respuestas no coinciden.',
        ]);

        /** @var User $user */
        $user = $request->user();
        $user->setSecurityQuestion($validated['pregunta_secreta'], $validated['respuesta_secreta']);
        $user->save();

        return redirect()->route('dashboard')
            ->with('success', 'Listo. Tu pregunta secreta quedó guardada; podrás usarla si olvidas tu contraseña.');
    }

    private function alreadyConfigured(Request $request): bool
    {
        $user = $request->user();

        return $user instanceof User && $user->hasSecurityQuestion();
    }
}
