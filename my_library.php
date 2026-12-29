<?php
session_start();
include 'header.php';
include 'body_start.php';
include 'config.php';

if (!isset($_SESSION['user'])) {
    echo "<script>location.assign('user_signin.php');</script>";
    exit;
}
$email = mysqli_real_escape_string(connection(), $_SESSION['user']);

// Fetch purchased PDFs for this user
$q = "SELECT o.id AS order_id, o.book_name, o.author, o.price, o.date_time, b.id AS book_id, b.pdf_file
      FROM orders o
      LEFT JOIN books b ON o.book_id = b.id
      WHERE o.user_id = '$email' AND o.type = 'pdf'
      ORDER BY o.id DESC";
$res = mysqli_query(connection(), $q);
?>
<div class="p-5 bg-light"></div>
<section class="wn__checkout__area section-padding--lg bg__white">
    <div class="container">
        <h3 class="mb-4" style="color:#2b1c15;">My Library (Purchased PDFs)</h3>
        <?php if (mysqli_num_rows($res) == 0) { ?>
            <div class="alert alert-info">You have not purchased any PDFs yet. <a href="shop.php">Browse books</a>.</div>
        <?php } else { ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead style="background:#2b1c15; color:#faf6f0;">
                        <tr>
                            <th>Book</th>
                            <th>Author</th>
                            <th>Price</th>
                            <th>Purchased On</th>
                            <th>Download</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = mysqli_fetch_assoc($res)) {
                        $hasFile = !empty($row['pdf_file']);
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['book_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['author']); ?></td>
                            <td>RS <?php echo (int)$row['price']; ?></td>
                            <td><?php echo htmlspecialchars($row['date_time']); ?></td>
                            <td>
                                <?php if ($hasFile) { ?>
                                    <a href="download_pdf.php?order_id=<?php echo (int)$row['order_id']; ?>" class="btn btn-sm btn-success">Download PDF</a>
                                <?php } else { ?>
                                    <span class="text-muted">PDF not available</span>
                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</section>
<?php
include 'body_end.php';
include 'footer.php';
?>