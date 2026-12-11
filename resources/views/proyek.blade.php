@extends('layouts.app')

@section('judul', 'Proyek')

@section('isi')
    <section class="bento relative bg-white p-8 sm:p-12">
        <span class="absolute -top-4 right-6 rotate-3 rounded-full border-2 border-black bg-sun px-4 py-1 font-extrabold shadow-[3px_3px_0_#000]">
            Coming soon
        </span>

        <h1 class="text-4xl font-extrabold leading-none sm:text-6xl">Personal projects</h1>

        <p class="mt-5 max-w-xl text-lg">
            Saat ini saya sedang mengembangkan pengetahuan dan kemampuan di bidang teknologi
            informasi serta bisnis digital. Ke depannya, saya berencana membangun berbagai
            proyek pribadi sebagai bentuk penerapan keterampilan dan pengalaman yang telah
            diperoleh.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
            <a href="/jurnal" class="btn btn-lime">Lihat jurnal trading</a>
            <a href="/galeri" class="btn">Lihat galeri</a>
        </div>
    </section>
@endsection