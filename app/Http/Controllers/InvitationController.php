<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\Colocation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvitationMail;

class InvitationController extends Controller
{


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validated = $request->validate([
            'email' => 'required|email',
            'colocation_id' => 'required|exists:colocations,id',
        ]);
        
        $email = $validated['email'];
        $colocationId = $validated['colocation_id'];
        $userId = auth()->user()->id;

        // Check if invitation already exists
        $existingInvitation = Invitation::where('email', $email)
            ->where('colocation_id', $colocationId)
            ->where('status', 'PENDING')
            ->first();
            
        if ($existingInvitation) {
            return response()->json([
                'success' => false,
                'message' => 'Invitation already sent to this email for this colocation.',
            ], 422);
        }

        $token = Str::random(48);
        $url = route('invitations.show', [$colocationId, $token]);
        
        // Get colocation and inviter details for email
        $colocation = Colocation::find($colocationId);
        $inviter = auth()->user();
        
        $invitation = Invitation::create([
            'colocation_id' => $colocationId,
            'email' => $email,
            'token' => $token,
            'invited_by' => $userId,
            'status' => 'PENDING',
        ]);

        // Send invitation email
        Mail::to($email)->send(new InvitationMail($url, $colocation->name, $inviter->name));

        return response()->json([
            'success' => true,
            'message' => 'Invitation sent successfully!',
        ]);
    }

    /**
     * Display the invitation details with accept/reject options.
     */
    public function show($colocation_id, $token)
    {
        // Find the invitation
        $invitation = Invitation::where('colocation_id', $colocation_id)
            ->where('token', $token)
            ->where('status', 'PENDING')
            ->first();

        if (!$invitation) {
            return view('invitations.invalid', [
                'message' => 'This invitation is invalid or has expired.',
                'type' => 'error'
            ]);
        }

        // Show invitation details with accept/reject buttons
        return view('invitations.show', [
            'invitation' => $invitation,
            'colocation' => $invitation->colocation,
            'inviter' => $invitation->inviter,
        ]);
    }

    /**
     * Reject an invitation.
     */
    public function reject($colocation_id, $token)
    {
        // Find the invitation
        $invitation = Invitation::where('colocation_id', $colocation_id)
            ->where('token', $token)
            ->where('status', 'PENDING')
            ->first();

        if (!$invitation) {
            return view('invitations.invalid', [
                'message' => 'This invitation is invalid or has expired.',
                'type' => 'error'
            ]);
        }

        // Update invitation status to rejected
        $invitation->update([
            'status' => 'REJECTED',
            'responded_at' => now(),
        ]);

        return view('invitations.rejected', [
            'colocation' => $invitation->colocation,
            'message' => 'You have declined the invitation.',
            'type' => 'info'
        ]);
    }

    /**
     * Accept an invitation.
     */
    public function accept($colocation_id, $token)
    {
        // Check if user is already logged in
        if (!Auth::check()) {
            return redirect()->route('login', ['redirect' => request()->fullUrl()]);
        }
        
        $user = Auth::user();
        $hasActiveColocation = $user->colocations()
            ->wherePivot('status', 'active')
            ->exists();

        if ($hasActiveColocation) {
            return view('invitations.invalid', [
                'message' => 'You already have an active colocation. Leave it before joining another.',
                'type' => 'warning'
            ]);
        }
        
        // Find the invitation
        $invitation = Invitation::where('colocation_id', $colocation_id)
            ->where('token', $token)
            ->where('status', 'PENDING')
            ->where('email', $user->email)
            ->first();

        if (!$invitation) {
            return view('invitations.invalid', [
                'message' => 'This invitation is invalid or has expired.',
                'type' => 'error'
            ]);
        }

        
        // Check if user is already a member
        $existingMembership = $user->colocations()
            ->where('colocation_id', $colocation_id)
            ->first();

        if ($existingMembership) {
            return view('invitations.invalid', [
                'message' => 'You are already a member of this colocation.',
                'type' => 'warning'
            ]);
        }



        // Add user to colocation as member
        $user->colocations()->attach($colocation_id, [
            'role' => 'member',
            'status' => 'active',
        ]);

        // Update invitation status
        $invitation->update([
            'status' => 'ACCEPTED',
            'responded_at' => now(),
        ]);

        return view('invitations.success', [
            'colocation' => $invitation->colocation,
            'message' => 'You have successfully joined the colocation!',
            'type' => 'success'
        ]);
    }


}
