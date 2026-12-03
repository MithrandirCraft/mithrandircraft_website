<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <link rel="shortcut icon" href="/assets/img/favicon.ico" />
    <title>mithrandircraft.es</title>

	<meta name="description" content="Network de servidores de minecraft pvp españoles">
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
<div class="container">
    <a name="top"></a>
    <header style="margin-bottom:50px;">
        <div class="float-right">
        </div>
        <div class="row"><div class="col-12"><img class="center" src="/assets/img/BannerWeb.png"></div></div>
        <div class="row"><div class="col-12">
				<nav role='navigation' class="menu">
				  <ul>
					<li><a href="/" class="text-center"><img class="center" src="/assets/img/iconosbarra/indice.png">Inicio</a></li>
					<li><a href="#" class="text-center"><img class="center" src="/assets/img/iconosbarra/informacion.png">Info </a>
					  <ul>
						<li><a href="/informacion" class="text-center"><img class="center" src="/assets/img/iconosbarra/informacion.png">Info</a></li>
						<li><a href="/comojugar" class="text-center"><img class="center" src="/assets/img/iconosbarra/comojugar.png">Como Jugar</a></li>
						<li><a href="/staff" class="text-center"><img class="center" src="/assets/img/iconosbarra/staff.png">Staff</a></li>
						<li><a href="/normas" class="text-center"><img class="center" src="/assets/img/iconosbarra/normas.png">Normas</a></li>
					  </ul>
					</li>
					<li><a href="#" class="text-center"><img class="center" src="/assets/img/iconosbarra/catalogos.png">Catalogos</a>
					  <ul>
						<li><a href="/comandos" class="text-center"><img class="center" src="/assets/img/iconosbarra/comandos.png">Comandos</a></li>
						<li><a href="/magias" class="text-center"><img class="center" src="/assets/img/iconosbarra/magia.png">Magias</a></li>
						<li><a href="/jefes" class="text-center"><img class="center" src="/assets/img/iconosbarra/jefes.png">Jefes</a></li>
                        <li><a href="/economia" class="text-center"><img class="center" src="/assets/img/iconosbarra/economia.png">Economia</a></li>
					  </ul>
					</li>
					<li><a href="http://mithrandircraft.enjin.com/tienda" class="text-center"><img class="center" src="/assets/img/iconosbarra/tienda.png">Tienda</a></li>
					<li><a href="/descargas" class="text-center"><img class="center" src="/assets/img/iconosbarra/descargas.png">Descargas</a></li>
					<li><a href="/imagenes" class="text-center"><img class="center" src="/assets/img/iconosbarra/imagenes.png">Imágenes</a></li>
					<li><a href="/faq" class="text-center"><img class="center" src="/assets/img/iconosbarra/faq.png">FAQ</a></li>
					<li><a href="https://mithrandircraft.fandom.com/es/wiki/MithrandirCraft_Wiki" class="text-center"><img class="center" src="/assets/img/iconosbarra/foro.png">Wiki</a></li>
                    <li><a href="/rankingsurvival.php" class="text-center"><img class="center" src="/assets/img/iconosbarra/ranking.png">Ranking</a></li>
                    <li><a href="/baneados" class="text-center"><img class="center" src="/assets/img/iconosbarra/baneados.png">Baneados</a></li>
                    <li><a href="/marry" class="text-center"><img class="center" src="/assets/img/iconosbarra/bodas.png">Bodas</a></li>
                    <li><a href="/votar" class="text-center"><img class="center" src="/assets/img/iconosbarra/votar.png">Votar</a></li>
				  </ul>
				</nav>
            </div>
        </div>
    </header>
    <br>
    <div class="text-center">
        <h1>Top 100 de jugadores, ranking de PvP en FACTIONS</h1>
		<p>Limpieza de ranking cada 3 meses a las 0:00: 1 Enero, 1 Abril, 1 Julio y 1 Octubre <p>
        <p>Basado en numero de asesinatos en Factions y PVP-EVENT (Mundo De Eventos de Factions). El ranking suma los resultados en PvP producidos en zonas como Factions, Duelos y Salas de PvP.</p>
        <p>Existen estadisticas unicamente extraídas del sistema de duelos: /duels stats, sin embargo, no existe un ranking de estas estadisticas. Pero este ranking no se reinicia.</p>
        <p>Puedes ver este ranking en: /server factions -> /spawn, o con el comando /ladder (Si estas en el servidor Factions)</p>
        <p>Tambien puedes consultar estadisticas con /stats [jugador] <br>(El ultimo campo es opcional, de no aplicarse mostrarán tus propias estadisticas de PvP)</p>
    </div>

    <?php require_once('connectSQLFactions.php');
        try {
			$conn = new PDO('mysql:host='.$servername.';dbname='.$dbname, $username, $password);
            $stmt = $conn->prepare("SELECT * FROM stats ORDER BY kills DESC LIMIT 100");
            $stmt->execute();
            $rows = $stmt->fetchAll();
            echo "<table style='background:rgba(255,255,255,.75)'>
                <tr>
                    <th>#RANK</th>
                    <th>Nombre</th>
                    <th>Asesinatos</th>
                    <th>Muertes</th>
                </tr>";
            $i = 1;
            foreach ($rows as $row) {
                echo "<tr>";
                echo "<td>".$i."</td>";
                echo "<td><img src='http://cravatar.eu/avatar/".$row['Name']."'/> &nbsp;".$row['Name']."</td>";
                echo "<td>".$row['kills']."</td>";
                echo "<td>".$row['deaths']."</td>";
                echo "</tr>";
                $i++;
            }
            echo "</table>";
        } catch (Exception $e) {
            print($e);
        } finally {
            $stmt = null;
            $conn = null;
        }
    ?>


<!-- Footer -->
<footer>
    <div class="row">
        <div class="col-10">
            &copy; MithrandirCraft | Original editor <a href="https://github.com/BlackBeemo">Beemo</a> | template based on <a href="http://minimalcss.com">Minimal</a>
        </div>
    </div>
</footer><!-- footer -->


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
</div>
</body>
</html>

