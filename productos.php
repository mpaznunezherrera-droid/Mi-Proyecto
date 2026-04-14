<?php /* @María Paz Núñez */

define("driver", "mysql");
define("db", "miproyecto");
define("host", "localhost");
define("user", "root");
define("pass", "");
define("table", "productos");

//! Definir clase
class Productos {

    protected $id;
    public $nombre;
    public $descripcion;
    public $precio;
    public $categoria;
    public $imagen;
    private $exists = false;

//! Definir constructor para la creación de objetos  
function __construct($id = null) {
    $db = new Database(driver, db, host, user, pass);
    $respuesta = $db -> select(table, null, null, "id=?", array($id));


    if(isset($respuesta[0]['id'])) {
        $this -> id = $respuesta[0]['id'];
        $this -> nombre = $respuesta[0]['nombreproduct'];
        $this -> descripcion = $respuesta[0]['descripcion'];
        $this -> precio = $respuesta[0]['precioproduct'];
        $this -> categoria = $respuesta[0]['catproduct'];
        $this -> imagen = $respuesta[0]['imgproduct'];
        $this -> exists = true;
    }
    else return false;
}
    
//* Definir funcion para guardar o actualizar
public function guardar() {
    if ($this -> exists) return $this -> actualizar_producto();
    else return $this -> insertar_producto();
}

//* Definir funcion para borrar
public function eliminar() {
    $db = new Database(driver, db, host, user, pass);
    return $db -> delete(table, "id = " . $this -> id);
}
//* Definir funcion para insertar
private function insertar_producto() {
    try{
        $db = new Database(driver, db, host, user, pass);
    $respuesta = $db -> insert(table,
    "nombreproduct, descripcion, precioproduct, catproduct, imgproduct","?, ?, ?, ?, ?",
    array($this -> nombre, $this -> descripcion, $this -> precio, $this -> categoria, $this -> imagen));
    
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
private function actualizar_producto() {
    try{
        $db = new Database(driver, db, host, user, pass);
        return $db -> update(table,
        "nombreproduct, descripcion, precioproduct, catproduct, imgproduct","?","?","?","?","?",
        array($this -> nombre, $this -> descripcion, $this -> precio, $this -> categoria, $this -> imagen));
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
  
//* Definir funcion para seleccionar la tabla de productos
static public function seleccionar_productosTB() {
    $db = new Database(driver, db, host, user, pass);
    $join = 'categorias ON categorias.id = productos.catproduct';
    $columns = array(
        "productos.id",
        "productos.nombreproduct",
        "productos.descripcion",    //revisar
        "productos.precioproduct",
        "productos.imgproduct",
        "categorias.nombrecat"
    );
    return $db->select(table, $columns, $join);
}
}
?>