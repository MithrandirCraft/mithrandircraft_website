<!DOCTYPE html>
<html lang="en">
<head>

	<?php include'admin/dbconnection.php'; ?>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<link rel="shortcut icon" href="/assets/img/favicon.ico" />
	<title>mithrandircraft.es</title>

	<meta name="description" content="Servidor de minecraft survival pvp, pve y rpg, con minijuegos. Network española.">
	<link href="/assets/css/minimal.css" rel="stylesheet">
	<link rel="stylesheet" href="/assets/css/light.css" />
	<link rel="stylesheet" href="/assets/css/rrssb.css" />

<script>
function startTime() {
    var today=new Date();
    var h=today.getHours();
    var m=today.getMinutes();
    var s=today.getSeconds();
    m = checkTime(m);
    s = checkTime(s);
    document.getElementById('txt').innerHTML = h+":"+m+":"+s;
    var t = setTimeout(function(){startTime()},500);
}

function checkTime(i) {
    if (i<10) {i = "0" + i};  // add zero in front of numbers < 10
    return i;
}
</script>
<a href="#" class="top">&uarr;</a>
<body  onload="startTime()">
<?php include'header.php'; ?>


	<div class="container">
	<div class="text-center">
		<h1>Imagenes</h1>
		<p><i>Última actualización: 28/08/2022</i>
		<p>Puedes pasar las imágines usando las flechas de tu teclado.</p>
	</div>

	<h2>MithrandirCraft</h2> <!-- Un poco de mithrandircraft -->
	<center>
		<?php



// include 'dbconnection.php';

 $conn = OpenCon();



     $get_posts = "select * from images where category='mithrandircraft'";

     $run_posts = mysqli_query($conn,$get_posts);

     while($row_posts = mysqli_fetch_array($run_posts)) {

    $name = $row_posts['name'];

    $thumb = $row_posts['thumb'];

    $id = $row_posts['id'];







?>

 <a href="uimages/<?php echo $name; ?>" data-imagelightbox="a"><img src="uimages/thumbs/<?php echo $thumb; ?>"/></a>

 <?php } ?>
	<!-- <a href="/assets/img/gallery/mithrandircraft/1.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/1_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/2.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/2_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/3.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/3_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/4.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/4_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/6.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/6_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/7.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/7_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/8.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/8_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/9.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/9_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/10.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/10_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/11.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/11_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/12.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/12_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/13.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/13_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/14.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/14_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/15.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/15_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/16.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/16_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/17.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/17_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/18.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/18_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/19.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/19_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/21.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/21_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/22.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/22_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/23.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/23_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/24.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/24_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/25.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/25_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/26.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/26_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/27.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/27_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/28.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/28_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/29.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/29_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/30.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/30_thumb.png"/></a>
	<a href="/assets/img/gallery/mithrandircraft/31.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/mithrandircraft/31_thumb.png"/></a> -->
	</center>
	<hr>
	<h2>Survival</h2> <!-- El survival -->
	<center>

		<?php



// include 'dbconnection.php';

 $conn = OpenCon();



     $get_posts = "select * from images where category='survival'";

     $run_posts = mysqli_query($conn,$get_posts);

     while($row_posts = mysqli_fetch_array($run_posts)) {

    $name = $row_posts['name'];
$thumb = $row_posts['thumb'];
    $id = $row_posts['id'];







?>

 <a href="uimages/<?php echo $name; ?>" data-imagelightbox="a"><img src="uimages/thumbs/<?php echo $thumb; ?>"/></a>

 <?php } ?>
<!--
	<a href="/assets/img/gallery/survival/1.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/1_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/5.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/5_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/14.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/14_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/13.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/13_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/22.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/22_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/23.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/23_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/24.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/24_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/25.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/25_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/26.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/26_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/27.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/27_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/28.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/28_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/29.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/29_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/30.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/30_thumb.png"/></a>
	<a href="/assets/img/gallery/survival/34.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/survival/34_thumb.png"/></a> -->
	</center>
	<hr>
	<h2>RPG (incluye zonas en desarrollo)</h2>  <!-- Salas de pvp -->
	<center>
		<?php



// include 'dbconnection.php';

 $conn = OpenCon();



     $get_posts = "select * from images where category='Salas'";

     $run_posts = mysqli_query($conn,$get_posts);

     while($row_posts = mysqli_fetch_array($run_posts)) {

    $name = $row_posts['name'];
$thumb = $row_posts['thumb'];
    $id = $row_posts['id'];







?>

 <a href="uimages/<?php echo $name; ?>" data-imagelightbox="a"><img src="uimages/thumbs/<?php echo $thumb; ?>"/></a>

 <?php } ?>
	<!-- <a href="/assets/img/gallery/pvp/1.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/1_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/2.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/2_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/3.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/3_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/4.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/4_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/7.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/7_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/8.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/8_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/9.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/9_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/10.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/10_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/11.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/11_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/12.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/12_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/32.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/32_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/33.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/33_thumb.png"/></a>
	<a href="/assets/img/gallery/pvp/31.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/pvp/31_thumb.png"/></a>
	</center>
	<h2>Imágenes de concursos</h2>
	<center>
	<a href="/assets/img/gallery/concursos/16.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/concursos/16_thumb.png"/></a>
	<a href="/assets/img/gallery/concursos/17.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/concursos/17_thumb.png"/></a>
	<a href="/assets/img/gallery/concursos/18.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/concursos/18_thumb.png"/></a>
	<a href="/assets/img/gallery/concursos/19.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/concursos/19_thumb.png"/></a>
	<a href="/assets/img/gallery/concursos/20.png" data-imagelightbox="a"><img src="/assets/img/gallery/thumb/concursos/20_thumb.png"/></a>
	</center> -->

<div class="row">
			<img class="footerimg" style="width: 100% !important;" src="assets/img/FooterMagma.png">
		</div>
</div>


<script src="//www.google-analytics.com/analytics.js" async=""></script>
	<script src="/assets/js/jquery.min.js"></script>
	<script src="/assets/js/imagelightbox.min.js"></script>

	<script>
	  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
	  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
	  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
	  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

	  ga('create', 'UA-53895125-1', 'auto');
	  ga('send', 'pageview');

	</script>
	<script>
	$(document).ready(function() {
		var offset=250, // At what pixels show Back to Top Button
		scrollDuration=300; // Duration of scrolling to top
		    $(window).scroll(function() {
			if ($(this).scrollTop() > offset) {
		            $('.top').fadeIn(500); // Time(in Milliseconds) of appearing of the Button when scrolling down.
		            } else {
			$('.top').fadeOut(500); // Time(in Milliseconds) of disappearing of Button when scrolling up.
			}
		});

		// Smooth animation when scrolling
		$('.top').click(function(event) {
		event.preventDefault();
		        $('html, body').animate({
			    scrollTop: 0}, scrollDuration);
		            })
		});
	</script>
	<script>
	$( function() {
			// ACTIVITY INDICATOR
		var activityIndicatorOn = function() {
				$( '<div id="imagelightbox-loading"><div></div></div>' ).appendTo( 'body' );
			},
			activityIndicatorOff = function() {
				$( '#imagelightbox-loading' ).remove();
			},

			// ARROWS
			arrowsOn = function( instance, selector ) {
				var $arrows = $( '<button type="button" class="imagelightbox-arrow imagelightbox-arrow-left"></button><button type="button" class="imagelightbox-arrow imagelightbox-arrow-right"></button>' );
				$arrows.appendTo( 'body' );
				$arrows.on( 'click touchend', function( e ) {
					e.preventDefault();
					var $this	= $( this ),
						$target	= $( selector + '[href="' + $( '#imagelightbox' ).attr( 'src' ) + '"]' ),
						index	= $target.index( selector );
					if( $this.hasClass( 'imagelightbox-arrow-left' ) ) {
						index = index - 1;
						if( !$( selector ).eq( index ).length )
							index = $( selector ).length;
					}
					else {
						index = index + 1;
						if( !$( selector ).eq( index ).length )
							index = 0;
					}
					instance.switchImageLightbox( index );
					return false;
				});
			},
			arrowsOff = function() {
				$( '.imagelightbox-arrow' ).remove();
			};

		//	WITH ACTIVITY INDICATION
		$( 'a[data-imagelightbox="a"]' ).imageLightbox( {
			onLoadStart:	function() { activityIndicatorOn(); },
			onLoadEnd:		function() { activityIndicatorOff(); },
			onEnd:	 		function() { activityIndicatorOff(); }
		});
	});

</script>

</body>
</html>
