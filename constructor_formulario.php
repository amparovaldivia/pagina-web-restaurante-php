<!--	Constructor de creación propia del formulario,Vista formulario php, el usuario no la ve.-->
<?php
class Formulario // constructor formulario.
{
    public function inicio($action, $method = 'post')
    {
        echo '<form action="' . htmlspecialchars($action) . '" method="' . htmlspecialchars($method) . '">';
    }

    public function titulo($texto)
    {
        echo '<h1>' . htmlspecialchars($texto) . '</h1>';
    }

    public function campoTexto($nombre, $etiqueta, $atributos = [])
    {
        echo '<div>';
        echo '<label for="' . htmlspecialchars($nombre) . '">' . htmlspecialchars($etiqueta) . '</label>';
        echo '<input type="text" name="' . htmlspecialchars($nombre) . '" id="' . htmlspecialchars($nombre) . '"';
        foreach ($atributos as $clave => $valor) {
            echo ' ' . htmlspecialchars($clave) . '="' . htmlspecialchars($valor) . '"';
        }
        echo '></div>';
    }

    public function botonEnvio($texto)
    {
        echo '<input type="submit" value="' . htmlspecialchars($texto) . '">';
    }

    public function fin()
    {
        echo '</form>';
    }

    public function campoTextarea($nombre, $etiqueta, $atributos = [])
    {
        echo '<div>';
        echo '<label for="' . htmlspecialchars($nombre) . '">' . htmlspecialchars($etiqueta) . '</label>';
        echo '<textarea name="' . htmlspecialchars($nombre) . '" id="' . htmlspecialchars($nombre) . '"';
        foreach ($atributos as $clave => $valor) {
            echo ' ' . htmlspecialchars($clave) . '="' . htmlspecialchars($valor) . '"';
        }
        echo '></div>';
    }
}

	
	/*
	<?php
	require_once 'vista/formulario_vista.php';
	
	$vista = new FormularioVista();
	$vista->inicio("bienvenida.php");
	$vista->campoTexto("nombre", "First_Name", ["maxlength" => "15", "style" => "text-transform:uppercase"]);
	$vista->campoTexto("apellido", "Second_name");
	$vista->campoTexto("rut", "Rut");
	$vista->botonEnvio("Enviar");
	$vista->fin();
	?>
	*/
