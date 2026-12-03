<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <link rel="shortcut icon" href="/assets/img/favicon.ico" />
    <title>mithrandircraft.es</title>

	<meta name="description" content="Servidor de minecraft survival pvp, pve y rpg, con minijuegos. Network española.">
	<link href="/assets/css/minimal.css" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/light.css" />
    <link rel="stylesheet" href="/assets/css/rrssb.css" />
    <a href="#" class="top">&uarr;</a>
<body>
<?php include'header.php'; ?>


    <div class="container">
    <div class="text-center">
        <h1>Ranking de pvp en Survival</h1>
		<p>Según cantidad de asesinatos en cualquier mundo de Survival.</p>
		<p>Reset trimestral a partir del 1 de Enero de cada año.</p>		
    </div>
    <h2 id="cargando">Cargando Ranking...</h2>
    <table id="tabla-stats" style='background:rgba(255,255,255,.75); display: none;'>
        <tr>
            <th>#RANK</th>
            <th>Nombre</th>
            <th>Asesinatos</th>
            <th>Muertes</th>
        </tr>
    </table>

<div class="row">
            <img class="footerimg" style="width: 100% !important;" src="assets/img/FooterMagma.png">
        </div>

<!-- Footer -->
    <footer>
        <div class="row">
			<div class="col-10">&nbsp;Diseño y programación web original: Beemo, Arreglos: junaidjd43 y @Mangonels_, Pixel art: dghzdesign y @Mangonels_</div>
        </div>
    </footer><!-- footer -->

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
<script>
    $(document).ready(
        $.get("/consultas.php?tipo=stats", function(response) {
            stats = JSON.parse(response);
            tabla = $("#tabla-stats");
            stats.forEach((player, index) => {
                nuevoPlayer =
                    "<tr>" +
                    "<td>" + (index + 1) + "</td>" +
                    "<td><img src='https://cravatar.eu/avatar/" + player.name + "'/> " + player.name + "</td>" +
                    "<td>" + player.kills +"</td>"  +
                    "<td>" + player.deaths + "</td>" +
                    "</tr>";
                $("#tabla-stats tr:last").after(nuevoPlayer);
            });
            tabla.show();
            $("#cargando").hide();
        }));
</script>

</body>
</html>

