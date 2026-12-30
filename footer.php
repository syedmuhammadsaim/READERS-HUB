<script src="js/vendor/jquery.min.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/vendor/bootstrap.min.js"></script>
<script src="js/plugins.js"></script>
<script src="js/active.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    function cartcount() {
        $.ajax({
            url: 'code.php',
            method: 'post',
            data: {
                cartcount: 1
            },
            success: function(response) {
                $("#cart_count").html(response);
            }
        })
    }
    function wishlistcount() {
        $.ajax({
            url: 'code.php',
            method: 'post',
            data: {
                wishlistcount: 1
            },
            success: function(response) {
                $("#wishlist_count").html(response);
            }
        })
    }
    cartcount();
    wishlistcount();
    setInterval(function() {
        cartcount();
        wishlistcount();
    }, 1000);

    // Live search in the header search popup
    var searchTimer = null;
    function escapeSearchHtml(str) {
        return String(str).replace(/[&<>"']/g, function(c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }
    $(document).on('input', '#live_search_input', function() {
        var q = $(this).val().trim();
        var box = $('#live_search_results');
        clearTimeout(searchTimer);
        if (q.length === 0) {
            box.removeClass('is-open').html('');
            return;
        }
        searchTimer = setTimeout(function() {
            $.ajax({
                url: 'code.php',
                method: 'post',
                dataType: 'json',
                data: { live_search: q },
                success: function(list) {
                    var html = '';
                    if (!list || list.length === 0) {
                        html = '<div class="ls-empty">No books found</div>';
                    } else {
                        list.forEach(function(b) {
                            html += '<a href="single_product.php?pid=' + b.id + '">' +
                                '<img src="' + escapeSearchHtml(b.image) + '" alt="">' +
                                '<span class="ls-info">' +
                                '<span class="ls-name">' + escapeSearchHtml(b.name) + '</span>' +
                                '<span class="ls-meta">' + escapeSearchHtml(b.author || '') + '</span>' +
                                '</span>' +
                                '<span class="ls-price">Rs ' + escapeSearchHtml(b.price) + '</span>' +
                                '</a>';
                        });
                    }
                    box.html(html).addClass('is-open');
                }
            });
        }, 250);
    });
    $(document).on('keydown', '#live_search_input', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            var first = $('#live_search_results a').first();
            if (first.length) {
                window.location.href = first.attr('href');
            }
        }
    });
    $(document).on('click', '.search_active .close__wrap', function() {
        $('#live_search_results').removeClass('is-open').html('');
        $('#live_search_input').val('');
    });
    });
</script>
</body>

</html>