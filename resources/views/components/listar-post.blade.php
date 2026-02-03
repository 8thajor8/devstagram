<section class="container mx-auto mt-10">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
    @forelse ( $posts as $post )

            <div class="">
                <a href="{{ route('posts.show', ['post' => $post, 'user' => $post->user ])}}">
                    <img src="{{ asset('uploads') . '/' . $post->imagen }}" alt="Imagen del post {{ $post->titulo}}">
                </a>
            </div>
    @empty
        <p>No hay posts.</p>
    @endforelse
        </div>
</section>