<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Coordinator</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">Coordinator Dashboard</h1>
  <p class="mt-2 text-sm text-slate-600">Create quotes, assign staff tasks, and finalize completion.</p>
</div>

<div class="js-card mt-6 overflow-hidden rounded-2xl border border-slate-200/70 bg-white/80 shadow-sm backdrop-blur">
  <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-slate-200">
      <thead class="bg-slate-50/80">
        <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
          <th class="px-6 py-4">ID</th>
          <th class="px-6 py-4">User</th>
          <th class="px-6 py-4">Service / Package</th>
          <th class="px-6 py-4">Date</th>
          <th class="px-6 py-4">Status</th>
          <th class="px-6 py-4">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-200/70 text-sm">
        <?php foreach ($bookings as $b): ?>
          <tr>
            <td class="px-6 py-4 font-semibold text-slate-900">#<?php echo (int)$b['id']; ?></td>
            <td class="px-6 py-4 text-slate-700"><?php echo e($b['user_name']); ?></td>
            <td class="px-6 py-4 text-slate-700"><?php echo e($b['service_name']); ?> / <?php echo e($b['package_name']); ?></td>
            <td class="px-6 py-4 text-slate-700"><?php echo e($b['event_date']); ?> <?php echo e($b['event_time']); ?></td>
            <td class="px-6 py-4">
              <span class="<?php echo e(status_badge_class($b['status'])); ?>"><?php echo e($b['status']); ?></span>
            </td>
            <td class="px-6 py-4">
              <div class="flex flex-wrap gap-2">
                <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('coordinator/quote/' . $b['id'])); ?>">Quote</a>
                <a class="btn inline-flex items-center rounded-full bg-slate-900 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-slate-800" href="<?php echo e(app_url('coordinator/assignTask/' . $b['id'])); ?>">Assign Task</a>
              </div>
              <?php if ($b['status'] === 'In Progress' || $b['status'] === 'Approved'): ?>
                <form class="mt-3" method="post" action="<?php echo e(app_url('coordinator/complete/' . $b['id'])); ?>">
                  <?php echo csrf_field(); ?>
                  <button class="btn inline-flex items-center rounded-full bg-emerald-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-500" type="submit">Mark Completed</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
