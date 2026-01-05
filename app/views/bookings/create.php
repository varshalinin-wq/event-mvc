<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Bookings</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">Create Booking Request</h1>
  <p class="mt-2 text-sm text-slate-600">Submit your details and wait for a coordinator quote.</p>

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

  <form class="mt-6 grid gap-4" method="post" action="<?php echo e(app_url('booking/create')); ?>">
    <?php echo csrf_field(); ?>

    <div>
      <label class="text-sm font-semibold text-slate-700">Service</label>
      <select class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" name="service_id" required>
        <option value="">-- Select --</option>
        <?php foreach ($services as $s): ?>
          <option value="<?php echo (int)$s['id']; ?>"><?php echo e($s['name']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="text-sm font-semibold text-slate-700">Package</label>
      <select class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" name="package_id" required>
        <option value="">-- Select a package --</option>
        <?php foreach ($services as $s): ?>
          <?php foreach ($s['packages'] as $p): ?>
            <option value="<?php echo (int)$p['id']; ?>">
              <?php echo e($s['name'] . ' - ' . $p['name'] . ' (' . number_format((float)$p['price'], 2) . ')'); ?>
            </option>
          <?php endforeach; ?>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="grid gap-4 md:grid-cols-2">
      <div>
        <label class="text-sm font-semibold text-slate-700">Event Date</label>
        <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="date" name="event_date" required>
      </div>
      <div>
        <label class="text-sm font-semibold text-slate-700">Event Time</label>
        <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="time" name="event_time" required>
      </div>
    </div>

    <div>
      <label class="text-sm font-semibold text-slate-700">Location</label>
      <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="text" name="location" required>
    </div>

    <div>
      <label class="text-sm font-semibold text-slate-700">Notes (optional)</label>
      <textarea class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" name="notes" rows="3"></textarea>
    </div>

    <div class="flex flex-wrap gap-3">
      <button class="btn inline-flex items-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" type="submit">Submit Request</button>
      <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('service/index')); ?>">Back</a>
    </div>
  </form>

  <p class="mt-4 text-xs text-slate-500">Status will be Pending until a coordinator creates a quote.</p>
</div>
