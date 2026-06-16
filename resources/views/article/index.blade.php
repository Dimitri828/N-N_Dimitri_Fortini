<x-layout>
    <section class="container-fluid margin-custom">
        <div class="row">
            @foreach ($articles as $article)
                <div class="col-12 col-md-4 my-3">
                    <x-card
                    :$article></x-card>
                </div>
            @endforeach
        </div>
    </section>
</x-layout>
