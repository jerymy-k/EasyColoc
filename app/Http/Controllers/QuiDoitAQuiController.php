<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuiDoitAQui;
use App\Models\Colocation;

class QuiDoitAQuiController extends Controller
{
    public function QuiDoitAQui($colocationId): array
    {
        $quiDoitAQui = QuiDoitAQui::where('colocation_id', $colocationId)->get();

        return $quiDoitAQui->toArray();
    }
    public function count($colocationId, $payeurId, $amount)
    {
        $colocation = Colocation::find($colocationId);
        $membersCount = $colocation->activeMembers()->count();
        $amountPerMember = $amount / $membersCount;
        $thisPayeurDoit = QuiDoitAQui::where('colocation_id', $colocationId)
            ->where('doit_paye_id', $payeurId)
            ->get();
        if ($thisPayeurDoit->isNotEmpty()) {
            foreach ($thisPayeurDoit as $doitPayeFirst) {
                $result = $doitPayeFirst->montant - $amountPerMember;
                if ($result <= 0) {
                    $updateStatus = QuiDoitAQui::where('id', $doitPayeFirst->id)->update(['status' => 'paye']);
                    if ($result < 0) {
                        $InsertNewRecord = QuiDoitAQui::create([
                            'colocation_id' => $colocationId,
                            'doit_paye_id' => $doitPayeFirst->a_user_id,
                            'a_user_id' => $payeurId,
                            'montant' => abs($result),
                        ]);
                    }
                } else {
                    $updateMontant = QuiDoitAQui::where('id', $doitPayeFirst->id)->update(['montant' => $result]);
                }
            }
        } else {
            $members = $colocation->activeMembers()->get();
            foreach ($members as $member) {
                if ($member->id != $payeurId) {
                    $oldRecord = QuiDoitAQui::where('colocation_id', $colocationId)
                        ->where('doit_paye_id', $member->id)
                        ->where('a_user_id', $payeurId)
                        ->first();
                    if ($oldRecord) {
                        $updateMontant = QuiDoitAQui::where('id', $oldRecord->id)->update(['montant' => $oldRecord->montant + $amountPerMember]);
                    } else {
                        $InsertNewRecord = QuiDoitAQui::create([
                            'colocation_id' => $colocationId,
                            'doit_paye_id' => $member->id,
                            'a_user_id' => $payeurId,
                            'montant' => $amountPerMember,
                        ]);

                    }
                }
            }
        }
    }
    public function paye($colocationId, $doitPayeId, $aUserId)
    {
        $record = QuiDoitAQui::where('colocation_id', $colocationId)
            ->where('doit_paye_id', $doitPayeId)
            ->where('a_user_id', $aUserId)
            ->first();

        if ($record) {
            $record->status = 'paye';
            $record->save();
        }
        return back()->with('success', 'Paiement enregistré avec succès !');
    }
    public function addToOwner($allMembersToPay , $oldAPyerId){
        
        $owner = $colocation->members()->wherePivot('role', 'owner')->first();
        $oldRecord = QuiDoitAQui::where('colocation_id', $colocationId)
            ->where('doit_paye_id', $owner->id)
            ->where('a_user_id', $oldAPyerId)
            ->first();  
        if ($oldRecord) {
            $updateMontant = QuiDoitAQui::where('id', $oldRecord->id)->update(['montant' => $oldRecord->montant + $amount]);
        } else {
            $InsertNewRecord = QuiDoitAQui::create([
                'colocation_id' => $colocationId,
                'doit_paye_id' => $owner->id,
                'a_user_id' => $oldAPyerId,
                'montant' => $amount,
            ]);

        }
    }
}