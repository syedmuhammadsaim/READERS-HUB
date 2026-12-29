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
            <span>&copy; 2024 READERS-HUB. All Rights Reserved.</span>
            <span style="display:flex; flex-wrap:wrap; gap:16px;">
                <a href="mailto:<?php echo $main['email']; ?>" style="color:#b9a99b; text-decoration:none;"><?php echo $main['email']; ?></a>
                <span><?php echo $main['phone']; ?></span>
                <span><?php echo $main['address']; ?></span>
            </span>
        </div>
    </div>
</footer>
<!-- //Footer Area -->

</div>
<!-- //Main wrapper -->
<script>
    if ('scrollRestoration' in history) { history.scrollRestoration = 'manual'; }
    function scrollToTopNow() { window.scrollTo(0, 0); document.documentElement.scrollTop = 0; if (document.body) document.body.scrollTop = 0; }
    scrollToTopNow();
    window.addEventListener('load', scrollToTopNow);
    window.addEventListener('pageshow', scrollToTopNow);
    setTimeout(scrollToTopNow, 100);
    setTimeout(scrollToTopNow, 500);
</script>

<!-- JS Files -->
