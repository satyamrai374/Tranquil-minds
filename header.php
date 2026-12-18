<?php
// Set page-specific variables before including to allow dynamic title/metadata
$base_path = $base_path ?? (file_exists('header.php') ? '' : '../');
$page_title = $page_title ?? "Tranquil Minds Mental Health - Mental Wellness Clinic";
$page_description = $page_description ?? "Tranquil Minds Mental Health: A sanctuary for mental wellness offering Neurostar® TMS, medication management, and personalized care.";

// Search-snippet length limits: titles 30-65, descriptions 70-160. Only over-long text is shortened.
if (!function_exists('tm_seo_title')) {
    function tm_seo_title(string $t): string {
        $t = trim(preg_replace('/\s+/u', ' ', $t));
        if (mb_strlen($t) <= 65) return $t;
        $parts = preg_split('/(\s\|\s|\s—\s|:\s)/u', $t, -1, PREG_SPLIT_DELIM_CAPTURE);
        while (count($parts) >= 3) {
            array_pop($parts); array_pop($parts);
            $c = implode('', $parts);
            if (mb_strlen($c) < 30) break;
            if (mb_strlen($c) <= 65) return $c;
        }
        $c = mb_substr($t, 0, 65);
        if (!preg_match('/\s/u', mb_substr($t, 65, 1))) $c = preg_replace('/\s+\S*$/u', '', $c);
        $c = preg_replace('/(\s+(vs\.?|and|or|&|for|the|a|an|of|to|in|with|&amp;))+$/iu', '', $c);
        return rtrim($c, " ,;:-—|&");
    }
    function tm_seo_desc(string $d): string {
        $d = trim(preg_replace('/\s+/u', ' ', $d));
        if (mb_strlen($d) <= 160) return $d;
        $c = mb_substr($d, 0, 159);
        if (preg_match('/^(.*[.!?])\s/u', $c . ' ', $m) && mb_strlen($m[1]) >= 90) return $m[1];
        if (!preg_match('/\s/u', mb_substr($d, 159, 1))) $c = preg_replace('/\s+\S*$/u', '', $c);
        $c = preg_replace('/(\s+(vs\.?|and|or|&|for|the|a|an|of|to|in|with|at|by))+$/iu', '', $c);
        return rtrim($c, " ,;:-—|&") . '…';
    }
}
$page_title = tm_seo_title($page_title);
$page_description = tm_seo_desc($page_description);

// Compute canonical URL dynamically when not explicitly provided
if (!empty($canonical_url)) {
    $tm_canonical_url = $canonical_url;
} elseif (!empty($current_page_url)) {
    $tm_canonical_url = $current_page_url;
} else {
    $script_rel = ltrim(str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? ''), '/');
    if ($script_rel === '' || $script_rel === 'index.php') {
        $tm_canonical_url = 'https://tranquilmindsmentalhealth.com/';
    } elseif (preg_match('/^(.*\/)?index\.php$/', $script_rel, $m_idx)) {
        $tm_canonical_url = 'https://tranquilmindsmentalhealth.com/' . ($m_idx[1] ?? '');
    } else {
        $tm_canonical_url = 'https://tranquilmindsmentalhealth.com/' . preg_replace('/\.php$/', '', $script_rel);
    }
}
$tm_extra_head = $extra_head ?? '';
$tm_has_canonical = (stripos($tm_extra_head, 'rel="canonical"') !== false || stripos($tm_extra_head, "rel='canonical'") !== false);
$tm_has_robots    = (stripos($tm_extra_head, 'name="robots"') !== false || stripos($tm_extra_head, "name='robots'") !== false);
$tm_has_og        = (stripos($tm_extra_head, 'property="og:title"') !== false || stripos($tm_extra_head, "property='og:title'") !== false);
$tm_og_type       = $og_type ?? 'website';
$tm_og_image      = $og_image ?? 'https://tranquilmindsmentalhealth.com/assets/home/tranquil-main-image-home.webp';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Consent defaults (must load before Google Tag Manager) -->
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      (function () {
        var c = null;
        try { c = localStorage.getItem('tm_cookie_consent'); } catch (e) {}
        var s = c === 'granted' ? 'granted' : 'denied';
        gtag('consent', 'default', { ad_storage: s, ad_user_data: s, ad_personalization: s, analytics_storage: s, wait_for_update: 500 });
      })();
    </script>
    <!-- Google Tag Manager (GTM-NHT29255) -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-NHT29255"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    </script>
    <?php if (isset($head_start)) { echo $head_start; } ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <meta name="description"
        content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
    <?php if (!$tm_has_canonical): ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($tm_canonical_url, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <?php if (!$tm_has_robots): ?>
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
    <?php endif; ?>
    <?php if (!$tm_has_og): ?>
    <meta property="og:type" content="<?php echo htmlspecialchars($tm_og_type, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:locale" content="en_US">
    <meta property="og:site_name" content="Tranquil Minds Mental Health">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:url" content="<?php echo htmlspecialchars($tm_canonical_url, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($tm_og_image, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_description, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($tm_og_image, ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <meta name="google-site-verification" content="xmtc9tkO4wtH1nvje2-CJIyEDJ28tIqLl6nFx78qy0w" />
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo $base_path; ?>assets/logo/Tranquil-logo.png">
    <link rel="shortcut icon" type="image/png" href="<?php echo $base_path; ?>assets/logo/Tranquil-logo.png">
    <link rel="apple-touch-icon" href="<?php echo $base_path; ?>assets/logo/Tranquil-logo.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script type="importmap">
        {
            "imports": {
                "three": "https://unpkg.com/three@0.160.0/build/three.module.js"
            }
        }
    </script>
    <!-- Inline purple theme Three.js background animation -->
    <script type="module">
        import * as THREE from "three";

        // --- Configuration ---
        const CONFIG = {
            colors: {
                primary: new THREE.Color("#502882"),
                secondary: new THREE.Color("#6A3FA3"),
                accent: new THREE.Color("#8C78BE"),
                highlight: new THREE.Color("#FAFAFF"),
            },
            speed: 0.15,
            mouseInfluence: 0.8,
        };

        const vertexShader = `
            varying vec2 vUv;
            void main() {
                vUv = uv;
                gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
            }
        `;

        const fragmentShader = `
            uniform float uTime;
            uniform vec2 uResolution;
            uniform vec2 uMouse;
            
            uniform vec3 uColorPrimary;
            uniform vec3 uColorSecondary;
            uniform vec3 uColorAccent;
            uniform vec3 uColorHighlight;

            varying vec2 vUv;

            // --- Noise Functions ---
            vec3 mod289(vec3 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
            vec4 mod289(vec4 x) { return x - floor(x * (1.0 / 289.0)) * 289.0; }
            vec4 permute(vec4 x) { return mod289(((x*34.0)+1.0)*x); }
            vec4 taylorInvSqrt(vec4 r) { return 1.79284291400159 - 0.85373472095314 * r; }

            float snoise(vec3 v) {
                const vec2 C = vec2(1.0/6.0, 1.0/3.0);
                const vec4 D = vec4(0.0, 0.5, 1.0, 2.0);
                vec3 i  = floor(v + dot(v, C.yyy));
                vec3 x0 = v - i + dot(i, C.xxx);
                vec3 g = step(x0.yzx, x0.xyz);
                vec3 l = 1.0 - g;
                vec3 i1 = min( g.xyz, l.zxy );
                vec3 i2 = max( g.xyz, l.zxy );
                vec3 x1 = x0 - i1 + C.xxx;
                vec3 x2 = x0 - i2 + C.yyy; 
                vec3 x3 = x0 - D.yyy;      
                i = mod289(i); 
                vec4 p = permute( permute( permute( 
                            i.z + vec4(0.0, i1.z, i2.z, 1.0 ))
                        + i.y + vec4(0.0, i1.y, i2.y, 1.0 )) 
                        + i.x + vec4(0.0, i1.x, i2.x, 1.0 ));
                float n_ = 1.0/7.0; 
                vec3  ns = n_ * D.wyz - D.xzx;
                vec4 j = p - 49.0 * floor(p * ns.z * ns.z); 
                vec4 x_ = floor(j * ns.z);
                vec4 y_ = floor(j - 7.0 * x_ ); 
                vec4 x = x_ *ns.x + ns.yyyy;
                vec4 y = y_ *ns.x + ns.yyyy;
                vec4 h = 1.0 - abs(x) - abs(y);
                vec4 b0 = vec4( x.xy, y.xy );
                vec4 b1 = vec4( x.zw, y.zw );
                vec4 s0 = floor(b0)*2.0 + 1.0;
                vec4 s1 = floor(b1)*2.0 + 1.0;
                vec4 sh = -step(h, vec4(0.0));
                vec4 a0 = b0.xzyw + s0.xzyw*sh.xxyy ;
                vec4 a1 = b1.xzyw + s1.xzyw*sh.zzww ;
                vec3 p0 = vec3(a0.xy,h.x);
                vec3 p1 = vec3(a0.zw,h.y);
                vec3 p2 = vec3(a1.xy,h.z);
                vec3 p3 = vec3(a1.zw,h.w);
                vec4 norm = taylorInvSqrt(vec4(dot(p0,p0), dot(p1,p1), dot(p2, p2), dot(p3,p3)));
                p0 *= norm.x;
                p1 *= norm.y;
                p2 *= norm.z;
                p3 *= norm.w;
                vec4 m = max(0.6 - vec4(dot(x0,x0), dot(x1,x1), dot(x2,x2), dot(x3,x3)), 0.0);
                m = m * m;
                return 42.0 * dot( m*m, vec4( dot(p0,x0), dot(p1,x1), 
                                            dot(p2,x2), dot(p3,x3) ) );
            }
            
            float random(vec2 st) {
                return fract(sin(dot(st.xy, vec2(12.9898,78.233))) * 43758.5453123);
            }

            void main() {
                vec2 uv = vUv;
                float aspect = uResolution.x / uResolution.y;
                uv.x *= aspect;
                
                vec2 mouse = uMouse;
                mouse.x *= aspect;
                mouse.y = 1.0 - mouse.y;
                
                float t = uTime * 0.12;
                
                // Mouse Interaction
                float d = distance(uv, mouse);
                float interaction = smoothstep(0.45, 0.0, d);
                
                // Combine distortions
                float distAmt = interaction * 0.5;

                // --- DOMAIN WARPING ---
                vec2 q = vec2(0.);
                q.x = snoise(vec3(uv, t));
                q.y = snoise(vec3(uv + vec2(1.0), t));

                vec2 r = vec2(0.);
                r.x = snoise(vec3(uv + 1.0 * q + vec2(1.7, 9.2) + 0.15*t + distAmt, t));
                r.y = snoise(vec3(uv + 1.0 * q + vec2(8.3, 2.8) + 0.126*t, t));

                float f = snoise(vec3(uv + r, t));

                // --- COLOR MIXING ---
                
                vec3 finalColor = uColorPrimary;
                
                float secondaryMix = smoothstep(0.2, 1.0, f); 
                finalColor = mix(finalColor, uColorSecondary, secondaryMix * 0.7);

                // Accent Veins
                float accentNoise = snoise(vec3(uv * 2.0 + r, t * 1.5));
                float accentMask = smoothstep(0.6, 0.65, accentNoise) * 0.2; 
                
                // React to Mouse
                accentMask += interaction * 0.4 * smoothstep(0.2, 0.7, accentNoise);
                
                finalColor = mix(finalColor, uColorAccent, clamp(accentMask, 0.0, 1.0));

                // Highlights
                float highlightMask = smoothstep(0.7, 0.95, f);
                
                finalColor = mix(finalColor, uColorHighlight, highlightMask * 0.3);

                // --- TEXTURE ---
                float grain = random(uv * uTime) * 0.13;
                finalColor += grain - 0.065;

                // Soft Vignette
                float vignette = length(vUv - 0.5);
                vec3 darkEdge = uColorPrimary * 0.4;
                finalColor = mix(finalColor, darkEdge, vignette * 0.4);

                gl_FragColor = vec4(finalColor, 1.0);
            }
        `;

        function init() {
            const container = document.getElementById("hero-canvas");
            if (!container) return;

            const scene = new THREE.Scene();
            const camera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1);
            const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: false });

            const updateSize = () => {
                const width = container.clientWidth;
                const height = container.clientHeight;
                renderer.setSize(width, height);
                uniforms.uResolution.value.set(width, height);
            };

            renderer.setPixelRatio(1);
            container.appendChild(renderer.domElement);

            const geometry = new THREE.PlaneGeometry(2, 2);
            const mousePos = new THREE.Vector2(0.5, 0.5);

            const uniforms = {
                uTime: { value: 0 },
                uResolution: { value: new THREE.Vector2(1, 1) },
                uMouse: { value: mousePos },
                uColorPrimary: { value: CONFIG.colors.primary },
                uColorSecondary: { value: CONFIG.colors.secondary },
                uColorAccent: { value: CONFIG.colors.accent },
                uColorHighlight: { value: CONFIG.colors.highlight },
            };

            const material = new THREE.ShaderMaterial({
                vertexShader,
                fragmentShader,
                uniforms,
            });
            const mesh = new THREE.Mesh(geometry, material);
            scene.add(mesh);

            const updateMouse = (x, y) => {
                const rect = container.getBoundingClientRect();
                const cx = x - rect.left;
                const cy = y - rect.top;
                mousePos.x = cx / rect.width;
                mousePos.y = cy / rect.height;
            };

            document.addEventListener("mousemove", (e) => updateMouse(e.clientX, e.clientY));
            document.addEventListener("touchmove", (e) => {
                if (e.touches.length) updateMouse(e.touches[0].clientX, e.touches[0].clientY);
            }, { passive: true });

            window.addEventListener("resize", updateSize);
            updateSize();

            let isVisible = true;
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    isVisible = entry.isIntersecting;
                });
            }, { threshold: 0 });
            observer.observe(container);

            const clock = new THREE.Clock();
            function animate() {
                requestAnimationFrame(animate);
                if (isVisible) {
                    uniforms.uTime.value = clock.getElapsedTime() * CONFIG.speed;
                    renderer.render(scene, camera);
                }
            }
            animate();
        }

        init();
    </script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#502882',
                        accent: '#8C78BE',
                        'accent-light': '#AFA0D2',
                        'soft-green': '#F3EFFF',
                        'cream': '#FAFAFF',
                    },
                    fontFamily: {
                        sans: ['Quicksand', 'sans-serif'],
                        heading: ['Bauhaus Soft', 'cursive'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Maintain custom animations */
        /* Custom Animations & Utilities */
        .fade-in-section {
            opacity: 0;
            transform: translateY(20px);
            transition: 0.8s all ease;
        }

        .fade-in-section.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Navbar Glass Transition */
        .nav-scrolled {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding-top: 1rem !important;
            padding-bottom: 1rem !important;
        }

        .nav-transparent {
            background-color: transparent;
            backdrop-filter: none;
            box-shadow: none;
            padding-top: 2rem !important;
            padding-bottom: 2rem !important;
        }

        /* Magnificent Text Mask (Inverse Filter Effect) */
        .text-magnificent {
            color: transparent;
            -webkit-text-stroke: 1px rgba(255, 255, 255, 0.8);
            position: relative;
        }

        .text-magnificent::before {
            content: attr(data-text);
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            color: white;
            opacity: 0.9;
            mix-blend-mode: overlay;
        }

        /* Stacked Gradient Blur (Adapted for Navbar) */
        .nav-blur-stack {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        .nav-blur-stack>div,
        .nav-blur-stack::before,
        .nav-blur-stack::after {
            position: absolute;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.05);
        }

        .nav-blur-stack::after {
            content: "";
            z-index: 8;
            backdrop-filter: blur(64px);
            -webkit-backdrop-filter: blur(64px);
            mask: linear-gradient(to top, rgba(0, 0, 0, 0) 87.5%, rgba(0, 0, 0, 1) 100%);
            -webkit-mask: linear-gradient(to top, rgba(0, 0, 0, 0) 87.5%, rgba(0, 0, 0, 1) 100%);
        }

        .nav-blur-stack>div:nth-of-type(6) {
            z-index: 7;
            backdrop-filter: blur(32px);
            -webkit-backdrop-filter: blur(32px);
            mask: linear-gradient(to top, rgba(0, 0, 0, 0) 75%, rgba(0, 0, 0, 1) 87.5%, rgba(0, 0, 0, 1) 100%);
            -webkit-mask: linear-gradient(to top, rgba(0, 0, 0, 0) 75%, rgba(0, 0, 0, 1) 87.5%, rgba(0, 0, 0, 1) 100%);
        }

        .nav-blur-stack>div:nth-of-type(5) {
            z-index: 6;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            mask: linear-gradient(to top, rgba(0, 0, 0, 0) 62.5%, rgba(0, 0, 0, 1) 75%, rgba(0, 0, 0, 1) 87.5%, rgba(0, 0, 0, 0) 100%);
            -webkit-mask: linear-gradient(to top, rgba(0, 0, 0, 0) 62.5%, rgba(0, 0, 0, 1) 75%, rgba(0, 0, 0, 1) 87.5%, rgba(0, 0, 0, 0) 100%);
        }

        .nav-blur-stack>div:nth-of-type(4) {
            z-index: 5;
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            mask: linear-gradient(to top, rgba(0, 0, 0, 0) 50%, rgba(0, 0, 0, 1) 62.5%, rgba(0, 0, 0, 1) 75%, rgba(0, 0, 0, 0) 87.5%);
            -webkit-mask: linear-gradient(to top, rgba(0, 0, 0, 0) 50%, rgba(0, 0, 0, 1) 62.5%, rgba(0, 0, 0, 1) 75%, rgba(0, 0, 0, 0) 87.5%);
        }

        .nav-blur-stack>div:nth-of-type(3) {
            z-index: 4;
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
            mask: linear-gradient(to top, rgba(0, 0, 0, 0) 37.5%, rgba(0, 0, 0, 1) 50%, rgba(0, 0, 0, 1) 62.5%, rgba(0, 0, 0, 0) 75%);
            -webkit-mask: linear-gradient(to top, rgba(0, 0, 0, 0) 37.5%, rgba(0, 0, 0, 1) 50%, rgba(0, 0, 0, 1) 62.5%, rgba(0, 0, 0, 0) 75%);
        }

        .nav-blur-stack>div:nth-of-type(2) {
            z-index: 3;
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            mask: linear-gradient(to top, rgba(0, 0, 0, 0) 25%, rgba(0, 0, 0, 1) 37.5%, rgba(0, 0, 0, 1) 50%, rgba(0, 0, 0, 0) 62.5%);
            -webkit-mask: linear-gradient(to top, rgba(0, 0, 0, 0) 25%, rgba(0, 0, 0, 1) 37.5%, rgba(0, 0, 0, 1) 50%, rgba(0, 0, 0, 0) 62.5%);
        }

        .nav-blur-stack>div:nth-of-type(1) {
            z-index: 2;
            backdrop-filter: blur(1px);
            -webkit-backdrop-filter: blur(1px);
            mask: linear-gradient(to top, rgba(0, 0, 0, 0) 12.5%, rgba(0, 0, 0, 1) 25%, rgba(0, 0, 0, 1) 37.5%, rgba(0, 0, 0, 0) 50%);
            -webkit-mask: linear-gradient(to top, rgba(0, 0, 0, 0) 12.5%, rgba(0, 0, 0, 1) 25%, rgba(0, 0, 0, 1) 37.5%, rgba(0, 0, 0, 0) 50%);
        }

        .nav-blur-stack::before {
            content: "";
            z-index: 1;
            backdrop-filter: blur(0.5px);
            -webkit-backdrop-filter: blur(0.5px);
            mask: linear-gradient(to top, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 12.5%, rgba(0, 0, 0, 1) 25%, rgba(0, 0, 0, 0) 37.5%);
            -webkit-mask: linear-gradient(to top, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 1) 12.5%, rgba(0, 0, 0, 1) 25%, rgba(0, 0, 0, 0) 37.5%);
        }
    </style>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;700&family=Quicksand:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_path; ?>style.css">
    <style>
        /* Purple theme CSS variables override */
        :root {
            --color-primary: #502882;
            --color-primary-light: #6A3FA3;
            --color-accent: #8C78BE;
            --color-accent-hover: #AFA0D2;
            --color-bg-light: #FAFAFF;
            --color-bg-subtle: #F3EFFF;
            --color-text-main: #2A1A3F;
            --color-text-muted: #6A5C7E;
        }
    </style>
    <script src="<?php echo $base_path; ?>script.js" defer></script>
    <!-- Google reCAPTCHA -->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <!-- Global JSON-LD Schema for Medical Clinic & WebSite -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@graph": [
        {
          "@type": "WebSite",
          "@id": "https://tranquilmindsmentalhealth.com/#website",
          "url": "https://tranquilmindsmentalhealth.com/",
          "name": "Tranquil Minds Mental Health",
          "publisher": {
            "@id": "https://tranquilmindsmentalhealth.com/#clinic"
          }
        },
        {
          "@type": ["MedicalClinic", "LocalBusiness"],
          "@id": "https://tranquilmindsmentalhealth.com/#clinic",
          "name": "Tranquil Minds Mental Health",
          "url": "https://tranquilmindsmentalhealth.com/",
          "logo": "https://tranquilmindsmentalhealth.com/assets/logo/Tranquil-logo.png",
          "image": "https://tranquilmindsmentalhealth.com/assets/home/tranquil-main-image-home.webp",
          "telephone": "+16124298280",
          "email": "roxannedpmhnp@gmail.com",
          "priceRange": "$$",
          "description": "Board-certified psychiatric care, FDA-cleared NeuroStar® TMS therapy, medication management, psychotherapy, and Creyos cognitive testing in Monticello, MN.",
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
          ],
          "medicalSpecialty": ["Psychiatric", "MentalHealth"],
          "availableService": [
            {
              "@type": "MedicalTherapy",
              "name": "NeuroStar® Transcranial Magnetic Stimulation (TMS)",
              "url": "https://tranquilmindsmentalhealth.com/neurostar-tms"
            },
            {
              "@type": "MedicalTherapy",
              "name": "Psychiatric Medication Management",
              "url": "https://tranquilmindsmentalhealth.com/medication-management"
            },
            {
              "@type": "MedicalTherapy",
              "name": "Psychotherapy",
              "url": "https://tranquilmindsmentalhealth.com/psychotherapy"
            },
            {
              "@type": "MedicalTest",
              "name": "Creyos Cognitive & ADHD Assessment",
              "url": "https://tranquilmindsmentalhealth.com/creyos"
            }
          ],
          "areaServed": [
            {"@type": "City", "name": "Monticello"},
            {"@type": "City", "name": "Buffalo"},
            {"@type": "City", "name": "Elk River"},
            {"@type": "City", "name": "Big Lake"},
            {"@type": "City", "name": "St. Michael"},
            {"@type": "City", "name": "Albertville"},
            {"@type": "City", "name": "Maple Grove"},
            {"@type": "City", "name": "St. Cloud"},
            {"@type": "AdministrativeArea", "name": "Wright County, MN"},
            {"@type": "AdministrativeArea", "name": "Central Minnesota"}
          ],
          "founder": {
            "@type": "Person",
            "name": "Roxanne DoBrava",
            "jobTitle": "Psychiatric Mental Health Nurse Practitioner",
            "honorificSuffix": "APRN-CNP, PMHNP-BC"
          },
          "sameAs": [
            "https://www.facebook.com/profile.php?id=61578578013711",
            "https://www.linkedin.com/company/108127235/",
            "https://www.alignable.com/monticello-mn/tranquil-minds-mental-health"
          ]
        }
      ]
    }
    </script>
    
    <!-- Page-Specific JSON-LD Schema (if defined) -->
    <?php if (isset($page_schema)) { echo $page_schema; } ?>
    <?php if (isset($extra_head)) { echo $extra_head; } ?>
</head>

<body>
    <?php if (empty($hide_nav)): ?>
    <!-- Navbar (Split Pill Design with Mega Menu) -->
    <nav id="main-nav"
        class="fixed w-full top-0 px-6 md:px-10 lg:px-16 py-6 flex justify-between items-start z-50 transition-all duration-500 bg-transparent group/nav">

        <!-- Navbar Background Layer (Stacked Gradient Blur) -->
        <div id="nav-bg"
            class="absolute inset-0 w-full h-full -z-10 transition-opacity duration-500 opacity-0 pointer-events-none">
            <div class="nav-blur-stack">
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
                <div></div>
            </div>
        </div>

        <!-- Pill 1: Logo -->
        <div class="bg-white/90 backdrop-blur-md shadow-lg rounded-full pl-2 pr-5 py-2 flex items-center gap-3 cursor-pointer transition-transform hover:scale-105 relative z-50"
            onclick="window.scrollTo(0,0)">
            <img src="<?php echo $base_path; ?>assets/logo/Tranquil-logo.png"
                alt="Tranquil Minds Mental Health Logo" class="h-10">
            <span class="font-bold text-primary text-lg tracking-wide hidden sm:block" style="font-family: 'Bauhaus Soft', sans-serif;">Tranquil Minds</span>
        </div>

        <!-- Pill 2: Mega Menu & Actions -->
        <div class="bg-white/90 backdrop-blur-md shadow-lg rounded-full px-2 py-2 flex items-center relative z-50">

            <!-- Desktop Mega Menu -->
            <ul id="nav-menu"
                class="hidden lg:flex items-center gap-2 font-medium text-sm tracking-wide text-primary px-4">

                <!-- Home -->
                <li><a href="<?php echo $base_path ?: './'; ?>"
                        class="px-4 py-2 rounded-full hover:bg-primary/5 hover:text-accent transition-all duration-300">Home</a>
                </li>

                <!-- About -->
                <li class="group relative">
                    <button
                        class="px-4 py-2 rounded-full hover:bg-primary/5 hover:text-accent transition-all duration-300 flex items-center gap-1 group-hover:bg-primary/5 group-hover:text-accent relative z-50">
                        About <svg class="w-3 h-3 transition-transform group-hover:rotate-180 opacity-50" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                    <!-- Dropdown (Right Aligned to Pill) -->
                    <div
                        class="absolute right-0 top-full mt-6 w-64 bg-white/90 backdrop-blur-[40px] rounded-3xl shadow-[0_50px_100px_-20px_rgba(42,54,30,0.15)] border border-white/40 p-2 opacity-0 invisible translate-y-4 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 ease-out origin-top-right z-40 overflow-hidden">
                        <div class="absolute -top-10 left-0 w-full h-10 bg-transparent"></div>

                        <div class="grid grid-cols-1">
                            <a href="<?php echo $base_path; ?>about"
                                class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <div
                                    class="w-10 h-10 rounded-full bg-primary/5 flex items-center justify-center text-primary group-hover/item:bg-accent group-hover/item:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-base font-bold text-primary">About Us</span>
                                    <span class="text-xs text-gray-400">Our story & mission</span>
                                </div>
                            </a>
                            <a href="<?php echo $base_path; ?>about#team"
                                class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <div
                                    class="w-10 h-10 rounded-full bg-primary/5 flex items-center justify-center text-primary group-hover/item:bg-accent group-hover/item:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <span class="block text-base font-bold text-primary">Our Team</span>
                                    <span class="text-xs text-gray-400">Meet the experts</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </li>

                <!-- Services (Epic) -->
                <li class="group ">
                    <button
                        class="px-4 py-2 rounded-full hover:bg-primary/5 hover:text-accent transition-all duration-300 flex items-center gap-1 group-hover:bg-primary/5 group-hover:text-accent relative z-50">
                        Services <svg class="w-3 h-3 transition-transform group-hover:rotate-180 opacity-50" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <!-- Mega Menu (Right Aligned) -->
                    <div
                        class="absolute right-0 top-full mt-6 w-[90vw] max-w-4xl bg-white/95 backdrop-blur-[50px] rounded-[3rem] shadow-[0_50px_100px_-20px_rgba(42,54,30,0.15)] border border-white/40 p-3 opacity-0 invisible translate-y-6 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-500 ease-out origin-top-right z-40 overflow-hidden">
                        <div class="absolute -top-10 left-0 w-full h-10 bg-transparent"></div>

                        <div class="flex flex-col md:flex-row h-[400px]">
                            <!-- Left: Navigation List -->
                            <div class="w-full md:w-1/3 p-6 flex flex-col gap-2">
                                <h4 class="px-4 text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Clinical
                                    Services</h4>

                                <a href="<?php echo $base_path; ?>neurostar-tms"
                                    class="group/item flex items-center justify-between p-4 rounded-3xl bg-primary/5 hover:bg-primary text-primary hover:text-white transition-all duration-300">
                                    <span class="font-semibold text-base">Neurostar® TMS</span>
                                    <svg class="w-5 h-5 opacity-0 group-hover/item:opacity-100 -translate-x-2 group-hover/item:translate-x-0 transition-all"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                                <a href="<?php echo $base_path; ?>medication-management"
                                    class="group/item flex items-center justify-between p-4 rounded-3xl bg-transparent hover:bg-primary text-gray-600 hover:text-white transition-all duration-300">
                                    <span class="font-semibold text-base">Medication Management</span>
                                    <svg class="w-5 h-5 opacity-0 group-hover/item:opacity-100 -translate-x-2 group-hover/item:translate-x-0 transition-all"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                                <a href="<?php echo $base_path; ?>psychotherapy"
                                    class="group/item flex items-center justify-between p-4 rounded-3xl bg-transparent hover:bg-primary text-gray-600 hover:text-white transition-all duration-300">
                                    <span class="font-semibold text-base">Psychotherapy</span>
                                    <svg class="w-5 h-5 opacity-0 group-hover/item:opacity-100 -translate-x-2 group-hover/item:translate-x-0 transition-all"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>

                            <!-- Right: Feature Spotlight -->
                            <div
                                class="flex-1 bg-[#2A163F] rounded-[2.5rem] relative overflow-hidden flex items-end p-10 m-2 group/card">
                                <div
                                    class="absolute top-0 right-0 w-[500px] h-[500px] bg-accent rounded-full blur-[150px] opacity-20 translate-x-1/2 -translate-y-1/2 group-hover/card:opacity-30 transition-opacity duration-700">
                                </div>
                                <div
                                    class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-[#6A3FA3] rounded-full blur-[100px] opacity-20 -translate-x-1/2 translate-y-1/2">
                                </div>

                                <div class="relative z-10 text-white max-w-md">
                                    <div
                                        class="inline-block px-3 py-1 rounded-full border border-white/20 text-[10px] font-bold uppercase tracking-widest mb-4 bg-white/5 backdrop-blur-sm">
                                        Featured Treatment</div>
                                    <h3 class="text-4xl md:text-5xl font-heading mb-4 leading-none text-gray-200">Awaken
                                        Your<br><span class="text-accent">Potential</span></h3>
                                    <p class="text-white/60 text-sm mb-8 leading-relaxed">
                                        Transcranial Magnetic Stimulation (TMS) is a revolution in mental
                                        health care.
                                        Non-invasive, drug-free, and effective.
                                    </p>
                                    <a href="<?php echo $base_path; ?>neurostar-tms"
                                        class="inline-flex items-center gap-3 px-8 py-4 bg-white text-primary rounded-full font-bold hover:gap-5 transition-all duration-300">
                                        Explore Neurostar® TMS
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                 d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- TMS Therapy -->
                <li class="group relative">
                    <button
                        class="px-4 py-2 rounded-full hover:bg-primary/5 hover:text-accent transition-all duration-300 flex items-center gap-1 group-hover:bg-primary/5 group-hover:text-accent relative z-50">
                        TMS Therapy <svg class="w-3 h-3 transition-transform group-hover:rotate-180 opacity-50" fill="none"
                            stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>

                    <!-- Dropdown -->
                    <div
                        class="absolute right-0 top-full mt-6 w-72 bg-white/90 backdrop-blur-[40px] rounded-3xl shadow-[0_50px_100px_-20px_rgba(42,54,30,0.15)] border border-white/40 p-2 opacity-0 invisible translate-y-4 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 ease-out origin-top-right z-40 overflow-hidden">
                        <div class="absolute -top-10 left-0 w-full h-10 bg-transparent"></div>

                        <div class="grid grid-cols-1">
                            <a href="<?php echo $base_path; ?>what-is-tms-therapy"
                                class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <div class="w-10 h-10 rounded-full bg-primary/5 flex items-center justify-center text-primary group-hover/item:bg-accent group-hover/item:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                </div>
                                <div>
                                    <span class="block text-base font-bold text-primary">What Is TMS Therapy?</span>
                                    <span class="text-xs text-gray-400">The science &amp; how it works</span>
                                </div>
                            </a>
                            <a href="<?php echo $base_path; ?>tms-adolescents"
                                class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <div class="w-10 h-10 rounded-full bg-primary/5 flex items-center justify-center text-primary group-hover/item:bg-accent group-hover/item:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z M12 14l6.16-3.42a12 12 0 01.84 4.42c0 1.657-3.134 3-7 3s-7-1.343-7-3a12 12 0 01.84-4.42L12 14z"></path></svg>
                                </div>
                                <div>
                                    <span class="block text-base font-bold text-primary">TMS for Adolescents</span>
                                    <span class="text-xs text-gray-400">Ages 15+</span>
                                </div>
                            </a>
                            <a href="<?php echo $base_path; ?>tms-adults"
                                class="flex items-center gap-4 p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <div class="w-10 h-10 rounded-full bg-primary/5 flex items-center justify-center text-primary group-hover/item:bg-accent group-hover/item:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <div>
                                    <span class="block text-base font-bold text-primary">TMS for Adults</span>
                                    <span class="text-xs text-gray-400">Depression, anxiety &amp; OCD</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </li>

                <!-- Conditions (Ultra Wide) -->
                <li class="group ">
                    <button
                        class="px-4 py-2 rounded-full hover:bg-primary/5 hover:text-accent transition-all duration-300 flex items-center gap-1 group-hover:bg-primary/5 group-hover:text-accent relative z-50">
                        Conditions <svg class="w-3 h-3 transition-transform group-hover:rotate-180 opacity-50"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>

                      <!-- Mega Menu (Right Aligned) -->
                    <div
                        class="absolute right-0 top-full mt-6 w-[95vw] max-w-5xl bg-white/95 backdrop-blur-[50px] rounded-[3rem] shadow-[0_50px_100px_-20px_rgba(42,54,30,0.15)] border border-white/40 p-10 opacity-0 invisible translate-y-6 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-500 ease-out origin-top-right z-40">
                        <div class="absolute -top-10 left-0 w-full h-10 bg-transparent"></div>

                        <div class="flex gap-12">

                            <!-- Sidebar -->
                            <div
                                class="w-64 flex-shrink-0 flex flex-col justify-between border-r border-primary/5 pr-8">
                                <div>
                                    <h3 class="text-4xl text-primary font-heading mb-4">Find<br>Relief</h3>
                                    <p class="text-sm text-gray-500 leading-relaxed mb-6">
                                        Evidence-based treatments tailored to your unique brain and biology.
                                    </p>
                                </div>
                                <a href="<?php echo $base_path; ?>conditions" class="group/link flex items-center gap-2 text-accent font-bold text-sm">
                                    <span
                                        class="border-b border-accent/30 group-hover/link:border-accent transition-colors">View
                                        All Conditions</span>
                                    <svg class="w-4 h-4 transition-transform group-hover/link:translate-x-1" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    </svg>
                                </a>
                            </div>

                            <!-- Grid -->
                            <?php
                            // Conditions mega-menu — the 9 headline conditions only.
                            // The full list lives in conditions.php, reachable via "View All Conditions".
                            $nav_condition_groups = [
                                [
                                    'label' => 'Mood Disorders',
                                    'icon'  => 'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
                                    'items' => [
                                        ['Depression', 'depression', 'Major Depressive Disorder'],
                                        ['Treatment-Resistant Depression', 'treatment-resistant-depression', 'When antidepressants haven&rsquo;t worked'],
                                        ['Bipolar Disorder', 'bipolar', 'Mood stabilization &amp; support'],
                                    ],
                                ],
                                [
                                    'label' => 'Anxiety &amp; Trauma',
                                    'icon'  => 'M13 10V3L4 14h7v7l9-11h-7z',
                                    'items' => [
                                        ['Anxiety', 'anxiety', 'Generalized &amp; Social Anxiety'],
                                        ['OCD', 'ocd', 'Obsessive-Compulsive Disorder'],
                                        ['PTSD', 'ptsd', 'Post-Traumatic Stress recovery'],
                                    ],
                                ],
                                [
                                    'label' => 'Focus &amp; Wellness',
                                    'icon'  => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
                                    'items' => [
                                        ['ADHD / ADD', 'adhd', 'Focus &amp; cognitive enhancement'],
                                        ['Adolescent Mental Health', 'adolescent-mental-health', 'Specialized teen &amp; family support'],
                                        ['Sleep Disorders', 'sleep-disorders', 'Restoring restful sleep'],
                                    ],
                                ],
                            ];
                            ?>
                            <div class="flex-1 grid grid-cols-3 gap-8">
                                <?php foreach ($nav_condition_groups as $g): ?>
                                <div class="space-y-6">
                                    <div class="flex items-center gap-3 pb-4 border-b border-primary/5">
                                        <div
                                            class="w-8 h-8 rounded-full bg-accent/10 flex items-center justify-center text-accent">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="<?php echo $g['icon']; ?>"></path>
                                            </svg>
                                        </div>
                                        <span
                                            class="font-bold tracking-widest uppercase text-xs text-primary/60"><?php echo $g['label']; ?></span>
                                    </div>
                                    <div class="space-y-4">
                                        <?php foreach ($g['items'] as $it): ?>
                                        <a href="<?php echo $base_path . $it[1]; ?>" class="block group/item">
                                            <div
                                                class="text-lg font-bold text-primary group-hover/item:text-accent transition-colors">
                                                <?php echo $it[0]; ?></div>
                                            <div
                                                class="text-xs text-gray-400 group-hover/item:text-gray-600 transition-colors">
                                                <?php echo $it[2]; ?></div>
                                        </a>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </li>

                <!-- Locations (Right Aligned) -->
                <li class="group relative">
                    <button
                        class="px-4 py-2 rounded-full hover:bg-primary/5 hover:text-accent transition-all duration-300 flex items-center gap-1 group-hover:bg-primary/5 group-hover:text-accent relative z-50">
                        Locations <svg class="w-3 h-3 transition-transform group-hover:rotate-180 opacity-50"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <!-- Dropdown Panel -->
                    <div
                        class="absolute right-0 top-full mt-6 w-80 bg-white/95 backdrop-blur-[40px] rounded-3xl shadow-[0_50px_100px_-20px_rgba(42,54,30,0.15)] border border-white/40 p-3 opacity-0 invisible translate-y-4 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 ease-out origin-top-right z-40 overflow-hidden">
                        <div class="absolute -top-10 left-0 w-full h-10 bg-transparent"></div>

                        <div class="p-2 border-b border-primary/5 mb-1">
                            <a href="<?php echo $base_path; ?>locations" class="flex items-center justify-between font-bold text-sm text-primary hover:text-accent transition-colors">
                                <span>All Service Areas</span>
                                <span class="text-xs text-accent">View Hub &rarr;</span>
                            </a>
                        </div>

                        <div class="grid grid-cols-1 divide-y divide-primary/5 max-h-[360px] overflow-y-auto">
                            <a href="<?php echo $base_path; ?>tms-therapy-near-me"
                                class="flex items-center justify-between p-3 rounded-xl hover:bg-primary/5 transition-colors group/item">
                                <div>
                                    <span class="block text-sm font-bold text-primary group-hover/item:text-accent transition-colors">TMS Therapy Near Me</span>
                                    <span class="text-[11px] text-gray-400">Clinic finder &amp; radius guide</span>
                                </div>
                            </a>
                            <a href="<?php echo $base_path; ?>tms-therapy-buffalo-mn"
                                class="flex items-center justify-between p-3 rounded-xl hover:bg-primary/5 transition-colors group/item">
                                <div>
                                    <span class="block text-sm font-bold text-primary group-hover/item:text-accent transition-colors">Buffalo, MN</span>
                                    <span class="text-[11px] text-gray-400">10 mins via MN-25 N</span>
                                </div>
                            </a>
                            <a href="<?php echo $base_path; ?>tms-therapy-elk-river-mn"
                                class="flex items-center justify-between p-3 rounded-xl hover:bg-primary/5 transition-colors group/item">
                                <div>
                                    <span class="block text-sm font-bold text-primary group-hover/item:text-accent transition-colors">Elk River, MN</span>
                                    <span class="text-[11px] text-gray-400">15 mins via US-10 W</span>
                                </div>
                            </a>
                            <a href="<?php echo $base_path; ?>tms-therapy-big-lake-mn"
                                class="flex items-center justify-between p-3 rounded-xl hover:bg-primary/5 transition-colors group/item">
                                <div>
                                    <span class="block text-sm font-bold text-primary group-hover/item:text-accent transition-colors">Big Lake, MN</span>
                                    <span class="text-[11px] text-gray-400">5 mins across river bridge</span>
                                </div>
                            </a>
                            <a href="<?php echo $base_path; ?>tms-therapy-st-michael-albertville-mn"
                                class="flex items-center justify-between p-3 rounded-xl hover:bg-primary/5 transition-colors group/item">
                                <div>
                                    <span class="block text-sm font-bold text-primary group-hover/item:text-accent transition-colors">STMA (St. Michael &amp; Albertville)</span>
                                    <span class="text-[11px] text-gray-400">10 mins west on I-94</span>
                                </div>
                            </a>
                            <a href="<?php echo $base_path; ?>tms-therapy-maple-grove-mn"
                                class="flex items-center justify-between p-3 rounded-xl hover:bg-primary/5 transition-colors group/item">
                                <div>
                                    <span class="block text-sm font-bold text-primary group-hover/item:text-accent transition-colors">Maple Grove, MN</span>
                                    <span class="text-[11px] text-gray-400">20 mins west on I-94</span>
                                </div>
                            </a>
                            <a href="<?php echo $base_path; ?>tms-therapy-st-cloud-mn"
                                class="flex items-center justify-between p-3 rounded-xl hover:bg-primary/5 transition-colors group/item">
                                <div>
                                    <span class="block text-sm font-bold text-primary group-hover/item:text-accent transition-colors">St. Cloud, MN</span>
                                    <span class="text-[11px] text-gray-400">24 mins southeast on I-94</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </li>

                <!-- Resources (Right Aligned) -->
                <li class="group relative">
                    <button
                        class="px-4 py-2 rounded-full hover:bg-primary/5 hover:text-accent transition-all duration-300 flex items-center gap-1 group-hover:bg-primary/5 group-hover:text-accent relative z-50">
                        Resources <svg class="w-3 h-3 transition-transform group-hover:rotate-180 opacity-50"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                        </svg>
                    </button>
                    <!-- Dropdown Panel -->
                    <div
                        class="absolute right-0 top-full mt-6 w-64 bg-white/90 backdrop-blur-[40px] rounded-3xl shadow-[0_50px_100px_-20px_rgba(42,54,30,0.15)] border border-white/40 p-2 opacity-0 invisible translate-y-4 group-hover:opacity-100 group-hover:visible group-hover:translate-y-0 transition-all duration-300 ease-out origin-top-right z-40 overflow-hidden">
                        <div class="absolute -top-10 left-0 w-full h-10 bg-transparent"></div>

                        <div class="grid grid-cols-1">
                            <a href="<?php echo $base_path; ?>testimonials"
                                class="flex items-center justify-between p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <span class="font-bold text-primary">Testimonials</span>
                                <svg class="w-4 h-4 text-gray-300 group-hover/item:text-accent transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            <a href="<?php echo $base_path; ?>blog/"
                                class="flex items-center justify-between p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <span class="font-bold text-primary">Our Blog</span>
                                <svg class="w-4 h-4 text-gray-300 group-hover/item:text-accent transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            <a href="<?php echo $base_path; ?>depression-assessment"
                                class="flex items-center justify-between p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <span class="font-bold text-primary">Depression Self-Test</span>
                                <svg class="w-4 h-4 text-gray-300 group-hover/item:text-accent transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            <a href="<?php echo $base_path; ?>faq"
                                class="flex items-center justify-between p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <span class="font-bold text-primary">Global FAQ</span>
                                <svg class="w-4 h-4 text-gray-300 group-hover/item:text-accent transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            <a href="<?php echo $base_path; ?>creyos"
                                class="flex items-center justify-between p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <span class="font-bold text-primary">Cognitive Testing</span>
                                <svg class="w-4 h-4 text-gray-300 group-hover/item:text-accent transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                            <a href="<?php echo $base_path; ?>insurance"
                                class="flex items-center justify-between p-4 rounded-2xl hover:bg-white/60 transition-colors group/item">
                                <span class="font-bold text-primary">Insurance</span>
                                <svg class="w-4 h-4 text-gray-300 group-hover/item:text-accent transition-colors"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </li>
            </ul>

            <!-- Book Now Button -->
            <a href="<?php echo empty($hide_contact) ? '#contact' : $base_path . 'contact'; ?>" id="nav-cta"
                class="px-5 py-2.5 bg-primary text-white rounded-full font-bold hover:bg-accent transition-all text-sm duration-300 shadow-md flex items-center gap-2 ml-2 hover:scale-105 active:scale-95 whitespace-nowrap">
                <span>Free Consult</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3">
                    </path>
                </svg>
            </a>

            <!-- Mobile Hamburger (Inside the pill) -->
            <div id="nav-hamburger" role="button" tabindex="0" aria-label="Open menu" aria-expanded="false"
                aria-controls="mobile-menu-overlay"
                class="lg:hidden flex flex-col gap-1.5 cursor-pointer group px-4 py-2 relative z-[70]">
                <span
                    class="line w-6 h-0.5 bg-primary transition-all duration-300 group-hover:w-4 ml-auto origin-right"></span>
                <span
                    class="line w-4 h-0.5 bg-primary transition-all duration-300 group-hover:w-6 ml-auto origin-right"></span>
                <span
                    class="line w-5 h-0.5 bg-primary transition-all duration-300 group-hover:w-5 ml-auto origin-right"></span>
            </div>
        </div>

        <!-- Full Screen Mobile Menu Overlay -->
        <div id="mobile-menu-overlay"
            class="fixed inset-0 w-full bg-[#1E0F2E] z-[60] flex flex-col px-8 py-24 transition-transform duration-700 lg:hidden overflow-y-auto overscroll-contain">

            <!-- Menu Bar: brand + close. Fixed inside the overlay so it stays put while the menu scrolls. -->
            <div class="fixed top-6 left-8 right-6 z-50 flex items-center justify-between gap-4">
                <a href="<?php echo $base_path ?: './'; ?>" class="flex items-center gap-2.5 group/brand">
                    <img src="<?php echo $base_path; ?>assets/logo/Tranquil-logo.png" alt="Tranquil Minds Mental Health"
                        class="h-10 w-auto object-contain filter brightness-0 invert">
                    <span class="font-heading text-white text-lg tracking-wide group-hover/brand:text-accent-light transition-colors">Tranquil
                        Minds</span>
                </a>
                <button id="mobile-menu-close" aria-label="Close menu"
                    class="p-2 text-white/50 hover:text-white transition-colors flex-shrink-0">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>
            </div>

            <!-- Abstract Background Decorations -->
            <div
                class="absolute top-0 right-0 w-[500px] h-[500px] bg-accent rounded-full blur-[150px] opacity-10 translate-x-1/2 -translate-y-1/2">
            </div>
            <div
                class="absolute bottom-0 left-0 w-[300px] h-[300px] bg-white rounded-full blur-[100px] opacity-5 -translate-x-1/2 translate-y-1/2">
            </div>

            <!-- Scrollable content (auto margins centre it without clipping) -->
            <div class="relative z-10 w-full my-auto">

            <?php
            // Mobile menu mirrors the desktop nav. Conditions reuses
            // $nav_condition_groups from the desktop mega menu above so the two
            // lists cannot drift apart.
            $nav_mobile_sections = [
                'About' => [
                    ['About Us', 'about', 'Our story &amp; mission'],
                    ['Our Team', 'about#team', 'Meet the experts'],
                ],
                'Services' => [
                    ['Neurostar&reg; TMS', 'neurostar-tms', ''],
                    ['Medication Management', 'medication-management', ''],
                    ['Psychotherapy', 'psychotherapy', ''],
                ],
                'TMS Therapy' => [
                    ['What Is TMS Therapy?', 'what-is-tms-therapy', 'The science &amp; how it works'],
                    ['TMS for Adolescents', 'tms-adolescents', 'Ages 15+'],
                    ['TMS for Adults', 'tms-adults', 'Depression, anxiety &amp; OCD'],
                ],
                'Locations' => [
                    ['All Service Areas & Locations', 'locations', 'Master community directory'],
                    ['TMS Therapy Near Me', 'tms-therapy-near-me', 'Local clinic finder & radius guide'],
                    ['Buffalo, MN', 'tms-therapy-buffalo-mn', '10 mins away via MN-25 N'],
                    ['Elk River, MN', 'tms-therapy-elk-river-mn', '15 mins away via US-10 W'],
                    ['Big Lake, MN', 'tms-therapy-big-lake-mn', '5 mins across river bridge'],
                    ['St. Michael & Albertville', 'tms-therapy-st-michael-albertville-mn', '10 mins west on I-94'],
                    ['Maple Grove, MN', 'tms-therapy-maple-grove-mn', '20 mins west on I-94'],
                    ['St. Cloud, MN', 'tms-therapy-st-cloud-mn', '24 mins southeast on I-94'],
                ],
            ];
            $nav_mobile_resources = [
                ['Testimonials', 'testimonials'],
                ['Our Blog', 'blog/'],
                ['Depression Self-Test', 'depression-assessment'],
                ['Global FAQ', 'faq'],
                ['Cognitive Testing', 'creyos'],
                ['Insurance', 'insurance'],
            ];
            $nav_delay = 100;
            $nav_next_delay = function () use (&$nav_delay) { $d = $nav_delay; $nav_delay += 60; return $d; };

            $nav_top_class = 'mobile-link opacity-0 translate-y-8 transition-all duration-300 flex items-center justify-between gap-4 py-4 text-3xl font-heading text-white/60 hover:text-white cursor-pointer list-none select-none';
            $nav_sub_class = 'block py-2 text-white/70 hover:text-white transition-colors';
            $nav_chevron   = '<svg class="acc-chevron w-5 h-5 flex-shrink-0 opacity-40 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>';
            ?>

            <!-- Links Container (accordions mirror the desktop dropdowns) -->
            <div class="flex flex-col divide-y divide-white/10 border-y border-white/10">

                <!-- Home -->
                <a href="<?php echo $base_path ?: './'; ?>" class="<?php echo $nav_top_class; ?>"
                    style="transition-delay: <?php echo $nav_next_delay(); ?>ms;">Home</a>

                <?php foreach ($nav_mobile_sections as $label => $items): ?>
                <details class="mobile-acc">
                    <summary class="<?php echo $nav_top_class; ?>"
                        style="transition-delay: <?php echo $nav_next_delay(); ?>ms;">
                        <?php echo $label; ?>
                        <?php echo $nav_chevron; ?>
                    </summary>
                    <div class="pb-5 pl-1 flex flex-col">
                        <?php foreach ($items as $it): ?>
                        <a href="<?php echo $base_path . $it[1]; ?>" class="<?php echo $nav_sub_class; ?>">
                            <span class="block text-base font-bold"><?php echo $it[0]; ?></span>
                            <?php if ($it[2]): ?>
                            <span class="block text-xs text-white/40"><?php echo $it[2]; ?></span>
                            <?php endif; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </details>
                <?php endforeach; ?>

                <!-- Conditions -->
                <details class="mobile-acc">
                    <summary class="<?php echo $nav_top_class; ?>"
                        style="transition-delay: <?php echo $nav_next_delay(); ?>ms;">
                        Conditions
                        <?php echo $nav_chevron; ?>
                    </summary>
                    <div class="pb-5 pl-1 flex flex-col gap-5">
                        <?php foreach ($nav_condition_groups as $g): ?>
                        <div>
                            <div class="text-[11px] font-bold uppercase tracking-widest text-accent/70 mb-1.5">
                                <?php echo $g['label']; ?>
                            </div>
                            <?php foreach ($g['items'] as $it): ?>
                            <a href="<?php echo $base_path . $it[1]; ?>" class="<?php echo $nav_sub_class; ?>">
                                <span class="block text-base font-bold"><?php echo $it[0]; ?></span>
                                <span class="block text-xs text-white/40"><?php echo $it[2]; ?></span>
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <?php endforeach; ?>
                        <a href="<?php echo $base_path; ?>conditions"
                            class="inline-flex items-center gap-2 text-accent font-bold text-sm hover:text-accent-light transition-colors">
                            View All Conditions
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                        </a>
                    </div>
                </details>

                <!-- Resources -->
                <details class="mobile-acc">
                    <summary class="<?php echo $nav_top_class; ?>"
                        style="transition-delay: <?php echo $nav_next_delay(); ?>ms;">
                        Resources
                        <?php echo $nav_chevron; ?>
                    </summary>
                    <div class="pb-5 pl-1 flex flex-col">
                        <?php foreach ($nav_mobile_resources as $it): ?>
                        <a href="<?php echo $base_path . $it[1]; ?>" class="<?php echo $nav_sub_class; ?>">
                            <span class="block text-base font-bold"><?php echo $it[0]; ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </details>
            </div>

            <!-- Consult CTA (mirrors the desktop pill button) -->
            <a href="<?php echo $base_path; ?>contact"
                class="mobile-link opacity-0 translate-y-8 transition-all duration-300 mt-8 flex items-center justify-center gap-2 w-full py-4 bg-accent text-white rounded-full font-bold hover:bg-accent-light"
                style="transition-delay: <?php echo $nav_next_delay(); ?>ms;">
                Consult
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                </svg>
            </a>

            <!-- Footer Info in Menu -->
            <div class="mt-10 pt-8 border-t border-white/10 opacity-0 translate-y-8 mobile-footer"
                style="transition-delay: 600ms;">
                <p class="text-white/40 text-sm mb-3">
                    154 East Broadway Street Suite 2<br>
                    Monticello, MN 55362
                </p>
                <div class="text-white/60 text-sm mb-4 flex flex-col gap-1.5">
                    <a href="tel:+16124298280" class="hover:text-accent transition-colors">612-429-8280</a>
                    <span class="text-xs text-white/40">855-239-8566 (Fax)</span>
                    <a href="mailto:roxannedpmhnp@gmail.com" class="text-xs text-white/40 hover:text-accent transition-colors break-all">roxannedpmhnp@gmail.com</a>
                </div>
                <div class="flex gap-4">
                    <a href="https://www.facebook.com/profile.php?id=61578578013711&amp;sk=directory_travel" target="_blank" rel="noopener" aria-label="Facebook"
                        class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-white/60 hover:bg-accent hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/company/108127235/" target="_blank" rel="noopener" aria-label="LinkedIn"
                        class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-white/60 hover:bg-accent hover:text-white transition-all">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="https://www.alignable.com/monticello-mn/tranquil-minds-mental-health?user=17134350" target="_blank" rel="noopener" aria-label="Alignable"
                        class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-white/60 hover:bg-accent hover:text-white transition-all">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor"><text x="12" y="18" text-anchor="middle" font-family="'Quicksand', sans-serif" font-weight="800" font-size="18">a</text></svg>
                    </a>
                </div>
            </div>

            </div>
        </div>
    </nav>
    <?php endif; ?>
