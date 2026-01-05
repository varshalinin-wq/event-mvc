<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Services</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">Services and Packages</h1>
  <p class="mt-2 text-sm text-slate-600">Select a service to view packages and book.</p>
</div>

<?php foreach ($services as $s): ?>
  <div class="js-card mt-6 rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
    <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
      <div>
        <h2 class="text-xl font-semibold text-slate-900"><?php echo e($s['name']); ?></h2>
        <p class="mt-1 text-sm text-slate-600"><?php echo e($s['description']); ?></p>
      </div>
      <div class="flex flex-wrap gap-2">
        <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('service/show/' . $s['id'])); ?>">View Details</a>
        <?php if (Auth::check()): ?>
          <a class="btn inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" href="<?php echo e(app_url('booking/create')); ?>">Book Now</a>
        <?php endif; ?>
      </div>
    </div>

    <?php if (!empty($s['packages'])): ?>
      <div class="mt-4 overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200">
          <thead>
            <tr class="text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
              <th class="py-3 pr-4">Package</th>
              <th class="py-3">Price</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-200/70 text-sm">
            <?php foreach ($s['packages'] as $p): ?>
              <tr>
                <td class="py-3 pr-4 font-medium text-slate-900"><?php echo e($p['name']); ?></td>
                <td class="py-3 text-slate-700"><?php echo e(number_format((float)$p['price'], 2)); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <p class="mt-4 text-sm text-slate-500">No packages yet.</p>
    <?php endif; ?>
  </div>
<?php endforeach; ?>
