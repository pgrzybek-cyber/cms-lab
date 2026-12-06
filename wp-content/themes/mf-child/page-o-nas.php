<?php
/**
 * Szablon tylko dla strony o slugu "o-nas".
 * Hierarchia: page-o-nas.php (child) -> page.php (rodzic) -> index.php
 */
get_header();
while (have_posts()) :
    the_post();
?>
    <article id="post-<?php the_ID(); ?>" <?php post_class('mf-o-nas'); ?>>
        <header class="entry-header alignwide">
            <h1 class="entry-title"><?php the_title(); ?></h1>
            <?php if (has_excerpt()) : ?>
                <p class="mf-lead"><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php endif; ?>
        </header>
        <div class="entry-content">
            <?php the_content(); ?>
            <section class="mf-company-box">
                <h2><?php esc_html_e('Dane kontaktowe firmy', 'mf-child'); ?></h2>
                <p><?php esc_html_e('Gcompany Serwis Komputerowy — szybka diagnostyka i naprawa sprzętu.', 'mf-child'); ?></p>
            </section>
        </div>
    </article>
<?php
endwhile;
get_footer();
