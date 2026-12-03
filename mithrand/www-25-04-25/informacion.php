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
		<h1>Presentación</h1>

		<div class="col-12">
<hr>
<br>
<center><h3>Trailer de MithrandirCraft</h3></center>
	</div><br>

		<iframe width="560" height="315" src="https://www.youtube.com/embed/VfrSRyh2Rs4" frameborder="0" allowfullscreen></iframe>
		<br><br>
	</div>

	<div class="row">
		<div class="col-12">
		<center><h3>¿Qué es esto?</h3></center>
		<p>Mithrandir Craft es una network de servidores dedicados Española del famoso y popular juego Minecraft, los inicios del servidor se remontan a primavera de 2012.</p>
		<p>Nuestro servidor se diferencia de otras networks por factores como el PVE complementado al PVP y centenares de elementos adicionales (generalmente factores RPG) que contribuyen a hacer la experiencia en Survival mucho más compleja y divertida.</p>
		<p>En nuestro servidor encontrarás elementos prácticamente exclusivos como: Salas de PvP, Jefes con drops personalizados, NPC's, Quests, Trading, Cabezas Coleccionables, Extensisimo reprtorio de Comandos...</p>
		</div>
	</div>

	<div class="row">
		<div class="col-12">
			<h2>Modalidades, distribución y detalles sobre Servidores:</h2>
			<ul class="list">
				<h3>Survival:</h3>
				<li>Modo de juego relativamente pacifico. "Impermeabilizado", donde podrás jugar MC Survival con diversas modificaciones que enriquecen el juego.</li>
				<li>Versión: 1.21.4</li>
				<li>Modo de juego: Survival
				<li>Dificultad global del servidor (todos los mapas): 3 (Hard)</li>				
				<li>Mundos:</li>
					<ul class="list">
						<li>Survival: Mundo base de Survival, 5000 x 255 x 5000 bloques de ancho y amplio con x0 z0 como centro.</li>
						<li>Survival_nether: Mundo Nether de Survival, 2500 x 255 x 2500 bloques de ancho y amplio con x0 z0 como centro.</li>
						<li>Survival_the_end: Mundo End de Survival, 3500 x 255 x 3500 bloques ancho y amplio con x0 z0 como centro.</li>
					</ul>
				<li>Extras:</li>
					<ul class="list">
						<li>Sistema de reclamo de terrenos.</li>
						<li>Expiración de reclamos por inactividad a partir de 90 días de inactividad de dueñ@. El contenido del claim no se elimina, por lo tanto es libre de ser greefeado.</li>
						<li>Sistema de intercambios (tradeos) avanzado por uso de npc vendedores tanto públicos como fijos, e intercambios directos por interfaz</li>
						<li>Complejo sistema de Minijefes y Jefes. Con drops custom.</li>
						<li>Armas y armaduras superiores a nivel V (máximo) y con atributos especiales.</li>
						<li>Cabezas de jugadores y mayor variedad de cabezas de mobs.</li>
						<li>Zonas custom designadas a PvP, sin perdida de items y experiencia, pero (seguramente) si durabilidad de armadura.</li>
						<li>Nether y The End. Dragona respawneable.</li>
						<li>Reproducción natural de animales limitada.</li>
						<br>
						<li>Mobs (Monstruos) desactivados:</li>
							<ul class="list">
									<li>~</li>
							</ul>
						<li>Items en lista negra (desactivados):</li>
							<ul class="list">
									<li>~</li>
							</ul>	
						</li>
						<br>						
						<li>Las cabezas en Survival presentan distintos porcentajes de posibilidad de aparición tras derrotar a su respectivo mob (esta posibilidad aumenta un 10% con encantamiento saqueo). Por el bien de la sanidad mental administrativa, no se mostrarán más en la web estos porcentajes.</li>
						<!--
						<br>
						<li>Nerfeo de spawners: Los spawners de bloque presentan diversos nerfs respeto al porcentaje de aparición Vanilla de cada mob, que sería 100%. En la siguiente lista se muestran únicamente los spawner afectados que se pueden comprar en tienda, pero incluso los que no son de donación también reciben nerfeos preventivos.</li>	
							<ul class="list">
								<li>(Survival) Zombie: Frecuencia 90/100 (-10% respeto a vanilla)</li>
								<li>(Survival) Araña: Frecuencia 90/100 (-10% respeto a vanilla)</li>
								<li>(Survival) Esqueleto: Frecuencia 65/100 (-35% respeto a vanilla)</li>
								<li>(Survival) Creeper: Frecuencia 60/100 (-40% respeto a vanilla)</li>
								<li>(Survival) Gallina: Frecuencia 90/100 (-10% respeto a vanilla)</li>
								<li>(Survival) Cerdo: Frecuencia 90/100 (-10% respeto a vanilla)</li>	
								<li>(Survival) Vaca: Frecuencia 90/100 (-10% respeto a vanilla)</li>		
								<li>(Survival) Oveja: Frecuencia 90/100 (-10% respeto a vanilla)</li>		
								<li>(Survival) Enderman: Frecuencia 40/100 (-60% respeto a vanilla)</li>		
								<li>(Survival) Blaze: Frecuencia 60/100 (-40% respeto a vanilla)</li>		
								<li>(Survival) Magma Cube: Frecuencia 30/100 (-70% respeto a vanilla)</li>		
								<li>(Survival) Slime: Frecuencia 40/100 (-60% respeto a vanilla)</li>		
							</ul>
						</li>
						-->
						<br>
						<li>Todos los objetos despawnean del suelo en 5 minutos. Excepto los siguientes objetos que despawnean en 15 segundos:
							<ul class="list">
								<li>acacia_leaves</li>
								<li>andesite</li>
								<li>birch_leaves</li>
								<li>cobblestone</li>
								<li>dark_oak_leaves</li>
								<li>dead_bush</li>
								<li>diorite</li>
								<li>dirt</li>
								<li>end_stone</li>
								<li>granite</li>
								<li>gravel</li>
								<li>jungle_leaves</li>
								<li>light_gray_terracotta</li>
								<li>netherrack</li>
								<li>oak_leaves</li>
								<li>orange_terracotta</li>
								<li>podzol</li>
								<li>red_sand</li>
								<li>rotten_flesh</li>
								<li>sand</li>
								<li>spruce_leaves</li>
								<li>stick</li>
								<li>terracotta</li>
								<li>wheat_seeds</li>
								<li>white_terracotta</li>
								<li>wooden_axe</li>
								<li>wooden_hoe</li>
								<li>wooden_pickaxe</li>
								<li>wooden_sword</li>
								<li>yellow_terracotta</li>
							</ul>
						</li>	
						<br>						
						<li>Nerfeo sobre aldeanos, aldeas, y mecanicas de intercambios con aldeanos en aldeas: Los aldeanos presentan un conjunto de nerfs destinados a prevenir el desbalance de la economía del juego.
							<ul class="list">
								<li>Curación de aldeanos zombie, y reproducción de aldeanos activas con nerfs detallados en los siguientes puntos.</li>
								<li>Solo 1 de cada 2 aldeanos zombie serán curados, los demás se convertirán en vindicador.</li>
								<li>Solo 1 de cada 20 aldeanos bebé nacerán tras completarse una reproducción.</li>
								<li>1 de cada 2 aldeanos que pierda el trabajo no se convertirá en vindicador.</li>
								<li>Los aldeanos de nivél maestro recargarán sus trades con mucha más rareza tras X número de interacciones.</li>
								<li>Todos los trades con aldeanos generados naturalmente tienen sus existencias máximas reducidas a la mitad. De acuerdo con el comportamiento vanilla, estas existencias máximas se resetean entre 1 y 2 veces al día de minecraft.</li>
								<li>Los libros encantados, tienen 1 de 10 posibilidades de tener el trade desbloqueado.</li>	
							</ul>
						<br>
						<li>Ajustes en drop rates:
							<ul class="list">
								<li>VINDICATOR: Esmeralda: Se aplica un 0.5% de posibilidad de drop (dentro de la posibilidad vanilla).</li>
								<li>PILLAGER: Esmeralda: Se aplica un 0.5% de posibilidad de drop (dentro de la posibilidad vanilla).</li>
								<li>EVOKER: Esmeralda: Se aplica un 2.5% de posibilidad de drop (dentro de la posibilidad vanilla).</li>
								<li>EVOKER: Totem de inmortalidad: Se aplica un 0.25% de posibilidad de drop (dentro de la posibilidad vanilla).</li>
							</ul>
						<br>
						<li>La aparición de Phantom está reducida, y Alas fantasmales (élitros especiales) tienen 1% de probabilidad de drop por parte de Phantom grandes.</li>
						<br>
						<li>Objetos raros farmeables en Mazmorra de Guarida Piramide (L@s dueñ@s de la guarida pueden mantener el acceso cerrado):</li>
							<br>
							<p>Golem Grande:</p>
							<ul class="list">
								<li>Alas de hierro (Elitros durabilidad 1000): x1, 1% de probabilidad.</li>
								<li>Tótem de inmortalidad: x1, 10% de probabilidad.</li>
								<li>Cúmulo de amatista: x1, 10% de probabilidad.</li>
								<li>Brote de amatista mediano: x1, 20% de probabilidad.</li>
								<li>Brote de amatista grande: x1, 30% de probabilidad.</li>
								<li>Lingote de oro: x1, 20% de probabilidad.</li>
								<li>Orbe de 30 puntos de experiencia.</li>
							</ul>
							<br>
							<p>Golem Gigante:</p>							
							<ul class="list">
								<li>Alas de hierro (Elitros durabilidad 1000): x1, 80% de probabilidad.</li>
								<li>Manzana de oro encantada: x1, 100% de probabilidad.</li>
								<li>Manzana de oro: x1-x3, 100% de probabilidad.</li>
								<li>Orbe de 300 puntos de experiencia.</li>								
							</ul>
						<br>
						<li>Nerfeo sobre las elitras, adicional al que se aplicó a partir de la versión 1.18 de Minecraft. 
							<ul class="list">
								<li>Además de dañarse naturalmente, se aplican 40 puntos de daño extra custom, cuando se utilizan cohetes con ellas.</li>
								<li>El/la jugador/a es dañad@ al impulsarse con cohetes si no utiliza un fuego artificial crafteado con una "estrella de fuegos artificiales / firework star"</li>
								<li>Riptide utilizado en conjunto con elitras, aplicará 40 puntos de daño a elitras, y 10 puntos de daño a tridente.</li>
							</ul>						
						<br>							
						<li>Economía numerica "/balance" de Survival se resetea a 100$ para todos los jugadores, todos los años nuevos, el 1 de Enero a las 00:00h</li>
				</ul>
				
				<br>
				
			</ul>
		</div>
	</div>
	
	<div class="row">
		<div class="col-12">
			<h2>Información global sobre MithrandirCraft:</h2>

			<ul class="list">
				<li>Nuestros servidores son Españoles, pero hosteados en Francia 24/7 Abierto sin interrupción desde Primavera de 2012.</li>
				<li>Versión accesible: 1.21.4+</li>
				<li>No premium (Offline-mode)</li>
				<li>Contraseñas por nombre al acceder si eres no-premium. Acceso sin autentificar por parte de la network, si eres premium.</li>
				<li>Rangos VIP y VIP+ disponibles a través del sistema de donaciones en: www.mithrandircraft.es/donaciones.</li>
				<li>Variedad de comandos, revisables en www.mithrandircraft.es/comandos</li>
				<li>Antihack avanzado.</li>
			</ul>
		</div>
	</div>


	<div class="row">
		<div class="col-12">
			<h2>Información específica </h2>

			<ul class="list">

				<li>Horarios reinicios de servidores (Hora a la que los servidores se cierran y vuelven a encenderse):</li>
					<ul class="list">
						<li>Bungee (Network completa): Viernes 7:00h A.M.</li>
						<!-- <li>Hub: Diario: 9:00h A.M.</li> -->
						<!-- <li>Survival: Diario: 5:00h A.M y 17:00h P.M.</li> -->
						<!-- <li>Paintball: No programados.</li> -->
					</ul>	
				</li>
				<br>
				<!-- <li>Fechas regeneraciones:</li> -->
				<!-- <p>Survival regenera de forma automatica cuadrimestralmente. (Inactivo)</p> -->
					<!-- <ul class="list"> -->
						<!-- <li>Survival: A las 11 A.M los días: 1 de Enero, 1 de Mayo y 1 de Septiembre.</li> -->
						<!-- <li>Survival_nether: A las 11 A.M los días: 2 de Enero, 2 de Mayo y 2 de Septiembre.</li> -->
						<!-- <li>Survival_the_end: A las 11 A.M los días: 3 de Enero, 3 de Mayo y 3 de Septiembre.</li> -->
					<!-- </ul>	 -->
				<!-- </li> -->
				<!-- <br> -->
			</ul>
		</div>
	</div>

	<div class="row">
		<div class="col-12">
			<h2>Principios del servidor nuestra política y filosofía</h2>
			<ul class="list">
				<li>MithrandirCraft procurará contenerse en una cantidad de modificaciones del servidor estable, y sin excesos para la prevención de malfunciones, errores, exploits y lag.</li>
				<li>Siempre actualizamos a la versión mas reciente y estable posible, en el momento que consideramos adecuado.</li>
				<li>Procuramos la ausencia de reset de factores importantes en el juego como, inventarios, enderchest, mapa... exceptuando casos en los que debido a actualizaciones sea de mayor conveniencia reiniciar algún elemento.</li>
				<li>Nos esforzamos por crear un ambiente de juego equitativo y tenemos en cuenta las peticiones de los jugadores.</li>
				<li>Detestamos la corrupción y preferencialismo tanto entre jugadores como entre el equipo del staff. Es por ello que mantenemos al mínimo los poderes correspondientes a cada rango, para evitar el desorden y el abuso entre jugadores.</li>
				<li>Los moderadores también son jugadores, no verás a ningún moderador con características superiores a las de cualquier otro jugador y el abuso de un moderador sobre otro jugador haciendo uso de sus herramientas de moderación, podrá comportar la retirada de su titulo.</li>
				<li>El uso de hacks se encuentra penalizado y los usuarios que no respeten las normas serán castigados. Nuestro equipo de moderación revisa diariamente comportamientos sospechosos.</li>
			</ul>
		</div>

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
