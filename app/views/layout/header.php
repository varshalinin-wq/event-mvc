<?php
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function csrf_field() { return '<input type="hidden" name="csrf_token" value="' . e(Auth::csrfToken()) . '">'; }
function status_badge_class($status)
{
    $base = 'inline-flex items-center rounded-full border px-3 py-1 text-xs font-semibold';
    $map = [
        'Assigned' => 'border-slate-200 bg-slate-50 text-slate-600',
        'Pending' => 'border-amber-200 bg-amber-50 text-amber-700',
        'Quoted' => 'border-sky-200 bg-sky-50 text-sky-700',
        'Confirmed' => 'border-indigo-200 bg-indigo-50 text-indigo-700',
        'Approved' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'In Progress' => 'border-teal-200 bg-teal-50 text-teal-700',
        'Completed' => 'border-green-200 bg-green-50 text-green-700',
        'Closed' => 'border-slate-200 bg-slate-100 text-slate-700',
        'Cancelled' => 'border-rose-200 bg-rose-50 text-rose-700',
    ];
    return $base . ' ' . ($map[$status] ?? 'border-slate-200 bg-slate-50 text-slate-600');
}
function role_badge_class($role)
{
    $base = 'inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold';
    $map = [
        'Admin' => 'bg-rose-600 text-white',
        'Coordinator' => 'bg-teal-600 text-white',
        'Staff' => 'bg-amber-500 text-white',
        'User' => 'bg-slate-900 text-white',
        'Guest' => 'bg-slate-200 text-slate-700',
    ];
    return $base . ' ' . ($map[$role] ?? 'bg-slate-200 text-slate-700');
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo e(APP_NAME); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Space Grotesk', 'sans-serif'],
            serif: ['Fraunces', 'serif']
          }
        }
      }
    };
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="<?php echo e(asset_url('tailwind.css')); ?>">
</head>
<body class="min-h-screen bg-gradient-to-br from-amber-50 via-stone-50 to-teal-50 font-sans text-slate-900">
  <div class="pointer-events-none fixed inset-0 -z-10">
    <div class="absolute -top-24 -right-24 h-72 w-72 rounded-full bg-teal-200/60 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 h-80 w-80 rounded-full bg-amber-200/60 blur-3xl"></div>
    <div class="absolute inset-0 bg-grid opacity-40"></div>
  </div>

  <header class="sticky top-0 z-20 border-b border-slate-200/70 bg-white/80 backdrop-blur">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
      <a class="flex items-center gap-3 text-slate-900" href="<?php echo e(app_url('service/index')); ?>">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-900 text-sm font-semibold text-white">EV</span>
        <span class="font-serif text-xl font-semibold tracking-tight"><?php echo e(APP_NAME); ?></span>
      </a>

      <nav class="flex flex-wrap items-center gap-2 text-sm font-medium text-slate-600">
        <a class="rounded-full px-3 py-2 transition hover:bg-slate-900 hover:text-white" href="<?php echo e(app_url('service/index')); ?>">Services</a>
        <?php if (Auth::check()): ?>
          <a class="rounded-full px-3 py-2 transition hover:bg-slate-900 hover:text-white" href="<?php echo e(app_url('booking/my')); ?>">My Bookings</a>
          <a class="rounded-full px-3 py-2 transition hover:bg-slate-900 hover:text-white" href="<?php echo e(app_url('booking/create')); ?>">New Booking</a>
        <?php endif; ?>

        <?php if (Auth::role() === 'Coordinator'): ?>
          <a class="rounded-full px-3 py-2 transition hover:bg-slate-900 hover:text-white" href="<?php echo e(app_url('coordinator/requests')); ?>">Coordinator</a>
        <?php endif; ?>

        <?php if (Auth::role() === 'Staff'): ?>
          <a class="rounded-full px-3 py-2 transition hover:bg-slate-900 hover:text-white" href="<?php echo e(app_url('staff/tasks')); ?>">My Tasks</a>
        <?php endif; ?>

        <?php if (Auth::role() === 'Admin'): ?>
          <a class="rounded-full px-3 py-2 transition hover:bg-slate-900 hover:text-white" href="<?php echo e(app_url('admin/bookings')); ?>">Admin Bookings</a>
          <a class="rounded-full px-3 py-2 transition hover:bg-slate-900 hover:text-white" href="<?php echo e(app_url('admin/services')); ?>">Manage Services</a>
        <?php endif; ?>
      </nav>

      <div class="flex flex-wrap items-center gap-3">
        <span class="<?php echo e(role_badge_class(Auth::role())); ?>">Role: <?php echo e(Auth::role()); ?></span>
        <?php if (!Auth::check()): ?>
          <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('auth/login')); ?>">Login</a>
          <a class="btn inline-flex items-center rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800" href="<?php echo e(app_url('auth/register')); ?>">Register</a>
        <?php else: ?>
          <span class="text-sm font-medium text-slate-700"><?php echo e(Auth::user()['name']); ?></span>
          <a class="btn inline-flex items-center rounded-full border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-900 hover:text-slate-900" href="<?php echo e(app_url('auth/logout')); ?>">Logout</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main class="mx-auto w-full max-w-6xl px-4 py-8">
