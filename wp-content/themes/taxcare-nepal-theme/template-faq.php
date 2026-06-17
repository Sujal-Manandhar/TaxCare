<?php
/**
 * Template Name: FAQ Page
 * Enhanced FAQ page with professional design and comprehensive Q&A
 */

get_header();
?>

<main id="primary" class="site-main flex-1">
    
    <!-- Page Header - Enhanced & Responsive -->
    <section class="relative bg-gradient-to-b from-primary/10 via-primary/5 to-background py-16 md:py-24 lg:py-32 overflow-hidden border-b border-border/30">
        <!-- Decorative background elements -->
        <div class="absolute -top-40 -left-40 h-96 w-96 rounded-full bg-primary/10 blur-3xl pointer-events-none"></div>
        <div class="absolute top-1/2 right-0 h-80 w-80 rounded-full bg-secondary/5 blur-3xl pointer-events-none -translate-y-1/2"></div>
        <div class="absolute -bottom-20 left-1/3 h-64 w-64 rounded-full bg-accent/5 blur-3xl pointer-events-none"></div>
        
        <div class="container-custom relative z-10">
            <div class="max-w-3xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-2 text-xs md:text-sm font-semibold text-primary mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="shrink-0">
                        <circle cx="12" cy="12" r="10"></circle>
                    </svg>
                    Questions & Answers
                </div>
                
                <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-foreground mb-6 tracking-tight leading-tight">
                    Frequently Asked <span class="text-primary">Questions</span>
                </h1>
                
                <p class="text-lg md:text-xl lg:text-2xl text-muted-foreground max-w-2xl mx-auto leading-relaxed">
                    Find quick answers to common questions about our tax, accounting, and compliance services. Can't find what you need? Our team is here to help.
                </p>
            </div>
        </div>
    </section>

    <?php 
    // Enhanced FAQ Section
    get_template_part('template-parts/section-faq-enhanced');
    ?>

    <!-- Additional Resources Section -->
    <section class="section-padding bg-muted/30">
        <div class="container-custom">
            <div class="max-w-3xl mx-auto text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-foreground mb-4">Still Need Help?</h2>
                <p class="text-lg text-muted-foreground">Explore our detailed guides, blog posts, and resources to deepen your understanding of Nepal's tax landscape.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                <a href="/services" class="group rounded-xl border border-border/50 bg-card p-6 hover:shadow-md hover:border-primary/30 transition-all duration-300">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary group-hover:bg-primary group-hover:text-primary-foreground transition-all mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                    </div>
                    <h3 class="font-bold text-foreground mb-2 group-hover:text-primary transition-colors">Our Services</h3>
                    <p class="text-sm text-muted-foreground">Explore our comprehensive range of tax and compliance services.</p>
                </a>

                <a href="/resources" class="group rounded-xl border border-border/50 bg-card p-6 hover:shadow-md hover:border-primary/30 transition-all duration-300">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-secondary/10 text-secondary group-hover:bg-secondary group-hover:text-secondary-foreground transition-all mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg>
                    </div>
                    <h3 class="font-bold text-foreground mb-2 group-hover:text-secondary transition-colors">Blog & Resources</h3>
                    <p class="text-sm text-muted-foreground">Read our expert guides and stay updated on tax regulations.</p>
                </a>

                <a href="/contact" class="group rounded-xl border border-border/50 bg-card p-6 hover:shadow-md hover:border-primary/30 transition-all duration-300">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-accent/10 text-accent group-hover:bg-accent group-hover:text-accent-foreground transition-all mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                    </div>
                    <h3 class="font-bold text-foreground mb-2 group-hover:text-accent transition-colors">Contact Us</h3>
                    <p class="text-sm text-muted-foreground">Speak directly with our tax experts for personalized guidance.</p>
                </a>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
