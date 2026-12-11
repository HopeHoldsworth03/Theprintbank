<?php get_header(); ?>

<main>
    <section class="hero">

        <nav class="hero-nav">
            <a href="/">Home</a>
            <a href="#contact">Contact Us</a>
        </nav> 

        <img class="hero-logo"
             src="<?php echo esc_url(get_template_directory_uri() . '/assets/Print Bank Logo.svg'); ?>"
             alt="The Print Bank">

    </section>

    <section class="about">

        <h2><?php echo esc_html(get_field('about_heading')); ?></h2>

        <div class="about-text">
            <?php echo wp_kses_post(get_field('about_text')); ?>
        </div>

    </section>
    
    <section class="services">
        <p>
            Business Cards // Flyers // Posters // Postcards // Gift Tags // Stickers // 
            Letterheads // Notebooks // Planners // Greeting Cards // Banners // Bookmarks // 
            Signs // Compliment Slips // Vouchers // Menus // Roller Banners // Folders // 
            Exhibition Stands
        </p>
    </section>

    <section class="print-gallery">

        <img class="gallery-image-1"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/Image 1.jpg'); ?>"
            alt="Printed packaging with blue typography">

        <img class="gallery-image-2"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/Image 2.jpg'); ?>"
            alt="Green and burgundy printed business cards">

        <img class="gallery-image-3"
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/Image 3.jpg'); ?>"
            alt="Printed floral greeting card">

    </section>
</main>

<footer class="site-footer">
    <p>Designed and Built by <span class="footer-credit">The Design Bank</span></p>
</footer>

<?php get_footer(); ?>