<?php
class CoordinatorController extends Controller
{
    public function requests()
    {
        Auth::requireRole(['Coordinator']);

        $bookingModel = $this->model('Booking');
        $quoteModel = $this->model('Quote');

        $bookings = $bookingModel->listForCoordinator();
        foreach ($bookings as &$b) {
            $b['quote'] = $quoteModel->findByBooking($b['id']);
        }

        $this->view('coordinator/requests', ['bookings' => $bookings]);
    }

    public function quote($bookingId = null)
    {
        Auth::requireRole(['Coordinator']);

        $bookingId = (int)$bookingId;
        if ($bookingId <= 0) $this->redirect('coordinator/requests');

        $bookingModel = $this->model('Booking');
        $quoteModel = $this->model('Quote');

        $booking = $bookingModel->find($bookingId);
        if (!$booking) {
            $this->notFound('Booking not found.');
        }

        $error = '';
        $ok = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireCsrf();
            $amount = (float)($_POST['amount'] ?? 0);
            $advance = (float)($_POST['advance_required'] ?? 0);
            $notes = trim($_POST['notes'] ?? '');

            if ($amount <= 0) {
                $error = "Amount must be greater than 0.";
            } elseif ($advance < 0 || $advance > $amount) {
                $error = "Advance must be between 0 and total amount.";
            } else {
                $quoteModel->createOrUpdate($bookingId, $amount, $advance, $notes);
                $bookingModel->setStatus($bookingId, 'Quoted');
                $ok = "Quote saved and booking set to Quoted.";
            }
        }

        $quote = $quoteModel->findByBooking($bookingId);

        $this->view('coordinator/quote', [
            'booking' => $booking,
            'quote' => $quote,
            'error' => $error,
            'ok' => $ok
        ]);
    }

    public function assignTask($bookingId = null)
    {
        Auth::requireRole(['Coordinator']);

        $bookingId = (int)$bookingId;
        if ($bookingId <= 0) $this->redirect('coordinator/requests');

        $userModel = $this->model('User');
        $taskModel = $this->model('Task');
        $bookingModel = $this->model('Booking');

        $booking = $bookingModel->find($bookingId);
        if (!$booking) {
            $this->notFound('Booking not found.');
        }
        if (in_array($booking['status'], ['Cancelled', 'Closed'])) {
            $this->forbidden('Cannot assign tasks to closed or cancelled bookings.');
        }

        $staffList = $userModel->allStaff();

        $error = '';
        $ok = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireCsrf();
            $staffId = (int)($_POST['staff_id'] ?? 0);
            $title = trim($_POST['title'] ?? '');
            $details = trim($_POST['details'] ?? '');

            if ($staffId <= 0 || $title === '') {
                $error = "Staff and task title are required.";
            } else {
                $taskModel->create($bookingId, $staffId, $title, $details);
                $bookingModel->setStatus($bookingId, 'In Progress');
                $ok = "Task assigned. Booking moved to In Progress.";
            }
        }

        $this->view('coordinator/assign', [
            'booking' => $booking,
            'staffList' => $staffList,
            'error' => $error,
            'ok' => $ok
        ]);
    }

    public function complete($bookingId = null)
    {
        Auth::requireRole(['Coordinator']);

        $bookingId = (int)$bookingId;
        if ($bookingId <= 0) $this->redirect('coordinator/requests');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('coordinator/requests');

        Auth::requireCsrf();

        $bookingModel = $this->model('Booking');
        $booking = $bookingModel->find($bookingId);

        if (!$booking) {
            $this->notFound('Booking not found.');
        }

        if (!in_array($booking['status'], ['In Progress', 'Approved'])) {
            $this->forbidden('Booking is not ready to be marked completed.');
        }

        $bookingModel->setStatus($bookingId, 'Completed');
        $this->redirect('coordinator/requests');
    }
}
