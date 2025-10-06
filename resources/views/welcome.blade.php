<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="style.css">
    <!-- Tambahkan font modern -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>WEB SMKN 4 TASIKMALAYA</title>
    <style>
      body { font-family: 'Inter', sans-serif; }
      /* Glass effect for cards */
      .glass {
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(8px);
        box-shadow: 0 8px 32px 0 rgba(31,38,135,0.18);
      }
      /* Gradient border for hero */
      .gradient-border {
        border: 2px solid transparent;
        border-image: linear-gradient(90deg,#3b82f6,#06b6d4,#22d3ee) 1;
      }
    </style>
  </head>
  <body class="bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">
    <!-- header-->
    <header class="bg-gradient-to-r from-blue-900 via-blue-800 to-blue-700 sticky top-0 z-10 shadow-lg">
  <nav class="text-white w-11/12 md:container mx-auto py-4 flex justify-between items-center">
    <!-- Logo + Text sejajar -->
    <div class="flex items-center gap-3">
      <img src="/image/smkn.jpg" class="h-12" alt="SMKN 4 Logo" />
      <a href="" class="text-3xl font-bold">SMKN 4 TASIKMALAYA</a>
    </div>
        <ul class="menu hidden md:flex md:bg-transparent md:relative md:top-0 md:divide-y-0 md:w-auto">
          <li class="px-7 py-1 hover:text-blue-300 transition-colors duration-200 scroll-smooth"><a href="#services">Profil</a></li>
          <li class="px-7 py-1 hover:text-blue-300 transition-colors duration-200 scroll-smooth"><a href="/eskul">Esktrakulikuler</a></li>
          <li class="px-7 py-1 hover:text-blue-300 transition-colors duration-200 scroll-smooth"><a href="/galery">Galery</a></li>
          <li class="px-7 py-1 hover:text-blue-300 transition-colors duration-200 scroll-smooth" ><a href="#about">Tentang</a></li>
          <li class="px-7 py-1 hover:text-blue-300 md:hover:text-white scroll-smooth">
            <a href="#" class="md:border-2 md:border-blue-400 md:py-2 md:px-5 md:rounded-xl md:hover:bg-blue-400 md:hover:text-white transition-all duration-200">Home</a>
          </li>
        </ul>
        <button class="hamburger-menu text-2xl md:hidden">
          <i class="fa-solid fa-bars"></i>
          <i class="fa-solid fa-xmark hidden"></i>
        </button>
      </nav>
    </header>
    

    <!-- hero -->
    <section class="bg-[url('/image/logosmk.jpg')] bg-cover bg-center relative">
      <div class="absolute inset-0 bg-gradient-to-br from-blue-900/60 via-blue-700/40 to-blue-500/30"></div>
      <div class="container mx-auto text-center text-white h-screen flex items-center relative z-10">
        <div class="mx-auto w-3/4 md:w-2/4 glass rounded-2xl p-8 shadow-xl animate-fade-in">
          <h3 class="text-5xl font-extrabold text-center mb-5 drop-shadow-lg tracking-tight">SMKN 4 TASIKMALAYA</h3>
          <h3 class="text-3xl font-bold text-center mb-5 text-blue-200">"BISA HEBAT"</h3>
          <p class="text-blue-100 mb-5 text-lg">CAKAP BERIMTAK <span class="italic text-blue-300">(cerdas, aktif, kompetitif, adaptif dan produktif berlandaskan iman dan takwa)</span></p>
          <a href="berita.html" class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white py-2 px-7 rounded-xl shadow-lg md:hover:bg-blue-400 md:hover:text-white transition-all duration-200 font-semibold">News</a>
        </div>
      </div>
    </section>

    <!--data smk-->
    <section id="Statistik" class="py-20 bg-white">
      <h3 class="text-5xl font-extrabold text-center mb-5 text-blue-700">Statistik Data</h3>
      <p class="text-gray-500 mb-5 text-center text-lg">Data Statistik SMKN 4 Tasikmalaya</p>
      <div class="grid grid-cols-2 md:grid-cols-4 w-11/12 md:container mx-auto gap-8">
        <!-- portofolio 1-->
        <div class="glass shadow-xl flex flex-col items-center justify-center text-center p-8 rounded-2xl transition duration-300 transform hover:scale-105 hover:bg-blue-500 hover:text-white animate-fade-in-up">
          <h4 class="font-extrabold text-5xl mb-2 text-blue-600 group-hover:text-white transition-colors">1560</h4>
          <div class="py-3 px-5">
            <h4 class="font-bold text-lg">Peserta Didik</h4>
          </div>
        </div>

    <!-- portofolio 2-->
    <div class="glass shadow-xl flex flex-col items-center justify-center text-center p-8 rounded-2xl transition duration-300 transform hover:scale-105 hover:bg-blue-500 hover:text-white animate-fade-in-up">
      <h4 class="font-extrabold text-5xl mb-2 text-blue-600 group-hover:text-white transition-colors">100</h4>
      <div class="py-3 px-5">
        <h4 class="font-bold text-lg">Guru</h4>
      </div>
    </div>

    <!-- portofolio 3-->
    <div class="glass shadow-xl flex flex-col items-center justify-center text-center p-8 rounded-2xl transition duration-300 transform hover:scale-105 hover:bg-blue-500 hover:text-white animate-fade-in-up">
      <h4 class="font-extrabold text-5xl mb-2 text-blue-600 group-hover:text-white transition-colors">45</h4>
      <div class="py-3 px-5">
        <h4 class="font-bold text-lg">Rombel</h4>
      </div>
    </div>

    <!-- portofolio 4-->
    <div class="glass shadow-xl flex flex-col items-center justify-center text-center p-8 rounded-2xl transition duration-300 transform hover:scale-105 hover:bg-blue-500 hover:text-white animate-fade-in-up">
      <h4 class="font-extrabold text-5xl mb-2 text-blue-600 group-hover:text-white transition-colors">5</h4>
      <div class="py-3 px-5">
        <h4 class="font-bold text-lg">Jurusan</h4>
      </div>
    </div>

  </div>
</section>

        

    <!-- services -->
    <section id="services" class="bg-gradient-to-br from-blue-100 via-white to-blue-200 py-20">
      <div class="w-11/12 md:container mx-auto">
        <h3 class="text-5xl font-extrabold text-center mb-5 text-blue-700">Profil V4TAS</h3>
        <p class="text-gray-500 text-center mb-5 text-lg">Lorem ipsum dolor sit amet consectetur adipisicing elit. Animi, odit.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
  <!-- service 1-->
  <div class="flex space-x-5 py-8 px-8 glass rounded-xl items-start shadow-lg transition duration-200">
    <img width="100px" class="items-center rounded-lg shadow-md transition-transform duration-300 hover:scale-110" src="/image/smkn.jpg" />
    <div>
      <h4 class="text-2xl font-bold mb-5 text-blue-700">PROFIL SMKN4 TSM</h4>
      <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
      <a href="profil_smkn4.html" class="text-blue-500 hover:underline font-semibold">Klik Disini</a>
    </div>
  </div>

  <!-- service 2-->
  <div class="flex space-x-5 py-8 px-8 glass rounded-xl items-start shadow-lg transition duration-200">
    <img width="100px" class="items-center rounded-lg shadow-md transition-transform duration-300 hover:scale-110" src="https://purbaqueen.github.io/pis/assets/img/logo/pplg.png" />
    <div>
      <h4 class="text-2xl font-bold mb-5 text-blue-700">PPLG</h4>
      <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
      <a href="profil_pplg.html" class="text-blue-500 hover:underline font-semibold">Klik Disini</a>
    </div>
  </div>

  <!-- service 3-->
  <div class="flex space-x-5 py-8 px-8 glass rounded-xl items-start shadow-lg transition duration-200">
    <img width="100px" class="items-center rounded-lg shadow-md transition-transform duration-300 hover:scale-110" src="https://purbaqueen.github.io/pis/assets/img/logo/tkjt.png " />
    <div>
      <h4 class="text-2xl font-bold mb-5 text-blue-700">TJKT</h4>
      <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
      <a href="" class="text-blue-500 hover:underline font-semibold">Klik Disini</a>
    </div>
  </div>
  <!-- service 34-->
   <div class="flex space-x-5 py-8 px-8 glass rounded-xl items-start shadow-lg transition duration-200">
    <img width="100px" class="items-center rounded-lg shadow-md transition-transform duration-300 hover:scale-110" src="https://purbaqueen.github.io/pis/assets/img/logo/tbsm.png" />
    <div>
      <h4 class="text-2xl font-bold mb-5 text-blue-700">TBSM</h4>
      <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
      <a href="" class="text-blue-500 hover:underline font-semibold">Klik Disini</a>
    </div>
  </div>
   <!-- service 5-->
  <div class="flex space-x-5 py-8 px-8 glass rounded-xl items-start shadow-lg transition duration-200">
    <img width="100px" class="items-center rounded-lg shadow-md transition-transform duration-300 hover:scale-110" src="/image/dkv.jpg" />
    <div>
      <h4 class="text-2xl font-bold mb-5 text-blue-700">DKV</h4>
      <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
      <a href="" class="text-blue-500 hover:underline font-semibold">Klik Disini</a>
    </div>
  </div>
  <!-- service 6-->
  <div class="flex space-x-5 py-8 px-8 glass rounded-xl items-start shadow-lg transition duration-200">
    <img width="100px" class="items-center rounded-lg shadow-md transition-transform duration-300 hover:scale-110" src="https://purbaqueen.github.io/pis/assets/img/logo/toi.png" />
    <div>
      <h4 class="text-2xl font-bold mb-5 text-blue-700">TOI</h4>
      <p class="text-gray-500 mb-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. In numquam perspiciatis quis! Atque, explicabo voluptates?</p>
      <a href="" class="text-blue-500 hover:underline font-semibold">Klik Disini</a>
    </div>
  </div>
</div>
      </div>
    </section>

    <Section>
      <div class="container mx-auto text-center text-white h-5x flex items-center">       
          <h3 class="text-5xl font-bold text-center mb-5"></h3>
        </div>
    </Section>
    <!-- services -->
    <section id="services" class="bg-gradient-to-br from-blue-100 via-white to-blue-200 py-20">
      <div class="w-11/12 md:container mx-auto">
        <h3 class="text-5xl font-extrabold text-center mb-5 text-blue-700">Sambutan </h3>
        <div class="grid grid-cols-1  gap-8">
         
          

          <!-- service 3 -->
<div class="flex flex-col md:flex-row space-y-5 md:space-y-0 md:space-x-5 py-8 px-4 md:px-8 glass rounded-xl items-start shadow-lg">
  <img 
    src="/image/kpl sekolah.png" 
    alt="Kepala Sekolah" 
    class="w-full md:w-[350px] h-auto object-cover rounded-md shadow-md"/>
  <div>
    <h4 class="text-2xl font-bold mb-5 text-blue-700">Sambutan Kepala Sekolah</h4>
    <p class="text-gray-700 mb-5 text-lg leading-relaxed">
      Assalamu’alaikum warahmatullahi wabarakatuh.<br>
      Salam sejahtera bagi kita semua.
      <br><br>
      Puji syukur kita panjatkan ke hadirat Allah SWT atas rahmat dan karunia-Nya sehingga kita dapat berkumpul dalam keadaan sehat wal afiat. Pendidikan adalah fondasi penting dalam membangun generasi bangsa yang cerdas, berkarakter, dan berdaya saing. Kami di SMK Negeri 4 Tasikmalaya berkomitmen untuk memberikan pendidikan terbaik bagi siswa-siswi kami.
      <br><br>
      Semoga website ini dapat menjadi sarana informasi, komunikasi, dan inspirasi bagi seluruh warga sekolah dan masyarakat. Terima kasih atas dukungan dan partisipasi semua pihak.
      <br><br>
      Wassalamu’alaikum warahmatullahi wabarakatuh.
    </p>
    <b class="text-blue-600">- Kurniawan, S.Pd, M.Pd.</b>
  </div>
</div>


    <!-- portofolio -->
    <section id="eskul" class="py-20 bg-white">
      <h3 class="text-5xl font-extrabold text-center mb-5 text-blue-700">Esktrakulikuler</h3>
      <p class="text-gray-500 mb-5 text-center text-lg">Berikut adalah esktrakulikuler yang ada di SMKN 4 Tasikmalaya</p>
      <div class="grid grid-cols-2 md:grid-cols-4 w-11/12 md:container mx-auto gap-8">
        <!-- portofolio 1-->
        <div class="glass shadow-xl rounded-xl transition hover:scale-105 duration-200">
          <img src="/image/paskib.jpg" class="w-full h-40 object-cover rounded-t-xl" />
          <div class="py-3 px-5">
            <h4 class="text-center font-bold text-blue-700">Paskibra</h4>
          </div>
        </div>
        <!-- portofolio 2-->
        <div class="glass shadow-xl rounded-xl transition hover:scale-105 duration-200">
          <img src="/image/pramuka.jpg" class="w-full h-40 object-cover rounded-t-xl" />
          <div class="py-3 px-5">
            <h4 class="text-center font-bold text-blue-700">Pramuka</h4>
          </div>
        </div>
        <!-- portofolio 3-->
        <div class="glass shadow-xl rounded-xl transition hover:scale-105 duration-200">
          <img src="/image/pks.jpg" class="w-full h-40 object-cover rounded-t-xl" />
          <div class="py-3 px-5">
            <h4 class="text-center font-bold text-blue-700">PKS</h4>
          </div>
        </div>
        <!-- portofolio 4-->
        <div class="glass shadow-xl rounded-xl transition hover:scale-105 duration-200">
          <img src="/image/pmr.jpg" class="w-full h-40 object-cover rounded-t-xl" />
          <div class="py-3 px-5">
            <h4 class="text-center font-bold text-blue-700">PMR</h4>
          </div>
        </div>
        <a href="eskul.html" class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white py-2 px-5 rounded-xl shadow-lg hover:scale-105 hover:from-blue-700 hover:to-cyan-600 transition-all duration-200 font-semibold col-span-2 md:col-span-4 mt-6 text-center">Selanjutnya</a>
       
          </a>
        </div>
      </div>
    </section>

    <Section>
      <div class="w-full mx-auto text-center bg-gray-100 h-5x flex items-center">       
          <h3 class="text-5xl font-bold text-center mb-5"></h3>
        </div>
    </Section>
    
 <!-- portofolio -->
    <section id="galery" class="py-20 bg-white">
      <h3 class="text-5xl font-extrabold text-center mb-5 text-blue-700">Galery</h3>
      <p class="text-gray-500 mb-5 text-center text-lg">Berikut adalah galery SMKN 4 Tasikmalaya</p>
      <div class="grid grid-cols-2 md:grid-cols-4 w-11/12 md:container mx-auto gap-8">
        <!-- portofolio 1-->
        <div class="glass shadow-xl rounded-xl transition hover:scale-105 duration-200">
          <img src="https://smkn4-web.netlify.app/_nuxt/foto1.ZwWwx45U.jpg" class="w-full h-40 object-cover rounded-t-xl" />
          <div class="py-3 px-5">
            <h4 class="text-center font-bold text-blue-700">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Quasi commodi dignissimos modi, ...</h4>
          </div>
        </div>  
        <!-- portofolio 2-->
        <div class="glass shadow-xl rounded-xl transition hover:scale-105 duration-200">
          <img src="https://smkn4-web.netlify.app/_nuxt/foto2.7NjrADQy.jpg" class="w-full h-40 object-cover rounded-t-xl" />
          <div class="py-3 px-5">
            <h4 class="text-center font-bold text-blue-700">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Molestias nulla quaerat ...</h4>
          </div>
        </div>
        <!-- portofolio 3-->
        <div class="glass shadow-xl rounded-xl transition hover:scale-105 duration-200">
          <img src="https://smkn4-web.netlify.app/_nuxt/foto3.CLRT6ump.jpg" class="w-full h-40 object-cover rounded-t-xl" />
          <div class="py-3 px-5">
            <h4 class="text-center font-bold text-blue-700">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Pariatur dicta, ...</h4>
          </div>
        </div>
        <!-- portofolio 4-->
        <div class="glass shadow-xl rounded-xl transition hover:scale-105 duration-200">
          <img src="https://smkn4-web.netlify.app/_nuxt/foto4.BIpzTJyl.jpg" class="w-full h-40 object-cover rounded-t-xl" />
          <div class="py-3 px-5">
            <h4 class="text-center font-bold text-blue-700">Lorem ipsum dolor sit amet consectetur adipisicing elit. Repellendus provident ...</h4>
          </div>
        </div>
        <a href="galery.html" class="bg-gradient-to-r from-blue-500 to-cyan-400 text-white py-2 px-5 rounded-xl shadow-lg hover:scale-105 hover:from-blue-700 hover:to-cyan-600 transition-all duration-200 font-semibold col-span-2 md:col-span-4 mt-6 text-center">Selanjutnya</a>
       
          </a>
        </div>
      </div>
    </section>

        <!-- About Section -->
<section id="about" class="py-20 bg-gradient-to-r from-blue-500 via-blue-400 to-cyan-400 text-white">
  <div class="container mx-auto px-4 flex flex-col md:flex-row gap-10 items-start">
    <!-- Google Maps -->
    <div class="w-full md:w-1/2">
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2131637995935!2d108.24960308482454!3d-7.329939953194901!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6f59eeb6bda36f%3A0xa9e724a275da6c2d!2sSMK%20Negeri%204%20Tasikmalaya!5e0!3m2!1sid!2sid!4v1755759470096!5m2!1sid!2sid" 
        width="100%" 
        height="300" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade"
        class="rounded-xl w-full">
      </iframe>
    </div>

    <!-- Contact Info -->
    <div class="w-full md:w-1/2 glass rounded-xl shadow-lg p-6">
      <h3 class="text-3xl md:text-5xl font-bold mb-5">Hubungi Kami</h3>

      <!-- Alamat -->
<p class="mb-5 pb-5 border-b border-gray-300 flex items-start gap-3">
  <!-- Icon lokasi -->
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-white flex-shrink-0">
    <path fill-rule="evenodd" d="m11.54 22.351.07.04.028.016a.76.76 0 0 0 .723 0l.028-.015.071-.041a16.975 16.975 0 0 0 1.144-.742 19.58 19.58 0 0 0 2.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 0 0-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 0 0 2.682 2.282 16.975 16.975 0 0 0 1.145.742ZM12 13.5a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" clip-rule="evenodd" />
  </svg>

  <!-- Teks alamat -->
  <span>
    SMKN 4 Tasikmalaya. <br> 
    Jl Depok Kel. Sukamenak Kec. Purbaratu Kota Tasikmalaya <br> 
    46196.
  </span>
</p>


      <!-- Telepon -->
     <p class="mb-5 pb-5 border-b border-gray-300 flex items-start gap-3">
  <!-- Ikon Telepon Baru -->
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white flex-shrink-0">
    <path fill-rule="evenodd" d="M15 3.75a.75.75 0 0 1 .75-.75h4.5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0V5.56l-4.72 4.72a.75.75 0 1 1-1.06-1.06l4.72-4.72h-2.69a.75.75 0 0 1-.75-.75Z" clip-rule="evenodd" />
    <path fill-rule="evenodd" d="M1.5 4.5a3 3 0 0 1 3-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 0 1-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 0 0 6.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 0 1 1.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 0 1-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5Z" clip-rule="evenodd" />
  </svg>

  <!-- Nomor Telepon -->
  <span>+62 265 312059</span>
</p>

      <!-- Email -->
      <p class="mb-5 pb-5 border-b border-gray-300 flex items-start gap-3">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white flex-shrink-0">
  <path d="M1.5 8.67v8.58a3 3 0 0 0 3 3h15a3 3 0 0 0 3-3V8.67l-8.928 5.493a3 3 0 0 1-3.144 0L1.5 8.67Z" />
  <path d="M22.5 6.908V6.75a3 3 0 0 0-3-3h-15a3 3 0 0 0-3 3v.158l9.714 5.978a1.5 1.5 0 0 0 1.572 0L22.5 6.908Z" />
</svg>
        <!-- Alamat Email -->
        <span>info@smkn4-tsm.sch.id</span>
      </p>

      <!-- Sosial Media -->
      <ul class="flex flex-col md:flex-row md:space-x-5 gap-2 mt-5 text-lg">
        <li>
          <a href="https://www.tiktok.com/@smkn4tasikmalaya?_t=ZS-8z3YUwg8VGP&_r=1" class="hover:underline">
            <i class="fa-brands fa-tiktok"></i> TikTok
          </a>
        </li>
        <li>
          <a href="https://www.instagram.com/smkn4tsmofficial?igsh=MW94NmtlenB3NHcyNA==" class="hover:underline">
            <i class="fa-brands fa-instagram"></i> Instagram
          </a>
        </li>
        <li>
          <a href="https://youtube.com/@smkn4tasikmalayamediaoffic704?si=CXvBo0l5iSKx5Oj6" class="hover:underline">
            <i class="fa-brands fa-youtube"></i> YouTube
          </a>
        </li>
      </ul>
    </div>
  </div>
  <footer class="py-5 text-center font-bold bg-gradient-to-r from-blue-500 to-cyan-400 text-white shadow-lg">
  &copy; Huzaifarmdnsaputra. <br> 
  Dimask dengan kekuatan dari Naruto ditambah kekuatan Sasuke.
</footer>
</section>

<script src="script.js"></script>
<script>
      // Animasi sederhana
      document.querySelectorAll('.animate-fade-in, .animate-fade-in-up').forEach(el => {
        el.style.opacity = 0;
        setTimeout(() => {
          el.style.transition = 'opacity 1s, transform 1s';
          el.style.opacity = 1;
          if(el.classList.contains('animate-fade-in-up')) el.style.transform = 'translateY(0)';
        }, 300);
      });
    </script>
 </body> 
 </html>