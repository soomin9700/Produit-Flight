<?php

namespace app\controllers;

use app\models\Utilisateur;
use app\models\HistoriqueEmail;
use Flight;
use flight\Engine;

class AdminClientController
{
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $clients = (new Utilisateur(Flight::db()))->getClients();

        $this->app->render('admin/clients', [
            'clients' => $clients,
        ]);
    }

    public function emailChanges(): void
    {
        $this->app->render('admin/email-changes', [
            'requests' => (new HistoriqueEmail(Flight::db()))->adminQueue(),
        ]);
    }

    public function reviewEmailChange(int $id, bool $approve): void
    {
        $history = new HistoriqueEmail(Flight::db());
        $adminId = (int) ($_SESSION['user']['id'] ?? 0);
        $result = $approve ? $history->approve($id, $adminId) : $history->reject($id, $adminId);
        $_SESSION['email_change_flash'] = $approve
            ? ($result !== null ? 'Demande approuvée. Le lien a été écrit dans le journal d’envoi simulé.' : 'Cette demande n’est plus en attente.')
            : ($result ? 'Demande refusée.' : 'Cette demande n’est plus en attente.');
        Flight::redirect('/admin/emails');
    }
}
