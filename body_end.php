<!-- Footer Area -->
<footer id="wn__footer" class="footer__area" style="background:linear-gradient(135deg,#241812 0%,#3d281b 55%,#5a3a24 100%); color:#efe4d8; margin-top:80px; padding:0; height:auto; min-height:0; border-top:3px solid #d9a05b;">
    <div style="max-width:1100px; margin:0 auto; padding:12px 20px 10px; display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:12px;">
        <div style="max-width:320px;">
            <a href="index.php" style="display:inline-block;">
                <img src="Images/main_images/<?php echo $main['logo'] ?>" alt="READERS-HUB" style="width:100px; height:auto; display:block;">
            </a>
            <p style="margin:8px 0 0; font-size:13px; line-height:1.5; color:#b9a99b;">
                Your one-stop shop for all your reading needs. Discover books, join events, and enjoy reading with us.
            </p>
        </div>
        <ul style="list-style:none; display:flex; flex-direction:column; gap:6px; margin:0; padding:0; line-height:1.4;">
            <li><a href="index.php" style="color:#e8ddd3; text-decoration:none; font-size:14px;">Home</a></li>
            <li><a href="shop.php" style="color:#e8ddd3; text-decoration:none; font-size:14px;">Shop</a></li>
            <li><a href="Competions.php" style="color:#e8ddd3; text-decoration:none; font-size:14px;">Events</a></li>
            <li><a href="about.php" style="color:#e8ddd3; text-decoration:none; font-size:14px;">About</a></li>
            <li><a href="contact.php" style="color:#e8ddd3; text-decoration:none; font-size:14px;">Contact</a></li>
        </ul>
    </div>
    <div style="border-top:1px solid rgba(255,255,255,0.12);">
        <div style="max-width:1100px; margin:0 auto; padding:8px 20px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px; font-size:12px; color:#b9a99b;">
            <span>&copy; 2026 READERS-HUB. All Rights Reserved.</span>
            <span style="display:flex; flex-wrap:wrap; align-items:center; gap:16px;">
                <a href="mailto:<?php echo $main['email']; ?>" style="color:#b9a99b; text-decoration:none;"><?php echo $main['email']; ?></a>
                <span><?php echo $main['phone']; ?></span>
                <span><?php echo $main['address']; ?></span>
                <a class="rh-gh-link" href="https://github.com/syedmuhammadsaim/READERS-HUB" target="_blank" rel="noopener noreferrer">
                    <svg aria-hidden="true" width="15" height="15" viewBox="0 0 16 16" fill="currentColor"><path fill-rule="evenodd" d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.013 8.013 0 0016 8c0-4.42-3.58-8-8-8z"></path></svg>
                    GitHub Project
                </a>
            </span>
        </div>
    </div>
</footer>
<!-- //Footer Area -->

</div>
<!-- //Main wrapper -->
<script>
    (function () {
        if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }
        var userScrolled = false;
        function markUserScroll() { userScrolled = true; }
        ['wheel', 'touchstart', 'touchmove', 'pointerdown', 'mousedown'].forEach(function (evt) {
            window.addEventListener(evt, markUserScroll, { passive: true });
        });
        window.addEventListener('keydown', function (e) {
            if (['ArrowDown', 'ArrowUp', 'PageDown', 'PageUp', 'Home', 'End', ' '].indexOf(e.key) !== -1) {
                userScrolled = true;
            }
        });
        function forceTop() {
            var html = document.documentElement;
            html.style.scrollBehavior = 'auto';
            window.scrollTo(0, 0);
            html.scrollTop = 0;
            if (document.body) document.body.scrollTop = 0;
        }
        function scrollToTopNow() {
            if (userScrolled) return;
            forceTop();
        }
        function revealPage() {
            document.documentElement.classList.remove('rh-boot');
        }
        forceTop();
        scrollToTopNow();
        // If the browser puts back an old scroll position at any time before the
        // user scrolls, return to the top right away.
        window.addEventListener('scroll', function () {
            if (!userScrolled && window.scrollY > 0) forceTop();
        }, { passive: true });
        window.addEventListener('load', function () {
            scrollToTopNow();
            revealPage();
        });
        // Before the page goes into the back/forward cache, hide it. If the user
        // comes back, the page stays hidden until it is reset to the top.
        window.addEventListener('pagehide', function (e) {
            if (e.persisted) document.documentElement.classList.add('rh-boot');
        });
        // Back/forward cache restore: always open at the top, even after user scrolled earlier.
        window.addEventListener('pageshow', function () {
            userScrolled = false;
            forceTop();
            requestAnimationFrame(function () {
                forceTop();
                revealPage();
            });
            setTimeout(function () {
                if (!userScrolled) forceTop();
            }, 50);
            setTimeout(scrollToTopNow, 200);
        });
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) scrollToTopNow();
        });
        [0, 50, 100, 200, 350, 500, 800, 1200, 1800].forEach(function (t) {
            setTimeout(scrollToTopNow, t);
        });
        // Show the page as soon as it is at the top (reveal again on load/pageshow).
        requestAnimationFrame(revealPage);
    })();
</script>

<!-- JS Files -->
