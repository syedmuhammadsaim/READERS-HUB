<!-- Footer Area -->
<footer id="wn__footer" class="footer__area" style="background:#2b1d16; color:#e8ddd3; margin-top:50px;">
    <div style="max-width:1100px; margin:0 auto; padding:36px 20px 26px; display:flex; flex-wrap:wrap; align-items:flex-start; justify-content:space-between; gap:24px;">
        <div style="max-width:320px;">
            <a href="index.php" style="display:inline-block;">
                <img src="Images/main_images/<?php echo $main['logo'] ?>" alt="READERS-HUB" style="width:120px; height:auto; display:block;">
            </a>
            <p style="margin:10px 0 0; font-size:14px; line-height:1.6; color:#b9a99b;">
                Your one-stop shop for all your reading needs. Discover books, join events, and enjoy reading with us.
            </p>
        </div>
        <ul style="list-style:none; display:flex; flex-wrap:wrap; gap:28px; margin:6px 0 0; padding:0;">
            <li><a href="index.php" style="color:#e8ddd3; text-decoration:none; font-size:15px;">Home</a></li>
            <li><a href="shop.php" style="color:#e8ddd3; text-decoration:none; font-size:15px;">Shop</a></li>
            <li><a href="Competitions.php" style="color:#e8ddd3; text-decoration:none; font-size:15px;">Events</a></li>
            <li><a href="about.html" style="color:#e8ddd3; text-decoration:none; font-size:15px;">About</a></li>
            <li><a href="contact.html" style="color:#e8ddd3; text-decoration:none; font-size:15px;">Contact</a></li>
        </ul>
    </div>
    <div style="border-top:1px solid rgba(255,255,255,0.12);">
        <div style="max-width:1100px; margin:0 auto; padding:14px 20px; display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px; font-size:13px; color:#b9a99b;">
            <span>&copy; 2024 READERS-HUB. All Rights Reserved. | <a href="Admin/index.php" target="_blank" style="color:#d9a05b; text-decoration:none;">Admin</a></span>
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

<!-- JS Files -->
