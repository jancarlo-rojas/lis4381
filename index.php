<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="My online portfolio that illustrates skills acquired while working through various project requirements.">
		<meta name="author" content="Jancarlo Rojas">
		<link rel="icon" href="favicon.ico">

		<title>Jancarlo's Online Portfolio</title>

		<?php include_once("css/include_css.php"); ?>	

		<!-- Carousel styles -->
		<style type="text/css">
		 h2
		 {
			 margin: 0;     
			 color: #666;
			 padding-top: 50px;
			 font-size: 52px;
			 font-family: "trebuchet ms", sans-serif;    
		 }
		 .item
		 {
			 background: #333;    
			 text-align: center;
			 height: 300px !important;
		 }
		 .carousel
		 {
			 margin: 20px 0px 20px 0px;
		 }
		 .bs-example
		 {
			 margin: 20px;
		 }

						 /* Make carousel images fill the slide area without whitespace */
						 .carousel .item { height: 360px; background:#000; position:relative; }
						 .carousel .item .carousel-img { width:100%; height:100%; object-fit:cover; display:block; }
								 /* Overlay text (appears on hover) */
								 .carousel-overlay{
									 position:absolute;
									 top:50%;
									 left:50%;
									 transform:translate(-50%,-50%);
									 color:#fff;
									 text-align:center;
									 /* no boxed background; text will float over image */
									 background:transparent;
									 padding:6px 8px;
									 border-radius:4px;
									 opacity:1;
									 transition:background .22s ease, transform .18s ease;
								}
								 .carousel-overlay h3{ margin:0 0 6px 0; font-size:20px; color:#fff; text-shadow:0 2px 8px rgba(0,0,0,0.7);} 
								 /* subtle translucent pill for the button so it remains legible without a box */
								 .carousel-overlay .btn{
									 font-weight:600;
									 background: rgba(0,0,0,0.45);
									 color: #fff;
									 border: none;
									 padding:6px 12px;
									 border-radius:20px;
									 box-shadow: 0 2px 6px rgba(0,0,0,0.35);
									 text-shadow: none;
								 }
								 .carousel-overlay .btn:hover{ background: rgba(0,0,0,0.6); }
								 /* On small screens show overlay always (no hover) */
								 @media (max-width:768px){ .carousel-overlay{ opacity:1; background:transparent; } }
		</style>

	</head>
	<body>

		<?php include_once("global/nav_global.php"); ?>
		
		<div class="container">
			<div class="starter-template">
				<div class="page-header">
					<?php include_once("global/header.php"); ?>	
				</div>

				<!-- Start Bootstrap Carousel  -->
				<div class="bs-example">
						<div
							id="myCarousel"
								class="carousel"
								data-interval="5000"
								data-pause="hover"
								data-wrap="true"
								data-keyboard="true"            
								data-ride="carousel">
						
    				<!-- Carousel indicators -->
						<ol class="carousel-indicators">
							<li data-target="#myCarousel" data-slide-to="0" class="active"></li>
							<li data-target="#myCarousel" data-slide-to="1"></li>
							<li data-target="#myCarousel" data-slide-to="2"></li>
						</ol>   
						<!-- Carousel items -->
						<div class="carousel-inner" role="listbox">

							<div class="active item">
								<a href="https://www.linkedin.com/in/jancarlorojas/" target="_blank" rel="noopener">
									<img src="img/linkedin.png" class="carousel-img" alt="LinkedIn profile">
								</a>
								<div class="carousel-overlay">
									<h3>LinkedIn</h3>
									<p><a class="btn btn-primary" href="https://www.linkedin.com/in/jancarlorojas/" target="_blank" rel="noopener">Learn more</a></p>
								</div>
							</div>

							<div class="item">
								<a href="https://bitbucket.org/jancarlorojas/lis4381/src/master/" target="_blank" rel="noopener">
									<img src="img/bitbucket.png" class="carousel-img" alt="Bitbucket repository">
								</a>
								<div class="carousel-overlay">
									<h3>Bitbucket</h3>
									<p><a class="btn btn-primary" href="https://bitbucket.org/jancarlorojas/lis4381/src/master/" target="_blank" rel="noopener">Learn more</a></p>
								</div>
							</div>

							<div class="item">
								<a href="https://runsignup.com/" target="_blank" rel="noopener">
									<img src="img/runsignup.png" class="carousel-img" alt="RunSignUp site">
								</a>
								<div class="carousel-overlay">
									<h3>RunSignUp</h3>
									<p><a class="btn btn-primary" href="https://runsignup.com/" target="_blank" rel="noopener">Learn more</a></p>
								</div>
							</div>

						</div>
						<!-- Carousel nav -->
						<a class="carousel-control left" href="#myCarousel" data-slide="prev">
							<span class="glyphicon glyphicon-chevron-left"></span>
						</a>
						<a class="carousel-control right" href="#myCarousel" data-slide="next">
							<span class="glyphicon glyphicon-chevron-right"></span>
						</a>
					</div>
				</div>
				<!-- End Bootstrap Carousel  -->
				
				<?php
				include_once "global/footer.php";
				?>

			</div> <!-- end starter-template -->
    </div> <!-- end container -->

		<?php include_once("js/include_js.php"); ?>	
	  
  </body>
</html>
