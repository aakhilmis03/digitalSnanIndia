@extends('layouts.app')

@section('title', 'Book Digital Asnaan - Sacred Ganga Bath Service')

@section('content')

  <!-- Hero Section -->
  <section class="relative bg-gradient-to-br from-orange-50 via-yellow-50 to-green-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center">
        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
          Book Your Digital Asnaan
        </h1>
        <p class="text-lg text-gray-600 max-w-3xl mx-auto">
          Fill in the details below to book your sacred Ganga bath at Har Ki Pauri, Haridwar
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
          <p class="text-orange-100 text-sm">Please provide accurate information for your Digital Asnaan</p>
        </div>

        <form action="{{ url('/book/submit') }}" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 space-y-6">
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
                  placeholder="+91 9876543210">
              </div>
            </div>

            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Email Address
                </label>
                <input type="email" name="email"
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
              🙏 Asnaan Details
            </h3>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Who is this Asnaan for? <span class="text-red-600">*</span>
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

            <div id="person_name_field" style="display:none;">
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Person's Full Name <span class="text-red-600">*</span>
              </label>
              <input type="text" name="person_name"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                placeholder="Enter the person's name">
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Purpose/Reason for Asnaan <span class="text-red-600">*</span>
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
              <input type="text" name="other_purpose"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                placeholder="Enter your specific purpose">
            </div>

            <div id="birthday_date_field" style="display:none;">
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Birthday Date <span class="text-red-600">*</span>
              </label>
              <input type="date" name="birthday_date"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors">
              <p class="text-xs text-gray-500 mt-1">⏰ We can perform the Asnaan before the actual date and post on
                Instagram on the birthday</p>
            </div>

            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-2">
                Additional Message/Prayer (Optional)
              </label>
              <textarea name="additional_message" rows="3"
                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition-colors"
                placeholder="Any specific prayers or messages you'd like to include..."></textarea>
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
              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input id="reveal_name" name="reveal_name" type="checkbox" value="1"
                    class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                </div>
                <div class="ml-3">
                  <label for="reveal_name" class="font-medium text-gray-700">
                    Reveal My Name to Deepak Goel (Digital Snan Guru)
                  </label>
                  <p class="text-sm text-gray-500">If unchecked, your identity will remain anonymous</p>
                </div>
              </div>

              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input id="post_instagram" name="post_instagram" type="checkbox" value="1"
                    class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
                </div>
                <div class="ml-3">
                  <label for="post_instagram" class="font-medium text-gray-700">
                    Post Video on Instagram Account
                  </label>
                  <p class="text-sm text-gray-500">Your Asnaan video will be shared on our Instagram</p>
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

          <!-- Preferred Date -->
          <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900 border-b-2 border-orange-200 pb-2">
              📅 Preferred Date & Time
            </h3>

            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                  Preferred Date for Asnaan
                </label>
                <input type="date" name="preferred_date" min="{{ date('Y-m-d') }}"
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
          <div class="space-y-4">
            <div class="flex items-start">
              <div class="flex items-center h-5">
                <input id="terms" name="terms" type="checkbox" required
                  class="h-4 w-4 text-orange-600 focus:ring-orange-500 border-gray-300 rounded">
              </div>
              <div class="ml-3">
                <label for="terms" class="font-medium text-gray-700">
                  I agree to the Terms & Conditions <span class="text-red-600">*</span>
                </label>
                <p class="text-sm text-gray-500">
                  I understand that the photo must be appropriate, and I consent to the service being performed according
                  to the options selected above.
                </p>
              </div>
            </div>
          </div>
          <!-- Dynamic Price Box -->
          <div id="price_box" class="mb-6 p-4 bg-orange-50 border border-orange-300 rounded-lg text-center">
            <p class="text-lg font-bold text-gray-900">
              Total Amount: ₹<span id="total_price">60</span>
            </p>
            <p class="text-sm text-gray-600 mt-1">
              (₹60 for standard Digital Asnaan)
            </p>
          </div>

          <!-- Submit Button -->
          <div class="pt-6 border-t border-gray-200">
            <button id="submit_btn" type="submit" disabled
              class="w-full bg-gradient-to-r from-gray-400 to-gray-500 text-white font-bold py-4 px-6 rounded-lg shadow-lg transition-all duration-200 flex items-center justify-center gap-2 cursor-not-allowed opacity-60">
              <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
              <span>Submit Booking Request</span>
            </button>

            <p class="text-center text-sm text-gray-500 mt-4">
              📱 You will receive confirmation on WhatsApp within 24 hours
            </p>
          </div>
        </form>
      </div>

      <!-- Contact Alternative -->
      <div class="mt-12 text-center">
        <p class="text-gray-600 mb-4">Prefer to book via WhatsApp directly?</p>
        <a href="https://wa.me/919999999999?text=Hello%2C%20I%20want%20to%20book%20a%20Digital%20Asnaan" target="_blank"
          class="inline-flex items-center justify-center px-8 py-4 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg shadow-lg transition-all duration-200">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" viewBox="0 0 24 24" fill="currentColor">
            <path
              d="M20.52 3.48A11.8 11.8 0 0 0 12 0C5.37 0 0 5.37 0 12c0 2.11.55 4.08 1.6 5.83L0 24l6.48-1.68A11.8 11.8 0 0 0 12 24c6.63 0 12-5.37 12-12 0-3.19-1.24-6.16-3.48-8.52zM12 21.5c-1.27 0-2.52-.2-3.68-.6l-.26-.09-3.86 1 1.03-3.75-.08-.28A9.5 9.5 0 1 1 21.5 12 9.5 9.5 0 0 1 12 21.5z" />
          </svg>
          Contact via WhatsApp
        </a>
      </div>
    </div>
  </section>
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

  <!-- JavaScript for Dynamic Fields -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {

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
        // Handle "other" purpose
        if (purposeSelect.value === 'other') {
          otherPurposeField.style.display = 'block';
          otherPurposeField.querySelector('input').setAttribute('required', 'required');
        } else {
          otherPurposeField.style.display = 'none';
          otherPurposeField.querySelector('input').removeAttribute('required');
        }

        // Handle birthday purpose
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

      // Enable/disable submit button based on terms checkbox
      const termsCheckbox = document.getElementById('terms');
      const submitBtn = document.getElementById('submit_btn');

      const updateSubmitButton = () => {
        if (termsCheckbox.checked) {
          submitBtn.disabled = false;
          submitBtn.classList.remove('from-gray-400', 'to-gray-500', 'cursor-not-allowed', 'opacity-60');
          submitBtn.classList.add('from-orange-600', 'to-red-600', 'hover:from-orange-700', 'hover:to-red-700', 'transform', 'hover:scale-105');
        } else {
          submitBtn.disabled = true;
          submitBtn.classList.remove('from-orange-600', 'to-red-600', 'hover:from-orange-700', 'hover:to-red-700', 'transform', 'hover:scale-105');
          submitBtn.classList.add('from-gray-400', 'to-gray-500', 'cursor-not-allowed', 'opacity-60');
        }
      };

      termsCheckbox?.addEventListener('change', updateSubmitButton);
      updateSubmitButton(); // Initial state
    });
  </script>

@endsection