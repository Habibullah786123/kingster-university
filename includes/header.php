<!DOCTYPE html>
<html lang="en-US" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php if (isset($page_title)) {
				echo "$page_title";
			} ?></title>
    <link rel="apple-touch-icon" sizes="180x180" href="images/hns logo-02.png">
    <link rel="icon" type="image/png" sizes="32x32" href="images/hns logo-02.png">
    <link rel="icon" type="image/png" sizes="16x16" href="images/hns logo-02.png">


    <link rel='stylesheet' href='plugins/goodlayers-core/plugins/combine/style.css' type='text/css' media='all' />
    <link rel='stylesheet' href='plugins/goodlayers-core/include/css/page-builder.css' type='text/css' media='all' />
    <link rel='stylesheet' href='plugins/revslider/public/assets/css/settings.css' type='text/css' media='all' />
    <link rel='stylesheet' href='css/style-core.css' type='text/css' media='all' />
    <link rel='stylesheet' href='css/kingster-style-custom.css' type='text/css' media='all' />
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:700%2C400" rel="stylesheet"
        property="stylesheet" type="text/css" media="all">
    <link rel='stylesheet'
        href='https://fonts.googleapis.com/css?family=Poppins%3A100%2C100italic%2C200%2C200italic%2C300%2C300italic%2Cregular%2Citalic%2C500%2C500italic%2C600%2C600italic%2C700%2C700italic%2C800%2C800italic%2C900%2C900italic%7CABeeZee%3Aregular%2Citalic&amp;subset=latin%2Clatin-ext%2Cdevanagari&amp;ver=5.0.3'
        type='text/css' media='all' />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>

<body
    class="home page-template-default page page-id-2039 gdlr-core-body woocommerce-no-js tribe-no-js kingster-body kingster-body-front kingster-full  kingster-with-sticky-navigation  kingster-blockquote-style-1 gdlr-core-link-to-lightbox">
    <div class="kingster-mobile-header-wrap">
        <div class="kingster-mobile-header kingster-header-background kingster-style-slide kingster-sticky-mobile-navigation "
            id="kingster-mobile-header">
            <div class="kingster-mobile-header-container kingster-container clearfix">
                <div class="kingster-logo  kingster-item-pdlr">
                    <div class="kingster-logo-inner">
                        <a class="" href="index.html"><img src="images/hns logo-03.png" alt="" /></a>
                    </div>
                </div>
                <div class="kingster-mobile-menu-right">
                    <div class="kingster-main-menu-search" id="kingster-mobile-top-search"><i class="fa fa-search"></i>
                    </div>
                    <div class="kingster-top-search-wrap">
                        <div class="kingster-top-search-close"></div>
                        <div class="kingster-top-search-row">
                            <div class="kingster-top-search-cell">
                                <form role="search" method="get" class="search-form" action="#">
                                    <input type="text" class="search-field kingster-title-font" placeholder="Search..."
                                        value="" name="s">
                                    <div class="kingster-top-search-submit"><i class="fa fa-search"></i></div>
                                    <input type="submit" class="search-submit" value="Search">
                                    <div class="kingster-top-search-close"><i class="icon_close"></i></div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="kingster-mobile-menu"><a
                            class="kingster-mm-menu-button kingster-mobile-menu-button kingster-mobile-button-hamburger"
                            href="#kingster-mobile-menu"><span></span></a>
                        <div class="kingster-mm-menu-wrap kingster-navigation-font" id="kingster-mobile-menu"
                            data-slide="right">
                            <ul id="menu-main-navigation" class="m-menu">
                                <li class="menu-item menu-item-home <?php echo strpos($_SERVER['REQUEST_URI'], 'index.php') !== false ? 'current-menu-item' : ''; ?> menu-item-has-children"><a
                                        href="index.php">Home</a></li>
                                <li class="menu-item menu-item-home <?php echo strpos($_SERVER['REQUEST_URI'], 'about-us.php') !== false ? 'current-menu-item' : ''; ?>  menu-item-has-children"><a
                                        href="about-us.php">About HNS</a></li>
                                <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], '#') !== false ? 'current-menu-item' : ''; ?> menu-item-has-children"><a href="#">Pages</a>
                                    <ul class="sub-menu">
                                        <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'gallery.php') !== false ? 'current-menu-item' : ''; ?>"><a href="gallery.php">Gallery</a></li>
                                        <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'athletics.php') !== false ? 'current-menu-item' : ''; ?>"><a href="athletics.php">Athletics</a></li>
                                        <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'event-calendar.php') !== false ? 'current-menu-item' : ''; ?>"><a href="event-calendar.php">Event & Updates</a></li>
                                    </ul>
                                </li>
                                <li class="menu-item menu-item-home <?php echo strpos($_SERVER['REQUEST_URI'], 'finance-faculty.php') !== false ? 'current-menu-item' : ''; ?> menu-item-has-children"><a
                                        href="finance-faculty.php">Academic</a></li>
                                <li class="menu-item menu-item-home <?php echo strpos($_SERVER['REQUEST_URI'], 'apply.php') !== false ? 'current-menu-item' : ''; ?> menu-item-has-children"><a
                                        href="apply.php">Admissions</a></li>
                                <li class="menu-item menu-item-home <?php echo strpos($_SERVER['REQUEST_URI'], 'portfolio.php') !== false ? 'current-menu-item' : ''; ?> menu-item-has-children"><a
                                        href="portfolio.php">Portfolio</a></li>
                                <li class="menu-item menu-item-home <?php echo strpos($_SERVER['REQUEST_URI'], 'addmition.php') !== false ? 'current-menu-item' : ''; ?> menu-item-has-children"><a
                                        href="addmition.php">Apply Now</a></li>
                                <li class="menu-item menu-item-home <?php echo strpos($_SERVER['REQUEST_URI'], 'contact.php') !== false ? 'current-menu-item' : ''; ?> menu-item-has-children"><a
                                        href="contact.php">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="kingster-body-outer-wrapper ">
        <div class="kingster-body-wrapper clearfix  kingster-with-frame">
            <div class="kingster-top-bar">
                <div class="kingster-top-bar-background"></div>
                <div class="kingster-top-bar-container kingster-container ">
                    <div class="kingster-top-bar-container-inner clearfix">
                        <div class="kingster-top-bar-left kingster-item-pdlr">
    <a href="mailto:Info@hnseducationhub.com" style="text-decoration: none; color: #96a2b8;">
        <i class="fa fa-envelope-open-o" style="font-size: 15px; color: #96a2b8; margin-right: 8px;"></i>
        Info@hnseducationhub.com
    </a>
    <a href="https://wa.me/923289219914" style="text-decoration: none; color: #96a2b8; margin-left: 18px; margin-right: 6px;">
        <i class="fa fa-phone" style="font-size: 15px; color: #96a2b8;"></i>
        +92 328 9219914
    </a>
</div>
                        <div class="kingster-top-bar-right kingster-item-pdlr">
                            <ul id="kingster-top-bar-menu" class="sf-menu kingster-top-bar-menu kingster-top-bar-right-menu">

                                <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'portfolio.php') !== false ? 'current-menu-item' : ''; ?>"><a href="portfolio.php">Portfolio</a></li>
                                <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'addmition.php') !== false ? 'current-menu-item' : ''; ?>"><a class="kingster-top-bar-right-button" href="addmition.php">Apply Now</a></li>
                            </ul>

                        </div>
                    </div>
                </div>
            </div>
            <header class="kingster-header-wrap kingster-header-style-plain kingster-style-menu-right kingster-sticky-navigation kingster-style-fixed" data-navigation-offset="75px">
                <div class="kingster-header-background"></div>
                <div class="kingster-header-container kingster-container">
                    <div class="kingster-header-container-inner clearfix">
                        <div class="kingster-logo kingster-item-pdlr">
                            <div class="kingster-logo-inner">
                                <a class="" href="index.html"><img src="images/hns logo-03.png" alt="" /></a>
                            </div>
                        </div>
                        <div class="kingster-navigation kingster-item-pdlr clearfix">
                            <div class="kingster-main-menu" id="kingster-main-menu">
                                <ul id="menu-main-navigation-1" class="sf-menu">
                                    <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'index.php') !== false ? 'current-menu-item' : ''; ?> kingster-normal-menu"><a href="index.php" class="sf-with-ul-pre">Home</a></li>
                                    <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'about-us.php') !== false ? 'current-menu-item' : ''; ?> kingster-normal-menu"><a href="about-us.php" class="sf-with-ul-pre">About HNS</a></li>
                                    <li class="menu-item menu-item-has-children kingster-normal-menu">
                                        <a href="#" class="sf-with-ul-pre">Pages</a>
                                        <ul class="sub-menu">
                                            <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'gallery.php') !== false ? 'current-menu-item' : ''; ?>"><a href="gallery.php">Gallery</a></li>
                                            <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'athletics.php') !== false ? 'current-menu-item' : ''; ?>"><a href="athletics.php">Athletics</a></li>
                                            <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'event-calendar.php') !== false ? 'current-menu-item' : ''; ?>"><a href="event-calendar.php">Event Calendar</a></li>
                                        </ul>
                                    </li>
                                    <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'finance-faculty.php') !== false ? 'current-menu-item' : ''; ?> menu-item-has-children kingster-normal-menu">
                                        <a href="finance-faculty.php" class="sf-with-ul-pre">Academic</a>

                                    </li>
                                    <li class="menu-item menu-item-has-children kingster-normal-menu <?php echo strpos($_SERVER['REQUEST_URI'], 'apply.php') !== false ? 'current-menu-item' : ''; ?>">
                                        <a href="apply.php" class="sf-with-ul-pre">Admissions</a>

                                    </li>
                                    <li class="menu-item <?php echo strpos($_SERVER['REQUEST_URI'], 'contact.php') !== false ? 'current-menu-item' : ''; ?> kingster-normal-menu"><a href="contact.php" class="sf-with-ul-pre">Contact</a></li>
                                </ul>
                                <div class="kingster-navigation-slide-bar" id="kingster-navigation-slide-bar"></div>
                            </div>

                        </div>
                    </div>
                </div>
            </header>