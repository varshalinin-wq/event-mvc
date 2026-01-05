<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Staff</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">My Tasks</h1>
  <p class="mt-2 text-sm text-slate-600">Update task status as work progresses.</p>
</div>

<?php if (empty($tasks)): ?>
  <div class="js-card mt-6 rounded-2xl border border-slate-200/70 bg-white/80 p-6 text-sm text-slate-600 shadow-sm backdrop-blur">No tasks assigned yet.</div>
<?php endif; ?>

<?php foreach ($tasks as $t): ?>
  <div class="js-card mt-6 rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-semibold text-slate-900"><?php echo e($t['title']); ?></h2>
      <span class="<?php echo e(status_badge_class($t['status'])); ?>"><?php echo e($t['status']); ?></span>
    </div>

    <div class="mt-4 grid gap-2 text-sm text-slate-700">
      <div><span class="font-semibold text-slate-900">Booking:</span> #<?php echo (int)$t['booking_id']; ?> (<?php echo e($t['service_name']); ?>)</div>
      <div><span class="font-semibold text-slate-900">Booking Status:</span> <span class="<?php echo e(status_badge_class($t['booking_status'])); ?>"><?php echo e($t['booking_status']); ?></span></div>
      <div><span class="font-semibold text-slate-900">Details:</span> <?php echo e($t['details']); ?></div>
    </div>

    <form class="mt-4 grid gap-3" method="post" action="<?php echo e(app_url('staff/updateStatus/' . $t['id'])); ?>">
      <?php echo csrf_field(); ?>
      <div>
        <label class="text-sm font-semibold text-slate-700">Change Status</label>
        <select class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" name="status">
          <option value="Assigned" <?php echo ($t['status']==='Assigned')?'selected':''; ?>>Assigned</option>
          <option value="In Progress" <?php echo ($t['status']==='In Progress')?'selected':''; ?>>In Progress</option>
          <option value="Completed" <?php echo ($t['status']==='Completed')?'selected':''; ?>>Completed</option>
        </select>
      </div>
      <button class="btn inline-flex items-center justify-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" type="submit">Update</button>
    </form>
  </div>
<?php endforeach; ?>
