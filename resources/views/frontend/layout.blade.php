<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar Center Search</title>
    <link rel="stylesheet" href="{{ asset('asset/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/style.css') }}">
    <link rel="stylesheet" href="{{ asset('asset/fontawesome-free-6.7.2-web/css/all.min.css') }}">
    <style>
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body class="bg-light">

    @include('frontend.part.navbar')

    @yield('content')

    @include('frontend.part.footer')


    
    <script src="{{ asset('asset/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('asset/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('asset/script.js') }}"></script>
    <script src="{{ asset('asset/cart.js') }}"></script>
    @yield('script')
    <script>

        // $('.category-checkbox').on('change', function() {
        //     let slugs = [];

        //     $('.category-checkbox:checked').each(function() {
        //         slugs.push($(this).val());
        //     });

        //     // build new url
        //     let newUrl = "{{ url('/productspage') }}" + (slugs.length > 0 ? "?category=" + slugs.join(',') : '');

        //     // page reload version
        //     window.location.href = newUrl;

        //     // Ajax only version (page reload မချင်ရင်)

        //     $.ajax({
        //         url: newUrl,
        //         type: "GET",
        //         success: function(res) {
        //             let html = $(res).find('#productList').html();
        //             $('#productList').html(html);
        //         }
        //     });

        // });

        function buildUrl() {
            // ✅ Category
            let slugs = [];
            $('.category-checkbox:checked').each(function() {
                slugs.push($(this).val());
            });

            // ✅ Price
            let minPrice = $('#minPrice').val();
            let maxPrice = $('#maxPrice').val();

            let params = [];
            if (slugs.length > 0) {
                params.push("category=" + slugs.join(','));
            }
            if (minPrice) {
                params.push("min_price=" + minPrice);
            }
            if (maxPrice) {
                params.push("max_price=" + maxPrice);
            }

            return "{{ url('/productspage') }}" + (params.length > 0 ? "?" + params.join('&') : '');
        }

        // ✅ Category change
        $('.category-checkbox').on('change', function() {
            let newUrl = buildUrl();

            window.location.href = newUrl;


            $.ajax({
                url: newUrl,
                type: "GET",
                success: function(res) {
                    let html = $(res).find('#productList').html();
                    $('#productList').html(html);
                }
            });

        });

        $('#applyFilter').on('click', function() {
            let newUrl = buildUrl();
            window.location.href = newUrl;


            $.ajax({
                url: newUrl,
                type: "GET",
                success: function(res) {
                    let html = $(res).find('#productList').html();
                    $('#productList').html(html);
                }
            });

        });
        $('#decreaseQuantity').click(function() {
            //alert("dkjldkkd");
            let current = $('#quantity').val();
            if (current > 1) {
                $('#quantity').val(--current);
            }
        });
        $('#increaseQuantity').click(function() {
            //alert("dkjldkkd");
            let current = $('#quantity').val();
            $('#quantity').val(++current);
        });
    </script>


</body>

</html>
