<?php
/*
Template Name: Dashboard Klien
*/
get_header(); 
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" style="padding: 30px; max-width: 900px; margin: 0 auto;">

        <?php
        
        if ( is_user_logged_in() && current_user_can('subscriber') ) :
            
           
            $current_user_id = get_current_user_id(); 
        ?>
            
            <h1 class="page-title">Proyek Anda</h1>
            <p>Halo, <?php echo wp_get_current_user()->display_name; ?>. Berikut adalah daftar proyek Anda:</p>

            <?php
            
            $args = array(
                'post_type' => 'projects',      
                'posts_per_page' => -1,         
                'meta_query' => array(         
                    array(
                        'key'     => 'klien', 
                        'value'   => $current_user_id, 
                        'compare' => '=',
                    ),
                ),
            );
            $projects_query = new WP_Query( $args );

            // 4. Jalankan Loop
            if ( $projects_query->have_posts() ) :
                echo '<ul style="list-style: disc; padding-left: 20px;">';
                while ( $projects_query->have_posts() ) : $projects_query->the_post();
                    
                    // Ambil status dari ACF
                    $status = get_field('status');
                    
                    echo '<li style="margin-bottom: 10px;">';
                    echo '<strong>' . get_the_title() . '</strong>';
                    echo ' - Status: ' . esc_html($status);
                    echo '</li>';

                endwhile;
                echo '</ul>';
                wp_reset_postdata(); // Wajib setelah custom loop
            else :
                echo '<p>Anda belum memiliki proyek yang sedang berjalan.</p>';
            endif;

        else :
           
            echo '<h2>Akses Ditolak</h2>';
            echo '<p>Halaman ini khusus untuk klien yang sudah terdaftar. Silakan login terlebih dahulu.</p>';
        endif;
        ?>

    </main>
</div>

<?php
get_footer(); // Memanggil footer
?>