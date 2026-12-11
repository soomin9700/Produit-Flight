<?php

namespace app\controllers;

use flight\Engine;
use app\models\Panier;
use app\models\Stock;
use app\models\UserPreference;
use Flight;

class DashboardController {
    private const PAGE_SIZE = 15;

    protected Engine $app;

    public function __construct(Engine $app)
    {
        $this->app = $app;
    }


    public function index(): void
    {
        $request = $this->app->request();
        $today = date('Y-m-d');
        $date1Value = $request->query['date1'] ?? $today;
        $date2Value = $request->query['date2'] ?? $today;
        $clientValue = $request->query['client'] ?? '';
        $date1 = is_string($date1Value) ? trim($date1Value) : '';
        $date2 = is_string($date2Value) ? trim($date2Value) : '';
        $client = is_string($clientValue) ? trim($clientValue) : '';
        $error = $this->validateFilters($date1, $date2);
        $db = Flight::db();
        $panierModel = new Panier($db);
        $preferences = (new UserPreference($db))->getForUser((int) ($_SESSION['user']['id'] ?? 0));
        $notificationsEnabled = (int) $preferences['notifications_enabled'] === 1;
        $alerts = $notificationsEnabled ? [
            'low_stock' => (new Stock($db))->countLowStockProducts(),
            'overdue_orders' => $panierModel->countOverdueOrders(),
        ] : ['low_stock' => 0, 'overdue_orders' => 0];
        $kpis = [
            'nombre_commandes' => 0,
            'chiffre_affaires' => 0,
            'panier_moyen' => 0,
            'quantite_vendue' => 0,
        ];
        $orders = [];
        $total = 0;

        if ($error === null) {
            $kpis = $panierModel->getDashboardKpis($date1, $date2, $client);
            $orders = $panierModel->rechercheDashboard($date1, $date2, $client, 5);
            $total = $panierModel->countDashboard($date1, $date2, $client);
        }

        $this->app->render('admin/dashboard', [
            'date1' => $date1,
            'date2' => $date2,
            'client' => $client,
            'error' => $error,
            'kpis' => $kpis,
            'orders' => $orders,
            'total' => $total,
            'alerts' => $alerts,
            'notificationsEnabled' => $notificationsEnabled,
        ]);
    }

    public function ordersToday(): void
    {
        $request = $this->app->request();
        $dateValue = $request->query['date'] ?? date('Y-m-d');
        $clientValue = $request->query['client'] ?? '';
        $date = is_string($dateValue) ? trim($dateValue) : '';
        $client = is_string($clientValue) ? trim($clientValue) : '';
        $error = $this->validateFilters($date, $date);
        $panierModel = new Panier(Flight::db());
        $total = $error === null ? $panierModel->countDashboard($date, $date, $client) : 0;
        $pages = max(1, (int) ceil($total / self::PAGE_SIZE));
        $pageValue = $request->query['page'] ?? 1;
        $page = max(1, filter_var(is_scalar($pageValue) ? $pageValue : 1, FILTER_VALIDATE_INT) ?: 1);
        $page = min($page, $pages);
        $orders = $error === null
            ? $panierModel->rechercheDashboard($date, $date, $client, self::PAGE_SIZE, ($page - 1) * self::PAGE_SIZE)
            : [];

        $this->app->render('admin/dashboard-orders', [
            'date' => $date,
            'client' => $client,
            'error' => $error,
            'orders' => $orders,
            'page' => $page,
            'pages' => $pages,
            'total' => $total,
        ]);
    }

    public function stats(): void
    {
        $statDay = (new Panier(Flight::db()))->getStatDay();
        $statVenteMois = (new Panier(Flight::db()))->getStatVenteMois();
        $prodStat = (new Panier(Flight::db()))->getProdStat();
        $nonce = $this->app->get('csp_nonce');

        $this->app->render('admin/statistiques', [
            'nonce' => $nonce,
            'statDay' => $statDay,
            'statVenteMois' => $statVenteMois,
            'prodStat' => $prodStat
        ]);
    }

    private function validateFilters(string $date1, string $date2): ?string
    {
        if (!$this->isValidDate($date1) || !$this->isValidDate($date2)) {
            return t('dashboard.invalid_date');
        }
        if ($date1 > $date2) {
            return t('dashboard.invalid_range');
        }

        return null;
    }

    private function isValidDate(string $date): bool
    {
        $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        return $parsed !== false && $parsed->format('Y-m-d') === $date;
    }
}
