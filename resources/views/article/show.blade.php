<x-layout>
    <section class="container">
        <div class="row">
            <div class="col-12 margin-custom">
                <h2 class="text-center my-3">Scheda Articolo:{{$article->name}}</h2>
            </div>
            <div class="col-12 col-md-6">
                <img src="{{Storage::url("$article->img")}}" alt="{{$article->name}}" class="img-fluid">
            </div>
            <div class="col-12 col-md-6 d-flex align-items-center flex-column justify-content-center">
                <p>{{$article->description}}</p>
                <p class="lead">{{$article->price}}€</p>
                <a href="{{route("article.edit",$article)}}" class="btn btn-custom my-3">Modifica Articolo</a>
                <form action="{{route("article.delete",$article)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method("DELETE")
                    <button class="btn btn-custom" type="submit" >Cancella Articolo</button>
                </form>
                
                <button class="btn btn-custom my-3">Compra subito</button>
            </div>
        </div>
    </section>
</x-layout>