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
		<h1>Preguntas frecuentes (FAQ)</h1>
		<p>Última actualización: 09/07/2017</p>
	</div>
	
	<div>
	<br>
		<h3>No puedo entrar al servidor, me sale un mensaje así como "Invalid session", "Null token" o "Not authenticated with Minecraft.net"</h3>
		<blockquote>
			<p>Guardamos tu acceso a la network tomando el nombre de registro como referencia.</p> 
			<p>Los jugadores que son premium son registrados automaticamente gracias a la autentificación de Mojang y pueden acceder a la network sin necesidad de usar /login dentro del juego.</p>
			<p>Debido a esto, los nombres premium están reservados, y si alguien intenta entrar a la network con uno, no puede entrar y aparece un error.</p>
			<p>Para solucionarlo, simplemente cambia a un nombre que no sea premium, si estás usando un cliente crackeado, sabrás que puedes cambiar tu nombre al que quieras.</p>
			<p>Verifica que el nombre que quieres usar es premium introduciendolo aquí: https://mcuuid.net/ Si no aparece que tiene Skin y UUID, es que no es premium, y por lo tanto puedes usarlo.</p>
			<p>Para mas información, o si quizá este no es tu problema de acceso, visita <a href="https://www.mithrandircraft.es/comojugar">http://www.mithrandircraft.es/comojugar</a></p>		
		</blockquote>
		<br>	
		<h3>¡Tengo lag! ¡Quiten la lluvia porfavor! </h3>
		<blockquote>
			<p>En el 95% de los casos, (100% en casos de bajos fps), si estás experimentando lag, es bastante probable que se deba a un problema de rendimiento con tu maquina.</p>
			<p>Pocos lo dirían, pero Minecraft es en realidad un juego que consume una considerable cantidad de RAM y CPU</p>
			<p>Si estas teniendo problemas de rendimiento, y crees que es debido a una malfunción en nuestro servidor o servicio de hosting, haznoslo saber, sin embargo es altamente recomendable que antes pruebes "Optifine", una modificación especial que reduce el consumo de recursos del juego para mejorar así tu experiencia.</p>
			<p>Y porsupuesto, no vamos a intervenir con asuntos climaticos, si no quieres instalar optifine para aligerar la carga causada por particulas de lluvia, puedes reducir el numero de particulas en las opciones del juego.</p>
		</blockquote>
		<br>
		<h3>¿Como llego a X sitio?</h3>
		<blockquote>
			<p>Si quieres regresar al spawn central (coordenadas 0, 0) usa /spawn, Si quieres visitar warps públicos, escribe /warps para alistar los warps, y luego /warp con el nombre del warp para ir. También puedes visitar warps privados de jugadores con /pwarp.<lugar></p>
		</blockquote>
		<br>
		<h3>Donde puedo leer los comandos del servidor?</h3>
		<blockquote>
			<p>Visita: <a href="https://www.mithrandircraft.es/comandos">www.mithrandircraft.es/comandos</a></p>
		</blockquote>
		<br>
		<h3>¿Disponen de ventajas los moderadores, que irregulen el balance del juego?</h3>
		<blockquote>
			<p>Los moderadores pueden ser también jugadores ofensivos, esto significa que a pesar de ejercer sus obligaciones de moderación, puedes encontrartelos situaciones ofensivas y/o competitivas.</p>
			<p>En ningún caso un moderador tendrá ventajas sobre los demás jugadores en ninguna situación durante el juego. Eso incluye "Creativo", un modo de juego que NO necesitan y del cuál NO disponen para ejercer sus obligaciones de moderación.</p>
			<br>
			<p>Puedes confiar en un moderador para:</p>
			<p>Comentarle y Reportarle actividades contrarias a la normativa.</p>
			<p>Solicitar contacto con administración (Aunque en estos casos tu mejor opción es abrir un ticket)</p>
			<p>Comentarle asuntos técnicos sobre el servidor.</p>
			<br>
			<p>Recuerda: Los moderadores nunca tendrán ventaja sobre los demás jugadores, son también jugadores normales, y puedes confiar en ellos para realizar reportes (A ser posible no durante un asalto)</p>
		</blockquote>
		<br>
		<h3>¿Puedo formar parte de algun rango staff (Moderación, Publicismo...)?</h3>
		<blockquote>
			<p>Elegimos muy cuidadosamente a nuestros staff. Si, puedes llegar a ser staff si demuestras perseverancia, lealtad, y ser un jugador activo tanto en el foro como en el juego. En cualquier caso, para llegar a ser moderador, los siguientes hechos dan puntos: demostrar ser un jugador ejemplar y disponer del rango VIP. Haber realizado una donación, demuestra que podemos confiar en ti, y que estás profundamente implicado en el servidor. Así mismo, el rango de moderador implica una gran responsabilidad, y la ultima palabra la tiene el Administrador, para decidir que jugadores podrán llegar a serlo.</p>
			<p>El servidor debe verse con la necesidad de disponer de staff adicionales.</p>

			<p>Visita este enlace: <a href="https://www.mithrandircraft.es/aplicar">www.mithrandircraft.es/aplicar</a></p>
		</blockquote>
		<br>
		<h3>¿Como puedo donar? ¿Que ofrecen los rangos vip?</h3>
		<blockquote>
			<p>Visita nuestra tienda de donacion (Contiene información sobre rangos): <a href="https://shop.mithrandircraft.es/">shop.mithrandircraft.es</a></p>
		</blockquote>
		<br>
		<h3>Tengo una sugerencia, quiero preguntar algo, o he encontrado un bug/error, donde puedo dejar mi explicación para que la lea un staff competente?</h3>
		<blockquote>
			<p>Unete a nuestro discord y utiliza el canal pertinente: <a href="https://discord.gg/x79uVfS">https://discord.gg/x79uVfS</a></p>
		</blockquote>
		<br>
		<h3>¿Que mods/hacks están permitidos en el servidor? ¿Que mods no lo están?</h3>
		<blockquote>
			<p>Hay un apartado sobre mods permitidos/no permitidos en el siguiente enlace. Si no encuentras el tuyo, puedes solicitar en Discord su inclusión en un listado:</p>
			<p><a href="https://www.mithrandircraft.es/normas">www.mithrandircraft.es/normas</a></p>
		</blockquote>
		<br>
		<h3>¿Existen trabajos (Jobs)? ¿Como consigo dinero?</h3>
		<blockquote>
			<p>Si tu pregunta es si hay jobs para conseguir dinero en servidores como Survival, la respuesta es NO, sin embargo, hay una economía numerica integrada (creditos), cuya principal función es ser una herramienta mas para conseguir esmeraldas, y permite vender objetos con el comando /sell.</p>
			<p>El sistema económico principal en Survival, son las esmeraldas, puedes conseguirlas minando, pero también puedes traer items a los npcs verdes de /warp pueblo (en la caseta de comercio principal y en otros puntos) para conseguirlas en mayor cantidad. Las esmeraldas pueden usarse para obtener otros items de otros npc's o incluso para tradear con otros jugadores.</p>
			<p>Más información: <a href="https://www.mithrandircraft.es/economia">www.mithrandircraft.es/economia</a></p> 
		</blockquote>
		<br>
		<h3>¿Son custom los plugin que utilizais?</h3>
		<blockquote>
			<p>Algunos componentes/plugins los desarrollamos nosotros para el servidor, o modificamos plugins ya existentes, pero la mayoría son de 3ª's</p>
		</blockquote>
		<br>
		<br>
		<h3>¿Cuando se regenerará X mapa?</h3>
		<blockquote>
		    <p>En Survival, todos los mapas (Overworld, Nether y End) se regeneran automáticamente y sin necesidad de entrar en mantenimiento ni reiniciar, respetando los reclamos establecidos por l@s jugadores/as. Estas regeneraciones ocurren cada 6 meses y no ocurren simultaneamente para todos los mapas, sino que las fechas y horas varían, reestableciendose para 6 meses en adelante desde el momento en que cada regeneración termina.</p>
		</blockquote>
		<br>
		<h3>¿Porque no poneis *Insertar aquí plugin/característica generica*?</h3>
		<blockquote>
			<p>Pues no lo sabemos. ¿Porque no? Si crees en tu idea, haznosla saber en el apartado de sugerencias de nuestro discord https://www.discord.gg/ShDzUNtzWv. Sin embargo, las modificaciones adicionales deben adecuarse a los principios y filosofía especificos de MithrandirCraft</p>
			<p>Antes de realizar tu petición/sugerencia en el lugar adecuado pero, porfavor, tomate tu tiempo para aprender más sobre este servidor, y asegurate de lo que pides no esté ya implementado!</p>
		</blockquote>
		<br>
		<br>
		<br>	
		<br>
	</div>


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

</body>
</html>
