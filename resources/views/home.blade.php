
<x-layout>
    <x-slot:title>
        Home Page
    </x-slot:title>
    <div class="max-w-2xl mx-auto">
        <div class="card bg-base-100 shadow mt-8">
            <div class="card-body">
                <div>
                    <h1 class="text-3xl font-bold">Welcome to BemTeVi!</h1>
                    <p class="mt-4 text-base-content/60">This is your brand new Laravel application. Time to make it
                        sing (or chirp)!</p>
                </div>
            </div>
        </div>
        @foreach ($assovios as $assovio)
            <div class="card bg-base-100 shadow mt-8">
                <div class="card-body">
                    <div>
                        <h1 class="text-3xl font-bold">{{ $assovio["title"] }}</h1>
                        <p class="mt-4 text-base-content/60">{{ $assovio["content"] }}</p>
                        <br><i>By: {{ $assovio["author"] }}</i>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-layout>