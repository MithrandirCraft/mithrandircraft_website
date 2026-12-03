<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<link rel="shortcut icon" href="/assets/img/favicon.ico" />
	<title>mithrandircraft.es</title>

	<meta name="description" content="Servidor de minecraft survival pvp, pve y rpg, con minijuegos. Network española.">
	<link href="./assets/css/minimal.css" rel="stylesheet">
	<link rel="stylesheet" href="./assets/css/light.css" />
	<link rel="stylesheet" href="./assets/css/rrssb.css" />	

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
</head>
<body onload="startTime()">
 <?php include'header.php'; ?>


    <div class="container">
            <div class="text-center">
                <h1><font color="green">Economia</font></h1>
                    <p><i>Última actualización: 13/Feb/2023</i></p>
					<img src="assets/img/economia/valores.png" style="width: 1000px; height: 400px;">
                    <br>
            </div>
            <div class="row">
                <div class="col-12">
                    <p>La network cuenta con una economia muy particular en survival, basada en <b><font color="green">esmeraldas</font></b>, con las cuales es posible realizar intercambios en tiendas de esclavos.</p>
                    <p>A pesar de que desde administración procuramos que la mayoría de intercambios se realizen con esmeraldas como elemento RPG, hay sistemas a los que las esmeraldas no llegan con tanta facilidad, por ejemplo, generalmente a la hora de realizar pagos por el uso de un comando. En ese caso interviene el <b><font color="navy">crédito numérico.</font></b> o <b><font color="navy">economía numérica.</font></b>.</font></b></p>
					<h3><font color="green">¿Donde puedo encontrar tiendas?</font></h3>
                    <p>
                        En el <u>servidor de Survival</u> puedes usar el comando <font color="green">/spawn</font>, en el spawn, encontraras unas
						escaleras que bajan hacia las tiendas centralizadas. El resto de tiendas se encuentran en RPG.
                    </p>
                    <br>
                    <h3><font color="green">¿Cómo puedo conseguir esmeraldas?</font></h3>
                    <p> De forma destacable, <b>puedes coseguir esmeraldas de 3 formas diferentes</b>, a parte de encontrarlas en minas.</p>
                    <h4> Primera forma: <font color="purple">Cabezas</font></h4>
                    <p>
                        Animate a matar mobs, cada ves que matas un mob tienes la probabilidad de que le cortes la cabeza y quedarte con ella. Puedes
                        hacer dos cosas, coleccionarla o cambiarla en la tienda por esmeraldas; puede llegar a ser una forma dificíl ya que la probalidad
                        no es muy alta, pero con mas mobs que mates, mas oportinidad tienes.
                    </p>                    
                    <h4>Segunda forma: <font color="purple">Tiendas personalizadas</font></h4>
                    <p>
                        Es una forma muy divertida e interesante de participar en la economia del servidor, creando tiendas personalizadas por cartel o siendo creativo
                        poniendo como empleado a vacas, cerdos o simplemente aldeanos. Las siguientes son los tipos de tiendas que puedes crear:
                    </p>
                    <ul>
                        <li><font color="green"><i>Tienda de Ventas: </i></font> Vendes objetos a otros jugadores a cambio de esmeraldas.</li>
                        <li><font color="green"><i>Tienda de Intercambios: </i></font> Realizas trueques con otros jugadores, solicitando que otros jugadores cambien un item en especifico por uno que ofreces.</li>
                        <li><font color="green"><i>Tienda de Compras: </i></font> Compras un objeto que necesitas, poniendo una muestra primero.</li>
                        <li><font color="green"><i>Tienda de Libros: </i></font> Vendes copias de un libro que hayas escrito.</li>
                    </ul>
                    <br>
                    <p>
                        Para ver como crear una tienda puedes ver nuestro tutorial de YouTube <a href="https://www.youtube.com/watch?v=AyMUImKujqg&t=835s" target="_blank">aquí.</a>
                    </p>
					<h4>Tercera forma: <font color="purple">/c panel</font></h4>
					<p>
    					El comando /c panel abre el sistema de farmeo automatico en su lado izquierdo. Solo tienes que entregar el stack que te pide, y empezarás a recibir esmeraldas de forma automática.
                        Si tienes un clan, cuanto mayor sea su nivél, más y más rápido obtendrás esmeraldas que podrás reclamar en el mismo panél. También recibes más esmeraldas por conquistar guaridas.
						Lee sobre el sistema de clanes, y más detalles sobre el panél de farmeo <a href="http://www.mithrandircraft.es/clanes" target="_blank">aquí.</a>
					</p>
                    <h4>Cuarta forma: <font color="purple">Economía numerica</font></h4>
                    <p>
						Es importante destacar que la economía numerica resetea los valores del /balance de cada jugador todos los 1 de Enero, de vuelta a 100$. Con lo cuál, tener dinero numericamente es mucho más efimero a largo plazo que tener esmeraldas. Para sortear sustancialmente el reset, es recomendable comprar esmeraldas a cambio de tu balance numerico. De esta forma puedes luego recuperar parte de tu balance numerico volviendo a vender las esmeraldas tras el reset. Este reset anual se realiza con varios propositos como, balancear la economia, prevenir la inflación, reducir los beneficios de cuentas inactivas y potenciar el valor de la esmeralda, la cual constituye la verdadera moneda de juego en toda la network.
					</p>
					<p>
    					Con este metodo, estás en la capacidad de vender casi cualquier objeto por un muy bajo coste, ahorrando hasta completar
                        el precio de una esmeralda. Cuando completas el precio de la esmeralda, puedes comprarla en la tienda. Los comandos son los siguientes:
                    </p>
                    <ul>
                        <li><font color="green"><i>/sell [nombre_item|itemID] [cantidad]: </i></font>Vendes la cantidad puesta de ese item. Para saber el nombre o el ID
                        de ese item puedes apretar F3+H y al señalar el item con el mouse con el inventario abierto, ves el ID y el nombre.</li>
                        <li><font color="green"><i>/sell hand: </i></font>Vendes el item que tengas en la mano principal; <b>CUIDADO </b>si tienes mas de ese item en el inventario
                        tambien se vende.</li>
						 <li><font color="green"><i>/pay [nombre_jugador] [cantidad]: </i></font>Le pagas a otro jugar la cantidad de dinero especificada</li>
                        <li><font color="green"><i>/money o /balance: </i></font>Ves el dinero que tienes.</li>
                        <li><font color="green"><i>/balancetop: </i></font>Ves el dinero de todos los jugadores, ordenado por el que mas tiene.</li>
                        <li><font color="green"><i>/worth: </i></font>Ves el precio del item que tengas en la mano principal.</li>
                    </ul>
                    <p>A continuación, la lista de todos los objetos que puedes vender y sus precios:</p>
                </div>
                
                <div style="text-align: center;" class="col-6">
                    <h4><span style="color: red">Compras</h4>
                    <table border="1">
                        <tr>
                            <td><img src="assets/img/economia/items/emerald.png" style="width: 50px; height: 50px;"></td>
                            <td> $ 10000</td>
                        </tr>
                        <tr>
                            <td><img src="assets/img/economia/items/emerald_block.png" style="width: 50px; height: 50px;"></td>
                            <td> $ 90000</td>
                        </tr>
                    </table>
                    <h4><span style="color: green">Vendes</h4>
                    <h5 style="text-align: left;color: gray">Bloques</h5>
                    <table border="1" width="704">
                        <tr>
                            <td widht="175">Item</td>
                            <td widht="175">Nombre</td>
                            <td widht="175">Precio Survival</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/log.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Tronco (todos 1.13)</td>
                            <td widht="175">$22</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/wood.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Madera (todos 1.13)</td>
                            <td widht="175">$7.6</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/stone.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Piedra</td>
                            <td widht="175">$12</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/cobblestone.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Piedras</td>
                            <td widht="175">$10</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/mossycobblestone.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Piedras Mohosas</td>
                            <td widht="175">$30</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/clay.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Arcilla</td>
                            <td widht="175">$4</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/claybrick.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Ladrillos</td>
                            <td widht="175">$10</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/glowstone.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Glowstone</td>
                            <td widht="175">$30</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/quartzore.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Mena De Quarzo</td>
                            <td widht="175">$10</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/quartzblock.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bloque De Quarzo</td>
                            <td widht="175">$20</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/iron_ore.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Mena De Hierro</td>
                            <td widht="175">$67</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/iron_block.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bloque De Hierro</td>
                            <td widht="175">$540</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/gold_ore.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Mena De Oro</td>
                            <td widht="175">$100</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/gold_block.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bloque De Oro</td>
                            <td widht="175">$828</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/diamond_ore.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Mena De Diamante</td>
                            <td widht="175">$4000</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/diamond_block.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bloque De Diamante</td>
                            <td widht="175">$27000</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/souldsand.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Arena De Almas</td>
                            <td widht="175">$13.9</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/endstone.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Piedra del End</td>
                            <td widht="175">$17.8</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/andesita.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Andesita</td>
                            <td widht="175">$16.2</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/granite.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Granito</td>
                            <td widht="175">$16.2</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/diorite.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Diorita</td>
                            <td widht="175">$16.2</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/dirt.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Tierra</td>
                            <td widht="175">$10.4</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/grass.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Césped</td>
                            <td widht="175">$11.3</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/wool.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Lana (todos 1.13)</td>
                            <td widht="175">$12</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/gravel.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Gravilla</td>
                            <td widht="175">$11.5</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/netherbrick.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Ladrillos Del Nether</td>
                            <td widht="175">$20</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/bedrock.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bedrock</td>
                            <td widht="175">$100000</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/obsidian.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Obsidian</td>
                            <td widht="175">$200</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/redstoneore.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Mena De Redstone</td>
                            <td widht="175">$10.14</td>
                        </tr>
                        
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/lapisore.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Mena De Lapislazuli</td>
                            <td widht="175">$18.4</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/coalore.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Mena De Carbón</td>
                            <td widht="175">$22</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/coalblock.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bloque De Carbón</td>
                            <td widht="175">$90</td>
                        </tr>
                    </table>
                    <h5 style="text-align: left;color: gray">Variados</h5>
                    <table border="1" width="704">
                        <tr>
                            <td widht="175">Item</td>
                            <td widht="175">Nombre</td>
                            <td widht="175">Precio Survival</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/book.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Libro</td>
                            <td widht="175">$27</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/chorusfruit.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Fruta De Chorus</td>
                            <td widht="175">$20</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/clayball.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bola De Barro</td>
                            <td widht="175">$7</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/chainmailhelmet.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Casco De Malla</td>
                            <td widht="175">$1000</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/chainmailchestplate.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Pechera De Malla</td>
                            <td widht="175">$1000</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/chainmailleggings.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Pantalones De Malla</td>
                            <td widht="175">$1000</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/chainmailboots.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Botas De Malla</td>
                            <td widht="175">$1000</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/slimeball.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bola De Slime</td>
                            <td widht="175">$34</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/arrow.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Flecha</td>
                            <td widht="175">$6</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/leather.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Cuero</td>
                            <td widht="175">$18</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/paper.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Papel</td>
                            <td widht="175">$5</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/kelp.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Alga</td>
                            <td widht="175">$3</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/dried_kelp.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Alga Seca</td>
                            <td widht="175">$9</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/dried_kelp_block.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bloque de Alga Seca</td>
                            <td widht="175">$82</td>
                        </tr>
						<tr>
                            <td widht="175"><img src="assets/img/economia/items/inksack.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Tinta de calamar</td>
                            <td widht="175">$15.20</td>
                        </tr>
						<tr>
                            <td widht="175"><img src="assets/img/economia/items/panal.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Panal</td>
                            <td widht="175">$14</td>
                        </tr>
						<!--<tr>
                            <td widht="175"><img src="assets/img/economia/items/totemofundying.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Totem de inmortalidad</td>
                            <td widht="175">$20000</td>
                        </tr>-->
                    </table>
                </div>
                <div style="text-align: center;" class="col-6">
                    <h4><span style="color: green">Vendes</h4>
                    <h5 style="text-align: left;color: gray">Minerales</h5>
                    <table border="1" width="704">
                        <tr>
                            <td widht="175">Item</td>
                            <td widht="175">Nombre</td>
                            <td widht="175">Precio Survival</td>
                        </tr>
                         <tr>
                            <td widht="175"><img src="assets/img/economia/items/iron_ingot.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Lingote De Hierro</td>
                            <td widht="175">$60</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/gold_ingot.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Lingote De Oro</td>
                            <td widht="175">$92</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/diamond.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Diamante</td>
                            <td widht="175">$3000</td>
                        </tr>
						<tr>
                            <td widht="175"><img src="assets/img/economia/items/emerald.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Esmeralda</td>
                            <td widht="175">$6000</td>
                        </tr>
						<tr>
                            <td widht="175"><img src="assets/img/economia/items/emerald_block.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bloque De Esmeralda</td>
                            <td widht="175">$54000</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/glowstonedust.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Glowstone</td>
                            <td widht="175">$12</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/redstone.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Redstone</td>
                            <td widht="175">$9.2</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/lapislazuli.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Lapislazuli</td>
                            <td widht="175">$10.2</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/coal.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Carbón</td>
                            <td widht="175">$9.3</td>
                        </tr>
                    </table>
                    <h5 style="text-align: left;color: gray">Semillas y Cultivos</h5>
                    <table border="1" width="704">
                        <tr>
                            <td widht="175">Item</td>
                            <td widht="175">Nombre</td>
                            <td widht="175">Precio Survival</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/seeds.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Semillas</td>
                            <td widht="175">$5</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/sapling.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Arbol Jóven (todos 1.13)</td>
                            <td widht="175">$14</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/semillasSandia.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Semillas De Sandia</td>
                            <td widht="175">$5.8</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/semillasCalabaza.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Semillas De Calabaza</td>
                            <td widht="175">$3.8</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/semillasRemolacha.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Semillas De Remolacha</td>
                            <td widht="175">$5.7</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/cacao.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Semillas de Cocoa</td>
                            <td widht="175">$15.2</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/verrugas.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Verrugas</td>
                            <td widht="175">$7.5</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/wheat.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Trigo</td>
                            <td widht="175">$9</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/beetroot.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Remolacha</td>
                            <td widht="175">$9.3</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/pumpkin.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Calabaza</td>
                            <td widht="175">$17</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/melon.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Melon</td>
                            <td widht="175">$6.9</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/papas.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">patata</td>
                            <td widht="175">$7.6</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/zanahoria.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Zanahorias</td>
                            <td widht="175">$7.4</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/sugarcane.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Caña De Azucar</td>
                            <td widht="175">$15.8</td>
                        </tr>
                    </table>
                    <h5 style="text-align: left;color: gray">Plantas</h5>
                    <table border="1" width="704">
                        <tr>
                            <td widht="175">Item</td>
                            <td widht="175">Nombre</td>
                            <td widht="175">Precio Survival</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/coral.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Flor de coral</td>
                            <td widht="175">$90</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/redrose.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Amapola</td>
                            <td widht="175">$10.2</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/redmushroom.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Seta Roja</td>
                            <td widht="175">$10.5</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/cactus.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Cactus</td>
                            <td widht="175">$5</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/yellowflower.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Diente de León</td>
                            <td widht="175">$10.3</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/brownmushroom.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Seta Marron</td>
                            <td widht="175">$9.8</td>
                        </tr>
						<tr>
                            <td widht="175"><img src="assets/img/economia/items/bambu.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Bambú</td>
                            <td widht="175">$4.3</td>
                        </tr>
                    </table>
                    <h5 style="text-align: left;color: gray">Comida</h5>
                    <table border="1" width="704">
                        <tr>
                            <td widht="175">Item</td>
                            <td widht="175">Nombre</td>
                            <td widht="175">Precio Survival</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/apple.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Manzana</td>
                            <td widht="175">$25</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/rawfish.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Pescado Crudo (todos 1.13)</td>
                            <td widht="175">$12</td>
                        </tr>
                        
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/grilledpork.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Cerdo Cocido</td>
                            <td widht="175">$13</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/bread.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Pan</td>
                            <td widht="175">$28</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/cake.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Pastel</td>
                            <td widht="175">$55</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/milk.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Leche</td>
                            <td widht="175">$58</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/sugar.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Azucar</td>
                            <td widht="175">$5.5</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/egg.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Huevo</td>
                            <td widht="175">$6.4</td>
                        </tr>
						<tr>
                            <td widht="175"><img src="assets/img/economia/items/mielembotellada.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Miel embotellada</td>
                            <td widht="175">$14</td>
                        </tr>
						
                    </table>
                    <h5 style="text-align: left;color: gray">Variados</h5>
                    <table border="1" width="704">
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/blazerod.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Blazerod</td>
                            <td widht="175">$25</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/enderpearl.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Enderpearl</td>
                            <td widht="175">$27</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/feather.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Pluma</td>
                            <td widht="175">$6.5</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/sulphur.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Sulfuro</td>
                            <td widht="175">$17</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/rottenMeat.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Carne Podrida</td>
                            <td widht="175">$4.8</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/string.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Hilo</td>
                            <td widht="175">$3.5</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/bone.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Hueso</td>
                            <td widht="175">$3.7</td>
                        </tr>
                        <tr>
                            <td widht="175"><img src="assets/img/economia/items/gold_record.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">CD De Oro</td>
                            <td widht="175">$300</td>
                        </tr>
						<tr>
                            <td widht="175"><img src="assets/img/economia/items/SpiderEye.png" style="width: 50px; height: 50px;"></td>
                            <td widht="175">Ojo De Araña</td>
                            <td widht="175">$4</td>
                        </tr>
                    </table>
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
