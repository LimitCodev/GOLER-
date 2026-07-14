/**
 * GOLERO - Cinematic Animations
 * GSAP + ScrollTrigger powered
 * Animaciones cinematograficas al scroll
 *
 * Requires: GSAP 3.x, ScrollTrigger plugin, (optional) ScrollToPlugin
 * Loaded from CDN in header.php
 */

const GOLERO = {
    isMobile: window.matchMedia('(pointer: coarse)').matches || window.innerWidth < 768,
    prefersReducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,

    EASE: 'power4.out',
    EASE_SNAP: 'power3.out',
    EASE_CINEMATIC: 'power4.inOut',
    DURATION: 1.2,
    MOBILE_DURATION: 0.8,

    init() {
        if (this.prefersReducedMotion) {
            this.makeAllVisible();
            return;
        }

        gsap.registerPlugin(ScrollTrigger);

        this.initHeroParallax();
        this.initScrollReveal();
        this.initSectionPinning();
        this.initCounterAnimations();
        this.initMatchCardAnimations();
        this.initGroupTableAnimations();
        this.initTeamSelectorAnimations();
        this.initStatsBarAnimations();
        this.initNewsAnimations();
        this.initFooterReveal();
        this.initTextReveal();
        this.initGhostNumbers();
        this.initFloatingElements();
    },

    makeAllVisible() {
        const hidden = document.querySelectorAll(
            '.gsap-reveal, .gsap-reveal-up, .gsap-reveal-left, .gsap-reveal-right, .gsap-reveal-scale, .reveal-text'
        );
        hidden.forEach(el => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        const statNums = document.querySelectorAll('.stat-number, .count-up');
        statNums.forEach(el => {
            const target = parseInt(el.getAttribute('data-target'), 10);
            if (!isNaN(target)) el.textContent = target;
        });
        const bars = document.querySelectorAll('.stat-bar-fill, .bar-fill');
        bars.forEach(el => {
            const w = el.getAttribute('data-width');
            if (w) el.style.width = w;
        });
    },

    /* ------------------------------------------------------------------ */
    /*  Hero section parallax layers                                       */
    /* ------------------------------------------------------------------ */
    initHeroParallax() {
        const hero = document.querySelector('.hero, .hero-section, [data-section="hero"]');
        if (!hero) return;

        const bg = hero.querySelector('.hero-bg, .hero-image, .hero-parallax-bg');
        const content = hero.querySelector('.hero-content, .hero-text');
        const balls = hero.querySelectorAll('.floating-ball, .hero-ball');
        const statsInHero = hero.querySelectorAll('.hero-stat, .stat-item');
        const title = hero.querySelector('.hero-title, h1');
        const subtitle = hero.querySelector('.hero-subtitle, .hero-description');
        const cta = hero.querySelector('.hero-cta, .hero-buttons');

        const tl = gsap.timeline({ defaults: { ease: this.EASE } });

        if (bg) {
            tl.from(bg, {
                scale: 1.2,
                opacity: 0,
                duration: 2,
                ease: 'power2.out'
            }, 0);
        }

        if (title) {
            const titleWords = title.querySelectorAll('.word, span');
            if (titleWords.length) {
                tl.from(titleWords, {
                    y: 80,
                    opacity: 0,
                    rotateX: 40,
                    stagger: 0.08,
                    duration: 1.2,
                    ease: 'power4.out'
                }, 0.3);
            } else {
                tl.from(title, {
                    y: 60,
                    opacity: 0,
                    duration: 1.2,
                    ease: 'power4.out'
                }, 0.3);
            }
        }

        if (subtitle) {
            tl.from(subtitle, {
                y: 40,
                opacity: 0,
                duration: 1,
                ease: 'power4.out'
            }, 0.6);
        }

        if (cta) {
            const ctaChildren = cta.children.length > 1 ? Array.from(cta.children) : [cta];
            tl.from(ctaChildren, {
                y: 30,
                opacity: 0,
                stagger: 0.12,
                duration: 0.9,
                ease: 'power4.out'
            }, 0.8);
        }

        if (statsInHero.length) {
            tl.from(statsInHero, {
                y: 20,
                opacity: 0,
                stagger: 0.1,
                duration: 0.8,
                ease: 'power4.out'
            }, 1);
        }

        if (balls.length) {
            balls.forEach((ball, i) => {
                const speed = parseFloat(ball.getAttribute('data-speed')) || (0.5 + i * 0.2);
                gsap.set(ball, { opacity: 0.15 + Math.random() * 0.2 });
                gsap.to(ball, {
                    y: `${-30 - Math.random() * 40}`,
                    x: `${(Math.random() - 0.5) * 20}`,
                    rotation: 360,
                    duration: 8 + Math.random() * 6,
                    ease: 'none',
                    repeat: -1,
                    yoyo: true
                });
                tl.from(ball, {
                    scale: 0,
                    opacity: 0,
                    duration: 1.2,
                    ease: 'elastic.out(1, 0.5)'
                }, 0.5 + i * 0.15);
            });
        }

        if (bg) {
            gsap.to(bg, {
                yPercent: 30,
                ease: 'none',
                scrollTrigger: {
                    trigger: hero,
                    start: 'top top',
                    end: 'bottom top',
                    scrub: 1
                }
            });
        }

        if (content) {
            gsap.to(content, {
                yPercent: -40,
                opacity: 0,
                ease: 'none',
                scrollTrigger: {
                    trigger: hero,
                    start: 'center center',
                    end: 'bottom top',
                    scrub: 1
                }
            });
        }

        if (balls.length) {
            balls.forEach((ball, i) => {
                gsap.to(ball, {
                    yPercent: -50 * (i + 1),
                    ease: 'none',
                    scrollTrigger: {
                        trigger: hero,
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 1.5
                    }
                });
            });
        }
    },

    /* ------------------------------------------------------------------ */
    /*  Generic scroll reveal                                              */
    /* ------------------------------------------------------------------ */
    initScrollReveal() {
        const selectors = [
            { sel: '.gsap-reveal, .gsap-reveal-up', from: { y: 60, opacity: 0 }, to: { y: 0, opacity: 1 } },
            { sel: '.gsap-reveal-left', from: { x: -80, opacity: 0 }, to: { x: 0, opacity: 1 } },
            { sel: '.gsap-reveal-right', from: { x: 80, opacity: 0 }, to: { x: 0, opacity: 1 } },
            { sel: '.gsap-reveal-scale', from: { scale: 0.85, opacity: 0 }, to: { scale: 1, opacity: 1 } },
        ];

        selectors.forEach(({ sel, from, to }) => {
            const els = document.querySelectorAll(sel);
            if (!els.length) return;

            els.forEach(el => {
                const delay = parseFloat(el.getAttribute('data-delay')) || 0;
                const staggerGroup = el.closest('[data-stagger-group]');

                if (staggerGroup && !staggerGroup._gsapRevealed) {
                    staggerGroup._gsapRevealed = true;
                    const siblings = staggerGroup.querySelectorAll(sel);
                    const duration = this.isMobile ? this.MOBILE_DURATION : this.DURATION;
                    gsap.set(siblings, from);
                    ScrollTrigger.create({
                        trigger: staggerGroup,
                        start: 'top 85%',
                        once: true,
                        onEnter: () => {
                            gsap.to(siblings, {
                                ...to,
                                duration,
                                ease: this.EASE,
                                stagger: 0.1,
                                delay
                            });
                        }
                    });
                    return;
                }

                gsap.set(el, from);
                const duration = this.isMobile ? this.MOBILE_DURATION : this.DURATION;
                ScrollTrigger.create({
                    trigger: el,
                    start: 'top 88%',
                    once: true,
                    onEnter: () => {
                        gsap.to(el, { ...to, duration, ease: this.EASE, delay });
                    }
                });
            });
        });
    },

    /* ------------------------------------------------------------------ */
    /*  Section pinning for dramatic transitions                          */
    /* ------------------------------------------------------------------ */
    initSectionPinning() {
        const pinnedSections = document.querySelectorAll('[data-pin], .pin-section');

        pinnedSections.forEach(section => {
            const pinContent = section.querySelector('.pin-content, .pinned-content');
            const childSections = section.querySelectorAll('.pin-step, .scroll-step');

            if (childSections.length) {
                childSections.forEach((step, i) => {
                    gsap.from(step, {
                        opacity: 0,
                        y: 50,
                        duration: 1,
                        ease: this.EASE,
                        scrollTrigger: {
                            trigger: step,
                            start: 'top center',
                            end: 'bottom center',
                            toggleActions: 'play none none reverse'
                        }
                    });
                });
            }

            if (pinContent) {
                ScrollTrigger.create({
                    trigger: section,
                    start: 'top top',
                    end: () => `+=${pinContent.offsetHeight || 600}`,
                    pin: true,
                    scrub: true,
                    anticipatePin: 1,
                    onEnter: () => section.classList.add('is-pinned'),
                    onLeave: () => section.classList.remove('is-pinned'),
                    onEnterBack: () => section.classList.add('is-pinned'),
                    onLeaveBack: () => section.classList.remove('is-pinned')
                });
            }
        });

        /* Hero pinning disabled — it displaces subsequent sections in the DOM,
           causing ScrollTrigger to fire at wrong scroll positions (news/groups
           would flash then vanish). */
    },

    /* ------------------------------------------------------------------ */
    /*  Counter animations with IntersectionObserver + GSAP                */
    /* ------------------------------------------------------------------ */
    initCounterAnimations() {
        const counters = document.querySelectorAll('.stat-number[data-target], .count-up[data-target]');
        if (! counters.length) return;

        const animateCounter = (el) => {
            if (el._counted) return;
            el._counted = true;

            const target = parseInt(el.getAttribute('data-target'), 10);
            const suffix = el.getAttribute('data-suffix') || '';
            const prefix = el.getAttribute('data-prefix') || '';
            const decimals = parseInt(el.getAttribute('data-decimals'), 10) || 0;
            const duration = this.isMobile ? 1.5 : 2.5;
            const obj = { val: 0 };

            gsap.to(obj, {
                val: target,
                duration,
                ease: 'power2.out',
                snap: decimals ? { val: 1 / Math.pow(10, decimals) } : { val: 1 },
                onUpdate() {
                    const formatted = decimals > 0
                        ? obj.val.toFixed(decimals)
                        : Math.round(obj.val).toLocaleString();
                    el.textContent = prefix + formatted + suffix;
                }
            });
        };

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.3 });

            counters.forEach(c => observer.observe(c));
        } else {
            counters.forEach(animateCounter);
        }

        const heroCounters = document.querySelectorAll('.hero .stat-number[data-target], .hero .count-up[data-target]');
        if (heroCounters.length) {
            const heroDelay = this.isMobile ? 1 : 1.5;
            heroCounters.forEach((c, i) => {
                setTimeout(() => animateCounter(c), (heroDelay + i * 0.3) * 1000);
            });
        }
    },

    /* ------------------------------------------------------------------ */
    /*  Match card animations                                              */
    /* ------------------------------------------------------------------ */
    initMatchCardAnimations() {
        const cards = document.querySelectorAll('.match-card, .fixture-card');
        if (!cards.length) return;

        const container = cards[0].closest('.matches-scroll, .matches-grid, .fixtures-grid, .matches-list, [data-match-container]');
        if (container) {
            gsap.from(cards, {
                x: this.isMobile ? 20 : 50,
                opacity: 0,
                duration: this.isMobile ? 0.5 : 0.7,
                ease: this.EASE_SNAP,
                stagger: 0.08,
                scrollTrigger: {
                    trigger: container,
                    start: 'top 85%',
                    once: true
                }
            });
        }

        if (!this.isMobile) {
            cards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    gsap.to(card, {
                        y: -6,
                        scale: 1.015,
                        boxShadow: '0 20px 60px rgba(0,0,0,0.15)',
                        duration: 0.4,
                        ease: 'power3.out'
                    });

                    const teams = card.querySelectorAll('.team-badge, .team-logo, .team-crest');
                    if (teams.length === 2) {
                        gsap.to(teams[0], { x: -4, duration: 0.3, ease: 'power2.out' });
                        gsap.to(teams[1], { x: 4, duration: 0.3, ease: 'power2.out' });
                    }
                });

                card.addEventListener('mouseleave', () => {
                    gsap.to(card, {
                        y: 0,
                        scale: 1,
                        boxShadow: '0 4px 20px rgba(0,0,0,0.06)',
                        duration: 0.4,
                        ease: 'power3.out'
                    });

                    const teams = card.querySelectorAll('.team-badge, .team-logo, .team-crest');
                    if (teams.length === 2) {
                        gsap.to(teams[0], { x: 0, duration: 0.3, ease: 'power2.out' });
                        gsap.to(teams[1], { x: 0, duration: 0.3, ease: 'power2.out' });
                    }
                });
            });
        }

        const liveBadges = document.querySelectorAll('.live-badge, .badge-live, [data-live]');
        liveBadges.forEach(badge => {
            gsap.to(badge, {
                scale: 1.08,
                opacity: 0.8,
                duration: 0.8,
                ease: 'sine.inOut',
                repeat: -1,
                yoyo: true
            });

            const pulseRing = badge.querySelector('.pulse-ring, ::after');
            if (pulseRing) {
                gsap.fromTo(badge,
                    { boxShadow: '0 0 0 0 rgba(255, 50, 50, 0.5)' },
                    {
                        boxShadow: '0 0 0 12px rgba(255, 50, 50, 0)',
                        duration: 1.5,
                        ease: 'power2.out',
                        repeat: -1
                    }
                );
            }
        });
    },

    /* ------------------------------------------------------------------ */
    /*  Group tables slide in                                              */
    /* ------------------------------------------------------------------ */
    initGroupTableAnimations() {
        const tables = document.querySelectorAll('.group-table, .group-standings, .standings-table, [data-group]');
        if (!tables.length) return;

        tables.forEach((table, tableIndex) => {
            const rows = table.querySelectorAll('tbody tr');

            gsap.from(table, {
                scale: 0.95,
                opacity: 0,
                duration: this.isMobile ? 0.5 : 0.8,
                ease: this.EASE_SNAP,
                scrollTrigger: {
                    trigger: table,
                    start: 'top 88%',
                    once: true
                },
                delay: (tableIndex % 3) * 0.08
            });

            if (rows.length) {
                gsap.from(rows, {
                    x: -15,
                    opacity: 0,
                    duration: 0.4,
                    ease: 'power3.out',
                    stagger: 0.04,
                    scrollTrigger: {
                        trigger: table,
                        start: 'top 85%',
                        once: true
                    },
                    delay: (tableIndex % 3) * 0.08 + 0.15
                });
            }
        });
    },

    /* ------------------------------------------------------------------ */
    /*  Team selector panel animation                                      */
    /* ------------------------------------------------------------------ */
    initTeamSelectorAnimations() {
        const teamBtns = document.querySelectorAll('.team-btn, .team-selector button, .team-button, [data-team]');
        const detailPanel = document.querySelector('.team-detail, .team-panel, .team-info-panel');

        if (teamBtns.length) {
            const parent = teamBtns[0].closest('.team-selector, .team-buttons, [data-team-selector]');
            if (parent) {
                gsap.from(teamBtns, {
                    scale: 0.7,
                    opacity: 0,
                    duration: 0.5,
                    ease: 'back.out(1.4)',
                    stagger: 0.04,
                    scrollTrigger: {
                        trigger: parent,
                        start: 'top 85%',
                        once: true
                    }
                });
            }
        }

        if (detailPanel) {
            teamBtns.forEach(btn => {
                btn.addEventListener('click', () => {
                    const panelContent = detailPanel.querySelector('.panel-content, .detail-content');
                    if (!panelContent) return;

                    gsap.to(detailPanel, {
                        opacity: 0,
                        y: 15,
                        duration: 0.25,
                        ease: 'power2.in',
                        onComplete() {
                            detailPanel.classList.add('is-loading');
                        }
                    });

                    gsap.to(detailPanel, {
                        opacity: 1,
                        y: 0,
                        duration: 0.5,
                        ease: this.EASE,
                        delay: 0.4,
                        onStart() {
                            detailPanel.classList.remove('is-loading');
                        }
                    });
                });
            });

            const teamEmblem = detailPanel.querySelector('.team-emblem, .team-crest-large, .emblem');
            if (teamEmblem) {
                const detailObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            gsap.from(teamEmblem, {
                                scale: 0.5,
                                opacity: 0,
                                rotation: -15,
                                duration: 0.8,
                                ease: 'back.out(1.7)'
                            });
                            detailObserver.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.2 });
                detailObserver.observe(detailPanel);
            }
        }
    },

    /* ------------------------------------------------------------------ */
    /*  Statistics bars fill animation                                     */
    /* ------------------------------------------------------------------ */
    initStatsBarAnimations() {
        const bars = document.querySelectorAll('.stat-bar-fill[data-width], .bar-fill[data-width]');
        if (!bars.length) return;

        bars.forEach(bar => {
            const targetWidth = bar.getAttribute('data-width') || '0%';
            gsap.set(bar, { width: '0%' });

            ScrollTrigger.create({
                trigger: bar,
                start: 'top 90%',
                once: true,
                onEnter: () => {
                    gsap.to(bar, {
                        width: targetWidth,
                        duration: 1.4,
                        ease: this.EASE_SNAP,
                        delay: parseFloat(bar.getAttribute('data-delay')) || 0
                    });
                }
            });
        });

        const barGroups = document.querySelectorAll('.stat-bar-group, .stats-bars, .comparison-bars');
        barGroups.forEach(group => {
            const items = group.querySelectorAll('.stat-bar-item, .bar-item');
            if (items.length) {
                gsap.from(items, {
                    x: -30,
                    opacity: 0,
                    duration: 0.6,
                    ease: 'power3.out',
                    stagger: 0.1,
                    scrollTrigger: {
                        trigger: group,
                        start: 'top 85%',
                        once: true
                    }
                });
            }
        });

        const radarCharts = document.querySelectorAll('.radar-chart, canvas[data-radar]');
        radarCharts.forEach(chart => {
            gsap.from(chart, {
                scale: 0.6,
                opacity: 0,
                duration: 1,
                ease: this.EASE,
                scrollTrigger: {
                    trigger: chart,
                    start: 'top 85%',
                    once: true
                }
            });
        });
    },

    /* ------------------------------------------------------------------ */
    /*  News cards entrance                                                */
    /* ------------------------------------------------------------------ */
    initNewsAnimations() {
        const newsGrid = document.querySelector('.news-grid, .news-container, .articles-grid, [data-news]');
        if (!newsGrid) return;

        const featured = newsGrid.querySelector('.news-featured, .featured-article, .news-card.featured');
        const sideCards = newsGrid.querySelectorAll('.news-card');

        if (featured) {
            gsap.from(featured, {
                y: 40,
                opacity: 0,
                duration: this.isMobile ? 0.6 : 0.9,
                ease: this.EASE_SNAP,
                scrollTrigger: {
                    trigger: featured,
                    start: 'top 88%',
                    once: true
                }
            });
        }

        if (sideCards.length) {
            gsap.from(sideCards, {
                x: this.isMobile ? 15 : 40,
                opacity: 0,
                duration: this.isMobile ? 0.5 : 0.7,
                ease: this.EASE_SNAP,
                stagger: 0.1,
                scrollTrigger: {
                    trigger: sideCards[0],
                    start: 'top 88%',
                    once: true
                }
            });
        }
    },

    /* ------------------------------------------------------------------ */
    /*  Footer reveal                                                      */
    /* ------------------------------------------------------------------ */
    initFooterReveal() {
        const footer = document.querySelector('footer, .site-footer, [data-section="footer"]');
        if (!footer) return;

        const footerCols = footer.querySelectorAll('.footer-col, .footer-column, .footer-block');
        const footerBottom = footer.querySelector('.footer-bottom, .footer-copy, .copyright');
        const socialLinks = footer.querySelectorAll('.social-link, .footer-social a');
        const footerLogo = footer.querySelector('.footer-logo, .brand-footer');

        if (footerLogo) {
            gsap.from(footerLogo, {
                y: 30,
                opacity: 0,
                duration: 1,
                ease: this.EASE,
                scrollTrigger: {
                    trigger: footer,
                    start: 'top 90%',
                    once: true
                }
            });
        }

        if (footerCols.length) {
            gsap.from(footerCols, {
                y: 40,
                opacity: 0,
                duration: 0.8,
                ease: this.EASE,
                stagger: 0.1,
                scrollTrigger: {
                    trigger: footer,
                    start: 'top 85%',
                    once: true
                },
                delay: 0.15
            });
        }

        if (socialLinks.length) {
            gsap.from(socialLinks, {
                scale: 0,
                opacity: 0,
                duration: 0.5,
                ease: 'back.out(2)',
                stagger: 0.06,
                scrollTrigger: {
                    trigger: footer,
                    start: 'top 85%',
                    once: true
                },
                delay: 0.4
            });
        }

        if (footerBottom) {
            gsap.from(footerBottom, {
                y: 20,
                opacity: 0,
                duration: 0.7,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: footerBottom,
                    start: 'top 98%',
                    once: true
                }
            });
        }

        const footerBg = footer.querySelector('.footer-bg, .footer-pattern');
        if (footerBg) {
            gsap.fromTo(footerBg,
                { opacity: 0, yPercent: 10 },
                {
                    opacity: 1,
                    yPercent: 0,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: footer,
                        start: 'top bottom',
                        end: 'top center',
                        scrub: 1
                    }
                }
            );
        }
    },

    /* ------------------------------------------------------------------ */
    /*  Word-by-word text reveal                                           */
    /* ------------------------------------------------------------------ */
    initTextReveal() {
        const revealEls = document.querySelectorAll('.reveal-text');
        if (!revealEls.length) return;

        revealEls.forEach(el => {
            const text = el.textContent.trim();
            if (!text) return;

            el.setAttribute('aria-label', text);

            if (el.querySelector('.word') || el.querySelector('span')) return;

            const words = text.split(/\s+/);
            el.innerHTML = '';
            el.classList.add('text-revealed');

            words.forEach((word, i) => {
                const wrapper = document.createElement('span');
                wrapper.classList.add('word');
                wrapper.style.display = 'inline-block';
                wrapper.style.overflow = 'hidden';
                wrapper.style.verticalAlign = 'top';

                const inner = document.createElement('span');
                inner.classList.add('word-inner');
                inner.style.display = 'inline-block';
                inner.textContent = word;
                inner.style.transform = 'translateY(110%)';
                inner.style.willChange = 'transform';

                wrapper.appendChild(inner);
                el.appendChild(wrapper);

                if (i < words.length - 1) {
                    const space = document.createTextNode(' ');
                    el.appendChild(space);
                }
            });

            const innerEls = el.querySelectorAll('.word-inner');
            const duration = this.isMobile ? 0.6 : 0.9;

            ScrollTrigger.create({
                trigger: el,
                start: 'top 85%',
                once: true,
                onEnter: () => {
                    gsap.to(innerEls, {
                        y: '0%',
                        duration,
                        ease: this.EASE,
                        stagger: 0.03
                    });
                }
            });
        });
    },

    /* ------------------------------------------------------------------ */
    /*  Ghost number parallax                                             */
    /* ------------------------------------------------------------------ */
    initGhostNumbers() {
        const ghostNums = document.querySelectorAll('.ghost-number, .bg-number, .floating-number, [data-ghost]');
        if (!ghostNums.length) return;

        ghostNums.forEach(num => {
            const speed = parseFloat(num.getAttribute('data-speed')) || 0.5;

            gsap.to(num, {
                yPercent: -60 * speed,
                ease: 'none',
                scrollTrigger: {
                    trigger: num.closest('section') || num.parentElement,
                    start: 'top bottom',
                    end: 'bottom top',
                    scrub: 1.5
                }
            });
        });
    },

    /* ------------------------------------------------------------------ */
    /*  Floating decorative elements                                       */
    /* ------------------------------------------------------------------ */
    initFloatingElements() {
        if (this.isMobile) return;

        const floats = document.querySelectorAll('.floating, .float-element, .deco-float, [data-float]');
        if (!floats.length) return;

        floats.forEach((el, i) => {
            const duration = 3 + Math.random() * 4;
            const yRange = 10 + Math.random() * 20;
            const xRange = 5 + Math.random() * 10;
            const rotRange = 5 + Math.random() * 15;

            gsap.to(el, {
                y: `+=${yRange}`,
                x: `+=${xRange}`,
                rotation: `+=${rotRange}`,
                duration,
                ease: 'sine.inOut',
                repeat: -1,
                yoyo: true,
                delay: i * 0.3
            });
        });

        const orbs = document.querySelectorAll('.glow-orb, .light-orb, .energy-orb');
        orbs.forEach((orb, i) => {
            gsap.to(orb, {
                x: `random(-50, 50)`,
                y: `random(-50, 50)`,
                scale: `random(0.8, 1.3)`,
                duration: `random(5, 10)`,
                ease: 'sine.inOut',
                repeat: -1,
                yoyo: true,
                delay: i * 0.5
            });

            gsap.to(orb, {
                opacity: `random(0.2, 0.6)`,
                duration: `random(2, 4)`,
                ease: 'sine.inOut',
                repeat: -1,
                yoyo: true
            });
        });

        const particleContainers = document.querySelectorAll('.particles, .particle-container');
        particleContainers.forEach(container => {
            const particles = container.querySelectorAll('.particle');
            particles.forEach(p => {
                const size = 2 + Math.random() * 4;
                const angle = Math.random() * 360;
                const distance = 20 + Math.random() * 80;
                const dur = 3 + Math.random() * 5;

                gsap.set(p, {
                    width: size,
                    height: size,
                    borderRadius: '50%',
                    opacity: 0.3 + Math.random() * 0.4
                });

                gsap.to(p, {
                    x: Math.cos(angle) * distance,
                    y: Math.sin(angle) * distance,
                    opacity: 0,
                    duration: dur,
                    ease: 'power1.inOut',
                    repeat: -1,
                    repeatRefresh: true,
                    delay: Math.random() * dur
                });
            });
        });
    },

    /* ------------------------------------------------------------------ */
    /*  Chart.js initialization for stats page                            */
    /* ------------------------------------------------------------------ */
    initCharts() {
        this.initTopScorersChart();
        this.initGoalsByConfederationChart();
        this.initGoalsPerMatchdayChart();
    },

    initTopScorersChart() {
        const canvas = document.getElementById('topScorersChart') || document.querySelector('[data-chart="top-scorers"]');
        if (!canvas || typeof Chart === 'undefined') return;

        const ctx = canvas.getContext('2d');
        const labels = this._parseChartData(canvas, 'labels');
        const data = this._parseChartData(canvas, 'data');

        const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height || 400);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.85)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0.25)');

        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels.length ? labels : ['Jugador 1', 'Jugador 2', 'Jugador 3', 'Jugador 4', 'Jugador 5'],
                datasets: [{
                    label: 'Goles',
                    data: data.length ? data : [7, 5, 5, 4, 3],
                    backgroundColor: gradient,
                    borderColor: 'rgba(16, 185, 129, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                    hoverBackgroundColor: 'rgba(16, 185, 129, 1)'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleFont: { family: "'Inter', sans-serif", size: 13 },
                        bodyFont: { family: "'Inter', sans-serif", size: 14, weight: '600' },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: 'rgba(148, 163, 184, 0.7)',
                            font: { size: 12 }
                        },
                        grid: { color: 'rgba(148, 163, 184, 0.08)' }
                    },
                    x: {
                        ticks: {
                            color: 'rgba(148, 163, 184, 0.7)',
                            font: { size: 11 },
                            maxRotation: 45
                        },
                        grid: { display: false }
                    }
                },
                animation: {
                    duration: 2000,
                    easing: 'easeOutQuart',
                    delay(context) {
                        return context.dataIndex * 100;
                    }
                }
            }
        });

        canvas._goleroChart = chart;
    },

    initGoalsByConfederationChart() {
        const canvas = document.getElementById('confederationChart') || document.querySelector('[data-chart="confederations"]');
        if (!canvas || typeof Chart === 'undefined') return;

        const ctx = canvas.getContext('2d');
        const labels = this._parseChartData(canvas, 'labels');
        const data = this._parseChartData(canvas, 'data');

        const defaultColors = [
            'rgba(16, 185, 129, 0.85)',
            'rgba(59, 130, 246, 0.85)',
            'rgba(239, 68, 68, 0.85)',
            'rgba(245, 158, 11, 0.85)',
            'rgba(168, 85, 247, 0.85)',
            'rgba(236, 72, 153, 0.85)'
        ];

        const chart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels.length ? labels : ['UEFA', 'CONMEBOL', 'AFC', 'CAF', 'CONCACAF', 'OFC'],
                datasets: [{
                    data: data.length ? data : [35, 25, 18, 12, 8, 2],
                    backgroundColor: defaultColors,
                    borderColor: 'rgba(15, 23, 42, 0.8)',
                    borderWidth: 3,
                    hoverOffset: 12
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '55%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: 'rgba(148, 163, 184, 0.8)',
                            padding: 16,
                            usePointStyle: true,
                            pointStyleWidth: 12,
                            font: { size: 12 }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        bodyFont: { family: "'Inter', sans-serif", size: 13 },
                        padding: 12,
                        cornerRadius: 8,
                        callbacks: {
                            label(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = ((context.parsed / total) * 100).toFixed(1);
                                return ` ${context.label}: ${context.parsed} goles (${pct}%)`;
                            }
                        }
                    }
                },
                animation: {
                    animateRotate: true,
                    animateScale: true,
                    duration: 2000,
                    easing: 'easeOutQuart'
                }
            }
        });

        canvas._goleroChart = chart;
    },

    initGoalsPerMatchdayChart() {
        const canvas = document.getElementById('matchdayChart') || document.querySelector('[data-chart="matchdays"]');
        if (!canvas || typeof Chart === 'undefined') return;

        const ctx = canvas.getContext('2d');
        const labels = this._parseChartData(canvas, 'labels');
        const data = this._parseChartData(canvas, 'data');

        const gradient = ctx.createLinearGradient(0, 0, 0, canvas.height || 350);
        gradient.addColorStop(0, 'rgba(16, 185, 129, 0.35)');
        gradient.addColorStop(1, 'rgba(16, 185, 129, 0.0)');

        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels.length ? labels : ['J1', 'J2', 'J3', 'Octavos', 'Cuartos', 'Semis', 'Final'],
                datasets: [{
                    label: 'Goles por jornada',
                    data: data.length ? data : [42, 38, 45, 32, 28, 14, 4],
                    borderColor: 'rgba(16, 185, 129, 1)',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(16, 185, 129, 1)',
                    pointBorderColor: 'rgba(15, 23, 42, 1)',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 8,
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: 'rgba(16, 185, 129, 1)',
                    pointHoverBorderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleFont: { family: "'Inter', sans-serif", size: 13 },
                        bodyFont: { family: "'Inter', sans-serif", size: 14, weight: '600' },
                        padding: 12,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            title(items) {
                                return items[0].label;
                            },
                            label(context) {
                                return ` ${context.parsed.y} goles`;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: 'rgba(148, 163, 184, 0.7)',
                            font: { size: 12 }
                        },
                        grid: { color: 'rgba(148, 163, 184, 0.08)' }
                    },
                    x: {
                        ticks: {
                            color: 'rgba(148, 163, 184, 0.7)',
                            font: { size: 12 }
                        },
                        grid: { display: false }
                    }
                },
                animation: {
                    duration: 2500,
                    easing: 'easeOutQuart'
                }
            }
        });

        canvas._goleroChart = chart;
    },

    _parseChartData(canvas, key) {
        try {
            const raw = canvas.getAttribute(`data-${key}`);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }
};

/* ====================================================================== */
/*  Boot                                                                  */
/* ====================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    setTimeout(() => {
        GOLERO.init();
        GOLERO.initCharts();
    }, 100);
});

/* ====================================================================== */
/*  Resize handler                                                        */
/* ====================================================================== */
let resizeTimer;
window.addEventListener('resize', () => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(() => {
        GOLERO.isMobile = window.matchMedia('(pointer: coarse)').matches || window.innerWidth < 768;
        ScrollTrigger.refresh();
    }, 250);
});
