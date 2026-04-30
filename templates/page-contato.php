<?php
/**
 * Template Name: Contato
 */
get_header(); ?>

<main id="main-content">
    
    <!-- Hero Modular -->
    <?php
    get_template_part('template-parts/section-hero', null, array(
        'badge'        => 'Fale Conosco',
        'title'        => 'Vamos construir o futuro da gestão pública',
        'description'  => 'Agende um diagnóstico, proponha uma parceria académica ou tire dúvidas com a nossa equipa de especialistas.',
        'show_metrics' => false
    ));
    ?>

    <section class="py-24 bg-gray-50 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-5 gap-12 lg:gap-16">
                
                <!-- Informações de Contato Institucional -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="bg-white p-8 rounded-2xl border border-gray-200 shadow-sm fade-in-up">
                        <h2 class="text-2xl font-heading font-bold text-primary mb-6">Informações de Contato</h2>
                        
                        <ul class="space-y-6">
                            <li class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <span class="text-xl" aria-hidden="true">📍</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-neutral mb-1">Endereço Institucional</h3>
                                    <p class="text-sm text-neutral/80 leading-relaxed">
                                        <?php echo wp_kses_post(get_theme_mod('contact_address', 'Instituto Metrópole Digital<br>UFRN - Natal/RN')); ?>
                                    </p>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-accent-orange/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <span class="text-xl" aria-hidden="true">✉️</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-neutral mb-1">E-mail</h3>
                                    <a href="mailto:<?php echo antispambot(get_theme_mod('contact_email', 'contato@biro.imd.ufrn.br')); ?>" class="text-sm text-primary hover:text-primary/80 transition-colors">
                                        <?php echo antispambot(get_theme_mod('contact_email', 'contato@biro.imd.ufrn.br')); ?>
                                    </a>
                                </div>
                            </li>

                            <li class="flex items-start gap-4">
                                <div class="w-12 h-12 bg-accent-cyan/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                    <span class="text-xl" aria-hidden="true">📞</span>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-neutral mb-1">Telefone</h3>
                                    <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', get_theme_mod('contact_phone', '+558499999999'))); ?>" class="text-sm text-primary hover:text-primary/80 transition-colors">
                                        <?php echo esc_html(get_theme_mod('contact_phone', '(84) 9999-9999')); ?>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>

                    <!-- Redes Sociais -->
                    <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-2xl border border-blue-100 fade-in-up delay-100">
                        <h3 class="font-heading font-bold text-primary mb-4">Acompanhe o Birô</h3>
                        <div class="flex gap-3">
                            <?php 
                            $redes = array('linkedin', 'twitter', 'instagram');
                            foreach($redes as $rede) : 
                                $url = get_theme_mod("social_$rede", '#');
                                if($url !== '#') :
                            ?>
                                <a href="<?php echo esc_url($url); ?>" class="w-12 h-12 bg-white border border-blue-200 rounded-xl flex items-center justify-center hover:bg-primary hover:text-white hover:border-primary transition-all text-primary shadow-sm" aria-label="<?php echo ucfirst($rede); ?>" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-<?php echo esc_attr($rede); ?>"></i>
                                </a>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                </div>

                <!-- Formulário de Contato -->
                <div class="lg:col-span-3">
                    <div class="bg-white p-8 lg:p-12 rounded-2xl border border-gray-200 shadow-xl fade-in-up delay-200">
                        <h2 class="text-3xl font-heading font-bold text-primary mb-2">Envie uma mensagem</h2>
                        <p class="text-neutral mb-8">Preencha o formulário abaixo e a nossa equipa retornará o contato com a maior brevidade possível.</p>
                        
                        <!-- Integração com plugin de formulário (ex: Contact Form 7 ou formulário nativo HTML) -->
                        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST" class="space-y-6" id="biro-contact-form">
                            <input type="hidden" name="action" value="submit_biro_contact">
                            <?php wp_nonce_field('biro_contact_nonce', 'biro_nonce_field'); ?>

                            <div class="grid md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="nome" class="block text-sm font-semibold text-neutral">Nome completo <span class="text-accent-orange">*</span></label>
                                    <input type="text" id="nome" name="nome" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm outline-none">
                                </div>
                                <div class="space-y-2">
                                    <label for="email" class="block text-sm font-semibold text-neutral">E-mail institucional <span class="text-accent-orange">*</span></label>
                                    <input type="email" id="email" name="email" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm outline-none">
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label for="instituicao" class="block text-sm font-semibold text-neutral">Município / Instituição / Empresa</label>
                                <input type="text" id="instituicao" name="instituicao" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm outline-none">
                            </div>

                            <div class="space-y-2">
                                <label for="assunto" class="block text-sm font-semibold text-neutral">Motivo do contato <span class="text-accent-orange">*</span></label>
                                <div class="relative">
                                    <select id="assunto" name="assunto" required class="w-full px-4 py-3 pr-10 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm outline-none appearance-none bg-white">
                                        <option value="" disabled selected>Selecione uma opção...</option>
                                        <option value="diagnostico">Agendar diagnóstico gratuito</option>
                                        <option value="parceria">Propor parceria institucional</option>
                                        <option value="pesquisa">Colaboração académica/pesquisa</option>
                                        <option value="evento">Solicitar ou organizar evento</option>
                                        <option value="carreiras">Oportunidades e carreiras</option>
                                        <option value="outro">Outros assuntos</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-neutral">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label for="mensagem" class="block text-sm font-semibold text-neutral">Mensagem <span class="text-accent-orange">*</span></label>
                                <textarea id="mensagem" name="mensagem" rows="5" required class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-primary focus:ring-2 focus:ring-primary/20 transition-all text-sm outline-none resize-y"></textarea>
                            </div>

                            <button type="submit" class="w-full py-4 bg-primary text-white font-heading font-bold text-lg rounded-lg hover:bg-primary/90 transition-all hover:shadow-lg focus:ring-4 focus:ring-primary/30">
                                Enviar Mensagem
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

</main>

<!-- Lógica de Interceção de Âncora (Hash) -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const hash = window.location.hash.substring(1); // Remove o caractere '#'
    const assuntoSelect = document.getElementById('assunto');
    
    if (hash && assuntoSelect) {
        // Mapeamento de âncoras válidas definidas no ecossistema
        const validHashes = ['diagnostico', 'parceria', 'pesquisa', 'evento', 'carreiras'];
        
        if (validHashes.includes(hash)) {
            // Itera sobre as opções para garantir correspondência exata
            Array.from(assuntoSelect.options).forEach(option => {
                if (option.value === hash) {
                    option.selected = true;
                }
            });
            
            // Foco suave no formulário após preenchimento automático
            setTimeout(() => {
                assuntoSelect.focus({preventScroll: true});
                document.getElementById('biro-contact-form').scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
            }, 300);
        }
    }
});
</script>

<?php get_footer(); ?>