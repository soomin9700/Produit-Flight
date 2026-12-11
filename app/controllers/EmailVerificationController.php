<?php

namespace app\controllers;

use app\models\HistoriqueEmail;
use Flight;
use flight\Engine;

class EmailVerificationController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function verify(): void
    {
        $token = (string) ($this->app->request()->query['token'] ?? '');
        $success = (new HistoriqueEmail(Flight::db()))->verify($token);
        $this->app->render('Auth/email-verification-result', [
            'success' => $success,
        ]);
    }
}
