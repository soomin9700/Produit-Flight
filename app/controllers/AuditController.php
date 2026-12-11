<?php

namespace app\controllers;

use app\models\AuditLog;
use Flight;
use flight\Engine;

class AuditController
{
    private const PAGE_SIZE = 25;
    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $query = $this->app->request()->query;
        $filtres = [
            'action' => trim(substr((string) ($query['action'] ?? ''), 0, 80)),
            'utilisateur' => max(0, (int) ($query['utilisateur'] ?? 0)),
            'dateDebut' => $this->dateValide((string) ($query['dateDebut'] ?? '')),
            'dateFin' => $this->dateValide((string) ($query['dateFin'] ?? '')),
        ];
        $journal = new AuditLog(Flight::db());
        $total = $journal->compter($filtres);
        $pages = max(1, (int) ceil($total / self::PAGE_SIZE));
        $page = filter_var($query['page'] ?? 1, FILTER_VALIDATE_INT);
        $page = $page !== false ? max(1, $page) : 1;
        $page = min($page, $pages);

        $this->app->render('admin/journal', [
            'entrees' => $journal->rechercher($filtres, self::PAGE_SIZE, ($page - 1) * self::PAGE_SIZE),
            'utilisateurs' => $journal->utilisateurs(),
            'filtres' => $filtres,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
        ]);
    }

    private function dateValide(string $date): string
    {
        if ($date === '') {
            return '';
        }
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date ? $date : '';
    }
}
