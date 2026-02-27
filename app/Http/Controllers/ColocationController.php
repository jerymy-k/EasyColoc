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
use App\Http\Controllers\QuiDoitAQuiController;

class ColocationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $colocations = $user->colocations()
            ->withPivot('left_at')
            ->get();

        return view('colocations.index', compact('colocations'));
    }
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:100',
        ]);
        if (Auth::user()->activeColocations()->exists()) {
            return redirect()->route('colocations.index')
                ->withErrors(['error' => 'Vous avez déjà une colocation active. Vous devez quitter votre colocation actuelle avant d\'en créer une nouvelle.']);
        }
        $colocation = Colocation::create([
            'name' => $validatedData['name'],
            'status' => 'active',
            'owner_id' => auth()->id()
        ]);
        $colocation->members()
            ->attach(auth()->id(), [
                'role' => 'owner',
                'joined_at' => now()
            ]);
        return redirect()->route('colocations.index')->with('success', 'Colocation created successfully!');
    }
    public function show(Colocation $colocation)
    {
        if (!$colocation->members()->where('user_id', auth()->id())->wherePivot('left_at', null)->exists()) {
            return redirect()->route('colocations.index')
                ->withErrors(['error' => 'Vous n\'êtes pas membre de cette colocation.']);
        }
        $colocation->load('members');
        $category = $colocation->category()->get();
        $expenses = $colocation->expenses()->get();
        $quiDoitAQui = $colocation->quiDoitAQui()->where('status', 'non paye')->get();
        return view('colocations.show', compact('colocation', 'category', 'expenses', 'quiDoitAQui'));
    }

    public function leave(Colocation $colocation)
    {
        $user = Auth::user();

        $membership = $colocation->members()
            ->where('user_id', $user->id)
            ->wherePivot('left_at', null)
            ->first();

        if ($membership->pivot->role === 'owner') {
            return redirect()->route('colocations.show', $colocation)
                ->withErrors(['error' => 'Vous êtes le propriétaire de cette colocation. Veuillez transférer la propriété avant de quitter.']);
        }

        $colocation->members()->updateExistingPivot($user->id, [
            'left_at' => now(),
        ]);
        if ($colocation->quiDoitAQui()->where('doit_paye_id', $user->id)->where('status', 'non paye')->exists()) {
            $repetationdDown = $user->reputation - 1;
            $user->reputation = $repetationdDown;
            $user->save();
        } else {
            $repetationUp = $user->reputation + 1;
            $user->reputation = $repetationUp;
            $user->save();
        }
        return redirect()->route('colocations.index')
            ->with('success', 'Vous avez quitté la colocation avec succès !');
    }
    public function cancel(Colocation $colocation)
    {
        $user = Auth::user();

        $colocation->update(['status' => 'cancelled']);

        return redirect()->route('colocations.index')
            ->with('success', 'Colocation annulée avec succès !');
    }
    public function removeMember(Colocation $colocation, User $member)
    {
        if ($colocation->quiDoitAQui()->where('doit_paye_id', $member->id)->where('status', 'non paye')->exists()) {
            $allMemberToPay = $colocation->quiDoitAQui()->where('doit_paye_id', $member->id)->where('status', 'non paye')->get();
            app(QuiDoitAQuiController::class)->addToOwner($allMemberToPay, $colocation->id);
            $colocation->members()->updateExistingPivot($member->id, [
                'left_at' => now(),
            ]);
            echo 'dkhlat l if';
        }
        return redirect()->route('colocations.show', $colocation)
            ->with('success', 'Membre supprimé avec succès !');
    }
}
