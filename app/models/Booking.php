<?php
class Booking
{
    public function create($userId, $serviceId, $packageId, $eventDate, $eventTime, $location, $notes)
    {
        $stmt = db()->prepare("
            INSERT INTO bookings (user_id, service_id, package_id, event_date, event_time, location, notes, status)
            VALUES (:uid, :sid, :pid, :ed, :et, :loc, :notes, 'Pending')
        ");
        return $stmt->execute([
            ':uid' => $userId,
            ':sid' => $serviceId,
            ':pid' => $packageId,
            ':ed' => $eventDate,
            ':et' => $eventTime,
            ':loc' => $location,
            ':notes' => $notes,
        ]);
    }

    public function find($id)
    {
        $stmt = db()->prepare("
            SELECT b.*, s.name AS service_name, p.name AS package_name, p.price AS package_price,
                   u.name AS user_name, u.email AS user_email
            FROM bookings b
            JOIN services s ON s.id = b.service_id
            JOIN packages p ON p.id = b.package_id
            JOIN users u ON u.id = b.user_id
            WHERE b.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public function byUser($userId)
    {
        $stmt = db()->prepare("
            SELECT b.*, s.name AS service_name, p.name AS package_name, p.price AS package_price
            FROM bookings b
            JOIN services s ON s.id = b.service_id
            JOIN packages p ON p.id = b.package_id
            WHERE b.user_id = :uid
            ORDER BY b.id DESC
        ");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function listForCoordinator()
    {
        $stmt = db()->query("
            SELECT b.*, u.name AS user_name, s.name AS service_name, p.name AS package_name
            FROM bookings b
            JOIN users u ON u.id = b.user_id
            JOIN services s ON s.id = b.service_id
            JOIN packages p ON p.id = b.package_id
            ORDER BY b.id DESC
        ");
        return $stmt->fetchAll();
    }

    public function listForAdmin()
    {
        $stmt = db()->query("
            SELECT b.*, u.name AS user_name, s.name AS service_name, p.name AS package_name
            FROM bookings b
            JOIN users u ON u.id = b.user_id
            JOIN services s ON s.id = b.service_id
            JOIN packages p ON p.id = b.package_id
            ORDER BY b.id DESC
        ");
        return $stmt->fetchAll();
    }

    public function setStatus($bookingId, $status)
    {
        $stmt = db()->prepare("UPDATE bookings SET status = :st WHERE id = :id");
        return $stmt->execute([':st' => $status, ':id' => $bookingId]);
    }

    public function cancel($bookingId, $reason)
    {
        $stmt = db()->prepare("
            UPDATE bookings
            SET status = 'Cancelled', cancel_reason = :r
            WHERE id = :id
        ");
        return $stmt->execute([':r' => $reason, ':id' => $bookingId]);
    }
}
