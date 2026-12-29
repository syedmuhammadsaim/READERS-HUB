<?php
include 'header.php';

include 'body_start.php';
?>

<!-- Start Slider area -->
<div class="slider-area brown__nav slider--15 slide__activation slide__arrow01 owl-carousel owl-theme">
    <!-- Start Single Slide -->
    <div class="slide animation__style10 bg-image--1 fullscreen align__center--left">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="slider__content">
                        <div class="contentbox">
                            <h2>Discover <span>your </span></h2>
                            <h2>next great <span>read </span></h2>
                            <h2>at <span>READERS-HUB </span></h2>
                            <a class="shopbtn" href="shop.php">shop now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Single Slide -->
    <!-- Start Single Slide -->
    <div class="slide animation__style10 bg-image--7 fullscreen align__center--left">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="slider__content">
                        <div class="contentbox">
                            <h2>Real <span>books </span></h2>
                            <h2>for every <span>reader </span></h2>
                            <h2>in <span>Pakistan </span></h2>
                            <a class="shopbtn" href="shop.php">browse books</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Single Slide -->
</div>
<!-- End Slider area -->
<!-- Start BEst Seller Area -->
<section class="wn__product__area brown--color pt--80  pb--30">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section__title text-center">
                    <h2 class="title__be--2">New <span class="color--theme">Products</span></h2>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                        suffered lebmid alteration in some ledmid form</p>
                </div>
            </div>
        </div>
        <!-- Start Single Tab Content -->
        <div class="furniture--4 border--round arrows_style owl-carousel owl-theme mt--50">
            <?php
            $new = mysqli_query(connection(), "SELECT * FROM `books` ORDER BY `books`.`id` DESC");
            foreach ($new as $n) {
            ?>
                <!-- Start Single Product -->
                <div class="product product__style--3">
                    <div class="product__thumb" style="height:400px;">
                        <a class="first__img h-100" href="single_product.php?pid=<?= $n['id'] ?>"><img src="Images/books_images/<?= $n['book_img1'] ?>"
                                alt="product image" class="h-100"></a>
                        <a class="second__img animation1 h-100" href="single_product.php?pid=<?= $n['id'] ?>"><img
                                src="Images/books_images/<?= $n['book_img2'] ?>" alt="product image" class="h-100"></a>
                        <div class="hot__box">
                            <span class="hot-label">New Arrival</span>
                        </div>
                    </div>
                    <div class="product__content content--center">
                        <h4><a href="single_product.php?pid=<?= $n['id'] ?>"><?= $n['book_name'] ?></a></h4>
                        <ul class="price d-flex">
                            <li>RS <?= $n['after_discount_price'] ?></li>
                            <li class="old_price">RS <?= $n['book_price'] ?></li>
                        </ul>
                        <div class="action">
                            <div class="actions_inner">
                                <ul class="add_to_links">
                                    <li><a class="cart" href="cart.html"><i class="bi bi-shopping-bag4"></i></a>
                                    </li>
                                    <li><a class="wishlist" href="wishlist.php"><i
                                                class="bi bi-shopping-cart-full"></i></a></li>
                                </ul>
                            </div>
                        </div>
                        <div class="product__hover--content">
                            <ul class="rating d-flex">
                                <li class="on"><i class="fa fa-star-o"></i></li>
                                <li class="on"><i class="fa fa-star-o"></i></li>
                                <li class="on"><i class="fa fa-star-o"></i></li>
                                <li><i class="fa fa-star-o"></i></li>
                                <li><i class="fa fa-star-o"></i></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Start Single Product -->
            <?php
            }
            ?>


        </div>
        <!-- End Single Tab Content -->
    </div>
</section>
<!-- Best Sale Area -->
<section class="best-seel-area pt--80 pb--60">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section__title text-center pb--50">
                    <h2 class="title__be--2">Best <span class="color--theme">Seller </span></h2>
                    <p>There are many variations of passages of Lorem Ipsum available, but the majority have
                        suffered lebmid alteration in some ledmid form</p>
                </div>
            </div>
        </div>
    </div>
    <div class="slider center">
        <?php
        $last=mysqli_query(connection(), "SELECT * FROM books ORDER BY RAND() LIMIT 8");
        foreach ($last as $n) {
        ?>
        <!-- Single product start -->
        <div class="product product__style--3">
            <div class="product__thumb" style="height:250px;">
                <a class="first__img h-100" href="single_product.php?pid=<?= $n['id'] ?>"><img src="Images/books_images/<?= $n['book_img1'] ?>"
                        alt="product image" class="h-100"></a>
            </div>
            <div class="product__content content--center">
                <div class="action">
                    <div class="actions_inner">
                        <ul class="add_to_links">
                            <li><a class="cart" href="cart.html"><i class="bi bi-shopping-bag4"></i></a></li>
                            <li><a class="compare" href="#"><i class="bi bi-heart-beat"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="product__hover--content">
                    <ul class="rating d-flex">
                        <li class="on"><i class="fa fa-star-o"></i></li>
                        <li class="on"><i class="fa fa-star-o"></i></li>
                        <li class="on"><i class="fa fa-star-o"></i></li>
                        <li><i class="fa fa-star-o"></i></li>
                        <li><i class="fa fa-star-o"></i></li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Single product end -->
        <?php
        }
        ?>
    </div>
</section>
<!-- Best Sale Area Area -->
<?php
include 'body_end.php';
include 'footer.php';
?>