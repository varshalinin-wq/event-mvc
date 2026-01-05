<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Welcome</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">Plan your event with confidence</h1>
  <p class="mt-2 text-sm text-slate-600">Browse services, request a quote, and track bookings in one place.</p>
  <div class="mt-6 flex flex-wrap gap-3">
    <a class="btn inline-flex items-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" href="<?php echo e(app_url('service/index')); ?>">View Services</a>
    <?php if (!Auth::check()): ?>
      <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('auth/register')); ?>">Create Account</a>
    <?php endif; ?>
  </div>
</div>
