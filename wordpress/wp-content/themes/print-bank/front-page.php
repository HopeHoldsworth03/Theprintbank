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

</main>

<?php get_footer(); ?>