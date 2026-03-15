<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ config('settings.app.favicon_url') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/progressbar.js/1.0.1/progressbar.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

    <title>Auction Report</title>
    <style>
        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            .print-page-break {
                page-break-before: always;
                page-break-after: always;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            /* Remove margins via @page — browser still imposes tiny default margins */
            @page {
                margin: 0;
                size: A4 portrait;
            }

            #printReport {
                display: none !important;
            }

            #main_image {
                height: 499px !important;
            }

            .auction_sheet_image {
                object-fit: fill !important;
                height: 95% !important;
            }

            .auction_details_image {
                object-fit: fill !important;
                height: 85vh !important;
            }

            /* ✅ Hides carousel controls when printing */
            .carousel-control-prev,
            .carousel-control-next {
                display: none !important;
            }

            /* ✅ Optional: hide indicators (thumbnails) if not needed in print */
            .carousel-indicators {
                display: none !important;
            }

        }

        .print-header {
            display: flex;
            gap: 12px;
            align-items: center;
            justify-content: center;
            border-bottom-left-radius: 16px;
            border-bottom-right-radius: 16px;
            margin-bottom: 25px !important;
            background-image: url("{{ asset('images/auctionsheetbg.jpg') }}");
            background-size: cover;
            background-position: center center;
            height: 79px;
            color: #ffffff;
        }

        .customBg {
            background-color: #FAFAFA !important;
            padding: 24px 48px;
        }

        .cardparent {
            border: 1px solid #E1E1E1;
            border-radius: 4px;
        }

        .image-previews {
            margin-top: 16px;
            display: flex;
            justify-content: center;
            gap: 4px;
        }

        .image-previews img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid transparent;
        }

        .image-previews img.active {
            border-color: #007bff;
        }

        .main-title {
            font-size: 29px;
            font-weight: 700;
        }

        .top-headings {
            display: flex;
            justify-content: space-between;
            border: 1px solid #1BAB6E;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 24px;
        }

        .main-image-section>img {
            border-radius: 20px;
            margin-block: 1rem;
            height: 600px;
        }

        .rating-section {
            display: flex;
            flex-direction: column;
            gap: 36px;
            align-items: center;
            justify-content: center;
            background: #FAFAFA;
            border-radius: 25px;
            padding: 38px 60px;
            height: 446px;
        }

        .car-specs-heading {
            font-size: 14px;
            font-weight: 400;
            color: #666;
        }

        .car-specs {
            font-size: 17px;
            font-weight: 600;
            color: #222;
        }

        .car-heading-section {
            display: flex;
            column-gap: 1rem;
        }

        .carousel-inner {
            border-radius: 25px;
        }

        .print-btn {
            background-color: #1bab6e;
            color: white;
            font-size: 14px;
            font-weight: 700;
            color: white;
            padding: .5rem 1rem;
            border-radius: 4px;
            border: none;
        }

        .pointname {
            font-size: 14px;
            font-weight: 600;
            color: #000000;
        }

        .pointdescription {
            font-size: 14px;
            font-weight: 400;
            color: #000000;
        }

        @media (max-width: 1048px) {
            .main-title {
                font-size: 20px;
            }

            .watermark-img {
                top: 15% !important;
                left: 0% !important
            }
        }

        @media screen and (max-width: 767px) {
            .watermark-img {
                top: 55% !important;
                left: 0% !important
            }

            .customBg {
                padding: 24px 12px;
            }

            .auction_sheet_image {
                object-fit: unset !important;
            }

            .auction_details_image {
                object-fit: unset !important;
            }
        }

        .top-title {
            font-size: 24px;
            font-weight: 700;
        }
    </style>

    {{-- Carousel Arrows Style --}}

    <style>
        .carousel-control-prev,
        .carousel-control-next {
            width: 32px;
            height: 32px;
            top: 50%;
            transform: translateY(-50%);
            background-color: #1BAB6E;
            /* active color */
            opacity: 0.5;
            border-radius: 50%;
            z-index: 10;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-size: 50% 50%;
        }

        .carousel-control-prev-icon {
            background-position: 7px center;
            /* shift right for left arrow */
        }

        /* Outer margin to shift buttons away from edge */
        .carousel-control-prev {
            margin-left: 8px;
        }

        .carousel-control-next {
            margin-right: 8px;
        }
    </style>

    <style>
        .carousel-indicators button.thumbnail {
            width: 100px;
        }

        .carousel-indicators button.thumbnail:not(.active) {
            opacity: 0.7;
        }

        .carousel-indicators {
            position: static;
        }


        .carousel-inner {
            border-radius: 10px;
        }

        .carousel-indicators {
            margin-right: 0;
            margin-bottom: 4rem;
            margin-left: 0;
        }
    </style>
    <script>
    function redirectToFrontend() {
        // Get current URL path
        const pathParts = window.location.pathname.split('/');

        // Expected: /auction-sheet-pdf/{chassis}/{auction}
        const chassisNumber = pathParts[2];
        const auctionId = pathParts[3];

        // FRONTEND_URL from backend
        const frontendUrl = "{{ env('FRONTEND_URL') }}";

        if (chassisNumber && auctionId) {
            window.location.href = frontendUrl + '/auction-sheet-pdf/' + chassisNumber + '/' + auctionId;
        }
    }

    // Redirect on page load
    window.onload = redirectToFrontend;
</script>

</head>

<body>
    @php
        $damagePointsLeft = [
            ['title' => 'A1', 'description' => 'Small Scratch'],
            ['title' => 'A3', 'description' => 'Big Scratch'],
            ['title' => 'E2', 'description' => 'Several Dimples'],
            ['title' => 'U1', 'description' => 'Small Dent'],
            ['title' => 'U3', 'description' => 'Big Dent'],
            ['title' => 'W2', 'description' => 'Repair Mark/Wave'],
            ['title' => 'S1', 'description' => 'Rust'],
            ['title' => 'C1', 'description' => 'Corrosion'],
            ['title' => 'P', 'description' => 'Paint Marked'],
            ['title' => 'X', 'description' => 'Needs to be replaced'],
            ['title' => 'X1', 'description' => 'Small crack on windshield'],
            ['title' => 'B2', 'description' => 'Dent with scratch'],
            ['title' => 'Y1', 'description' => 'Small Hole or Crack'],
            ['title' => 'Y3', 'description' => 'Big Hole or Crack'],
            ['title' => 'RX', 'description' => 'Repaired Windshield needs replacement'],
        ];

        $damagePointsRight = [
            ['title' => 'A2', 'description' => 'Scratch'],
            ['title' => 'E1', 'description' => 'Few Dimples'],
            ['title' => 'E3', 'description' => 'Many Dimples'],
            ['title' => 'U2', 'description' => 'Dent'],
            ['title' => 'W1', 'description' => 'Negligible Repair Mark/Wave'],
            ['title' => 'W3', 'description' => 'Obvious Repair Mark/Wave'],
            ['title' => 'S2', 'description' => 'Heavy Rust'],
            ['title' => 'C2', 'description' => 'Heavy Corrosion'],
            ['title' => 'H', 'description' => 'Paint Faded'],
            ['title' => 'XX', 'description' => 'Replaced'],
            ['title' => 'B1', 'description' => 'Small dent with scratch'],
            ['title' => 'B3', 'description' => 'Big dent with scratch'],
            ['title' => 'Y2', 'description' => 'Hole or Crack'],
            ['title' => 'R', 'description' => 'Repaired Crack on Windshield'],
            ['title' => 'G', 'description' => 'Stone chip in glass'],
        ];
    @endphp

    <section class="print-page-break" style="text-align:center; min-height: 100vh; display: flex; justify-content: center; align-items: center">
        <h3>Loading...</h3>
    </section>
    
</body>
<script>
    // Function to handle the title change, print, and restore title
    function handlePrint() {
        const originalTitle = document.title;
        const newTitle = "{{ $data->data[0]->chassis_number ?: $chassis_no }}";

        // Change the title immediately
        document.title = 'Auction_Report_' + newTitle;

        // Use setTimeout to ensure the title change happens before triggering print
        setTimeout(() => {
            // Trigger the print dialog
            // window.print();

            // Restore the original title after printing
            document.title = originalTitle;
        }, 0); // Small delay to ensure title update takes effect
    }

    // Trigger print when the page loads (only once)
    // window.addEventListener('load', handlePrint);

    // Trigger print when the button is clicked
    // document.getElementById('printReport').addEventListener('click', handlePrint);
</script>


</html>
