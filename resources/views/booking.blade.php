@extends('layouts.app')

@section('title', 'Book Digital Snan - Sacred Ganga Bath Service')

@section('content')

  <!-- Hero Section -->
  <section class="relative bg-gradient-to-br from-orange-50 via-yellow-50 to-green-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
          Book Your Digital Snan
        </h1>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Book Your Digital Snan. Fill in the details below to book your digital snan (virtual dip).
        </p>
      </div>
    </div>
  </section>

  <!-- Booking Form Section -->
  <section class="py-12 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      @if (session('status'))
        <div class="mb-8 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-800">
          {{ session('status') }}
        </div>
      @endif

      @if (session('error'))
        <div class="mb-8 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-800">
          {{ session('error') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="mb-8 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-800">
          <p class="font-semibold mb-2">Please fix the following:</p>
          <ul class="list-disc list-inside text-sm space-y-1">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Process Steps -->
      <div class="mb-12">
        <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">How It Works</h2>
        <div class="grid md:grid-cols-4 gap-4">
          <div class="text-center p-4 bg-orange-50 rounded-lg">
            <div class="h-12 w-12 bg-orange-600 rounded-full flex items-center justify-center mx-auto mb-3">
              <span class="text-white font-bold text-xl">1</span>
            </div>
            <p class="text-sm font-semibold text-gray-900">Fill Form & Upload Photo</p>
          </div>
          <div class="text-center p-4 bg-blue-50 rounded-lg">
            <div class="h-12 w-12 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-3">
              <span class="text-white font-bold text-xl">2</span>
            </div>
            <p class="text-sm font-semibold text-gray-900">We Perform Sacred Bath</p>
          </div>
          <div class="text-center p-4 bg-green-50 rounded-lg">
            <div class="h-12 w-12 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-3">
              <span class="text-white font-bold text-xl">3</span>
            </div>
            <p class="text-sm font-semibold text-gray-900">Receive Video on WhatsApp</p>
          </div>
          <div class="text-center p-4 bg-purple-50 rounded-lg">
            <div class="h-12 w-12 bg-purple-600 rounded-full flex items-center justify-center mx-auto mb-3">
              <span class="text-white font-bold text-xl">4</span>
            </div>
            <p class="text-sm font-semibold text-gray-900">Optional Instagram Post</p>
          </div>
        </div>
      </div>

      <!-- Booking Form -->
      <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">

        <!-- Form Header -->
        <div class="bg-gradient-to-r from-orange-600 to-red-600 px-6 py-4">
          <h2 class="text-2xl font-bold text-white">Booking Details</h2>
          <p class="text-orange-100 text-sm">Please provide accurate information for your Digital Snan</p>
        </div>

        <form id="booking_form" action="{{ url('/book/submit') }}" method="POST" enctype="multipart/form-data"
          class="p-6 md:p-8 space-y-6">
          @csrf

          <!-- Personal Information -->
          <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900 border-b-2 border-orange-200 pb-2">
              📋 Personal Information
            </h3>

            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Your Full Name <span class="text-red-600">*</span>
                </label>
                <input type="text" name="full_name" required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                  placeholder="Enter your full name">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  WhatsApp Number <span class="text-red-600">*</span>
                </label>
                <input type="tel" name="whatsapp" required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                  placeholder="9876543210" pattern="^[0-9]{10}$" 
                    maxlength="10" inputmode="numeric" title="Please enter a valid 10-digit phone number" oninput="this.value = this.value.replace(/[^0-9]/g, '');" >
              </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Email Address <span class="text-red-600">*</span>
                </label>
                <input type="email" name="email" required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                  placeholder="your.email@example.com">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Country <span class="text-red-600">*</span>
                </label>
                <select name="country" required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                  <option value="">Select Country</option>
                  <option value="India">🇮🇳 India</option>
                  <option value="USA">🇺🇸 United States</option>
                  <option value="UK">🇬🇧 United Kingdom</option>
                  <option value="Canada">🇨🇦 Canada</option>
                  <option value="Australia">🇦🇺 Australia</option>
                  <option value="UAE">🇦🇪 UAE</option>
                  <option value="Singapore">🇸🇬 Singapore</option>
                  <option value="Other">🌍 Other</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Asnaan Details -->
          <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900 border-b-2 border-orange-200 pb-2">
              🙏 Snan Details
            </h3>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Who is this Snan for? <span class="text-red-600">*</span>
              </label>
              <select name="asnaan_for" id="asnaan_for" required
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                <option value="">Select Option</option>
                <option value="myself">For Myself</option>
                <option value="friend">For a Friend</option>
                <option value="relative">For a Relative/Family Member</option>
                <option value="other">For Someone Else</option>
              </select>
            </div>

            <!-- Guidelines Section -->
            <div class="bg-amber-50 border-2 border-amber-400 rounded-lg p-5 shadow-sm">
              <h4 class="font-bold text-gray-900 mb-3 flex items-center gap-2 text-base">
                <span class="text-2xl">⚠️</span> Important Guidelines - Please Read Carefully
              </h4>
              <ul class="space-y-2 text-sm text-gray-800 mb-4 ml-2">
                <li class="flex items-start gap-2">
                  <span class="text-red-600 font-bold text-lg">✗</span>
                  <span>Snan would <strong>NOT</strong> be done for the purpose of finding suitable match for
                    marriage.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-red-600 font-bold text-lg">✗</span>
                  <span>Snan would <strong>NOT</strong> be done for the purpose of finding
                    boyfriend/girlfriend/huzz/rizz.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-red-600 font-bold text-lg">✗</span>
                  <span>Snan would <strong>NOT</strong> be done for early marriage or for getting married soon.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-green-600 font-bold text-lg">✓</span>
                  <span><strong>However</strong>, if the marriage is <strong>already fixed</strong> with a person, then
                    the snan can be done for the would-be-couple.</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-green-600 font-bold text-lg">✓</span>
                  <span>If the engagement has <strong>already been fixed</strong>, then the snan can be done for the
                    would-be-couple.</span>
                </li>
              </ul>
              <button type="button" id="acknowledge_btn"
                class="w-full bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 px-6 rounded-lg transition-all transform hover:scale-105 active:scale-95">
                ✋ I Understand and Agree to These Guidelines
              </button>
            </div>
            <div id="form_start"></div>
            <br>
            <!-- Remaining Fields (Initially Disabled) -->
            <div id="remaining_fields">
              <div id="person_name_field" style="display:none;">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Person's Full Name <span class="text-red-600">*</span>
                </label>
                <input type="text" name="person_name" id="person_name"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                  placeholder="Enter the person's name">
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Purpose/Reason for Snan <span class="text-red-600">*</span>
                </label>
                <select name="purpose" id="purpose" required
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                  <option value="">Select Purpose</option>
                  <option value="birthday">Birthday Wishes 🎂</option>
                  <option value="exam">Best of Luck for Exams 📚</option>
                  <option value="health">Health & Well-being 💚</option>
                  <option value="spiritual">Spiritual Purification 🕉️</option>
                  <option value="success">Success & Prosperity 🌟</option>
                  <option value="marriage">Marriage/Anniversary 💑</option>
                  <option value="new_job">New Job/Business 💼</option>
                  <option value="general">General Blessings 🙏</option>
                  <option value="other">Other (Please Specify)</option>
                </select>
              </div>

              <div id="other_purpose_field" style="display:none;">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Please Specify Purpose <span class="text-red-600">*</span>
                </label>
                <input type="text" name="other_purpose" id="other_purpose"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                  placeholder="Enter your specific purpose">
              </div>

              <div id="birthday_date_field" style="display:none;">
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Birthday Date <span class="text-red-600">*</span>
                </label>
                <input type="date" name="birthday_date" id="birthday_date"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                <p class="text-xs text-gray-500 mt-1">⏰ We can perform the Snan before the actual date and post on
                  Instagram on the birthday</p>
              </div>

              <div>
               <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Additional Message/Prayer (Optional)
                </label>
                <textarea name="additional_message" id="additional_message" rows="3" maxlength="200"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                  placeholder="Inappropriate words/phrases/sentences in the message submitted by you will be left out/not spoken by Deepak Goel while doing snan. Please be ready for it. What is inappropriate is sole discretion of Deepak Goel"></textarea>
                <p id="char_count" class="text-xs text-gray-500 mt-1">0 / 200 characters</p>

              </div>
            </div>
          </div>


          <!-- Photo Upload -->
          <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900 border-b-2 border-orange-200 pb-2">
              📸 Photo Upload
            </h3>

            <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-lg">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                      clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="ml-3">
                  <h4 class="text-sm font-semibold text-blue-800">Photo Guidelines:</h4>
                  <ul class="text-xs text-blue-700 mt-1 space-y-1">
                    <li>• Upload a clear, appropriate photo</li>
                    <li>• Photo should be respectful and suitable for religious ritual</li>
                    <li>• We may ask you to change the photo if not appropriate</li>
                    <li>• Dont submit photo of your pet animals. Snan will not not be done of any animal</li>
                    <li>• Accepted formats: JPG, PNG, JPEG (Max 5MB)</li>
                  </ul>
                </div>
              </div>
            </div>

            <div>
              <label for="photo_upload" class="block text-sm font-semibold text-gray-700 mb-2">
                Upload Photo <span class="text-red-600">*</span>
              </label>

              <p class="text-xs text-gray-500 mb-3">
                Choose a single photo from your device (or drag & drop). Works on desktop and mobile gallery/camera roll.
              </p>

              <div id="photo_drop_zone"
                class="mt-1 flex flex-col items-center justify-center gap-3 px-6 pt-5 pb-6 border-2 border-dashed border-gray-300 rounded-lg hover:border-orange-400 transition-colors text-center">
                <svg class="h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                  <path
                    d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

                <input id="photo_upload" name="photo" type="file"
                  accept="image/jpeg,image/png,image/jpg,image/webp,image/heic,image/heif" required
                  class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-600 hover:file:bg-orange-100 cursor-pointer" />

                <p id="photo_file_name" class="text-xs text-gray-500">No file chosen yet.</p>
              </div>

              <div id="photo_preview" class="mt-4 hidden">
                <div class="flex items-center justify-between mb-2">
                  <p class="text-sm font-semibold text-gray-700">Preview:</p>
                  <button type="button" id="photo_clear" class="text-xs font-semibold text-red-600 hover:text-red-700">
                    Remove photo
                  </button>
                </div>
                <img id="preview_image" src="" alt="Preview" class="max-w-xs rounded-lg shadow-md">
              </div>
            </div>
          </div>

          <!-- Privacy & Instagram Options -->
          <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900 border-b-2 border-orange-200 pb-2">
              🔒 Privacy & Sharing Options
            </h3>

            <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-lg">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-yellow-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                      clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="ml-3">
                  <p class="text-sm text-yellow-800">
                    <strong>Important:</strong> Please read the following options carefully before submitting
                  </p>
                </div>
              </div>
            </div>

            <div class="space-y-3">
                
                
              <div  class="flex items-start">
                <div class="flex items-center h-5">
                  <input id="post_instagram" name="post_instagram" type="checkbox" value="1"
                    class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                </div>
                <div class="ml-3">
                  <label for="post_instagram" class="font-medium text-gray-700">
                    Post Video on Instagram Account
                  </label>
                  <p class="text-sm text-gray-500">Your Snan video will be shared on our Instagram</p>
                </div>
              </div>
              
              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input id="reveal_name" name="reveal_name" type="checkbox" value="1"
                    class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                </div>
                <div class="ml-3">
                  <label for="reveal_name" class="font-medium text-gray-700">
                    Reveal My Name to Deepak Goel for Instagram Post (Digital Snan Guru)
                  </label>
                  <p class="text-sm text-gray-500">If unchecked, your identity will remain anonymous</p>
                </div>
              </div>


            </div>

            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-lg">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                      clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="ml-3">
                  <h4 class="text-sm font-semibold text-red-800">Instagram Post Deletion Policy:</h4>
                  <p class="text-sm text-red-700 mt-1">
                    If you want the Instagram reel deleted after posting, there will be an additional charge of ₹200.
                    Please consider this before checking the Instagram option.
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Posting Video Date -->
          <div id="preferred_section" class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900 border-b-2 border-orange-200 pb-2">
              📅 Posting Video On Instagram
            </h3>

            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Preferred Date for Posting <span class="text-red-600">*</span>
                </label>
                <input type="date" name="preferred_date" min="{{ date('Y-m-d', strtotime('+2 day')) }}"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                <p class="text-xs text-gray-500 mt-1">Leave blank for earliest available date</p>
              </div>

              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Preferred Time
                </label>
                <select name="preferred_time"
                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
                  <option value="">Any Time</option>
                  <option value="morning">Morning (6 AM - 10 AM)</option>
                  <option value="afternoon">Afternoon (12 PM - 4 PM)</option>
                  <option value="evening">Evening (5 PM - 7 PM)</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Terms & Conditions -->
          <!--<div class="space-y-4">-->
          <!--  <div class="flex items-start">-->
          <!--    <div class="flex items-center h-5">-->
          <!--      <input id="terms" name="terms" type="checkbox" required-->
          <!--        class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">-->
          <!--    </div>-->
          <!--    <div class="ml-3">-->
          <!--      <label for="terms" class="font-medium text-gray-700">-->
          <!--        I agree to the Terms & Conditions <span class="text-red-600">*</span>-->
          <!--      </label>-->
          <!--      <p class="text-sm text-gray-500">-->
          <!--        I understand that the photo must be appropriate, and I consent to the service being performed according-->
          <!--        to the options selected above.-->
          <!--      </p>-->
          <!--    </div>-->
          <!--  </div> -->
          <!--</div>-->
          
          <div class="space-y-4">
             <!--Attention-Grabbing Alert Box -->
            <div
              class="bg-gradient-to-r from-orange-50 via-red-50 to-orange-50 border-2 border-orange-400 rounded-xl p-5 shadow-lg">
              <div class="flex items-start gap-4">
                <div class="flex-shrink-0">
                   <!--Animated Alert Icon -->
                  <div class="relative">
                    <svg class="h-8 w-8 text-orange-600 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd"
                        d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                        clip-rule="evenodd" />
                    </svg>
                    <span class="absolute -top-1 -right-1 flex h-3 w-3">
                      <span
                        class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-red-500"></span>
                    </span>
                  </div>
                </div>

                <div class="flex-1">
                  <h4 class="text-lg font-bold text-gray-900 mb-2 flex items-center gap-2">
                   Action Required
                  </h4>
                  <p class="text-sm text-gray-800 mb-3 leading-relaxed">
                    Before submitting your booking, you <strong class="text-red-600">MUST</strong> read and accept our
                    Terms & Conditions.
                    Click the button below to review all 7 important terms.
                  </p>

                   <!--Prominent CTA Button -->
                  <button type="button" id="open_terms_modal"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white font-bold rounded-lg shadow-lg hover:from-orange-700 hover:to-red-700 transform hover:scale-105 transition-all duration-200">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Read Terms & Conditions (Required)
                  </button>
                </div>
              </div>
            </div>

             <!--Terms Accepted Confirmation (Hidden by Default) -->
            <div id="terms_accepted_display" class="hidden">
              <div
                class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-500 rounded-xl p-5 shadow-lg animate-slideIn">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-3">
                    <div class="flex-shrink-0">
                      <div class="h-10 w-10 bg-green-500 rounded-full flex items-center justify-center">
                        <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                          <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                        </svg>
                      </div>
                    </div>
                    <div>
                      <p class="text-lg font-bold text-green-800">✓ Terms & Conditions Accepted</p>
                      <p class="text-sm text-green-700">You can now proceed with your booking</p>
                    </div>
                  </div>
                  <button type="button" id="review_terms"
                    class="px-4 py-2 text-sm font-semibold text-green-700 bg-green-100 rounded-lg hover:bg-green-200 transition-colors border border-green-300">
                    📄 Review Again
                  </button>
                </div>
              </div>
            </div>

             Not Accepted Warning (Shows when trying to submit without accepting) 
            <div id="terms_warning" class="hidden">
              <div class="bg-red-50 border-2 border-red-400 rounded-xl p-4 shadow-md">
                <div class="flex items-start gap-3">
                  <svg class="h-6 w-6 text-red-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                      clip-rule="evenodd" />
                  </svg>
                  <div>
                    <p class="font-bold text-red-800 text-sm">Terms & Conditions Not Accepted</p>
                    <p class="text-sm text-red-700 mt-1">Please read and accept the Terms & Conditions before submitting
                      your booking.</p>
                  </div>
                </div>
              </div>
            </div>

            <input type="hidden" id="terms_accepted" name="terms_accepted" value="0">
          </div>

          <style>
            @keyframes slideIn {
              from {
                opacity: 0;
                transform: translateY(-10px);
              }

              to {
                opacity: 1;
                transform: translateY(0);
              }
            }

            .animate-slideIn {
              animation: slideIn 0.4s ease-out;
            }
          </style>

          <input type="hidden" id="terms_accepted" name="terms_accepted" value="0">
      </div>
          
          
          <!-- Dynamic Price Box -->
          <div id="price_box" class="mb-6 p-4 bg-orange-50 border border-orange-300 rounded-lg text-center">
            <p class="text-lg font-bold text-gray-900">
              Total Amount: ₹<span id="total_price">60</span>
            </p>
            <p class="text-sm text-gray-600 mt-1">
              (₹60 for standard Digital Snan)
            </p>
          </div>

          <!-- Submit Button -->
          <div class="pt-6 border-t border-gray-200">
            <button id="submit_btn" type="button" disabled
              class="w-full bg-gradient-to-r from-gray-400 to-gray-500 text-white font-bold py-4 px-6 rounded-lg shadow-lg transition-all duration-200 flex items-center justify-center gap-2 cursor-not-allowed opacity-60">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              <span>Submit Booking Request</span>
            </button>

            <p class="text-center text-sm text-gray-500 mt-4">
              📱 You will receive confirmation of payment on mail-Id
            </p>
          </div>
        </form>
      </div>
    </div>
    
     Terms & Conditions Modal 
          <div id="terms_modal"
            class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
        
              <div class="bg-gradient-to-r from-orange-600 to-red-600 px-6 py-4">
                <h3 class="text-2xl font-bold text-white">Terms & Conditions</h3>
                <p class="text-orange-100 text-sm mt-1">Please read carefully before proceeding</p>
              </div>

         
              <div class="p-6 overflow-y-auto max-h-[60vh]">
                <div class="space-y-4">
                  <div class="flex items-start gap-3">
                    <span
                      class="flex-shrink-0 w-7 h-7 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-sm">1</span>
                    <p class="text-gray-700 text-sm pt-1">
                      <strong>Video Delivery:</strong> The video will be delivered through whatsapp number provided by you
                      in
                      24-25 hours after booking. If the number is incorrect, no video will be provided and money will not
                      be refunded.
                    </p>
                  </div>

                  <div class="flex items-start gap-3">
                    <span
                      class="flex-shrink-0 w-7 h-7 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-sm">2</span>
                    <p class="text-gray-700 text-sm pt-1">
                      <strong>Discretion:</strong> Right to refusal to do snan for a particular photo is reserved by
                      Deepak Goel.
                    </p>
                  </div>

                  <div class="flex items-start gap-3">
                    <span
                      class="flex-shrink-0 w-7 h-7 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-sm">3</span>
                    <p class="text-gray-700 text-sm pt-1">
                      <strong>Pronounciation:</strong> Precise pronunciation of the name/names of the people in the photo
                      is not guaranteed.
                    </p>
                  </div>

                  <div class="flex items-start gap-3">
                    <span
                      class="flex-shrink-0 w-7 h-7 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-sm">4</span>
                    <p class="text-gray-700 text-sm pt-1">
                      <strong>Restrictions:</strong> If you put any adjective/adverb/fun word before or after the names of the people
                      in the photo, such words would not be spoken by Deepak Goel.
                    </p>
                  </div>

                  <div class="flex items-start gap-3">
                    <span
                      class="flex-shrink-0 w-7 h-7 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-sm">5</span>
                    <p class="text-gray-700 text-sm pt-1">
                      <strong>Ineligibility:</strong> If you put photo or any organisation/business/NGO in the
                      website, snan would not be done and money will not be refunded.
                    </p>
                  </div>

                  <div class="flex items-start gap-3">
                    <span
                      class="flex-shrink-0 w-7 h-7 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-sm">6</span>
                    <p class="text-gray-700 text-sm pt-1">
                      <strong>Group:</strong> If you have a group photo, no group name will be allowed. You can
                      put “Abhishek and friends”, for example, if one of the people in the photo is Abhishek. If you put
                      group name, snan would not be done and money would not be refunded.
                    </p>
                  </div>

                  <div class="flex items-start gap-3">
                    <span
                      class="flex-shrink-0 w-7 h-7 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center font-bold text-sm">7</span>
                    <p class="text-gray-700 text-sm pt-1">
                      <strong>Nonrefundable:</strong> If the service is booked here and later cancelled by you, no
                      money would be refunded.
                    </p>
                  </div>
                </div>
              </div>

       
              <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex gap-3">
                <button type="button" id="decline_terms"
                  class="flex-1 px-4 py-3 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:bg-gray-100 transition-colors">
                  Decline
                </button>
                <button type="button" id="accept_terms"
                  class="flex-1 px-4 py-3 bg-gradient-to-r from-orange-600 to-red-600 text-white font-bold rounded-lg hover:from-orange-700 hover:to-red-700 transition-all transform hover:scale-105">
                  I Agree & Accept
                </button>
              </div>
            </div>
          </div>
  </section>
  
    <script>
       document.addEventListener("DOMContentLoaded", function () {
      const checkbox = document.getElementById('post_instagram');
      const section = document.getElementById('preferred_section');
      const preferredDateInput = document.querySelector('input[name="preferred_date"]');

      // Initial state
      section.classList.toggle('hidden', !checkbox.checked);
      preferredDateInput.required = checkbox.checked; // Set initial required state

      // Toggle on checkbox change
      checkbox.addEventListener('change', function () {
        section.classList.toggle('hidden', !this.checked);
        preferredDateInput.required = this.checked; // Make date required if checked
      });
    });

  </script>
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const instaCheckbox = document.getElementById("post_instagram");
      const totalPrice = document.getElementById("total_price");
      const priceBox = document.getElementById("price_box");

      function updatePrice() {
        if (instaCheckbox.checked) {
          totalPrice.textContent = "460";
          priceBox.innerHTML = `
                          <p class="text-lg font-bold text-gray-900">
                              Total Amount: ₹460
                          </p>
                          <p class="text-sm text-gray-700 mt-1 font-semibold">
                              Includes Instagram Posting Charge (₹400 extra)
                          </p>
                      `;
        } else {
          totalPrice.textContent = "60";
          priceBox.innerHTML = `
                          <p class="text-lg font-bold text-gray-900">
                              Total Amount: ₹60
                          </p>
                          <p class="text-sm text-gray-600 mt-1">
                              Standard Digital Asnaan Price
                          </p>
                      `;
        }
      }

      instaCheckbox.addEventListener("change", updatePrice);
    });
  </script>


  <!-- JavaScript for Guidelines -->

  <script>
  document.addEventListener('DOMContentLoaded', () => {
    const acknowledgeBtn = document.getElementById('acknowledge_btn');
    const remainingFields = document.getElementById('remaining_fields');
    const formStart = document.getElementById('form_start');
    const allInputs = remainingFields.querySelectorAll('input, select, textarea');

    // Initially disable all fields
    allInputs.forEach(input => input.disabled = true);
    remainingFields.style.opacity = '0.4';
    remainingFields.style.pointerEvents = 'none';

    // Handle acknowledgment button
    acknowledgeBtn.addEventListener('click', () => {
      // Enable all fields
      allInputs.forEach(input => input.disabled = false);
      remainingFields.style.opacity = '1';
      remainingFields.style.pointerEvents = 'auto';

      // Change button appearance
      acknowledgeBtn.innerHTML = '✅ Guidelines Acknowledged';
      acknowledgeBtn.classList.remove('bg-orange-600', 'hover:bg-orange-700');
      acknowledgeBtn.classList.add('bg-green-600', 'cursor-not-allowed');
      acknowledgeBtn.disabled = true;

      // Smooth scroll to start of the remaining fields
      setTimeout(() => {
        const yOffset = -20; // adjust if needed
        const y = formStart.getBoundingClientRect().top + window.pageYOffset + yOffset;
        window.scrollTo({ top: y, behavior: 'smooth' });

        // Auto-focus the first visible input/select/textarea
        for (let input of allInputs) {
          if (input.offsetParent !== null) { // check if visible
            input.focus();
            break;
          }
        }
      }, 150); // small delay for layout to settle
    });

    // Show/hide person name field
    document.getElementById('asnaan_for').addEventListener('change', function() {
      const personNameField = document.getElementById('person_name_field');
      const personNameInput = document.getElementById('person_name');
      if (this.value !== 'myself' && this.value !== '') {
        personNameField.style.display = 'block';
        personNameInput.required = true;
      } else {
        personNameField.style.display = 'none';
        personNameInput.required = false;
        personNameInput.value = '';
      }
    });

    // Show/hide other purpose and birthday fields
    document.getElementById('purpose').addEventListener('change', function() {
      const otherPurposeField = document.getElementById('other_purpose_field');
      const otherPurposeInput = document.getElementById('other_purpose');
      const birthdayDateField = document.getElementById('birthday_date_field');
      const birthdayDateInput = document.getElementById('birthday_date');

      if (this.value === 'other') {
        otherPurposeField.style.display = 'block';
        otherPurposeInput.required = true;
      } else {
        otherPurposeField.style.display = 'none';
        otherPurposeInput.required = false;
        otherPurposeInput.value = '';
      }

      if (this.value === 'birthday') {
        birthdayDateField.style.display = 'block';
        birthdayDateInput.required = true;
      } else {
        birthdayDateField.style.display = 'none';
        birthdayDateInput.required = false;
        birthdayDateInput.value = '';
      }
    });
  });
</script>



  <!-- JavaScript for Dynamic Fields -->
 <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Get form and button references at the top
      const bookingForm = document.getElementById('booking_form');
      const submitBtn = document.getElementById('submit_btn');

      // Terms & Conditions Modal Logic
      const termsModal = document.getElementById('terms_modal');
      const openTermsBtn = document.getElementById('open_terms_modal');
      const acceptTermsBtn = document.getElementById('accept_terms');
      const declineTermsBtn = document.getElementById('decline_terms');
      const reviewTermsBtn = document.getElementById('review_terms');
      const termsAcceptedInput = document.getElementById('terms_accepted');
      const termsAcceptedDisplay = document.getElementById('terms_accepted_display');
      const termsWarning = document.getElementById('terms_warning');

      // Show/hide person name field based on "asnaan for" selection
      const asnaanForSelect = document.getElementById('asnaan_for');
      const personNameField = document.getElementById('person_name_field');

      asnaanForSelect.addEventListener('change', function () {
        if (this.value === 'myself') {
          personNameField.style.display = 'none';
          personNameField.querySelector('input').removeAttribute('required');
        } else if (this.value !== '') {
          personNameField.style.display = 'block';
          personNameField.querySelector('input').setAttribute('required', 'required');
        }
      });

      // Show/hide other purpose field
      const purposeSelect = document.getElementById('purpose');
      const otherPurposeField = document.getElementById('other_purpose_field');
      const birthdayDateField = document.getElementById('birthday_date_field');

      const triggerPurposeChange = () => {
        if (purposeSelect.value === 'other') {
          otherPurposeField.style.display = 'block';
          otherPurposeField.querySelector('input').setAttribute('required', 'required');
        } else {
          otherPurposeField.style.display = 'none';
          otherPurposeField.querySelector('input').removeAttribute('required');
        }

        if (purposeSelect.value === 'birthday') {
          birthdayDateField.style.display = 'block';
          birthdayDateField.querySelector('input').setAttribute('required', 'required');
        } else {
          birthdayDateField.style.display = 'none';
          birthdayDateField.querySelector('input').removeAttribute('required');
        }
      };

      purposeSelect.addEventListener('change', triggerPurposeChange);

      // Photo preview
      const photoUpload = document.getElementById('photo_upload');
      const photoPreview = document.getElementById('photo_preview');
      const previewImage = document.getElementById('preview_image');
      const photoFileName = document.getElementById('photo_file_name');
      const photoDropZone = document.getElementById('photo_drop_zone');
      const photoClear = document.getElementById('photo_clear');

      const resetPhotoState = () => {
        photoUpload.value = '';
        previewImage.src = '';
        photoPreview.classList.add('hidden');
        photoFileName.textContent = 'No file chosen yet.';
      };

      const showPreview = (file) => {
        if (!file) {
          resetPhotoState();
          return;
        }

        if (!file.type.startsWith('image/')) {
          alert('Please select a valid image file.');
          resetPhotoState();
          return;
        }

        photoFileName.textContent = `Selected: ${file.name}`;

        const reader = new FileReader();
        reader.onload = function (e) {
          previewImage.src = e.target.result;
          photoPreview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
      };

      photoUpload?.addEventListener('change', function (e) {
        const file = e.target.files?.[0];
        showPreview(file);
      });

      photoClear?.addEventListener('click', () => {
        resetPhotoState();
      });

      if (photoDropZone) {
        ['dragenter', 'dragover'].forEach(evt => {
          photoDropZone.addEventListener(evt, (e) => {
            e.preventDefault();
            e.stopPropagation();
            photoDropZone.classList.add('border-orange-400', 'bg-orange-50/30');
          });
        });

        ['dragleave', 'drop'].forEach(evt => {
          photoDropZone.addEventListener(evt, (e) => {
            e.preventDefault();
            e.stopPropagation();
            photoDropZone.classList.remove('border-orange-400', 'bg-orange-50/30');
          });
        });

        photoDropZone.addEventListener('drop', (e) => {
          const file = e.dataTransfer.files?.[0];
          if (!file) {
            resetPhotoState();
            return;
          }

          const dataTransfer = new DataTransfer();
          dataTransfer.items.add(file);
          photoUpload.files = dataTransfer.files;
          showPreview(file);
        });
      }

      asnaanForSelect.dispatchEvent(new Event('change'));
      triggerPurposeChange();

      // ============= TERMS & CONDITIONS MODAL =============

      // Open modal
      openTermsBtn?.addEventListener('click', () => {
        termsModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        termsWarning?.classList.add('hidden');
      });

      // Review terms again
      reviewTermsBtn?.addEventListener('click', () => {
        termsModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      });

      // Accept terms
      acceptTermsBtn?.addEventListener('click', () => {
        termsAcceptedInput.value = '1';
        termsAcceptedDisplay.classList.remove('hidden');
        termsWarning?.classList.add('hidden');
        termsModal.classList.add('hidden');
        document.body.style.overflow = '';
        updateSubmitButtonState();

        // Scroll to confirmation
        setTimeout(() => {
          termsAcceptedDisplay.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }, 100);
      });

      // Decline terms
      declineTermsBtn?.addEventListener('click', () => {
        termsAcceptedInput.value = '0';
        termsAcceptedDisplay.classList.add('hidden');
        termsModal.classList.add('hidden');
        document.body.style.overflow = '';
        updateSubmitButtonState();
      });

      // Close modal on outside click
      termsModal?.addEventListener('click', (e) => {
        if (e.target === termsModal) {
          termsModal.classList.add('hidden');
          document.body.style.overflow = '';
        }
      });

      // Update submit button state based on terms acceptance
      function updateSubmitButtonState() {
        if (termsAcceptedInput.value === '1') {
          submitBtn.disabled = false;
          submitBtn.classList.remove('from-gray-400', 'to-gray-500', 'cursor-not-allowed', 'opacity-60');
          submitBtn.classList.add('from-orange-600', 'to-red-600', 'hover:from-orange-700', 'hover:to-red-700', 'transform', 'hover:scale-105');
        } else {
          submitBtn.disabled = true;
          submitBtn.classList.remove('from-orange-600', 'to-red-600', 'hover:from-orange-700', 'hover:to-red-700', 'transform', 'hover:scale-105');
          submitBtn.classList.add('from-gray-400', 'to-gray-500', 'cursor-not-allowed', 'opacity-60');
        }
      }

      // Initial state
      updateSubmitButtonState();

      // ============= FORM SUBMISSION =============

      // Prevent default form submission
      bookingForm?.addEventListener('submit', function (e) {
        e.preventDefault();
      });

      // Handle submit button click
      submitBtn?.addEventListener('click', async function (e) {
        e.preventDefault();

        // Check if terms are accepted FIRST
        if (termsAcceptedInput.value !== '1') {
          termsWarning?.classList.remove('hidden');
          setTimeout(() => {
            termsWarning?.scrollIntoView({ behavior: 'smooth', block: 'center' });
          }, 100);
          setTimeout(() => {
            termsWarning?.classList.add('hidden');
          }, 5000);
          return;
        }

        // Validate form
        if (!bookingForm.checkValidity()) {
          bookingForm.reportValidity();
          return;
        }

        // Disable button and show loading
        submitBtn.disabled = true;
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = `
        <svg class="animate-spin h-5 w-5 mr-3 inline-block" viewBox="0 0 24 24">
          <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
          <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
        </svg>
        <span>Processing...</span>
      `;

        try {
          // Create FormData
          const formData = new FormData(bookingForm);

          // Send AJAX request to create order
          const response = await fetch(bookingForm.action, {
            method: "POST",
            body: formData,
            headers: {
              'X-Requested-With': 'XMLHttpRequest',
              'Accept': 'application/json'
            }
          });

          const data = await response.json();

          if (!response.ok || !data.redirect_url) {
            throw new Error(data.message || 'Something went wrong! Please try again.');
          }

          // Redirect to payment page
          window.location.href = data.redirect_url;

        } catch (error) {
          console.error('Submission error:', error);
          alert(error.message || 'An error occurred. Please try again.');
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalText;
          updateSubmitButtonState();
        }
      });
    });
  </script>

<!--//live character count-->
<script>
  const textarea = document.getElementById('additional_message');
  const charCount = document.getElementById('char_count');
  const maxChars = 200;

  textarea.addEventListener('input', () => {
    const currentLength = textarea.value.length;
    charCount.textContent = `${currentLength} / ${maxChars} characters`;
    
    // Optional: prevent typing beyond max
    if (currentLength > maxChars) {
      textarea.value = textarea.value.slice(0, maxChars);
    }
  });
</script>


@endsection