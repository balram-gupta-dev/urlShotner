<?php
namespace App\Services;

use App\Models\invite;
use App\Dtos\InviteDto;
use Illuminate\Support\Facades\Mail;

class InviteService
{
    public function __construct(
        private InviteDto $inviteDto
    )
    {}
    public function processInvite($inviteData): array
    {
        try {
            $this->PrepareDto($inviteData);
            $this->sendInviteEmail($inviteData);
            $this->insertInvite($inviteData);

            return ['message' => 'Invitation sent successfully.'];
        } catch (\Exception $e) {
            // Handle the exception, log it, or return an error response
            return ['error' => 'Failed to send invitation'];
        }
        $this->PrepareDto();
        $this->sendInviteEmail($inviteData);
        $this->insertInvite($inviteData);

        return ['message' => 'Invitation sent successfully.'];
    }

    private function PrepareDto(): void
    {
        $token = uuid8();
        $currentRole = auth()->user()->role;
        $this->inviteDto->setToken($token);
        $this->inviteDto->setEmail($inviteData['email']);
        $this->inviteDto->setCompany($inviteData['company']);
        $this->inviteDto->setRole($currentRole === CommonConstants::SUPER_ADMIN ? 1 : $inviteData['role']);
        $this->inviteDto->setInvitedByUserId(auth()->user()->id);
    }

    private function sendInviteEmail($inviteData): void
    {
        $email = $inviteData['email'];
        $token = $this->inviteDto->getToken();
        $company = $inviteData['company'];
        Mail::to($email)->send(new InviteMail($token, $company));
    }

    private function insertInvite($inviteData): void
    {
        $invite = new Invite();
        $invite->email = $inviteData['email'];
        $invite->company = $inviteData['company'];
        $invite->token = $this->inviteDto->getToken();
        $invite->role = $this->inviteDto->getRole();
        $invite->invited_by_user_id = auth()->user()->id;
        $invite->save();
    }
}