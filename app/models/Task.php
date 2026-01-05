<?php
class Task
{
    public function create($bookingId, $staffId, $title, $details)
    {
        $stmt = db()->prepare("
            INSERT INTO tasks (booking_id, staff_id, title, details, status)
            VALUES (:bid, :sid, :t, :d, 'Assigned')
        ");
        return $stmt->execute([
            ':bid' => $bookingId,
            ':sid' => $staffId,
            ':t' => $title,
            ':d' => $details,
        ]);
    }

    public function byStaff($staffId)
    {
        $stmt = db()->prepare("
            SELECT t.*, b.status AS booking_status, s.name AS service_name
            FROM tasks t
            JOIN bookings b ON b.id = t.booking_id
            JOIN services s ON s.id = b.service_id
            WHERE t.staff_id = :sid
            ORDER BY t.id DESC
        ");
        $stmt->execute([':sid' => $staffId]);
        return $stmt->fetchAll();
    }

    public function updateStatus($taskId, $staffId, $status)
    {
        $stmt = db()->prepare("
            UPDATE tasks
            SET status = :st
            WHERE id = :id AND staff_id = :sid
        ");
        return $stmt->execute([':st' => $status, ':id' => $taskId, ':sid' => $staffId]);
    }
}
