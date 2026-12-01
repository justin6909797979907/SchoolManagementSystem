<?php

require_once __DIR__ . '/../../config/Database.php';

class ActivityLog
{
    private $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll($search = '', $range = 'today', $limit = 10, $page = 1)
    {
        $where = [];
        $params = [];

        // Search
        if (!empty($search)) {
            $where[] = "(
                user_name LIKE ?
                OR module LIKE ?
                OR action LIKE ?
                OR description LIKE ?
                OR ip_address LIKE ?
            )";

            $keyword = "%{$search}%";

            for ($i = 0; $i < 5; $i++) {
                $params[] = $keyword;
            }
        }

        // Date filters
        switch ($range) {
            case 'today':
                $where[] = "DATE(created_at) = CURDATE()";
                break;

            case '7days':
                $where[] = "created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
                break;

            case 'this_week':
                $where[] = "YEARWEEK(created_at, 1) = YEARWEEK(CURDATE(), 1)";
                break;

            case 'last_week':
                $where[] = "YEARWEEK(created_at, 1) = YEARWEEK(DATE_SUB(CURDATE(), INTERVAL 1 WEEK), 1)";
                break;

            case 'this_month':
                $where[] = "YEAR(created_at) = YEAR(CURDATE())
                            AND MONTH(created_at) = MONTH(CURDATE())";
                break;

            case 'last_month':
                $where[] = "YEAR(created_at) = YEAR(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))
                            AND MONTH(created_at) = MONTH(DATE_SUB(CURDATE(), INTERVAL 1 MONTH))";
                break;

            case 'all':
                break;

            default:
                $where[] = "DATE(created_at) = CURDATE()";
        }

        $condition = !empty($where)
            ? 'WHERE ' . implode(' AND ', $where)
            : '';

        // Total records
        $countSql = "SELECT COUNT(*) FROM lab_activity_logs $condition";

        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);

        $total = (int) $countStmt->fetchColumn();

        // Pagination
        $limit = max(1, min(100, (int) $limit));
        $page = max(1, (int) $page);

        $totalPages = max(1, (int) ceil($total / $limit));
        $page = min($page, $totalPages);

        $offset = ($page - 1) * $limit;

        $sql = "SELECT *
                FROM lab_activity_logs
                $condition
                ORDER BY created_at DESC, id DESC
                LIMIT $limit OFFSET $offset";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return [
            'data' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => $totalPages
        ];
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM lab_activity_logs WHERE id = ?"
        );

        $stmt->execute([$id]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function deleteSelected($ids)
    {
        $ids = array_values(array_filter(
            array_map('intval', $ids),
            fn($id) => $id > 0
        ));

        if (empty($ids)) {
            return false;
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));

        $stmt = $this->db->prepare(
            "DELETE FROM lab_activity_logs WHERE id IN ($placeholders)"
        );

        return $stmt->execute($ids);
    }

    public function getForExport($search = '', $range = 'all')
    {
        $result = $this->getAll($search, $range, 100, 1);

        // Export should include every matching record, not just page one.
        // Use a larger limit for the export query.
        $limit = 1000;
        $all = [];

        $pages = max(1, (int) ceil($result['total'] / $limit));

        for ($page = 1; $page <= $pages; $page++) {
            $batch = $this->getAll($search, $range, $limit, $page);
            $all = array_merge($all, $batch['data']);
        }

        return $all;
    }
}