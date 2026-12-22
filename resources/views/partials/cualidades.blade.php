<section aria-labelledby="t-cualidades">
    <h2 id="t-cualidades">Mis cualidades</h2>
    <div class="decisiones">
        @foreach ($p['cualidades'] as $cualidad => [$icono, $texto])
            <article class="caja"><x-icono :nombre="$icono" :tam="28" /><h3>{{ $cualidad }}</h3><p class="tenue">{{ $texto }}</p></article>
        @endforeach
    </div>
</section>
