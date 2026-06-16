<div class="card" style="width: 18rem;">
  <img src="{{Storage::url($article->img)}}" class="card-img-top" alt="{{$article->name}}">
  <div class="card-body">
    <h5 class="card-title">{{$article->name}}</h5>
    <p class="card-text">{{$article->description}}</p>
    <p class="lead">{{$article->price}} €</p>
    <div class="mb-2">
      @if ($article->tags->isNotEmpty())
        @foreach ($article->tags as $tag )
        <span class="badge text-bg-secondary">#{{$tag->name}}</span>
          
        @endforeach
      @endif
      
    </div>
    <a href="{{route("article.show",$article)}}" class="btn btn-custom">Visualizza</a>
  </div>
</div>