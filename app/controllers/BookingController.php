<?php
class BookingController extends Controller
{
    public function create()
    {
        Auth::requireRole(['User', 'Admin', 'Coordinator', 'Staff']);

        $serviceModel = $this->model('Service');
        $services = $serviceModel->allWithPackages();

        $error = '';
        $ok = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireCsrf();
            $serviceId = (int)($_POST['service_id'] ?? 0);
            $packageId = (int)($_POST['package_id'] ?? 0);
            $eventDate = trim($_POST['event_date'] ?? '');
            $eventTime = trim($_POST['event_time'] ?? '');
            $location = trim($_POST['location'] ?? '');
            $notes = trim($_POST['notes'] ?? '');

            if ($serviceId <= 0 || $packageId <= 0 || $eventDate === '' || $eventTime === '' || $location === '') {
                $error = "Please fill required fields.";
            } else {
                $bookingModel = $this->model('Booking');
                $bookingModel->create(Auth::id(), $serviceId, $packageId, $eventDate, $eventTime, $location, $notes);
                $ok = "Booking request submitted (Pending).";
            }
        }

        $this->view('bookings/create', [
            'services' => $services,
            'error' => $error,
            'ok' => $ok
        ]);
    }

    public function my()
    {
        Auth::requireLogin();

        $bookingModel = $this->model('Booking');
        $quoteModel = $this->model('Quote');
        $payModel = $this->model('Payment');

        $bookings = $bookingModel->byUser(Auth::id());
        foreach ($bookings as &$b) {
            $b['quote'] = $quoteModel->findByBooking($b['id']);
            $b['paid_total'] = $payModel->sumPaid($b['id']);
            $b['payments'] = $payModel->byBooking($b['id']);
        }

        $this->view('bookings/my', ['bookings' => $bookings]);
    }

    public function acceptQuote($bookingId = null)
    {
        Auth::requireRole(['User']);

        $bookingId = (int)$bookingId;
        if ($bookingId <= 0) $this->redirect('booking/my');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('booking/my');

        Auth::requireCsrf();

        $bookingModel = $this->model('Booking');
        $quoteModel = $this->model('Quote');
        $paymentModel = $this->model('Payment');

        $booking = $bookingModel->find($bookingId);
        if (!$booking || (int)$booking['user_id'] !== (int)Auth::id()) {
            $this->forbidden('Not allowed.');
        }
        if ($booking['status'] !== 'Quoted') {
            $this->forbidden('Booking is not ready for acceptance.');
        }

        $quote = $quoteModel->findByBooking($bookingId);
        if (!$quote) {
            $this->notFound('No quote to accept.');
        }

        $advance = (float)$quote['advance_required'];
        if ($advance > 0) {
            $paymentModel->add($bookingId, 'advance', $advance);
        }

        $bookingModel->setStatus($bookingId, 'Confirmed');
        $this->redirect('booking/my');
    }

    public function payFinal($bookingId = null)
    {
        Auth::requireRole(['User']);

        $bookingId = (int)$bookingId;
        if ($bookingId <= 0) $this->redirect('booking/my');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('booking/my');

        Auth::requireCsrf();

        $bookingModel = $this->model('Booking');
        $quoteModel = $this->model('Quote');
        $paymentModel = $this->model('Payment');

        $booking = $bookingModel->find($bookingId);
        if (!$booking || (int)$booking['user_id'] !== (int)Auth::id()) {
            $this->forbidden('Not allowed.');
        }
        if (!in_array($booking['status'], ['Completed', 'Approved'])) {
            $this->forbidden('Booking is not ready for final payment.');
        }

        $quote = $quoteModel->findByBooking($bookingId);
        if (!$quote) {
            $this->notFound('No quote found.');
        }

        $paid = $paymentModel->sumPaid($bookingId);
        $due = (float)$quote['amount'] - $paid;
        if ($due > 0) {
            $paymentModel->add($bookingId, 'final', $due);
        }

        $bookingModel->setStatus($bookingId, 'Closed');
        $this->redirect('booking/my');
    }

    public function cancel($bookingId = null)
    {
        Auth::requireRole(['User']);

        $bookingId = (int)$bookingId;
        if ($bookingId <= 0) $this->redirect('booking/my');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('booking/my');

        Auth::requireCsrf();

        $bookingModel = $this->model('Booking');
        $booking = $bookingModel->find($bookingId);

        if (!$booking || (int)$booking['user_id'] !== (int)Auth::id()) {
            $this->forbidden('Not allowed.');
        }

        if (!in_array($booking['status'], ['Pending', 'Quoted'])) {
            $this->forbidden('Only Pending or Quoted bookings can be cancelled.');
        }

        $reason = trim($_POST['cancel_reason'] ?? '');
        if ($reason === '') {
            $reason = 'Cancelled by user.';
        }

        $bookingModel->cancel($bookingId, $reason);
        $this->redirect('booking/my');
    }
}
