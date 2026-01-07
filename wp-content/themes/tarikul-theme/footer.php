    </main><!-- #primary -->

    <footer id="colophon" class="site-footer">
        <div class="footer-container">
            <?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
                <div class="footer-widgets">
                    <?php dynamic_sidebar( 'footer-1' ); ?>
                </div>
            <?php endif; ?>

            <div class="footer-info">
                <div class="site-info">
                    <p>&copy; <?php echo date( 'Y' ); ?> 
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php bloginfo( 'name' ); ?>
                        </a>
                    </p>
                    <p>
                        <?php
                        printf(
                            esc_html__( 'Powered by %s', 'tarikul-theme' ),
                            '<a href="https://wordpress.org/">WordPress</a>'
                        );
                        ?>
                    </p>
                </div>

                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer',
                        'menu_id'        => 'footer-menu',
                        'menu_class'     => 'footer-navigation',
                        'fallback_cb'    => false,
                        'depth'          => 1,
                    )
                );
                ?>
            </div>
        </div>

        <a href="#page" id="back-to-top" class="back-to-top" aria-label="Back to top">
            <span>↑</span>
        </a>
    </footer><!-- #colophon -->

</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
