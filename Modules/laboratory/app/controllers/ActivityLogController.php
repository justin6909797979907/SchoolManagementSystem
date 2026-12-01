<?php

require_once __DIR__ . '/../models/ActivityLog.php';

class ActivityLogController
{
    private $activityLog;

    public function __construct()
    {
        $this->activityLog = new ActivityLog();

        // Activity logs are restricted to administrators.
        if (!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }

        $role = strtolower(
            $_SESSION['role'] ??
                $_SESSION['user_role'] ??
                ''
        );

        if ($role !== 'administrator' && $role !== 'admin') {
            http_response_code(403);
            exit('Access denied. Administrator only.');
        }
    }

    public function index()
    {
        require_once __DIR__ . '/../views/activity-logs/index.php';
    }

    public function data()
    {
        header('Content-Type: application/json');

        $search = trim($_GET['search'] ?? '');
        $range = $_GET['range'] ?? 'today';
        $limit = (int) ($_GET['limit'] ?? 10);
        $page = (int) ($_GET['page'] ?? 1);

        try {
            echo json_encode(
                $this->activityLog->getAll(
                    $search,
                    $range,
                    $limit,
                    $page
                )
            );
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Unable to retrieve activity logs.'
            ]);
        }

        exit;
    }

    public function view($id)
    {
        header('Content-Type: application/json');

        $log = $this->activityLog->findById((int) $id);

        if (!$log) {
            http_response_code(404);
            echo json_encode([
                'success' => false,
                'message' => 'Activity log not found.'
            ]);
            exit;
        }

        echo json_encode($log);
        exit;
    }

    public function delete()
    {
        header('Content-Type: application/json');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false]);
            exit;
        }

        $ids = $_POST['ids'] ?? [];

        if (!is_array($ids) || empty($ids)) {
            http_response_code(400);
            echo json_encode([
                'success' => false,
                'message' => 'Please select at least one record.'
            ]);
            exit;
        }

        try {
            $success = $this->activityLog->deleteSelected($ids);

            echo json_encode([
                'success' => $success,
                'message' => $success
                    ? 'Selected activity logs deleted.'
                    : 'Unable to delete activity logs.'
            ]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'message' => 'Database error.'
            ]);
        }

        exit;
    }

    public function export()
    {
        $search = trim($_GET['search'] ?? '');
        $range = $_GET['range'] ?? 'all';

        $logs = $this->activityLog->getForExport($search, $range);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=lab_activity_logs.csv');

        $output = fopen('php://output', 'w');

        fputcsv($output, [
            'ID',
            'User',
            'Role',
            'Module',
            'Action',
            'Description',
            'IP Address',
            'Date'
        ]);

        foreach ($logs as $log) {
            fputcsv($output, [
                $log['id'],
                $log['user_name'],
                $log['user_role'],
                $log['module'],
                $log['action'],
                $log['description'],
                $log['ip_address'],
                $log['created_at']
            ]);
        }

        fclose($output);
        exit;
    }
}