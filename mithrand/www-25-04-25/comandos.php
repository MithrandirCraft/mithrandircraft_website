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
		<h1>Lista de comandos utiles en MithrandirCraft</h1>
		<p><i>Última actualización: 29/05/2022</i>
	</div>
	
	<p>&lt;Campos obligatorios&gt; [Campos opcionales]</p>
	<p>Puedes encontrar comandos que quizá no estén escritos en esta lista, dentro del juego, si escribes / y luego tabulador, o completar comandos con propuestas del tabulador, pero los comandos de esta lista siempre deberían funcionar. Si no es así, reportanoslo en discord!</p>
	<p>Aliases, simplificaciones, y variables de cada comando se muestran separados por comas.</p>

	<div class="row">
		<div class="col-6">
			<h2><span style="color:green;">Protecciones (Survival)</span></h2>
<table width="489" border="1">
    <tr>
      <td>/gd</td>
      <td>Comando base del sistema de protecciones y reclamos.</td>
    </tr>
    <tr>
      <td>/claimtool</td>
      <td>Habilitar/deshabilitar pala de oro como herramienta de reclamo. Útil para deshabilitar mensajes de uso y ahorrarse clicks erroneos.</td>
    </tr>
    <tr>
      <td>/claimcreate &lt;radius&gt; [tipo]</td>
      <td>Comando de creación rápida de claim. Es preferible usar una <span style="color:gold;">Pala de Oro</span> para seleccionar terrenos con mayor precisión. Puedes conseguir una rápido con /kit survival</td>
    </tr>
	<tr>
      <td>/cuboid</td>
      <td>Cambiar el modo de reclamo a 3D, si estás en 2D, y a 2D si estás en 3D. Un claim en 2D reclamará todos los bloques en Y, seleccionando solo ancho y profundo, y un claim en 3D permite elegir la altura además de ancho y profundidad, en tu selección. Ambos modos consumen la misma cantidad de bloques (los bloques en área horizontal).</td>
    </tr>	
    <tr>
      <td>/abandonclaim [ID]</td>
      <td>Elimina el claim (sección de terreno reclamado por ti) en el que te encuentras por defecto, o el especificado por ID.</td>
    </tr>
    <tr>
      <td>/abandonall</td>
      <td>Elimina todos tus claims.</td>
    </tr>
    <tr>
      <td>/abandontop</td>
      <td>Elimina solo el claim de mayor nivél en el que te encuentres, ignorando subclaims.</td>
    </tr>
    <tr>
      <td>/contractclaim &lt;cantidad&gt; [direccion] [ID]</td>
      <td>Contrae las dimensiones del claim en el que te encuentras por defecto, o el especificado por ID, la cantidad especificada en la direccion especificada.</td>
    </tr>
    <tr>
      <td>/expandclaim &lt;cantidad&gt; [direccion] [ID]</td>
      <td>Expande las dimensiones del claim en el que te encuentras por defecto, o el especificado por ID, la cantidad especificada en la direccion especificada.</td>
    </tr>
    <tr>
      <td>/claiminfo [ID]</td>
      <td>Muestra información sobre el claim en el que te encuentras por defecto, o del especificado por ID.</td>
    </tr>
    <tr>
      <td>/playerinfo &lt;jugador/a&gt; &lt;mundo&gt;|&lt;jugador/a&gt;|[&lt;mundo&gt;]</td>
      <td>Muestra información sobre el/la jugador/a especificado.</td>
    </tr>
    <tr>
      <td>/claiminherit</td>
      <td>Activa el modo herencia de claims. El siguiente claim que crees será hijo del claim en el que te encuentres al ejecutar este comando.</td>
    </tr>
    <tr>
      <td>/claimlist</td>
      <td>Muestra la interfaz gráfica que alista tus claims e información sobre ellos.</td>
    </tr>
	<tr>
      <td>/claimflag<name></td>
      <td>Muestra diversas reglas configurables de tu claim, y algunas otras pestañas con opciones que quizá sean configurables.</td>
    </tr>	
	<tr>
      <td>/claimdisplayname<name></td>
      <td>Establece el nombre a mostrar del claim.</td>
    </tr>
	<tr>
      <td>/gd mode [mode],<br>/modesubdivide, /modebasic, /modeclaim, /modetown<name></td>
      <td>Cambia el modo de claimeo. Los modos son: subdivide, basic, claim y town</td>
    </tr>
	<tr>
      <td>/claimtransfer &lt;jugador/a&gt; [ID]</td>
      <td>Transfiere el claim en el que te encuentras por defecto, o el especificado por ID, a el/la jugador/a especificad@.</td>
    </tr>
    <tr>
      <td>/trapped</td>
      <td>Te permite salir de un terreno en el que hayas quedado atrapado.</td>
    </tr>
    <tr>
      <td>/unlockdrops</td>
      <td>Desbloquea la protección de tu drop de items al morir, permitiendo a otr@s jugadores/as recogerlos.</td>
    </tr>
    <tr>
      <td>/gd trust player &lt;jugador/a&gt;|public &lt;accessor|container|builder|manager&gt;,<br>/accesstrust, /containertrust, /trust</td>
      <td>Comando de modificación de acceso y uso del claim.
	  <br>accessor: permite abrir puertas.
	  <br>container: otorga acceso a contenedores.
	  <br>builder: permite construir.
	  <br>manager: permite manejar el claim como si fuese propietari@.
	  </td>
    </tr>
    <tr>
      <td>/trustall player &lt;jugador/a&gt;|public</td>
      <td>.</td>
    </tr>
    <tr>
      <td>/untrust player &lt;jugador/a&gt;|public</td>
      <td>.</td>
    </tr>
    <tr>
      <td>/untrustall player &lt;jugador/a&gt;|public</td>
      <td>.</td>
    </tr>
    <tr>
      <td>/trustlist</td>
      <td>Muestra la lista de jugadores/as con permisos especificos de acceso y uso a tus claims, con detalles.</td>
    </tr>
	<tr>
      <td>/kfc, kickfc, kickfromclaim &lt;jugador/a&gt;</td>
      <td>Expulsa a un/a jugador/a de tu claim.</td>
    </tr>
    <tr>
      <td>/bfc, banfc, banfromclaim &lt;jugador/a&gt;</td>
      <td>Expulsa de tu claim a un/a jugador/a de tu claim, e impide que est@ regrese.</td>
    </tr>
    <tr>
      <td>/ubfc, unbanfc, unbanfromclaim &lt;jugador/a&gt;</td>
      <td>Retira la expulsión de claim de el/la jugador/a definido.</td>
    </tr>
	<tr>
      <td>/bfcl, bfclist, banfromclaimlist</td>
      <td>Muestra la lista de jugadores/as expulsados permanentemente (con opción a retirar expulsión con /unbanfromclaim) del claim.</td>
    </tr>
	<tr>
      <td>/sethome [nombre]</td>
      <td>Establece un punto de regreso. Opcional especificador de nombre si puedes establecer varias.</td>
    </tr>
	<tr>
      <td>/delhome [nombre]</td>
      <td>Retira un punto de regreso. Opcional especificador de nombre si hay varias.</td>
    </tr>	
    <tr>
      <td>/home</td>
      <td>Regresas a la home establecida previamente.</td>
    </tr>	
  </table>
		</div>
		
		<div class="col-6">
			<h2><span style="color:blue;">Comandos varios</span></h2>
<table width="489" border="1">
    <tr>
      <td width="70">/help</td>
      <td width="403">Comando de ayuda basica.</td>
    </tr>
    <tr>
      <td>/tienda</td>
      <td>Ser teleportad@ a la tienda de donación del servidor.</td>
    </tr>
	<tr>
      <td>/votar</td>
      <td>Obtener enlaces para votar y recibir recompensas!</td>
    </tr>	
    <tr>
      <td>/list</td>
      <td>Ver una lista con todos los jugadores conectados.</td>
    </tr>
    <tr>
      <td>/rtp</td>
      <td>Teletransportarte a una localización aleatoria de zonas sin claim en el mapa.</td>
    </tr>
	<tr>
      <td>/recipe [item]</td>
      <td>Muestra los ingredientes necesarios para crear un objeto determinado.</td>
    </tr>
    <tr>
      <td>/hat</td>
      <td>Establece como sombrero el objeto que tengas en la mano. ¡IMPORTANTE! Si estableces un stack de items, es posible que solo se te devuelva 1 unidad al quitar tu sombrero, además utilizar objetos raros no es aconsejable debido a posibles perdidas.</td>
    </tr>
    <tr>
      <td>/seen &lt;jugador/a&gt;</td>
      <td>Muestra datos sobre un/a jugador/a, como su ultima conexión.</td>
    </tr>
    <tr>
      <td>/clearinventory</td>
      <td>Elimina todos los objetos que lleves encima, en tu inventario. USAR CON EXTREMO CUIDADO</td>
    </tr>
    <tr>
      <td>/tell, msg, m, t, whisper &lt;jugador/a&gt; &lt;mensaje&gt;</td>
      <td>Manda un mensaje privado a un/a jugador/a.</td>
    </tr>
    <tr>
      <td>/r, /reply, /a, answer &lt;mensaje&gt;</td>
      <td>Responder rápidamente al último mensaje privado recibido.</td>
    </tr>
    <tr>
      <td>/motd</td>
      <td>Para revisar el mensaje de bienvenida, recibido al acceder al servidor.</td>
    </tr>
    <tr>
      <td>/afk</td>
      <td>Establecerse como ausente.</td>
    </tr>
    <tr>
      <td>/suicide</td>
      <td>Cometer un suicidio. USAR CON EXTREMO CUIDADO</td>
    </tr>
    <tr>
      <td>/skin set &lt;jugador/a&gt;</td>
      <td>Copiar la skin de un/a jugador/a de Minecraft premium.</td>
    </tr>
    <tr>
      <td>/skin clear</td>
      <td>Reestablecer tu skin por defecto.</td>
    </tr>
    <tr>
      <td>/skins</td>
      <td>Abre un menú de selección de skins utilizables.</td>
    </tr>
    <tr>
      <td>/drp</td>
      <td>Descarga el paquete de recursos oficial de la network, el cuál puede contener músicas y texturas que se aplican en determinados contextos.</td>
    </tr>	
    <tr>
      <td>/volume &lt;#&gt;</td>
      <td>Establece el volumen de 0 a 100 para las músicas custom del servidor en el que te encuentras.</td>
    </tr>	
    <tr>
      <td>/tpaaccept</td>
      <td>Aceptar un tpa.</td>
    </tr>
    <tr>
      <td>/tpadeny</td>
      <td>Cancelar una petición de tpa.</td>
    </tr>
    <tr>
      <td>/realname &lt;jugador/a&gt;</td>
      <td>Muestra el verdadero nombre de un/a jugador/a que se haya establecido un nick con /nick (comando de rango de donación)</td>
    </tr>
    <tr>
      <td>/helpop &lt;mensaje&gt;</td>
      <td>Pide ayuda oficialmente a un OP</td>
    </tr>
    <tr>
      <td>/ignore &lt;jugador/a&gt;</td>
      <td>Ignora los mensajes de chat de un jugador.</td>
    </tr>
    <tr>
      <td>/unignore &lt;jugador/a&gt;</td>
      <td>Elimina al jugador/a de tu lista de ignorados.</td>
    </tr>
    <tr>
      <td>/ignorelist</td>
      <td>Muestra una lista con todos los/las jugadores/as ignorados.</td>
    </tr>
    <tr>
      <td>/spawn</td>
      <td>Te teleporta al centro de SpawnCentral</td>
    </tr>
    <tr>
      <td>/time</td>
      <td>Muestra la hora interna del juego en el mundo de MithrandirCraft</td>
    </tr>
    <tr>
      <td>/rules [#página]</td>
      <td>Despliega la normativa del servidor, puedes cambiar la página de las normas añadiendo un numero tras el comando, representando la página.</td>
    </tr>
    <tr>
      <td>/warps</td>
      <td>Muestra una lista con los warps disponibles (no todos los warps)</td>
    </tr>
    <tr>
      <td>/warp [warp]</td>
      <td>Te teleporta al warp que elijas. Si no se especifica nada, te dará una lista, como /warps</td>
    </tr>
    <tr>
      <td>/pay &lt;jugador/a&gt;&lt;cantidad&gt;</td>
      <td>Paga de tu balance a otro jugador/a, transfiriendole credito.</td>
    </tr>
    <tr>
      <td>/balance</td>
      <td>Ver la cantidad de credito de que dispones.</td>
    </tr>
    <tr>
      <td>/balancetop</td>
      <td>Conseguir una lista con el top de jugadores/as mas ricos.</td>
    </tr>
    <tr>
      <td>/sell</td>
      <td>Opciones para vender objetos a cambio de crédito.</td>
    </tr>
    <tr>
      <td>/worth</td>
      <td>Comprobar el precio que recibirás por vender un objeto.</td>
    </tr>
    <tr>
      <td height="25">/trade &lt;jugador/a&gt;</td>
      <td>Abrir una ventana de intercambio de objetos con el/la jugador@ especificado.</td>
    </tr>
	<tr>
	  <td height="25">/discord link &lt;código&gt;</td>
	  <td>Tras usar el comando /link &lt;Tu Nombre en Minecraft&gt; en el servidor de discord de MithrandirCraft, se utiliza este comando para intruducir el código de discord, tal y como el bot de discord indica. Puedes usar también los comandos /minecraft y /discord en discord para saber el enlace de una cuenta de discord o de minecraft.</td>
	</tr>
	<tr>
	  <td height="25">/discord unlink</td>
	  <td>Ejecuta este comando y tus rangos en el discord de MithrandirCraft no se sincronizarán con Minecraft. Además perderás tus rangos en el discord de MithrandirCraft.</td>
	</tr>
	<tr>
	  <td height="25">/claimboost</td>
	  <td>Si le has dado una mejora a nuestro servidor de discord, ejecuta este comando y recibirás 5 créditos de regalo regalo! Funciona 1 vez al mes y en las siguientes modalidades: Survival</td>
	</tr>
	<tr>
	  <td height="25">/bottle until &lt;nivel&gt;</td>
	  <td>Detalla cuantas botellas necesitarías para alcanzar cierto nivel.</td>
	</tr>
	<tr>
	  <td height="25">/bottle get &lt;cantidad&gt; o max</td>
	  <td>Genera "cantidad" de botellas de experiencia, o tantas como sea posible. Coste: 20.000$ y 1 botella por cada 10xp</td>
	</tr>
	<tr>
	  <td height="25">/bottle stats</td>
	  <td>Revisa tu informacion de experiencia.</td>
	</tr>
	<tr>
	  <td height="25">/chair</td>
	  <td>Activa/desactiva sentarse en practicamente cualquier sitio haciendo click derecho.</td>
	</tr>	
  </table>
		</div>
	</div>

	<div class="row">
		<div class="col-6">
			<h2><span style="color:orange;">Comandos VIP</span></h2><i>Revisa todas las ventajas en: <a href="https://shop.mithrandircraft.es/">Rangos VIP</a></i>
<table width="646" border="1">
    <tr>
      <td>/kit avanzado</td>
      <td>Herramientas y Armaduras: Pala de hierro, pico de hierro, hacha de hierro, hoz de hierro, espada de hierro-</td>
    </tr>
    <tr>
      <td>/depth</td>
      <td>Muestra a que altura te encuentras</td>
    </tr>
    <tr>
      <td>/compass</td>
      <td>Muestra las coordenadas especificas de la dirección a la que miras</td>
    </tr>
    <tr>
      <td>/workbench</td>
      <td>Abre una mesa de crafteo estés donde estés, sin necesidad de llevarla encima.</td>
    </tr>
    <tr>
      <td>/getpos</td>
      <td>Muestra tus coordenadas.</td>
    </tr>	
</table>
		</div>
		
		<div class="col-6">
			<h2><span style="color:cyan;">Comandos VIP+</span></h2><i>Revisa todas las ventajas en: <a href="https://mithrandircraft.enjin.com/#global-rangos-vip-184331">Rangos VIP+</a></i>
<table width="564" border="1">
    <tr>
      <td width="92">/kit pro</td>
      <td width="456">Con herramientas: Pala de diamante, pico de diamante, hacha de hierro, espada de hierro, hoz de diamante, casco de hierro, pechera de hierro, pantalones de hierro, botas de hierro y arco.</td>
    </tr>
    <tr>
      <td>/tpahere &lt;jugador/a&gt;</td>
      <td>Pedir a un/a jugador/a que se teleporte a tu posición.</td>
    </tr>
    <tr>
      <td>/tag nick &lt;nombre&gt;</td>
      <td>Estableze un nick que sustituye a tu nombre, pero puede ser descubierto usando el comando /realname. Tu nuevo nombre aparecerá con un guión delante, y es compatible con codigos de color básicos.</td>
    </tr>
    <tr>
      <td>/kit color</td>
      <td>Da un libro con la lista de codigos de color.</td>
    </tr>	
	<tr>
      <td>/enderchest</td>
      <td>Abrir tu enderchest en cualquier sitio.</td>
    </tr>
	<tr>
      <td>/fly</td>
      <td>Volar en tus propios claims.</td>
    </tr>
  </table>
		</div>
	</div>
	
	<div class="row">
		<div class="col-6">
			<h2><span style="color:green;">Sistema de contraseñas</span></h2>
<table width="570" height="318" border="1">
    <tr>
      <td width="198">/register [contraseña] [confirmar contraseña]</td>
      <td width="356">Registra el nombre con el que has entrado en el servidor, adjudicandole una contraseña de acceso.</td>
    </tr>
    <tr>
      <td>/login [contraseña]</td>
      <td>Te permite acceder al juego y por tanto moverte e interactuar.</td>
    </tr>
    <tr>
      <td>/logout</td>
      <td>Te desloguea del juego.</td>
    </tr>
    <tr>
      <td>/changepassword [contraseña vieja] [contraseña nueva]</td>
      <td>Cambia tu contraseña actual por una de nueva!</td>
    </tr>
    <tr>
      <td>/unregister [contraseña]</td>
      <td>Desregistra tu nombre en el servidor, de modo que quedará libre y cualquier persona podrá acceder con él registrandose una vez te desconectes.</td>
    </tr>
    <tr>
      <td>/email</td>
      <td>Comando basico que despliega todos los comandos del sistema de recuperación de contraseñas.</td>
    </tr>
    <tr>
      <td>/email add [tu email] [confirmar tu email]</td>
      <td>Adjudica un correo electronico a tu nombre de usuario. De este modo podrás usar tu correo para recuperar tu contraseña si la olvidas. Esto no es obligatorio, pero si es muy recomendable.</td>
    </tr>
    <tr>
      <td>/email recovery [tu email preestablecido]</td>
      <td>Este comando solo funcionará si estás deslogueado. Manda un email a tu correo electronico con una nueva contraseña. Solo funciona si no te has conectado.</td>
    </tr>
    <tr>
      <td>/email change [viejo email] [nuevo email]</td>
      <td>Te permite cambiar el antiguo email que especificaste como email principal. Por un email nuevo.</td>
    </tr>
  </table>


    <br>
<h2><span style="color:gray;">PvP (Survival)</span></h2>
<table width="739" border="1">
    <tr>
      <td>/pvp friendly</td>
      <td>Si estás en un clan, activa la recepción de daño por parte de aliados.</td>
    </tr>
</table>

    <br>
<h2><span style="color:pink;">Mascotas (Global)</span></h2>
<table width="739" border="1">
    <tr>
      <td>/mpet</td>
      <td>Comando general de mascotas.</td>
    </tr>
    <tr>
      <td>/mpet setname</td>
      <td>Cambia el nombre de tu mascota.</td>
    </tr>
    <tr>
      <td>/mpet disguise</td>
      <td>Disfrazate de tu mascota.</td>
    </tr>
    <tr>
      <td>/mpet ride</td>
      <td>Subete a tu mascota.</td>
    </tr>
    <tr>
      <td>/mpet hat</td>
      <td>Usa tu mascota como sombrero.</td>
    </tr>
    <tr>
      <td>/mpet call</td>
      <td>Llama a tu mascota.</td>
    </tr>
    <tr>
      <td>/mpet open</td>
      <td>Abre la GUI de mascotas.</td>
    </tr>
  </table>
  
<br>
	<h2><span style="color:green;">Votos (Survival)</span></h2>
<table width="570" height="318" border="1">
    <tr>
      <td>/vote help</td>
      <td>Comando de ayuda general para votos.</td>
    </tr>
    <tr>
      <td>/vote, /vote url</td>
      <td>Comando basico, abre lista de enlaces para votar.</td>
    </tr>
    <tr>
      <td>/vote gui</td>
      <td>Muestra la gui de votos con diversas acciones a realizar.</td>
    </tr>
    <tr>
      <td>/vote last</td>
      <td>Muestra cuando fue la ultima vez que votaste en cada pagina disponible.</td>
    </tr>
    <tr>
      <td>/vote togglebroadcast</td>
      <td>Activa/Desactiva los avisos globales del sistema de votos, por ejemplo, cuando alguien ha votado.</td>
    </tr>
    <tr>
      <td>/vote next</td>
      <td>Muestra cuanto tiempo debe pasar para que puedas votar en cada página.</td>
    </tr>
    <tr>
      <td>/vote points</td>
      <td>Muestra tus puntos de voto.</td>
    </tr>
    <tr>
      <td>/vote Top [#] [Monthly,All,Weekly,Daily]</td>
      <td>Muestra un top (Del valor que quieras) de votantes all-time (All), mensual (Monthly), semanal (Weekly), o diario (Daily)</td>
    </tr>
    <tr>
      <td>/vote today</td>
      <td>Muestra en que paginas has votado hoy.</td>
    </tr>
    <tr>
      <td>/vote total [jugador/a]</td>
      <td>Muestra la cantidad de veces que has votado tu, oquien especifiques.</td>
    </tr>
    <tr>
      <td>/vote total all</td>
      <td>Muestra la cantidad de veces que ha votado el servidor. Votos acumulados.</td>
    </tr>
    <tr>
      <td>/vote best [jugador/a]</td>
      <td>Muestra donde votas mas, o donde vota mas quien especifiques.</td>
    </tr>
    <tr>
      <td>/vote streak [jugador/a]</td>
      <td>Muestra tus mejores rachas de voto, o de quien especifiques.</td>
    </tr>
    <tr>
      <td>/vote Choices</td>
      <td>En ocasiones por ser uno de los mayores votantes en un cierto periodo de tiempo, puedes ser premiad@. 
	  En estae caso es posible que se te de a elegir un premio en forma de kit. 
	  Este comando abre la gui que te permite elegir el kit que prefieras.</td>
    </tr>
    <tr>
      <td>/vote Choices SetPreference [eleccion] [texto] [jugador]</td>
      <td>Permite establecer una preferencia automatica de recompensa por top votante.</td>
    </tr>
  </table>

		</div>
		<div class="col-6">
			<h2><span style="color:gold;">Ranking PvP (Survival)</span></h2>
 <table width="570" border="1">
    <tr>
      <td width="197">/stats</td>
      <td width="357"><p>Muestra tus estadisticas de PvP. + Info: http://www.mithrandircraft.es/rankingsurvival</p></td>
    </tr>
    <tr>
      <td width="197">/stats [jugador/a]</td>
      <td width="357"><p>Muestra las estadisticas de un/a jugador/a en PvP.</p></td>
    </tr>
    <tr>
      <td width="197">/ladder</td>
      <td width="357"><p>Muestra el ranking de asesinatos de PvP.</p></td>
    </tr>
  </table>
			<br>

			<h2><span style="color:darkgreen;">Sistema de NPC's vendedores (Survival)</span></h2>

  <table width="570" border="1">
    <tr>
      <td width="197">/shopkeeper remove</td>
      <td width="357"><p>Elimina todas tus tiendas, estén donde estén.</p> 
        El comando és ideal para desatascar tiendas bugeadas o inaccesibles.</td>
    </tr>
  </table>

			<br>
			<h2><span style="color:ruby;">Clanes (Survival)</span></h2>

  <table width="570" border="1">
    <tr>
      <td width="197">/clan info [guild]</td>
      <td width="357"><p>Muestra para tu propia guild, o guild especificada, posición en el ranking, puntos de actividad, guaridas, y lista ordenada de miembros por puntos de actividad.</p> 
    </tr>
    <tr>
      <td width="197">/clan rename &lt;nombre&gt;</td>
      <td width="357"><p>Cambia el nombre de tu clan. Consume dinero y puntos de actividad del clan.</p> 
    </tr>
    <tr>
      <td width="197">/clan ranking [#página]</td>
      <td width="357"><p>Muestra un ranking de las mejores guilds por puntos de actividad (PA).</p> 
    </tr>
    <tr>
      <td width="197">/clan create &lt;nombre&gt;</td>
      <td width="357"><p>Crea un clan con el nombre especificado.</p> 
    </tr>
    <tr>
      <td width="197">/clan disband</td>
      <td width="357"><p>Disuelve un clan del cuál eres líder.</p> 
    </tr>
    <tr>
      <td width="197">/clan setleader &lt;jugador/a&gt;</td>
      <td width="357"><p>Transfiere el liderazgo de un clan del cuál eres lider, a otro miembro del clan por nombre especificado.</p> 
    </tr>
    <tr>
      <td width="197">/clan invite &lt;jugador/a&gt;</td>
      <td width="357"><p>Invita a un/a jugador/a a convertirse en miembro de tu clan.</p> 
    </tr>
    <tr>
      <td width="197">/clan expel &lt;jugador/a&gt;</td>
      <td width="357"><p>Expulsa a un miembro de tu clan por nombre especificado.</p> 
    </tr>
    <tr>
      <td width="197">/clan leave</td>
      <td width="357"><p>Abandona un clan del cuál eres miembro. No funcionará si eres líder.</p> 
    </tr>	
	    <tr>
      <td width="197">/clan teleport &lt;nombreDeGuarida&gt;</td>
      <td width="357"><p>Te teleporta a una guarida. No funcionará si tu clan no tiene la guarida conquistada.</p> 
    </tr>
    <tr>
      <td width="197">/clan invoke</td>
      <td width="357"><p>Teleporta a todos los miembros del clan a la posición del líder. Solo puede ser utilizado por el/la líder durante modo asalto, y tiene cooldown de 15 minutos.</p> 
    </tr>
    <tr>
      <td width="197">/clan accept</td>
      <td width="357"><p>Acepta una solicitud de acción pendiente previa. Generalmente no és requerido utilizar este comando, ya que suele ejecutarse automaticamente al clickarse en formato interactuable en el chat.</p> 
    </tr>	
	    <tr>
      <td width="197">/clan deny</td>
      <td width="357"><p>Deniega una solicitud de acción pendiente previa. Generalmente no és requerido utilizar este comando, ya que suele ejecutarse automaticamente al clickarse en formato interactuable en el chat.</p> 
    </tr>
    <tr>
      <td width="197">/clan setbanner</td>
      <td width="357"><p>Establece el estandarte del clan, a la bandera/estandarte que tengas en la mano. Solo el/la líder del clan puede hacer esto.</p> 
    </tr>
	<tr>
      <td width="197">/clan panel</td>
      <td width="357"><p>Abre el panél de farmeo + tienda del clan.</p> 
    </tr>
  </table>
  
			<br>
			<h2><span style="color:hotpink;">Bodas</span></h2>

  <table width="570" border="1">
    <tr>
      <td width="197">/marry help</td>
      <td width="357"><p>Muestra la ayuda del sistema de bodas</p> 
    </tr>
    <tr>
      <td width="197">/marry list</td>
      <td width="357"><p>Muestra la lista de jugadores/as casados.</p> 
    </tr>
    <tr>
      <td width="197">/marry marry</td>
      <td width="357"><p>Casa a dos jugadores/as (si eres cura)</p> 
    </tr>
    <tr>
      <td width="197">/marry divorce &lt;jugador/a&gt;</td>
      <td width="357"><p>Divorcia a un/a jugador/a. (si eres cura)</p> 
    </tr>
    <tr>
      <td width="197">/marry chattoggle</td>
      <td width="357"><p>Cambia el chat para que sea privado con pareja.</p> 
    </tr>
    <tr>
      <td width="197">/marry home</td>
      <td width="357"><p>Te teletransporta al hogar de tu relacion.</p> 
    </tr>
    <tr>
      <td width="197">/marry sethome</td>
      <td width="357"><p>Establece tu hogar.</p> 
    </tr>
    <tr>
      <td width="197">/marry delhome</td>
      <td width="357"><p>Elimina tu hogar.</p> 
    </tr>
    <tr>
      <td width="197">/marry tp</td>
      <td width="357"><p>Te teletransporta a tu pareja.</p> 
    </tr>
    <tr>
      <td width="197">/marry listpriests</td>
      <td width="357"><p>Revela curas conectados. Son requeridos para solicitar la realización de una boda.</p> 
    </tr>
    <tr>
      <td width="197">/marry gift</td>
      <td width="357"><p>Envía a tu pareja el objeto que estés sosteniendo.</p> 
    </tr>
    <tr>
      <td width="197">/marry kiss</td>
      <td width="357"><p>También funciona con shift + click derecho. Da un beso a tu pareja.</p> 
    </tr>
    <tr>
      <td width="197">/marry hug</td>
      <td width="357"><p>Da un abrazo a tu pareja.</p> 
    </tr>
    <tr>
      <td width="197">/marry seen</td>
      <td width="357"><p>Muestra cuando fue vista tu pareja por última vez.</p> 
    </tr>
    <tr>
      <td width="197">/marry setcolor</td>
      <td width="357"><p>Cambia el color de tu relación. Cambiando el color del corazón en la info mostrada al pasar tu cursor por tu nombre.</p> 
    </tr>	
  </table>  
  
  <br>
			<h2><span style="color:green;">Warps custom (Survival)</span></h2>

  <table width="570" border="1">
    <tr>
      <td width="197">/pw</td>
      <td width="357"><p>Abre el menú grafico de warps.</p> 
    </tr>
	<tr>
      <td width="197">/pw help</td>
      <td width="357"><p>Muestra el menú de ayuda.</p>
    </tr>
	<tr>
      <td width="197">/pw &lt;warp&gt;</td>
      <td width="357"><p>Te teletransporta al warp deseado.</p> 
    </tr>
	<tr>
      <td width="197">/pw set &lt;warp&gt;</td>
      <td width="357"><p>Crea un warp en tu posición con el nombre que le asignes.</p> 
    </tr>
	<tr>
      <td width="197">/pw remove &lt;warp&gt;</td>
      <td width="357"><p>Borra el warp.</p> 
    </tr>
	<tr>
      <td width="197">/pw desc set &lt;warp&gt; &lt;desc&gt;</td>
      <td width="357"><p>Asigna una descripción a un warp.</p> 
    </tr>
	<tr>
      <td width="197">/pw desc remove &lt;warp&gt;</td>
      <td width="357"><p>Eliminar la descripción de un warp.</p> 
    </tr>
	<tr>
      <td width="197">/pw list</td>
      <td width="357"><p>Muestra una lista de todos los warps actuales que posees.</p> 
    </tr>
	<tr>
      <td width="197">/pw amount</td>
      <td width="357"><p>Muestra cuántos warps puedes crear según tu rango.</p> 
    </tr>
	<tr>
      <td width="197">/pw icon set &lt;warp&gt;</td>
      <td width="357"><p>Asigna un icono al warp (el icono, si es valido, será tomado del objeto que tengas en tu mano al momento de usar el comando).</p> 
    </tr>
	<tr>
      <td width="197">/pw icon remove &lt;warp&gt;</td>
      <td width="357"><p>Elimina el icono de un warp si es que lo tiene.</p> 
    </tr>
	<tr>
      <td width="197">/pw category &lt;warp&gt; &lt;category&gt;</td>
      <td width="357"><p>Asigna una categoría al warp.
						<br>
						Catgorías disponibles:
						<ul>
							<li>Monumentos</li>
							<li>Comunidad</li>
							<li>Tiendas</li>
							<li>Granjas</li>
							<li>PvP</li>
							<li>Otros</li>
						</ul>
					  </p> 
    </tr>
	<tr>
      <td width="197">/pw rate &lt;warp&gt; &lt;rate&gt;</td>
      <td width="357"><p>Califica un warp del 1 al 5 (opcional).</p> 
    </tr>
	<tr>
      <td width="197">/pw ban set &lt;warp&gt; [jugador/a]</td>
      <td width="357"><p>Banea a un/a jugador/a de un warp.</p> 
    </tr>
	<tr>
      <td width="197">/pw ban remove &lt;warp&gt; [jugador]</td>
      <td width="357"><p>Desbanea a un/a jugador/a de un warp.</p> 
    </tr>
	<tr>
      <td width="197">/pw ban list &lt;warp&gt;</td>
      <td width="357"><p>Muestra una lista con los jugadores/as baneados del warp.</p> 
    </tr>
	<tr>
      <td width="197">/pw reset &lt;warp&gt;</td>
      <td width="357"><p>Coloca una nueva posición para un warp existente (toma como referencia donde estes parado).</p> 
    </tr>
	<tr>
      <td width="197">/pw rename &lt;warp&gt; &lt;name&gt;</td>
      <td width="357"><p>Renombra un warp.</p> 
    </tr>
	<tr>
      <td width="197">/pw setowner &lt;warp&gt; [jugador/a]</td>
      <td width="357"><p>Cambia el dueño del warp.</p> 
    </tr>
	<tr>
      <td width="197">/pw password remove &lt;warp&gt;</td>
      <td width="357"><p>Elimina la contraseña de un warp.</p> 
    </tr>
	
  </table>  
  
		</div>
	</div>

	<hr>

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
