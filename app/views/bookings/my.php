<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Bookings</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">My Bookings</h1>
  <p class="mt-2 text-sm text-slate-600">Flow: Pending -> Quoted -> Confirmed -> Approved -> In Progress -> Completed -> Closed (or Cancelled)</p>
</div>

<?php if (empty($bookings)): ?>
  <div class="js-card mt-6 rounded-2xl border border-slate-200/70 bg-white/80 p-6 text-sm text-slate-600 shadow-sm backdrop-blur">No bookings yet.</div>
<?php endif; ?>

<?php foreach ($bookings as $b): ?>
  <div class="js-card mt-6 rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <h2 class="text-xl font-semibold text-slate-900">Booking #<?php echo (int)$b['id']; ?></h2>
      <span class="<?php echo e(status_badge_class($b['status'])); ?>"><?php echo e($b['status']); ?></span>
    </div>

    <div class="mt-4 grid gap-2 text-sm text-slate-700">
      <div><span class="font-semibold text-slate-900">Service:</span> <?php echo e($b['service_name']); ?></div>
      <div><span class="font-semibold text-slate-900">Package:</span> <?php echo e($b['package_name']); ?> (<?php echo e(number_format((float)$b['package_price'],2)); ?>)</div>
      <div><span class="font-semibold text-slate-900">Date/Time:</span> <?php echo e($b['event_date']); ?> <?php echo e($b['event_time']); ?></div>
      <div><span class="font-semibold text-slate-900">Location:</span> <?php echo e($b['location']); ?></div>
      <div><span class="font-semibold text-slate-900">Notes:</span> <?php echo e($b['notes']); ?></div>
    </div>

    <?php if ($b['status'] === 'Cancelled' && !empty($b['cancel_reason'])): ?>
      <p class="mt-3 text-sm text-rose-700">Cancel reason: <?php echo e($b['cancel_reason']); ?></p>
    <?php endif; ?>

    <?php if (!empty($b['quote'])): ?>
      <div class="mt-5 rounded-2xl border border-slate-200/70 bg-slate-50/80 p-4">
        <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Quote</h3>
        <div class="mt-2 grid gap-1 text-sm text-slate-700">
          <div><span class="font-semibold text-slate-900">Total:</span> <?php echo e(number_format((float)$b['quote']['amount'],2)); ?></div>
          <div><span class="font-semibold text-slate-900">Advance required:</span> <?php echo e(number_format((float)$b['quote']['advance_required'],2)); ?></div>
          <div><span class="font-semibold text-slate-900">Notes:</span> <?php echo e($b['quote']['notes']); ?></div>
          <div><span class="font-semibold text-slate-900">Paid so far:</span> <?php echo e(number_format((float)$b['paid_total'],2)); ?></div>
        </div>

        <?php if ($b['status'] === 'Quoted'): ?>
          <form class="mt-4" method="post" action="<?php echo e(app_url('booking/acceptQuote/' . $b['id'])); ?>">
            <?php echo csrf_field(); ?>
            <button class="btn inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" type="submit">Accept Quote (auto-records advance)</button>
          </form>
        <?php endif; ?>

        <?php if ($b['status'] === 'Completed' || $b['status'] === 'Approved'): ?>
          <form class="mt-3" method="post" action="<?php echo e(app_url('booking/payFinal/' . $b['id'])); ?>">
            <?php echo csrf_field(); ?>
            <button class="btn inline-flex items-center rounded-full bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-500" type="submit">Pay Final and Close</button>
          </form>
        <?php endif; ?>
      </div>
    <?php else: ?>
      <p class="mt-4 text-sm text-slate-500">No quote yet.</p>
    <?php endif; ?>

    <?php if (!empty($b['payments'])): ?>
      <div class="mt-5 rounded-2xl border border-slate-200/70 bg-white/80 p-4">
        <h3 class="text-sm font-semibold uppercase tracking-wider text-slate-500">Payments</h3>
        <div class="mt-3 overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead>
              <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                <th class="py-2 pr-4">Type</th>
                <th class="py-2 pr-4">Amount</th>
                <th class="py-2">Date</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-200/70 text-sm">
              <?php foreach ($b['payments'] as $p): ?>
                <tr>
                  <td class="py-2 pr-4 font-medium text-slate-900"><?php echo e($p['type']); ?></td>
                  <td class="py-2 pr-4 text-slate-700"><?php echo e(number_format((float)$p['amount'],2)); ?></td>
                  <td class="py-2 text-slate-700"><?php echo e($p['created_at']); ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    <?php endif; ?>

    <?php if ($b['status'] === 'Pending' || $b['status'] === 'Quoted'): ?>
      <div class="mt-5 rounded-2xl border border-amber-200/70 bg-amber-50/70 p-4">
        <h3 class="text-sm font-semibold uppercase tracking-wider text-amber-700">Cancel Booking</h3>
        <form class="mt-3 grid gap-3" method="post" action="<?php echo e(app_url('booking/cancel/' . $b['id'])); ?>">
          <?php echo csrf_field(); ?>
          <div>
            <label class="text-sm font-semibold text-slate-700">Reason (optional)</label>
            <textarea class="mt-2 w-full rounded-xl border border-amber-200 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-amber-400 focus:outline-none focus:ring-2 focus:ring-amber-100" name="cancel_reason" rows="2"></textarea>
          </div>
          <button class="btn inline-flex items-center justify-center rounded-full border border-amber-300 bg-white px-4 py-2 text-sm font-semibold text-amber-700 shadow-sm transition hover:border-amber-500" type="submit">Cancel Booking</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
