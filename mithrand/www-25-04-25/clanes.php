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
	
	<h1><font color="FireBrick">Clanes y Asaltos</font></h1>
	<center><img src="assets/img/clanes.png" style="width: 420px; height: 281.4px;"></center>

	<div class="col-12">
	<br>
	<center><h3><font color="FireBrick">Sistema de Clanes</font></h3></center>
	</div><br>

	</div>

		<div class="row">
			<div class="col-12">
			<p>El sistema de clanes permite a l@s jugadores/as crear y administrar clanes, además de invitar a otr@s jugadores/as a unirse. El comando base del sistema de clanes es <font color="FireBrick">/c</font>, pon un espacio y tabula para ver todas las opciones. Consulta los comandos <a href="http://www.mithrandircraft.es/comandos" target="_blank">en la sección de comandos.</a></p>
			<p>Por realizar ciertas acciones, l@s jugadores/as recibirán PA (puntos de actividad) para su clan, podrán comprar objetos de clan, utilizar los sistemas de farmeo, y conquistar guaridas durante la Guerra de Voxeles.</p>
			<p>Crear tu própio clan tiene un precio de 100.000$.
			<p>Si perteneces a un clan, su nombre aparece al pasar el cursor por encima de tu nombre en el chat.</p>
			<p>Los clanes que permanecen inactivos por más de 30 días son borrados.</p>
			</div>
		</div>
		
			<br>
			<div class="col-12">
			<br>
			<center><h4><font color="FireBrick">Puntos de Actividad</font></h4></center>
			</div><br>
		
			<div class="row">
				<div class="col-12">
				<p>Los puntos de actividad (PA) del clan determinan el nivel de este. Incrementan cuando miembros del clan obtienen puntos, y decrementan por consumo al realizar distintas acciones como comprar objetos de clan o ejecutar ciertos comandos.</p>
				<p>Cuando un miembro de clan recibe PA, estos se suman a los contadores totales: Semanal y Atemporal del clan, y al propio contador Atemporal de miembro.</p>
				<p>Los PA del clan y de cada miembro pueden verse con el comando <font color="FireBrick">/c info</font> (entre parentesis los de cada miembro al lado de su nombre, y en las secciones de puntos totales y semanales del clan).</p>
				<p>Si el miembro abandona el clan, sus puntos atemporales de miembro son reiniciados a 0, ya que deja de ser miembro de un clan, pero seguirán sumados en los contadores Semanal y Atemporal del clan.</p>
				<p>Como recibir PA:
				
				<p>
				<b>PUNTOS POR LOGUEAR:</b>
				<br>
				<br>
				Airdrop de puntos gratis por loguear tras 12h: <font color="Gold">500 PA</font>
				</p>
				
				<p>
				<b>PUNTOS POR ASESINATO:</b>
				<br>
				<br>
				Puntos base por asesinato: <font color="Gold">5 PA</font>. Los puntos por asesinar solo pueden ser adquiridos si eres miembro de un clan, por asesinar a miembros de otros clanes. No se obtienen estos puntos si uno o ambos combatientes no están en un clan. 
				Tampoco se obtienen puntos si el asesinato se produce en un mundo donde el pvp esté toggleado a false con el sistema interno de Guilds, aunque sea una zona de pvp seguro.
				<br>
				Multiplicadores de puntos de asesinato: En el siguiente orden: x5 si el asesinato fue durante modo asalto, entonces x2 si fue en Survival. Total máximo: <font color="Gold">50 PA</font>.
				</p>

				<p>
				<b>PUNTOS DURANTE ASALTO:</b>
				<br>
				<br>
				Romper un nexo (conquistar una guarida): <font color="Gold">7.000 PA</font>
				<br>
				Romper un sub-nexo: <font color="Gold">500 PA</font>
				</p>
				</div>
			</div>
	
	<div class="col-12">
	<br>
	<center><h3><font color="FireBrick">Guerra de Voxeles (Asaltos a Guaridas)</font></h3></center>
	</div><br>

		<div class="row">
			<div class="col-12">
			<p>El objetivo durante un asalto es destruir el nexo de una o varias guaridas. Pueden haber una o varias guaridas en Survival y, en RPG.</p>
			<p>Los asaltos en MithrandirCraft duran 2 horas, y empiezan (hora del server en el tabulador) a las 22:00h en Survival. Durante el modo asalto, las guaridas son vulnerables a ser atacadas. Cuando termina el asalto, el último clan en conquistar cada guarida se establece como el propietario inalterado de cada guarida respectiva durante por lo menos una semana (tiempo tras el cuál se produce el siguiente asalto, poniendo en riesgo el dominio).</p>
			<p>Los beneficios de obtener una guarida para el clan son el acceso a secciones y ofertas especiales del sistema de farmeo de Clanes y capacidad de accionar palancas en el Área que abarca la guarida, las cuales pueden accionar trampas o puertas de acceso a dungeons especiales.</p>
			<p>Una guarida está formada por:</p>
			
			<p>
			<b>ELEMENTOS DE GUARIDA DESTRUIBLES:</b>
			<br>
			<br>
			• <b>Nexo</b>: (4000/5000)* Destruirlo expulsará al spawn en 5 segundos a todos quienes se encuentren dentro de la guarida. Quién lo destruya obtendrá la guarida para su clan, obteniendo acceso su teletransporte y capacidad de accionar sus botones y palancas. No puede ser destruido por su clan propietario, pero si dañado.
			<center><img src="assets/img/nexo.png" style="width: 150px; height: 185px;"></center>
			<br>
			• <b>SubNexo/s</b>: (1500/2500)* Protegen el Nexo mientras estén activos (tengan 1 o + puntos de vida). Una vez destruidos no pueden restaurarse hasta pasados 8 minutos. No puede ser destruido por su clan propietario, pero si dañado.
			<center><img src="assets/img/sub_nexo.png" style="width: 150px; height: 185px;"></center>
			<br>
			• <b>Barricada/s</b>: (5000/7500)* Son meros muros de obsidiana cuyo único propósito es obstruir el acceso a SubNexos y Nexos de forma defensiva frente a enemigos. Una vez destruidos no pueden restaurarse hasta que la guarida caiga.
			<br>
			<br>
			<center><img src="assets/img/barricada.png" style="width: 150px; height: 185px;"></center>
			<br>
			<p>*(puntos de resistencia al generarse/puntos de resistencia máximos regenerando)</p>
			</p>
			
			<p>
			<b>ELEMENTOS DE GUARIDA NO DESTRUIBLES:</b>
			<br>
			<br>
			Zona de farmeo: Lodestones determinados que permiten acceder a la GUI del clan (farmeo y tienda).
			<center><img src="assets/img/lodestone.png" style="width: 150px; height: 140px;"></center>
			<br>
			Diversas palancas pueden ser encontradas en la guarida, que solo pueden accionar sus propietari@s. Suelen accionar trampas o revelar atajos y/o incluso mazmorras enteras. Depende del diseño de la guarida.
			<br>
			<center><img src="assets/img/lever.png" style="width: 150px; height: 140px;"></center>
			</p>
			</div>
		</div>
	
	<div class="col-12">
	<br>
	<center><h3><font color="RebeccaPurple">Panél de clan (Tienda y Farmeo automático)</font></h3></center>
	</div><br>
	
		<div class="row">
			<div class="col-12">
			<p>Cualquier jugador/a puede abrir el panél de clan con <font color="FireBrick">/c panel</font> incluso sin ser miembro de un clan.</p>
			<center><img src="assets/img/paneldeclan.png" style="width: 357px; height: 219px;"></center>
			<br>
			<p>En su lado derecho disponibiliza la compra de objetos de clan. Para desbloquearlos todos, debes subir de nivel el clan, y/o acceder desde un puntos de farmeo en una guarida:</p>
			<br>
			• <b>Obsilita</b>: Restaura 400 puntos de resistencia a barricadas.<br> Precio: 50.000$ y 150PA, a partir de nivél 1 en <font color="FireBrick">/c panel</font> o puntos de farmeo de guarida.
			<br>
			• <b>Energilita</b>: Restaura 400 puntos de resistencia a barricadas, sub-nexos o nexo.<br> Precio: 150.000$ y 1.500PA, a partir de nivél 7 en <font color="FireBrick">/c panel</font> o puntos de farmeo de guarida.
			<br>
			• <b>Pico de Asalto tier 1</b>: Puedes usarlo para infligir 2 puntos de daño contra barricadas, sub-nexos o nexos.<br> Precio: 10.000$ y 100PA, a partir de nivél 1 en <font color="FireBrick">/c panel</font> o puntos de farmeo de guarida.
			<br>
			• <b>Pico de Asalto tier 2</b>: Puedes usarlo para infligir 5 puntos de daño contra barricadas, sub-nexos o nexos.<br> Precio: 100.000$ y 1.000PA, a partir de nivél 3 en <font color="FireBrick">/c panel</font> o puntos de farmeo de guarida.
			<br>
			• <b>Pico de Asalto tier 3</b>: Puedes usarlo para infligir 10 puntos de daño contra barricadas, sub-nexos o nexos.<br> Precio: 300.000$ y 3.000PA, a partir de nivél 5 solo en puntos de farmeo de guarida.
			<br>
			<p>El PA necesario para la compra de estos objetos se resta del contribuído al clan. En esencia, puedes comprar tanto como hayas contribuído.</p>
			<br>
			<p>En su lado izquierdo incluye un sistema de farmeo automático. Para empezar a recibir esmeraldas de forma pasiva, introduce (y clicka sobre) en el slot libre, x32 items del tipo que se especifica.</p>
			<p>Las características clave de este sistema son: El tiempo que toma el sistema en entregar una recompensa (RT), la cantidad de veces que se entregará una recompensa (RV), y el nivél de tu clan (N).</p>
		    <p><font color="Gray"><center><i>RT = 900segundos * (1 - (0.05 * N))</i></center></font></p>
			<p><font color="Gray"><center><i>RV = 3 + N.</i></center></font></p>
			<p>Si no entiendes estas sencillas matemáticas, no te preocupes. La cuestión es que contra mayor sea el nivél de tu clan, más recompensas recibirás, y más rápido, por cada stack x32 que entregues al sistema de farmeo.</p>
			<p>Además, por cada guarida que haya conquistado tu clan, recibirás una esmeralda extra, siendo la cantidad base 2 esmeraldas.</p>
			</div>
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
