<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Support\MailLimit;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    use SendsPasswordResetEmails {
        sendResetLinkEmail as private sendLink;
    }

    public function sendResetLinkEmail(Request $request)
    {
        $this->validateEmail($request);

        // Over the limit the answer stays the same, and nothing is sent.
        return MailLimit::allow('reset', $request->string('email'))
            ? $this->sendLink($request)
            : $this->sendResetLinkResponse($request, null);
    }

    protected function validateEmail(Request $request)
    {
        $request->validate(['email' => ['required', 'email']], [
            'email.required' => 'Bu alan zorunludur.',
            'email.email' => 'Geçerli bir e-posta adresi yaz.',
        ]);
    }

    // Both outcomes answer the same way, so the form does not reveal who has an account.
    protected function sendResetLinkResponse(Request $request, $response)
    {
        return back()->with('status', 'Bu adrese kayıtlı bir hesap varsa sıfırlama linki gönderildi.');
    }

    protected function sendResetLinkFailedResponse(Request $request, $response)
    {
        return $this->sendResetLinkResponse($request, $response);
    }
}
