/* =======================================
   APP STATE & CONFIGURATION
   ======================================= */

const APP = {
  isDark: localStorage.getItem('darkMode') === 'true',
  scrollThreshold: 300,
  apiEndpoints: {
    contact: '/api/contact.php',
    services: '/api/services.php',
  }
};

/* =======================================
   INITIALIZATION
   ======================================= */

document.addEventListener('DOMContentLoaded', () => {
  initializeApp();
});

function initializeApp() {
  applyTheme();
  setupScrollToTop();
  setupThemeToggle();
  setupContactForm();
  setupChat();
  setupSmoothScroll();
  setupScrollObserver();
  hideLoader();
  logPageLoad();
}

/* =======================================
   THEME MANAGEMENT
   ======================================= */

function applyTheme() {
  if (APP.isDark) {
    document.body.classList.add('dark');
    updateThemeIcon();
  }
}

function setupThemeToggle() {
  const themeToggle = document.getElementById('themeToggle');
  
  themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    APP.isDark = document.body.classList.contains('dark');
    localStorage.setItem('darkMode', APP.isDark);
    updateThemeIcon();
    
    if (navigator.vibrate) {
      navigator.vibrate(10);
    }
  });
}

function updateThemeIcon() {
  const themeToggle = document.getElementById('themeToggle');
  const icon = themeToggle.querySelector('i');
  icon.className = APP.isDark ? 'fas fa-sun' : 'fas fa-moon';
}

/* =======================================
   SCROLL TO TOP BUTTON
   ======================================= */

function setupScrollToTop() {
  const scrollTopBtn = document.getElementById('scrollTop');
  
  window.addEventListener('scroll', () => {
    if (window.scrollY > APP.scrollThreshold) {
      if (!scrollTopBtn.classList.contains('d-none')) return;
      scrollTopBtn.classList.remove('d-none');
      updateProgressBar();
    } else {
      scrollTopBtn.classList.add('d-none');
    }
  });
  
  scrollTopBtn.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
  
  scrollTopBtn.classList.add('d-none');
}

function updateProgressBar() {
  const scrollTop = window.scrollY;
  const docHeight = document.documentElement.scrollHeight - window.innerHeight;
  const scrolled = (scrollTop / docHeight) * 100;
  
  let progressBar = document.getElementById('progressBar');
  
  if (!progressBar) {
    progressBar = document.createElement('div');
    progressBar.id = 'progressBar';
    progressBar.style.cssText = `
      position: fixed;
      top: 0;
      left: 0;
      height: 3px;
      background: linear-gradient(90deg, #0066ff 0%, #00d4ff 100%);
      z-index: 9999;
      transition: width 100ms ease;
    `;
    document.body.appendChild(progressBar);
  }
  
  progressBar.style.width = scrolled + '%';
}

/* =======================================
   SMOOTH SCROLL
   ======================================= */

function setupSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const href = this.getAttribute('href');
      if (href !== '#' && document.querySelector(href)) {
        e.preventDefault();
        const target = document.querySelector(href);
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });
}

/* =======================================
   CONTACT FORM
   ======================================= */

function setupContactForm() {
  const form = document.getElementById('contactForm');
  const formStatus = document.getElementById('formStatus');
  
  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // Collect form data
    const formData = {
      name: document.getElementById('name').value.trim(),
      email: document.getElementById('email').value.trim(),
      phone: document.getElementById('phone').value.trim(),
      company: document.getElementById('company').value.trim(),
      service: document.getElementById('service').value.trim(),
      message: document.getElementById('message').value.trim(),
    };
    
    // Validate
    const errors = validateForm(formData);
    
    if (Object.keys(errors).length === 0) {
      await submitForm(formData, form, formStatus);
    } else {
      displayErrors(errors);
    }
  });
  
  // Clear errors on input
  form.querySelectorAll('input, select, textarea').forEach(field => {
    field.addEventListener('focus', () => {
      const errorEl = document.getElementById(`${field.id}Error`);
      if (errorEl) errorEl.textContent = '';
    });
  });
}

function validateForm(data) {
  const errors = {};
  
  if (!data.name) {
    errors.name = 'Name is required';
  }
  
  if (!data.email) {
    errors.email = 'Email is required';
  } else if (!isValidEmail(data.email)) {
    errors.email = 'Invalid email format';
  }
  
  if (!data.phone) {
    errors.phone = 'Phone is required';
  } else if (!isValidPhone(data.phone)) {
    errors.phone = 'Invalid phone format';
  }
  
  if (!data.company) {
    errors.company = 'Company is required';
  }
  
  if (!data.service) {
    errors.service = 'Service is required';
  }
  
  if (!data.message) {
    errors.message = 'Message is required';
  } else if (data.message.length < 10) {
    errors.message = 'Message must be at least 10 characters';
  }
  
  return errors;
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
}

function isValidPhone(phone) {
  return /^[0-9+\-\s()]{10,}$/.test(phone);
}

function displayErrors(errors) {
  Object.keys(errors).forEach(field => {
    const errorEl = document.getElementById(`${field}Error`);
    if (errorEl) {
      errorEl.textContent = errors[field];
    }
  });
}

async function submitForm(data, form, formStatus) {
  const submitBtn = form.querySelector('button[type="submit"]');
  const originalText = submitBtn.innerHTML;
  
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
  
  try {
    const response = await fetch(APP.apiEndpoints.contact, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(data)
    });

    const result = await response.json();

    if (response.ok) {
      formStatus.textContent = '✓ ' + result.message;
      formStatus.classList.add('success');
      formStatus.classList.remove('error');
      
      form.reset();
      document.querySelectorAll('.form-text').forEach(el => el.textContent = '');
      
      console.log('Form submitted successfully:', result.data);
      
      // Clear message after 5 seconds
      setTimeout(() => {
        formStatus.textContent = '';
        formStatus.classList.remove('success', 'error');
      }, 5000);
    } else {
      showFormError(result.data || {}, formStatus);
    }
  } catch (error) {
    console.error('Submission error:', error);
    formStatus.textContent = '✗ An error occurred. Please try again.';
    formStatus.classList.add('error');
    formStatus.classList.remove('success');
  } finally {
    submitBtn.disabled = false;
    submitBtn.innerHTML = originalText;
  }
}

function showFormError(errors, formStatus) {
  Object.keys(errors).forEach(field => {
    const errorEl = document.getElementById(`${field}Error`);
    if (errorEl) {
      errorEl.textContent = errors[field];
    }
  });
  
  formStatus.textContent = '✗ Please correct the errors above.';
  formStatus.classList.add('error');
  formStatus.classList.remove('success');
}

/* =======================================
   CHAT WIDGET
   ======================================= */

function setupChat() {
  const chatToggle = document.getElementById('chatToggle');
  const chatBox = document.getElementById('chatBox');
  const chatClose = document.getElementById('chatClose');
  const chatSend = document.getElementById('chatSend');
  const chatInput = document.getElementById('chatInput');
  
  chatToggle.addEventListener('click', () => {
    if (chatBox.style.display === 'none' || chatBox.style.display === '') {
      chatBox.style.display = 'flex';
      chatInput.focus();
    } else {
      chatBox.style.display = 'none';
    }
  });
  
  chatClose.addEventListener('click', () => {
    chatBox.style.display = 'none';
  });
  
  chatSend.addEventListener('click', sendChatMessage);
  
  chatInput.addEventListener('keypress', (e) => {
    if (e.key === 'Enter') {
      sendChatMessage();
    }
  });
  
  // Keyboard shortcut
  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key === '/') {
      e.preventDefault();
      chatToggle.click();
      chatInput.focus();
    }
  });
}

function sendChatMessage() {
  const chatInput = document.getElementById('chatInput');
  const message = chatInput.value.trim();
  
  if (!message) return;
  
  addChatMessage(message, 'user');
  chatInput.value = '';
  
  // Simulate bot response
  setTimeout(() => {
    const responses = [
      'That sounds interesting! Tell me more about your project.',
      'Great question! How can we help you achieve that?',
      'I understand. What\'s your timeline for this project?',
      'Excellent! We have expertise in that area. Would you like to schedule a call?',
      'Thanks for that info. What\'s your budget range?',
      'We\'d love to help! Can you share more details?',
      'Interesting! Have you considered using AI for this?'
    ];
    
    const response = responses[Math.floor(Math.random() * responses.length)];
    addChatMessage(response, 'bot');
  }, 500 + Math.random() * 500);
}

function addChatMessage(text, sender) {
  const chatMessages = document.getElementById('chatMessages');
  const messageDiv = document.createElement('div');
  messageDiv.className = `message ${sender}-message`;
  
  const messageContent = document.createElement('p');
  messageContent.className = 'mb-0';
  messageContent.textContent = text;
  
  if (sender === 'bot') {
    const wrapper = document.createElement('div');
    wrapper.className = 'bg-light rounded-3 p-3';
    wrapper.style.maxWidth = '80%';
    messageContent.className = 'mb-0 text-secondary';
    wrapper.appendChild(messageContent);
    messageDiv.appendChild(wrapper);
  } else {
    const wrapper = document.createElement('div');
    wrapper.className = 'bg-primary rounded-3 p-3 ms-auto';
    wrapper.style.maxWidth = '80%';
    messageContent.className = 'mb-0 text-white';
    wrapper.appendChild(messageContent);
    messageDiv.appendChild(wrapper);
  }
  
  chatMessages.appendChild(messageDiv);
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

/* =======================================
   INTERSECTION OBSERVER
   ======================================= */

function setupScrollObserver() {
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -100px 0px'
  };
  
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, observerOptions);
  
  const selectors = ['.service-card', '.tech-card', '.portfolio-card', '.stat'];
  selectors.forEach(selector => {
    document.querySelectorAll(selector).forEach(card => {
      card.style.opacity = '0';
      card.style.transform = 'translateY(20px)';
      card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
      observer.observe(card);
    });
  });
}

/* =======================================
   LOADER
   ======================================= */

function hideLoader() {
  window.addEventListener('load', () => {
    const loader = document.getElementById('loader');
    if (loader) {
      setTimeout(() => {
        loader.style.display = 'none';
      }, 300);
    }
  });
}

/* =======================================
   ANALYTICS & LOGGING
   ======================================= */

function logPageLoad() {
  window.addEventListener('load', () => {
    const loadTime = performance.now();
    console.log(`%cNextGen Software Solutions`, 'font-size: 20px; font-weight: bold; color: #0066ff;');
    console.log(`%cPage loaded in ${loadTime.toFixed(0)}ms`, 'font-size: 12px; color: #6b7280;');
  });
}

/* =======================================
   NETWORK STATUS
   ======================================= */

window.addEventListener('online', () => {
  console.log('✓ Back online');
});

window.addEventListener('offline', () => {
  console.warn('✗ No internet connection');
});

/* =======================================
   UTILITY FUNCTIONS
   ======================================= */

function debounce(func, delay) {
  let timeoutId;
  return function (...args) {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(() => func(...args), delay);
  };
}

/* =======================================
   LOCAL STORAGE
   ======================================= */

function saveFormData() {
  const form = document.getElementById('contactForm');
  const fields = ['name', 'email', 'phone', 'company', 'service', 'message'];
  const data = {};
  
  fields.forEach(field => {
    const element = document.getElementById(field);
    if (element) {
      data[field] = element.value;
    }
  });
  
  localStorage.setItem('contactFormData', JSON.stringify(data));
}

function loadFormData() {
  const saved = localStorage.getItem('contactFormData');
  if (saved) {
    try {
      const data = JSON.parse(saved);
      Object.keys(data).forEach(key => {
        const field = document.getElementById(key);
        if (field) {
          field.value = data[key];
        }
      });
    } catch (e) {
      console.error('Failed to load form data:', e);
    }
  }
}

// Auto-save form data
document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('contactForm');
  if (form) {
    loadFormData();
    form.addEventListener('change', debounce(saveFormData, 500));
  }
});

/* =======================================
   CONSOLE MESSAGE
   ======================================= */

console.log('%cNextGen Software Solutions', 'font-size: 18px; font-weight: bold; color: #0066ff; margin: 20px 0;');
console.log('%cBuilding the future today', 'font-size: 14px; color: #6b7280;');
console.log('Need help? Contact us at hello@nextgen.dev');