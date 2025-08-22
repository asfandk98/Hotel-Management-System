<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />

    <title>@yield('title', 'Arlux Hotel')</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" />

    <!-- Swiper CSS (version 10 only) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" />

    <!-- Flatpickr CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" />

    <!-- Your Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
</head>
<body style="background-color: #0d0d0d; color: #fff;">
    @include('partials.topbar')
    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Flatpickr JS -->
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    <!-- Custom JS -->
    <script src="{{ asset('assets/js/script.js') }}"></script>

    <!-- Initialization Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Flatpickr date pickers
            flatpickr("#checkin", { dateFormat: "m/d/Y" });
            flatpickr("#checkout", { dateFormat: "m/d/Y" });

            // Swiper for Special Offers section
            const swiper = new Swiper('.specialOffers', {
                slidesPerView: 1,
                spaceBetween: 30,
                loop: true,
                autoplay: {
                    delay: 5000,
                    disableOnInteraction: false,
                },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                breakpoints: {
                    768: {
                        slidesPerView: 1,
                    },
                    992: {
                        slidesPerView: 1,
                    },
                }
            });
        });
    </script>

    <!-- Floating Help Button & Chatbot Window -->
   <style>

/* gakllery */


   
    body{
        background-color: #fff !important;
    }
    /* gallery */

     .gallery-slider {
      overflow: hidden;
      background-color: #f9f9f9;
    }

    .gallery-track {
      display: flex;
      width: calc(300px * 14); /* 7 images × 2 loops */
      animation: scrollGallery 40s linear infinite;
    }

    .gallery-slide {
      flex: 0 0 auto;
      width: 300px;
      margin: 0 10px;
      border-radius: 10px;
      overflow: hidden;
    }

    .gallery-slide img {
      width: 100%;
      height: 200px;
      object-fit: cover;
    }
.text-muted{
    color: #fff !important;
}

    @keyframes scrollGallery {
      0% {
        transform: translateX(0);
      }
      100% {
        transform: translateX(-50%);
      }
    }





    #help-button {
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #FFD600; /* bright yellow */
        border-radius: 50%;
        width: 50px;
        height: 50px;
        font-size: 30px;
        color: black;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 10000;
    }

    #chatbot-window {
        position: fixed;
        bottom: 80px;
        right: 20px;
        width: 320px;
        max-height: 500px;
        border: 1px solid #ccc;
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        display: none;
        flex-direction: column;
        z-index: 10000;
        color: black;
    }

    #chatbot-header {
        background: #FFD600;
        padding: 10px;
        font-weight: bold;
        border-top-left-radius: 8px;
        border-top-right-radius: 8px;
        text-align: center;
        font-size: 18px;
        position: relative;
    }

    #chatbot-close-btn {
        position: absolute;
        top: 5px;
        right: 8px;
        font-weight: bold;
        font-size: 20px;
        color: black;
        cursor: pointer;
        background: transparent;
        border: none;
        padding: 0;
        line-height: 1;
    }

    #chatbot-messages {
        padding: 10px;
        overflow-y: auto;
        flex-grow: 1;
        font-size: 14px;
        max-height: 400px;
        background: #f9f9f9;
    }

    #chatbot-input-area {
        display: flex;
        border-top: 1px solid #ccc;
    }

    #chatbot-input {
        flex-grow: 1;
        border: none;
        padding: 8px 10px;
        font-size: 14px;
    }

    #chatbot-send-btn {
        background: #FFD600;
        border: none;
        cursor: pointer;
        padding: 0 15px;
        font-weight: bold;
    }

    /* Buttons for initial options */
    .chatbot-option-btn,
    #back-to-menu-btn {
        background: #FFD600;
        border: none;
        padding: 8px 12px;
        margin: 5px 5px 0 0;
        cursor: pointer;
        border-radius: 5px;
        font-weight: 600;
    }

    /* User and bot message styles */
    .user-msg {
        margin-bottom: 10px;
        color: #444;
    }

    .bot-msg {
        margin-bottom: 10px;
        color: #000;
    }

    /* Mobile responsiveness fix */
@media (max-width: 576px) {
    #chatbot-window {
        width: 100%;        /* Full width on mobile */
        right: 0;           /* No gap on right */
        left: 0;            /* Stretch to left edge */
        bottom: 0;          /* Stick to bottom */
        max-height: 80vh;   /* Fill most of the height */
        border-radius: 0;   /* Flat edges for full-screen look */
    }

    #help-button {
        bottom: 15px;
        right: 15px;
    }
</style>

<!-- Help Icon -->
<div id="help-button" title="Help">?</div>

<!-- Chatbot Window -->
<div id="chatbot-window" role="dialog" aria-label="Chatbot Window" aria-modal="true" aria-hidden="true">
    <div id="chatbot-header">
        Virtual Agent
        <button id="chatbot-close-btn" aria-label="Close Chat">&times;</button>
    </div>
    <div id="chatbot-messages">
        <div class="bot-msg">Hi! How can I assist you today? Please choose an option:</div>
        <button class="chatbot-option-btn" data-option="budget">Find budget-friendly hotel</button>
        <button class="chatbot-option-btn" data-option="talk">Talk to agents</button>
        <button class="chatbot-option-btn" data-option="find">Find a hotel</button>
    </div>
    <form id="chatbot-form" style="display:none;">
        <input type="text" id="chatbot-input" placeholder="Type your message here..." autocomplete="off" />
        <button type="submit" id="chatbot-send-btn">Send</button>
    </form>
</div>


<section class="gallery-slider py-4">
  <div class="gallery-track">
    <!-- Repeat each image twice for infinite effect -->
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200"></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200"></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200">=""></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200">t=""></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200">></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200">></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200"></div>

    <!-- Duplicated -->
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200">" width="300" height="200"></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200"></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200">=""></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200">t=""></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200">></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200">></div>
    <div class="gallery-slide"><img src="{{ asset('assets/images/gallery/hotel-pic-slider.jpg') }}" width="300" height="200"></div>
  </div>
</section>









<!-- FOOTER SECTION -->
<footer class="bg-dark text-light pt-5 pb-4 position-relative">
  <div class="container">
    <div class="row">

      <!-- Logo & About -->
      <div class="col-lg-4 col-md-6 mb-4">
        <h4 class="text-gold fw-bold mb-3">
          <i class="bi bi-building me-2"></i>CHEAPDUBAIHOTELS
        </h4>
        <p class="small ">
          At cheapdubaihotels, we believe luxury is not just a destination—it's a feeling, an experience, and a way of life.
        </p>
        <div class="d-flex gap-3 mt-3">
          <a href="#" class="text-light"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="text-light"><i class="bi bi-twitter"></i></a>
          <a href="#" class="text-light"><i class="bi bi-instagram"></i></a>
          <a href="#" class="text-light"><i class="bi bi-facebook"></i></a>
        </div>
      </div>

      <!-- Useful Links -->
      <div class="col-lg-2 col-md-6 mb-4">
        <h6 class="fw-semibold text-uppercase mb-3 text-white">Useful Links</h6>
        <ul class="list-unstyled small text-white">
          <li><a href="{{ url('/') }}" class="text-white  text-decoration-none">Home</a></li>
          <li><a href="{{ url('/about') }}" class="text-white  text-decoration-none">About US</a></li>
          <li><a href="{{ url('/rooms') }}" class=" text-white text-decoration-none">Rooms</a></li>
          <li><a href="{{ url('/blog') }}" class=" text-white text-decoration-none">Blog</a></li>
        </ul>
      </div>

      <!-- Working Hours -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h6 class="fw-semibold text-uppercase mb-3 text-white">Working Hours</h6>
        <ul class="list-unstyled small">
          <li>Mon to Sun : 08:00 – 11:00</li>
         
        </ul>
      </div>

      <!-- Contact Info -->
      <div class="col-lg-3 col-md-6 mb-4">
        <h6 class="fw-semibold text-uppercase mb-3 text-white">Contact Us</h6>
        <ul class="list-unstyled small">
          <li><i class="bi bi-geo-alt me-2"></i>HDS TOWER JLT , DUBAI</li>
          <li><i class="bi bi-envelope me-2"></i>inquire@cheapdubaihotels.com</li>
          <li><i class="bi bi-telephone me-2"></i>+971 50 247 7593 / +971 4 447 3839</li>
        </ul>
      </div>

    </div>

    <div class="d-flex justify-content-between align-items-center pt-3 mt-4 border-top  small flex-column flex-md-row">
      <span>Copyright © <strong>CHEAPDUBAIHOTELS</strong></span>
      <div class="footer-links d-flex gap-3">
        <a href="https://southtravels.com/disclaimer" class="text-white text-decoration-none">Privacy Policy</a>
        <a href="{{ url('/contact') }}" class="text-white text-decoration-none">Contact Us</a>
      </div>
    </div>
  </div>

  <!-- Scroll Top Button -->
  <button class="btn btn-scroll-top position-absolute bottom-0 end-0 m-4 rounded-circle" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
    <i class="bi bi-chevron-up text-white"></i>
  </button>
</footer>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const helpBtn = document.getElementById('help-button');
        const chatbotWindow = document.getElementById('chatbot-window');
        const messagesDiv = document.getElementById('chatbot-messages');
        const chatbotForm = document.getElementById('chatbot-form');
        const chatbotInput = document.getElementById('chatbot-input');
        const closeBtn = document.getElementById('chatbot-close-btn');

        // Helper function to load initial menu
        function loadInitialMenu() {
            messagesDiv.innerHTML = `
                <div class="bot-msg">Hi! How can I assist you today? Please choose an option:</div>
                <button class="chatbot-option-btn" data-option="budget">Find budget-friendly hotel</button>
                <button class="chatbot-option-btn" data-option="talk">Talk to agents</button>
                <button class="chatbot-option-btn" data-option="find">Find a hotel</button>
            `;
            chatbotForm.style.display = 'none';
            chatbotInput.value = '';
            sessionStep = null;
        }

        // Show chatbot window and reset content
        function openChatbot() {
            loadInitialMenu();
            chatbotWindow.style.display = 'flex';
            chatbotWindow.setAttribute('aria-hidden', 'false');
            helpBtn.style.display = 'none';
        }

        // Hide chatbot window and show help button
        function closeChatbot() {
            chatbotWindow.style.display = 'none';
            chatbotWindow.setAttribute('aria-hidden', 'true');
            helpBtn.style.display = 'flex';
        }

        // Toggle chatbot window visibility on help button click
        helpBtn.addEventListener('click', () => {
            openChatbot();
        });

        // Close button click
        closeBtn.addEventListener('click', () => {
            closeChatbot();
        });

        let sessionStep = null;

        // Handle option button clicks and back to menu button
        messagesDiv.addEventListener('click', function(e) {
            if (e.target.classList.contains('chatbot-option-btn')) {
                const option = e.target.getAttribute('data-option');

                // Clear current messages
                messagesDiv.innerHTML = '';

                if (option === 'budget') {
                    messagesDiv.innerHTML += `<div class="bot-msg"><strong>Bot:</strong> Please enter your budget range like 100-300 AED.</div>`;
                    chatbotForm.style.display = 'flex';
                    chatbotInput.value = '';
                    chatbotInput.focus();
                    sessionStep = 'enter_budget';

                    // Add Back to menu button
                    messagesDiv.innerHTML += `<button id="back-to-menu-btn">Back to Main Menu</button>`;
                } else if (option === 'talk') {
                    messagesDiv.innerHTML += `<div class="bot-msg"><strong>Bot:</strong> Sure! You can chat with our reservation team on WhatsApp:<br>
                        <a href="https://wa.me/971502477593" target="_blank" class="btn btn-success mt-2">Chat on WhatsApp</a>
                    </div>`;

                    chatbotForm.style.display = 'none';

                    // Add Back to menu button
                    messagesDiv.innerHTML += `<button id="back-to-menu-btn">Back to Main Menu</button>`;
                } else if (option === 'find') {
                    messagesDiv.innerHTML += `<div class="bot-msg"><strong>Bot:</strong> Please type 'hotels' to see a list of hotels.</div>`;
                    chatbotForm.style.display = 'flex';
                    chatbotInput.value = '';
                    chatbotInput.focus();
                    sessionStep = null;

                    // Add Back to menu button
                    messagesDiv.innerHTML += `<button id="back-to-menu-btn">Back to Main Menu</button>`;
                }
            }

            if (e.target.id === 'back-to-menu-btn') {
                loadInitialMenu();
            }
        });

        chatbotForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const message = chatbotInput.value.trim();
            if (!message) return;

            // Show user message
            messagesDiv.innerHTML += `<div class="user-msg"><strong>You:</strong> ${message}</div>`;
            chatbotInput.value = '';
            messagesDiv.scrollTop = messagesDiv.scrollHeight;

            // Send message to backend chatbot route
            fetch("{{ route('chatbot.message') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ message: message })
            })
            .then(res => res.json())
            .then(data => {
                messagesDiv.innerHTML += `<div class="bot-msg"><strong>Bot:</strong> ${data.reply}</div>`;
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            })
            .catch(err => {
                messagesDiv.innerHTML += `<div class="bot-msg text-danger">Something went wrong. Please try again.</div>`;
                messagesDiv.scrollTop = messagesDiv.scrollHeight;
            });
        });

        // Automatically open chatbot on page load
        openChatbot();
    });
</script>

    @stack('scripts')
</body>
</html>
