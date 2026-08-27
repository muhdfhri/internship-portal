<footer class="bg-[#0A1F3F] text-white">

  <!-- Main Footer -->
  <div class="container mx-auto px-6 max-w-6xl pt-16 pb-10">

    <!-- Top grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-white/8">

      <!-- Brand -->
      <div class="lg:col-span-1">
        <div class="flex items-center gap-3 mb-4">
          <img src="{{ asset('images/logo-favicon.png') }}" alt="Logo" class="h-10 w-auto rounded-lg">
          <div>
            <h3 class="font-heading text-[17px] font-bold text-white leading-tight">AMang</h3>
            <p class="text-[11px] text-white/40 tracking-wide">Aplikasi Anak Magang</p>
          </div>
        </div>
        <p class="text-white/50 text-sm leading-relaxed mb-6">
          Platform pendaftaran magang di Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara.
        </p>
        <div class="flex gap-2">
          @php
            $socials = [
              ['icon' => 'bi-facebook', 'label' => 'Facebook', 'url' => 'https://www.facebook.com/people/Imigrasi-Sumut/61587869714369/?locale=id_ID'],
              ['icon' => 'bi-twitter-x', 'label' => 'X / Twitter', 'url' => 'https://x.com/imigrasisumut'],
              ['icon' => 'bi-instagram', 'label' => 'Instagram', 'url' => 'https://www.instagram.com/imigrasisumut/'],
              ['icon' => 'bi-tiktok', 'label' => 'TikTok', 'url' => 'https://www.tiktok.com/@imigrasisumut'],
              ['icon' => 'bi-youtube', 'label' => 'YouTube', 'url' => 'https://www.youtube.com/@kanwilditjenim_sumut'],
            ];
          @endphp

          @foreach($socials as $social)
            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}"
              title="{{ $social['label'] }}"
              class="w-8 h-8 rounded-full border border-white/10 flex items-center justify-center hover:border-[#E8C070] hover:text-[#E8C070] text-white/40 transition-all duration-200 hover:scale-110">
              <i class="{{ $social['icon'] }} text-sm"></i>
            </a>
          @endforeach
        </div>
      </div>

      <!-- Quick Links -->
      <div>
        <h4 class="text-[12px] font-bold text-white/40 tracking-[0.12em] uppercase mb-5">Navigasi</h4>
        <ul class="space-y-3">
          @php
            $links = [
              ['href' => url('/') . '#hero', 'label' => 'Beranda'],
              ['href' => route('tentang-program'), 'label' => 'Tentang Program'],
              ['href' => url('/') . '#about', 'label' => 'Alur Pendaftaran'],
              ['href' => url('/') . '#faq', 'label' => 'FAQ'],
            ];
          @endphp
          @foreach($links as $link)
            <li>
              <a href="{{ $link['href'] }}"
                class="text-white/50 hover:text-white text-sm flex items-center gap-2 group transition-colors duration-200">
                <span
                  class="w-1 h-1 rounded-full bg-[#E8C070] opacity-0 group-hover:opacity-100 transition-opacity"></span>
                {{ $link['label'] }}
              </a>
            </li>
          @endforeach
          @auth
            <li>
              <a href="{{ route('user.pendaftaran') }}"
                class="text-white/50 hover:text-white text-sm flex items-center gap-2 group transition-colors duration-200">
                <span
                  class="w-1 h-1 rounded-full bg-[#E8C070] opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Dashboard
              </a>
            </li>
          @else
            <li>
              <a href="{{ route('login') }}"
                class="text-white/50 hover:text-white text-sm flex items-center gap-2 group transition-colors duration-200">
                <span
                  class="w-1 h-1 rounded-full bg-[#E8C070] opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Login
              </a>
            </li>
            <li>
              <a href="{{ route('register') }}"
                class="text-white/50 hover:text-white text-sm flex items-center gap-2 group transition-colors duration-200">
                <span
                  class="w-1 h-1 rounded-full bg-[#E8C070] opacity-0 group-hover:opacity-100 transition-opacity"></span>
                Daftar
              </a>
            </li>
          @endauth
        </ul>
      </div>

      <!-- Contact -->
      <div>
        <h4 class="text-[12px] font-bold text-white/40 tracking-[0.12em] uppercase mb-5">Kontak</h4>
        <ul class="space-y-4">
          <li class="flex items-start gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#E8C070] shrink-0 mt-0.5" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span class="text-white/50 text-sm leading-relaxed">Jl. Putri Hijau No.4, Kesawan, Medan Barat, Kota Medan,
              Sumatera Utara 20112</span>
          </li>
          <li class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#E8C070] shrink-0" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
            </svg>
            <a href="https://wa.me/6281161603033" target="_blank" rel="noopener noreferrer"
              class="text-white/50 text-sm hover:text-white transition-colors duration-200">
              +62 811-6160-3033
            </a>
          </li>
          <li class="flex items-center gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#E8C070] shrink-0" fill="none"
              viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
            </svg>
            <a href="mailto:kanwil.imigrasi.sumut@imigrasi.go.id"
              class="text-white/50 text-sm hover:text-white transition-colors duration-200">
              kanwil.imigrasi.sumut@imigrasi.go.id
            </a>
          </li>
        </ul>
      </div>

      <!-- Hours -->
      <div>
        <h4 class="text-[12px] font-bold text-white/40 tracking-[0.12em] uppercase mb-5">Jam Operasional</h4>
        <ul class="space-y-3 text-sm">
          <li>
            <div class="flex justify-between text-white/70 mb-0.5">
              <span>Senin – Kamis</span>
              <span class="font-semibold text-white">07:30–16:00</span>
            </div>
            <p class="text-white/30 text-xs">Istirahat 12:00–13:00 WIB</p>
          </li>
          <li class="pt-1">
            <div class="flex justify-between text-white/70 mb-0.5">
              <span>Jum'at</span>
              <span class="font-semibold text-white">07:30–16:30</span>
            </div>
            <p class="text-white/30 text-xs">Istirahat 12:00–13:30 WIB</p>
          </li>
          <li class="pt-1 flex justify-between text-white/30 text-sm">
            <span>Sabtu – Minggu</span>
            <span>Tutup</span>
          </li>
        </ul>
      </div>
    </div>

    <!-- Map -->
    <div
      class="my-10 rounded-xl overflow-hidden border border-white/8 opacity-80 hover:opacity-100 transition-opacity duration-300">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d995.4928141901486!2d98.67594558112795!3d3.59406445597804!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303131c6a6cb8cef%3A0x2083fac877fe08cc!2sKantor%20Wilayah%20Kementerian%20Hukum%20dan%20HAM%20Sumatera%20Utara!5e0!3m2!1sen!2sid!4v1751602552501!5m2!1sen!2sid"
        class="w-full h-52" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>

    <!-- Bottom bar -->
    <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-[13px] text-white/30">
      <p>&copy; {{ date('Y') }} AMANG &mdash; Aplikasi Anak Magang. All Rights Reserved.</p>
      <p class="flex items-center gap-1.5">
        <span class="w-1.5 h-1.5 rounded-full bg-[#E8C070] inline-block"></span>
        Kantor Wilayah Direktorat Jenderal Imigrasi Sumatera Utara
      </p>
    </div>

  </div>
</footer>