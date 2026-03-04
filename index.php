<?php get_header(); ?>

<div class="container mx-auto px-6 py-12">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article class="mb-8 p-6 bg-white shadow rounded">
      <h2 class="text-2xl font-bold mb-2">
        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
      </h2>
      <div class="text-gray-600"><?php the_excerpt(); ?></div>
    </article>
  <?php endwhile; else: ?>
    <p class="text-center text-gray-500">No posts found.</p>
  <?php endif; ?>
</div>

<?php get_footer(); ?>