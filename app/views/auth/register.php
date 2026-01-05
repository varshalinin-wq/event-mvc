<div class="js-card rounded-2xl border border-slate-200/70 bg-white/80 p-6 shadow-sm backdrop-blur">
  <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Register</p>
  <h1 class="mt-3 text-3xl font-serif text-slate-900">Create your account</h1>
  <p class="mt-2 text-sm text-slate-600">New accounts are created with the User role.</p>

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

  <form class="mt-6 grid gap-4" method="post" action="<?php echo e(app_url('auth/register')); ?>">
    <?php echo csrf_field(); ?>
    <div>
      <label class="text-sm font-semibold text-slate-700">Name</label>
      <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="text" name="name" required>
    </div>

    <div>
      <label class="text-sm font-semibold text-slate-700">Email</label>
      <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="email" name="email" required>
    </div>

    <div>
      <label class="text-sm font-semibold text-slate-700">Password</label>
      <input class="mt-2 w-full rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-teal-500 focus:outline-none focus:ring-2 focus:ring-teal-100" type="password" name="password" required>
    </div>

    <div class="flex flex-wrap gap-3">
      <button class="btn inline-flex items-center rounded-full bg-slate-900 px-5 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" type="submit">Create Account</button>
      <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('auth/login')); ?>">Go to Login</a>
    </div>
  </form>
</div>
