<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Error</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">404 Not Found</h1>
  <p class="mt-2 text-sm text-slate-600"><?php echo e($errorMessage ?? 'The page you requested could not be found.'); ?></p>
  <div class="mt-6">
    <a class="btn inline-flex items-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" href="<?php echo e(app_url('service/index')); ?>">Go Home</a>
  </div>
</div>
