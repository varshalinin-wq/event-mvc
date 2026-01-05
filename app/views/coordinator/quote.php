<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Coordinator</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">Create Quote</h1>
  <p class="mt-2 text-sm text-slate-600">Booking #<?php echo (int)$booking['id']; ?> for <?php echo e($booking['user_name']); ?></p>

  <div class="mt-4 grid gap-2 text-sm text-slate-700">
    <div><span class="font-semibold text-slate-900">User:</span> <?php echo e($booking['user_name']); ?> (<?php echo e($booking['user_email']); ?>)</div>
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

  <form class="mt-6 grid gap-4" method="post" action="<?php echo e(app_url('coordinator/quote/' . $booking['id'])); ?>">
    <?php echo csrf_field(); ?>
    <div class="grid gap-4 md:grid-cols-2">
      <div>
        <label class="text-sm font-semibold text-slate-700">Total Amount</label>
        <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="number" step="0.01" name="amount" value="<?php echo e($quote['amount'] ?? ''); ?>" required>
      </div>
      <div>
        <label class="text-sm font-semibold text-slate-700">Advance Required</label>
        <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="number" step="0.01" name="advance_required" value="<?php echo e($quote['advance_required'] ?? ''); ?>" required>
      </div>
    </div>

    <div>
      <label class="text-sm font-semibold text-slate-700">Notes</label>
      <textarea class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" name="notes" rows="3"><?php echo e($quote['notes'] ?? ''); ?></textarea>
    </div>

    <div class="flex flex-wrap gap-3">
      <button class="btn inline-flex items-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" type="submit">Save Quote</button>
      <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('coordinator/requests')); ?>">Back</a>
    </div>
  </form>
</div>
