<html>
 <head>
  <title>
   Payment Page
  </title>
  <link crossorigin="anonymous" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css?family=Roboto:400,500,700" rel="stylesheet"/>
  <style>
   body {
            font-family: 'Roboto', sans-serif;
        }
        .header {
            background-color: #0033a0;
            color: white;
            padding: 10px 0;
        }
        .step-indicator {
            display: flex;
            justify-content: space-around;
            padding: 10px 0;
            font-size: 0.8rem;
        }
        .step-indicator div {
            text-align: center;
        }
        .step-indicator .active {
            font-weight: bold;
        }
        .content {
            padding: 20px;
            background-color: #f4f4f4;
        }
        .operation-details {
            background-color: white;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
        }
        .payment-form {
            background-color: white;
            padding: 15px;
            border-radius: 4px;
        }
        .payment-form input {
            margin-bottom: 10px;
        }
        .footer-logos {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
        }
        .footer-logos img {
            max-height: 30px;
        }
        .btn-primary {
            background-color: #ffcc00;
            border-color: #ffcc00;
            color: black;
        }
        .btn-primary:hover {
            background-color: #e6b800;
            border-color: #e6b800;
        }
        .form-control-error {
            background-color: #ffe6e6; /* Color de fondo rojo claro */
            color: red; /* Color de texto rojo */
            border-color: red; /* Color del borde rojo */
        }
  </style>
 </head>
 <body>
  <div class="container">
   <div class="header text-center">
    <h1>
     BBVA
    </h1>
   </div>
   <div class="step-indicator">
    <div class="active">
     1 Seleccione método de pago
    </div>
    <div>
     2 Comprobación autenticación
    </div>
    <div>
     3 Solicitud Autorización
    </div>
    <div>
     4 Resultado Transacción
    </div>
   </div>
   <div class="content">
    <div class="operation-details">
     <h5>
      Data of the operation
     </h5>
     <p>
      Importe:
      <strong>
       @php
            echo $precio.' €';
        @endphp
      </strong>
     </p>
     <p>
      Comercio:
      <strong>
       FUMANDO ANDO (ESPAÑA)
      </strong>
     </p>
     <p>
      Terminal:
      <strong>
       P-2
      </strong>
     </p>
     <p>
      Fecha:
      <strong>
       @php
            echo date('d/m/Y');
        @endphp
      </strong>
     </p>
     <p>
        Descripción:
        <strong>
            @php
            if ($producto == null)
                echo "Pedido de productos de Fumando Ando";
            else
                echo $producto->description;
            @endphp
     </p>
    </div>
    <div class="payment-form">
     <h5>
      Pagar con Tarjeta
     </h5>
     
     <div class="row">
        <form action="/Pasarela" method="POST">
            @if ($errors->has('numeroTarjeta'))
                <div class="alert alert-danger">{{ $errors->first('numeroTarjeta') }}</div>
            @endif
            <input class="form-control {{ $errors->has('numeroTarjeta') ? 'form-control-error' : '' }}"  placeholder="Nº Tarjeta" type="text" name="numeroTarjeta" id="numeroTarjeta"/>
            <div id="nombreEmpresa"></div>
            @if ($errors->has('fecha_cadicidad'))
                <div class="alert alert-danger">{{ $errors->first('fecha_cadicidad') }}</div>
            @endif
            <input class="form-control {{ $errors->has('fecha_cadicidad') ? 'form-control-error' : '' }}"  placeholder="Caducidad: mm / aa" type="text" name="fecha_cadicidad" id="fecha_cadicidad"/>
            @if ($errors->has('codSeg'))
                <div class="alert alert-danger">{{ $errors->first('codSeg') }}</div>
            @endif
            <input class="form-control {{ $errors->has('codSeg') ? 'form-control-error' : '' }}"  placeholder="Cód. Seguridad:" type="text" name="codSeg"/>
            <div class="col">
                @csrf
                <input class="btn btn-primary" type="submit" name="Pagar" value="Pagar">
            </div>
        </form>
        <form action="/Pasarela" method="POST">
        <div class="col">
            <a class="btn btn-secondary" href="{{$urlOrigen}}">Cancelar</a>
        </div>
        </form>
    </div>

    </div>
   </div>
   <div class="footer-logos">
    <img alt="Servired logo placeholder" height="30" src="https://oaidalleapiprodscus.blob.core.windows.net/private/org-sSsOulEoQY3dXtF2RiaK66Ja/user-XZ7Av8ZH1bvGvI0GdH7WwbAs/img-JKYMHBgQqHoPeFA0IYqKh6j8.png?st=2024-04-06T17%3A39%3A16Z&amp;se=2024-04-06T19%3A39%3A16Z&amp;sp=r&amp;sv=2021-08-06&amp;sr=b&amp;rscd=inline&amp;rsct=image/png&amp;skoid=6aaadede-4fb3-4698-a8f6-684d7786b067&amp;sktid=a48cca56-e6da-484e-a814-9c849652bcb3&amp;skt=2024-04-05T23%3A40%3A28Z&amp;ske=2024-04-06T23%3A40%3A28Z&amp;sks=b&amp;skv=2021-08-06&amp;sig=JNKWyEdl9O/Jyqs5X8yZujKWw8/qZNS6lp5qiyqSZys%3D" width="100"/>
    <img alt="Visa logo placeholder" height="30" src="https://es.m.wikipedia.org/wiki/Archivo:Old_Visa_Logo.svg" width="100"/>
    <img alt="Mastercard logo placeholder" height="30" src="https://oaidalleapiprodscus.blob.core.windows.net/private/org-sSsOulEoQY3dXtF2RiaK66Ja/user-XZ7Av8ZH1bvGvI0GdH7WwbAs/img-wRJi6qo73x8csrp14iy18Pch.png?st=2024-04-06T17%3A39%3A14Z&amp;se=2024-04-06T19%3A39%3A14Z&amp;sp=r&amp;sv=2021-08-06&amp;sr=b&amp;rscd=inline&amp;rsct=image/png&amp;skoid=6aaadede-4fb3-4698-a8f6-684d7786b067&amp;sktid=a48cca56-e6da-484e-a814-9c849652bcb3&amp;skt=2024-04-06T00%3A21%3A48Z&amp;ske=2024-04-07T00%3A21%3A48Z&amp;sks=b&amp;skv=2021-08-06&amp;sig=99uWdvxlUFTCNRroOmbuwZ36xk4yK12EUQIaFMToLrg%3D" width="100"/>
    <img alt="ProtectBuy logo placeholder" height="30" src="https://oaidalleapiprodscus.blob.core.windows.net/private/org-sSsOulEoQY3dXtF2RiaK66Ja/user-XZ7Av8ZH1bvGvI0GdH7WwbAs/img-JTBZT0foof1OvdMNBHiW6f9X.png?st=2024-04-06T17%3A39%3A18Z&amp;se=2024-04-06T19%3A39%3A18Z&amp;sp=r&amp;sv=2021-08-06&amp;sr=b&amp;rscd=inline&amp;rsct=image/png&amp;skoid=6aaadede-4fb3-4698-a8f6-684d7786b067&amp;sktid=a48cca56-e6da-484e-a814-9c849652bcb3&amp;skt=2024-04-05T23%3A41%3A19Z&amp;ske=2024-04-06T23%3A41%3A19Z&amp;sks=b&amp;skv=2021-08-06&amp;sig=1Q5x8SejLb64ld5YI/bNfLzN2f3Il9CROJ%2Bz8eptrC8%3D" width="100"/>
   </div>
  </div>
 </body>


 <script>
    // Base de datos local de BINs
    var binDatabase = {
        '4': 'Visa',
        '51': 'Mastercard',
        '52': 'Mastercard',
        '53': 'Mastercard',
        '54': 'Mastercard',
        '55': 'Mastercard',
        '34': 'American Express',
        '37': 'American Express',
    };

    document.getElementById('numeroTarjeta').addEventListener('input', function() {
        var numeroTarjeta = this.value;
        var primerosDigitos = numeroTarjeta.substring(0, 2);
        if(primerosDigitos[0]==='4'){
            primerosDigitos = '4';
        }
        var nombreEmpresa = binDatabase[primerosDigitos];
        document.getElementById('nombreEmpresa').innerText = nombreEmpresa ? 'Empresa: ' + nombreEmpresa : '';
    });
    
</script>

</html>
