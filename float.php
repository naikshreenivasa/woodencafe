<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css"> <!-- Include Font Awesome CSS -->
<style>
        /* CSS for the floating buttons */
        .floating-buttons {
            position: fixed;
            bottom: 20px; /* Adjust the distance from the bottom */
            right: 20px; /* Adjust the distance from the right */
            z-index: 1000; /* Set a high z-index to make sure it's above other content */
        }

        .floating-buttons a {
            display: block;
            text-align: center;
            margin-bottom: 10px; /* Adjust the vertical spacing between buttons */
            background-color: #25d366; /* WhatsApp green color */
            color: #fff;
            padding: 10px;
            border-radius: 50%; /* Rounded shape */
            font-size: 24px;
            text-decoration: none;
            transition: background-color 0.3s, transform 0.3s;
        }

        .floating-buttons a:hover {
            background-color: #128C7E; /* Darker green on hover */
            transform: scale(1.1); /* Slight scale increase on hover */
        }
    </style>
	<div class="floating-buttons">
        <a href="https://api.whatsapp.com/send?phone=<?php include 'number.php';?>" target="_blank" title="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <a href="tel:<?php include 'number.php';?>" title="Phone">
            <i class="fas fa-phone"></i>
        </a>
    </div>
	<!--<section>
        <div class="icon-float">
            <ul>
                <li><a href="#" class="sh">1k <br> Share</a> </li>
                <li><a href="#" class="fb1"><i class="fa fa-facebook" aria-hidden="true"></i></a> </li>
                <li><a href="#" class="gp1"><i class="fa fa-google-plus" aria-hidden="true"></i></a> </li>
                <li><a href="#" class="tw1"><i class="fa fa-twitter" aria-hidden="true"></i></a> </li>
                <li><a href="#" class="li1"><i class="fa fa-linkedin" aria-hidden="true"></i></a> </li>
                <li><a href="#" class="wa1"><i class="fa fa-whatsapp" aria-hidden="true"></i></a> </li>
                <li><a href="#" class="sh1"><i class="fa fa-envelope-o" aria-hidden="true"></i></a> </li>
            </ul>
        </div>
    </section>-->