<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
    <div>
      <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Service Details</p>
      <h1 class="mt-3 text-3xl font-serif text-slate-900"><?php echo e($service['name']); ?></h1>
      <p class="mt-2 text-sm text-slate-600"><?php echo e($service['description']); ?></p>
    </div>
    <div class="flex flex-wrap gap-2">
      <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('service/index')); ?>">Back</a>
      <?php if (Auth::check()): ?>
        <a class="btn inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" href="<?php echo e(app_url('booking/create')); ?>">Create Booking</a>
      <?php else: ?>
        <a class="btn inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" href="<?php echo e(app_url('auth/login')); ?>">Login to Book</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="mt-6">
    <h2 class="text-lg font-semibold text-slate-900">Packages</h2>
    <?php if (!empty($packages)): ?>
      <div class="mt-3 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
          <thead>
            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
              <th class="py-3 pr-4">Package</th>
              <th class="py-3">Price</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200/70 text-sm">
            <?php foreach ($packages as $p): ?>
              <tr>
                <td class="py-3 pr-4 font-medium text-slate-900"><?php echo e($p['name']); ?></td>
                <td class="py-3 text-slate-700"><?php echo e(number_format((float)$p['price'], 2)); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="mt-3 text-sm text-slate-500">No packages yet.</p>
    <?php endif; ?>
  </div>
</div>
