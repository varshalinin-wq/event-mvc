<?php
class Quote
{
    public function findByBooking($bookingId)
    {
        $stmt = db()->prepare("SELECT * FROM quotes WHERE booking_id = :bid LIMIT 1");
        $stmt->execute([':bid' => $bookingId]);
        return $stmt->fetch();
    }

    public function createOrUpdate($bookingId, $amount, $advanceRequired, $notes)
    {
        $existing = $this->findByBooking($bookingId);

        if ($existing) {
            $stmt = db()->prepare("
                UPDATE quotes
                SET amount = :a, advance_required = :adv, notes = :n
                WHERE booking_id = :bid
            ");
        } else {
            $stmt = db()->prepare("
                INSERT INTO quotes (booking_id, amount, advance_required, notes)
                VALUES (:bid, :a, :adv, :n)
            ");
        }

        return $stmt->execute([
            ':bid' => $bookingId,
            ':a' => $amount,
            ':adv' => $advanceRequired,
            ':n' => $notes,
        ]);
    }
}
