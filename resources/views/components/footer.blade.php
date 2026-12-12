
<footer class="site-footer">

    <div class="footer-main">

        <div class="footer-brand" data-reveal>
            <a href="{{ route('home') }}" class="footer-logo">
                <span class="footer-logo-mark">R</span>
                <span>
                    RCAPE
                    <small>CONSTRUCTION</small>
                </span>
            </a>

            <p>
                Building with purpose and protecting what matters.
                We are committed to delivering practical construction
                and fencing solutions with quality and care.
            </p>
        </div>

        <div class="footer-links" data-reveal>
            <h3>Quick Links</h3>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('services') }}">Our Services</a>
            <a href="{{ route('contact') }}">Contact Us</a>
        </div>

        <div class="footer-links" data-reveal>
            <h3>Our Services</h3>
            <a href="{{ route('services') }}">Palisade Fencing</a>
            <a href="{{ route('services') }}">ClearVu & Mesh Fencing</a>
            <a href="{{ route('services') }}">General Construction</a>
        </div>

        <div class="footer-contact" data-reveal>
            <h3>Let's Talk</h3>
            <p>Have a project in mind?</p>
            <a href="{{ route('contact') }}" class="footer-cta">
                Discuss Your Project ↗
            </a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>
            © {{ date('Y') }} RCape Construction.
            All rights reserved.
        </p>

        <a href="{{ route('home') }}">Built with Purpose.</a>
    </div>

</footer>
