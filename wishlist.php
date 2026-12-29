<?php
include 'header.php';
include 'body_start.php';
?>
<div class="p-5 bg-light"></div>
<!-- wishlist-main-area start -->
<div class="cart-main-area section-padding--lg bg--white">
    <?php
    if (isset($_SESSION['user'])) {
    ?>
        <div class="container">
            <h3 class="mb-4 text-center" style="color:#b5653a; font-weight:600;">Wishlist</h3>
            <div class="row">
                <div class="col-md-12 col-sm-12 ol-lg-12">
                    <div class="table-content wnro__table table-responsive">
                        <table>
                            <thead>
                                <tr class="title-top">
                                    <th class="product-thumbnail">Image</th>
                                    <th class="product-name">Product Name</th>
                                    <th class="product-price">Price</th>
                                    <th class="product-remove">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $wishdata = mysqli_query(connection(), "select wishlist.*, books.book_img1,books.book_name,books.after_discount_price from wishlist inner join books on wishlist.book_id=books.id where user_id='" . $_SESSION['user'] . "'");
                                if (mysqli_num_rows($wishdata) == 0) {
                                    echo "<tr><td colspan='4' class='text-center' style='padding:30px; color:#b5653a;'>Your wishlist is empty. <a href='shop.php'>Browse books</a></td></tr>";
                                }
                                foreach ($wishdata as $data) {
                                ?>
                                    <tr>
                                        <td class="product-thumbnail"><a href="single_product.php?pid=<?= $data['book_id'] ?>"><img src="Images/books_images/<?= $data['book_img1'] ?>" alt="product img"></a></td>
                                        <td class="product-name"><a href="single_product.php?pid=<?= $data['book_id'] ?>"><?= $data['book_name'] ?></a></td>
                                        <td class="product-price"><span class="amount">RS <?= $data['after_discount_price'] ?></span></td>
                                        <td class="product-remove p-4"><button class="btn btn-danger deletewishbtn" data-id="<?= $data['id'] ?>"><i class="fa fa-trash text-white"></i></button></td>
                                    </tr>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="cartbox__btn">
                        <ul class="cart__btn__list d-flex flex-wrap flex-md-nowrap flex-lg-nowrap justify-content-end">
                            <li><a href="shop.php">Continue Shopping</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    <?php
    } else {
        echo "<h3 class='text-center' style='color:#b5653a'>Please Login to View Wishlist</h3>";
    }
    ?>
</div>
<!-- wishlist-main-area end -->
<?php
include 'body_end.php';
include 'footer.php';
?>
<script src="js/vendor/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(".deletewishbtn").on('click', function() {
        var id = $(this).attr('data-id');
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'code.php',
                    method: 'post',
                    data: {
                        delete_wishlist_data: id
                    },
                    success: function(response) {
                        if (response == "success") {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Your book has been removed.",
                                icon: "success"
                            });
                            setTimeout(function() {
                                location.reload();
                            }, 2000);
                        } else {
                            alert(response);
                        }
                    }
                })
            }
        });
    })
</script>