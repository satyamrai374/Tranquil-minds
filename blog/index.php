<?php
$base_path        = '../';
$page_title       = "Blog & Resources Monticello MN | Psychiatrist Near Me";
$page_description = "Insights, guides, and resources from a trusted psychiatrist in Monticello, MN — on depression, anxiety, TMS therapy, cognitive testing, and living well.";
$hero_title       = 'Insights &amp;<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white/50">Resources.</span>';
$hero_subtitle    = 'Clear, compassionate guides to help you understand your mental health and the care that can help. Explore our resources below — with more articles on the way.';
$hero_badge       = 'The Tranquil Minds Blog';
$hero_cta1_text   = 'Book a Free Consultation';
$hero_cta1_link   = '#contact';
$hero_cta2_text   = 'Browse Resources';
$hero_cta2_link   = '#articles';

$page_schema = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Blog",
      "name": "Tranquil Minds Mental Health Blog & Clinical Resources",
      "url": "https://tranquilmindsmentalhealth.com/blog/",
      "publisher": {"@id": "https://tranquilmindsmentalhealth.com/#clinic"}
    },
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://tranquilmindsmentalhealth.com/"},
        {"@type": "ListItem", "position": 2, "name": "Blog & Clinical Guides", "item": "https://tranquilmindsmentalhealth.com/blog/"}
      ]
    }
  ]
}
</script>
';
?>
<?php include __DIR__ . '/../header.php'; ?>
<?php include __DIR__ . '/../hero-service.php'; ?>

    <!-- ===== ARTICLES / RESOURCES ===== -->
    <section id="articles" class="py-16 bg-[#FAFAFF] relative overflow-hidden">
        <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-accent/10 rounded-full blur-[140px] translate-x-1/3 -translate-y-1/4 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-primary/8 rounded-full blur-[120px] -translate-x-1/3 translate-y-1/3 pointer-events-none"></div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-12 fade-in-section">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <span class="h-px w-12 bg-primary/40"></span>
                    <span class="text-primary/60 font-bold tracking-widest uppercase text-xs">Learn &amp; Explore</span>
                    <span class="h-px w-12 bg-primary/40"></span>
                </div>
                <h2 class="text-4xl md:text-5xl text-primary mb-5 leading-tight" style="font-family: 'Bauhaus Soft', cursive;">
                    Guides to Feeling Better
                </h2>
                <p class="text-gray-500 text-lg">
                    Understanding your options is the first step. These guides break down conditions, treatments, and tools in plain language.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php
                $posts = [
                    ['t' => 'Psychiatric Nurse Practitioner vs. Psychiatrist: Who Should You See?', 'cat' => 'Patient Guide', 'read' => '5 min read', 'date' => 'Dec 22, 2026', 'excerpt' => 'How training, prescribing and day-to-day care compare, what Minnesota law allows, and how to choose the right person for your needs.', 'link' => 'psychiatric-nurse-practitioner-vs-psychiatrist', 'img' => '../assets/new-imags/ambience-1.webp'],
                    ['t' => 'TMS Therapy for Treatment-Resistant Depression: Success Rates &amp; What to Expect', 'cat' => 'TMS Therapy', 'read' => '8 min read', 'date' => 'Nov 26, 2026', 'excerpt' => 'Explore NeuroStar TMS therapy for treatment-resistant depression: 83% clinical response, 62% remission rates, 19-minute sessions, and MN insurance coverage.', 'link' => 'tms-therapy-for-treatment-resistant-depression', 'img' => '../assets/blog/tms-therapy-for-treatment-resistant-depression.png'],
                    ['t' => 'TMS Therapy for Teenagers: FDA-Cleared Depression Treatment for Ages 15+', 'cat' => 'Adolescent Care', 'read' => '8 min read', 'date' => 'Nov 24, 2026', 'excerpt' => 'What Minnesota parents need to know about FDA-cleared NeuroStar TMS for teens ages 15–21—non-drug relief without school disruption or sedation.', 'link' => 'tms-therapy-for-teenagers-adolescent-depression', 'img' => '../assets/blog/tms-therapy-for-teenagers-adolescent-depression.png'],
                    ['t' => 'Creyos Cognitive Testing for ADHD: How Objective Brain Testing Clarifies Diagnosis', 'cat' => 'ADHD Care', 'read' => '7 min read', 'date' => 'Nov 20, 2026', 'excerpt' => 'How Creyos digital assessments measure attention, working memory, and impulse control to clarify adult and teen ADHD vs. anxiety or burnout.', 'link' => 'creyos-cognitive-testing-for-adhd-diagnosis', 'img' => '../assets/blog/creyos-cognitive-testing-for-adhd-diagnosis.png'],
                    ['t' => 'Can Bipolar Disorder Be Managed Without Medication?', 'cat' => 'Bipolar Disorder', 'read' => '9 min read', 'date' => 'Nov 17, 2026', 'excerpt' => 'An honest, evidence-based guide to managing bipolar disorder: what therapy and lifestyle changes can do, why medication is usually the foundation, and how to make changes safely.', 'link' => 'can-bipolar-disorder-be-managed-without-medication', 'img' => '../assets/blog/can-bipolar-disorder-be-managed-without-medication.png'],
                    ['t' => 'TMS Therapy vs. Antidepressants: Comparing Effectiveness, Side Effects &amp; Remission', 'cat' => 'TMS Therapy', 'read' => '8 min read', 'date' => 'Nov 12, 2026', 'excerpt' => 'Side-by-side comparison of NeuroStar TMS vs. oral antidepressants after multiple medication trials, covering remission odds, side effects, and insurance.', 'link' => 'tms-therapy-vs-antidepressants-comparison', 'img' => '../assets/blog/tms-therapy-vs-antidepressants-comparison.png'],
                    ['t' => 'Is Psychotherapy Covered by Insurance? What Patients Should Know', 'cat' => 'Psychotherapy', 'read' => '9 min read', 'date' => 'Nov 9, 2026', 'excerpt' => 'A patient-friendly guide to how private insurance, Medicare, and Medicaid cover psychotherapy, typical copays, session limits, and how to verify your therapy benefits in Minnesota.', 'link' => 'is-psychotherapy-covered-by-insurance', 'img' => '../assets/blog/is-psychotherapy-covered-by-insurance.png'],
                    ['t' => 'What to Expect at Your First Psychiatry Appointment: A Calm, Step-by-Step Guide', 'cat' => 'Patient Guide', 'read' => '7 min read', 'date' => 'Nov 6, 2026', 'excerpt' => 'Everything you need to know before your first psychiatric evaluation in Monticello, MN or via Minnesota Telehealth—what to bring, questions asked, and 5–7 day scheduling.', 'link' => 'how-to-prepare-for-first-psychiatry-appointment', 'img' => '../assets/blog/how-to-prepare-for-first-psychiatry-appointment.png'],
                    ['t' => 'Postpartum Depression Treatment Options: Therapy, Medication &amp; Non-Drug TMS Care', 'cat' => 'Perinatal Care', 'read' => '8 min read', 'date' => 'Nov 3, 2026', 'excerpt' => 'Compassionate pathways to maternal recovery including Telehealth therapy, careful medication review, and breastfeeding-compatible NeuroStar TMS.', 'link' => 'postpartum-depression-treatment-options-tms', 'img' => '../assets/blog/postpartum-depression-treatment-options-tms.png'],
                    ['t' => 'How Does NeuroStar TMS Work? Benefits &amp; Treatment Explained', 'cat' => 'TMS Therapy', 'read' => '9 min read', 'date' => 'Oct 19, 2026', 'excerpt' => 'A clinical guide to how NeuroStar® TMS uses targeted magnetic pulses to stimulate underactive brain pathways to relieve depression without medication, systemic side effects, or downtime.', 'link' => 'how-does-neurostar-tms-work', 'img' => '../assets/blog/how-does-neurostar-tms-work.png'],
                    ['t' => 'Is OCD a Disability? Legal Rights, ADA &amp; Benefits Guide', 'cat' => 'OCD Care', 'read' => '8 min read', 'date' => 'Oct 13, 2026', 'excerpt' => 'A clinical and legal guide on obsessive-compulsive disorder as a recognized disability, ADA workplace protections, Social Security benefits, and care in Monticello, MN.', 'link' => 'is-ocd-a-disability', 'img' => '../assets/blog/is-ocd-a-disability.png'],
                    ['t' => 'Is NeuroStar® TMS Therapy Safe? What to Know', 'cat' => 'TMS Therapy', 'read' => '9 min read', 'date' => 'Sep 25, 2026', 'excerpt' => 'An evidence-based clinical guide to NeuroStar TMS safety, FDA clearances, non-systemic benefits, side effects vs antidepressants, and patient care in Monticello, MN.', 'link' => 'is-neurostar-tms-therapy-safe', 'img' => '../assets/blog/is-neurostar-tms-therapy-safe.png'],
                    ['t' => 'Does Medicaid Cover Psychotherapy? Complete Benefits &amp; Cost Guide', 'cat' => 'Psychotherapy', 'read' => '7 min read', 'date' => 'Sep 11, 2026', 'excerpt' => 'A comprehensive guide on Medicaid coverage for psychotherapy, covered therapy modalities, cost-sharing, session limits, and Minnesota Medical Assistance rules.', 'link' => 'does-medicaid-cover-psychotherapy', 'img' => '../assets/blog/does-medicaid-cover-psychotherapy.png'],
                    ['t' => 'How to Get More Patients for Your Mental Health Practice (10 Proven Strategies)', 'cat' => 'Practice Growth', 'read' => '9 min read', 'date' => 'Aug 19, 2026', 'excerpt' => 'Discover 10 proven strategies to get more patients for your mental health practice.', 'link' => 'how-to-get-more-patients', 'img' => '../assets/blog/mental_health_patients.png'],
                    ['t' => 'TMS Clinic SEO: Why Organic Search is Your Most Valuable Patient Channel', 'cat' => 'Practice Growth', 'read' => '8 min read', 'date' => 'Aug 7, 2026', 'excerpt' => 'Learn why SEO and organic search are the most valuable patient acquisition channels for your TMS clinic.', 'link' => 'tms-clinic-seo', 'img' => '../assets/blog/tms_clinic_seo.png'],
                    ['t' => 'What Are Common Side Effects of TMS Therapy?', 'cat' => 'TMS Therapy', 'read' => '8 min read', 'date' => 'Aug 17, 2026', 'excerpt' => 'An in-depth look at the most common and mild side effects of TMS therapy and what you should expect.', 'link' => 'tms-therapy-side-effects', 'img' => '../assets/blog/tms-side-effects.png'],
                    ['t' => 'Is TMS Therapy Covered by Medicare?', 'cat' => 'TMS Therapy', 'read' => '7 min read', 'date' => 'Aug 6, 2026', 'excerpt' => 'A comprehensive guide on Medicare coverage for TMS therapy, eligibility requirements, and the approval process.', 'link' => 'is-tms-therapy-covered-by-medicare', 'img' => '../assets/blog/medicare-tms.png'],
                    ['t' => 'How Much Does TMS Cost With Insurance?', 'cat' => 'TMS Therapy', 'read' => '5 min read', 'excerpt' => 'A Complete Guide to NeuroStar TMS Coverage and out-of-pocket costs.', 'link' => 'tms-cost-insurance', 'img' => '../assets/blog/tms-cost.png'],
                    ['t' => 'How Does TMS Therapy Work for Depression?', 'cat' => 'TMS Therapy', 'read' => '5 min read', 'excerpt' => 'A Complete Guide to NeuroStar TMS and how it stimulates the brain to improve depression.', 'link' => 'how-tms-works', 'img' => '../assets/blog/tms-works.png'],
                ];
                foreach ($posts as $p): ?>
                <a href="<?php echo $p['link']; ?>" class="group bg-white border border-primary/8 rounded-[1.5rem] overflow-hidden shadow-sm hover:shadow-xl hover:border-accent/30 hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                    <div class="h-52 w-full overflow-hidden relative">
                        <img src="<?php echo $p['img']; ?>" loading="lazy" alt="<?php echo strip_tags($p['t']); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 rounded-full bg-white/90 backdrop-blur-sm text-primary text-[10px] font-bold uppercase tracking-widest"><?php echo $p['cat']; ?></span>
                        </div>
                    </div>
                    <div class="p-6 flex flex-col flex-grow">
                        <div class="text-gray-400 text-[11px] font-semibold uppercase tracking-widest mb-2"><?php echo isset($p['date']) ? $p['date'] . ' &middot; ' : ''; ?><?php echo $p['read']; ?></div>
                        <h3 class="text-xl font-bold text-primary mb-2 leading-snug group-hover:text-accent transition-colors" style="font-family: 'Bauhaus Soft', cursive;"><?php echo $p['t']; ?></h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-5 flex-grow"><?php echo $p['excerpt']; ?></p>
                        <span class="inline-flex items-center gap-1.5 text-accent font-bold text-sm group-hover:gap-3 transition-all">
                            Read the guide
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </span>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>

            <!-- More coming soon -->
            <div class="text-center mt-12 fade-in-section">
                <div class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white border border-primary/10 text-primary/70 text-sm font-semibold shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                    More articles &amp; guides coming soon
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TOPICS ===== -->
    <section class="py-16 bg-white relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center max-w-2xl mx-auto mb-10 fade-in-section">
                <div class="flex items-center justify-center gap-3 mb-6">
                    <span class="h-px w-12 bg-primary/40"></span>
                    <span class="text-primary/60 font-bold tracking-widest uppercase text-xs">Browse by Topic</span>
                    <span class="h-px w-12 bg-primary/40"></span>
                </div>
                <h2 class="text-4xl md:text-5xl text-primary mb-5 leading-tight" style="font-family: 'Bauhaus Soft', cursive;">
                    Explore More
                </h2>
            </div>
            <div class="flex flex-wrap justify-center gap-3 fade-in-section">
                <?php
                $topics = [
                    ['t' => 'Conditions We Treat', 'link' => '../conditions'],
                    ['t' => 'Neurostar® TMS', 'link' => '../neurostar-tms'],
                    ['t' => 'What Is TMS?', 'link' => '../what-is-tms-therapy'],
                    ['t' => 'Medication Management', 'link' => '../medication-management'],
                    ['t' => 'Psychotherapy', 'link' => '../psychotherapy'],
                    ['t' => 'Cognitive Testing', 'link' => '../creyos'],
                    ['t' => '2-Min PHQ-9 Self-Test', 'link' => '../depression-assessment'],
                    ['t' => 'Insurance & Coverage', 'link' => '../insurance'],
                    ['t' => '68+ Areas Served', 'link' => '../locations'],
                    ['t' => 'FAQ', 'link' => '../faq'],
                ];
                foreach ($topics as $t): ?>
                <a href="<?php echo $t['link']; ?>" class="px-5 py-2.5 rounded-full bg-[#FAFAFF] border border-primary/10 text-primary text-sm font-bold hover:bg-primary hover:text-white hover:border-primary transition-all duration-300"><?php echo $t['t']; ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="py-16 bg-[#FAFAFF] relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="max-w-7xl mx-auto bg-primary rounded-[2.5rem] overflow-hidden shadow-2xl relative fade-in-section">
                <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-accent rounded-full blur-[120px] opacity-25 translate-x-1/3 -translate-y-1/3 pointer-events-none"></div>
                <div class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-accent-light rounded-full blur-[110px] opacity-20 -translate-x-1/3 translate-y-1/3 pointer-events-none"></div>
                <div class="relative z-10 px-8 md:px-14 py-10 flex flex-col lg:flex-row items-center justify-between gap-8 text-center lg:text-left">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 border border-white/20 text-white/80 text-[11px] font-bold uppercase tracking-widest mb-4">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                            Have a Question?
                        </div>
                        <h2 class="text-3xl md:text-4xl text-white mb-2 leading-tight" style="font-family: 'Bauhaus Soft', cursive;">
                            Let's Talk About Your Care
                        </h2>
                        <p class="text-white/70 text-base md:text-lg">
                            Reading up is a great start. When you're ready, a free 15-minute consultation is the next step.
                        </p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4 flex-shrink-0">
                        <a href="#contact" class="px-7 py-3.5 bg-accent text-white rounded-full font-bold hover:bg-accent-light hover:-translate-y-0.5 hover:shadow-[0_0_40px_rgba(140,120,190,0.5)] transition-all duration-300 text-center whitespace-nowrap">Book Free Consultation</a>
                        <a href="tel:+16124298280" class="px-7 py-3.5 bg-white/10 border border-white/25 text-white rounded-full font-bold hover:bg-white/20 transition-all duration-300 flex items-center justify-center gap-2 whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            612-429-8280
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>html { scroll-padding-top: 6rem; }</style>

<?php include __DIR__ . '/../footer.php'; ?>
