<?php
namespace App\Services;

use App\Models\invitation;
use App\Dtos\InviteDto;
use App\Constants\CommonConstants;
use App\mail\InviteMail;
use Illuminate\Support\Facades\Mail;

class InviteService
{
    private $token;
    public function processInvite($inviteData): array
    {
        try {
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

    private function sendInviteEmail($inviteData): void
    {
        $this->token = bin2hex(random_bytes(16)); // Generate a random token
        $email = $inviteData['email'];
        $url = config('app.url') . '/register?token=' . $this->token;
        $company = $inviteData['company'];
        Mail::to($email)->send(new InviteMail(['url' => $url, 'company' => $company]));
    }

    private function insertInvite($inviteData): void
    {
        $invite = new Invitation();
        $invite->email = $inviteData['email'];
        $invite->company = $inviteData['company'];
        $invite->token = $this->token;
        $invite->role = auth()->user()->role == CommonConstants::ROLE_SUPER_ADMIN ? CommonConstants::ROLE_ADMIN : $inviteData['role'];
        $invite->invited_by_user_id = auth()->user()->id;
        $invite->save();
    }
}