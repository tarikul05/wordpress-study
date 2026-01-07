<?php
/**
 * Template Name: One Page Layout
 * The template for displaying the one-page homepage
 *
 * @package Tarikul_Theme
 * @since 1.0.0
 */

get_header(); ?>

<!-- Hero Section -->
<section id="home" class="hero-section">
    <div class="hero-content">
        <h1 class="hero-title">Hi, I'm Tarikul</h1>
        <p class="hero-subtitle">Full Stack Developer | WordPress Expert | Problem Solver</p>
        <a href="#about" class="hero-cta">Learn More About Me</a>
    </div>
</section>

<!-- About Section -->
<section id="about" class="about-section">
    <div class="about-container">
        <div class="about-image">
            <?php if ( has_post_thumbnail() ) : ?>
                <?php the_post_thumbnail( 'large' ); ?>
            <?php else : ?>
                <img src="https://via.placeholder.com/600x600" alt="Profile Picture">
            <?php endif; ?>
        </div>
        <div class="about-content">
            <h2>About Me</h2>
            <?php
            // Display page content if available
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    the_content();
                endwhile;
            else :
            ?>
                <p>I'm a passionate full-stack developer with expertise in WordPress, PHP, JavaScript, and modern web technologies. I love creating beautiful, functional websites that solve real-world problems.</p>
                <p>With years of experience in web development, I specialize in custom WordPress plugins, theme development, and building scalable web applications.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Skills Section -->
<section id="skills" class="skills-section">
    <div class="skills-container">
        <h2 class="section-title">My Skills</h2>
        <?php
        // Display Skills using the TRK Skills API block
        echo do_shortcode('[trk_skills_display]');
        
        // Or render the block programmatically
        echo trk_render_skills_block( array(
            'displayStyle'   => 'grid',
            'showLevel'      => true,
            'showPercentage' => true,
            'category'       => 'all'
        ) );
        ?>
    </div>
</section>

<!-- Portfolio Section -->
<section id="portfolio" class="portfolio-section">
    <div class="portfolio-container">
        <h2 class="section-title">My Work</h2>
        <div class="portfolio-grid">
            <?php
            // Query portfolio items (can use custom post type or category)
            $portfolio_args = array(
                'post_type'      => 'post',
                'posts_per_page' => 6,
                'category_name'  => 'portfolio', // Or use a custom post type
            );
            $portfolio_query = new WP_Query( $portfolio_args );

            if ( $portfolio_query->have_posts() ) :
                while ( $portfolio_query->have_posts() ) :
                    $portfolio_query->the_post();
                    ?>
                    <article class="portfolio-item">
                        <a href="<?php the_permalink(); ?>">
                            <?php if ( has_post_thumbnail() ) : ?>
                                <?php the_post_thumbnail( 'medium_large' ); ?>
                            <?php else : ?>
                                <img src="https://via.placeholder.com/400x300" alt="<?php the_title(); ?>">
                            <?php endif; ?>
                            <div class="portfolio-overlay">
                                <h3><?php the_title(); ?></h3>
                            </div>
                        </a>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <!-- Sample Portfolio Items -->
                <div class="portfolio-item">
                    <img src="https://via.placeholder.com/400x300" alt="Project 1">
                </div>
                <div class="portfolio-item">
                    <img src="https://via.placeholder.com/400x300" alt="Project 2">
                </div>
                <div class="portfolio-item">
                    <img src="https://via.placeholder.com/400x300" alt="Project 3">
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="contact-section">
    <div class="contact-container">
        <h2>Let's Work Together</h2>
        <p>Interested in collaborating or have a project in mind? Let's connect!</p>
        <div class="contact-links">
            <a href="mailto:your.email@example.com" class="contact-link">
                <span>📧</span>
                <span>Email Me</span>
            </a>
            <a href="https://github.com/yourusername" target="_blank" class="contact-link">
                <span>💻</span>
                <span>GitHub</span>
            </a>
            <a href="https://linkedin.com/in/yourusername" target="_blank" class="contact-link">
                <span>💼</span>
                <span>LinkedIn</span>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
