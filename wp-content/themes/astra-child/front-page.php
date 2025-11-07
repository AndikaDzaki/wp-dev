<?php
get_header(); 
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php
       
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
        ?>

        <div class="keunggulan-section" style="padding: 50px 20px; text-align: center; background: #f9f9f9;">
            <h2>Keunggulan Kami</h2>

            <div class="keunggulan-wrapper" style="display: flex; justify-content: space-around; max-width: 1000px; margin: 20px auto 0;">

                <div class="kolom" style="flex-basis: 30%;">
                    <h3><?php the_field('keunggulan_1'); ?></h3>
                </div>

                <div class="kolom" style="flex-basis: 30%;">
                    <h3><?php the_field('keunggulan_2'); ?></h3>
                </div>

                <div class="kolom" style="flex-basis: 30%;">
                    <h3><?php the_field('keunggulan_3'); ?></h3>
                </div>

            </div>
        </div>

    </main>
</div>

<?php
get_footer(); 
?><?php
get_header(); 
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <?php
        
        while ( have_posts() ) :
            the_post();
            the_content();
        endwhile;
        ?>

        <div class="keunggulan-section" style="padding: 50px 20px; text-align: center; background: #f9f9f9;">
            <h2>Keunggulan Kami</h2>

            <div class="keunggulan-wrapper" style="display: flex; justify-content: space-around; max-width: 1000px; margin: 20px auto 0;">

                <div class="kolom" style="flex-basis: 30%;">
                    <h3><?php the_field('keunggulan_1'); ?></h3>
                </div>

                <div class="kolom" style="flex-basis: 30%;">
                    <h3><?php the_field('keunggulan_2'); ?></h3>
                </div>

                <div class="kolom" style="flex-basis: 30%;">
                    <h3><?php the_field('keunggulan_3'); ?></h3>
                </div>

            </div>
        </div>

    </main>
</div>

<?php
get_footer();
?>