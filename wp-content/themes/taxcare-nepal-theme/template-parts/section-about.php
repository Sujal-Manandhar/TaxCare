<?php
/**
 * Template part for displaying the About section
 * 
 * CMS Editable via ACF (planned)
 */

$about_title = taxcare_get_field('about_title') ?: 'About TaxCare Nepal';
$about_headline = taxcare_get_field('about_headline') ?: 'Who We Are';
$who_we_are_text = taxcare_get_field('about_desc1') ?: 'Founded by a team of seasoned Chartered Accountants, we bring years of deep expertise in Nepal’s Inland Revenue Department (IRD) regulations, VAT framework, and corporate tax laws. Our team is dedicated to helping you navigate the regulatory landscape with confidence.';

$mission_text = taxcare_get_field('about_mission') ?: 'At TaxCare Nepal, our mission is to simplify the complex world of tax and compliance for individuals and businesses across Nepal. We believe that professional tax guidance should be accessible, transparent, and reliable.';

$core_values = [
    [
        'title' => 'Integrity',
        'desc' => 'We maintain the highest standards of professional ethics in all our dealings.',
        'icon' => 'shield-check',
        'color' => 'text-blue-600',
        'bg' => 'bg-blue-100'
    ],
    [
        'title' => 'Precision',
        'desc' => 'We ensure that every filing and report is accurate and compliant with the latest regulations.',
        'icon' => 'target',
        'color' => 'text-green-600',
        'bg' => 'bg-green-100'
    ],
    [
        'title' => 'Client-First',
        'desc' => 'Your business growth and compliance are our top priorities.',
        'icon' => 'heart-handshake',
        'color' => 'text-primary',
        'bg' => 'bg-primary/10'
    ]
];
?>

<section class="section-padding bg-background relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>

    <div class="container-custom relative z-10">
        <div class="grid items-start gap-10 lg:grid-cols-2">
            <!-- Left Column: Who we are & Mission -->
            <div class="animate-on-scroll visible">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-1.5 text-sm font-medium text-primary">
                    <?php echo esc_html($about_title); ?>
                </div>
                
                <h2 class="mb-6 text-3xl font-bold text-foreground md:text-4xl lg:text-5xl tracking-tight">
                    <?php echo esc_html($about_headline); ?>
                </h2>
                
                <div class="prose prose-lg text-muted-foreground mb-8">
                    <p class="leading-relaxed"><?php echo esc_html($who_we_are_text); ?></p>
                </div>

                <!-- Mission Card (icon inline for consistent padding) -->
                <div class="mt-10 rounded-2xl bg-primary/5 border border-primary/10 p-6 md:p-8 shadow-soft transition-all duration-300 hover:shadow-card-hover">
                    <div class="flex items-start gap-4">
                        <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-primary text-primary-foreground shadow-md flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 text-primary-foreground" aria-hidden="true" focusable="false"><path d="M4.5 16.5c-1.5 1.26-2 5-2 5s3.74-.5 5-2c.71-.84.7-2.13-.09-2.91a2.18 2.18 0 0 0-2.91-.09z"></path><path d="m12 15-3-3a22 22 0 0 1 2-3.95A12.88 12.88 0 0 1 22 2c0 2.72-.78 7.5-6 11a22.35 22.35 0 0 1-4 2z"></path><path d="M9 12H4s.55-3.03 2-4c1.62-1.08 5 0 5 0"></path><path d="M12 15v5s3.03-.55 4-2c1.08-1.62 0-5 0-5"></path></svg>
                        </div>
                        <div>
                            <h3 class="mb-2 text-xl font-bold text-foreground">Our Mission</h3>
                            <p class="text-foreground/80 leading-relaxed font-medium italic text-lg">
                                "<?php echo esc_html($mission_text); ?>"
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Core Values -->
            <div class="animate-on-scroll visible lg:mt-12">
                <h3 class="mb-8 text-2xl font-bold text-foreground">Our Core Values</h3>
                <div class="space-y-6">
                    <?php foreach ($core_values as $index => $value) : ?>
                        <div class="group flex gap-6 rounded-2xl border border-border bg-card p-8 shadow-sm transition-all duration-300 hover:-translate-y-1 hover:shadow-card-hover">
                            <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-xl <?php echo esc_attr($value['bg']); ?> transition-transform duration-300 group-hover:scale-110">
                                <?php if ($value['icon'] === 'shield-check') : ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 <?php echo esc_attr($value['color']); ?>" aria-hidden="true" focusable="false"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2-1 4-2 7-2 2.5 0 4.5 1 6.5 2a1 1 0 0 1 1 1z"></path><path d="m9 12 2 2 4-4"></path></svg>
                                <?php elseif ($value['icon'] === 'target') : ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 <?php echo esc_attr($value['color']); ?>" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg>
                                <?php elseif ($value['icon'] === 'heart-handshake') : ?>
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-6 w-6 <?php echo esc_attr($value['color']); ?>" aria-hidden="true" focusable="false"><path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"></path><path d="M12 5 9.04 7.96a2.17 2.17 0 0 0 0 3.08v0c.82.82 2.13.85 3 .07l2.07-1.9a2.82 2.82 0 0 1 3.79 0l2.96 2.66"></path><path d="m18 15-2-2"></path><path d="m15 18-2-2"></path></svg>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h4 class="mb-2 text-lg font-bold text-foreground"><?php echo esc_html($value['title']); ?></h4>
                                <p class="text-muted-foreground leading-relaxed">
                                    <?php echo esc_html($value['desc']); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
