<x-layout>
    <section class="container">
        <div class="row mt-5 justify-content-center">
            @if (session('message'))
                <div class="alert alert-success margin-custom">
                    {{ session('message') }}
                </div>
            @endif
            <div class="col-12 col-md-6 margin-custom form mb-5 ">
                <h2 class="text-center ">Crea Nuovo Tag</h2>
                <form action="{{ route('tag.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="tagName" class="form-label">Nome Tag</label>
                        <input name="name" type="text" class="form-control" id="tagName">
                    </div>
                    <button type="submit" class="btn btn-custom">Crea</button>
                </form>
            </div>
        </div>
    </section>
</x-layout>
