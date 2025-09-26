<!doctype html>
<html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />

        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <div class="justify-content-center align-items-center d-flex vh-100">
                <div class="col-4 col-lg-2 col-md-4 col-sm-8">                
                    <div class="card text-center shadow" >
                    <div class="card-header fw-bold" >Bienvenido</div>
                    <div class="card-body">
                        <img class="card-img-top rounded-circle mx-auto d-block" witdh="100px" height="170px" 
                        src="{{ asset('img/perfil.webp') }}" alt="Title"/>
                        <h4 class="card-title">Autor</h4>
                        <form action="/editar" method="POST">
                            @csrf
                            @if ($oper ?? false )
                                <input type="text" name="name" id="name" value="{{ $nombre?? ''}}">
                            @else
                                <p class="card-text">{{ $nombre?? 'Pendiente...'}}</p>
                            @endif
                            <a class="btn btn-danger" href="/">Regresar</a>
                            <button type="submit" class="btn btn-primary">Editar</a>
                        </form>
                    </div>
                </div>
            </div>

            </div>
        </main>
        <footer>
            <!-- place footer here -->
        </footer>   
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
