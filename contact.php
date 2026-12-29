<?php include 'header.php';
include 'body_start.php'; ?>
<!-- Start breadcrumb area -->
<div class="ht__breadcrumb__area bg-image--6">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb__inner text-center">
                    <h2 class="breadcrumb-title">Contact Us</h2>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End breadcrumb area -->
<!-- Start Contact Area -->
<section class="wn_contact_area bg--white pt--80 pb--80">
    <div class="google__map pb--80">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="mapouter">
                        <div class="gmap_canvas">
                            <iframe id="gmap_canvas" src="https://maps.google.com/maps?q=Gulistan-e-Johar%2C%20Karachi%2C%20Pakistan&amp;t=&amp;z=13&amp;ie=UTF8&amp;iwloc=&amp;output=embed"></iframe>
                            <a href="https://sites.google.com/view/maps-api-v2/mapv2"></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-12">
                <div class="contact-form-wrap">
                    <h2 class="contact__title">Get in touch</h2>
                    <p>Have a question about a book or an order? Send us a message and our team will reply soon.</p>
                    <form id="contact-form" action="code.php" method="post">
                        <div class="single-contact-form space-between">
                            <input type="text" id="name" name="contact_name" placeholder="Name*" required>
                            <input type="email" id="email" name="contact_email" placeholder="Email*" required>
                        </div>
                        <div class="single-contact-form">
                            <input type="text" id="subject" name="contact_subject" placeholder="Subject*" required>
                        </div>
                        <div class="single-contact-form message">
                            <textarea name="message" id="contact_message" placeholder="Type your message here.." required></textarea>
                        </div>
                        <div class="contact-btn">
                            <button type="submit" id="btn" name="contact_send" value="send">Send Email</button>
                        </div>
                    </form>
                </div>
                <div class="form-output">
                    <p class="form-messege">
                </div>
            </div>
            <div class="col-lg-4 col-12 md-mt-40 sm-mt-40">
                <div class="wn__address">
                    <h2 class="contact__title">Get office info.</h2>
                    <p>READERS-HUB is an online bookstore based in Karachi, Pakistan. Visit us or contact us from Monday to Saturday, 10 AM to 8 PM.</p>
                    <div class="wn__addres__wreapper">

                        <div class="single__address">
                            <i class="icon-location-pin icons"></i>
                            <div class="content">
                                <span>address:</span>
                                <p><?php echo $main['address']; ?>, Pakistan</p>
                            </div>
                        </div>

                        <div class="single__address">
                            <i class="icon-phone icons"></i>
                            <div class="content">
                                <span>Phone Number:</span>
                                <p><?php echo $main['phone']; ?></p>
                            </div>
                        </div>

                        <div class="single__address">
                            <i class="icon-envelope icons"></i>
                            <div class="content">
                                <span>Email address:</span>
                                <p><?php echo $main['email']; ?></p>
                            </div>
                        </div>

                        <div class="single__address">
                            <i class="icon-globe icons"></i>
                            <div class="content">
                                <span>website address:</span>
                                <p><?php echo $main['website_link']; ?></p>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Contact Area -->
<?php include 'body_end.php';
include 'footer.php'; ?>
<script>
    document.querySelector('#wn__header').classList.add('oth-page')
</script>