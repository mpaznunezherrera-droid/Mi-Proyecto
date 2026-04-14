<?php  /* @María Paz Núñez */

define("driver", "mysql");
define("db", "miproyecto");
define("host", "localhost");
define("user", "root");
define("pass", "");
define("table", "categorias");

//! Definir clase
class Categorias {

    protected $id;
    public $nombre;
    private $exists = false;

//! Definir constructor para la creación de objetos  
function __construct($id = null) {
    $db = new Database(driver, db, host, user, pass);
    $respuesta = $db -> select(table, null, null, "id=?", array($id));

    if (isset($respuesta[0]['id'])) {
        $this -> id = $respuesta[0]['id'];
        $this -> nombre = $respuesta[0]['nombrecat'];
        $this -> exists = true;
    }
else return false;
}

//* Definir funcion para guardar o actualizar
public function guardar() {
    if ($this -> exists) return $this -> actualziar_categoria();
    else return $this -> insertar_categoria();
}

//* Definir funcion para borrar
public function eliminar() {
    $db = new Database(driver, db, host, user, pass);
    return $db -> delete(table, "id = " . $this -> id);
}

//* Definir funcion para insertar
private function insertar_categoria() {
    try{
        $db = new Database(driver, db, host, user, pass);
    $respuesta = $db -> insert(table, "nombrecat","?", array($this -> nombre));

    if ($respuesta) {
        $this -> id = $respuesta;
        $this -> exists = true;
        return true;
    } else {
        return false;
    }
    } catch (PDOException $e) {
        die("Error al insertar la categoría:" . $e->getMessage());
    }
}
    
//* Definir funcion para actulizar
private function actualziar_categoria() {
    try{
        $db = new Database(driver, db, host, user, pass);
    return $db -> update(table, "nombrecat","?", array($this -> nombre));
if ($respuesta) {
    $this -> id = $respuesta;
    $this -> exists = true;
    return true;
} else {
    return false;
}
} catch (PDOException $e) {
    die("Error al actualizar la categoría:" . $e->getMessage());
}
}

//* Definir funcion para seleccionar la tabla de categorias
static public function seleccionar_categoriaTB() {
    $db = new Database(driver, db, host, user, pass);
    return $db -> select(table);
}
}
?>