<footer class="bg-gray-900 text-gray-300 mt-auto">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

    <!-- GRID: 3 Columns -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 mb-12">

      <!-- Column 1: About -->
      <div>
        <h3 class="text-white text-lg font-bold mb-4">Digital Snan</h3>
        <p class="text-sm mb-4">
          Connecting devotees worldwide with Sangam, Prayagraj through Digital Snan (virtual dip in the holy waters).
        </p>

        <!-- Social Icons -->
        <div class="flex gap-4">
          <!--<a href="#" class="h-10 w-10 bg-gray-800 hover:bg-orange-600 rounded-full flex items-center justify-center transition">-->
            <!-- Facebook -->
          <!--  <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">-->
          <!--    <path d="M24 12.073c0-6.627-5.373-12-12-12S0 5.446 0 12.073C0 18.062 4.388 23.027 10.125 24v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796V24C19.612 23.027 24 18.062 24 12.073z"/>-->
          <!--  </svg>-->
          <!--</a>-->

          <!--<a href="#" class="h-10 w-10 bg-gray-800 hover:bg-blue-500 rounded-full flex items-center justify-center transition">-->
            <!-- Twitter -->
          <!--  <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24">-->
          <!--    <path d="M23.953 4.57A10 10 0 0121.128 5.35a4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184A4.92 4.92 0 0012 9.431C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096A4.904 4.904 0 011.59 9.118v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085A4.936 4.936 0 008.93 17.51 9.867 9.867 0 012.83 19.616a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>-->
          <!--  </svg>-->
          <!--</a>-->

            <a href="https://instagram.com/digis414" 
               target="_blank" 
               class="h-10 w-10 bg-gray-800 hover:bg-pink-600 rounded-full flex items-center justify-center transition">
            
                <img src="{{ asset('front_assets/icon/instagram.svg') }}" 
                     alt="Instagram"
                     class="h-5 w-5 invert" />
            </a>

          <a href="https://wa.me/919511190473" target="_blank" class="h-10 w-10 bg-gray-800 hover:bg-green-600 rounded-full flex items-center justify-center transition">
            <!-- WhatsApp -->
             <img src="{{ asset('front_assets/icon/whatsapp.png') }}" 
                     alt="Instagram"
                     class="h-5 w-5 invert" />
          </a>
        </div>
      </div>

      <!-- Column 2: Quick Links -->
      <div>
        <h3 class="text-white text-lg font-bold mb-4">Quick Links</h3>
        <ul class="space-y-2 text-sm">
          <li><a href="{{ url('/') }}" class="hover:text-orange-500 transition">Home</a></li>
          <li><a href="{{ url('/booking') }}" class="hover:text-orange-500 transition">Book Snan</a></li>
          <li><a href="#how-it-works" class="hover:text-orange-500 transition">How It Works</a></li>
          <li><a href="#" class="hover:text-orange-500 transition">Testimonials</a></li>
        </ul>
      </div>

      <!-- Column 3: Contact -->
      <div>
        <h3 class="text-white text-lg font-bold mb-4">Contact Us</h3>

        <ul class="space-y-3 text-sm">
          <!-- Address -->
          <li class="flex items-start gap-3">
            <svg class="h-5 w-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
            </svg>
            <span>4, Ashok Nagar, Allahabad, UP, India</span>
          </li>

          <!-- Phone (Clickable) -->
          <li class="flex items-start gap-3">
            <svg class="h-5 w-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-width="2" d="M3 5a2 2 0 012-2h3.28L9 7l-2 1a11 11 0 005 5l1-2 4 1a2 2 0 012 2v1a2 2 0 01-2 2H17C9.7 21 3 14.3 3 6V5z"/>
            </svg>
            <a href="https://wa.me/919511190473" class="hover:text-orange-500 transition">
                 +91 9511190473 (Send whatsapp message only.)
            </a>

          </li>

          <!-- Email (Clickable) -->
          <li class="flex items-start gap-3">
            <svg class="h-5 w-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-width="2" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <a href="mailto:contact@digitalsnanindia.com" class="hover:text-orange-500 transition">
              contact@digitalsnanindia.com
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Bottom Message -->
    <div class="mt-6 text-center text-xs text-gray-500">
      <p>🕉️ Made with devotion for connecting souls to the divine Mother Ganga 🙏</p>
    </div>

  </div>
</footer>
