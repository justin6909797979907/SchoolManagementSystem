
<?php

require_once __DIR__ . '/../../config/Database.php';

if (!function_exists('logActivity')) {

    function logActivity($module, $action, $description)
    {
        try {

            $db = Database::connect();

            $userId = $_SESSION['user_id'] ?? null;

            $userName =
                $_SESSION['user_name'] ??
                $_SESSION['username'] ??
                $_SESSION['full_name'] ??
                $_SESSION['name'] ??
                ($userId ? 'User #' . $userId : 'Guest');

            $userRole =
                $_SESSION['role'] ??
                $_SESSION['user_role'] ??
                'Regular User';

            $ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
            $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

            $sql = "INSERT INTO lab_activity_logs
                    (
                        user_id,
                        user_name,
                        user_role,
                        module,
                        action,
                        description,
                        ip_address,
                        user_agent
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $db->prepare($sql);

            $success = $stmt->execute([
                $userId,
                $userName,
                $userRole,
                $module,
                $action,
                $description,
                $ipAddress,
                $userAgent
            ]);

            if (!$success) {
                error_log('Activity Log: Insert returned false.');
                return false;
            }

            error_log('Activity Log: Successfully recorded ' . $module . ' - ' . $action);

            return true;
        } catch (Throwable $e) {

            error_log(
                'Activity Log Error: ' . $e->getMessage()
            );

            return false;
        }
    }
}
