<?php
  
    $json = file_get_contents('contactus.json');
    $data = json_decode($json, true);
    ?>
	<!DOCTYPE html>
<html lang="en">


<head>
    <title>Contact Us | Booking Dandeli</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!-- FAV ICON -->
    <link rel="shortcut icon" href="images/fav.ico">
    <!-- GOOGLE FONTS -->
    <link href="https://fonts.googleapis.com/css?family=Poppins%7CQuicksand:400,500,700" rel="stylesheet">
    <!-- FONT-AWESOME ICON CSS -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!--== ALL CSS FILES ==-->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/materialize.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/mob.css">
    <link rel="stylesheet" href="css/animate.css">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
	<script src="js/html5shiv.js"></script>
	<script src="js/respond.min.js"></script>
	<![endif]-->
</head>

<body>
    
	<?php include 'preloader.php';?>
	<?php include 'mobilemenu.php';?>
	


    
    <!--HEADER SECTION-->
    <section>
    <?php include 'topbar.php';?>  
    <?php include 'menu.php';?>  

        
        
    </section>
    <!--END HEADER SECTION-->

    <!--HEADER SECTION-->
    <section>
        <div class="tourz-search">
            <div class="container">
                <div class="row">
                    <div class="tourz-search-1">
                        <h1>Do you need our free travel advice? </h1>
                        <p>We have a specialized team to guide you.</p>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--END HEADER SECTION-->

    <section>
        <div class="rows pad-bot-redu tb-space">
            <div class="container">
                <!-- TITLE & DESCRIPTION -->
                <div class="spe-title">
                    <h2><span>Contact</span> Us</h2>
                    <div class="title-line">
                        <div class="tl-1"></div>
                        <div class="tl-2"></div>
                        <div class="tl-3"></div>
                    </div>
                    <p>We are leading tour and travels Booking website, with our Over 100+ packages worldwide.</p>
                </div>
                <div>
                   
                    <div class="col-md-4 col-sm-6 col-xs-12 b_packages wow slideInUp" data-wow-duration="0.5s">
                        <h1>Contact</h1>
						<p><?php echo $data['name']; ?> -  <?php include 'number.php';?>  </p>                      
                    </div>
					<div class="col-md-4 col-sm-6 col-xs-12 b_packages wow slideInUp" data-wow-duration="0.5s">
                        <h1>Address</h1>
						<p>Location -  <?php echo $data['location']; ?>  </p>                      
                    </div>
                    
                </div>
            </div>
        </div>
    </section>
    <!--====== HOME HOTELS ==========-->
   
    <!--====== TIPS BEFORE TRAVEL ==========-->
    
    <!--====== FOOTER 1 ==========-->
    
    <?php include 'footer.php';?>
    <?php include 'float.php';?>
    <!--========= Scripts ===========-->
    <script src="js/jquery-latest.min.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/wow.min.js"></script>
    <script src="js/materialize.min.js"></script>
    <script src="js/custom.js"></script>
</body>


<!-- Mirrored from rn53themes.net/themes/demo/travelz/main.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 21 Feb 2023 10:11:43 GMT -->
</html>