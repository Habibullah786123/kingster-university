<?php
$page_title = "HNS School Home";
include  "includes/header.php";
include "connect.php";
?>
<style>
       
        .star-rating {
          display: flex;
          direction: row-reverse;
          justify-content: center;
        }
        .star-rating input[type="radio"] {
          display: none;
        }
        .star-rating label {
          font-size: 2rem;
          color: #ccc;
          cursor: pointer;
        }
        .star-rating input[type="radio"]:checked ~ label {
          color: #f5b301;
        }
        .star-rating label:hover,
        .star-rating label:hover ~ label {
          color: #f5b301;
        }
        .carousel-item {
          text-align: center; 
        }
        .card {
          margin: 0 auto; 
          border: none; 
        }
        .bg-light-blue {
          background-color: #cce5ff;
        }
        .bg-light-green {
          background-color: #adf4bd;
        }
        .bg-light-yellow {
          background-color: #fff3cd; 
        }
        .bg-light-pink {
          background-color: #f8d7da;
        }
        .review-form-container {
      background: linear-gradient(224deg, #033367, #5c6063);
      padding: 2rem;
      border-radius: 8px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 700px;
    }
    .bg-light-blueee{
        background: linear-gradient(182deg, #0b529f, #979da1);
    }
    .form-label {
      font-weight: bold;
    }

    .star-rating {
      direction: rtl;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }

    .star-rating label {
      font-size: 1.5rem;
      color: #ccc;
      cursor: pointer;
      transition: color 0.3s, transform 0.3s ease;
    }

    .star-rating input[type="radio"] {
      display: none;
    }

    .star-rating input[type="radio"]:checked ~ label {
      color: #ffd700;
    }

    .star-rating label:hover,
    .star-rating label:hover ~ label {
      color: #ffd700;
    }
    .carousel {
            height: 100%;
        }
        
        .carousel-item img {
            object-fit: cover;
            height: 100%;
            width: 100%;
        }
        
        .carousel-indicators button {
            background-color: #ffffff;
        }

    </style>

<div class="kingster-page-wrapper" id="kingster-page-wrapper">
    <div class="gdlr-core-page-builder-body">
    <div id="fullPageCarousel" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
        <?php
        
        // Fetch images from the database
        $sql = "SELECT * FROM home_slider";
        $result = $conn->query($sql);
        
        $i = 0;
        while ($row = $result->fetch_assoc()) {
            echo '<button type="button" data-bs-target="#fullPageCarousel" data-bs-slide-to="' . $i . '" ' . ($i == 0 ? 'class="active" aria-current="true"' : '') . ' aria-label="Slide ' . ($i + 1) . '"></button>';
            $i++;
        }
        ?>
    </div>

    <div class="carousel-inner">
        <?php
        $i = 0;
        $result->data_seek(0); // Reset the result pointer
        while ($row = $result->fetch_assoc()) {
            echo '<div class="carousel-item ' . ($i == 0 ? 'active' : '') . '">';
            echo '<img src="admin/images/' . $row['image_path'] . '" class="d-block w-100" alt="Slide ' . ($i + 1) . '">';
            echo '</div>';
            $i++;
        }
        ?>
    </div>

    <button class="carousel-control-prev" type="button" data-bs-target="#fullPageCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#fullPageCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
        <div class="gdlr-core-pbf-wrapper  hp1-col-services" data-skin="Blue Title" id="gdlr-core-wrapper-1">
            <div class="gdlr-core-pbf-background-wrap"></div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-pbf-wrapper-full-no-space">
                    <div class=" gdlr-core-pbf-wrapper-container-inner gdlr-core-item-mglr clearfix" id="div_1dd7_0">
                        <div class="gdlr-core-pbf-column gdlr-core-column-15 gdlr-core-column-first">
                            <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_1">
                                <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                    <div class="gdlr-core-pbf-element">
                                        <div class="gdlr-core-column-service-item gdlr-core-item-pdb  gdlr-core-left-align gdlr-core-column-service-icon-left gdlr-core-with-caption gdlr-core-item-pdlr" id="div_1dd7_2">
                                            <div class="gdlr-core-column-service-media gdlr-core-media-image"><img src="upload/icon-1.png" alt="" width="40" height="40" title="icon-1" /></div>
                                            <div class="gdlr-core-column-service-content-wrapper">
                                                <div class="gdlr-core-column-service-title-wrap">
                                                    <h3 class="gdlr-core-column-service-title gdlr-core-skin-title" id="h3_1dd7_0">School Life</h3>
                                                    <div class="gdlr-core-column-service-caption gdlr-core-info-font gdlr-core-skin-caption" id="div_1dd7_3">Overall in here</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="gdlr-core-pbf-column gdlr-core-column-15" id="gdlr-core-column-1">
                            <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_4">
                                <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                    <div class="gdlr-core-pbf-element">
                                        <div class="gdlr-core-column-service-item gdlr-core-item-pdb  gdlr-core-left-align gdlr-core-column-service-icon-left gdlr-core-with-caption gdlr-core-item-pdlr" id="div_1dd7_5">
                                            <div class="gdlr-core-column-service-media gdlr-core-media-image"><img src="upload/icon-2.png" alt="" width="44" height="40" title="icon-2" /></div>
                                            <div class="gdlr-core-column-service-content-wrapper">
                                                <div class="gdlr-core-column-service-title-wrap">
                                                    <h3 class="gdlr-core-column-service-title gdlr-core-skin-title" id="h3_1dd7_1">Matrix</h3>
                                                    <div class="gdlr-core-column-service-caption gdlr-core-info-font gdlr-core-skin-caption" id="div_1dd7_6">Getting Certificate</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="gdlr-core-pbf-column gdlr-core-column-15" id="gdlr-core-column-2">
                            <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_7">
                                <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                    <div class="gdlr-core-pbf-element">
                                        <div class="gdlr-core-column-service-item gdlr-core-item-pdb  gdlr-core-left-align gdlr-core-column-service-icon-left gdlr-core-with-caption gdlr-core-item-pdlr" id="div_1dd7_8">
                                            <div class="gdlr-core-column-service-media gdlr-core-media-image"><img src="upload/icon-3.png" alt="" width="44" height="39" title="icon-3" /></div>
                                            <div class="gdlr-core-column-service-content-wrapper">
                                                <div class="gdlr-core-column-service-title-wrap">
                                                    <h3 class="gdlr-core-column-service-title gdlr-core-skin-title" id="h3_1dd7_2">Athletics</h3>
                                                    <div class="gdlr-core-column-service-caption gdlr-core-info-font gdlr-core-skin-caption" id="div_1dd7_9">Sport Clubs</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="gdlr-core-pbf-column gdlr-core-column-15" id="gdlr-core-column-3">
                            <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_10">
                                <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                    <div class="gdlr-core-pbf-element">
                                        <div class="gdlr-core-column-service-item gdlr-core-item-pdb  gdlr-core-left-align gdlr-core-column-service-icon-left gdlr-core-with-caption gdlr-core-item-pdlr" id="div_1dd7_11">
                                            <div class="gdlr-core-column-service-media gdlr-core-media-image"><img src="upload/icon-4.png" alt="" width="41" height="41" title="icon-4" /></div>
                                            <div class="gdlr-core-column-service-content-wrapper">
                                                <div class="gdlr-core-column-service-title-wrap">
                                                    <h3 class="gdlr-core-column-service-title gdlr-core-skin-title" id="h3_1dd7_3">Social</h3>
                                                    <div class="gdlr-core-column-service-caption gdlr-core-info-font gdlr-core-skin-caption" id="div_1dd7_12">Overall in here</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="gdlr-core-pbf-wrapper " id="gdlr-core-wrapper-2">
            <div class="gdlr-core-pbf-background-wrap">
                <div class="gdlr-core-pbf-background gdlr-core-parallax gdlr-core-js" id="div_1dd7_13" data-parallax-speed="0.8"></div>
            </div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container-custom">
                    <div class="gdlr-core-pbf-column gdlr-core-column-30 gdlr-core-column-first">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_14" data-sync-height="height-1">
                            <div class="gdlr-core-pbf-background-wrap">
                                <div class="gdlr-core-pbf-background gdlr-core-parallax gdlr-core-js" style="background-image: url(images/pexels-max-fischer-5212345.jpg);" id="div_1dd7_15" data-parallax-speed="0"></div>
                            </div>
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js  gdlr-core-sync-height-content"></div>
                        </div>
                    </div>
                    <div class="gdlr-core-pbf-column gdlr-core-column-30" id="gdlr-core-column-4">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_16" data-sync-height="height-1">
                            <div class="gdlr-core-pbf-background-wrap">
                                <div class="gdlr-core-pbf-background gdlr-core-parallax gdlr-core-js" style="background:#192f59;" id="div_1dd7_17" data-parallax-speed="0.1"></div>
                            </div>
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js  gdlr-core-sync-height-content">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-left-align gdlr-core-title-item-caption-bottom gdlr-core-item-pdlr" id="div_1dd7_18">
                                        <div class="gdlr-core-title-item-title-wrap clearfix">
                                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_4">Apply for Admission</h3>
                                       </div>
                                         <!--  <span class="gdlr-core-title-item-caption gdlr-core-info-font gdlr-core-skin-caption" id="span_1dd7_0">Fall 2019 applications are now open</span> -->
                                    </div>
                                </div>
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-text-box-item gdlr-core-item-pdlr gdlr-core-item-pdb gdlr-core-left-align" id="div_1dd7_19">
                                        <div class="gdlr-core-text-box-item-content" id="div_1dd7_20">
                                            <p>We don’t just give students an education and experiences that set them up for success in a career. We help them succeed in their career—to discover a field they’re passionate about and dare to lead it.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-button-item gdlr-core-item-pdlr gdlr-core-item-pdb gdlr-core-left-align"><a class="gdlr-core-button  gdlr-core-button-solid gdlr-core-button-no-border" href="addmition.php" id="a_1dd7_0"><span class="gdlr-core-content">Apply Now</span></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="gdlr-core-pbf-wrapper " id="div_1dd7_21">
            <div class="gdlr-core-pbf-background-wrap">
                <div class="gdlr-core-pbf-background gdlr-core-parallax gdlr-core-js" style="background-image: url(images/hns\ about.JPG);" id="div_1dd7_22" data-parallax-speed="0.2"></div>
            </div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">
                    <div class="gdlr-core-pbf-column gdlr-core-column-20 gdlr-core-column-first">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js ">
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-image-item gdlr-core-item-pdlr gdlr-core-item-pdb  gdlr-core-left-align" id="div_1dd7_23">
                                        <div class="gdlr-core-image-item-wrap gdlr-core-media-image  gdlr-core-image-item-style-rectangle" id="div_1dd7_24"><img src="images/HNS.png" alt="" width="262" height="35" title="logo-white" /></div>
                                    </div>
                                </div>
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-left-align gdlr-core-title-item-caption-bottom gdlr-core-item-pdlr" id="div_1dd7_25">
                                        <div class="gdlr-core-title-item-title-wrap clearfix">
                                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_5">About Our School</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="gdlr-core-pbf-column gdlr-core-column-40">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js ">
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-text-box-item gdlr-core-item-pdlr gdlr-core-item-pdb gdlr-core-left-align" style="color: #192f59;" id="div_1dd7_26">
                                        <div class="gdlr-core-text-box-item-content" id="div_1dd7_27">
                                            <p>Our HNS School proudly introduces the Cambridge curriculum, fostering academic excellence, critical thinking, and global awareness in a dynamic learning environment, preparing students for a successful, future-ready education.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-text-box-item gdlr-core-item-pdlr gdlr-core-item-pdb gdlr-core-left-align" id="div_1dd7_28">
                                        <div class="gdlr-core-text-box-item-content" id="div_1dd7_29">
                                            <p>HNS School is dedicated to providing a nurturing and innovative learning environment that fosters academic excellence and personal growth. We empower students to achieve their full potential.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-button-item gdlr-core-item-pdlr gdlr-core-item-pdb gdlr-core-left-align"><a class="gdlr-core-button  gdlr-core-button-transparent gdlr-core-button-no-border" href="about-us.php" id="gdlr-core-button-id-66813"><span class="gdlr-core-content">Read More</span><i class="gdlr-core-pos-right fa fa-long-arrow-right" id="i_1dd7_0"></i></a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="gdlr-core-pbf-wrapper " id="div_1dd7_30" data-skin="Column Service">
            <div class="gdlr-core-pbf-background-wrap" id="div_1dd7_31"></div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">
                    <div class="gdlr-core-pbf-column gdlr-core-column-15 gdlr-core-column-first">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js ">
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-column-service-item gdlr-core-item-pdb  gdlr-core-left-align gdlr-core-column-service-icon-top gdlr-core-no-caption gdlr-core-item-pdlr" id="div_1dd7_32">
                                        <div class="gdlr-core-column-service-media gdlr-core-media-image" id="div_1dd7_33"><img src="upload/col-icon-1.png" alt="" width="41" height="41" title="col-icon-1" /></div>
                                        <div class="gdlr-core-column-service-content-wrapper">
                                            <div class="gdlr-core-column-service-title-wrap">
                                                <h3 class="gdlr-core-column-service-title gdlr-core-skin-title" id="h3_1dd7_6">Education Services</h3>
                                            </div>
                                            <div class="gdlr-core-column-service-content" id="div_1dd7_34">
                                                <p>We deliver high-quality education that inspires students to excel and reach their highest potential.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="gdlr-core-pbf-column gdlr-core-column-15" id="gdlr-core-column-5">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js ">
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-column-service-item gdlr-core-item-pdb  gdlr-core-left-align gdlr-core-column-service-icon-top gdlr-core-no-caption gdlr-core-item-pdlr" id="div_1dd7_35">
                                        <div class="gdlr-core-column-service-media gdlr-core-media-image" id="div_1dd7_36"><img src="upload/col-icon-2.png" alt="" width="43" height="45" title="col-icon-2" /></div>
                                        <div class="gdlr-core-column-service-content-wrapper">
                                            <div class="gdlr-core-column-service-title-wrap">
                                                <h3 class="gdlr-core-column-service-title gdlr-core-skin-title" id="h3_1dd7_7">International Hubs</h3>
                                            </div>
                                            <div class="gdlr-core-column-service-content" id="div_1dd7_37">
                                                <p>Our school serves as an international hub. Preparing students for success in an interconnected world.</p> 
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="gdlr-core-pbf-column gdlr-core-column-15" id="gdlr-core-column-6">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js ">
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-column-service-item gdlr-core-item-pdb  gdlr-core-left-align gdlr-core-column-service-icon-top gdlr-core-no-caption gdlr-core-item-pdlr" id="div_1dd7_38">
                                        <div class="gdlr-core-column-service-media gdlr-core-media-image" id="div_1dd7_39"><img src="upload/col-icon-3.png" alt="" width="40" height="43" title="col-icon-3" /></div>
                                        <div class="gdlr-core-column-service-content-wrapper">
                                            <div class="gdlr-core-column-service-title-wrap">
                                                <h3 class="gdlr-core-column-service-title gdlr-core-skin-title" id="h3_1dd7_8">O level and Matrix</h3>
                                            </div>
                                            <div class="gdlr-core-column-service-content" id="div_1dd7_40">
                                                <p>Our O-Level program equips students with essential skills and knowledge for further academic and career success.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="gdlr-core-pbf-column gdlr-core-column-15" id="gdlr-core-column-7">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js ">
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js ">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-column-service-item gdlr-core-item-pdb  gdlr-core-left-align gdlr-core-column-service-icon-top gdlr-core-no-caption gdlr-core-item-pdlr" id="div_1dd7_41">
                                        <div class="gdlr-core-column-service-media gdlr-core-media-image" id="div_1dd7_42"><img src="upload/col-icon-4.png" alt="" width="47" height="47" title="col-icon-4" /></div>
                                        <div class="gdlr-core-column-service-content-wrapper">
                                            <div class="gdlr-core-column-service-title-wrap">
                                                <h3 class="gdlr-core-column-service-title gdlr-core-skin-title" id="h3_1dd7_9">School Life</h3>
                                            </div>
                                            <div class="gdlr-core-column-service-content" id="div_1dd7_43">
                                                <p>School life is a vibrant journey filled with friendships, learning, and growth for our future adventure.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="gdlr-core-pbf-wrapper " id="div_1dd7_44">
            <div class="gdlr-core-pbf-background-wrap"></div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">

                    <div class="gdlr-core-pbf-column gdlr-core-column-40 gdlr-core-column-first">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_45" data-sync-height="height-2">
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js  gdlr-core-sync-height-content">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-blog-item gdlr-core-item-pdb clearfix  gdlr-core-style-blog-widget">
                                        <div class="gdlr-core-block-item-title-wrap  gdlr-core-left-align gdlr-core-item-mglr" id="div_1dd7_46">
                                            <div class="gdlr-core-block-item-title-inner clearfix">
                                                <h3 class="gdlr-core-block-item-title" id="h3_1dd7_10">News & Updates</h3>
                                                <div class="gdlr-core-block-item-title-divider" id="div_1dd7_47"></div>
                                            </div>
                                            <a class="gdlr-core-block-item-read-more" href="#" target="_self" id="a_1dd7_5">Read All News</a>
                                        </div>
                                        <div class="gdlr-core-blog-item-holder gdlr-core-js-2 clearfix" data-layout="fitrows">
                                        
    <?php
    // Database connection
    include "connect.php";

    // Fetch event data with only one image per event
    $sql = "SELECT e.id, e.event_name, e.event_description, e.event_date, e.event_time, MIN(ei.image_path) AS image_path
            FROM events e 
            LEFT JOIN event_images ei ON e.id = ei.event_id 
            GROUP BY e.id 
            ORDER BY e.event_date DESC LIMIT 3"; 

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Format the date
            $date = new DateTime($row['event_date']);
            $formattedDate = $date->format('F j, Y');

            // Image path (fallback in case of no images)
            $image_path = !empty($row['image_path']) ? $row['image_path'] : 'images/default-image.jpg';

            // Limit event description to 20 words
            $description_words = explode(' ', $row['event_description']);
            $limited_description = implode(' ', array_slice($description_words, 0, 17)) . (count($description_words) > 20 ? '...' : '');

            echo '<div class="gdlr-core-item-list-wrap gdlr-core-column-20">
            <div class="gdlr-core-item-list-inner gdlr-core-item-mglr">
                    <div class="gdlr-core-blog-grid">
                        <div class="gdlr-core-blog-thumbnail gdlr-core-media-image gdlr-core-opacity-on-hover gdlr-core-zoom-on-hover">
                            <a href="single_event.php?id=' . $row['id'] . '">
                                <img src="admin/images/' . htmlspecialchars($image_path) . '" width="700" height="430" alt="" />
                            </a>
                        </div>
                        <div class="gdlr-core-blog-grid-content-wrap">
                            <div class="gdlr-core-blog-info-wrapper gdlr-core-skin-divider">
                                <span class="gdlr-core-blog-info gdlr-core-blog-info-font gdlr-core-skin-caption gdlr-core-blog-info-date">
                                    <a href="single_event.php?id=' . $row['id'] . '">' . htmlspecialchars($formattedDate) . '</a>
                                </span>
                                <span class="gdlr-core-blog-info gdlr-core-blog-info-font gdlr-core-skin-caption gdlr-core-blog-info-tag">
                                    <a href="single_event.php?id=' . $row['id'] . '" rel="tag">' . htmlspecialchars($row['event_name']) . '</a>
                                </span>
                            </div>
                            <h3 class="gdlr-core-blog-title gdlr-core-skin-title">
                                <a href="single_event.php?id=' . $row['id'] . '">' . htmlspecialchars($limited_description) . '</a>
                            </h3>
                        </div>
                    </div>
                </div></div>';
        }
    } else {
        echo "<p>No events found.</p>";
    }
    ?>
                                            
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                                                                     
                </div>
            </div>
        </div>
        <div class="gdlr-core-pbf-wrapper " id="div_1dd7_72">
            <div class="gdlr-core-pbf-background-wrap">
                <div class="gdlr-core-pbf-background gdlr-core-parallax gdlr-core-js" style="background-image: url(images/hns\ school.jpg);" id="div_1dd7_73" data-parallax-speed="0.2"></div>
            </div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container-custom" id="div_1dd7_74">
                    <div class="gdlr-core-pbf-element">
                        <div class="gdlr-core-image-item gdlr-core-item-pdlr gdlr-core-item-pdb  gdlr-core-center-align" id="div_1dd7_75">
                            <div class="gdlr-core-image-item-wrap gdlr-core-media-image  gdlr-core-image-item-style-rectangle" id="div_1dd7_76">
                                <a class="gdlr-core-lightgallery gdlr-core-js " href="https://youtu.be/TaL1i-VRC8Q?si=iV0AYsDt8kPTB1JC"><img src="icon/play-video-icon-png-transparent-3.jpg" alt="" width="82" height="82" title="icon-play" /></a>
                            </div>
                        </div>
                    </div>
                    <div class="gdlr-core-pbf-element">
                        <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-center-align gdlr-core-title-item-caption-top gdlr-core-item-pdlr">
                            <div class="gdlr-core-title-item-title-wrap clearfix">
                                <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_23">Video Tour in HNS School</h3>
                            </div>
                        </div>
                    </div>
                    <div class="gdlr-core-pbf-element">
                        <div class="gdlr-core-text-box-item gdlr-core-item-pdlr gdlr-core-item-pdb gdlr-core-center-align" id="div_1dd7_77">
                            <div class="gdlr-core-text-box-item-content" id="div_1dd7_78">
                                <p>Take a tour in HNS. The video will take you to every places in this School.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="gdlr-core-pbf-wrapper " id="div_1dd7_79">
            <div class="gdlr-core-pbf-background-wrap" id="div_1dd7_80"></div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container">
                    <div class="gdlr-core-pbf-element">
                        <div class="gdlr-core-tab-item gdlr-core-js gdlr-core-item-pdb  gdlr-core-left-align gdlr-core-tab-style1-horizontal gdlr-core-item-pdlr">

                            <div class="gdlr-core-tab-item-content-image-wrap clearfix">
                                <div class="gdlr-core-tab-item-image  gdlr-core-active" data-tab-id="1">
                                        <span class="gdlr-core-tab-item-image-background" style="background-image: url(images/pexels-mccutcheon-1148998.jpg);" id="span_1dd7_1"></span>
                                    </a>
                                </div>
                                <div class="gdlr-core-tab-item-image " data-tab-id="2">
                                        <span class="gdlr-core-tab-item-image-background" style="background-image: url(images/pexels-mccutcheon-1148998.jpg);" id="span_1dd7_2"></span>
                                    </a>
                                </div>
                                <div class="gdlr-core-tab-item-image " data-tab-id="3">
                                        <span class="gdlr-core-tab-item-image-background" style="background-image: url(images/pexels-mccutcheon-1148998.jpg);" id="span_1dd7_3"></span>
                                    </a>
                                </div>
                                <div class="gdlr-core-tab-item-image " data-tab-id="4">
                                        <span class="gdlr-core-tab-item-image-background" style="background-image: url(images/pexels-mccutcheon-1148998.jpg);" id="span_1dd7_4"></span>
                                    </a>
                                </div>
                            </div>

                            <div class="gdlr-core-tab-item-wrap">
                                <div class="gdlr-core-tab-item-title-wrap clearfix gdlr-core-title-font">
                                    <div class="gdlr-core-tab-item-title  gdlr-core-active" data-tab-id="1">Benefits</div>
                                    <div class="gdlr-core-tab-item-title " data-tab-id="2">Self Development</div>
                                    <div class="gdlr-core-tab-item-title " data-tab-id="3">Spirituality</div>
                                    <div class="gdlr-core-tab-item-title " data-tab-id="4">Alumni</div>
                                </div>
                                <div class="gdlr-core-tab-item-content-wrap clearfix">
                                    <div class="gdlr-core-tab-item-content  gdlr-core-active" data-tab-id="1">
                                        <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-left-align gdlr-core-title-item-caption-top">
                                            <div class="gdlr-core-title-item-title-wrap ">
                                                <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_24">Why Choose HNS?<span class="gdlr-core-title-item-title-divider gdlr-core-skin-divider"></span></h3>
                                            </div>
                                        </div>
                                        <p>HNS School means joining a community that prioritizes academic excellence, creativity, and holistic development. With a focus on modern teaching methods, personalized attention, and a supportive environment, HNS School prepares students for success in both academics and life. The school encourages collaboration, and growth, helping students unlock their full potential.</p>
                                        <p>We have developed a robust academic program, aligned UK Early Programme Foundation stage. The kindergarten programe for children aged 3-5 is called foundation stage.</p>
                                    </div>
                                    <div class="gdlr-core-tab-item-content " data-tab-id="2">
                                        <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-left-align gdlr-core-title-item-caption-top">
                                            <div class="gdlr-core-title-item-title-wrap ">
                                                <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_25">Self Development<span class="gdlr-core-title-item-title-divider gdlr-core-skin-divider"></span></h3>
                                            </div>
                                        </div>
                                        <p>Self-development is the process of improving skills, mindset, and self-awareness to achieve personal goals. It involves learning, building habits, and enhancing strengths.</p>
                                        <p>By investing in self-development, individuals can boost their confidence, adaptability, and overall well-being. It empowers people to take control of their lives, face challenges with resilience, and create opportunities for success and happiness.</p>
                                    </div>
                                    <div class="gdlr-core-tab-item-content " data-tab-id="3">
                                        <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-left-align gdlr-core-title-item-caption-top">
                                            <div class="gdlr-core-title-item-title-wrap ">
                                                <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_26">Spirituality<span class="gdlr-core-title-item-title-divider gdlr-core-skin-divider"></span></h3>
                                            </div>
                                        </div>
                                        <p>Spirituality is the feeling of being connected to something greater, often guiding individuals toward inner peace and purpose. It can involve religious beliefs, meditation, or personal reflection, offering a path to deeper self-awareness.</p>
                                        <p>Through spirituality, people seek meaning and balance in their lives, helping them navigate challenges and grow emotionally and mentally. It fosters a sense of peace, fulfillment, and connection to the world around them.</p>
                                    </div>
                                    <div class="gdlr-core-tab-item-content " data-tab-id="4">
                                        <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-left-align gdlr-core-title-item-caption-top">
                                            <div class="gdlr-core-title-item-title-wrap ">
                                                <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_27">Alumni<span class="gdlr-core-title-item-title-divider gdlr-core-skin-divider"></span></h3>
                                            </div>
                                        </div>
                                        <p>Alumni are former students who have graduated from a particular school, college, or university. They often maintain connections with their alma mater, contributing to its community through mentorship, networking, or donations. Alumni play a vital role in supporting current students and fostering a sense of tradition and pride in their institution.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="gdlr-core-pbf-wrapper " id="gdlr-core-wrapper-3">
            <div class="gdlr-core-pbf-background-wrap"></div>
            <div class="gdlr-core-pbf-wrapper-content gdlr-core-js ">
                <div class="gdlr-core-pbf-wrapper-container clearfix gdlr-core-container-custom" id="div_1dd7_81">
                    <div class="gdlr-core-pbf-column gdlr-core-column-20 gdlr-core-column-first">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_82" data-sync-height="height-column" data-sync-height-center>
                            <div class="gdlr-core-pbf-background-wrap">
                                <div class="gdlr-core-pbf-background gdlr-core-parallax gdlr-core-js" style="background-image: url(images/page-title-background.jpg);" id="div_1dd7_83" data-parallax-speed="0"></div>
                            </div>
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js  gdlr-core-sync-height-content">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-center-align gdlr-core-title-item-caption-bottom gdlr-core-item-pdlr" id="div_1dd7_84">
                                        <div class="gdlr-core-title-item-title-wrap clearfix">
                                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_28">Our First Goal</h3>
                                        </div>
                                        <span class="gdlr-core-title-item-caption gdlr-core-info-font gdlr-core-skin-caption" id="span_1dd7_5">Personal social and emotional development in safe and supportive environment.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="gdlr-core-pbf-column gdlr-core-column-20">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_85" data-sync-height="height-column" data-sync-height-center>
                            <div class="gdlr-core-pbf-background-wrap" id="div_1dd7_86"></div>
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js  gdlr-core-sync-height-content">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-center-align gdlr-core-title-item-caption-bottom gdlr-core-item-pdlr" id="div_1dd7_87">
                                        <div class="gdlr-core-title-item-title-wrap clearfix">
                                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_29">Our Second Goal</h3>
                                        </div>
                                        <span class="gdlr-core-title-item-caption gdlr-core-info-font gdlr-core-skin-caption" id="span_1dd7_6">Develop confidence and self_esteem and commited to happening them flourish to unlock their unique potential in all aspects of life!</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="gdlr-core-pbf-column gdlr-core-column-20">
                        <div class="gdlr-core-pbf-column-content-margin gdlr-core-js " id="div_1dd7_88" data-sync-height="height-column" data-sync-height-center>
                            <div class="gdlr-core-pbf-background-wrap">
                                <div class="gdlr-core-pbf-background gdlr-core-parallax gdlr-core-js" style="background-image: url(images/page-title-background.jpg);" id="div_1dd7_89" data-parallax-speed="0"></div>
                            </div>
                            <div class="gdlr-core-pbf-column-content clearfix gdlr-core-js  gdlr-core-sync-height-content">
                                <div class="gdlr-core-pbf-element">
                                    <div class="gdlr-core-title-item gdlr-core-item-pdb clearfix  gdlr-core-center-align gdlr-core-title-item-caption-bottom gdlr-core-item-pdlr" id="div_1dd7_90">
                                        <div class="gdlr-core-title-item-title-wrap clearfix">
                                            <h3 class="gdlr-core-title-item-title gdlr-core-skin-title " id="h3_1dd7_30">Our Third Goal</h3>
                                        </div>
                                        <span class="gdlr-core-title-item-caption gdlr-core-info-font gdlr-core-skin-caption" id="span_1dd7_7">A holistics and supportive education adventure to transform and enrich learning experience.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="container mt-5 d-flex justify-content-center">
            <div class="review-form-container">
                <h2 class="text-center text-white">Submit a Review</h2>
                <form action="php/submit_review.php" method="POST">

                    <!-- Star Rating and Name Row -->
                    <div class="mb-3">
                        <!-- Star Rating (left side, above Name) -->
                        <div class="mb-2">
                            <label for="rating" class="form-label text-white">Rating:</label>
                            <div class="star-rating">
                                <input type="radio" name="rating" id="star5" value="5"><label for="star5">★</label>
                                <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
                                <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
                                <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
                                <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <input type="text" class="form-control" id="name" name="name" placeholder="Enter your name" required>
                        </div>
                    </div>


                    <div class="mb-3">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                    </div>


                    <div class="mb-3">
                        <textarea class="form-control" id="review" rows="3" name="review" placeholder="Write your review here" required></textarea>
                    </div>


                    <button type="submit" class="btn btn-primary w-100">Submit Review</button>
                </form>
            </div>
        </div>

        <?php
// Database connection


// Fetch reviews from the database
$sql = "SELECT name, email, rating, review FROM reviews ORDER BY created_at DESC LIMIT 5";
$result = $conn->query($sql);
?>

<div class="container mt-5">
    <h2 class="text-center">User Reviews</h2>
    <br>

    <div id="reviewCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php
            $isFirst = true;
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $name = htmlspecialchars($row['name']);
                    $email = htmlspecialchars($row['email']);
                    $rating = (int)$row['rating'];
                    $review = htmlspecialchars($row['review']);

                    // Generate star rating as ★ symbols
                    $stars = str_repeat("★", $rating) . str_repeat("☆", 5 - $rating);

                    // Add the 'active' class to the first item only
                    $activeClass = $isFirst ? 'active' : '';
                    $isFirst = false;
            ?>
            <div class="carousel-item <?= $activeClass ?>">
                <div class="card bg-light-blueee">
                    <div class="card-body">
                        <br>
                        <h5 class="card-title"><?= $name ?></h5>
                        <div class="star-rating">
                            <span><?= $stars ?></span>
                        </div>
                        <p class="card-text"><?= $review ?></p>
                        <p class="card-text"><small class="text-muted">Contact: <?= $email ?></small></p>
                        <br><br>
                    </div>
                </div>
            </div>
            <?php
                }
            } else {
                echo "<p class='text-center'>No reviews available.</p>";
            }
            ?>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<?php
$conn->close();
?>

        <br><br>

        
    </div>
</div>
<?php
include "includes/footer.php";
?>
