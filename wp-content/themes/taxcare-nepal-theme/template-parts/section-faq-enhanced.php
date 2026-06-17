<?php
/**
 * Template part for displaying an enhanced FAQ section
 * Responsive design with professional content
 */

$faq_items = [
    [
        'q' => 'What documents do I need for tax filing?',
        'a' => 'You\'ll need income details, expense records, invoices, bank statements, and any VAT/PAN records. Our team will provide a clear checklist based on your specific situation. We accept both physical and digital documents for maximum convenience.'
    ],
    [
        'q' => 'Do you support VAT registration?',
        'a' => 'Yes, we guide you through the entire VAT registration process, from eligibility assessment to IRD submission, and provide ongoing monthly/quarterly compliance support to ensure you never miss a deadline.'
    ],
    [
        'q' => 'Can you manage bookkeeping monthly?',
        'a' => 'Absolutely. We offer comprehensive monthly bookkeeping packages that include transaction recording, bank reconciliation, expense categorization, and detailed financial reporting tailored to your business needs.'
    ],
    [
        'q' => 'What are your service charges?',
        'a' => 'Our pricing is transparent and depends on the complexity of services required. We provide customized quotes after understanding your business. Contact us for a free initial consultation.'
    ],
    [
        'q' => 'How long does company registration take?',
        'a' => 'Typically 7-14 business days depending on the company type and document readiness. We handle all paperwork and follow-ups with the Company Registrar\'s Office (OCR) to expedite the process.'
    ],
    [
        'q' => 'Do you handle audit support?',
        'a' => 'Yes, we provide comprehensive audit preparation and support. Our audit-ready financial statements ensure smooth audits, and we represent your interests throughout the process.'
    ],
    [
        'q' => 'Can NRNs use your services?',
        'a' => 'Yes, we assist Non-Resident Nepalis with tax obligations, property transactions, visa requirements, and business registrations in Nepal. We understand unique NRN tax situations.'
    ],
    [
        'q' => 'What are the tax filing deadlines in Nepal?',
        'a' => 'Income tax returns are typically due within 3 months after fiscal year end (mid-October for FY 2080/81). VAT returns are due monthly by the 25th. We track all deadlines and send timely reminders.'
    ],
    [
        'q' => 'How do I know if I need VAT registration?',
        'a' => 'If your annual turnover exceeds NPR 50 lakhs for goods or NPR 20 lakhs for services, VAT registration becomes mandatory. We assess your situation and handle the registration process.'
    ],
    [
        'q' => 'Can you help with tax planning and savings?',
        'a' => 'Absolutely! We develop personalized tax strategies that maximize legal deductions and exemptions. Our proactive planning can save you thousands of rupees while keeping you fully compliant.'
    ],
    [
        'q' => 'What if I\'ve missed filing deadlines?',
        'a' => 'Don\'t worry! We can help you file late returns with proper explanations to minimize penalties. We\'ll work with the IRD to resolve outstanding compliance issues.'
    ],
    [
        'q' => 'Do you provide digital compliance solutions?',
        'a' => 'Yes, we leverage ConnectIPS for digital tax payments, offer online filing services, and maintain secure digital records for all your documents and filings.'
    ]
];
?>

<section class="section-padding bg-background relative overflow-hidden">
    <!-- Decorative background -->
    <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-1/2 h-96 w-96 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
    
    <div class="container-custom relative z-10">
        <!-- Header Section -->
        <div class="mb-16 text-center max-w-3xl mx-auto">
            <div class="mb-6 inline-flex items-center gap-2 rounded-full bg-primary/10 px-4 py-2 text-xs md:text-sm font-semibold text-primary">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="shrink-0">
                    <circle cx="12" cy="12" r="10"></circle>
                </svg>
                Frequently Asked Questions
            </div>
            
            <h2 class="mb-4 text-3xl md:text-4xl lg:text-5xl font-bold text-foreground tracking-tight">
                Common Questions About Our Services
            </h2>
            
            <p class="text-lg text-muted-foreground leading-relaxed">
                Find answers to common questions about tax filing, compliance, and our professional services in Nepal. Can't find what you're looking for? <a href="#contact" class="text-primary font-semibold hover:underline">Contact our experts</a>.
            </p>
        </div>

        <!-- FAQ Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
            <?php foreach ($faq_items as $index => $item) : ?>
                <div class="group rounded-2xl border border-border/80 bg-card p-6 md:p-8 shadow-sm transition-all duration-300 hover:shadow-md hover:border-primary/30 hover:-translate-y-0.5">
                    <!-- Question -->
                    <div class="flex gap-4 mb-4">
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary font-bold text-sm">
                            <?php echo $index + 1; ?>
                        </div>
                        <h3 class="text-lg font-bold text-foreground leading-snug">
                            <?php echo esc_html($item['q']); ?>
                        </h3>
                    </div>
                    
                    <!-- Answer -->
                    <p class="text-muted-foreground leading-relaxed text-base ml-12">
                        <?php echo esc_html($item['a']); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- CTA Section -->
        <div class="mt-16 pt-16 border-t border-border/50">
            <div class="rounded-2xl bg-gradient-to-r from-primary/10 to-primary/5 border border-primary/20 p-8 md:p-12 text-center">
                <h3 class="text-2xl md:text-3xl font-bold text-foreground mb-4">Still Have Questions?</h3>
                <p class="text-muted-foreground text-lg mb-8 max-w-2xl mx-auto">
                    Our team of experienced tax professionals is ready to answer your specific questions and provide personalized guidance for your unique situation.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/contact" class="inline-flex items-center justify-center gap-2 bg-primary text-primary-foreground px-8 py-3 rounded-lg font-semibold hover:bg-primary/90 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        Get Free Consultation
                    </a>
                    <a href="/services" class="inline-flex items-center justify-center gap-2 bg-transparent border border-primary/30 text-foreground px-8 py-3 rounded-lg font-semibold hover:bg-primary/5 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3"></path><path d="M21 15a2 2 0 0 1 2 2v2a2 2 0 0 1-2 2h-2.5"></path></svg>
                        Learn About Services
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="text-center p-6 rounded-xl border border-border/50 bg-card/50">
                <div class="flex h-14 w-14 items-center justify-center rounded-lg bg-blue-500/10 text-blue-600 mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2z"></path><path d="M12 6v6l4 2.5"></path></svg>
                </div>
                <h4 class="font-bold text-foreground mb-2">Quick Response</h4>
                <p class="text-sm text-muted-foreground">We respond to inquiries within 24 hours</p>
            </div>
            
            <div class="text-center p-6 rounded-xl border border-border/50 bg-card/50">
                <div class="flex h-14 w-14 items-center justify-center rounded-lg bg-green-500/10 text-green-600 mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7.1c-1.71 0-3.1-1.39-3.1-3.1zM8 12h8m4-5h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z"></path></svg>
                </div>
                <h4 class="font-bold text-foreground mb-2">Professional Team</h4>
                <p class="text-sm text-muted-foreground">Certified Chartered Accountants with 15+ years experience</p>
            </div>
            
            <div class="text-center p-6 rounded-xl border border-border/50 bg-card/50">
                <div class="flex h-14 w-14 items-center justify-center rounded-lg bg-purple-500/10 text-purple-600 mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
                </div>
                <h4 class="font-bold text-foreground mb-2">100% Confidential</h4>
                <p class="text-sm text-muted-foreground">Your data security and privacy is our priority</p>
            </div>
        </div>
    </div>
</section>
