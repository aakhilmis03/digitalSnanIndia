@extends('layouts.app')
@section('title', 'Digital Snan - Sacred Ganga Bath Service')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-orange-50 via-yellow-50 to-green-50 py-20 overflow-hidden">
  <div class="absolute inset-0 opacity-10">
    <div class="absolute inset-0"
      style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23f97316\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <!-- Left Content -->
      <div class="text-center lg:text-left">
        <div class="inline-block mb-4 px-4 py-2 bg-orange-100 rounded-full">
           <span class="text-orange-800 font-semibold text-sm">🕉️ Sacred Service Since 2025</span>
        </div>

        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
          Experience the Bath
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-green-600">
            (snan) at Sangam, Prayagraj
          </span>
          <br />Digitally
        </h1>

        <p class="text-lg md:text-xl text-gray-700 mb-8 leading-relaxed">
          From anywhere in the world, take part in the ritual at Kumbh
          Mela venue in few quick and easy steps.
        </p>

        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
          <a href="{{ url('/booking') }}"
            class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-semibold rounded-lg shadow-lg transform hover:scale-105 transition-all duration-200">
            <span>Book Your Snan</span>
            <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </a>

          <a href="#how-it-works"
            class="inline-flex items-center justify-center px-8 py-4 bg-white hover:bg-gray-50 text-gray-800 font-semibold rounded-lg shadow-md border-2 border-gray-200 transition-all duration-200">
            <span>Learn More</span>
          </a>
        </div>

        <!-- Stats -->
        <!--<div class="mt-12 grid grid-cols-3 gap-6">-->
        <!--  <div class="text-center">-->
        <!--    <div class="text-3xl md:text-4xl font-bold text-orange-600">10k+</div>-->
        <!--    <div class="text-sm text-gray-600 mt-1">Happy Devotees</div>-->
        <!--  </div>-->
        <!--  <div class="text-center">-->
        <!--    <div class="text-3xl md:text-4xl font-bold text-green-600">50+</div>-->
        <!--    <div class="text-sm text-gray-600 mt-1">Countries Served</div>-->
        <!--  </div>-->
        <!--  <div class="text-center">-->
        <!--    <div class="text-3xl md:text-4xl font-bold text-blue-600">24/7</div>-->
        <!--    <div class="text-sm text-gray-600 mt-1">Service Available</div>-->
        <!--  </div>-->
        <!--</div>-->
      </div>

      <!-- Right Image -->
      <div class="relative">
        <div
          class="relative rounded-2xl overflow-hidden shadow-2xl transform hover:scale-105 transition-transform duration-300">
          <img src="{{url('front_assets')}}/img/digitalsnan.avif" alt="Sangam Snan Digital Snan at sangam "
            class="w-full h-[400px] md:h-[500px] object-cover"
            onerror="this.src='https://images.unsplash.com/photo-1582274528667-1e8a10ded835?w=800&q=80'">
          <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
         
        </div>

        <!-- Floating card -->
        <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-xl p-4 hidden lg:block">
          <div class="flex items-center gap-3">
            <div class="h-12 w-12 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
              </svg>
            </div>
            <div>
              <div class="font-bold text-gray-900">4.9/5.0</div>
              <div class="text-xs text-gray-600">From 2,847 Reviews</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Why Ganga Asnaan Section -->
<!--<section class="py-20 bg-white">-->
<!--  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">-->
<!--    <div class="text-center mb-16">-->
<!--      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">-->
<!--        Why Ganga Snan is Sacred-->
<!--      </h2>-->
<!--      <p class="text-lg text-gray-600 max-w-3xl mx-auto">-->
<!--        The Ganges, revered as Mother Ganga, is not just a river but a living goddess in Hindu tradition-->
<!--      </p>-->
<!--    </div>-->

<!--    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">-->
      <!-- Card 1 -->
<!--      <div-->
<!--        class="bg-gradient-to-br from-orange-50 to-yellow-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">-->
<!--        <div class="h-14 w-14 bg-orange-600 rounded-full flex items-center justify-center mb-6">-->
<!--          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
<!--            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"-->
<!--              d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />-->
<!--          </svg>-->
<!--        </div>-->
<!--        <h3 class="text-xl font-bold text-gray-900 mb-3">Spiritual Purification</h3>-->
<!--        <p class="text-gray-700">-->
<!--          Bathing in the Ganga is believed to wash away sins and purify the soul, bringing one closer to moksha-->
<!--          (liberation).-->
<!--        </p>-->
<!--      </div>-->

      <!-- Card 2 -->
<!--      <div-->
<!--        class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">-->
<!--        <div class="h-14 w-14 bg-blue-600 rounded-full flex items-center justify-center mb-6">-->
<!--          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
<!--            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"-->
<!--              d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />-->
<!--          </svg>-->
<!--        </div>-->
<!--        <h3 class="text-xl font-bold text-gray-900 mb-3">Healing Properties</h3>-->
<!--        <p class="text-gray-700">-->
<!--          Many devotees report improved physical and mental health after taking a holy dip, experiencing peace and-->
<!--          rejuvenation.-->
<!--        </p>-->
<!--      </div>-->

      <!-- Card 3 -->
<!--      <div-->
<!--        class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">-->
<!--        <div class="h-14 w-14 bg-green-600 rounded-full flex items-center justify-center mb-6">-->
<!--          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
<!--            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"-->
<!--              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />-->
<!--          </svg>-->
<!--        </div>-->
<!--        <h3 class="text-xl font-bold text-gray-900 mb-3">Ancient Scriptures</h3>-->
<!--        <p class="text-gray-700">-->
<!--          The Vedas and Puranas describe Ganga as descended from heaven, carrying divine blessings to the earthly realm.-->
<!--        </p>-->
<!--      </div>-->

      <!-- Card 4 -->
<!--      <div-->
<!--        class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">-->
<!--        <div class="h-14 w-14 bg-purple-600 rounded-full flex items-center justify-center mb-6">-->
<!--          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
<!--            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"-->
<!--              d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />-->
<!--          </svg>-->
<!--        </div>-->
<!--        <h3 class="text-xl font-bold text-gray-900 mb-3">Cultural Heritage</h3>-->
<!--        <p class="text-gray-700">-->
<!--          For millennia, millions have performed this sacred ritual, connecting generations in spiritual devotion.-->
<!--        </p>-->
<!--      </div>-->

      <!-- Card 5 -->
<!--      <div-->
<!--        class="bg-gradient-to-br from-red-50 to-orange-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">-->
<!--        <div class="h-14 w-14 bg-red-600 rounded-full flex items-center justify-center mb-6">-->
<!--          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
<!--            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"-->
<!--              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />-->
<!--          </svg>-->
<!--        </div>-->
<!--        <h3 class="text-xl font-bold text-gray-900 mb-3">Karmic Cleansing</h3>-->
<!--        <p class="text-gray-700">-->
<!--          The holy waters are believed to neutralize negative karma and bring positive energy into one's life.-->
<!--        </p>-->
<!--      </div>-->

      <!-- Card 6 -->
<!--      <div-->
<!--        class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">-->
<!--        <div class="h-14 w-14 bg-yellow-600 rounded-full flex items-center justify-center mb-6">-->
<!--          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">-->
<!--            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"-->
<!--              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />-->
<!--          </svg>-->
<!--        </div>-->
<!--        <h3 class="text-xl font-bold text-gray-900 mb-3">Divine Blessings</h3>-->
<!--        <p class="text-gray-700">-->
<!--          Taking a dip during auspicious times multiplies the spiritual benefits and invites divine grace.-->
<!--        </p>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</section>-->

<!-- How It Works Section -->
<section id="how-it-works" class="py-20 bg-gradient-to-br from-blue-50 to-indigo-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
        How Digital Snan Works
      </h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Simple and quick. Meant for students, professionals and everyone one
        else.
      </p>
    </div>

    <!-- Steps Wrapper -->
    <div class="hidden md:flex items-center justify-between gap-8">

      <!-- Step 1 -->
      <div class="flex flex-col items-center w-1/3 text-center">
        <div class="h-20 w-20 bg-gradient-to-br from-orange-600 to-orange-700 rounded-full 
                    flex items-center justify-center mb-6 shadow-lg">
          <span class="text-3xl font-bold text-white">1</span>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Book Online</h3>
        <p class="text-gray-600">
          Choose your preferred date and time. Add your details and special prayers.
        </p>
      </div>

      <!-- Arrow 1 -->
      <div class="flex justify-center items-center w-1/6">
        <svg class="h-6 w-full text-orange-400" viewBox="0 0 100 20" preserveAspectRatio="none">
          <path d="M0 10 L80 10 L75 5 M80 10 L75 15" stroke="currentColor" stroke-width="2" fill="none" />
        </svg>
      </div>

      <!-- Step 2 -->
      <div class="flex flex-col items-center w-1/3 text-center">
        <div class="h-20 w-20 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full 
                    flex items-center justify-center mb-6 shadow-lg">
          <span class="text-3xl font-bold text-white">2</span>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">We Perform</h3>
        <p class="text-gray-600">
          Deepak Goel will perform the ritual at Sangam, Prayagraj.
        </p>
      </div>

      <!-- Arrow 2 -->
      <div class="flex justify-center items-center w-1/6">
        <svg class="h-6 w-full text-blue-400" viewBox="0 0 100 20" preserveAspectRatio="none">
          <path d="M0 10 L80 10 L75 5 M80 10 L75 15" stroke="currentColor" stroke-width="2" fill="none" />
        </svg>
      </div>

      <!-- Step 3 -->
      <div class="flex flex-col items-center w-1/3 text-center">
        <div class="h-20 w-20 bg-gradient-to-br from-green-600 to-green-700 rounded-full 
                    flex items-center justify-center mb-6 shadow-lg">
          <span class="text-3xl font-bold text-white">3</span>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Live Video</h3>
        <p class="text-gray-600">
          Receive the video of the snan and have it uploaded on Instagram at your preferred time.
        </p>
      </div>
    </div>

    <!-- Mobile (No Arrows) -->
    <div class="grid md:hidden grid-cols-1 gap-10 mt-10">
      <!-- Steps without arrows for mobile -->
      <div class="text-center flex flex-col items-center">
        <div class="h-20 w-20 bg-orange-600 text-white rounded-full flex items-center justify-center">1</div>
        <h3 class="mt-4 text-xl font-bold">Book Online</h3>
        <p class="text-gray-600"> Choose your preferred date and time. Add your details and special prayers.</p>
      </div>

      <div class="text-center flex flex-col items-center">
        <div class="h-20 w-20 bg-blue-600 text-white rounded-full flex items-center justify-center">2</div>
        <h3 class="mt-4 text-xl font-bold">We Perform</h3>
        <p class="text-gray-600">Deepak Goel will perform the ritual at Sangam, Prayagraj.</p>
      </div>

      <div class="text-center flex flex-col items-center">
        <div class="h-20 w-20 bg-green-600 text-white rounded-full flex items-center justify-center">3</div>
        <h3 class="mt-4 text-xl font-bold">Live Video</h3>
        <p class="text-gray-600">Receive the video of the snan (virtual bath) and have it uploaded on Instagram at
          preferred date
          and time(option service).</p>
      </div>
    </div>
  </div>
</section>


<!--Price Section-->
  <section class="px-4 py-12 bg-stone-50" id="price">
    <div class="max-w-6xl mx-auto grid md:grid-cols-2 gap-10 items-center">

      <!-- LEFT CONTENT -->
      <div>
        <h2 class="text-3xl font-bold mb-4 text-gray-900">
          Snan (Virtual Dip) Service Details
        </h2>

        <p class="text-gray-700 leading-relaxed text-lg">
          If you want the snan (virtual dip) video sent to you through WhatsApp only and
          <span class="font-semibold text-indigo-600">not posted on Deepak Goel’s Instagram account</span>,
          then it will be a <span class="font-bold text-green-600">free service</span>. The word free here means the time
          and energy of
          <span class="font-semibold">Deepak Goel</span> will be free but you still have to reimburse
          <span class="font-semibold bg-yellow-200 px-1 rounded">Rs 60</span> for a large A4 size photo printout on thick
          cardboard-like
          photo glossy paper. <br>

          Deepak has a vendor who provides these printouts, and he has to visit the vendor multiple times a day and also
          travel to
          <span class="font-semibold text-indigo-600">Sangam</span>, which is far from his home, so please appreciate the
          time and
          transportation cost involved. <br>

          If you want the video posted on Instagram, there is an additional
          <span class="font-semibold bg-yellow-200 px-1 rounded">Rs 400</span> charge, making the total
          <span class="font-semibold text-green-700">Rs 460</span>. If you later request deletion of the posted video, an
          additional
          <span class="font-semibold bg-yellow-200 px-1 rounded">Rs 200</span> deletion charge must be paid. For deletion,
          contact
          Deepak Goel directly on WhatsApp at
          <span class="font-semibold text-indigo-600">+91-95111 90473</span>. <br>
          The snan video would be delivered to you in <span class="font-semibold text-indigo-600"> 26-27 hours after you make the payment </span>. If you want the snan video urgently(the same day of making payment) then contact Deepak Goel directly on his whatsapp number  <span class="font-semibold text-green-700">9511190473(message only, dont call) </span>. If you want instagram post of the video on particualr date and time period, you can mention that preferred date and time period here on the website.
          <br><br>

          The above prices apply only to <span class="font-semibold text-green-700">individuals</span>. If you represent a
          <span class="font-semibold">brand, club, society, coaching institute, academy</span>, or need promotion for any
          <span class="font-semibold">event, festival, movie, or web series</span>, send a WhatsApp message to
          <span class="font-semibold text-indigo-600">+91-95111 90473</span>.
          <span class="text-red-600 font-bold">Please do not call.</span>
        </p>

      </div>

      <!-- RIGHT IMAGE -->
      <div class="flex justify-center">
        <img src="{{url('front_assets')}}/img/services-converted.png" alt="Digital Snan Sangam Book A Digital Snan"
          class="rounded-xl shadow-lg w-full object-cover">
      </div>

    </div>
  </section>

<!-- Media Recognition Section -->
 <section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-16">
        <div class="inline-block px-4 py-2 bg-blue-50 rounded-full mb-4 border border-blue-100">
          <span class="text-blue-700 font-semibold text-sm">📰 In the News</span>
        </div>
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
          Media Recognition
        </h2>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto">
          Digital Snan has been covered by leading Indian news outlets for bringing the Ganga snan experience to devotees
          around the world.
        </p>
      </div>

      <div class="grid gap-10 md:grid-cols-2 mb-12">
        <!-- News18 -->
        <a href="https://www.news18.com/viral/indian-school-of-bhakti-internet-amused-by-digital-snan-of-isb-students-for-job-placements-aa-9463912.html"
          target="_blank" rel="noopener"
          class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-200 flex flex-col">
          <div class="h-56 md:h-72 overflow-hidden bg-gray-100">
            <img src="{{ url('front_assets') }}/img/news18-digital-snan.avif" alt="News18 Digital Snan coverage"
              class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
              onerror="this.parentElement.innerHTML='<div class=&quot;h-full flex items-center justify-center bg-gradient-to-br from-blue-600 to-indigo-500 text-white&quot;><span class=&quot;text-2xl font-bold tracking-wide&quot;>News18</span></div>'">
          </div>
          <div class="p-5 flex-1 flex flex-col">
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-blue-700">
              ‘Indian School of Bhakti’ &amp; Digital Snan
            </h3>
            <p class="text-sm text-gray-600 mb-3">
              Remember digital snan? The trend emerged earlier this year during the Maha Kumbh Mela. Devotees who were
              physically unable to visit Prayagraj, Uttar Pradesh and take a holy dip at Triveni Sangam offered their
              printed or digital photos to local priests or special volunteers who dipped them into the Ganga as a
              symbolic act. The activity soon grabbed attention, sparking widespread discussion. Now, this trend seems to
              have made a comeback.
            </p>
            <span class="mt-auto inline-flex items-center text-sm font-semibold text-blue-600 group-hover:text-blue-700">
              Read full article
              <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </span>
          </div>
        </a>

        <!-- Hindustan Times -->
        <a href="https://www.hindustantimes.com/trending/sydney-sweeney-gets-digital-snan-at-prayagraj-s-sangam-internet-reacts-i-ve-seen-enough-101754302266527.html"
          target="_blank" rel="noopener"
          class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-200 flex flex-col">
          <div class="h-56 md:h-72 overflow-hidden bg-gray-100">
            <img src="{{ url('front_assets') }}/img/hindustantimes-digital-snan.avif"
              alt="Hindustan Times Digital Snan coverage"
              class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
              onerror="this.parentElement.innerHTML='<div class=&quot;h-full flex items-center justify-center bg-gradient-to-br from-slate-900 to-slate-700 text-white&quot;><span class=&quot;text-2xl font-bold tracking-wide&quot;>Hindustan Times</span></div>'">
          </div>
          <div class="p-5 flex-1 flex flex-col">
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-slate-900">
              Sydney Sweeney’s Digital Snan
            </h3>
            <p class="text-sm text-gray-600 mb-3">
              Feature on a viral reel where a photo of Sydney Sweeney is dipped at Prayagraj’s Sangam.The viral video was
              shared on August 3, 2025, and has since gained more than 20,000 likes and numerous comments.

              One of the users, Aarav Bitar, commented, “I don’t think she consented to this, tho.”

              A second user, Tapashi, with a hint of sarcasm commented, “We got Sydney Sweeney digital snan before GTA VI”
            </p>
            <span
              class="mt-auto inline-flex items-center text-sm font-semibold text-slate-800 group-hover:text-slate-900">
              Read full article
              <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </span>
          </div>
        </a>

        <!-- India Today -->
        <a href="https://www.indiatoday.in/trending-news/story/mahakumbh-digital-snan-video-viral-prayagraj-man-startup-service-rs-1100-2683860-2025-02-22"
          target="_blank" rel="noopener"
          class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-200 flex flex-col">
          <div class="h-56 md:h-72 overflow-hidden bg-gray-100">
            <img src="{{ url('front_assets') }}/img/indiatoday-digital-snan.avif"
              alt="India Today Digital Snan startup coverage"
              class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
              onerror="this.parentElement.innerHTML='<div class=&quot;h-full flex items-center justify-center bg-gradient-to-br from-red-600 to-orange-500 text-white&quot;><span class=&quot;text-2xl font-bold tracking-wide&quot;>India Today</span></div>'">
          </div>
          <div class="p-5 flex-1 flex flex-col">
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-red-700">
              Maha Kumbh Digital Snan Startup
            </h3>
            <p class="text-sm text-gray-600 mb-3">
              A unique startup idea has gone viral after a video featuring a man offering a ‘digital photo snan’ (virtual
              holy dip) service at the Maha Kumbh Mela 2025 surfaced online.

              The short clip, shared by digital creator Akash Banerjee, was captioned, “Next Level AI Idea. Next Unicorn
              Company Spotted.”

              In the video, Prayagraj-based Deepak Goyal explained his business model saying: “Main digital snan karaata
              hoon Maha Kumbh mein (I perform a digital holy dip on behalf of devotees at the Maha Kumbh).”
            </p>
            <span class="mt-auto inline-flex items-center text-sm font-semibold text-red-600 group-hover:text-red-700">
              Read full article
              <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </span>
          </div>
        </a>

        <!-- The Hindu -->
        <a href="https://www.thehindu.com/news/national/uttar-pradesh/from-digital-bath-to-selling-sangam-water-online-technology-took-maha-kumbh-to-every-doorstep/article69262879.ece"
          target="_blank" rel="noopener"
          class="group bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-200 flex flex-col">
          <div class="h-56 md:h-72 overflow-hidden bg-gray-100">
            <img src="{{ url('front_assets') }}/img/thehindu-digital-snan.jpg"
              alt="The Hindu Maha Kumbh technology coverage"
              class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105"
              onerror="this.parentElement.innerHTML='<div class=&quot;h-full flex items-center justify-center bg-gradient-to-br from-emerald-600 to-teal-500 text-white&quot;><span class=&quot;text-2xl font-bold tracking-wide&quot;>The Hindu</span></div>'">
          </div>
          <div class="p-5 flex-1 flex flex-col">
            <h3 class="text-lg font-bold text-gray-900 mb-2 group-hover:text-emerald-700">
              Technology at Maha Kumbh
            </h3>
            <p class="text-sm text-gray-600 mb-3">
              According to the Uttar Pradesh government, over 63 crore people took holy dip in Sangam during the
              45-day-long Maha Kumbh, which is set to conclude on Sivaratri
            </p>
            <span
              class="mt-auto inline-flex items-center text-sm font-semibold text-emerald-600 group-hover:text-emerald-700">
              Read full article
              <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
              </svg>
            </span>
          </div>
        </a>
      </div>
    </div>
  </section>



<!-- Global Reach Section -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <div class="inline-block px-4 py-2 bg-blue-100 rounded-full mb-4">
        <span class="text-blue-800 font-semibold text-sm">🌍 Global Service</span>
      </div>
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
        Serving Devotees Worldwide
      </h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        From India to every corner of the globe, we bring Sangam, Prayagraj
        close to where you are.
      </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
      <!-- Country 1 -->
      <div
        class="text-center p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇺🇸</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">United States</h3>
        <p class="text-gray-600">3,500+ devotees served</p>
      </div>

      <!-- Country 2 -->
      <div
        class="text-center p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇬🇧</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">United Kingdom</h3>
        <p class="text-gray-600">2,100+ devotees served</p>
      </div>

      <!-- Country 3 -->
      <div
        class="text-center p-6 bg-gradient-to-br from-red-50 to-orange-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇨🇦</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Canada</h3>
        <p class="text-gray-600">1,800+ devotees served</p>
      </div>

      <!-- Country 4 -->
      <div
        class="text-center p-6 bg-gradient-to-br from-yellow-50 to-amber-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇦🇺</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Australia</h3>
        <p class="text-gray-600">1,400+ devotees served</p>
      </div>

      <!-- Country 5 -->
      <div
        class="text-center p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇸🇬</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Singapore</h3>
        <p class="text-gray-600">900+ devotees served</p>
      </div>

      <!-- Country 6 -->
      <div
        class="text-center p-6 bg-gradient-to-br from-cyan-50 to-blue-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇦🇪</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">UAE</h3>
        <p class="text-gray-600">750+ devotees served</p>
      </div>

      <!-- Country 7 -->
      <div
        class="text-center p-6 bg-gradient-to-br from-orange-50 to-red-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇩🇪</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Germany</h3>
        <p class="text-gray-600">600+ devotees served</p>
      </div>
    </div>

    <!-- Map or additional info -->
    <div class="text-center bg-gradient-to-br from-orange-100 to-yellow-100 rounded-2xl p-8">
      <p class="text-2xl font-bold text-gray-900 mb-2">
        50+ Countries | 6 Continents | One Divine Connection
      </p>
      <p class="text-gray-700">
        No matter where you are, Mother Ganga's blessings reach you through our dedicated service
      </p>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-br from-orange-600 to-red-600 relative overflow-hidden">
  <div class="absolute inset-0 opacity-10">
    <div class="absolute inset-0"
      style="background-image: repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);">
    </div>
  </div>

  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="text-center">
      <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">
        Ready to Receive Divine Blessings?
      </h2>
      <p class="text-xl text-orange-100 mb-8 max-w-3xl mx-auto">
        Book your Digital Snan today and experience the sacred power of Mother Ganga from anywhere in the world
      </p>

      <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
        <a href="{{ url('/booking') }}"
          class="inline-flex items-center justify-center px-10 py-5 bg-white hover:bg-gray-100 text-orange-600 font-bold rounded-lg shadow-2xl transform hover:scale-105 transition-all duration-200 text-lg">
          <span>Book Your Snan Now</span>
          <svg class="ml-2 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
          </svg>
        </a>
      </div>

    </div>
  </div>
</section>

@endsection