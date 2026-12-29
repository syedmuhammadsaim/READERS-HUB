<?php include 'header.php';
include 'body_start.php'; ?>
<script src="js/vendor/modernizr-3.5.0.min.js"></script>

<style>
    /* About Page: warm cream + brown + gold palette */
body {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    background-color: #faf6f0;
    color: #2a211c;
}

h1, h2, h3, h4, p {
    margin: 0;
    padding: 0;
}

/* About Us Section */
.about-us {
    padding: 60px 20px 40px;
    background-color: #faf6f0;
    margin-bottom: 0;
}

.about-us .library-image {
    width: 100%;
    height: 360px;
    object-fit: cover;
    border-radius: 16px;
    box-shadow: 0 14px 34px rgba(43, 29, 22, 0.18);
    display: block;
}

.about-us p {
    font-size: 16px;
    color: #4a3a30;
    line-height: 1.8;
    margin: 0 0 14px;
    text-align: left;
}

/* Why Section */
.about-why {
    padding: 30px 0 60px;
    background-color: #faf6f0;
}

.about-why .section__title--3 h2 {
    color: #2b1d16;
}

.about-why .section__title--3 p {
    color: #8a7868;
}

.skill-container {
    margin-top: 24px;
}

.single-skill {
    margin-bottom: 20px;
}

.single-skill p {
    font-size: 15px;
    color: #2b1d16;
    font-weight: 500;
    margin-bottom: 6px;
}

.progress {
    background-color: #efe3d6;
    border-radius: 20px;
    overflow: hidden;
    height: 10px;
}

.progress-bar {
    background: linear-gradient(90deg, #b5653a 0%, #d9a05b 100%);
    height: 10px;
    border-radius: 20px;
}

.about-why h3 {
    color: #b5653a;
    font-size: 16px;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    margin-bottom: 6px;
}

.about-why h2 {
    color: #2b1d16;
    font-size: 30px;
    margin-bottom: 14px;
}

.about-why .about-text {
    color: #4a3a30;
    font-size: 15.5px;
    line-height: 1.85;
    margin-bottom: 18px;
}

.about-why strong {
    color: #2b1d16;
}

/* Team Section */
.wn__team__area {
    padding: 60px 20px 70px;
    background-color: #faf6f0;
}

.section__title--3 {
    margin-bottom: 40px;
}

.section__title--3 h2 {
    font-size: 28px;
    color: #2b1d16;
    letter-spacing: 1px;
    margin-bottom: 10px;
}

.section__title--3 p {
    font-size: 14px;
    color: #8a7868;
}

.wn__team {
    text-align: center;
    margin-bottom: 30px;
    box-shadow: 0 10px 26px rgba(43, 29, 22, 0.10);
    border-radius: 14px;
    background-color: #fff;
    border: 1px solid #f0e4d6;
    overflow: hidden;
    transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.wn__team:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 34px rgba(43, 29, 22, 0.16);
}

.wn__team .thumb img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    object-position: top center;
    border-bottom: 3px solid #d9a05b;
}

.wn__team .content {
    padding: 20px 20px 22px;
}

.wn__team .content h4 {
    font-size: 18px;
    color: #2b1d16;
    margin-bottom: 4px;
    letter-spacing: 0.5px;
}

.wn__team .content p {
    font-size: 13.5px;
    color: #b5653a;
    font-weight: 500;
    margin-bottom: 14px;
}

.team__social__net {
    display: flex;
    justify-content: center;
    gap: 10px;
    padding: 0;
    list-style: none;
}

.team__social__net li a {
    font-size: 17px;
    color: #8a7868;
    transition: color 0.3s ease;
}

.team__social__net li a:hover {
    color: #b5653a;
}

/* Media Queries */
@media (max-width: 768px) {
.about-us,
.wn__team__area {
padding: 35px 15px;
}

h1, h2, h3 {
font-size: 24px;
}

.about-us .library-image {
height: 240px;
}

.about-why h2 {
    font-size: 24px;
}

.section__title--3 h2 {
font-size: 22px;
}

.wn__team .thumb img {
    height: 280px;
}

}

</style>
<!-- Start breadcrumb area -->
<div class="ht__breadcrumb__area bg-image--3">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__inner text-center">
                    <h2 class="breadcrumb-title">About us</h2>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End breadcrumb area -->
<!-- Start About Area -->
<div class="about-us">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 col-md-12 mb-4 mb-lg-0">
                <img src="Images/pexels-repuding-12064.jpg"
                    alt="Library Image"
                    class="library-image">
            </div>
            <div class="col-lg-6 col-md-12">
                <p>
                    Welcome to READERS-HUB, an online bookstore built for book lovers in Pakistan. We offer a hand-picked
                    collection of real books across many genres, from thrilling novels and timeless classics to non-fiction,
                    self-help and children's books.
                </p>
                <p>
                    Our goal is simple: to connect every reader with their next great book. Browse easily, find honest
                    recommendations, and order online from anywhere in Pakistan, with your books delivered to your door.
                    Join our growing community of readers and discover the joy of reading with READERS-HUB.
                </p>
            </div>
        </div>
    </div>
</div>
<div class="about-why">
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="section__title--3 text-center pb--30">
                <h2>Why Readers Choose READERS-HUB</h2>
                <p>A bookshop built for every reader in Pakistan</p>
            </div>
        </div>
    </div>
    <div class="row align-items-center">
        <div class="col-lg-6 col-sm-12 col-12">
            <div class="content text-start text_style--2">
                <h2>What makes us different</h2>
                <div class="skill-container">
                    <!-- Start single skill -->
                    <div class="single-skill">
                        <p>Happy Readers</p>
                        <div class="progress">
                            <div class="progress-bar wow fadeInLeft" data-wow-duration="0.8s"
                                data-wow-delay=".5s" role="progressbar" aria-valuenow="95" aria-valuemin="0"
                                aria-valuemax="100" style="width:95%"></div>
                        </div>
                    </div>
                    <!-- End single skill -->
                    <!-- Start single skill -->
                    <div class="single-skill">
                        <p>Genuine Book Titles</p>
                        <div class="progress">
                            <div class="progress-bar wow fadeInLeft" data-wow-duration="0.8s"
                                data-wow-delay=".5s" role="progressbar" aria-valuenow="100" aria-valuemin="0"
                                aria-valuemax="100" style="width:100%"></div>
                        </div>
                    </div>
                    <!-- End single skill -->
                    <!-- Start single skill -->
                    <div class="single-skill">
                        <p>Fast Delivery Across Pakistan</p>
                        <div class="progress">
                            <div class="progress-bar wow fadeInLeft" data-wow-duration="0.8s"
                                data-wow-delay=".5s" role="progressbar" aria-valuenow="92" aria-valuemin="0"
                                aria-valuemax="100" style="width:92%"></div>
                        </div>
                    </div>
                    <!-- End single skill -->
                    <!-- Start single skill -->
                    <div class="single-skill">
                        <p>Secure Online Payments</p>
                        <div class="progress">
                            <div class="progress-bar wow fadeInLeft" data-wow-duration="0.8s"
                                data-wow-delay=".5s" role="progressbar" aria-valuenow="100" aria-valuemin="0"
                                aria-valuemax="100" style="width:100%"></div>
                        </div>
                    </div>
                    <!-- End single skill -->
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-sm-12 col-12">
            <div class="content">
                <h3>Buy Books Online</h3>
                <h2>Knowledge Delivered to Your Door</h2>
                <p class="about-text mt--20 mb--20">READERS-HUB brings a carefully selected collection of books to
                    readers across Pakistan. Order online from anywhere, pay securely, and receive your books at
                    your doorstep. From bestsellers and classics to self-help and children's books, every title is
                    hand-picked to help you read more and grow every day.</p>
                <strong>Karachi Address</strong>
                <p>Gulistan-e-Johar, Karachi, Pakistan</p>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Start Team Area -->
<section class="wn__team__area pb--75 bg--white">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section__title--3 text-center">
                    <h2>Meet our team of experts</h2>
                    <p>The people behind READERS-HUB</p>
                </div>
            </div>
        </div>
        <div class="row">
            <!-- Start Single Team -->
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="wn__team">
                    <div class="thumb">
                        <img src="images/about/team/1.jpg" alt="Ahmed Raza">
                    </div>
                    <div class="content text-center">
                        <h4>AHMED RAZA</h4>
                        <p>Founder &amp; Manager</p>
                        <ul class="team__social__net">
                            <li><a href="#"><i class="icon-social-twitter icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-tumblr icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-facebook icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-linkedin icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-pinterest icons"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- End Single Team -->
            <!-- Start Single Team -->
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="wn__team">
                    <div class="thumb">
                        <img src="images/about/team/2.jpg" alt="Ayesha Khan">
                    </div>
                    <div class="content text-center">
                        <h4>AYESHA KHAN</h4>
                        <p>Book Curator</p>
                        <ul class="team__social__net">
                            <li><a href="#"><i class="icon-social-twitter icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-tumblr icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-facebook icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-linkedin icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-pinterest icons"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- End Single Team -->
            <!-- Start Single Team -->
            <div class="col-lg-4 col-md-4 col-sm-6 col-12">
                <div class="wn__team">
                    <div class="thumb">
                        <img src="images/about/team/3.jpg" alt="Bilal Ahmed">
                    </div>
                    <div class="content text-center">
                        <h4>BILAL AHMED</h4>
                        <p>Customer Support Lead</p>
                        <ul class="team__social__net">
                            <li><a href="#"><i class="icon-social-twitter icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-tumblr icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-facebook icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-linkedin icons"></i></a></li>
                            <li><a href="#"><i class="icon-social-pinterest icons"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- End Single Team -->
        </div>
    </div>
</section>

<!-- End Team Area -->
<?php
include 'body_end.php';
include 'footer.php';
?>
<script>
    document.querySelector('#wn__header').classList.add('oth-page')
</script>
