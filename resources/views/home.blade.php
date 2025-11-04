<x-app-layout title="Home Page">
    @section('hero')
        <div class="w-full pt-48 pb-8 text-center">
            <h1 class="text-2xl font-bold text-center text-gray-700 md:text-3xl lg:text-5xl">
                Selamat datang di <span class="text-blue-500">Gabara</span> <span class="text-gray-900"> Education</span>
            </h1>
            <p class="mt-1 text-lg text-gray-500">Komunitas belajar terbaik di Banjarnegara</p>
            <a class="inline-block px-3 py-2 mt-5 text-lg text-white bg-gray-800 rounded"
                href="{{ route('posts.index') }}">Mulai Belajar</a>
        </div>
    @endsection

    <div class="w-full mb-0">
        <div class="mb-0">
            <h2 class="mt-0 mb-5 text-3xl font-bold text-yellow-500">Featured Posts</h2>
            <div class="w-full">
<<<<<<< HEAD
                <div class="grid w-full grid-cols-3 gap-16">
                    @if (isset($featuredPosts) && $featuredPosts->isNotEmpty())
                        @foreach ($featuredPosts as $post)
                            <x-posts.post-card :post="$post" class="col-span-3 p-4 md:col-span-1"/>
=======
                <div class="grid grid-cols-3 gap-16 w-full">
                    @if (isset($featuredPosts) && $featuredPosts->isNotEmpty())
                        @foreach ($featuredPosts as $post)
                            <x-posts.post-card :post="$post" class="p-4 md:col-span-1 col-span-3"/>
>>>>>>> 35240e7fed54e861615c34b3f82491655a2da8a4
                        @endforeach
                    @else
                        <p class="text-gray-500">No featured posts available at the moment.</p>
                    @endif
                </div>
            </div>
            <a class="block mt-10 text-lg font-semibold text-center text-yellow-500"
                href="http://127.0.0.1:8000/matapelajaran">More
                Posts</a>
        </div>
        <hr>

        <h2 class="mt-16 mb-5 text-3xl font-bold text-yellow-500">Latest Posts</h2>
        <div class="w-full mb-5">
            <div class="grid w-full grid-cols-3 gap-10">
                @if (isset($latestPosts) && $latestPosts->isNotEmpty())
                    @foreach ($latestPosts as $post)
<<<<<<< HEAD
                        <x-posts.post-card :post="$post" class="col-span-3 p-4 md:col-span-1"/>
=======
                        <x-posts.post-card :post="$post" class="p-4 md:col-span-1 col-span-3"/>
>>>>>>> 35240e7fed54e861615c34b3f82491655a2da8a4
                    @endforeach
                @else
                    <p class="text-gray-500">No featured posts available at the moment.</p>
                @endif
            </div>
        </div>
<<<<<<< HEAD
        <a class="block mt-10 text-lg font-semibold text-center text-yellow-500" href="http://127.0.0.1:8000/matapelajaran">More
=======
        <a class="mt-10 block text-center text-lg text-yellow-500 font-semibold" href="http://127.0.0.1:8000/matapelajaran">More
>>>>>>> 35240e7fed54e861615c34b3f82491655a2da8a4
            Posts</a>
    </div>
</x-app-layout>


