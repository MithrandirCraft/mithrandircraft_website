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
		<h1> Pasos y requisitos para jugar </h1>
	</div>

	<div class="row">
		<div class="col-4" style="border-right: thin solid #000000;padding-right:1%;">
			<h3>1. descarga Minecraft</h3>
			<p>
	<ul class="list">
	    <li>Descarga el cliente oficial de minecraft si tienes una cuenta premium de Minecraft (Compraste el juego): <a href="https://www.minecraft.net/es-es/download">aquí</a></li></li>
    	<li>Descargar cliente no premium si no tienes una cuenta premium: <a href="http://www.mithrandircraft.es/descargas">Descargas</a></li>
	</ul>

		</div>

		<div class="col-4" style="border-right: thin solid #000000;padding-right:1%;">
			<h3>2. Introduce la IP del servidor</h3>
			<p>La IP del servidor es: <b>play.mithrandircraft.es</b></p>
			<p>Ejecuta tu cliente de Minecraft. Si el cliente no es premium, solo tienes que elegir un nombre que no sea premium (Leer punto 1 en Información adicional).<br>Selecciona el modo Multijugador (Multiplayer), y en añadir servidor (Add server) podrás introducir la IP de MithrandirCraft. Ya puedes acceder al servidor!</p>
		</div>

		<div class="col-4">
			<h3>3. Crea tu cuenta</h3>

			<ul class="list">
				<li> Desde el 23/06/2017 los usuarios premium no necesitan registrarse ni loguear. Si ese es tu caso, ya estás list@ para jugar!			
				<li> Si el servidor te pide registrarte (Nombre no-premium):</li>
				<ul class="list">
					<li>Introduce en el chat el comando: /register contraseña correoOpcional, <br>ejemplo: /register jeb486 jensbergensten@gmail.com</li>
					<li>Seguidamente puedes utilizar: /login contraseña, ejemplo: /login jeb486</li>
				</ul>
			</ul>
		</div>
	</div>

	<div class="row">
		<div class="col-12">
			<h3>Información adicional, si tienes problemas para acceder a la network:</h3>

			<ul class="list">
				<li> Guardamos tu acceso a la network tomando el nombre de registro como referencia. Esto quiere decir que si eres premium y cambias de nombre, tu progreso en cualquier modalidad no se transferirá. Además, es posible que tu antiguo nombre quede bloqueado.
				<li> No es posible acceder al servidor con un nombre premium, utilizando un cliente crackeado. (Verifica <a href="https://mcuuid.net/">aquí</a> si tu nombre está reservado para su propietario premium, introduciendo el nombre que tengas en mente, y descartandolo si muestra su skin y codigo UUID)
				<li> Si accedes al servidor con tu nombre premium, con el cliente oficial, en un principio, deberías ser registrad@ automaticamente al acceder al servidor, pero si no es así, aquí tienes más información sobre como tratamos con accesos de jugadores premium:				
				<ul class="list">
					<li> Puede ser que alguien a quien no le pertenece tu nombre/cuenta, haya registrado tu nombre como jugador no-premium, antes de que aplicasemos el registro automatico para jugadores Premium el 23/06/2017. Si alguien está usando tu cuenta para acceder a nuestro servidor/la cuenta está registada o no puedes acceder, haznoslo saber para que te demos acceso, reportandolo: <a href="https://github.com/MithrandirCraft/MithrandirCraft/blob/master/README.md">aquí</a></li></li>
					<li> Similar al caso anterior, podría ser que alguien esté usando tu nombre premium como su usuario en MithrandirCraft, si ese usuario eres tu, o un amigo, registrado antes del 23/06/2017 Puede garantizarse/establecer el acceso a la cuenta para el/la jugador/a que la tiene comprada (Eliminar la necesidad de loguear como jugador offline), estando loguead@ en el servidor con dicha cuenta y ejecutando un comando (+ Info en "Más utilidades").</li>
				</ul>
				<li> Si utilizas un nombre no premium para acceder al servidor, con un cliente crackeado:
				<ul class="list">
					<li> Introduce en el chat el comando: /register <contraseña> <contraseña> ejemplo: /register jeb486 jeb486</li>
					<li> Seguidamente puedes utilizar: /login <contraseña> ejemplo: /login jeb486</li>
				</ul>
				<li> Si no puedes registrarte:</li>
				<ul class="list">
					<li> Puede ser que alguien ya haya elegido ese nombre no-premium/libre, o el nombre sea premium (Por lo tanto estaría reservado). En cuyo caso no puedes utilizar ese nombre (O no podrás entrar al servidor si es premium). Cambia de nombre y intenta acceder con otro. Sabrás si está libre si te pedimos que te registres. Sabrás si está ocupado/ya registrado, si te pedimos que te loguees.
				</ul>
			</ul>
			<br>
			<p>Si quieres saber los pasos para registrarte en el servidor, puedes hacerlo también en este video:<br> <a href="https://www.youtube.com/watch?v=ba_ArKPpDYM">https://www.youtube.com/watch?v=ba_ArKPpDYM</a> </p>
		</div>
	</div>
	
	<div class="row">
		<div class="col-12">
			<h3>Más utilidades</h3>

			<ul class="list">
				<li>Puedes cambiar tu contraseña con: /changepassword (contraseña antigua) (nueva contraseña). Los usuarios premium (Que acceden al servidor después del 23/06/2017) tambien tienen una contraseña generada automaticamente al acceder al servidor. Aunque no necesiten loguearse.</li>
				<li>Puedes desloguearte con: /logout</li>
				<li>RECOMENDADO: Revisa los comandos de recuperación de contraseñas por email con el comando: /email</li>
				<li>IMPORTANTE NO ACTIVAR SI NO ENTIENDES LO QUE HACE: El comando /premium (ejecutado 2 veces) hará que el nombre que utilizas para entrar al servidor, se comporte como una cuenta premium normal, y será accesible sin necesidad de loguear, ÚNICAMENTE desde un cliente premium con la cuenta LOGUEADA Y VERIFICADA POR MOJANG. ATENCIÓN: Si ejecutas este comando 2 veces y no eres el propietario de tu nombre premium, PODRÍAS PERDER ACCESO A TU CUENTA.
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
