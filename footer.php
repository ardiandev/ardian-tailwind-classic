<?php
/**
 * Footer
 *
 * @package ardian-tailwind-classic
 */
?>

<footer class="border-t border-slate-900 mt-20">
  <div class="max-w-5xl mx-auto px-6 py-10 text-sm text-slate-500 flex flex-col md:flex-row justify-between items-center gap-4">

    <!-- Left -->
    <p>
      © <?php echo date('Y'); ?> Ardian Tailwind Classic
    </p>

    <!-- Links -->
    <div class="flex items-center gap-6">

      <a href="<?php echo home_url('/docs'); ?>" class="hover:text-lime-400 transition">
        Documentation
      </a>

      <a href="https://wordpress.org" target="_blank" class="hover:text-lime-400 transition">
        WordPress
      </a>

      <a href="https://tailwindcss.com" target="_blank" class="hover:text-lime-400 transition">
        Tailwind
      </a>

    </div>

  </div>

  <?php wp_footer(); ?>
</footer>

</body>
</html>
