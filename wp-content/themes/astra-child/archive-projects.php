<?php
get_header(); 
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" style="padding: 30px;">

        <header class="page-header">
            <h1 class="page-title">Proyek Kami</h1>
        </header>

        <div class="projects-grid" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">

            <?php if ( have_posts() ) : ?>
                <?php while ( have_posts() ) : the_post(); ?>

                    <article id="post-<?php the_ID(); ?>" style="border: 1px solid #eee; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">

                        <?php if ( has_post_thumbnail() ) : ?>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium_large'); // Tampilkan gambar unggulan ?>
                            </a>
                        <?php endif; ?>

                        <div class="entry-content" style="padding: 15px;">
                            <h3 class="entry-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                        </div>

                    </article>

                <?php endwhile; ?>
            <?php else : ?>
                <p>Belum ada proyek untuk ditampilkan.</p>
            <?php endif; ?>

        </div>

    </main>
</div>

<?php
get_footer(); 
?>