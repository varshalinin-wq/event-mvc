<?php
class ServiceController extends Controller
{
    public function index()
    {
        $serviceModel = $this->model('Service');
        $services = $serviceModel->allWithPackages();

        $this->view('services/index', ['services' => $services]);
    }

    public function show($id = null)
    {
        if (!$id) {
            $this->redirect('service/index');
        }

        $serviceModel = $this->model('Service');
        $service = $serviceModel->find((int)$id);

        if (!$service) {
            $this->notFound('Service not found.');
        }

        $packages = $serviceModel->packagesByService((int)$id);
        $this->view('services/show', ['service' => $service, 'packages' => $packages]);
    }
}
