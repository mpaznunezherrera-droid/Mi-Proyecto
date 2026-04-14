$("#formcat").on("submit", function(event){
  event.preventDefault();

  let nombrecat = $("#nombrecat").val()

  if (nombrecat.trim().length ==0) {
    alert("Ingresar nombre de la Categoria - María Paz Núñez")
    $("#nombrecat").focus();
  }
});

$("#formproduct").on("submit", function(event){
  event.preventDefault();

  let nombreproduct = $("#nombreproduct").val()
  let catproduct = $("#catproduct").val()
  let imgproduct = $("#imgproduct").val()
  let precioproduct = $("#precioproduct").val()
  let descripcion = $("#descripcion").val()

  if (nombreproduct.trim().length ==0) {
    alert("Ingresar nombre del Producto - María Paz Núñez")
    $("#nombrecat").focus();
  }

  if (catproduct.trim().length ==0) {
    alert("Ingresar Categoria del Producto - María Paz Núñez")
    $("#catproduct").focus();
  }

  if (imgproduct.trim().length ==0) {
    alert("Seleccionar imagen del Producto - María Paz Núñez")
    $("#imgproduct").focus();
  }

  if (precioproduct.trim().length ==0) {
    alert("Ingresar Precio del Producto - María Paz Núñez")
    $("#preciocat").focus();
  }

  if (descripcion.trim().length ==0) {
    alert("Ingresar Descripción del Producto - María Paz Núñez")
    $("#descripcion").focus();
  }
});