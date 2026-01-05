<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Admin</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">Bookings Overview</h1>
  <p class="mt-2 text-sm text-slate-600">Approve confirmed bookings and handle cancellations.</p>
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
              <?php if ($b['status'] === 'Cancelled' && !empty($b['cancel_reason'])): ?>
                <p class="mt-2 text-xs text-rose-700">Reason: <?php echo e($b['cancel_reason']); ?></p>
              <?php endif; ?>
            </td>
            <td class="px-6 py-4">
              <?php if ($b['status'] === 'Confirmed'): ?>
                <form method="post" action="<?php echo e(app_url('admin/approve/' . $b['id'])); ?>">
                  <?php echo csrf_field(); ?>
                  <button class="btn inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-slate-800" type="submit">Approve</button>
                </form>
              <?php else: ?>
                <span class="text-xs text-slate-500">Approve after Confirmed</span>
              <?php endif; ?>

              <form class="mt-3 grid gap-2" method="post" action="<?php echo e(app_url('admin/cancel/' . $b['id'])); ?>">
                <?php echo csrf_field(); ?>
                <input class="w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-xs text-slate-900 shadow-sm focus:border-rose-300 focus:outline-none focus:ring-2 focus:ring-rose-100" type="text" name="cancel_reason" placeholder="Cancel reason (optional)">
                <button class="btn inline-flex items-center justify-center rounded-full border border-rose-200 bg-white px-4 py-2 text-xs font-semibold text-rose-700 shadow-sm transition hover:border-rose-400" type="submit">Cancel</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
