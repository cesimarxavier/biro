<footer class="bg-gray-900 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-12 mb-12">
                
                <div class="lg:col-span-1">
                    <div class="logo-biro text-white text-2xl mb-4 flex items-center gap-2">
                        <?php 
                        if (has_custom_logo()) {
                            the_custom_logo();
                        } else {
                            echo esc_html(get_bloginfo('name'));
                        } 
                        ?>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed mb-4">
                        <?php echo esc_html(get_theme_mod('footer_description', 'Catalisador de inovação pública baseada em evidências.')); ?>
                    </p>
                    <div class="flex gap-4">
                        <?php 
                        $redes = array('linkedin', 'twitter', 'instagram');
                        foreach($redes as $rede) : 
                            $url = get_theme_mod("social_$rede", '#');
                            if($url !== '#') :
                        ?>
                            <a href="<?php echo esc_url($url); ?>" class="w-10 h-10 bg-gray-800 rounded-lg flex items-center justify-center hover:bg-primary transition-colors" aria-label="<?php echo ucfirst($rede); ?>" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-<?php echo esc_attr($rede); ?>" aria-hidden="true"></i>
                            </a>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>

                <div>
                    <h3 class="font-heading font-bold text-white mb-4" id="nav-footer-1">Navegação</h3>
                    <?php
                    wp_nav_menu(array(
                        'theme_location'  => 'footer-menu-1',
                        'container'       => false,
                        'menu_class'      => 'space-y-3 text-sm',
                        'fallback_cb'     => '__return_false',
                        'add_li_class'    => 'hover:text-white transition-colors',
                        'aria_labelledby' => 'nav-footer-1'
                    ));
                    ?>
                </div>

                <div>
                    <h3 class="font-heading font-bold text-white mb-4" id="nav-footer-2">Recursos</h3>
                    <?php
                    wp_nav_menu(array(
                        'theme_location'  => 'footer-menu-2',
                        'container'       => false,
                        'menu_class'      => 'space-y-3 text-sm',
                        'fallback_cb'     => '__return_false',
                        'add_li_class'    => 'hover:text-white transition-colors',
                        'aria_labelledby' => 'nav-footer-2'
                    ));
                    ?>
                </div>

                <div>
                    <h3 class="font-heading font-bold text-white mb-4">Contato</h3>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start gap-2">
                            <span class="w-5 h-5 text-accent-orange flex-shrink-0 mt-0.5" aria-hidden="true">📍</span>
                            <span><?php echo wp_kses_post(get_theme_mod('contact_address', 'Instituto Metrópole Digital<br>UFRN - Natal/RN')); ?></span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-5 h-5 text-accent-orange flex-shrink-0" aria-hidden="true">✉️</span>
                            <a href="mailto:<?php echo antispambot(get_theme_mod('contact_email', 'contato@biro.imd.ufrn.br')); ?>" class="hover:text-white transition-colors">
                                <?php echo antispambot(get_theme_mod('contact_email', 'contato@biro.imd.ufrn.br')); ?>
                            </a>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="w-5 h-5 text-accent-orange flex-shrink-0" aria-hidden="true">📞</span>
                            <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', get_theme_mod('contact_phone', '+558499999999'))); ?>" class="hover:text-white transition-colors">
                                <?php echo esc_html(get_theme_mod('contact_phone', '(84) 9999-9999')); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center gap-4 text-sm">
                <p class="text-gray-500">
                    &copy; <?php echo date('Y'); ?> <?php echo esc_html(get_bloginfo('name')); ?>. Todos os direitos reservados.
                </p>
                <div class="flex gap-6">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'footer-bottom',
                        'container'      => false,
                        'menu_class'     => 'flex gap-6',
                        'fallback_cb'    => '__return_false',
                        'add_li_class'   => 'hover:text-white transition-colors'
                    ));
                    ?>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobile-menu-button');
            const mobileMenu = document.getElementById('mobile-menu');

            if (mobileMenuBtn && mobileMenu) {
                mobileMenuBtn.addEventListener('click', function() {
                    const isExpanded = this.getAttribute('aria-expanded') === 'true';
                    this.setAttribute('aria-expanded', !isExpanded);
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
    <?php wp_footer(); ?>
</body>
</html>