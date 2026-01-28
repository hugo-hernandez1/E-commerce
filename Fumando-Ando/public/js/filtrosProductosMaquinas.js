var barraMaster = document.getElementById('menu-master2');
var ClearButton = document.getElementById('ClearButton');
var ButtonCategories = document.getElementById('CategoriesButton');
var ButtonOrder = document.getElementById('OrderButton');
var ClearButton = document.getElementById('ClearButton');
var menuSecundarioCetgoria = document.getElementById('menuSecundarioCategoria');
var menuSecundarioOrdenar= document.getElementById('menuSecundarioOrdenar');





var label1 = document.getElementById('order_by_precio');
var label2 = document.getElementById('order_by_nombre');

var urlParams = new URLSearchParams(window.location.search);
var urlAct=window.location.pathname;

var orderByParam = urlParams.get('order_by');




if (orderByParam === 'name_asc') {
  label2.textContent = 'Name ⬇️';
} else if (orderByParam === 'name_desc') {
  label2.textContent = 'Name';
}else{
  label2.textContent = 'Name ⬆️';
}



label2.addEventListener('click', function() {
    // Si la opción ya estaba seleccionada, deselecciónala
    if (orderByParam === 'name_asc') {
        urlParams.set('order_by', 'name_desc');
    } else if (orderByParam === 'name_desc') {
        urlParams.delete('order_by');
    } else {
        urlParams.set('order_by', 'name_asc');
    }
    window.location.href = window.location.pathname+'?' + urlParams.toString();
});


var imgFiltr = document.getElementById('imgFiltrNoAct');
var imgFiltr2 = document.getElementById('imgFiltrAct');
var square = document.getElementById('menuPrincipal');



barraMaster.parentNode.insertBefore(imgFiltr, barraMaster.nextSibling);
imgFiltr.parentNode.insertBefore(imgFiltr2, imgFiltr.nextSibling);
imgFiltr2.parentNode.insertBefore(square, imgFiltr2.nextSibling);
square.appendChild(menuSecundarioCetgoria);
square.appendChild(menuSecundarioOrdenar);






imgFiltr.addEventListener('click', function() {
    this.style.display = 'none';
    imgFiltr2.style.display = 'block';
    square.style.display = 'block';
});

imgFiltr2.addEventListener('click', function() {
    this.style.display = 'none';
    imgFiltr.style.display = 'block';
    square.style.display = 'none';
});

ButtonCategories.addEventListener('click', function() {

 
  categorias.forEach(function(categoria, index) {
    var urlParams = new URLSearchParams(window.location.search);
    var selectedCategories = urlParams.getAll('cat' + categoria.id);
    var checkbox = document.getElementById('categoria_' + categoria.id);
    if (selectedCategories.includes(categoria.id.toString())) {
      checkbox.checked = true;
    }
  });
  
  menuSecundarioCetgoria.style.display = menuSecundarioCetgoria.style.display === 'none' ? 'block' : 'none';
  menuSecundarioOrdenar.style.display = 'none';

});

ButtonOrder.addEventListener('click', function() {
  menuSecundarioCetgoria.style.display = 'none';
  menuSecundarioOrdenar.style.display = menuSecundarioOrdenar.style.display === 'none' ? 'block' : 'none';
});

menuSecundarioCetgoria.childNodes.forEach(function(checkbox, index) {
    checkbox.addEventListener('change', function() {
        var categorias = [];
        menuSecundarioCetgoria.childNodes.forEach(function(checkbox, i) {
            if (checkbox.checked) {
                categorias.push(checkbox.value);
            }
        });
        var urlParams = new URLSearchParams(window.location.search);
        if (!checkbox.checked) {
          var catId = checkbox.value;
          urlParams.delete('cat' + catId);
        }else{
          var catId = checkbox.value;
          urlParams.set('cat'+catId, catId);
        }
        window.location.href = window.location.pathname+'?' + urlParams.toString();
    });
});

ClearButton.addEventListener('click', function() {
  var urlParams = new URLSearchParams(window.location.search);
  urlParams.delete('max_price');
  urlParams.delete('order_by');
  urlParams.delete('name');
  categorias.forEach(function(categoria, index) {
      urlParams.delete('cat' + categoria.id);
  });
  if(urlParams.toString().length == 0){
    window.location.href = window.location.pathname;
  }else{
    window.location.href = window.location.pathname+'?' + urlParams.toString();
  }
});