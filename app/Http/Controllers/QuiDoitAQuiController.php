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
    public function addToOwner($allMembersToPay, $colocationId)
    {
        echo 'dkhlat l function<br>';
        $colocation = Colocation::find($colocationId);
        $ownerId = $colocation->members()->wherePivot('role', 'owner')->first()->id;
        echo 'Owner ID: ' . $ownerId . '<br>';
        foreach ($allMembersToPay as $memberToPay) {
            echo 'dkhlat l loop<br>';
            if($memberToPay->a_user_id == $ownerId){
                echo "Member is owner";
                QuiDoitAQui::where('id', $memberToPay->id)->update(['status' => 'paye']);
                continue;
            }
            $oldRecordExist = QuiDoitAQui::where('colocation_id', $memberToPay->colocation_id)
                ->where('doit_paye_id', $ownerId)
                ->where('a_user_id', $memberToPay->a_user_id)
                ->first();
            if ($oldRecordExist) {
                QuiDoitAQui::where('id', $oldRecordExist->id)->update(['montant' => $oldRecordExist->montant + $memberToPay->montant]);
                QuiDoitAQui::where('id', $memberToPay->id)->delete();
            } else {
                $InsertNewRecord = QuiDoitAQui::create([
                    'colocation_id' => $memberToPay->colocation_id,
                    'doit_paye_id' => $ownerId,
                    'a_user_id' => $memberToPay->a_user_id,
                    'montant' => $memberToPay->montant,
                ]);
            }

        }
    }
}