<?php
get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" style="padding: 30px; max-width: 800px; margin: 0 auto;">

        <?php while ( have_posts() ) : the_post(); ?>

            <article id="post-<?php the_ID(); ?>">

                <header class="entry-header">
                    <h1 class="entry-title"><?php the_title(); ?></h1>
                </header>

                <div class="project-status" style="font-weight: bold; margin-bottom: 20px; font-size: 1.2em; color: #555;">
                    Status Proyek: <?php echo get_field('status');  ?>
                </div>

                <?php if ( has_post_thumbnail() ) : ?>
                    <div class="post-thumbnail" style="margin-bottom: 20px;">
                        <?php the_post_thumbnail('large'); ?>
                    </div>
                <?php endif; ?>

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

            </article>

        <?php endwhile; ?>

    </main>
</div>

<?php
get_footer(); 
?>