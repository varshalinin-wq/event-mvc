<?php
class StaffController extends Controller
{
    public function tasks()
    {
        Auth::requireRole(['Staff']);

        $taskModel = $this->model('Task');
        $tasks = $taskModel->byStaff(Auth::id());

        $this->view('staff/tasks', ['tasks' => $tasks]);
    }

    public function updateStatus($taskId = null)
    {
        Auth::requireRole(['Staff']);

        $taskId = (int)$taskId;
        if ($taskId <= 0) $this->redirect('staff/tasks');

        $status = trim($_POST['status'] ?? '');
        $allowed = ['Assigned', 'In Progress', 'Completed'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($status, $allowed)) {
            Auth::requireCsrf();
            $taskModel = $this->model('Task');
            $taskModel->updateStatus($taskId, Auth::id(), $status);
        }

        $this->redirect('staff/tasks');
    }
}
