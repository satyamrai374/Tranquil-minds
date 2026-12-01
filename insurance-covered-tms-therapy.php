<?php
$page_schema = '
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "MedicalClinic",
      "image": "https://tranquilmindsmentalhealth.com/assets/clinic.png",
      "name": "Tranquil Minds Mental Health - Insurance Covered TMS Therapy",
      "url": "https://tranquilmindsmentalhealth.com/insurance-covered-tms-therapy.php",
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
          "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday"],
          "opens": "09:00",
          "closes": "18:00"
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
          "name": "Insurance",
          "item": "https://tranquilmindsmentalhealth.com/insurance.php"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Insurance Covered TMS",
          "item": "https://tranquilmindsmentalhealth.com/insurance-covered-tms-therapy.php"
        }
      ]
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Does insurance cover TMS therapy in Minnesota?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Transcranial Magnetic Stimulation (TMS) is covered by almost all major commercial and government health plans in Minnesota including Blue Cross Blue Shield of Minnesota, HealthPartners, Medica, UnitedHealthcare, Medicare, Optum, Cigna, and Aetna for qualifying patients with Major Depressive Disorder."
          }
        },
        {
          "@type": "Question",
          "name": "What are the requirements for insurance coverage of TMS?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Most insurance policies require a diagnosis of Major Depressive Disorder, documented trials of 2 to 4 different antidepressant medications from different classes without sufficient relief, and a prior trial of evidence-based psychotherapy."
          }
        },
        {
          "@type": "Question",
          "name": "Does Medicare cover TMS therapy?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Medicare Part B covers NeuroStar TMS therapy for eligible patients when prescribed by an authorized medical provider for treatment-resistant depression."
          }
        },
        {
          "@type": "Question",
          "name": "What is my expected out-of-pocket cost or copay for TMS?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Your out-of-pocket expenses depend on your specific policy\'s annual deductible, copay, or coinsurance structure. Our billing team conducts a free benefits verification before your first session to provide an exact financial breakdown with zero surprise bills."
          }
        },
        {
          "@type": "Question",
          "name": "How does Tranquil Minds handle prior authorization?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "We handle the entire prior authorization process from start to finish. Our clinical team compiles your psychiatric history, medication trials, and diagnostic documentation and interfaces directly with your insurer."
          }
        },
        {
          "@type": "Question",
          "name": "Can I use HSA or FSA funds to pay for TMS therapy?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. TMS therapy is an FDA-cleared medical procedure, making all associated copays, deductibles, or out-of-pocket fees 100% eligible for Health Savings Accounts (HSA) and Flexible Spending Accounts (FSA)."
          }
        },
        {
          "@type": "Question",
          "name": "What happens if my insurance initially denies coverage?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our team routinely and successfully files formal peer-to-peer appeals and provides supplemental psychiatric documentation to overturn initial automated denials, advocating vigorously on your behalf."
          }
        }
      ]
    }
  ]
}
</script>
';
$page_title       = "Insurance Covered TMS Therapy MN | Medicare & Private Insurance";
$page_description = "Learn how insurance covers NeuroStar® TMS therapy in Minnesota. We work with BCBS MN, HealthPartners, Medica, UnitedHealthcare, and Medicare with full pre-authorization support.";
$hero_title       = 'Insurance-Covered TMS Therapy:<br><span class="text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white/50">Clear, Accessible Care.</span>';
$hero_subtitle    = 'Worried about the cost of TMS therapy? In Minnesota, over 90% of major insurers and Medicare cover NeuroStar® TMS. Let us verify your benefits for free.';
$hero_badge       = 'Zero-Surprise Cost Advocacy';
$hero_cta1_text   = 'Verify Your Benefits';
$hero_cta1_link   = '#contact';
$hero_cta2_text   = 'Coverage Guidelines';
$hero_cta2_link   = '#requirements';
$default_condition = 'Depression';
?>
<?php include 'header.php'; ?>
<?php include 'hero-service.php'; ?>

    <!-- Breadcrumb -->
    <div class="bg-[#FAFAFF] border-b border-primary/5 py-3">
        <div class="container mx-auto px-6 text-xs text-gray-500 flex items-center gap-2">
            <a href="index.php" class="hover:text-primary transition-colors">Home</a>
            <span>/</span>
            <a href="insurance.php" class="hover:text-primary transition-colors">Insurance</a>
            <span>/</span>
            <span class="text-primary font-semibold">Insurance Covered TMS Therapy</span>
        </div>
    </div>

    <!-- ===== AEO AT-A-GLANCE SNAPSHOT ===== -->
    <section class="bg-[#FAFAFF] pt-8 pb-2">
        <div class="container mx-auto px-6">
            <div class="bg-white border border-primary/10 rounded-3xl p-6 md:p-8 shadow-sm">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                    <div class="max-w-3xl">
                        <span class="inline-block text-xs font-bold uppercase tracking-widest text-accent mb-2">At a Glance · Certified NeuroStar® TMS &amp; Psychiatric Care · Monticello &amp; Central Minnesota</span>
                        <p class="text-gray-700 text-sm md:text-base leading-relaxed">
                            <strong>Serving Monticello &amp; Central Minnesota from 154 E Broadway St, Suite 2, Monticello, MN 55362:</strong> FDA-cleared, non-invasive 19-minute outpatient NeuroStar® TMS sessions with zero downtime (83% clinical response rate, 62% remission rate for adult depression), in-network with most major Minnesota health plans and scheduled within days—not months.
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

    <!-- ===== INSURANCE PARTNERS GRID ===== -->
    <section class="py-16 bg-[#FAFAFF] relative overflow-hidden">
        <div class="container mx-auto px-6 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-12 fade-in-section">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <span class="h-px w-12 bg-primary/40"></span>
                    <span class="text-primary/60 font-bold tracking-widest uppercase text-xs">Major In-Network Plans</span>
                    <span class="h-px w-12 bg-primary/40"></span>
                </div>
                <h2 class="text-3xl md:text-5xl text-primary font-heading mb-4">
                    Insurers That Cover TMS Therapy in Minnesota
                </h2>
                <p class="text-gray-600 text-lg">
                    Transcranial Magnetic Stimulation is recognized by the FDA and mainstream medical associations as a standard of care for <a href="depression.php" class="text-accent font-semibold hover:underline">Major Depression</a> and <a href="ocd.php" class="text-accent font-semibold hover:underline">OCD</a>. We coordinate directly with all major Minnesota carriers:
                </p>
            </div>

            <!-- Carrier Card Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6 fade-in-section">
                <?php
                $insurers = [
                    ['name' => 'Blue Cross Blue Shield MN', 'desc' => 'Comprehensive TMS coverage with prior authorization'],
                    ['name' => 'Medicare Part B', 'desc' => 'Covers 80% with supplemental coverage for remaining 20%'],
                    ['name' => 'HealthPartners', 'desc' => 'Broad coverage for treatment-resistant depression'],
                    ['name' => 'Medica', 'desc' => 'In-network policy guidelines for commercial & exchange plans'],
                    ['name' => 'UnitedHealthcare', 'desc' => 'Optum behavioral health clinical policy guidelines'],
                    ['name' => 'Cigna / Evernorth', 'desc' => 'Coverage for severe depression & OCD protocols'],
                    ['name' => 'Aetna', 'desc' => 'Established TMS coverage guidelines for adults and teens'],
                    ['name' => 'Tricare / Veterans', 'desc' => 'Coverage for eligible active duty & retired military personnel'],
                ];
                foreach ($insurers as $ins): ?>
                <div class="bg-white p-6 rounded-2xl border border-primary/10 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
                    <div>
                        <div class="w-8 h-8 rounded-full bg-accent/15 text-accent flex items-center justify-center font-bold text-xs mb-3">✓</div>
                        <h3 class="text-base font-bold text-primary mb-1"><?php echo $ins['name']; ?></h3>
                        <p class="text-gray-500 text-xs leading-relaxed"><?php echo $ins['desc']; ?></p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-gray-100 text-[11px] font-bold text-accent uppercase tracking-wider">Covered Treatment</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ===== MEDICAL NECESSITY REQUIREMENTS ===== -->
    <section id="requirements" class="py-16 bg-white relative">
        <div class="container mx-auto px-6">
            <div class="max-w-4xl mx-auto bg-[#FAFAFF] rounded-3xl p-8 md:p-12 border border-primary/10 shadow-lg fade-in-section">
                <div class="flex items-center gap-3 mb-4">
                    <span class="h-px w-10 bg-primary/40"></span>
                    <span class="text-primary/60 font-bold tracking-widest uppercase text-xs">Coverage Criteria</span>
                </div>
                <h2 class="text-3xl md:text-4xl text-primary font-heading mb-6">
                    Typical Insurance Requirements for TMS
                </h2>
                <p class="text-gray-600 text-base leading-relaxed mb-8">
                    To qualify for insurance authorization, most plans look for documentation showing that standard first-line therapies have been insufficient. Learn more about <a href="treatment-resistant-depression.php" class="text-accent font-semibold hover:underline">treatment-resistant depression</a>:
                </p>

                <div class="space-y-4">
                    <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-primary/5">
                        <div class="w-7 h-7 rounded-full bg-accent text-white flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">1</div>
                        <div>
                            <h3 class="font-bold text-primary text-base">Formal Diagnosis of Major Depressive Disorder (MDD)</h3>
                            <p class="text-gray-500 text-sm mt-0.5">Moderate to severe recurrent depression or single severe episode evaluated by a psychiatric clinician.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-primary/5">
                        <div class="w-7 h-7 rounded-full bg-accent text-white flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">2</div>
                        <div>
                            <h3 class="font-bold text-primary text-base">Prior Antidepressant Trials</h3>
                            <p class="text-gray-500 text-sm mt-0.5">History of trying 2 or more antidepressant medications from different chemical classes (e.g., SSRIs, SNRIs, Wellbutrin) without significant symptom relief or due to intolerable side effects.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-white rounded-2xl border border-primary/5">
                        <div class="w-7 h-7 rounded-full bg-accent text-white flex items-center justify-center text-xs font-bold flex-shrink-0 mt-0.5">3</div>
                        <div>
                            <h3 class="font-bold text-primary text-base">Previous Trial of Evidence-Based Psychotherapy</h3>
                            <p class="text-gray-500 text-sm mt-0.5">A history of engaging in talk therapy (CBT, ACT, psychotherapy) without complete recovery. We also offer integrated <a href="psychotherapy.php" class="text-accent hover:underline">psychotherapy services</a>.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8 p-6 bg-accent/10 rounded-2xl border border-accent/20 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div>
                        <div class="text-primary font-bold text-base">Not sure if your history qualifies?</div>
                        <div class="text-gray-600 text-sm">We provide a free 15-minute benefits check and guide you step-by-step.</div>
                    </div>
                    <a href="#contact" class="px-6 py-3 bg-accent text-white rounded-full font-bold text-sm hover:bg-accent-light transition-all flex-shrink-0">Free Benefit Verification</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 4-STEP AUTHORIZATION WORKFLOW ===== -->
    <section class="py-16 bg-[#2A163F] text-white relative">
        <div class="container mx-auto px-6">
            <div class="text-center max-w-3xl mx-auto mb-14 fade-in-section">
                <span class="text-accent-light font-bold tracking-widest uppercase text-xs mb-2 block">Peace of Mind</span>
                <h2 class="text-3xl md:text-5xl font-heading mb-4">Our 4-Step Prior Authorization Promise</h2>
                <p class="text-white/70 text-lg">We handle the administrative burden with your insurance carrier so you can focus 100% on getting well. Check our <a href="locations.php" class="text-accent-light underline">Locations Hub</a> to find care near you.</p>
            </div>

            <div class="grid md:grid-cols-4 gap-6 fade-in-section">
                <div class="bg-white/5 p-6 rounded-3xl border border-white/10 backdrop-blur-sm">
                    <div class="text-3xl font-heading text-accent-light mb-4">Step 01</div>
                    <h3 class="text-lg font-bold mb-2">Free Consultation</h3>
                    <p class="text-white/60 text-sm leading-relaxed">Meet with Roxanne DoBrava to review your symptoms and clinical history.</p>
                </div>
                <div class="bg-white/5 p-6 rounded-3xl border border-white/10 backdrop-blur-sm">
                    <div class="text-3xl font-heading text-accent-light mb-4">Step 02</div>
                    <h3 class="text-lg font-bold mb-2">Benefits Verification</h3>
                    <p class="text-white/60 text-sm leading-relaxed">Our billing specialists call your carrier to verify exact deductibles and copays.</p>
                </div>
                <div class="bg-white/5 p-6 rounded-3xl border border-white/10 backdrop-blur-sm">
                    <div class="text-3xl font-heading text-accent-light mb-4">Step 03</div>
                    <h3 class="text-lg font-bold mb-2">Prior Authorization</h3>
                    <p class="text-white/60 text-sm leading-relaxed">We compile and submit comprehensive clinical documentation on your behalf.</p>
                </div>
                <div class="bg-white/5 p-6 rounded-3xl border border-white/10 backdrop-blur-sm">
                    <div class="text-3xl font-heading text-accent-light mb-4">Step 04</div>
                    <h3 class="text-lg font-bold mb-2">Treatment Commences</h3>
                    <p class="text-white/60 text-sm leading-relaxed">Begin your daily 19-minute sessions with zero surprise medical bills.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FAQ ACCORDION (7 EXPANDABLE ITEMS) ===== -->
    <section class="py-16 bg-[#FAFAFF] relative">
        <div class="container mx-auto px-6 max-w-4xl">
            <div class="text-center mb-12 fade-in-section">
                <span class="text-primary/60 font-bold tracking-widest uppercase text-xs mb-2 block">Common Questions</span>
                <h2 class="text-3xl md:text-5xl text-primary font-heading mb-4">Frequently Asked Questions: TMS Insurance</h2>
                <p class="text-gray-500 text-lg">Detailed answers about copays, deductibles, prior authorizations, and coverage.</p>
            </div>

            <div class="space-y-4 fade-in-section">
                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">Does insurance cover TMS therapy in Minnesota?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            Yes. Transcranial Magnetic Stimulation (TMS) is covered by almost all major commercial and government health plans in Minnesota including Blue Cross Blue Shield of Minnesota, HealthPartners, Medica, UnitedHealthcare, Medicare, Optum, Cigna, and Aetna for qualifying patients with Major Depressive Disorder.
                        </div>
                    </div>
                </div>

                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">What are the requirements for insurance coverage of TMS?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            Most insurance policies require a diagnosis of Major Depressive Disorder, documented trials of 2 to 4 different antidepressant medications from different classes without sufficient relief, and a prior trial of evidence-based psychotherapy. If you have questions about your specific history, schedule a consultation on our <a href="contact.php" class="text-accent hover:underline">Contact page</a>.
                        </div>
                    </div>
                </div>

                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">Does Medicare cover TMS therapy?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            Yes. Medicare Part B covers NeuroStar TMS therapy for eligible patients when prescribed by an authorized medical provider for treatment-resistant depression. For seniors with supplemental secondary coverage, out-of-pocket costs are often near zero. Read our <a href="tms-adults.php" class="text-accent hover:underline">TMS for Adults guide</a>.
                        </div>
                    </div>
                </div>

                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">What is my expected out-of-pocket cost or copay for TMS?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            Your out-of-pocket expenses depend on your specific policy's annual deductible, copay, or coinsurance structure. Our billing team conducts a free benefits verification before your first session to provide an exact financial breakdown with zero surprise bills. Call us at <a href="tel:+16124298280" class="text-accent font-semibold hover:underline">612-429-8280</a> for an estimate.
                        </div>
                    </div>
                </div>

                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">How does Tranquil Minds handle prior authorization?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            We handle the entire prior authorization process from start to finish. Our clinical team compiles your psychiatric history, medication trials, and diagnostic documentation and interfaces directly with your insurer, taking the stress completely off your shoulders.
                        </div>
                    </div>
                </div>

                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">Can I use HSA or FSA funds to pay for TMS therapy?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            Yes. TMS therapy is an FDA-cleared medical procedure, making all associated copays, deductibles, or out-of-pocket fees 100% eligible for Health Savings Accounts (HSA) and Flexible Spending Accounts (FSA).
                        </div>
                    </div>
                </div>

                <div class="border-b border-primary/10 overflow-hidden group">
                    <button class="accordion-header w-full py-4 text-left flex justify-between items-center bg-transparent hover:text-accent transition-colors">
                        <span class="text-lg font-bold text-primary group-hover:text-accent transition-colors">What happens if my insurance initially denies coverage?</span>
                        <div class="relative w-6 h-6 flex items-center justify-center transform transition-transform duration-300 group-[.active]:rotate-90">
                            <svg class="w-5 h-5 text-primary group-hover:text-accent transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </div>
                    </button>
                    <div class="accordion-content max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                        <div class="pb-6 text-gray-600 leading-relaxed text-base">
                            Our team routinely and successfully files formal peer-to-peer appeals and provides supplemental psychiatric documentation to overturn initial automated denials, advocating vigorously on your behalf. Learn more about our clinic on the <a href="best-tms-clinic-minnesota.php" class="text-accent hover:underline">Best TMS Clinic page</a>.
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
                        <span class="text-xs font-bold uppercase tracking-widest text-accent">Next Steps for Monticello &amp; Central Minnesota Patients</span>
                        <h3 class="text-2xl text-primary mt-1" style="font-family: 'Bauhaus Soft', cursive;">Explore Clinical Programs, Coverage &amp; Guides</h3>
                    </div>
                    <a href="#contact" class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-primary text-white text-sm font-bold hover:bg-accent transition-all flex-shrink-0">Verify Benefits Free &rarr;</a>
                </div>
                <div class="flex flex-wrap gap-2.5">
                    <a href="neurostar-tms.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">NeuroStar® TMS Therapy</a>
                    <a href="what-is-tms-therapy.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">What Is TMS Therapy?</a>
                    <a href="depression.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">Depression Care Guide</a>
                    <a href="tms-adults.php" class="px-4 py-2 bg-white rounded-full border border-primary/15 text-sm font-semibold text-primary hover:border-accent hover:text-accent transition-all">Adult TMS Therapy</a>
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
