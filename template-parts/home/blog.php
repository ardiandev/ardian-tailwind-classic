<section id="blog" class="bg-slate-950 py-24 px-6 border-b border-slate-900">
  <div class="max-w-7xl mx-auto">
    <div class="mb-16">
      <h2 class="text-lime-400 font-mono text-sm uppercase tracking-[0.4em] mb-4">// LOG_FILES</h2>
      <h3 class="text-5xl font-black text-white uppercase tracking-tighter">Latest Thinking</h3>
    </div>

    <div class="divide-y divide-slate-800">
      <?php
      // Setup query arguments to fetch the 3 latest posts
      $args = array(
          'post_type'      => 'post',
          'posts_per_page' => 3,
          'post_status'    => 'publish',
      );

      $blog_query = new WP_Query( $args );

      // Check if we have posts
      if ( $blog_query->have_posts() ) :
          while ( $blog_query->have_posts() ) : $blog_query->the_post();

              // Get the first category assigned to the post
              $categories = get_the_category();
              $category_name = ! empty( $categories ) ? esc_html( $categories[0]->name ) : 'General';
              ?>

              <a href="<?php the_permalink(); ?>" class="group block py-10 transition-all">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                  <div class="flex items-center gap-8">
                    <span class="text-slate-600 font-mono text-sm"><?php echo get_the_date( 'Y.m.d' ); ?></span>
                    <h4 class="text-2xl md:text-3xl font-bold text-white group-hover:text-lime-400 transition-colors">
                      <?php the_title(); ?>
                    </h4>
                  </div>
                  <div class="flex items-center gap-2 text-slate-500 font-mono text-xs uppercase tracking-widest">
                    <span><?php echo $category_name; ?></span>
                    <span class="text-lime-400">→</span>
                  </div>
                </div>
              </a>

          <?php
          endwhile;
          // Important: Reset post data to prevent conflicts with other loops on the page
          wp_reset_postdata();
      else :
          ?>
          <p class="text-slate-500 font-mono py-10">// NO_DATA_FOUND</p>
      <?php endif; ?>
    </div>
  </div>
</section>
