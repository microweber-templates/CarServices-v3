@extends('templates.base::layouts.master')

@section('head')
<style>
    body.CarServices .navigation-holder,
    body.CarServices #footer-layout,
    body.CarServices .mw-powered-by { display: none !important; }
    .garage { color: #222; background: #fff; font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif; }
    .garage h1, .garage h2, .garage h3, .garage p, .garage a, .garage li, .garage label, .garage button, .garage span {
        font-family: "Segoe UI", "Helvetica Neue", Arial, sans-serif;
    }
    .garage a { text-decoration: none; }
    .garage-header { position: absolute; top: 0; left: 0; right: 0; z-index: 5; color: #fff; }
    .garage-bar {
        display: flex; align-items: center; justify-content: space-between; gap: 16px;
        max-width: 1180px; margin: 0 auto; padding: 22px 20px;
    }
    .garage-wordmark { color: #fff; font-weight: 700; font-size: 22px; }
    .garage-nav { display: flex; gap: 26px; list-style: none; margin: 0; padding: 0; }
    .garage-nav a { color: #fff; font-size: 15px; }
    .garage-hours { color: #fff; font-size: 14px; text-align: right; line-height: 1.4; }
    .garage-hero {
        min-height: 640px; display: flex; align-items: center; justify-content: center;
        text-align: center; color: #fff; background: #1c1c1c center / cover no-repeat;
        position: relative;
    }
    .garage-hero::before { content: ""; position: absolute; inset: 0; background: rgba(0,0,0,0.28); }
    .garage-hero-copy { position: relative; z-index: 1; max-width: 860px; padding: 120px 20px 60px; }
    .garage-hero h1 { color: #fff; font-size: 40px; font-weight: 600; letter-spacing: 0.04em; margin: 0 0 14px; line-height: 1.25; }
    .garage-hero p { margin: 0 0 22px; font-size: 16px; }
    .garage-btn {
        display: inline-block; background: #1a3fbf; color: #fff; padding: 12px 28px; font-weight: 600;
    }
    .garage-btn:hover { background: #15349a; color: #fff; }
    .garage-wrap { max-width: 1040px; margin: 0 auto; padding: 28px 20px; }
    .garage-contact {
        display: grid; grid-template-columns: 280px 1fr; background: #ececec; margin-top: 28px;
    }
    .garage-contact-copy { padding: 36px 28px; }
    .garage-contact h2 { margin: 0 0 22px; font-size: 32px; }
    .garage-contact p { margin: 0 0 14px; }
    .garage-contact a { color: #1a3fbf; }
    .garage-map {
        min-height: 280px; background:
            linear-gradient(#d9d9d9, #d9d9d9) center / 100% 8px no-repeat,
            linear-gradient(#c5c5c5, #c5c5c5) center / 8px 100% no-repeat,
            #e7e4dc;
        display: flex; align-items: flex-end; padding: 18px;
    }
    .garage-map strong { background: #fff; padding: 8px 12px; }
    .garage-about p { color: #444; line-height: 1.6; max-width: 820px; margin: 18px auto; }
    .garage-suits { text-align: center; color: #666; margin: 10px 0 22px; }
    .garage-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; }
    .garage-grid img { width: 100%; height: 150px; object-fit: cover; display: block; }
    .garage-services { text-align: center; padding: 64px 20px 20px; }
    .garage-services h2 { font-size: 36px; margin: 0 0 8px; }
    .garage-services .garage-lead { color: #888; margin: 0 0 28px; }
    .garage-service-row {
        max-width: 1040px; margin: 0 auto 40px; display: grid;
        grid-template-columns: 180px 1fr 320px; gap: 24px; text-align: left; align-items: center;
    }
    .garage-service-nav { list-style: none; margin: 0; padding: 0 16px 0 0; border-right: 1px solid #ddd; }
    .garage-service-nav li { margin: 0 0 14px; color: #9a9a9a; font-size: 13px; letter-spacing: 0.04em; }
    .garage-service-nav .is-on { color: #222; font-weight: 700; }
    .garage-service-row h3 { margin: 0 0 10px; font-size: 28px; }
    .garage-service-row ul { margin: 0; padding-left: 18px; color: #444; line-height: 1.7; }
    .garage-service-row img { width: 100%; height: 180px; object-fit: cover; }
    .garage-comfort { background: #f3f3f3; text-align: center; padding: 70px 20px; }
    .garage-comfort h2 { font-size: 36px; margin: 0 0 8px; }
    .garage-comfort .garage-lead { color: #777; margin: 0 0 36px; }
    .garage-comfort-grid { max-width: 900px; margin: 0 auto; display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .garage-comfort h3 { margin: 10px 0 6px; }
    .garage-comfort p { color: #666; font-size: 14px; margin: 0; }
    .garage-icon { width: 48px; height: 48px; }
    .garage-promos { padding: 70px 20px; }
    .garage-promos h2 { text-align: center; font-size: 36px; margin: 0; }
    .garage-promos .garage-lead { text-align: center; color: #888; }
    .garage-promo {
        max-width: 980px; margin: 28px auto; display: grid; grid-template-columns: 1fr 360px; gap: 28px; align-items: center;
    }
    .garage-promo img { width: 100%; height: 210px; object-fit: cover; }
    .garage-date { color: #999; font-size: 12px; letter-spacing: 0.08em; }
    .garage-promo h3 { margin: 8px 0; font-size: 22px; }
    .garage-promo a { color: #1a3fbf; }
    .garage-reviews { background: #f3f3f3; padding: 70px 20px; }
    .garage-reviews h2 { text-align: center; font-size: 36px; margin: 0 0 28px; }
    .garage-review-grid { max-width: 1040px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .garage-review { background: #fff; border: 1px solid #e5e5e5; padding: 22px; }
    .garage-review h3 { margin: 0; text-align: center; }
    .garage-review .garage-car { text-align: center; color: #666; margin: 4px 0 10px; font-size: 14px; }
    .garage-review p { margin: 0; color: #444; }
    .garage-request { padding: 70px 20px 40px; }
    .garage-request h2 { text-align: center; font-size: 36px; margin: 0 0 8px; }
    .garage-request .garage-lead { text-align: center; color: #777; }
    .garage-form { max-width: 640px; margin: 24px auto 0; display: grid; gap: 12px; }
    .garage-form label { font-weight: 600; }
    .garage-form input, .garage-form select, .garage-form textarea {
        width: 100%; border: 1px solid #ccc; padding: 10px; font: inherit;
    }
    .garage-footer { background: #111; color: #eee; padding: 40px 20px; }
    .garage-footer-grid { max-width: 1040px; margin: 0 auto; display: grid; grid-template-columns: 1.3fr 1fr 1fr; gap: 18px; }
    .garage-footer h2 { color: #fff; font-size: 22px; margin: 0 0 10px; }
    .garage-footer a { color: #d7d7d7; }
    .garage-footer ul { list-style: none; display: flex; gap: 14px; margin: 12px 0 0; padding: 0; }
    .garage-copy { background: #f4f4f4; color: #777; text-align: center; padding: 14px; font-size: 13px; margin: 0; }
    @media (max-width: 800px) {
        .garage-bar, .garage-contact, .garage-service-row, .garage-comfort-grid, .garage-promo, .garage-review-grid, .garage-footer-grid { display: block; }
        .garage-grid { grid-template-columns: 1fr 1fr; }
        .garage-hero h1 { font-size: 28px; }
        .garage-hours { text-align: left; margin-top: 8px; }
    }
</style>
@endsection

@section('content')
<div class="garage" id="top">
    <header class="garage-header">
        <div class="garage-bar">
            <a class="garage-wordmark" href="#top">Auto repair</a>
            <nav aria-label="Primary">
                <ul class="garage-nav">
                    <li><a href="#about">About us</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contacts">Contacts</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                </ul>
            </nav>
            <p class="garage-hours">Mon-Sat: 10:00 – 21:00</p>
        </div>
    </header>

    <section class="garage-hero" style="background-image: linear-gradient(rgba(0,0,0,0.25), rgba(0,0,0,0.35)), url('{{ template_asset('img/shop/hero-car.jpg') }}');">
        <div class="garage-hero-copy">
            <h1>QUALITY PROFESSIONAL SERVICE IN NUREMBERG</h1>
            <p>Toyota, Honda, Subaru, Nissan, Suzuki, Mazda, Mitsubishi</p>
            <a class="garage-btn" href="#request">Online registration</a>
        </div>
    </section>

    <div class="garage-wrap" id="contacts">
        <div class="garage-contact">
            <div class="garage-contact-copy">
                <h2>Contact us:</h2>
                <p><a href="tel:+123456789">+12 345 6789</a></p>
                <p><a href="mailto:email@yourwebsite.com">email@yourwebsite.com</a></p>
                <p>www.yourwebsite.com</p>
                <p>Pirckheimerstraße, 123A, Nuremberg</p>
                <p>To follow them and know about them follow us.</p>
            </div>
            <div class="garage-map" role="img" aria-label="Map of the shop">
                <strong>Pirckheimerstraße, 123A, Nuremberg</strong>
            </div>
        </div>
    </div>

    <section class="garage-about" id="about">
        <div class="garage-wrap">
            <p>Welcome to the leading car service in West Nuremberg. We provide MOT Testing, Servicing, and all other repairs. Regular servicing of your vehicle can extend its life. Because all defects are found before they become a serious problem.</p>
            <p>We use the latest diagnostic equipment to keep up with the demands of modern technology. Whatever your vehicles' needs, we can provide them. Our highly skilled technicians are able to provide servicing, fault troubleshooting, and repairs to all types of vehicles.</p>
            <p class="garage-suits">Our service suits Toyota, Honda, Subaru, Nissan, Suzuki, Mazda, Mitsubishi.</p>
            <div class="garage-grid">
                <img src="{{ template_asset('img/shop/bay-chassis.jpg') }}" alt="Chassis on a frame rack in the body shop">
                <img src="{{ template_asset('img/shop/door-repair.jpg') }}" alt="Mechanic working on a car door">
                <img src="{{ template_asset('img/shop/engine-bay.jpg') }}" alt="Open engine bay">
                <img src="{{ template_asset('img/shop/dash-blur.jpg') }}" alt="Car interior at dusk">
                <img src="{{ template_asset('img/shop/paint-booth.jpg') }}" alt="Car inside a paint booth">
                <img src="{{ template_asset('img/shop/belt-drive.jpg') }}" alt="Serpentine belt and pulleys">
                <img src="{{ template_asset('img/shop/wheel-gun.jpg') }}" alt="Impact wrench on a wheel">
                <img src="{{ template_asset('img/shop/shop-lift.jpg') }}" alt="Cars raised on workshop lifts">
            </div>
        </div>
    </section>

    <section class="garage-services" id="services">
        <h2>Our services</h2>
        <p class="garage-lead">We offer top quality servicing at best prices</p>
        <div class="garage-service-row">
            <ul class="garage-service-nav">
                <li class="is-on">BODY WORKS</li>
                <li>MECHANICAL WORKS</li>
                <li>TYRE REPLACEMENT AND WHEEL ALIGMENT</li>
                <li>ELECTRICAL SERVICES</li>
                <li>ENGINE WORKS</li>
            </ul>
            <div>
                <h3>Body Works</h3>
                <ul>
                    <li>Stone chips</li>
                    <li>Dents</li>
                    <li>Scratches</li>
                    <li>Plastic Bumber Repairs</li>
                    <li>Full Resprais</li>
                    <li>Classis Straightening</li>
                </ul>
            </div>
            <img src="{{ template_asset('img/shop/shop-lift.jpg') }}" alt="Body shop with cars on lifts">
        </div>
    </section>

    <section class="garage-comfort">
        <h2>Waiting in comfort</h2>
        <p class="garage-lead">You can relax in our waiting room while your car is being repaired</p>
        <div class="garage-comfort-grid">
            <div>
                <svg class="garage-icon" viewBox="0 0 48 48" aria-hidden="true"><path d="M16 28h16v6H16zM18 20h12v8H18z" fill="none" stroke="#222" stroke-width="1.6"/><path d="M24 12c2 3 2 5 0 8" fill="none" stroke="#222" stroke-width="1.6"/></svg>
                <h3>Tea &amp; Coffee</h3>
                <p>Tea, coffee and snacks are free for our clients</p>
            </div>
            <div>
                <svg class="garage-icon" viewBox="0 0 48 48" aria-hidden="true"><path d="M10 30c6-8 8-8 14 0M16 26c4-6 6-6 10 0M22 22c3-4 4-4 6 0" fill="none" stroke="#222" stroke-width="1.6"/></svg>
                <h3>Wi-fi</h3>
                <p>You can use our free high-speed internet while waiting for your car</p>
            </div>
            <div>
                <svg class="garage-icon" viewBox="0 0 48 48" aria-hidden="true"><path d="M16 14h16v20H16zM20 34h8" fill="none" stroke="#222" stroke-width="1.6"/></svg>
                <h3>TV</h3>
                <p>We have a television in a waiting room</p>
            </div>
        </div>
    </section>

    <section class="garage-promos">
        <h2>Our promotions</h2>
        <p class="garage-lead">Follow our news and active promo offers</p>
        <article class="garage-promo">
            <div>
                <p class="garage-date">OCTOBER, 15–31</p>
                <h3>Autumn wheels service</h3>
                <p>Best price for wheels services in October: - 30% for those who are in time. Get ready for the winter!</p>
                <p><a href="#services">Learn More</a></p>
            </div>
            <img src="{{ template_asset('img/shop/wheel-gun.jpg') }}" alt="Wheel service in the shop">
        </article>
        <article class="garage-promo">
            <div>
                <p class="garage-date">OCTOBER, 1–25</p>
                <h3>We will change your oil for free if your bill is more than €72€</h3>
                <p>We will change your oil for free if your bill is over 70€. You can pay with a credit or debit card.</p>
            </div>
            <img src="{{ template_asset('img/shop/oil-pour.jpg') }}" alt="Oil poured into an engine">
        </article>
    </section>

    <section class="garage-reviews" id="reviews">
        <h2>Our clients' reviews</h2>
        <div class="garage-review-grid">
            <article class="garage-review">
                <h3>Steven</h3>
                <p class="garage-car">BMW 525</p>
                <p>A very good service. Prices are a bit high for the rendered services (oil change, tune-up &amp; new battery).</p>
            </article>
            <article class="garage-review">
                <h3>Tamish</h3>
                <p class="garage-car">KIA Rio</p>
                <p>This is a great service! I particularly appreciate the mechanic checking their records to see whether some of the scheduled work had already been done.</p>
            </article>
            <article class="garage-review">
                <h3>Leo</h3>
                <p class="garage-car">Honda Brio</p>
                <p>I've left my Toyota late at night with the battery almost dead. I was able to come by the next morning to discuss repairs, and you were able to revive it!</p>
            </article>
            <article class="garage-review">
                <h3>Ronald Mann</h3>
                <p class="garage-car">Nissan X-trail</p>
                <p>If there was a 10 I would give it to you! Very thankful for the good and friendly service.</p>
            </article>
        </div>
    </section>

    <section class="garage-request" id="request">
        <h2>Request our service</h2>
        <p class="garage-lead">Fill out the form below so that we can get in touch with you to set a convenient time</p>
        <form class="garage-form" action="#request" method="get">
            <label for="garage-name">Name</label>
            <input id="garage-name" name="name" type="text">
            <label for="garage-email">Email</label>
            <input id="garage-email" name="email" type="email">
            <label for="garage-model">Car model</label>
            <select id="garage-model" name="model">
                <option>Toyoya</option>
                <option>Honda</option>
                <option>Subaru</option>
                <option>Nissan</option>
                <option>Suzuki</option>
                <option>Mazda</option>
                <option>Mitsubishi</option>
            </select>
            <label for="garage-year">Year</label>
            <input id="garage-year" name="year" type="text">
            <label for="garage-message">Message</label>
            <textarea id="garage-message" name="message" rows="4"></textarea>
            <button class="garage-btn" type="submit">Send</button>
        </form>
    </section>

    <footer class="garage-footer">
        <div class="garage-footer-grid">
            <div>
                <h2>Auto repair</h2>
                <p>Pirckheimerstraße, 123A, Nuremberg</p>
                <ul>
                    <li><a href="#about">About us</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#contacts">Contacts</a></li>
                    <li><a href="#reviews">Reviews</a></li>
                </ul>
            </div>
            <div>
                <p>Phone</p>
                <p><a href="tel:+123456789">+12 345 6789</a></p>
            </div>
            <div>
                <p>Email</p>
                <p><a href="mailto:email@yourwebsite.com">email@yourwebsite.com</a></p>
            </div>
        </div>
    </footer>
    <p class="garage-copy">© All Rights Reserved. Auto repair</p>
</div>
@endsection
