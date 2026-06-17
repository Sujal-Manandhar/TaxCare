<?php
/**
 * Template Name: About Page
 */

get_header();
?>

<main id="primary" class="site-main flex-1">
    
    <!-- Page Header -->
    <section class="relative bg-primary/5 py-16 md:py-24 overflow-hidden border-b border-border/50">
        <!-- Decorative background -->
        <div class="absolute -top-24 -left-24 h-96 w-96 rounded-full bg-primary/10 blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 right-0 h-64 w-64 rounded-full bg-green-500/10 blur-3xl pointer-events-none -translate-y-1/2"></div>
        
        <div class="container-custom relative z-10 text-center">
            <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-sm font-medium text-primary mb-4">
                Learn About Our Journey
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-foreground mb-6 tracking-tight">
                About <span class="text-primary">TaxCare Nepal</span>
            </h1>
            <p class="text-lg md:text-xl text-muted-foreground max-w-2xl mx-auto leading-relaxed">
                Discover the dedicated team and core values behind Nepal's most trusted partner in tax, accounting, and corporate compliance.
            </p>
        </div>
    </section>

    <?php 
    //About Section
    get_template_part('template-parts/section-about'); 

    // Why Choose Us
    get_template_part('template-parts/section-why'); 

    // Process
    get_template_part('template-parts/section-process'); 

    // Testimonials
    get_template_part('template-parts/section-testimonials'); 

    // CTA Banner
    get_template_part('template-parts/section-cta'); 
    ?>
</main>

<?php
get_footer();
