
  
  
  
  window.addEventListener("load", () => {
    setTimeout(() => {
      document.body.classList.add("loaded");
      document.getElementById("preloader").classList.add("fade-out");
    }, 1000); // 2 seconds = 2000 ms
  });

   
AOS.init({ duration: 1000 });






  
 const chatbotToggle = document.getElementById('chatbotToggle');
    const chatbotWindow = document.getElementById('chatbotWindow');
    const chatBody = document.getElementById('chatBody');
    const chatForm = document.getElementById('chatForm');
    const userInput = document.getElementById('userInput');

    function toggleChatbot() {
      chatbotWindow.style.display = chatbotWindow.style.display === 'none' ? 'block' : 'none';
    }

    chatbotToggle.addEventListener('click', toggleChatbot);

    chatForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const userText = userInput.value.trim();
      if (!userText) return;

      // Add user's message
      const userMsg = document.createElement('div');
      userMsg.classList.add('user-msg');
      userMsg.innerText = userText;
      chatBody.appendChild(userMsg);

      userInput.value = '';
      chatBody.scrollTop = chatBody.scrollHeight;

      // Simulate bot response
      setTimeout(() => {
        const botMsg = document.createElement('div');
        botMsg.classList.add('bot-msg');
        botMsg.innerText = getBotResponse(userText);
        chatBody.appendChild(botMsg);
        chatBody.scrollTop = chatBody.scrollHeight;
      }, 600);
    });

    // Bot reply logic
    function getBotResponse(input) {
      const msg = input.toLowerCase();

      if (msg.includes('seo')) return "SEO helps your website rank higher on Google. We offer complete SEO packages.Our pricing depends on your project size. Contact us for a free quote! call us directly at +91 7598367696.";
      if (msg.includes('googleads')) return "We run paid Google Ads and social media campaigns to generate leads.";
      if (msg.includes('services')) return "Our services: Website Development SEO, Google Ads, Digital Marketing";
      if (msg.includes('contact')) return "Please visit the contact section or call us directly at +91 7598367696.";
      if (msg.includes('price') || msg.includes('cost')) return "Our pricing depends on your project size. Contact us for a free quote!";
      if (msg.includes('hello') || msg.includes('hi')) return "Hello there! How can I help you today?";
      if (msg.includes('bye')) return "Goodbye! Have a great day. 😊";
      if (msg.includes('website')) return "We build responsive, user-friendly websites that drive engagement and business growth. Our pricing depends on your project size. Contact us for a free quote! call us directly at +91 7598367696.";
       if (msg.includes('digitalmarketing')) return "We help businesses grow online through SEO, social media, Google Ads, and content marketing.Our pricing depends on your project size. Contact us for a free quote! call us directly at +91 7598367696.";

      return "I'm still learning 🤖 — please ask about SEO, Ads, services, or contact!";
    }
  

  
    const services = [
      {
        title: "Website",
        desc: "Innovative, Customized Design & Development. <br> We are a digital design & development company providing our clients elegant and creative designs.",
        img: "images/webin.jpeg",
        link: "{{url('/service')}}"
      },
      
      {
        title: "Digital Marketing",
        desc: "Be Seen. Be Heard. Be Remembered. <br> From social media to search ads, we create full-funnel strategies that build visibility, drive engagement, and grow loyal customers.",
        img: "images/webfour.jpg",
        link: "{{url('/service')}}"
      },

      {
        title: "Chatbot Automation",
        desc: "Simplify Customer Conversations. <br> We design intelligent chatbots that automate responses, qualify leads, and guide users from inquiries to conversions ensuring instant, consistent, and engaging experiences 24/7.",
        img: "images/chatbox.jpg",
        link: "{{url('/service')}}"
      }
    ];

    const serviceList = document.getElementById("serviceList");
    const previewImage = document.getElementById("previewImage");
    const exploreBtn = document.getElementById("exploreBtn");

    services.forEach((service, index) => {
      const item = document.createElement("div");
      item.classList.add("service-item");

      item.innerHTML = `
        <h4 class="service-title">${service.title}</h4>
        <p class="service-desc">${service.desc}</p>
      `;

      item.addEventListener("click", () => {
        document.querySelectorAll(".service-item").forEach(el => el.classList.remove("active"));
        document.querySelectorAll(".service-title").forEach(el => el.classList.remove("active"));

        item.classList.add("active");
        item.querySelector(".service-title").classList.add("active");

        previewImage.style.opacity = 0;
        setTimeout(() => {
          previewImage.src = service.img;
          previewImage.alt = service.title;
          previewImage.style.opacity = 1;
        }, 300);

        exploreBtn.onclick = () => window.open(service.link, '_blank');
      });

      serviceList.appendChild(item);

      if (index === 0) item.click(); // Activate first item
    });

     window.addEventListener("scroll", () => {
    const timeline = document.getElementById("timeline");
    const fillLine = document.getElementById("fillLine");

    const rect = timeline.getBoundingClientRect();
    const windowHeight = window.innerHeight;

    // If timeline is in viewport
    if (rect.top < windowHeight && rect.bottom > 0) {
      const totalHeight = rect.height;
      const visiblePart = windowHeight - rect.top;
      const percentage = Math.min((visiblePart / totalHeight) * 100, 100);

      fillLine.style.height = `${percentage}%`;
    }
  });

  


    

    
 