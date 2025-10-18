<div>
    <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
    </head>
    <body>
        <div class='container'>
            <div class="card">
                <div class='card-body'>
                    <h5 class= 'card-title'>Lista de Cartas</h5>
                    <a href='' class='btn btn-primary'> Adicionar Nova Carta</a>
                </div>
            </div>
        </div>  

        @if(isset(&cards) && count($cards) >0)
        @foreach($cards as $cards)
        <div class='card'>
            <div class='card-body'>
                <h5 class="card-title"> {{ $card->name}}</h5>
                <a href='' class='btn btn-primary'> Visualizar</a>
                <a href='' class='btn btn-warning'> Excluir</a>
                <a href='' class='btn btn-danger'> Editar</a>
                
            

    </body>
    </html>
</div>
