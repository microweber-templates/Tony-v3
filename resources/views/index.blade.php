<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Head Start</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&display=swap">
    <link rel="stylesheet" href="{{ template_asset('css/tony.css') }}?v=2">
</head>
<body class="Tony">
    <header class="site-header">
        <div class="wrap">
            <a class="wordmark" href="#top">Head Start.</a>
            <nav class="nav" aria-label="Primary">
                <a href="#top">Home</a>
                <a href="#signup">Sign Up</a>
                <ul class="nav-sub">
                    <li><a href="#futures">Futures</a></li>
                    <li><a href="#about">About us</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
            <button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false"><span></span></button>
            <a class="btn btn-black" href="#pricing">Get Pro</a>
        </div>
    </header>

    <main id="top">
        <section class="hero">
            <div class="wrap hero-grid">
                <div class="hero-copy">
                    <p class="pill"><b>NEW</b> Get 15% discount for new member</p>
                    <h1>Creative Ideas, What we are Adorning</h1>
                    <p class="muted">We are a specialist agency in manufacturing design for personal and corporate brands</p>
                    <a class="btn btn-black" href="#signup">Get Started</a>
                </div>
                <div class="ring">
                    <img class="flower" src="{{ template_asset('img/flower.png') }}" alt="Quartered color flower">
                    <div class="idea-card">
                        <article><img src="{{ template_asset('img/icon-ux.png') }}" alt=""><span>UX Design</span></article>
                        <article><img src="{{ template_asset('img/icon-ui.png') }}" alt=""><span>UI Design</span></article>
                        <article><img src="{{ template_asset('img/icon-cloud.png') }}" alt=""><span>Custom Cloud</span></article>
                        <article><img src="{{ template_asset('img/icon-brand.png') }}" alt=""><span>Branding</span></article>
                    </div>
                </div>
            </div>
        </section>

        <section class="help" id="futures">
            <div class="wrap">
                <h2 class="two-line">We can help you from design to production.</h2>
                <div class="steps">
                    <article class="step">
                        <div class="mark" aria-hidden="true"><img src="{{ template_asset('img/shape-explore.png') }}" alt=""></div>
                        <h3>Explore</h3>
                        <p>We shape brands through exploration and investigation, applying in-depth research to challenge assumptions at every turn.</p>
                    </article>
                    <article class="step">
                        <div class="mark" aria-hidden="true"><img src="{{ template_asset('img/shape-design.png') }}" alt=""></div>
                        <h3>Design</h3>
                        <p>Our design approach is to simplify. We embrace the joy that comes from making something easy.</p>
                    </article>
                    <article class="step">
                        <div class="mark" aria-hidden="true"><img src="{{ template_asset('img/shape-build.png') }}" alt=""></div>
                        <h3>Build</h3>
                        <p>Using the latest technologies, we build with efficiency and skill, creating flexible solutions that grow.</p>
                    </article>
                </div>
                <a class="btn btn-line center-btn" href="#signup">Get Started</a>
            </div>
        </section>

        <section class="network" id="about">
            <div class="wrap split">
                <div>
                    <h2>Design Agency Network</h2>
                    <p class="muted">We are a specialist agency in manufacturing design for personal and corporate brands</p>
                    <a class="link" href="#contact">Learn More</a>
                </div>
                <div class="cluster" aria-hidden="false">
                    <span class="blob c1"></span>
                    <span class="blob c2"></span>
                    <span class="blob c3"></span>
                    <p class="stat s1"><strong>600+</strong><span>Skilled and motivated staff</span></p>
                    <p class="stat s2"><strong>1750+</strong><span>Successful projects</span></p>
                    <p class="stat s3"><strong>43</strong><span>Offices in worldwide</span></p>
                    <p class="stat s4"><strong>700+</strong><span>Client worldwide</span></p>
                </div>
            </div>
        </section>

        <section class="pricing" id="pricing">
            <div class="wrap">
                <h2>Simple plans hosted in the cloud</h2>
                <div class="plans">
                    <article class="plan">
                        <h3>Free</h3>
                        <p class="price">USD 0</p>
                        <p class="fine">per user/month<br>2 users</p>
                        <a class="btn btn-line" href="#signup">Get Started</a>
                        <p class="note">Free forever<br>No obligation<br><a href="#signup">Learn more</a></p>
                    </article>
                    <article class="plan">
                        <h3>Standard</h3>
                        <p class="price">USD 7</p>
                        <p class="fine">per user/month<br>1-5 users</p>
                        <a class="btn btn-line" href="#signup">Go Pro</a>
                        <p class="note">Free for 7 days<br>No credit card needed<br><a href="#signup">Learn more</a></p>
                    </article>
                    <article class="plan">
                        <h3>Premium</h3>
                        <p class="price">USD 14</p>
                        <p class="fine">per user/month<br>up to 2 users</p>
                        <a class="btn btn-line" href="#signup">Start trial</a>
                        <p class="note">Free for 7 days<br>No credit card needed<br><a href="#signup">Learn more</a></p>
                    </article>
                </div>
                <p class="team-note"><strong>101+ users?</strong> We offer discounts for large teams! <a href="#contact">Calculate your price</a></p>
            </div>
        </section>

        <section class="loved" id="signup">
            <div class="wrap">
                <h2 class="two-line loved-title">Loved by businesses, and individuals</h2>
                <div class="quotes">
                    <article class="quote">
                        <p class="stars" aria-label="5 stars">★★★★★</p>
                        <p>They rebuilt our brand from the ground up and the results spoke for themselves — our sign-ups doubled in the first quarter.</p>
                        <div class="person">
                            <img class="avatar" src="{{ template_asset('img/head-1.png') }}" alt="Natalie Hernandez">
                            <div><strong>Natalie Hernandez</strong><span>CEO @Stacksy</span></div>
                        </div>
                    </article>
                    <article class="quote">
                        <p class="stars" aria-label="5 stars">★★★★★</p>
                        <p>A calm, thoughtful team that actually listens. Every handoff was on time and every detail was considered.</p>
                        <div class="person">
                            <img class="avatar" src="{{ template_asset('img/head-2.png') }}" alt="Marcus Lee">
                            <div><strong>Marcus Lee</strong><span>Founder @Northwind</span></div>
                        </div>
                    </article>
                    <article class="quote">
                        <p class="stars" aria-label="5 stars">★★★★★</p>
                        <p>Worth every penny. The new site is fast, clear, and finally feels like us — we get compliments on it weekly.</p>
                        <div class="person">
                            <img class="avatar" src="{{ template_asset('img/head-3.png') }}" alt="Priya Shah">
                            <div><strong>Priya Shah</strong><span>Director @Lumen</span></div>
                        </div>
                    </article>
                </div>
                <div class="logo-row" aria-label="Clients">
                    <img src="{{ template_asset('img/logo-airbnb.png') }}" alt="airbnb">
                    <img src="{{ template_asset('img/logo-cisco.png') }}" alt="cisco">
                    <img src="{{ template_asset('img/logo-ebay.png') }}" alt="ebay">
                    <img src="{{ template_asset('img/logo-uber.png') }}" alt="UBER">
                    <img src="{{ template_asset('img/logo-microsoft.png') }}" alt="Microsoft">
                    <p class="callout">Give us a Call 1-888-498-9240 and we can set you up, or check our pricing plans</p>
                </div>
            </div>
        </section>

        <section class="cta" id="contact">
            <img class="cta-shapes" src="{{ template_asset('img/cta-shapes.png') }}" alt="">
            <div class="wrap cta-inner">
                <div class="cta-copy">
                    <h2>Start design explore today</h2>
                    <p>Cap table cleanup you've got marvelous design.</p>
                    <a class="btn btn-line" href="#signup">Start now</a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="wrap foot">
            <p>© All Rights Reserved. Your Website Design</p>
            <p>Website Builder by Microweber</p>
        </div>
    </footer>
    <script>
        document.querySelector('.nav-toggle').addEventListener('click', function () {
            var nav = document.querySelector('.nav');
            var open = nav.classList.toggle('open');
            this.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    </script>
<script>
/* mw-menu-close */
(function () {
    var root = document.querySelector('.site-header');
    var btn = document.querySelector('.nav-toggle');
    var nav = document.querySelector('.nav');
    if (!root || !nav) return;
    function isOpen() { return nav.classList.contains('open'); }
    function closeMenu() {
        nav.classList.remove('open');
        if (btn) {
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Menu');
        }
    }
    root.addEventListener('click', function (event) {
        if (event.target.closest('a')) closeMenu();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeMenu();
    });
    document.addEventListener('click', function (event) {
        if (!isOpen()) return;
        if (root.contains(event.target)) return;
        closeMenu();
    });
    if (btn) {
        btn.addEventListener('click', function () {
            var open = isOpen();
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            btn.setAttribute('aria-label', open ? 'Close menu' : 'Menu');
        });
    }
})();
</script>

</body>
</html>
