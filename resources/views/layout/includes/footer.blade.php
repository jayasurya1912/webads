<div class="footer">
  <div class="container">
    <div class="row text-white">
      <!-- Left Column: Logo + Contact -->
      <div class="col-md-7 contacts-info">
        <img src="images/main.png" alt="Company Logo" class="footer-logo">
        <h5>Contact Info</h5>
        <div class="d-flex flex-wrap gap-4 align-items-center contacts-items">
          <span><i class="fa-solid fa-mobile-screen-button icon-color me-2 "></i>+91 7598367696</span>
          <span><i class="fa-solid fa-envelope icon-color me-2 "></i>info@webads.live</span>
          <span style="font-size: 15PX;"><i class="fa-solid fa-location-dot icon-color me-2"></i>Anekal Road, Chandapura, Taluk Bengaluru, Karnataka – 560081</span>
        </div>
      </div>

      <!-- Right Column: Social -->
      <div class="col-md-5 text-md-end socials-icons d-flex align-items-center justify-content-md-end mt-4 mt-md-0">
        <div>
          <h5>Connect With Us On Social Media</h5>
          <div class="d-flex justify-content-md-end mt-2">
           <a href="https://www.linkedin.com/in/sabarinath-veeramuthu?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"><i class="fab fa-linkedin-in"></i></a>

            <a href="https://www.facebook.com/people/WebAds/61577605426161/" target="_blank"><i class="fab fa-facebook"></i></a>
            <a href="https://www.instagram.com/web.ads?igsh=MWR5MDVjOHY3OTY4YQ==" target="_blank"><i class="fab fa-instagram"></i></a>
            <a href="https://www.youtube.com/@WebAds-i1w" target="_blank"><i class="fas fa-x"></i></a>
            <a href="#"><i class="fab fa-snapchat-ghost" target="_blank"></i></a>
          </div>
        </div>
      </div>
    </div>

    <!-- Bottom Links -->
    <div class="footer-bottom text-white mt-4">
      <div>© 2025 | All Rights Reserved |  webads</div>
      <div class="mt-2">
        <a href="{{url('/')}}">Home</a> |
        <a href="{{url('/about')}}">About</a> |
        <a href="{{url('/service')}}">Services</a> |
        <a href="{{url('/clients')}}">Clients</a> |
        <a href="{{url('/blog')}}">Blog</a> |
        <a href="{{url('/contact')}}">Contact Us</a> |
      </div>
      
    </div>
  </div>
</div>

<button id="chatbotToggle" class="btn btn-primary rounded-circle shadow"
    style="position: fixed; bottom: 20px; right: 20px; width: 50px; height: 50px; z-index: 10000;">
    🤖
  </button>

  <!-- Chatbot Window -->
  <div id="chatbotWindow" class="card shadow">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <span>AI Robo - Webads Bot</span>
      <button class="btn-close btn-close-white btn-sm" onclick="toggleChatbot()"></button>
    </div>
    <div class="card-body chat-area chat-body" id="chatBody">
      <div class="bot-msg">Welcome to Webads</div>
      <div class="bot-msg">Can i Know what exactly you Looking for</div>
    </div>
    <div class="card-footer p-2">
      <form id="chatForm" class="d-flex">
        <input type="text" id="userInput" class="form-control me-2" placeholder="Type your message..." autocomplete="off" required />
        <button type="submit" class="btn btn-primary">Send</button>
      </form>
    </div>
  </div>
