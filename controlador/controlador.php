<?php 
class Controlador {
    public function iniciar() {
        
        // instanciamos modelo y mandamos a llamar la prueba
        $modelo = new Modelo();
        // $modelo->prueba();
        $modelo->crearTablas();

        // mando a llamar la vista
        require dirname(dirname(__FILE__)) . '/Vista/vista.php';
    }
}

 ?>