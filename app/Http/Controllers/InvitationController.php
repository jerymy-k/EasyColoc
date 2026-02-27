<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Colocation;
use Illuminate\Support\Facades\Auth;
use App\Models\Invitation;
use App\Models\User;
use App\Notifications\InvitationNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;


class InvitationController extends Controller
{
    public function invite(Request $request, Colocation $colocation)
    {

        $validated = $request->validate([
            'email' => 'required|email'
        ]);

        // Vérifier si l'email est déjà membre
        $existingMember = $colocation->activeMembers()
            ->where('email', $validated['email'])
            ->exists();

        if ($existingMember) {
            return back()->withErrors([
                'email' => 'Cet utilisateur est déjà membre de cette colocation.'
            ]);
        }

        // Vérifier si une invitation est déjà en attente
        $existingInvitation = Invitation::where('colocation_id', $colocation->id)
            ->where('email', $validated['email'])
            ->first();

        if ($existingInvitation) {
            return back()->withErrors([
                'email' => 'Une invitation est déjà en attente pour cet email.'
            ]);
        }

        // Créer l'invitation
        $invitation = Invitation::create([
            'colocation_id' => $colocation->id,
            'invited_by' => auth()->id(),
            'email' => $validated['email'],
            'token' => Str::random(64),
            'created_at' => now(),
        ]);

        // Chercher si l'utilisateur existe déjà
        $user = User::where('email', $validated['email'])->first();

        // Envoyer l'email
        if ($user) {
            $user->notify(new InvitationNotification($invitation, $colocation));
        } else {
            // Envoyer un email d'invitation à créer un compte
            Notification::route('mail', $validated['email'])
                ->notify(new InvitationNotification($invitation, $colocation, true));
        }

        return redirect()->route('colocations.show', $colocation)
            ->with('success', "Invitation envoyée à {$validated['email']} !");
    }
    public function acceptInvitation($token)
    {
        $invitation = Invitation::where('token', $token)
            ->firstOrFail();
        if ($invitation->accepted_at !== null) {
            return redirect()->route('colocations.index')
                ->withErrors(['error' => 'Cette invitation a déjà été acceptée.']);
        }
        // Vérifier si l'utilisateur est connecté
        if (!auth()->check()) {
            // Stocker le token en session pour après la connexion/inscription
            session(['pending_invitation_token' => $token]);

            // Vérifier si l'email a déjà un compte
            $userExists = User::where('email', $invitation->email)->exists();

            if ($userExists) {
                return redirect()->route('login')->with('info', 'Connectez-vous pour accepter l\'invitation.');
            } else {
                return redirect()->route('register')->with('info', 'Créez un compte pour accepter l\'invitation.');
            }
        }

        // Vérifier que l'utilisateur connecté correspond à l'email invité
        if (auth()->user()->email !== $invitation->email) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => 'Cette invitation est pour un autre utilisateur.']);
        }

        // Vérifier que l'utilisateur n'a pas déjà une colocation active
        if (auth()->user()->activeColocations()->exists()) {
            return redirect()->route('colocations.index')
                ->withErrors(['error' => 'Vous avez déjà une colocation active. Vous devez quitter votre colocation actuelle avant d\'en rejoindre une nouvelle.']);
        }

        // Ajouter l'utilisateur à la colocation
        $invitation->colocation->members()->attach(auth()->id(), [
            'role' => 'member',
            'joined_at' => now(),
            
        ]);
        $invitation->accepted_at = now();
        $invitation->save();

        return redirect()->route('colocations.show', $invitation->colocation)
            ->with('success', 'Vous avez rejoint la colocation avec succès !');
    }
}
