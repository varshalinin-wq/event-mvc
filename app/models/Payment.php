<?php
class Payment
{
    public function byBooking($bookingId)
    {
        $stmt = db()->prepare("SELECT * FROM payments WHERE booking_id = :bid ORDER BY id ASC");
        $stmt->execute([':bid' => $bookingId]);
        return $stmt->fetchAll();
    }

    public function add($bookingId, $type, $amount)
    {
        $stmt = db()->prepare("
            INSERT INTO payments (booking_id, type, amount)
            VALUES (:bid, :t, :a)
        ");
        return $stmt->execute([':bid' => $bookingId, ':t' => $type, ':a' => $amount]);
    }

    public function sumPaid($bookingId)
    {
        $stmt = db()->prepare("SELECT COALESCE(SUM(amount), 0) AS total_paid FROM payments WHERE booking_id = :bid");
        $stmt->execute([':bid' => $bookingId]);
        $row = $stmt->fetch();
        return (float)($row['total_paid'] ?? 0);
    }
}
