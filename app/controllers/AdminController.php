<?php
class AdminController extends Controller
{
    public function bookings()
    {
        Auth::requireRole(['Admin']);

        $bookingModel = $this->model('Booking');
        $bookings = $bookingModel->listForAdmin();

        $this->view('admin/bookings', ['bookings' => $bookings]);
    }

    public function approve($bookingId = null)
    {
        Auth::requireRole(['Admin']);

        $bookingId = (int)$bookingId;
        if ($bookingId <= 0) $this->redirect('admin/bookings');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/bookings');

        Auth::requireCsrf();

        $bookingModel = $this->model('Booking');
        $booking = $bookingModel->find($bookingId);
        if (!$booking) {
            $this->notFound('Booking not found.');
        }
        if ($booking['status'] === 'Confirmed') {
            $bookingModel->setStatus($bookingId, 'Approved');
        }

        $this->redirect('admin/bookings');
    }

    public function cancel($bookingId = null)
    {
        Auth::requireRole(['Admin']);

        $bookingId = (int)$bookingId;
        if ($bookingId <= 0) $this->redirect('admin/bookings');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->redirect('admin/bookings');

        Auth::requireCsrf();

        $bookingModel = $this->model('Booking');
        $booking = $bookingModel->find($bookingId);
        if (!$booking) {
            $this->notFound('Booking not found.');
        }

        $reason = trim($_POST['cancel_reason'] ?? '');
        if ($reason === '') {
            $reason = 'Cancelled by admin.';
        }

        $bookingModel->cancel($bookingId, $reason);
        $this->redirect('admin/bookings');
    }

    public function services()
    {
        Auth::requireRole(['Admin']);

        $serviceModel = $this->model('Service');
        $services = $serviceModel->all();

        $error = '';
        $ok = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Auth::requireCsrf();
            $action = $_POST['action'] ?? '';

            if ($action === 'add_service') {
                $name = trim($_POST['name'] ?? '');
                $desc = trim($_POST['description'] ?? '');
                if ($name === '') $error = "Service name required.";
                else {
                    $serviceModel->createService($name, $desc);
                    $ok = "Service added.";
                }
            }

            if ($action === 'add_package') {
                $serviceId = (int)($_POST['service_id'] ?? 0);
                $pname = trim($_POST['package_name'] ?? '');
                $price = (float)($_POST['price'] ?? 0);

                if ($serviceId <= 0 || $pname === '' || $price <= 0) {
                    $error = "Package fields required (valid service, name, price).";
                } else {
                    $serviceModel->createPackage($serviceId, $pname, $price);
                    $ok = "Package added.";
                }
            }

            $services = $serviceModel->all();
        }

        $this->view('admin/services', [
            'services' => $services,
            'error' => $error,
            'ok' => $ok
        ]);
    }
}
