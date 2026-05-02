<?php
/**
 * Header
 *
 * @package ardian-tailwind-classic
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>

<body <?php body_class('bg-black text-slate-200 antialiased'); ?>>

<header class="sticky top-0 z-50 border-b border-slate-900 bg-black/80 backdrop-blur">
  <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">

    <!-- Logo -->
    <a href="<?php echo esc_url( home_url('/') ); ?>" class="text-sm font-semibold text-lime-400 tracking-wide">
      Ardian<span class="text-white">/</span>Tailwind
    </a>

    <!-- Navigation -->
    <nav class="hidden md:flex items-center gap-6 text-sm">

      <a href="<?php echo home_url('/docs'); ?>" class="text-slate-400 hover:text-lime-400 transition">
        Docs
      </a>

      <a href="<?php echo home_url('/'); ?>" class="text-slate-400 hover:text-lime-400 transition">
        Home
      </a>

      <a href="<?php echo admin_url(); ?>" class="text-slate-400 hover:text-lime-400 transition">
        Dashboard
      </a>

    </nav>

  </div>
</header>
