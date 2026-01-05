<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Admin</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">Manage Services and Packages</h1>
  <p class="mt-2 text-sm text-slate-600">Add new services, then attach packages with pricing.</p>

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
</div>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
  <div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
    <h2 class="text-lg font-semibold text-slate-900">Add Service</h2>
    <form class="mt-4 grid gap-4" method="post" action="<?php echo e(app_url('admin/services')); ?>">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="action" value="add_service">
      <div>
        <label class="text-sm font-semibold text-slate-700">Name</label>
        <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="text" name="name" required>
      </div>
      <div>
        <label class="text-sm font-semibold text-slate-700">Description</label>
        <textarea class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" name="description" rows="2"></textarea>
      </div>
      <button class="btn inline-flex items-center justify-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" type="submit">Add Service</button>
    </form>
  </div>

  <div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
    <h2 class="text-lg font-semibold text-slate-900">Add Package</h2>
    <form class="mt-4 grid gap-4" method="post" action="<?php echo e(app_url('admin/services')); ?>">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="action" value="add_package">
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
        <label class="text-sm font-semibold text-slate-700">Package Name</label>
        <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="text" name="package_name" required>
      </div>
      <div>
        <label class="text-sm font-semibold text-slate-700">Price</label>
        <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="number" step="0.01" name="price" required>
      </div>
      <button class="btn inline-flex items-center justify-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" type="submit">Add Package</button>
    </form>
  </div>
</div>

<div class="js-card mt-6 rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <h2 class="text-lg font-semibold text-slate-900">Existing Services</h2>
  <ul class="mt-3 grid gap-2 text-sm text-slate-700">
    <?php foreach ($services as $s): ?>
      <li class="rounded-xl border border-slate-200/70 bg-white/80 px-4 py-2"><?php echo e($s['name']); ?> <span class="text-xs text-slate-500">(#<?php echo (int)$s['id']; ?>)</span></li>
    <?php endforeach; ?>
  </ul>
</div>
