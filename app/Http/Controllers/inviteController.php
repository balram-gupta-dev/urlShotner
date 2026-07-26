<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use App\Http\Requests\InviteRequest;
use App\Services\InviteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class InviteController extends Controller
{
    public function get(){
        return view('invite');
    }

    public function invite(InviteRequest $inviteRequest){
        $inviteService = app(InviteService::class);
        $result = $inviteService->processInvite($inviteRequest);
        return response()->json($result);
    }
}