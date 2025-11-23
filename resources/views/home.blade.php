@extends('layouts.app')

@section('title', 'Digital Asnaan - Sacred Ganga Bath Service')

@section('content')

<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-orange-50 via-yellow-50 to-green-50 py-20 overflow-hidden">
  <div class="absolute inset-0 opacity-10">
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23f97316\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
  </div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <!-- Left Content -->
      <div class="text-center lg:text-left">
        <div class="inline-block mb-4 px-4 py-2 bg-orange-100 rounded-full">
          <span class="text-orange-800 font-semibold text-sm">🕉️ Sacred Service Since 2020</span>
        </div>
        
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
          Experience the Sacred 
          <span class="text-transparent bg-clip-text bg-gradient-to-r from-orange-600 to-green-600">
            Ganga Asnaan
          </span>
          <br/>Digitally
        </h1>
        
        <p class="text-lg md:text-xl text-gray-700 mb-8 leading-relaxed">
          Connect with the divine energy of Mother Ganga from anywhere in the world. 
          We perform your sacred bath ritual at the holy ghats of Haridwar with devotion and authenticity.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
          <a href="{{ url('/book') }}" 
             class="inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-orange-600 to-orange-700 hover:from-orange-700 hover:to-orange-800 text-white font-semibold rounded-lg shadow-lg transform hover:scale-105 transition-all duration-200">
            <span>Book Your Asnaan</span>
            <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
            </svg>
          </a>
          
          <a href="#how-it-works" 
             class="inline-flex items-center justify-center px-8 py-4 bg-white hover:bg-gray-50 text-gray-800 font-semibold rounded-lg shadow-md border-2 border-gray-200 transition-all duration-200">
            <span>Learn More</span>
          </a>
        </div>
        
        <!-- Stats -->
        <div class="mt-12 grid grid-cols-3 gap-6">
          <div class="text-center">
            <div class="text-3xl md:text-4xl font-bold text-orange-600">10k+</div>
            <div class="text-sm text-gray-600 mt-1">Happy Devotees</div>
          </div>
          <div class="text-center">
            <div class="text-3xl md:text-4xl font-bold text-green-600">50+</div>
            <div class="text-sm text-gray-600 mt-1">Countries Served</div>
          </div>
          <div class="text-center">
            <div class="text-3xl md:text-4xl font-bold text-blue-600">24/7</div>
            <div class="text-sm text-gray-600 mt-1">Service Available</div>
          </div>
        </div>
      </div>
      
      <!-- Right Image -->
      <div class="relative">
        <div class="relative rounded-2xl overflow-hidden shadow-2xl transform hover:scale-105 transition-transform duration-300">
          <img src="{{url('front_assets')}}/img/ganga-ghat.jpg" 
               alt="Ganga Ghat" 
               class="w-full h-[400px] md:h-[500px] object-cover"
               onerror="this.src='https://images.unsplash.com/photo-1582274528667-1e8a10ded835?w=800&q=80'">
          <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
          <div class="absolute bottom-6 left-6 right-6">
            <p class="text-white text-lg font-semibold">🙏 Live from Har Ki Pauri, Haridwar</p>
          </div>
        </div>
        
        <!-- Floating card -->
        <div class="absolute -bottom-6 -left-6 bg-white rounded-xl shadow-xl p-4 hidden lg:block">
          <div class="flex items-center gap-3">
            <div class="h-12 w-12 bg-green-100 rounded-full flex items-center justify-center">
              <svg class="h-6 w-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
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
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
        Why Ganga Asnaan is Sacred
      </h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        The Ganges, revered as Mother Ganga, is not just a river but a living goddess in Hindu tradition
      </p>
    </div>
    
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Card 1 -->
      <div class="bg-gradient-to-br from-orange-50 to-yellow-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="h-14 w-14 bg-orange-600 rounded-full flex items-center justify-center mb-6">
          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Spiritual Purification</h3>
        <p class="text-gray-700">
          Bathing in the Ganga is believed to wash away sins and purify the soul, bringing one closer to moksha (liberation).
        </p>
      </div>
      
      <!-- Card 2 -->
      <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="h-14 w-14 bg-blue-600 rounded-full flex items-center justify-center mb-6">
          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Healing Properties</h3>
        <p class="text-gray-700">
          Many devotees report improved physical and mental health after taking a holy dip, experiencing peace and rejuvenation.
        </p>
      </div>
      
      <!-- Card 3 -->
      <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="h-14 w-14 bg-green-600 rounded-full flex items-center justify-center mb-6">
          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Ancient Scriptures</h3>
        <p class="text-gray-700">
          The Vedas and Puranas describe Ganga as descended from heaven, carrying divine blessings to the earthly realm.
        </p>
      </div>
      
      <!-- Card 4 -->
      <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="h-14 w-14 bg-purple-600 rounded-full flex items-center justify-center mb-6">
          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Cultural Heritage</h3>
        <p class="text-gray-700">
          For millennia, millions have performed this sacred ritual, connecting generations in spiritual devotion.
        </p>
      </div>
      
      <!-- Card 5 -->
      <div class="bg-gradient-to-br from-red-50 to-orange-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="h-14 w-14 bg-red-600 rounded-full flex items-center justify-center mb-6">
          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Karmic Cleansing</h3>
        <p class="text-gray-700">
          The holy waters are believed to neutralize negative karma and bring positive energy into one's life.
        </p>
      </div>
      
      <!-- Card 6 -->
      <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="h-14 w-14 bg-yellow-600 rounded-full flex items-center justify-center mb-6">
          <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
          </svg>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Divine Blessings</h3>
        <p class="text-gray-700">
          Taking a dip during auspicious times multiplies the spiritual benefits and invites divine grace.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="py-20 bg-gradient-to-br from-blue-50 to-indigo-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
        How Digital Asnaan Works
      </h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Simple, authentic, and spiritually meaningful - connect with the divine from anywhere
      </p>
    </div>
    
    <div class="grid md:grid-cols-4 gap-8">
      <!-- Step 1 -->
      <div class="relative text-center">
        <div class="mx-auto h-20 w-20 bg-gradient-to-br from-orange-600 to-orange-700 rounded-full flex items-center justify-center mb-6 shadow-lg">
          <span class="text-3xl font-bold text-white">1</span>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Book Online</h3>
        <p class="text-gray-600">
          Choose your preferred date and time. Add your details and special prayers.
        </p>
        
        <!-- Arrow -->
        <div class="hidden md:block absolute top-10 left-full w-full">
          <svg class="h-6 w-full text-orange-300" viewBox="0 0 100 20" preserveAspectRatio="none">
            <path d="M0 10 L80 10 L75 5 M80 10 L75 15" stroke="currentColor" stroke-width="2" fill="none"/>
          </svg>
        </div>
      </div>
      
      <!-- Step 2 -->
      <div class="relative text-center">
        <div class="mx-auto h-20 w-20 bg-gradient-to-br from-blue-600 to-blue-700 rounded-full flex items-center justify-center mb-6 shadow-lg">
          <span class="text-3xl font-bold text-white">2</span>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">We Perform</h3>
        <p class="text-gray-600">
          Our trained priests perform the sacred ritual at the holy ghats with full devotion.
        </p>
        
        <!-- Arrow -->
        <div class="hidden md:block absolute top-10 left-full w-full">
          <svg class="h-6 w-full text-blue-300" viewBox="0 0 100 20" preserveAspectRatio="none">
            <path d="M0 10 L80 10 L75 5 M80 10 L75 15" stroke="currentColor" stroke-width="2" fill="none"/>
          </svg>
        </div>
      </div>
      
      <!-- Step 3 -->
      <div class="relative text-center">
        <div class="mx-auto h-20 w-20 bg-gradient-to-br from-green-600 to-green-700 rounded-full flex items-center justify-center mb-6 shadow-lg">
          <span class="text-3xl font-bold text-white">3</span>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Live Video</h3>
        <p class="text-gray-600">
          Watch the ritual live via video call or receive a recorded HD video.
        </p>
        
        <!-- Arrow -->
        <div class="hidden md:block absolute top-10 left-full w-full">
          <svg class="h-6 w-full text-green-300" viewBox="0 0 100 20" preserveAspectRatio="none">
            <path d="M0 10 L80 10 L75 5 M80 10 L75 15" stroke="currentColor" stroke-width="2" fill="none"/>
          </svg>
        </div>
      </div>
      
      <!-- Step 4 -->
      <div class="relative text-center">
        <div class="mx-auto h-20 w-20 bg-gradient-to-br from-purple-600 to-purple-700 rounded-full flex items-center justify-center mb-6 shadow-lg">
          <span class="text-3xl font-bold text-white">4</span>
        </div>
        <h3 class="text-xl font-bold text-gray-900 mb-3">Receive Blessings</h3>
        <p class="text-gray-600">
          Get divine prasad delivered to your home along with a certificate.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Media Recognition Section -->
<section class="py-20 bg-white">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <div class="inline-block px-4 py-2 bg-yellow-100 rounded-full mb-4">
        <span class="text-yellow-800 font-semibold text-sm">📰 Featured In</span>
      </div>
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
        Media Recognition
      </h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Our work has been featured in leading newspapers and media outlets across India
      </p>
    </div>
    
    <div class="grid md:grid-cols-3 gap-8 mb-12">
      <!-- Media Card 1 - WITH REAL IMAGE -->
      <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-200">
        <div class="h-64 overflow-hidden bg-gray-100">
          <!-- REPLACE THIS PATH WITH YOUR ACTUAL NEWSPAPER IMAGE -->
          <img src="{{url('front_assets')}}/img/newspaper/times-of-india.jpg" 
               alt="Times of India Article" 
               class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
               onerror="this.parentElement.innerHTML='<div class=\'h-full flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200\'><div class=\'text-center p-6\'><div class=\'text-6xl mb-4\'>📰</div><p class=\'text-gray-600 font-semibold\'>Times of India</p></div></div>'">
        </div>
        <div class="p-6">
          <h3 class="text-xl font-bold text-gray-900 mb-3">The Times of India</h3>
          <p class="text-gray-700 mb-4">
            "Digital Asnaan brings ancient tradition to the modern world, serving devotees globally with authenticity."
          </p>
          <span class="text-sm text-gray-500">January 2024</span>
        </div>
      </div>
      
      <!-- Media Card 2 - WITH REAL IMAGE -->
      <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-200">
        <div class="h-64 overflow-hidden bg-gray-100">
          <!-- REPLACE THIS PATH WITH YOUR ACTUAL NEWSPAPER IMAGE -->
          <img src="{{url('front_assets')}}/img/newspaper/amar-ujala.jpg" 
               alt="Amar Ujala Article" 
               class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
               onerror="this.parentElement.innerHTML='<div class=\'h-full flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-200\'><div class=\'text-center p-6\'><div class=\'text-6xl mb-4\'>📺</div><p class=\'text-gray-600 font-semibold\'>Amar Ujala</p></div></div>'">
        </div>
        <div class="p-6">
          <h3 class="text-xl font-bold text-gray-900 mb-3">Amar Ujala</h3>
          <p class="text-gray-700 mb-4">
            "Revolutionary service connects NRIs and devotees worldwide to the sacred Ganga through technology."
          </p>
          <span class="text-sm text-gray-500">March 2024</span>
        </div>
      </div>
      
      <!-- Media Card 3 - WITH REAL IMAGE -->
      <div class="bg-white rounded-xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-200">
        <div class="h-64 overflow-hidden bg-gray-100">
          <!-- REPLACE THIS PATH WITH YOUR ACTUAL NEWSPAPER IMAGE -->
          <img src="{{url('front_assets')}}/img/newspaper/dainik-jagran.jpg" 
               alt="Dainik Jagran Article" 
               class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
               onerror="this.parentElement.innerHTML='<div class=\'h-full flex items-center justify-center bg-gradient-to-br from-green-100 to-green-200\'><div class=\'text-center p-6\'><div class=\'text-6xl mb-4\'>📻</div><p class=\'text-gray-600 font-semibold\'>Dainik Jagran</p></div></div>'">
        </div>
        <div class="p-6">
          <h3 class="text-xl font-bold text-gray-900 mb-3">Dainik Jagran</h3>
          <p class="text-gray-700 mb-4">
            "Innovative platform maintains spiritual sanctity while making rituals accessible to all."
          </p>
          <span class="text-sm text-gray-500">August 2024</span>
        </div>
      </div>
    </div>
    
    <!-- Newspaper logos -->
    <div class="bg-gradient-to-r from-gray-50 via-white to-gray-50 rounded-2xl p-8">
      <p class="text-center text-gray-600 font-semibold mb-6">As Featured In</p>
      <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12 opacity-60">
        <div class="text-xl md:text-2xl font-bold text-gray-700">Times of India</div>
        <div class="text-xl md:text-2xl font-bold text-gray-700">Hindustan Times</div>
        <div class="text-xl md:text-2xl font-bold text-gray-700">Amar Ujala</div>
        <div class="text-xl md:text-2xl font-bold text-gray-700">Dainik Jagran</div>
        <div class="text-xl md:text-2xl font-bold text-gray-700">India Today</div>
      </div>
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="py-20 bg-gradient-to-br from-orange-50 to-yellow-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center mb-16">
      <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
        Devotees' Experiences
      </h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Hear from thousands of satisfied devotees from around the world
      </p>
    </div>
    
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
      <!-- Testimonial 1 - USA -->
      <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="flex items-center mb-4">
          <div class="flex text-yellow-400">
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
          </div>
        </div>
        <p class="text-gray-700 mb-6 italic">
          "Living in USA, I couldn't visit Ganga for years. Digital Asnaan brought the sacred experience to me. I felt deep peace and my health improved significantly. Truly blessed!"
        </p>
        <div class="flex items-center">
          <div class="h-12 w-12 bg-orange-100 rounded-full flex items-center justify-center font-bold text-orange-700">
            RS
          </div>
          <div class="ml-4">
            <div class="font-bold text-gray-900">Rajesh Sharma</div>
            <div class="text-sm text-gray-600">🇺🇸 California, USA</div>
          </div>
        </div>
      </div>
      
      <!-- Testimonial 2 - UK -->
      <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="flex items-center mb-4">
          <div class="flex text-yellow-400">
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
          </div>
        </div>
        <p class="text-gray-700 mb-6 italic">
          "My chronic back pain has reduced remarkably after the Asnaan. The service is authentic, professional, and filled with devotion. Highly recommended for all NRIs!"
        </p>
        <div class="flex items-center">
          <div class="h-12 w-12 bg-green-100 rounded-full flex items-center justify-center font-bold text-green-700">
            PP
          </div>
          <div class="ml-4">
            <div class="font-bold text-gray-900">Priya Patel</div>
            <div class="text-sm text-gray-600">🇬🇧 London, UK</div>
          </div>
        </div>
      </div>
      
      <!-- Testimonial 3 - Canada -->
      <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="flex items-center mb-4">
          <div class="flex text-yellow-400">
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
          </div>
        </div>
        <p class="text-gray-700 mb-6 italic">
          "Amazing service! Watching the live ritual connected me spiritually with my roots. My mother's health improved after the prayers. Thank you for this blessing!"
        </p>
        <div class="flex items-center">
          <div class="h-12 w-12 bg-blue-100 rounded-full flex items-center justify-center font-bold text-blue-700">
            AK
          </div>
          <div class="ml-4">
            <div class="font-bold text-gray-900">Amit Kumar</div>
            <div class="text-sm text-gray-600">🇨🇦 Toronto, Canada</div>
          </div>
        </div>
      </div>
      
      <!-- Testimonial 4 - Australia -->
      <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="flex items-center mb-4">
          <div class="flex text-yellow-400">
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
          </div>
        </div>
        <p class="text-gray-700 mb-6 italic">
          "Absolutely divine experience! The priests were so dedicated. I felt immense peace and positivity. My stress levels reduced significantly. A must-try service!"
        </p>
        <div class="flex items-center">
          <div class="h-12 w-12 bg-purple-100 rounded-full flex items-center justify-center font-bold text-purple-700">
            SG
          </div>
          <div class="ml-4">
            <div class="font-bold text-gray-900">Sneha Gupta</div>
            <div class="text-sm text-gray-600">🇦🇺 Sydney, Australia</div>
          </div>
        </div>
      </div>
      
      <!-- Testimonial 5 - India -->
      <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="flex items-center mb-4">
          <div class="flex text-yellow-400">
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
          </div>
        </div>
        <p class="text-gray-700 mb-6 italic">
          "My elderly father couldn't travel to Haridwar. This service brought tears of joy to his eyes. His health has improved miraculously. Grateful beyond words!"
        </p>
        <div class="flex items-center">
          <div class="h-12 w-12 bg-orange-100 rounded-full flex items-center justify-center font-bold text-orange-700">
            VT
          </div>
          <div class="ml-4">
            <div class="font-bold text-gray-900">Vikram Tiwari</div>
            <div class="text-sm text-gray-600">🇮🇳 Mumbai, India</div>
          </div>
        </div>
      </div>
      
      <!-- Testimonial 6 - Singapore -->
      <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
        <div class="flex items-center mb-4">
          <div class="flex text-yellow-400">
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
            <svg class="h-5 w-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
          </div>
        </div>
        <p class="text-gray-700 mb-6 italic">
          "Professional, authentic, and deeply spiritual. The video quality was excellent and the priests very knowledgeable. I recommend this to all my friends!"
        </p>
        <div class="flex items-center">
          <div class="h-12 w-12 bg-red-100 rounded-full flex items-center justify-center font-bold text-red-700">
            MJ
          </div>
          <div class="ml-4">
            <div class="font-bold text-gray-900">Meera Joshi</div>
            <div class="text-sm text-gray-600">🇸🇬 Singapore</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Health Benefits Section -->
<section class="py-20 bg-gradient-to-br from-green-50 to-blue-50">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid lg:grid-cols-2 gap-12 items-center">
      <!-- Left: Content -->
      <div>
        <div class="inline-block px-4 py-2 bg-green-100 rounded-full mb-4">
          <span class="text-green-800 font-semibold text-sm">💚 Health & Wellness</span>
        </div>
        
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
          Reported Health Improvements
        </h2>
        
        <p class="text-lg text-gray-700 mb-8">
          Many devotees have shared remarkable improvements in their physical and mental well-being after performing the sacred Ganga Asnaan.
        </p>
        
        <div class="space-y-6">
          <!-- Benefit 1 -->
          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 h-12 w-12 bg-green-600 rounded-full flex items-center justify-center">
              <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-bold text-gray-900 mb-1">Mental Peace & Stress Relief</h3>
              <p class="text-gray-600">Reduced anxiety, better sleep, and improved emotional balance reported by 85% of devotees.</p>
            </div>
          </div>
          
          <!-- Benefit 2 -->
          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 h-12 w-12 bg-blue-600 rounded-full flex items-center justify-center">
              <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-bold text-gray-900 mb-1">Chronic Pain Management</h3>
              <p class="text-gray-600">Many devotees report relief from chronic conditions like back pain, joint pain, and migraines.</p>
            </div>
          </div>
          
          <!-- Benefit 3 -->
          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 h-12 w-12 bg-purple-600 rounded-full flex items-center justify-center">
              <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-bold text-gray-900 mb-1">Improved Immunity</h3>
              <p class="text-gray-600">Enhanced overall wellness, better energy levels, and fewer ailments noted by devotees.</p>
            </div>
          </div>
          
          <!-- Benefit 4 -->
          <div class="flex items-start gap-4">
            <div class="flex-shrink-0 h-12 w-12 bg-orange-600 rounded-full flex items-center justify-center">
              <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
              </svg>
            </div>
            <div>
              <h3 class="text-lg font-bold text-gray-900 mb-1">Spiritual Healing</h3>
              <p class="text-gray-600">Deep sense of connection, purpose, and positive life changes experienced by participants.</p>
            </div>
          </div>
        </div>
        
        <div class="mt-8 p-6 bg-yellow-50 border-l-4 border-yellow-400 rounded-lg">
          <p class="text-sm text-gray-700">
            <strong class="text-gray-900">Note:</strong> While many devotees report health improvements, these are personal experiences and spiritual beliefs. Digital Asnaan is a religious service and should not replace medical treatment.
          </p>
        </div>
      </div>
      
      <!-- Right: Image -->
      <div class="relative">
        <div class="relative rounded-2xl overflow-hidden shadow-2xl">
          <img src="{{url('front_assets')}}/img/meditation.jpg" 
               alt="Peaceful Meditation" 
               class="w-full h-[500px] object-cover"
               onerror="this.src='https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=800&q=80'">
          <div class="absolute inset-0 bg-gradient-to-t from-green-900/60 to-transparent"></div>
          
          <!-- Floating stats -->
          <div class="absolute bottom-6 left-6 right-6 grid grid-cols-2 gap-4">
            <div class="bg-white/90 backdrop-blur-sm rounded-lg p-4">
              <div class="text-2xl font-bold text-green-600">92%</div>
              <div class="text-xs text-gray-700">Feel More Peaceful</div>
            </div>
            <div class="bg-white/90 backdrop-blur-sm rounded-lg p-4">
              <div class="text-2xl font-bold text-blue-600">78%</div>
              <div class="text-xs text-gray-700">Health Improved</div>
            </div>
          </div>
        </div>
        
        <!-- Decorative element -->
        <div class="absolute -top-6 -right-6 h-32 w-32 bg-green-200 rounded-full opacity-50 blur-3xl"></div>
        <div class="absolute -bottom-6 -left-6 h-32 w-32 bg-blue-200 rounded-full opacity-50 blur-3xl"></div>
      </div>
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
        From India to every corner of the globe, we bring the sacred Ganga to your doorstep
      </p>
    </div>
    
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
      <!-- Country 1 -->
      <div class="text-center p-6 bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇺🇸</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">United States</h3>
        <p class="text-gray-600">3,500+ devotees served</p>
      </div>
      
      <!-- Country 2 -->
      <div class="text-center p-6 bg-gradient-to-br from-green-50 to-emerald-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇬🇧</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">United Kingdom</h3>
        <p class="text-gray-600">2,100+ devotees served</p>
      </div>
      
      <!-- Country 3 -->
      <div class="text-center p-6 bg-gradient-to-br from-red-50 to-orange-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇨🇦</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Canada</h3>
        <p class="text-gray-600">1,800+ devotees served</p>
      </div>
      
      <!-- Country 4 -->
      <div class="text-center p-6 bg-gradient-to-br from-yellow-50 to-amber-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇦🇺</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Australia</h3>
        <p class="text-gray-600">1,400+ devotees served</p>
      </div>
      
      <!-- Country 5 -->
      <div class="text-center p-6 bg-gradient-to-br from-purple-50 to-pink-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇸🇬</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Singapore</h3>
        <p class="text-gray-600">900+ devotees served</p>
      </div>
      
      <!-- Country 6 -->
      <div class="text-center p-6 bg-gradient-to-br from-cyan-50 to-blue-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇦🇪</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">UAE</h3>
        <p class="text-gray-600">750+ devotees served</p>
      </div>
      
      <!-- Country 7 -->
      <div class="text-center p-6 bg-gradient-to-br from-orange-50 to-red-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇩🇪</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">Germany</h3>
        <p class="text-gray-600">600+ devotees served</p>
      </div>
      
      <!-- Country 8 -->
      <div class="text-center p-6 bg-gradient-to-br from-green-50 to-teal-50 rounded-xl hover:shadow-lg transition-shadow">
        <div class="text-4xl mb-3">🇮🇳</div>
        <h3 class="text-xl font-bold text-gray-900 mb-2">India</h3>
        <p class="text-gray-600">5,200+ devotees served</p>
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
    <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.1) 35px, rgba(255,255,255,.1) 70px);"></div>
  </div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
    <div class="text-center">
      <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">
        Ready to Receive Divine Blessings?
      </h2>
      <p class="text-xl text-orange-100 mb-8 max-w-3xl mx-auto">
        Book your Digital Asnaan today and experience the sacred power of Mother Ganga from anywhere in the world
      </p>
      
      <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
        <a href="{{ url('/book') }}" 
           class="inline-flex items-center justify-center px-10 py-5 bg-white hover:bg-gray-100 text-orange-600 font-bold rounded-lg shadow-2xl transform hover:scale-105 transition-all duration-200 text-lg">
          <span>Book Your Asnaan Now</span>
          <svg class="ml-2 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
          </svg>
        </a>
        
        <a href="https://wa.me/919999999999?text=Hello%20Digital%20Asnaan,%20I%20want%20to%20book" 
           target="_blank"
           class="inline-flex items-center justify-center px-10 py-5 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg shadow-2xl transform hover:scale-105 transition-all duration-200 text-lg">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" viewBox="0 0 24 24" fill="currentColor">
            <path d="M20.52 3.48A11.8 11.8 0 0 0 12 0C5.37 0 0 5.37 0 12c0 2.11.55 4.08 1.6 5.83L0 24l6.48-1.68A11.8 11.8 0 0 0 12 24c6.63 0 12-5.37 12-12 0-3.19-1.24-6.16-3.48-8.52zM12 21.5c-1.27 0-2.52-.2-3.68-.6l-.26-.09-3.86 1 1.03-3.75-.08-.28A9.5 9.5 0 1 1 21.5 12 9.5 9.5 0 0 1 12 21.5z"/>
          </svg>
          <span>Chat on WhatsApp</span>
        </a>
      </div>
      
      <div class="mt-8 flex flex-wrap justify-center items-center gap-6 text-orange-100">
        <div class="flex items-center gap-2">
          <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span>Instant Confirmation</span>
        </div>
        <div class="flex items-center gap-2">
          <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span>Live Video Available</span>
        </div>
        <div class="flex items-center gap-2">
          <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <span>Prasad Delivery</span>
        </div>
      </div>
    </div>
  </div>
</section>

@extends('layouts.footer')