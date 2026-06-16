<x-layout>
    <section class="container">
        <div class="row mt-5 justify-content-center">
            @if (session('message'))
                <div class="alert alert-success margin-custom">
                    {{ session('message') }}
                </div>
            @endif
            <div class="col-12 col-md-6 margin-custom form mb-5 ">
                <h2 class="text-center ">Crea Nuovo Articolo</h2>
                <form action="{{ route('article.update',$article) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="articleName" class="form-label">Nome Articolo</label>
                        <input value="{{ $article->name }}" name="name" type="text" class="form-control"
                            id="articleName">
                    </div>
                    <div class="mb-3">
                        <label for="articleDescription" class="form-label">Descrizione</label>
                        <textarea name="description" id="articleDescription" rows="10" cols="50" class="form-control">{{ $article->description }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="articlePrice" class="form-label">Prezzo Articolo €</label>
                        <input value="{{ $article->price }}" name="price" type="text" class="form-control"
                            id="articlePrice">
                    </div>
                    <p>Categoria Articolo</p>
                    <div class="mb-3 d-flex flex-wrap gap-3">
                        
                         @foreach ($tags as $tag )
                        <div class="form-check">
                            <input name="tags[]" class="form-check-input" type="checkbox" value="{{$tag->id}}" id="checkDefault"
                             @if ($article->tags->contains($tag))
                                checked
                            @endif>
                            <label class="form-check-label" for="checkDefault">
                                {{$tag->name}}
                            </label>
                        </div>
                            
                        @endforeach
                        
                    </div>
                    <div class="mb-3">
                        <label for="articleImg" class="form-label">Immagine Articolo</label>
                        <input name="img" type="file" class="form-control" id="articleImg">
                    </div>
                    <button type="submit" class="btn btn-custom">Crea</button>
                </form>
            </div>
        </div>
    </section>
</x-layout>
