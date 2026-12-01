<?php
$page_schema = '
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@graph": [
        {
            "@type": "MedicalClinic",
      "image": "https://tranquilmindsmentalhealth.com/assets/clinic.png",
            "name": "Tranquil Minds Mental Health - Adolescent Depression (Ages 15-21) Care for St. Michael & Albertville, MN",
            "url": "https://tranquilmindsmentalhealth.com/adolescent-mental-health-tms-st-michael-mn.php",
            "telephone": "+16124298280",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "154 East Broadway Street, Suite 2",
                "addressLocality": "Monticello",
                "addressRegion": "MN",
                "postalCode": "55362",
                "addressCountry": "US"
            },
            "geo": {
                "@type": "GeoCoordinates",
                "latitude": 45.3058,
                "longitude": -93.7964
            },
            "openingHoursSpecification": [
                {
                    "@type": "OpeningHoursSpecification",
                    "dayOfWeek": [
                        "Monday",
                        "Tuesday",
                        "Wednesday",
                        "Thursday",
                        "Friday"
                    ],
                    "opens": "09:00",
                    "closes": "18:00"
                }
            ],
            "areaServed": {
                "@type": "City",
                "name": "St. Michael & Albertville"
            }
        },
        {
            "@type": "MedicalCondition",
            "name": "Adolescent Depression (Ages 15-21)",
            "possibleTreatment": [
                {
                    "@type": "MedicalTherapy",
                    "name": "NeuroStar Transcranial Magnetic Stimulation (TMS)"
                }
            ]
        },
        {
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "https://tranquilmindsmentalhealth.com/"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Locations",
                    "item": "https://tranquilmindsmentalhealth.com/locations.php"
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "name": "St. Michael & Albertville, MN",
                    "item": "https://tranquilmindsmentalhealth.com/adolescent-mental-health-tms-st-michael-mn.php"
                }
            ]
        },
        {
            "@type": "FAQPage",
            "mainEntity": [
                {
                    "@type": "Question",
                    "name": "How long does it take to travel from St. Michael & Albertville to Tranquil Minds in Monticello?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "The drive from St. Michael & Albertville takes approximately 10 Mins (10 Miles) via I-94 Westbound directly into downtown Monticello. Our clinic at 154 East Broadway Street offers dedicated, free patient parking right outside."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Why do patients in St. Michael & Albertville choose Tranquil Minds over large hospital systems?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Unlike congested hospital networks with 3 to 6-month waitlists and impersonal care, Tranquil Minds provides a private boutique setting where your care is directly supervised by board-certified Psychiatric Nurse Practitioner Roxanne DoBrava, PMHNP-BC. Read our About page."
                    }
                },
                {
                    "@type": "Question",
                    "name": "What conditions does NeuroStar TMS treat for St. Michael & Albertville residents?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "NeuroStar TMS is FDA-cleared for Major Depressive Disorder, Treatment-Resistant Depression, OCD, and Adolescent Depression (ages 15+). Learn more about our clinical treatments on our NeuroStar TMS page."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Can I drive myself to and from daily appointments in Monticello?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Yes. NeuroStar TMS requires no anesthesia, sedation, or downtime. Sessions last just 19 minutes, and you are 100% alert and ready to drive home or return to work immediately. Read more in What Is TMS Therapy."
                    }
                },
                {
                    "@type": "Question",
                    "name": "Which insurance plans are in-network for St. Michael & Albertville patients?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "Tranquil Minds is in-network with Blue Cross Blue Shield of Minnesota, HealthPartners, Medica, UnitedHealthcare, Medicare, Optum, Cigna, and Aetna. View our full Insurance Guide."
                    }
                },
                {
                    "@type": "Question",
                    "name": "How does TMS compare to prescription medications?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "While psychiatric medications circulate throughout your entire body and often trigger weight gain, fatigue, or sexual side effects, TMS delivers targeted magnetic stimulation directly to mood-regulating brain circuits without systemic side effects. Explore our TRD solutions."
                    }
                },
                {
                    "@type": "Question",
                    "name": "How do I schedule an initial psychiatric evaluation?",
                    "acceptedAnswer": {
                        "@type": "Answer",
                        "text": "You can request a complimentary 15-minute consultation via our Contact page or call us at 612-429-8280. Our team will verify your insurance coverage promptly."
                    }
                }
            ]
        }
    ]
}
</script>
';
$page_title       = "Adolescent TMS Therapy STMA | Teen Mental Health St. Michael MN";
$page_description = "FDA-cleared adolescent TMS therapy for teens (ages 15+) in St. Michael & Albertville, MN. Drug-free depression care without medication side effects in Monticello.";
$hero_title       = 'Teen TMS Therapy for STMA:<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white/50">Safe, Drug-Free Care for Adolescents.</span>';
$hero_subtitle    = 'FDA-cleared for ages 15+. Protect your STMA high schooler from antidepressant black-box warnings with proven, non-invasive NeuroStar® magnetic therapy.';
$hero_badge       = 'FDA-Cleared for Teens (15+)';
$hero_cta1_text   = 'View Commute Route';
$hero_cta1_link   = '#route';
$hero_cta2_text   = 'Book Consultation';
$hero_cta2_link   = '#contact';
$default_condition = 'Adolescent Mental Health';
?>
<?php include 'header.php'; ?>
<?php include 'hero-service.php'; ?>

    <!-- Breadcrumb -->
    <div class="bg-[#FAFAFF] border-b border-primary/5 py-3">
        <div class="container mx-auto px-6 text-xs text-gray-500 flex items-center gap-2">
            <a href="index.php" class="hover:text-primary transition-colors">Home</a>
            <span>/</span>
            <a href="locations.php" class="hover:text-primary transition-colors">Locations</a>
            <span>/</span>
            <span class="text-primary font-semibold">St. Michael & Albertville, MN</span>
        </div>
    </div>

    <!-- ===== AEO AT-A-GLANCE SNAPSHOT ===== -->
    <section class="bg-[#FAFAFF] pt-8 pb-2">
        <div class="container mx-auto px-6">
            <div class="bg-white border border-primary/10 rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div class="max-w-3xl">
                        <span class="inline-block text-xs font-bold uppercase tracking-widest text-accent mb-2">At a Glance · Adolescent NeuroStar® TMS (Ages 15+) · St. Michael, MN</span>
                        <p class="text-gray-700 text-sm md:text-base leading-relaxed">
                            <strong>Serving St. Michael, MN from 154 E Broadway St, Suite 2, Monticello, MN 55362:</strong> FDA-cleared as a first-line adjunct treatment for adolescents aged 15–21 with Major Depressive Disorder, delivered in brief 19-minute non-drug outpatient sessions so teens stay in school without systemic medication side effects.
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-3 flex-shrink-0">
                        <a href="#contact" class="px-5 py-3 rounded-full bg-primary text-white text-sm font-bold hover:bg-accent transition-all shadow-sm">Book Free 15-Min Consult</a>
                        <a href="depression-assessment.php" class="px-5 py-3 rounded-full border border-primary/20 text-primary text-sm font-bold hover:bg-cream transition-all">Free PHQ-9 Self-Test</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== COMMUNITY SPOTLIGHT ===== -->
    <section class="py-16 bg-[#FAFAFF] relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="grid lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 fade-in-section">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="h-px w-12 bg-primary/40"></span>
                        <span class="text-primary/60 font-bold tracking-widest uppercase text-xs">Wright County Mental Wellness</span>
                    </div>
                    <h2 class="text-3xl md:text-5xl text-primary font-heading mb-6 leading-tight">
                        Adolescent Depression (Ages 15-21) Care for St. Michael & Albertville, MN
                    </h2>
                    <p class="text-gray-600 text-lg leading-relaxed mb-6 font-light">
                        Residents of St. Michael & Albertville and surrounding Wright County communities deserve rapid access to cutting-edge psychiatric care without months-long waits at crowded regional medical centers or stressful metro commutes.
                    </p>
                    <p class="text-gray-600 text-base leading-relaxed mb-8">
                        At Tranquil Minds in Monticello, located just <strong>10 Mins (10 Miles)</strong> away, board-certified Psychiatric-Mental Health Nurse Practitioner <strong>Roxanne DoBrava, PMHNP-BC</strong> provides personalized psychiatric evaluations and <strong><a href="neurostar-tms.php" class="text-accent hover:underline">FDA-cleared NeuroStar® TMS therapy</a></strong>. Our non-invasive, drug-free magnetic protocols physically reawaken dormant mood circuits with zero systemic medication side effects.
                    </p>

                    <div class="grid sm:grid-cols-2 gap-4 mb-8">
                        <div class="bg-white p-5 rounded-2xl border border-primary/10 shadow-sm">
                            <div class="text-accent font-bold text-lg mb-1 font-heading">Fast Commute</div>
                            <p class="text-gray-500 text-xs">Only 10 Mins (10 Miles) via I-94 Westbound.</p>
                        </div>
                        <div class="bg-white p-5 rounded-2xl border border-primary/10 shadow-sm">
                            <div class="text-primary font-bold text-lg mb-1 font-heading">Zero Downtime</div>
                            <p class="text-gray-500 text-xs">19-minute sessions; drive yourself home or to work immediately.</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-4">
                        <a href="contact.php" class="px-8 py-4 bg-accent text-white rounded-full font-bold shadow-md hover:bg-accent-light transition-all inline-block">Schedule St. Michael & Albertville Consultation</a>
                        <a href="what-is-tms-therapy.php" class="px-8 py-4 bg-white text-primary border border-primary/20 rounded-full font-bold hover:bg-primary/5 transition-all inline-block">How TMS Works &rarr;</a>
                    </div>
                </div>

                <div class="lg:col-span-5 fade-in-section">
                    <!-- Commute Info Card -->
                    <div id="route" class="bg-white rounded-3xl p-8 border border-primary/10 shadow-xl">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 bg-accent/15 text-accent text-xs font-bold rounded-full uppercase">I-94 Westbound</span>
                            <span class="text-xs text-gray-400 font-semibold">10 Miles · 10 Mins</span>
                        </div>
                        <h3 class="text-2xl font-bold text-primary font-heading mb-3">Easy Driving Route from St. Michael & Albertville</h3>
                        <p class="text-gray-500 text-sm mb-6">Enjoy a straightforward commute directly into downtown Monticello:</p>

                        <div class="space-y-4 text-sm text-gray-700 mb-6">
                            <div class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-accent text-white flex items-center justify-center text-xs font-bold flex-shrink-0">1</span>
                                <div>Merge onto I-94 W from STMA High School / Central St. Michael.</div>
                            </div>                            <div class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-accent text-white flex items-center justify-center text-xs font-bold flex-shrink-0">2</span>
                                <div>Drive 10 minutes west to Monticello Exit 193/194.</div>
                            </div>                            <div class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-accent text-white flex items-center justify-center text-xs font-bold flex-shrink-0">3</span>
                                <div>Door-side parking right outside 154 East Broadway Street, Suite 2.</div>
                            </div>
                        </div>

                        <div class="bg-[#FAFAFF] p-4 rounded-xl border border-primary/5 text-xs text-gray-500 mb-4">
                            <strong>Accepted Insurances:</strong> In-network with Blue Cross Blue Shield MN, HealthPartners, Medica, UnitedHealthcare, and Medicare. See our <a href="insurance-covered-tms-therapy.php" class="text-accent hover:underline">Insurance Guide</a>.
                        </div>

                        <a href="https://maps.google.com/?q=154+East+Broadway+Street+Suite+2,+Monticello,+MN+55362" target="_blank" rel="noopener" class="text-accent font-bold text-xs hover:underline flex items-center gap-1">Open Directions in Google Maps &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CLINICAL COMPARISON & SURROUNDING HUBS ===== -->
    <section class="py-16 bg-white relative">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="text-center mb-12 fade-in-section">
                <span class="text-primary/60 font-bold tracking-widest uppercase text-xs mb-2 block">Specialized Clinical Programs</span>
                <h2 class="text-3xl md:text-4xl text-primary font-heading mb-4">Advanced Solutions for St. Michael & Albertville Patients</h2>
                <p class="text-gray-600 text-base">Explore evidence-based mental health programs tailored to your personal journey:</p>
            </div>

            <div class="grid md:grid-cols-2 gap-6 fade-in-section mb-10">
                <div class="bg-[#FAFAFF] p-8 rounded-3xl border border-primary/10">
                    <h3 class="text-xl font-bold text-primary font-heading mb-2">Major Depression &amp; TRD</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">Over 83% of patients experience significant symptom reduction after a NeuroStar protocol. Escape the cycle of failed medications.</p>
                    <a href="treatment-resistant-depression.php" class="text-accent font-bold text-xs hover:underline">Learn About TRD Care &rarr;</a>
                </div>
                <div class="bg-[#FAFAFF] p-8 rounded-3xl border border-primary/10">
                    <h3 class="text-xl font-bold text-primary font-heading mb-2">Anxiety &amp; OCD Relief</h3>
                    <p class="text-gray-600 text-sm leading-relaxed mb-4">Non-sedating magnetic therapy soothes hyperactive amygdala and CSTC loops to relieve chronic worry, panic, and compulsions.</p>
                    <a href="anxiety.php" class="text-accent font-bold text-xs hover:underline">Explore Anxiety &amp; OCD Care &rarr;</a>
                </div>
            </div>

            <!-- Surrounding Towns Links -->
            <div class="bg-[#FAFAFF] p-6 rounded-3xl border border-primary/10 text-center">
                <span class="text-xs uppercase tracking-wider text-primary/60 font-bold block mb-2">Nearby Surrounding Communities</span>
                <p class="text-xs text-gray-500 mb-3">Also serving patients across our regional service network:</p>
                <div class="flex flex-wrap justify-center gap-3 text-xs">
                    <a href="tms-therapy-st-michael-albertville-mn.php" class="px-3 py-1.5 bg-white border border-primary/10 rounded-full hover:border-accent hover:text-accent transition-colors">STMA Location Hub</a> <a href="adolescent-mental-health-tms-maple-grove-mn.php" class="px-3 py-1.5 bg-white border border-primary/10 rounded-full hover:border-accent hover:text-accent transition-colors">Maple Grove Teen TMS</a> <a href="creyos.php" class="px-3 py-1.5 bg-white border border-primary/10 rounded-full hover:border-accent hover:text-accent transition-colors">Creyos Cognitive Testing</a> <a href="tms-adolescents.php" class="px-3 py-1.5 bg-white border border-primary/10 rounded-full hover:border-accent hover:text-accent transition-colors">Teen TMS Program</a> 
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FAQ ACCORDION (7 EXPANDABLE ITEMS) ===== -->
    <section class="py-16 bg-[#FAFAFF] relative">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="text-center mb-12 fade-in-section">
                <span class="text-primary/60 font-bold tracking-widest uppercase text-xs mb-2 block">Common Questions</span>
                <h2 class="text-3xl md:text-5xl text-primary font-heading mb-4">Frequently Asked Questions: St. Michael & Albertville, MN</h2>
                <p class="text-gray-500 text-lg">Clear clinical answers for St. Michael & Albertville and Wright County residents considering TMS therapy.</p>
            </div>

            <div class="space-y-4 fade-in-section">

                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">How long does it take to travel from St. Michael &amp; Albertville to Tranquil Minds in Monticello?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            The drive from St. Michael & Albertville takes approximately 10 Mins (10 Miles) via I-94 Westbound directly into downtown Monticello. Our clinic at 154 East Broadway Street offers dedicated, free patient parking right outside.
                        </div>
                    </div>
                </div>
                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">Why do patients in St. Michael &amp; Albertville choose Tranquil Minds over large hospital systems?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            Unlike congested hospital networks with 3 to 6-month waitlists and impersonal care, Tranquil Minds provides a private boutique setting where your care is directly supervised by board-certified Psychiatric Nurse Practitioner Roxanne DoBrava, PMHNP-BC. Read our <a href="about.php" class="text-accent hover:underline">About page</a>.
                        </div>
                    </div>
                </div>
                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">What conditions does NeuroStar TMS treat for St. Michael &amp; Albertville residents?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            NeuroStar TMS is FDA-cleared for Major Depressive Disorder, Treatment-Resistant Depression, OCD, and Adolescent Depression (ages 15+). Learn more about our clinical treatments on our <a href="neurostar-tms.php" class="text-accent hover:underline">NeuroStar TMS page</a>.
                        </div>
                    </div>
                </div>
                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">Can I drive myself to and from daily appointments in Monticello?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            Yes. NeuroStar TMS requires no anesthesia, sedation, or downtime. Sessions last just 19 minutes, and you are 100% alert and ready to drive home or return to work immediately. Read more in <a href="what-is-tms-therapy.php" class="text-accent hover:underline">What Is TMS Therapy</a>.
                        </div>
                    </div>
                </div>
                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">Which insurance plans are in-network for St. Michael &amp; Albertville patients?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            Tranquil Minds is in-network with Blue Cross Blue Shield of Minnesota, HealthPartners, Medica, UnitedHealthcare, Medicare, Optum, Cigna, and Aetna. View our full <a href="insurance-covered-tms-therapy.php" class="text-accent hover:underline">Insurance Guide</a>.
                        </div>
                    </div>
                </div>
                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">How does TMS compare to prescription medications?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            While psychiatric medications circulate throughout your entire body and often trigger weight gain, fatigue, or sexual side effects, TMS delivers targeted magnetic stimulation directly to mood-regulating brain circuits without systemic side effects. Explore our <a href="treatment-resistant-depression.php" class="text-accent hover:underline">TRD solutions</a>.
                        </div>
                    </div>
                </div>
                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">How do I schedule an initial psychiatric evaluation?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            You can request a complimentary 15-minute consultation via our <a href="contact.php" class="text-accent hover:underline">Contact page</a> or call us at <a href="tel:+16124298280" class="text-accent font-semibold hover:underline">612-429-8280</a>. Our team will verify your insurance coverage promptly.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- ===== RELATED GUIDES & INTERNAL LINKS ===== -->
    <section class="py-12 bg-white border-t border-primary/10">
        <div class="container mx-auto px-6 max-w-5xl">
            <div class="bg-cream rounded-3xl p-8 border border-primary/10">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-widest text-accent">Next Steps for St. Michael, MN Patients</span>
                        <h3 class="text-2xl text-primary mt-1" style="font-family: 'Bauhaus Soft', cursive;">Explore Clinical Programs, Coverage &amp; Guides</h3>
                    </div>
                    <a href="#contact" class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-primary text-white text-sm font-bold hover:bg-accent transition-all flex-shrink-0">Verify Benefits Free &rarr;</a>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <a href="neurostar-tms.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">NeuroStar® TMS Therapy</a>
                    <a href="what-is-tms-therapy.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">What Is TMS Therapy?</a>
                    <a href="adolescent-mental-health.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">Adolescent Mental Health Care</a>
                    <a href="tms-adolescents.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">TMS for Adolescents (15+)</a>
                    <a href="insurance-covered-tms-therapy.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">Insurance Coverage Guide</a>
                    <a href="depression-assessment.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">2-Min Depression Screening</a>
                    <a href="blog/how-does-neurostar-tms-work.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">How NeuroStar TMS Works</a>
                    <a href="blog/tms-cost-insurance.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">TMS Cost &amp; Insurance</a>
                    <a href="locations.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">All MN Service Areas</a>
                </div>
            </div>
        </div>
    </section>
<?php include 'footer.php'; ?>