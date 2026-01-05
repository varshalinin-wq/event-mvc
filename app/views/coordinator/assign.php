<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Coordinator</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">Assign Task</h1>
  <p class="mt-2 text-sm text-slate-600">Booking #<?php echo (int)$booking['id']; ?> for <?php echo e($booking['user_name']); ?></p>

  <div class="mt-4 grid gap-2 text-sm text-slate-700">
    <div><span class="font-semibold text-slate-900">Service:</span> <?php echo e($booking['service_name']); ?> / <?php echo e($booking['package_name']); ?></div>
    <div><span class="font-semibold text-slate-900">Date/Time:</span> <?php echo e($booking['event_date']); ?> <?php echo e($booking['event_time']); ?></div>
    <div><span class="font-semibold text-slate-900">Location:</span> <?php echo e($booking['location']); ?></div>
  </div>

  <?php if (!empty($error)): ?>
    <div class="toast mt-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 transition-all duration-300" data-toast>
      <?php echo e($error); ?>
    </div>
  <?php endif; ?>
  <?php if (!empty($ok)): ?>
    <div class="toast mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 transition-all duration-300" data-toast>
      <?php echo e($ok); ?>
    </div>
  <?php endif; ?>

  <form class="mt-6 grid gap-4" method="post" action="<?php echo e(app_url('coordinator/assignTask/' . $booking['id'])); ?>">
    <?php echo csrf_field(); ?>
    <div>
      <label class="text-sm font-semibold text-slate-700">Staff</label>
      <select class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" name="staff_id" required>
        <option value="">-- Select --</option>
        <?php foreach ($staffList as $st): ?>
          <option value="<?php echo (int)$st['id']; ?>"><?php echo e($st['name']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="text-sm font-semibold text-slate-700">Task Title</label>
      <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="text" name="title" required>
    </div>

    <div>
      <label class="text-sm font-semibold text-slate-700">Details</label>
      <textarea class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" name="details" rows="3"></textarea>
    </div>

    <div class="flex flex-wrap gap-3">
      <button class="btn inline-flex items-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" type="submit">Assign</button>
      <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('coordinator/requests')); ?>">Back</a>
    </div>
  </form>
</div>
