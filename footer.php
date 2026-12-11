
<?php
$base_path = $base_path ?? (file_exists('footer.php') ? '' : '../');
if (empty($hide_contact)): ?>
    <!-- Contact (Your Path Forward) -->
    <section id="contact" class="py-10 relative bg-[#F9FAF8] overflow-hidden">
        <!-- Subtle Ambient Background -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-[-20%] left-[-10%] w-[800px] h-[800px] bg-[#E8EDE4]/50 rounded-full blur-[120px]">
            </div>
            <div class="absolute bottom-[-20%] right-[-10%] w-[600px] h-[600px] bg-accent/5 rounded-full blur-[100px]">
            </div>
        </div>

        <div class=" container px-6 relative z-10">
            <div class="grid lg:grid-cols-2 gap-16 items-start">

                <!-- Left Column: Content & Benefits -->
                <div class="fade-in-section lg:sticky lg:top-32">
                    <div class="flex items-center gap-3 mb-4">
                        <span class="h-px w-12 bg-primary/40"></span>
                        <span class="text-primary/60 font-bold tracking-widest uppercase text-xs">Your Next Step</span>
                    </div>
                    <h2 class="text-4xl md:text-5xl text-primary mb-8 leading-none"
                        style="font-family: 'Bauhaus Soft', cursive;">Your Path Forward <br>Starts Here</h2>
                    <p class="text-lg text-gray-600 mb-10 leading-relaxed font-light">
                        Schedule your free 15-minute consultation to learn more about your treatment options. During this no-obligation consultation, we'll:
                    </p>

                    <ul class="space-y-6 mb-8">
                        <li class="flex items-start gap-4">
                            <svg class="w-6 h-6 text-accent flex-shrink-0 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-primary/80 text-lg">Listen to your unique experience</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <svg class="w-6 h-6 text-accent flex-shrink-0 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                             <span class="text-primary/80 text-lg">Explain how Neurostar® TMS might help your specific
                                 condition</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <svg class="w-6 h-6 text-accent flex-shrink-0 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-primary/80 text-lg">Answer all your questions about treatment</span>
                        </li>
                        <li class="flex items-start gap-4">
                            <svg class="w-6 h-6 text-accent flex-shrink-0 mt-1" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7"></path>
                            </svg>
                            <span class="text-primary/80 text-lg">Discuss practical matters like <a href="<?php echo $base_path; ?>insurance.php" class="text-accent font-semibold underline decoration-accent/40 hover:decoration-accent">insurance</a> and
                                scheduling</span>
                        </li>
                    </ul>

                    <!-- Direct Phone & Clinic Info Trust Card -->
                    <div class="bg-white rounded-2xl p-6 border border-primary/10 shadow-sm space-y-3">
                        <div class="flex items-center justify-between flex-wrap gap-2">
                            <span class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-primary/60">
                                <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                                Accepting New Patients
                            </span>
                            <span class="text-xs text-gray-400 font-medium">Mon–Fri · 9 AM – 6 PM</span>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                            <div>
                                <div class="text-xs text-gray-500">Prefer to speak directly with our team?</div>
                                <a href="tel:+16124298280" class="text-xl font-bold text-primary hover:text-accent transition-colors inline-flex items-center gap-2 mt-0.5">
                                    <svg class="w-4 h-4 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    612-429-8280
                                </a>
                            </div>
                            <a href="<?php echo $base_path; ?>depression-assessment.php" class="text-xs font-bold text-accent hover:text-primary transition-colors underline underline-offset-4">
                                Take 2-Min Self-Test &rarr;
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Form -->
                <div
                    class="fade-in-section bg-white p-8 md:p-10 rounded-2xl shadow-xl shadow-accent/5 border border-primary/5">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 mb-6 border-b border-primary/10">
                        <span class="inline-flex items-center gap-1.5 text-xs font-bold text-primary">
                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            Free 15-Min Consult
                        </span>
                        <span class="text-[11px] font-semibold text-gray-500">Insurance Verified Free &middot; Reply in 1 Business Day</span>
                    </div>
                    <?php
                    $form_action = $form_action ?? 'https://app.formester.com/forms/BEeWY9HCw/submissions';
                    $selected_cond = $default_condition ?? '';
                    $cond_options = [
                        'Depression',
                        'Anxiety',
                        'ADHD / ADD',
                        'PTSD',
                        'OCD',
                        'Bipolar Disorder',
                        'Sleep Disorders',
                        'Chronic Pain',
                        'Treatment-Resistant Depression',
                        'Postpartum Depression',
                        'Adolescent Mental Health',
                        'Smoking Cessation',
                        'Other' => 'Other / Not sure yet',
                    ];
                    ?>
                    <form id="footer-form" class="space-y-6" accept-charset="UTF-8" action="<?php echo $form_action; ?>" method="POST">
                        <!-- Name Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="footer-first-name" class="text-sm font-bold text-primary block tracking-wide">First Name *</label>
                                <input type="text" id="footer-first-name" name="first-name" required placeholder="First Name"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all placeholder-gray-300 text-primary">
                            </div>
                            <div class="space-y-2">
                                <label for="footer-last-name" class="text-sm font-bold text-primary block tracking-wide">Last Name *</label>
                                <input type="text" id="footer-last-name" name="last-name" required placeholder="Last Name"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all placeholder-gray-300 text-primary">
                            </div>
                        </div>

                        <!-- Email/Phone Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="footer-email" class="text-sm font-bold text-primary block tracking-wide">Email *</label>
                                <input type="email" id="footer-email" name="email" required placeholder="you@example.com"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all placeholder-gray-300 text-primary">
                            </div>
                            <div class="space-y-2">
                                <label for="footer-phone" class="text-sm font-bold text-primary block tracking-wide">Phone (for faster scheduling)</label>
                                <input type="tel" id="footer-phone" name="phone" placeholder="(612) 555-0199"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all placeholder-gray-300 text-primary">
                            </div>
                        </div>

                        <!-- Condition & Insurance Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="form-condition" class="text-sm font-bold text-primary block tracking-wide">Condition We Are Treating</label>
                                <select id="form-condition" name="condition"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all text-primary appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2024%2024%22%20stroke%3D%22%23502882%22%3E%3Cpath%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%222%22%20d%3D%22M19%209l-7%207-7-7%22/%3E%3C/svg%3E')] bg-[length:1.25rem] bg-[right_1rem_center] bg-no-repeat pr-12 cursor-pointer">
                                    <option value="" <?php echo $selected_cond === '' ? 'selected' : ''; ?>>Select a condition</option>
                                    <?php foreach ($cond_options as $k => $v):
                                        $val = is_string($k) ? $k : $v;
                                        $is_sel = (strcasecmp($selected_cond, $val) === 0);
                                    ?>
                                    <option value="<?php echo htmlspecialchars($val, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $is_sel ? 'selected' : ''; ?>><?php echo htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label for="form-insurance" class="text-sm font-bold text-primary block tracking-wide">Insurance Plan <span class="text-gray-400 font-normal">(Optional)</span></label>
                                <select id="form-insurance" name="insurance"
                                    class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all text-primary appearance-none bg-[url('data:image/svg+xml;charset=utf-8,%3Csvg%20xmlns%3D%22http%3A//www.w3.org/2000/svg%22%20fill%3D%22none%22%20viewBox%3D%220%200%2024%2024%22%20stroke%3D%22%23502882%22%3E%3Cpath%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%20stroke-width%3D%222%22%20d%3D%22M19%209l-7%207-7-7%22/%3E%3C/svg%3E')] bg-[length:1.25rem] bg-[right_1rem_center] bg-no-repeat pr-12 cursor-pointer">
                                    <option value="" selected>Select insurance (optional)</option>
                                    <option value="Blue Cross Blue Shield MN">Blue Cross Blue Shield MN</option>
                                    <option value="HealthPartners">HealthPartners</option>
                                    <option value="Medica">Medica</option>
                                    <option value="UnitedHealthcare / Optum">UnitedHealthcare / Optum</option>
                                    <option value="Medicare">Medicare</option>
                                    <option value="Medicaid">Medicaid</option>
                                    <option value="Aetna">Aetna</option>
                                    <option value="Cigna">Cigna</option>
                                    <option value="Self-Pay / Uninsured">Self-Pay / Uninsured</option>
                                    <option value="Other / Not Sure">Other / Not Sure</option>
                                </select>
                            </div>
                        </div>

                        <!-- Comments -->
                        <div class="space-y-2">
                            <label for="footer-comments" class="text-sm font-bold text-primary block tracking-wide">How Can We Help? <span class="text-gray-400 font-normal">(Optional)</span></label>
                            <textarea rows="3" id="footer-comments" name="comments" placeholder="Share any questions about TMS, medication management, insurance, or scheduling..."
                                class="w-full px-4 py-3 bg-white border border-gray-200 rounded-lg focus:ring-2 focus:ring-accent/20 focus:border-accent outline-none transition-all placeholder-gray-300 text-primary resize-y"></textarea>
                        </div>

                        <!-- Consent Checkbox -->
                        <div class="flex items-start gap-3">
                            <div class="flex items-center h-5 mt-1">
                                <input id="consent" name="consent" type="checkbox" required
                                    class="w-4 h-4 text-accent border-2 border-gray-300 rounded focus:ring-accent focus:ring-offset-0 cursor-pointer">
                            </div>
                            <label for="consent"
                                class="text-xs text-gray-500 leading-relaxed cursor-pointer select-none text-justify">
                                I consent to receive SMS notifications, alerts from Tranquil Minds Mental Health. Message frequency
                                varies. Message & data rates may apply. Text HELP to 720-410-6741 for assistance. You
                                can reply STOP to unsubscribe at any time. No mobile information will be shared with
                                third parties/affiliates for marketing/promotional purposes. All the above categories
                                exclude text messaging originator opt-in data and consent; this information will not be
                                shared with any third parties.
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="g-recaptcha w-full py-4 bg-primary hover:bg-primary/90 text-white font-bold rounded-xl shadow-lg shadow-primary/20 transform active:scale-[0.99] transition-all text-lg tracking-wide mt-2"
                            data-sitekey="6LfpS4UtAAAAAJm8uR1NtbrBqhxTnCk-SLi5K3Dc"
                            data-callback="onFooterSubmit"
                            data-action="submit">
                           Schedule Your Free 15-Minute Consultation
                        </button>

                        <!-- Links -->
                        <div class="flex justify-center gap-4 text-xs text-gray-400 mt-4">
                            <a href="<?php echo $base_path; ?>privacy-policy.php"
                                class="hover:text-accent transition-colors underline decoration-gray-300 hover:decoration-accent">Privacy
                                Policy</a>
                            <a href="<?php echo $base_path; ?>terms-of-service.php"
                                class="hover:text-accent transition-colors underline decoration-gray-300 hover:decoration-accent">Terms
                                of Service</a>
                        </div>
                    </form>
                    <script>
                        function onFooterSubmit(token) {
                            const form = document.getElementById("footer-form");
                            if (form.checkValidity()) {
                                form.submit();
                            } else {
                                form.reportValidity();
                            }
                        }
                    </script>
                </div>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="relative mt-0 z-0 pb-10 md:pb-0">
        <!-- Background Transition -->
        <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-b from-white to-[#0B0612] -z-20"></div>

        <div
            class="bg-[#0B0612] text-white rounded-t-3xl md:rounded-t-[3rem] relative overflow-hidden shadow-2xl border-t border-white/10 mx-2 md:mx-6 ">

            <!-- Background: Abstract Neuro-Network -->
            <div class="absolute inset-0 opacity-20 pointer-events-none">
                <div
                    class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-white/10 to-transparent">
                </div>
                <div
                    class="absolute top-0 right-0 w-[600px] h-[600px] bg-accent/10 rounded-full blur-[120px] translate-x-1/2 -translate-y-1/2">
                </div>
            </div>

            <!-- Marquee Strip -->
            <div class="w-full bg-white/[0.02] border-b border-white/5 py-3 overflow-hidden flex relative z-10">
                <div
                    class="animate-marquee whitespace-nowrap flex gap-12 items-center text-[10px] font-bold tracking-[0.4em] text-white/20 uppercase select-none">
                    <span>Healing</span> <span class="text-accent/50">&bull;</span>
                    <span>Science</span> <span class="text-accent/50">&bull;</span>
                    <span>Compassion</span> <span class="text-accent/50">&bull;</span>
                    <span>Technology</span> <span class="text-accent/50">&bull;</span>
                    <span>Wellness</span> <span class="text-accent/50">&bull;</span>
                    <span>Innovation</span> <span class="text-accent/50">&bull;</span>
                    <span>Tranquil Minds</span> <span class="text-accent/50">&bull;</span>
                    <span>Restoration</span> <span class="text-accent/50">&bull;</span>
                    <span>Balance</span> <span class="text-accent/50">&bull;</span>
                    <span>Healing</span> <span class="text-accent/50">&bull;</span>
                    <span>Science</span> <span class="text-accent/50">&bull;</span>
                    <span>Compassion</span> <span class="text-accent/50">&bull;</span>
                    <span>Technology</span> <span class="text-accent/50">&bull;</span>
                    <span>Wellness</span> <span class="text-accent/50">&bull;</span>
                </div>
            </div>

            <div class="container mx-auto px-6 py-12 relative z-10">

                <!-- The Control Grid -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-5">

                    <!-- Widget 1: Brand & Identity (Col Span 5) -->
                    <div
                        class="md:col-span-12 lg:col-span-5 flex flex-col justify-between bg-white/[0.03] border border-white/5 p-8 rounded-3xl backdrop-blur-sm group hover:border-white/10 transition-colors">
                        <div class="mb-10">
                            <div class="flex items-center gap-4 mb-6">
                                <img src="<?php echo $base_path; ?>assets/logo/Tranquil-logo.png"
                                    alt="Tranquil Minds Mental Health Logo" class="h-16 opacity-90" style="filter: brightness(0) invert(1);">
                                <span class="font-bold text-white text-2xl tracking-wide" style="font-family: 'Bauhaus Soft', sans-serif;">Tranquil Minds</span>
                            </div>
                            <h3 class="text-2xl font-light text-start leading-snug text-white/80 max-w-sm">
                                Realigning the <span class="text-accent italic">rhythms</span> of the mind.
                            </h3>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- Social Orbs (SVGs) -->
                            <a href="https://www.facebook.com/profile.php?id=61578578013711&amp;sk=directory_travel" target="_blank" rel="noopener" aria-label="Facebook"
                                class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-accent hover:border-accent hover:text-white transition-all text-white/60">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            </a>
                            <a href="https://www.linkedin.com/company/108127235/" target="_blank" rel="noopener" aria-label="LinkedIn"
                                class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-accent hover:border-accent hover:text-white transition-all text-white/60">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="https://www.alignable.com/monticello-mn/tranquil-minds-mental-health?user=17134350" target="_blank" rel="noopener" aria-label="Alignable"
                                class="w-10 h-10 rounded-full bg-white/5 border border-white/10 flex items-center justify-center hover:bg-accent hover:border-accent hover:text-white transition-all text-white/60">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><text x="12" y="18" text-anchor="middle" font-family="'Quicksand', sans-serif" font-weight="800" font-size="18">a</text></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Widget 2: Navigation Hub (Col Span 4) -->
                    <div
                        class="md:col-span-8 lg:col-span-4 bg-white/[0.03] border border-white/5 p-8 rounded-3xl backdrop-blur-sm relative overflow-hidden group hover:border-white/10 transition-colors">
                        <div class="grid grid-cols-2 gap-y-2.5 gap-x-6 mt-2">
                            <div class="space-y-2.5">
                                <h4 class="text-[10px] font-bold text-accent uppercase tracking-widest mb-2 opacity-80">
                                    Explore</h4>
                                <a href="<?php echo $base_path; ?>about.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">About
                                    Us</a>
                                <a href="<?php echo $base_path; ?>about.php#team"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Our
                                    Team</a>
                                <a href="<?php echo $base_path; ?>testimonials.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Testimonials</a>
                                <a href="<?php echo $base_path; ?>faq.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">FAQ</a>
                                <a href="<?php echo $base_path; ?>blog/"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Blog</a>
                                <a href="<?php echo $base_path; ?>careers.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Careers</a>
                            </div>
                            <div class="space-y-2.5">
                                <h4 class="text-[10px] font-bold text-accent uppercase tracking-widest mb-2 opacity-80">
                                    Clinical</h4>
                                 <a href="<?php echo $base_path; ?>neurostar-tms.php"
                                     class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Neurostar®
                                     TMS</a>
                                <a href="<?php echo $base_path; ?>what-is-tms-therapy.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">What Is TMS?</a>
                                <a href="<?php echo $base_path; ?>psychiatry/"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Psychiatry</a>
                                <a href="<?php echo $base_path; ?>medication-management.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Medication Management</a>
                                <a href="<?php echo $base_path; ?>psychotherapy.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Psychotherapy</a>
                                <a href="<?php echo $base_path; ?>creyos.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Creyos Testing</a>
                                <a href="<?php echo $base_path; ?>conditions.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Conditions</a>
                                <a href="<?php echo $base_path; ?>insurance.php"
                                    class="block text-sm text-gray-400 hover:text-white hover:translate-x-1 transition-all">Insurance</a>
                            </div>
                        </div>

                    </div>

                    <!-- Widget 3: Action & Location (Col Span 3) -->
                    <div class="md:col-span-4 lg:col-span-3 flex flex-col gap-4">

                        <!-- Location Card -->
                        <div
                            class="flex-1 bg-white/[0.03] border border-white/5 p-6 rounded-3xl backdrop-blur-sm flex flex-col justify-center relative group hover:bg-white/[0.05] transition-colors">
                            <!-- Glowing Beacon -->
                            <div
                                class="absolute top-6 right-6 w-1.5 h-1.5 rounded-full bg-green-500 shadow-[0_0_8px_#22c55e] animate-pulse">
                            </div>

                            <h4 class="text-[10px] font-bold text-white/40 uppercase tracking-widest mb-2">Tranquil Minds Mental Health
                            </h4>
                            <a href="https://maps.google.com/?q=154+East+Broadway+Street+Suite+2,+Monticello,+MN+55362"
                                target="_blank" rel="noopener noreferrer"
                                class="text-sm text-white/80 leading-relaxed hover:text-white hover:underline transition-colors block">
                                154 East Broadway Street Suite 2,<br /> Monticello, MN 55362
                            </a>
                            <div class="mt-4 flex flex-col gap-2">
                                <a href="tel:+16124298280"
                                    class="text-accent font-bold text-lg hover:text-white transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                    612-429-8280
                                </a>
                                <div class="text-sm text-white/60 flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                                    </svg>
                                    <span>855-239-8566 <span class="text-white/40 text-xs">(Fax)</span></span>
                                </div>
                                <a href="mailto:roxannedpmhnp@gmail.com"
                                    class="text-sm text-gray-400 hover:text-white transition-colors flex items-center gap-2">
                                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                    <span class="break-all">roxannedpmhnp@gmail.com</span>
                                </a>
                            </div>
                        </div>

                        <!-- CTA Button -->
                        <a href="#contact"
                            class="flex-1 bg-accent hover:bg-accent-light p-6 rounded-3xl flex items-center justify-between group transition-all shadow-lg shadow-accent/20">
                            <div>
                                <!-- <div
                                    class="text-[10px] font-bold text-start text-white/60 uppercase tracking-widest mb-1">
                                    Start
                                    Now</div> -->
                                <div class="text-lg font-bold text-white leading-tight"
                                    style="font-family: 'Bauhaus Soft', cursive;">Book Your Free 15-Minute Consultation</div>
                            </div>
                            <div
                                class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white transform group-hover:-translate-y-1 group-hover:translate-x-1 transition-transform">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                    </path>
                                </svg>
                            </div>
                        </a>

                    </div>

                </div>

                <!-- Areas Served & Local Clinics Strip -->
                <div class="mt-10 pt-8 border-t border-white/5">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-4">
                        <span class="text-[11px] font-bold text-accent uppercase tracking-widest">Regional Service Areas &amp; Hyperlocal TMS Hubs:</span>
                        <a href="<?php echo $base_path; ?>locations.php" class="text-xs text-accent-light hover:text-white transition-colors flex items-center gap-1 font-semibold">
                            <span>Explore Full 68+ Community Directory</span> &rarr;
                        </a>
                    </div>
                    <div class="flex flex-wrap gap-x-3 gap-y-2 text-xs text-white/40 leading-relaxed">
                        <a href="<?php echo $base_path; ?>tms-therapy-monticello-mn.php" class="text-white/70 hover:text-accent-light transition-colors font-medium">Monticello (HQ)</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-near-me.php" class="hover:text-accent-light transition-colors">TMS Near Me</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-buffalo-mn.php" class="hover:text-accent-light transition-colors">Buffalo</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-st-michael-albertville-mn.php" class="hover:text-accent-light transition-colors">St. Michael &amp; Albertville</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-albertville-mn.php" class="hover:text-accent-light transition-colors">Albertville</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-delano-mn.php" class="hover:text-accent-light transition-colors">Delano</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-annandale-mn.php" class="hover:text-accent-light transition-colors">Annandale</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-maple-lake-mn.php" class="hover:text-accent-light transition-colors">Maple Lake</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-clearwater-mn.php" class="hover:text-accent-light transition-colors">Clearwater</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-elk-river-mn.php" class="hover:text-accent-light transition-colors">Elk River</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-big-lake-mn.php" class="hover:text-accent-light transition-colors">Big Lake</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-becker-mn.php" class="hover:text-accent-light transition-colors">Becker</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-zimmerman-mn.php" class="hover:text-accent-light transition-colors">Zimmerman</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-princeton-mn.php" class="hover:text-accent-light transition-colors">Princeton</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-st-cloud-mn.php" class="hover:text-accent-light transition-colors">St. Cloud</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-sartell-mn.php" class="hover:text-accent-light transition-colors">Sartell</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-sauk-rapids-mn.php" class="hover:text-accent-light transition-colors">Sauk Rapids</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-waite-park-mn.php" class="hover:text-accent-light transition-colors">Waite Park</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-maple-grove-mn.php" class="hover:text-accent-light transition-colors">Maple Grove</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-plymouth-mn.php" class="hover:text-accent-light transition-colors">Plymouth</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-rogers-mn.php" class="hover:text-accent-light transition-colors">Rogers</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-otsego-mn.php" class="hover:text-accent-light transition-colors">Otsego</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-dayton-mn.php" class="hover:text-accent-light transition-colors">Dayton</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-ramsey-mn.php" class="hover:text-accent-light transition-colors">Ramsey</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-anoka-mn.php" class="hover:text-accent-light transition-colors">Anoka</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-champlin-mn.php" class="hover:text-accent-light transition-colors">Champlin</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-wayzata-mn.php" class="hover:text-accent-light transition-colors">Wayzata</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>tms-therapy-minnetonka-mn.php" class="hover:text-accent-light transition-colors">Minnetonka</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>best-tms-clinic-minnesota.php" class="hover:text-accent-light transition-colors">Best TMS Clinic MN</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>insurance-covered-tms-therapy.php" class="hover:text-accent-light transition-colors">Insurance Covered TMS</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>neurostar-tms-provider-near-me.php" class="hover:text-accent-light transition-colors">NeuroStar Provider Near Me</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>depression-tms-therapy-maple-grove-mn.php" class="hover:text-accent-light transition-colors">Depression TMS</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>anxiety-treatment-elk-river-mn.php" class="hover:text-accent-light transition-colors">Anxiety Treatment</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>ocd-treatment-st-cloud-mn.php" class="hover:text-accent-light transition-colors">OCD Care</a>
                        <span>&bull;</span>
                        <a href="<?php echo $base_path; ?>adolescent-mental-health-tms-maple-grove-mn.php" class="hover:text-accent-light transition-colors">Adolescent TMS (15+)</a>
                    </div>
                </div>

                <!-- Bottom Bar -->
                <div
                    class="mt-12 pt-8 border-t border-white/5 flex flex-col md:flex-row justify-between items-center gap-4 text-[10px] uppercase tracking-widest text-white/30 font-medium">
                    <div>&copy; 2026 Tranquil Minds Mental Health Inc.</div>
                    <a href="https://tmslist.com/clinic/tranquil-minds-mental-health-monticello-mn/" title="Tranquil Minds Mental Health on TMS List" style="display:inline-block;line-height:0"><img src="https://tmslist.com/badge/tranquil-minds-mental-health-monticello-mn.svg?layout=pill" width="180" height="40" alt="Tranquil Minds Mental Health is listed on TMS List" loading="lazy" style="border:0;max-width:100%;height:auto"></a>
                    <div class="flex gap-6">
                        <a href="<?php echo $base_path; ?>privacy-policy.php" class="hover:text-white transition-colors">Privacy</a>
                        <a href="<?php echo $base_path; ?>terms-of-service.php" class="hover:text-white transition-colors">Terms</a>
                        <a href="<?php echo $base_path; ?>accessibility-statement.php" class="hover:text-white transition-colors">Accessibility</a>
                        <a href="#" onclick="return tmOpenCookieSettings()" class="hover:text-white transition-colors">Cookies</a>
                    </div>
                </div>

            </div>
        </div>
    </footer>

    <?php if (empty($hide_contact)): ?>
    <!-- Sticky Conversion Bar (Mobile Bottom Bar + Desktop Floating Pill) -->
    <div id="tm-sticky-cta"
        class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-primary/10 px-4 py-2.5 shadow-[0_-8px_30px_rgba(42,22,63,0.12)] flex items-center gap-2.5 transition-transform duration-300 translate-y-full">
        <a href="tel:+16124298280"
            class="flex-1 py-2.5 px-3 bg-primary/8 text-primary rounded-full font-bold text-xs flex items-center justify-center gap-1.5 border border-primary/15">
            <svg class="w-3.5 h-3.5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
            Call 612-429-8280
        </a>
        <a href="#contact"
            class="flex-1 py-2.5 px-3 bg-accent text-white rounded-full font-bold text-xs flex items-center justify-center gap-1.5 shadow-md shadow-accent/30">
            Free 15-Min Consult
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

    <div id="tm-desktop-sticky-cta"
        class="hidden lg:flex fixed bottom-6 right-6 z-40 items-center gap-2 bg-white/95 backdrop-blur-md border border-primary/15 rounded-full p-1.5 shadow-2xl shadow-primary/20 transition-all duration-300 opacity-0 pointer-events-none translate-y-4">
        <a href="tel:+16124298280"
            class="px-4 py-2 text-primary hover:text-accent font-bold text-xs flex items-center gap-1.5 transition-colors">
            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
            612-429-8280
        </a>
        <a href="#contact"
            class="px-5 py-2.5 bg-primary hover:bg-accent text-white rounded-full font-bold text-xs transition-all flex items-center gap-1.5 shadow-sm">
            Book Free 15-Min Consult
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>

    <script>
        (function () {
            var mobileBar = document.getElementById('tm-sticky-cta');
            var desktopPill = document.getElementById('tm-desktop-sticky-cta');
            var contactSection = document.getElementById('contact');
            if (!mobileBar && !desktopPill) return;

            var contactVisible = false;
            if (contactSection && 'IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    contactVisible = entries[0].isIntersecting;
                    syncSticky();
                }, { threshold: 0.08 });
                io.observe(contactSection);
            }

            function syncSticky() {
                var show = window.scrollY > 360 && !contactVisible;
                if (mobileBar) {
                    mobileBar.classList.toggle('translate-y-full', !show);
                    mobileBar.classList.toggle('translate-y-0', show);
                }
                if (desktopPill) {
                    desktopPill.classList.toggle('opacity-0', !show);
                    desktopPill.classList.toggle('pointer-events-none', !show);
                    desktopPill.classList.toggle('translate-y-4', !show);
                }
            }
            window.addEventListener('scroll', syncSticky, { passive: true });
            syncSticky();
        })();
    </script>
    <?php endif; ?>

    <script src="<?php echo $base_path; ?>assets/js/cookie-consent.js" defer></script>

<script src="https://mykohi.com/site-capture.js" data-token="cmxizib7g0005j4bupdtrmtra" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>

</html>
