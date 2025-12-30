            </main>
        </div>
    </div>
    <style>
        .site-footer { position: fixed; left: 0; right: 0; bottom: 0; overflow: hidden; z-index: 1030; }
        body { /* ensure footer space */ padding-bottom: 64px; }
        .site-footer::before, .site-footer::after {
            content: "";
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 35%;
            height: 160%;
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            opacity: 0.9;
            pointer-events: none;
            filter: grayscale(10%);
            will-change: transform;
        }
        .site-footer::before { left: -6%; background-image: url('/projet_clinique/assets/img/pill.svg'); }
        .site-footer::after  { right: -6%; background-image: url('/projet_clinique/assets/img/stethoscope.svg'); }
        .site-footer .footer-content { position: relative; z-index: 2; }
        /* Fixed decorative layer: stays fixed while scrolling, animated */
        .fixed-decor { position: fixed; left: 0; right: 0; bottom: 0; height: 180px; pointer-events: none; z-index: 0; overflow: visible; }
        .fixed-decor .decor { position: absolute; background-repeat: no-repeat; background-position: center; background-size: contain; opacity: 0.06; will-change: transform; }
        @keyframes decorX { from { transform: translateX(-12px) translateY(0); } to { transform: translateX(12px) translateY(0); } }
        @keyframes decorY { from { transform: translateY(6px); } to { transform: translateY(-6px); } }
        .fixed-decor .d1  { left: 2%;  bottom: 8%; width: 90px; height: 90px; background-image: url('/projet_clinique/assets/img/pill.svg'); animation: decorX 8s ease-in-out infinite alternate; }
        .fixed-decor .d2  { left: 12%; bottom: 12%; width: 60px; height: 60px; background-image: url('/projet_clinique/assets/img/stethoscope.svg'); animation: decorY 6s ease-in-out infinite alternate; opacity:0.07 }
        .fixed-decor .d3  { left: 20%; bottom: 6%;  width: 110px; height:110px; background-image: url('/projet_clinique/assets/img/pill.svg'); animation: decorX 12s ease-in-out infinite alternate-reverse; }
        .fixed-decor .d4  { left: 30%; bottom: 10%; width: 70px; height:70px; background-image: url('/projet_clinique/assets/img/stethoscope.svg'); animation: decorY 9s ease-in-out infinite alternate; opacity:0.06 }
        .fixed-decor .d5  { left: 40%; bottom: 6%;  width: 100px; height:100px; background-image: url('/projet_clinique/assets/img/pill.svg'); animation: decorX 10s ease-in-out infinite alternate; }
        .fixed-decor .d6  { left: 50%; bottom: 12%; width: 60px; height:60px; background-image: url('/projet_clinique/assets/img/stethoscope.svg'); animation: decorY 7s ease-in-out infinite alternate-reverse; opacity:0.06 }
        .fixed-decor .d7  { left: 60%; bottom: 8%;  width: 90px; height:90px; background-image: url('/projet_clinique/assets/img/pill.svg'); animation: decorX 11s ease-in-out infinite alternate; }
        .fixed-decor .d8  { left: 68%; bottom: 11%; width: 64px; height:64px; background-image: url('/projet_clinique/assets/img/stethoscope.svg'); animation: decorY 8s ease-in-out infinite alternate; opacity:0.07 }
        .fixed-decor .d9  { left: 76%; bottom: 6%;  width: 120px; height:120px; background-image: url('/projet_clinique/assets/img/pill.svg'); animation: decorX 14s ease-in-out infinite alternate-reverse; }
        .fixed-decor .d10 { left: 84%; bottom: 10%; width: 68px; height:68px; background-image: url('/projet_clinique/assets/img/stethoscope.svg'); animation: decorY 9s ease-in-out infinite alternate; opacity:0.06 }
        .fixed-decor .d11 { left: 90%; bottom: 8%;  width: 80px; height:80px; background-image: url('/projet_clinique/assets/img/pill.svg'); animation: decorX 9s ease-in-out infinite alternate; }
        .fixed-decor .d12 { left: 96%; bottom: 10%; width: 56px; height:56px; background-image: url('/projet_clinique/assets/img/stethoscope.svg'); animation: decorY 6s ease-in-out infinite alternate-reverse; opacity:0.05 }
    </style>

    <footer class="site-footer bg-white text-muted py-3 shadow-sm">
        <div class="container text-center small footer-content">
            &copy; <?= date('Y') ?> Clinique — Conception &nbsp;·&nbsp; <a href="mailto:contact@clinique.local">contact</a>
        </div>
    </footer>

    <!-- Fixed decorative animated layer (won't change header/sidebar/footer positioning) -->
    <div class="fixed-decor" aria-hidden="true">
        <div class="decor d1"></div>
        <div class="decor d2"></div>
        <div class="decor d3"></div>
        <div class="decor d4"></div>
        <div class="decor d5"></div>
        <div class="decor d6"></div>
        <div class="decor d7"></div>
        <div class="decor d8"></div>
        <div class="decor d9"></div>
        <div class="decor d10"></div>
        <div class="decor d11"></div>
        <div class="decor d12"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>