<?php include "includes/header.php";
$page_title = "HNS School Portfolio";
?>



<div class="kingster-page-title-wrap  kingster-style-medium kingster-center-align" style="background-image: url(images/about\ pic.jpg);">
    <div class="kingster-header-transparent-substitute"></div>
    <div class="kingster-page-title-overlay"></div>
    <div class="kingster-page-title-container kingster-container">
        <div class="kingster-page-title-content kingster-item-pdlr" style="padding-top: 300px ;padding-bottom: 50px ;">
            <h1 class="kingster-page-title" style="text-align: left;">Portfolio</h1>
        </div>
    </div>
</div>
<div class="kingster-breadcrumbs">
    <div class="kingster-breadcrumbs-container kingster-container">
        <div class="kingster-breadcrumbs-item kingster-item-pdlr"> <span property="itemListElement" typeof="ListItem"><a property="item" typeof="WebPage" title="Go to Kingster." href="index.php" class="home"><span property="name">Home</span></a>
                <meta property="position" content="1">
            </span>&gt;<span property="itemListElement" typeof="ListItem"><span property="name">Portfolio</span>
                <meta property="position" content="2">
            </span>
        </div>
    </div>
</div>
<div class="kingster-page-wrapper" id="kingster-page-wrapper">
    <div class="gdlr-core-page-builder-body">
        <div class="gdlr-core-pbf-wrapper ">
            <div class="gdlr-core-pbf-background-wrap" style="background-color: #f5f5f5 ;"></div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">
                    <div class="gdlr-core-pbf-element">
                        <div class="gdlr-core-portfolio-item gdlr-core-item-pdb clearfix  gdlr-core-portfolio-item-style-grid" style="padding-bottom: 10px ;">

                            <div class="gdlr-core-portfolio-item-holder gdlr-core-js-2 filter-container clearfix" data-layout="fitrows">

                                <?php
                                // Database connection
                                include "connect.php";

                                // Query to fetch portfolio data with only 1 image for each portfolio
                                $sql = "
    SELECT p.id, p.portfolio_name, p.portfolio_title, pi.image_path
    FROM portfolio p
    LEFT JOIN portfolio_images pi ON p.id = pi.portfolio_id
    GROUP BY p.id
    
";
                                $result = $conn->query($sql);

                                // Check if any portfolios exist
                                if ($result->num_rows > 0) {
                                    // Loop through each portfolio and display in the given format
                                    while ($row = $result->fetch_assoc()) {
                                        $portfolio_name = htmlspecialchars($row['portfolio_name']);
                                        $portfolio_title = htmlspecialchars($row['portfolio_title']);
                                        $image_path = htmlspecialchars($row['image_path']);
                                        $portfolio_id = htmlspecialchars($row['id']);

                                        // Display the portfolio in the specified format
                                        echo '
        <div class="gdlr-core-item-list class1 gdlr-core-item-pdlr gdlr-core-column-20">
            <div class="gdlr-core-portfolio-grid  gdlr-core-left-align gdlr-core-style-with-frame gdlr-core-js" data-sync-height="portfolio-item-1">
                <div class="gdlr-core-portfolio-grid-frame gdlr-core-skin-e-background" style="opacity: 1;"></div>
                <div class="gdlr-core-portfolio-thumbnail gdlr-core-media-image  gdlr-core-style-title-icon">
                    <div class="gdlr-core-portfolio-thumbnail-image-wrap  gdlr-core-zoom-on-hover">
                        <img src="admin/images/' . $image_path . '" width="700" height="450" alt="" />
                        <span class="gdlr-core-image-overlay  gdlr-core-portfolio-overlay gdlr-core-image-overlay-center-icon gdlr-core-js">
                            <span class="gdlr-core-image-overlay-content">
                                <span class="gdlr-core-portfolio-title gdlr-core-title-font" style="font-size: 18px; font-weight: 400; letter-spacing: 1px; text-transform: none;">
                                    <a href="singleportfolio.php?id=' . $portfolio_id . '">' . $portfolio_title . '</a>
                                </span>
                                <span class="gdlr-core-portfolio-icon-wrap">
                                    <a class="gdlr-core-lightgallery gdlr-core-js" href="admin/images/' . $image_path . '" data-lightbox-group="gdlr-core-img-group-1">
                                        <i class="gdlr-core-portfolio-icon arrow_expand"></i>
                                    </a>
                                </span>
                            </span>
                        </span>
                    </div>
                </div>
                <div class="gdlr-core-portfolio-content-wrap gdlr-core-skin-divider">
                    <h3 class="gdlr-core-portfolio-title gdlr-core-skin-title" style="font-size: 21px; font-weight: 600; letter-spacing: 0px; text-transform: none;">
                        <a href="singleportfolio.php?id=' . $portfolio_id . '">' . $portfolio_name . '</a>
                    </h3>
                    <span class="gdlr-core-portfolio-info gdlr-core-portfolio-info-tag gdlr-core-info-font gdlr-core-skin-caption">
                        <a href="singleportfolio.php?id=' . $portfolio_id . '" rel="tag">' . $portfolio_title . '</a>
                    </span>
                </div>
            </div>
        </div>';
                                    }
                                } else {
                                    echo 'No portfolios found.';
                                }

                                $conn->close();
                                ?>



                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>