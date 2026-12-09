@extends('layouts.guest')
@section('title', 'Q Residence Guest Guide — A better way to stay')

@section('contents')
    <section class="hero-shell" aria-labelledby="heroTitle">
        <div class="hero-glow hero-glow-one"></div>
        <div class="hero-glow hero-glow-two"></div>
        <div class="row g-0 align-items-center hero-row">
            <div class="col-lg-6 hero-copy">
                <div class="eyebrow light"><span class="eyebrow-dot"></span><span data-i18n="eyebrow">
                        JEPARA, INDONESIA</span></div>
                <h1 id="heroTitle" data-i18n="heroTitle">Welcome,<br></h1>
                <p class="hero-subtitle" data-i18n="heroSubtitle">
                    We are happy to have you. Everything you need for your
                    stay is here.</p>
                <div class="hero-ctas d-flex flex-wrap gap-3">
                    <a class="pill-button pill-light" href="#essentials"><span data-i18n="exploreGuide">Explore
                            the guide</span><svg class="icon">
                            <use href="#i-arrow" />
                        </svg></a>
                    <a class="pill-button pill-ghost" href="#help"><svg class="icon">
                            <use href="#i-message" />
                        </svg><span data-i18n="talkToTeam">Need help?</span></a>

                    {{-- <a href="https://web.urecel.com/villa-guest-guide/public/aruba-test" class="btn btn-success">

                        Test Aruba Connection

                    </a> --}}
                </div>
                <div class="hero-bottom">
                    <div class="hero-line"></div><span data-i18n="heroFootnote">A little more ease, a lot more
                        time to unwind.</span>
                </div>
            </div>
            <div class="col-lg-6 hero-visual-wrap">
                <div class="hero-visual">
                    <img src="{{ asset('guest-guide/villa-scene.svg') }}"
                        alt="Illustration of a tropical villa with a pool and palm trees" class="scene-image">
                    <div class="illustration-label"><svg class="icon">
                            <use href="#i-sun" />
                        </svg> <span data-i18n="visualLabel">Q Residence</span></div>
                    <div class="floating-welcome">
                        <div class="float-icon"><svg class="icon">
                                <use href="#i-smile" />
                            </svg></div>
                        <div><small data-i18n="floatingCaption">MAKE YOURSELF AT HOME</small><strong
                                data-i18n="floatingText">We're happy you're here.</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="quick-actions" aria-label="Quick actions">
        <a class="quick-action" href="#wifi">
            <span class="quick-icon quick-icon-mint">
                <svg class="icon">
                    <use href="#i-wifi" />
                </svg>
            </span>
            <span>
                <strong data-i18n="quickWifiTitle">Get connected</strong>
                <small data-i18n="quickWifiSub">Wi-Fi &
                    password</small>
            </span>
            <svg class="icon quick-arrow">
                <use href="#i-arrow" />
            </svg></a>
        <a class="quick-action" href="#help"><span class="quick-icon quick-icon-apricot"><svg class="icon">
                    <use href="#i-headphones" />
                </svg></span><span><strong data-i18n="quickHelpTitle">We're here to help</strong><small
                    data-i18n="quickHelpSub">Villa manager</small></span><svg class="icon quick-arrow">
                <use href="#i-arrow" />
            </svg></a>
        <a class="quick-action" href="#meals"><span class="quick-icon quick-icon-lilac"><svg class="icon">
                    <use href="#i-utensils" />
                </svg></span><span><strong data-i18n="quickMealsTitle">Meal times</strong><small
                    data-i18n="quickMealsSub">Breakfast & more</small></span><svg class="icon quick-arrow">
                <use href="#i-arrow" />
            </svg></a>
        <a class="quick-action" href="#safety"><span class="quick-icon quick-icon-rose"><svg class="icon">
                    <use href="#i-shield" />
                </svg></span><span><strong data-i18n="quickSafetyTitle">Stay safe</strong><small
                    data-i18n="quickSafetySub">Emergency contacts</small></span><svg class="icon quick-arrow">
                <use href="#i-arrow" />
            </svg></a>
    </section>

    <section class="content-section" id="help" aria-labelledby="helpTitle">
        <div class="section-heading">
            <div>
                <div class="eyebrow"><span class="eyebrow-dot"></span><span data-i18n="sectionOne">01 / YOUR
                        PEOPLE</span></div>
                <h2 id="helpTitle" data-i18n="helpTitle">A friendly face, any time.</h2>
                <p data-i18n="helpSubtitle">For fresh towels, housekeeping, breakfast requests or anything else,
                    our villa team is here for you.</p>
            </div>
            <div class="section-side-note"><span class="pulse-dot"></span><span data-i18n="replyNotice">We
                    usually reply within 10 minutes</span></div>
        </div>
        <div class="row g-4" id="contactCards"></div>
    </section>

    <section class="content-section" id="essentials" aria-labelledby="essentialsTitle">

        <div class="section-heading">
            <div>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    <span data-i18n="sectionTwo">02 / THE ESSENTIALS</span>
                </div>

                <h2 id="essentialsTitle" data-i18n="essentialsTitle">
                    The little things, sorted.
                </h2>

                <p data-i18n="essentialsSubtitle">
                    Everything to help you settle in and make the most of your stay.
                </p>
            </div>
        </div>

        <div class="row g-4 align-items-start">

            {{-- LEFT COLUMN --}}
            <div class="col-lg-5">

                <div class="d-flex flex-column gap-4">

                    {{-- WiFi --}}
                    <div id="wifi">

                        <article class="soft-card wifi-card">

                            <div class="card-top">

                                <span class="large-card-icon mint">
                                    <svg class="icon">
                                        <use href="#i-wifi" />
                                    </svg>
                                </span>

                                <span class="meta-pill">
                                    <svg class="icon">
                                        <use href="#i-check" />
                                    </svg>

                                    <span data-i18n="easyAccess">
                                        EASY ACCESS
                                    </span>
                                </span>

                            </div>

                            <h3 data-i18n="wifiTitle">
                                Wi-Fi, ready for you.
                            </h3>

                            <p data-i18n="wifiSubtitle">
                                Stay connected, share the moments,
                                and make yourself at home.
                            </p>

                            {{-- Dynamic WiFi List --}}
                            <div id="wifiList"></div>

                        </article>

                    </div>

                    {{-- Dogs --}}
                    <div>

                        <article class="info-tile">

                            <div class="info-icon cream">
                                <svg class="icon">
                                    <use href="#i-paw" />
                                </svg>
                            </div>

                            <div class="flex-grow-1">

                                <h3 data-i18n="dogsTitle">
                                    Our four-legged friends
                                </h3>

                                <p data-i18n="dogsDesc">
                                    Dogs live on the property and are cared for
                                    by our team. If you prefer some distance
                                    or have an allergy, just let us know.
                                </p>

                            </div>

                        </article>

                    </div>

                </div>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="col-lg-7">

                <div class="d-flex flex-column gap-4">

                    {{-- Meals --}}
                    <div id="meals">

                        <article class="soft-card meals-card">

                            <div class="card-top">

                                <span class="large-card-icon peach">
                                    <svg class="icon">
                                        <use href="#i-utensils" />
                                    </svg>
                                </span>

                                <span class="meta-pill">
                                    <svg class="icon">
                                        <use href="#i-clock" />
                                    </svg>

                                    <span data-i18n="dailyDining">
                                        DAILY DINING
                                    </span>
                                </span>

                            </div>

                            <h3 data-i18n="mealsTitle">
                                Good food, good days.
                            </h3>

                            <p data-i18n="mealsSubtitle">
                                A little fuel for your adventures,
                                at a relaxed pace.
                            </p>

                            {{-- Dynamic Meal List --}}
                            <div class="meal-list" id="mealList"></div>

                            <div class="meal-footnote">

                                <svg class="icon">
                                    <use href="#i-info" />
                                </svg>

                                <span data-i18n="allergiesNote">
                                    Please tell our team if you have
                                    any food allergies.
                                </span>

                            </div>

                        </article>

                    </div>

                    {{-- Drinking Water & Beverages --}}
                    <div id="beverages">

                        <article class="info-tile">

                            <div class="info-icon">
                                <svg class="icon">
                                    <use href="#i-droplet" />
                                </svg>
                            </div>

                            <div class="flex-grow-1">

                                <h3 data-i18n="waterTitle">
                                    Drinking water
                                </h3>

                                {{-- Static Water Warning --}}
                                <p data-i18n="waterDesc">
                                    Please don't drink tap water.
                                    Fresh drinking water is provided —
                                    ask the villa manager whenever
                                    you need more.
                                </p>

                                {{-- Dynamic Beverage List --}}
                                <div id="beverageList" class="beverage-list"></div>

                            </div>

                        </article>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="content-section" id="safety" aria-labelledby="safetyTitle">
        <div class="section-heading">
            <div>
                <div class="eyebrow"><span class="eyebrow-dot"></span><span data-i18n="sectionThree">03 / PEACE
                        OF MIND</span></div>
                <h2 id="safetyTitle" data-i18n="safetyTitle">You're in good hands.</h2>
                <p data-i18n="safetySubtitle">Important information, easy to find whenever you need it.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-7">
                <article class="soft-card emergency-card h-100">
                    <div class="emergency-heading"><span class="large-card-icon rose"><svg class="icon">
                                <use href="#i-alert" />
                            </svg></span>
                        <div>
                            <h3 data-i18n="emergencyTitle">Emergency numbers</h3>
                            <p data-i18n="emergencySubtitle">Tap a number to call from your phone.</p>
                        </div>
                    </div>
                    <div class="row g-3" id="emergencyList"></div>
                </article>
            </div>
            <div class="col-lg-5">
                <article class="soft-card hospital-card h-100"><span class="hospital-tag"><svg class="icon">
                            <use href="#i-map" />
                        </svg> <span data-i18n="nearestHospital">NEAREST HOSPITAL</span></span>
                    <h3 id="hospitalName">RSI Sultan Hadlirin Jepara</h3>
                    <p id="hospitalAddress">Jl. Jepara – Bangsri Km. 3, Kuwasen</p>
                    <div class="hospital-actions"><a class="outline-action" id="hospitalPhone"
                            href="tel:+62291597723"><svg class="icon">
                                <use href="#i-phone" />
                            </svg><span data-i18n="callHospital">Call hospital</span></a><a class="outline-action"
                            id="hospitalMap" href="https://maps.google.com" rel="noopener noreferrer"
                            target="_blank"><svg class="icon">
                                <use href="#i-map" />
                            </svg><span data-i18n="viewMap">View map</span></a></div><span class="hospital-extra"
                        data-i18n="emergencyNote">For urgent assistance, contact emergency services first.</span>
                </article>
            </div>
        </div>
    </section>

    <section class="content-section more-section" id="more" aria-labelledby="moreTitle">
        <div class="section-heading">
            <div>
                <div class="eyebrow"><span class="eyebrow-dot"></span><span data-i18n="sectionFour">04 / GOOD TO
                        KNOW</span></div>
                <h2 id="moreTitle" data-i18n="moreTitle">More about your stay.</h2>
                <p data-i18n="moreSubtitle">Helpful details and a few simple house guidelines.</p>
            </div>
        </div>
        <div class="row g-4">
            <div class="col-lg-6">
                <article class="more-card">
                    <div class="more-icon"><svg class="icon">
                            <use href="#i-home" />
                        </svg></div>
                    <div class="more-body">
                        <h3 data-i18n="rulesTitle">House rules</h3>
                        <p data-i18n="rulesBody"><strong>No smoking inside the rooms.</strong> Outdoor smoking is
                            permitted; please use an ashtray and extinguish cigarettes fully.</p>
                        <div class="status-note"><span class="status-dot"></span><span data-i18n="rulesPending">Quiet
                                hours and visitor rules will be added soon.</span>
                        </div>
                    </div>
                </article>
            </div>
            <div class="col-lg-6">
                <article class="more-card">
                    <div class="more-icon"><svg class="icon">
                            <use href="#i-lock" />
                        </svg></div>
                    <div class="more-body">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <h3 data-i18n="stayBasicsTitle">Stay basics</h3><span class="coming-tag"
                                data-i18n="comingSoon">COMING SOON</span>
                        </div>
                        <p data-i18n="stayBasicsBody">Check-in, check-out, housekeeping, air conditioning, TV, hot
                            water and safe box.</p>
                    </div>
                </article>
            </div>
            <div class="col-lg-6">
                <article class="more-card">
                    <div class="more-icon"><svg class="icon">
                            <use href="#i-shield" />
                        </svg></div>
                    <div class="more-body">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <h3 data-i18n="poolTitle">Pool, safety & evacuation</h3><span class="coming-tag"
                                data-i18n="comingSoon">COMING SOON</span>
                        </div>
                        <p data-i18n="poolBody">Pool hours, evacuation routes, assembly point, first-aid kit and
                            fire extinguisher details.</p>
                    </div>
                </article>
            </div>
            <div class="col-lg-6">
                <article class="more-card">
                    <div class="more-icon"><svg class="icon">
                            <use href="#i-map" />
                        </svg></div>
                    <div class="more-body">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <h3 data-i18n="aroundTitle">Around Jepara</h3><span class="coming-tag"
                                data-i18n="comingSoon">COMING SOON</span>
                        </div>
                        <p data-i18n="aroundBody">Restaurants, shops, pharmacies, ATMs, activities and
                            transportation recommendations.</p>
                    </div>
                </article>
            </div>
        </div>
        <div class="checkout-banner">
            <div class="checkout-symbol"><svg class="icon">
                    <use href="#i-smile" />
                </svg></div>
            <div>
                <h3 data-i18n="checkoutTitle">Until next time.</h3>
                <p data-i18n="checkoutBody">Check-out instructions and a way to leave feedback will be available
                    soon. We hope you enjoy every moment of your stay.</p>
            </div><span class="coming-tag light-tag" data-i18n="comingSoon">COMING SOON</span>
        </div>

    </section>


@endsection
