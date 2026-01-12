<html>

<body>

	<h1 class="text-left">Buen Día, su reserva es</h1>// <!--imprime en pantalla nombre,apellido, rut, hora-->
	<p><?php echo $_POST['nombre'] . " " . $_POST['apellido'] . " " . $_POST['rut'] . " " .$_POST['menu'] . " " . $_POST['dia_hora']. " " ; ?></p>

	<a href="pagina_restaurante_1.html" class='btn btn-primary '>salir</a>
</body>

</html>