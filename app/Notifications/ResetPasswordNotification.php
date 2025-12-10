<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword as BaseResetPasswordNotification;

class ResetPasswordNotification extends BaseResetPasswordNotification
{
    protected function resetUrl($notifiable)
    {
        return url("/reset-password?token={$this->token}&email={$notifiable->getEmailForPasswordReset()}");
    }
}
