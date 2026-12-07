
document.addEventListener("DOMContentLoaded", () => {

    if (typeof gsap === "undefined") {
        console.error("GSAP is not loaded.");
        return;
    }

    gsap.registerPlugin(ScrollTrigger);

    const hero = document.querySelector(".miffa-hero");
    if (!hero) return;

    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    if (reduceMotion) return;

    const q = (selector) => hero.querySelector(selector);

    const eyebrow = q(".miffa-hero-eyebrow");
    const titleLines = hero.querySelectorAll(".title-line");
    const description = q(".miffa-hero-description");
    const actions = q(".miffa-hero-actions");
    const bottomLine = q(".miffa-hero-bottom-line");

    const illustration = q(".miffa-main-illustration");
    const decoration = q(".miffa-floating-decoration");
    const rating = q(".miffa-rating-card");
    const floatingLabel = q(".miffa-floating-label");

    const orbits = hero.querySelectorAll(".visual-orbit");
    const glow = q(".visual-glow");

    // ==========================================
    // INITIAL STATES
    // ==========================================

    gsap.set(
        [eyebrow, ...titleLines, description, bottomLine],
        { opacity: 0, y: 35 }
    );

    gsap.set(actions, { opacity: 0 });

    gsap.set(illustration, {
        opacity: 0,
        x: 130,
        scale: 0.75,
        rotation: -7
    });

    gsap.set(decoration, {
        opacity: 0,
        scale: 0,
        rotation: -35
    });

    gsap.set(rating, {
        opacity: 0,
        x: -50,
        scale: 0.8
    });

    gsap.set(floatingLabel, {
        opacity: 0,
        x: -35
    });

    gsap.set(orbits, {
        opacity: 0,
        scale: 0.7
    });

    gsap.set(glow, { opacity: 0, scale: 0.6 });

    // ==========================================
    // CINEMATIC INTRO TIMELINE
    // ==========================================

    const intro = gsap.timeline({
        defaults: {
            ease: "power3.out"
        }
    });

    intro
        .to(eyebrow, {
            opacity: 1,
            y: 0,
            duration: 0.8
        })

        .to(titleLines, {
            opacity: 1,
            y: 0,
            duration: 1.05,
            stagger: 0.18,
            ease: "power4.out"
        }, "-=0.35")

        .to(description, {
            opacity: 1,
            y: 0,
            duration: 0.9
        }, "-=0.55")

        // Button stays stationary
        .to(actions, {
            opacity: 1,
            duration: 0.7
        }, "-=0.4")

        .to(illustration, {
            opacity: 1,
            x: 0,
            scale: 1,
            rotation: 0,
            duration: 1.6,
            ease: "power3.out"
        }, "-=1.2")

        .to(orbits, {
            opacity: 1,
            scale: 1,
            duration: 1.4,
            stagger: 0.12
        }, "-=1.3")

        .to(glow, {
            opacity: 1,
            scale: 1,
            duration: 1.5
        }, "-=1.4")

        .to(decoration, {
            opacity: 1,
            scale: 1,
            rotation: 0,
            duration: 1,
            ease: "back.out(1.7)"
        }, "-=0.9")

        .to(rating, {
            opacity: 1,
            x: 0,
            scale: 1,
            duration: 0.9,
            ease: "back.out(1.5)"
        }, "-=0.8")

        .to(floatingLabel, {
            opacity: 1,
            x: 0,
            duration: 0.8
        }, "-=0.7")

        .to(bottomLine, {
            opacity: 1,
            y: 0,
            duration: 0.8
        }, "-=0.5");

    // ==========================================
    // CONTINUOUS AMBIENT ANIMATIONS
    // ==========================================

    gsap.to(illustration, {
        y: -17,
        duration: 3.5,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut",
        delay: 2
    });

    gsap.to(decoration, {
        y: -20,
        rotation: 8,
        duration: 4,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut",
        delay: 2
    });

    gsap.to(rating, {
        y: -11,
        duration: 3.2,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut",
        delay: 2
    });

    gsap.to(floatingLabel, {
        y: -9,
        duration: 3.8,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut",
        delay: 2
    });

    // Orbit movement
    gsap.to(orbits[0], {
        rotation: 360,
        duration: 45,
        repeat: -1,
        ease: "none"
    });

    gsap.to(orbits[1], {
        rotation: -360,
        duration: 65,
        repeat: -1,
        ease: "none"
    });

    gsap.to(orbits[2], {
        rotation: 360,
        duration: 85,
        repeat: -1,
        ease: "none"
    });

    // Ambient glow breathing
    gsap.to(glow, {
        scale: 1.13,
        opacity: 0.7,
        duration: 4,
        repeat: -1,
        yoyo: true,
        ease: "sine.inOut"
    });

    // ==========================================
    // SCROLL-BASED PARALLAX
    // ==========================================

    const background = q(".miffa-hero-bg");
    const visual = q(".miffa-hero-visual");
    const copy = q(".miffa-hero-copy");

    const scrollTimeline = gsap.timeline({
        scrollTrigger: {
            trigger: hero,
            start: "top top",
            end: "bottom top",
            scrub: 1
        }
    });

    scrollTimeline
        .to(background, {
            yPercent: 12,
            scale: 1.2,
            ease: "none"
        }, 0)

        .to(visual, {
            y: 100,
            ease: "none"
        }, 0)

        .to(copy, {
            y: -55,
            ease: "none"
        }, 0);

    // Scroll indicator
    gsap.fromTo(
        q(".scroll-line"),
        { scaleX: 0.3 },
        {
            scaleX: 1,
            duration: 1.5,
            repeat: -1,
            yoyo: true,
            ease: "sine.inOut"
        }
    );

    // Refresh scroll calculations after page assets load
    window.addEventListener("load", () => {
        ScrollTrigger.refresh();
    }, { once: true });

});
