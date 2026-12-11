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
</main>

<?php get_footer(); ?>