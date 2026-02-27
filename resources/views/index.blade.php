<!DOCTYPE html>
<html lang="id"> 
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Dengan CSS</title>
    <script src="https://cdn.tailwindcss.com"></script>
   <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=menu" />
</head>
<body class="bg-gray-100 font-sans">
    <header>
    <nav class="flex justify-between items-center p-6 bg-slate-800 text-white fixed w-full top-0 z-50">
        <div class="text-xl font-bold">BrandKita</div>
        <button id="menu-btn" class="md:hidden">
            <span class="material-symbols-outlined">
                menu
            </span>
        </button>
        <ul class="hidden md:flex flex gap-6">
            <li><a href="#home"class="hover:text-blue-400">Home</a></li>
            <li><a href="#about"class="hover:text-blue-400">About us</a></li>
            <li><a href="#portofolio"class="hover:text-blue-400">Portofolio</a></li>
            <li><a href="#kontak"class="hover:text-blue-400">Kontak</a></li>
            <li><a href="{{ route('login') }}"class="bg-blue-600 hover:bg-blue-700 active:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">Login</a></li>
        </ul>
        <div id="menu" class="hidden md:hidden bg-slate-800 px-6 pb-4">
             <ul class="flex flex-col gap-4 text-center">
            <li><a href="#home"class="hover:text-blue-400">Home</a></li>
            <li><a href="#about"class="hover:text-blue-400">About us</a></li>
            <li><a href="#portofolio"class="hover:text-blue-400">Portofolio</a></li>
            <li><a href="#kontak"class="hover:text-blue-400">Kontak</a></li>
            <li><a href="{{ route('login') }}"class="bg-blue-600 hover:bg-blue-700 active:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold transition">Login</a></li>
        </ul>
        </div>
    </nav>
   <header id="home"

        class="relative min-h-[80vh] flex flex-col justify-center items-center text-center px-6 bg-[url('{{asset('assets/austin-distel-rxpThOwuVgE-unsplash.jpg')}}')] bg-cover bg-center">


        <div class="absolute inset-0 bg-black/70"></div>


        <div class="relative z-10">

            <h1 class="text-3xl sm:text-4xl md:text-6xl font-extrabold text-white mb-4">

                {{$hero['title']}}
            </h1>

            <p class="max-w-xl text-white mb-6 mx-auto">

                {{$hero['subtitle']}}

            </p>

            <a href="#portfolio"

                class="bg-blue-600 hover:bg-blue-500 active:bg-blue-700 focus:ring-4 focus:ring-blue-300 text-white px-8 py-3 rounded-lg font-semibold transition">

                Lihat Portfolio

            </a>


            <div class="mt-8 flex flex-wrap justify-center gap-6 text-sm text-white">

                <div>

                    <span class="font-bold text-white">50+</span> Project Selesai

                </div>

                <div>

                    <span class="font-bold text-white">5+</span> Tahun Pengalaman

                </div>

                <div>

                    <span class="font-bold text-white">100%</span> Klien Puas

                </div>

            </div>

        </div>

    </header>

   <section id="about" class="px-6 py-16 bg-white">

        <div class="max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-10 items-start">


            <!-- KONTEN UTAMA -->

            <div>

                <h2 class="text-3xl font-bold mb-4">About Us</h2>

                @foreach ($about['intro'] as $item)
                    <p class="text-gray-700 mb-4">
                    {{$item}}
                    </p>
                @endforeach


            </div>


            <!-- KONTEN PENDUKUNG -->

            <div class="space-y-6">


                <!-- VISI -->

                <div class="bg-gray-100 p-8 rounded-xl shadow">

                    <h3 class="text-xl font-semibold mb-2">Visi Kami</h3>

                    @foreach ($about['visi'] as $item)
                    <p class="text-gray-600 mb-3">
                    {{$item}}
                    </p>
                    @endforeach

                </div>


                <!-- VALUE -->

                <div class="bg-gray-100 p-8 rounded-xl shadow">

                    <h3 class="text-xl font-semibold mb-4">Nilai yang Kami Pegang</h3>

                    <ul class="space-y-2 text-gray-700">
                       @foreach ($about['values'] as $Item)
                           <li>✔️ {{$item}}</li>
                       @endforeach
                       
                    </ul>

                </div>


            </div>


        </div>

    </section>


   <section class="px-6 py-16 bg-gray-100">

        <h2 class="text-3xl font-bold text-center mb-10">Layanan Kami</h2>


        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">


            <!-- Web Development -->

           @foreach ($services as $item)

                <div class="bg-white p-8 rounded-xl shadow transition hover:shadow-xl hover:-translate-y-1">

                    <div class="w-12 h-12 mb-4 flex items-center justify-center rounded-lg bg-{{$item['color']}}-100 text-{{$item['color']}}-600">

                        {!!$item['icon']!!}

                    </div>

                    <h3 class="text-xl font-semibold mb-2">

                        {{$item['title']}}

                    </h3>

                    <p class="text-gray-600">

                        {{$item['subtitle']}}

                    </p>

                </div>

            @endforeach


        </div>

    </section>

    <!-- ================= PORTFOLIO ================= -->

    <section id="portfolio" class="px-6 py-16 bg-gray-100">

        <h2 class="text-3xl font-bold text-center mb-10">

            Portfolio Kami

        </h2>


        <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">


            @foreach ($portofolios as $item)

                <a href="{{route('project_show', $item['slug'])}}" class="bg-white rounded-xl shadow overflow-hidden transition hover:shadow-xl hover:-translate-y-1 block">


                    <!-- Thumbnail -->

                    <img src="{{ asset($item['thumbnail']) }}"

                        alt="{{ $item['title'] }}"

                        class="w-full h-48 object-cover">


                    <!-- Content -->

                    <div class="p-6">

                        <h3 class="text-xl font-semibold mb-2">

                            {{ $item['title'] }}

                        </h3>


                        <p class="text-gray-600 mb-3">

                            {{ $item['short_description'] }}

                        </p>


                        <p class="text-sm text-gray-500">

                            Tech:

                            {{ implode(', ', $item['tech_stack']) }}

                        </p>

                    </div>


                </a>

            @endforeach


        </div>

    </section>

     <section class="px-6 py-16 bg-gray-100">

        <h2 id="kontak" class="text-3xl font-bold text-center mb-10">Kontak Kami</h2>
        <form action="" name="nameForm" onsubmit="return validateform()" method="post" class="max-w-xl mx-auto vg-gray-100 p-8 rounded-xl shadow space-y-4">
        <input type="text" name="name" id="name" placeholder="Nama" class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        <input type="email" name="email" id="email" placeholder="Email" class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        <textarea name="pesan" id="pesan" placeholder="Pesan" rows="4" class="w-full px-4 py-3 rounded-lg border focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></textarea>
        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 active:bg-blue-700 text-white py-3 rounded-lg font-semibold transition">Kirim Pesan</button>
        </form>


       
     </section>

    <footer class="bg-slate-800 text-white text-center p-6">
        <p>&copy; 2025 BrandKita. Semua Hak Dilindungi</p>
    </footer>

    <script>
        function validateform() {
            let nama = document.forms["nameForm"]["name"].value;
            let email = document.forms["nameForm"]["email"].value;
            let pesan = document.forms["nameForm"]["pesan"].value;
            if (nama == "") {
            alert("Kolom nama harus diisi");
            return false;
            }
            if (email == "") {
            alert("Kolom email harus diisi");
            return false;
            }
            if (pesan == "") {
            alert("Kolom pesan harus diisi");
            return false;
            }
        }
    </script>
    <script>
       document.forms["nameForm"].addEventListener("submit", function(e) {
              if (validateform() === false) {
                e.preventDefault();
                return;
              }

              e.preventDefault();

              const name = document.forms["nameForm"]["name"].value;
              const email = document.forms["nameForm"]["email"].value;
              const message = document.forms["nameForm"].querySelector("textarea").value;

              const data = {
                name: name,
                email: email,
                message: message
              };

              let listData = JSON.parse(localStorage.getItem("pesan")) || [];
              listData.push(data);
              localStorage.setItem("pesan", JSON.stringify(listData));

              document.forms["nameForm"].reset();
                   });
    </script>
    <script>
        const btn = document.getElementById('menu-btn');
        const menu = document.getElementById('menu');
        
        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
