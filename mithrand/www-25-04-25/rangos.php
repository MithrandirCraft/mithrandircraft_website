<!DOCTYPE html>
<html lang="en">
<head>
	<style>
	#blo {
		border: #000000 2px dashed;
		background-color: rgba(0, 0, 0, 0.05);
	}

	#upsub {
		font-size: 25px;
	}

	#padi {
		padding-top: 20px;
		padding-left: 20px;
		padding-right: 25px;
		padding-bottom: 25px;
		text-align: justify;
	}
	</style>
	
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
			var today = new Date();
			var h = today.getHours();
			var m = today.getMinutes();
			var s = today.getSeconds();
			m = checkTime(m);
			s = checkTime(s);
			document.getElementById('txt').innerHTML = h + ":" + m + ":" + s;
			var t = setTimeout(function () { startTime() }, 500);
		}

		function checkTime(i) {
			if (i < 10) { i = "0" + i };  // add zero in front of numbers < 10
			return i;
		}
	</script>
	<a href="#" class="top">&uarr;</a>

<body onload="startTime()">
	<?php include'header.php'; ?>


	<div class="container">
		
		<div class="text-center">
			</center>
			<h1 style="color:IndianRed;">Rangos</h1>
			</head>
		</div>

		<hr>
		
		<div class="row" id="blo">
			<div class="col-12" id="padi">
				<h2>Rangos de jugadores</h2>
				<p>Son rangos que normalmente se obtienen con tan solo jugar en MithrandirCraft, realizar una donación o
					votar.
				<ul class="list">
					<li><strong>Miembro</strong>: Todos los usuarios en MithrandirCraft tienen este rango, es
						simplemente un rango que contiene permisos para ejecutar cualquier comando u acción básica.</li>
					<br>
					<li><strong>VIP</strong>
						<span style="color: #FFAA00;">[VIP]</span>: Rango de donación que otorga ciertas ventajas balanceadas como kits y
						opciones para jugar survival o minijuegos.
					<br>
					<li><strong>VIP+</strong>
						<span style="color: #AA0000;">[VIP+]</span>: Rango de donación que otorga ciertas ventajas balanceadas como kits y
						opciones para jugar survival o minijuegos. Contiene todas las ventajas del rango Vip.
					<br>
					<li><strong>Votosemanal</strong>
						<span style="color: #0000AA;">(v)</span>: Rango otorgado por quedar en el top de mayores votantes en la
						última semana.</li>
					<br>
					<li><strong>Votomensual</strong>
						<span style="color: #0000AA;">(v)</span>: Rango otorgado por quedar en el top de mayores votantes en el
						último mes.</li>
				</ul>
				</p>
			</div>
		</div>
		
		<br>
		<hr>
		<br>

		<div class="row" id="blo">
			<div class="col-12" id="padi">
				<h2>Rangos de staff</h2>
				<p>
				<ul class="list">
					<li><strong id="upsub">Rama animación</strong>:
						<br>
						La rama de animación contiene varios rangos orientados a interaccionar con los jugadores de
						forma directa y fomentar actividades o resolución de problemas en el juego.
						<ul class="list">
							<br>
							<li><strong>Helper</strong>
								<span style="color: #00AAAA;">[H]</span>: Staff que ayuda a los jugadores a empezar a jugar.</li>
							<br>
							<li><strong>Animador</strong>
								<span style="color: #00AAAA;">[AN]</span>: Staff que realiza eventos en diversas modalidades de la
								network, además de incitar a participar en actividades en el juego.</li>
						</ul>
					</li>

					<br>
					<hr>
					<br>

					<li><strong id="upsub">Rama construcción</strong>:
						<br>
						Los constructores son staff con talento artístico que construyen y decoran diversos entornos del
						servidor.
						<ul class="list">
							<br>
							<li><strong>Builder</strong>
								<span style="color: #AA00AA;">[BD]</span>: Staff con habilidades artisticas que construye estructuras
								para diversas modalidades de la network.</li>
						</ul>
					</li>

					<br>
					<hr>
					<br>

					<li><strong id="upsub">Rama publicismo</strong>:
						<br>
						Los publicistas exponen el servidor al público para fomentar el tráfico de jugadores.
						<ul class="list">
							<br>
							<li><strong>Publicista</strong>
								<span style="color: #AA0000;">[PB]</span>: Publicista iniciado en el rango.</li>
							<br>
							<li><strong>Publicista Decano</strong>
								<span style="color: #AA0000;">[PB]</span>: Publicista con mas experiencia en el rango.</li>
						</ul>
					</li>

					<br>
					<hr>
					<br>

					<li><strong id="upsub">Rama moderación</strong>:
						<br>
						Los moderadores velan por la aplicación de la normativa del servidor.
						<br>(click <a href="http://www.mithrandircraft.es/normas">aquí</a> para ver las normas del
						servidor)
						<ul class="list">
							<br>
							<li><strong>Moderador Básico</strong>
								<span style="color: #00AA00;">[Mod]</span>: Rango inicial de aprendizaje con el que comienza todo
								moderador.</li>
							<br>
							<li><strong>Moderador Avanzado</strong>
								<span style="color: #55FF55;">[Mod]</span>: Más avanzado que el rango de moderación básico.
							</li>
							<br>
							<li><strong>Moderador Decano</strong>
								<span style="color: #FFFFFF;">[Mod]</span>: Constituye el rángo más experimentado de moderación,
								pero no dispone de todas las herramientas, a cambio, si puede jugar.</li>
							<br>
							<li><strong>Moderador Etéreo
								<span style="color: #FFFFFF; ">[Mod]</span></strong>: El moderador Etéreo dispone de todos las
								herramientas definitivas para realizar de moderador, pero a cambio, no se le permite
								intervenir en el juego. Se trata del rango con mayor responsabilidad, por debajo de
								Administración.</li>
						</ul>
					</li>

					<br>
					<hr>
					<br>

					<li><strong id="upsub">Rama administrativa</strong>:
						<br>
						Los rangos administrativos son rangos orientados a proporcionar cierto nivel de permisos sobre
						el control del servidor.
						<ul class="list">
							<br>
							<li><strong>Operador/a</strong>
								<span style="color: #55FFFF;">&nbsp;[<span style="color: #FF5555;">OP</span>] </span>: Staff con acceso a todos los permisos y comandos del
								servidor en el juego, pero no controla asuntos técnicos como instalaciones y
								mantenimiento del sistema y la network.</li>
							<br>
							<li><strong>Administrador/a</strong>
								<span style="color: #FFFFFF;">&nbsp;[<span style="color: #FFAA00;">Admin</span>] </span>: Staff que controla asuntos administrativos como
								instalación de componentes del servidor, y ejecución de comandos por consola.</li>
							<br>
							<li><strong>Sysadmin</strong>
								<span style="color: #FFFFFF;">&nbsp;[<span style="color: #FF5555;">SysAdm</span>] </span>: Administrador del sistema de la network y usuario con
								permisos más elevados en la network.</li>
						</ul>
					</li>

					<br>
					<hr>
					<br>

					<li><strong id="upsub">Otros rangos del staff</strong>:
						<br>
						<ul class="list">
							<br>
							<li><strong>Intern@</strong>: Integrantes del rango interno suelen ser ex-miembros del staff
								cuyo futuro contacto interesa preservar al Fundador.</li>
							<br>
							<li><strong>Fundador</strong>
								<span style="color: #FFAA00;">&nbsp;[<span style="color: #FFFFFF;">Fund</span>] </span>: Es la persona que abrió por primera vez MithrandirCraft en
								2012.</li>
						</ul>
					</li>
				</ul>
				</p>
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
			(function (i, s, o, g, r, a, m) {
				i['GoogleAnalyticsObject'] = r; i[r] = i[r] || function () {
					(i[r].q = i[r].q || []).push(arguments)
				}, i[r].l = 1 * new Date(); a = s.createElement(o),
					m = s.getElementsByTagName(o)[0]; a.async = 1; a.src = g; m.parentNode.insertBefore(a, m)
			})(window, document, 'script', '//www.google-analytics.com/analytics.js', 'ga');

			ga('create', 'UA-53895125-1', 'auto');
			ga('send', 'pageview');

		</script>
		<script>
			$(document).ready(function () {
				var offset = 250, // At what pixels show Back to Top Button
					scrollDuration = 300; // Duration of scrolling to top
				$(window).scroll(function () {
					if ($(this).scrollTop() > offset) {
						$('.top').fadeIn(500); // Time(in Milliseconds) of appearing of the Button when scrolling down.
					} else {
						$('.top').fadeOut(500); // Time(in Milliseconds) of disappearing of Button when scrolling up.
					}
				});

				// Smooth animation when scrolling
				$('.top').click(function (event) {
					event.preventDefault();
					$('html, body').animate({
						scrollTop: 0
					}, scrollDuration);
				})
			});
		</script>
		<script>
			$(function () {
				// ACTIVITY INDICATOR
				var activityIndicatorOn = function () {
					$('<div id="imagelightbox-loading"><div></div></div>').appendTo('body');
				},
					activityIndicatorOff = function () {
						$('#imagelightbox-loading').remove();
					},

					// ARROWS
					arrowsOn = function (instance, selector) {
						var $arrows = $('<button type="button" class="imagelightbox-arrow imagelightbox-arrow-left"></button><button type="button" class="imagelightbox-arrow imagelightbox-arrow-right"></button>');
						$arrows.appendTo('body');
						$arrows.on('click touchend', function (e) {
							e.preventDefault();
							var $this = $(this),
								$target = $(selector + '[href="' + $('#imagelightbox').attr('src') + '"]'),
								index = $target.index(selector);
							if ($this.hasClass('imagelightbox-arrow-left')) {
								index = index - 1;
								if (!$(selector).eq(index).length)
									index = $(selector).length;
							}
							else {
								index = index + 1;
								if (!$(selector).eq(index).length)
									index = 0;
							}
							instance.switchImageLightbox(index);
							return false;
						});
					},
					arrowsOff = function () {
						$('.imagelightbox-arrow').remove();
					};

				//	WITH ACTIVITY INDICATION
				$('a[data-imagelightbox="a"]').imageLightbox({
					onLoadStart: function () { activityIndicatorOn(); },
					onLoadEnd: function () { activityIndicatorOff(); },
					onEnd: function () { activityIndicatorOff(); }
				});
			});

		</script>
	
</body>

</html>