/* =======================================
   APP CONFIGURATION & STATE
   ======================================= */

const APP = {
  isDark: localStorage.getItem('darkMode') === 'true',
  activeSection: null,
  formState: {},
};

/* =======================================
   INITIALIZATION
   ======================================= */

document.addEventListener('DOMContentLoaded', () => {
  initializeApp();
});

function initializeApp() {
  applyTheme();
  setupEventListeners();
  setupObserverAnimations();
  initializeChat();
  logPageLoadTime();
}

/* =======================================
   THEME MANAGEMENT
   ======================================= */

function applyTheme() {
  if (APP.isDark) {
    document.body.classList.add('dark');
    updateThemeToggleIcon();
  }
}

const themeToggle = document.getElementById('themeToggle');

themeToggle.addEventListener('click', () => {
  document.body.classList.toggle('dark');
  APP.isDark = document.body.classList.contains('dark');
  localStorage.setItem('darkMode', APP.isDark);
  updateThemeToggleIcon();
  
  // Haptic feedback for mobile
  if (navigator.vibrate) {
    navigator.vibrate(10);
  }
});

function updateThemeToggleIcon() {
  const icon = themeToggle.querySelector('i');
  icon.className = APP.isDark ? 'fas fa-sun' : 'fas fa-moon';
}

/* =======================================
   NAVIGATION & MENU
   ======================================= */

const menuToggle = document.getElementById('menuToggle');
const navLinks = document.getElementById('navLinks');

menuToggle.addEventListener('click', () => {
  navLinks.classList.toggle('active');
  menuToggle.classList.toggle('active');
});

// Close menu when link is clicked
document.querySelectorAll('.nav-links a').forEach(link => {
  link.addEventListener('click', () => {
    navLinks.classList.remove('active');
    menuToggle.classList.remove('active');
    APP.activeSection = link.getAttribute('data-section');
  });
});

// Smooth scroll behavior for navigation
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    const href = this.getAttribute('href');
    if (href !== '#') {
      e.preventDefault();
      const target = document.querySelector(href);
      if (target) {
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    }
  });
});

/* =======================================
   SCROLL TO TOP BUTTON
   ======================================= */

const scrollTopBtn = document.getElementById('scrollTop');

window.addEventListener('scroll', () => {
  if (window.scrollY > 300) {
    scrollTopBtn.classList.add('show');
  } else {
    scrollTopBtn.classList.remove('show');
  }
  
  // Update progress bar
  updateProgressBar();
});

scrollTopBtn.addEventListener('click', () => {
  window.scrollTo({
    top: 0,
    behavior: 'smooth'
  });
});

function updateProgressBar() {
  const scrollTop = window.scrollY;
  const docHeight = document.documentElement.scrollHeight - window.innerHeight;
  const scrolled = (scrollTop / docHeight) * 100;
  // Create or update progress bar element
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
      transition: width 0.1s ease;
    `;
    document.body.appendChild(progressBar);
  }
  progressBar.style.width = scrolled + '%';
}

/* =======================================
   CONTACT FORM
   ======================================= */

const contactForm = document.getElementById('contactForm');
const formStatus = document.getElementById('formStatus');

contactForm.addEventListener('submit', handleFormSubmit);

function handleFormSubmit(e) {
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
  
  // Validate form
  const errors = validateForm(formData);
  
  if (Object.keys(errors).length === 0) {
    // Form is valid
    submitForm(formData);
  } else {
    // Display errors
    displayFormErrors(errors);
  }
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
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

function isValidPhone(phone) {
  const phoneRegex = /^[0-9+\-\s()]{10,}$/;
  return phoneRegex.test(phone);
}

function displayFormErrors(errors) {
  // Clear previous errors
  document.querySelectorAll('.form-error').forEach(el => el.textContent = '');
  
  // Display new errors
  Object.keys(errors).forEach(field => {
    const errorEl = document.getElementById(`${field}Error`);
    if (errorEl) {
      errorEl.textContent = errors[field];
    }
  });
  
  formStatus.textContent = 'Please correct the errors above.';
  formStatus.className = 'form-status error';
}

function submitForm(data) {
  // Disable submit button
  const submitBtn = contactForm.querySelector('button[type="submit"]');
  const originalText = submitBtn.innerHTML;
  submitBtn.disabled = true;
  submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';
  
  // Simulate form submission (replace with actual API call)
  setTimeout(() => {
    formStatus.textContent = '✓ Thank you! We\'ll get back to you within 24 hours.';
    formStatus.className = 'form-status success';
    
    // Reset form
    contactForm.reset();
    document.querySelectorAll('.form-error').forEach(el => el.textContent = '');
    
    // Restore button
    submitBtn.disabled = false;
    submitBtn.innerHTML = originalText;
    
    // Clear message after 5 seconds
    setTimeout(() => {
      formStatus.textContent = '';
      formStatus.className = 'form-status';
    }, 5000);
    
    // Log the submitted data
    console.log('Form submitted:', data);
    
  }, 800);
}

/* =======================================
   CHAT WIDGET
   ======================================= */

const chatToggle = document.getElementById('chatToggle');
const chatBox = document.getElementById('chatBox');
const chatClose = document.getElementById('chatClose');
const chatInput = document.getElementById('chatInput');
const chatSend = document.getElementById('chatSend');
const chatMessages = document.getElementById('chatMessages');

chatToggle.addEventListener('click', toggleChat);
chatClose.addEventListener('click', closeChat);
chatSend.addEventListener('click', sendMessage);

chatInput.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') {
    sendMessage();
  }
});

function toggleChat() {
  chatBox.classList.toggle('active');
}

function closeChat() {
  chatBox.classList.remove('active');
}

function sendMessage() {
  const message = chatInput.value.trim();
  
  if (message === '') return;
  
  // Add user message to chat
  addMessage(message, 'user');
  chatInput.value = '';
  
  // Simulate AI response
  setTimeout(() => {
    const responses = [
      'That sounds interesting! Tell me more about your project.',
      'Great question! How can we help you achieve that?',
      'I understand. What\'s your timeline for this project?',
      'Excellent! We have expertise in that area. Would you like to schedule a call?',
      'Thanks for that info. What\'s your budget range?'
    ];
    
    const randomResponse = responses[Math.floor(Math.random() * responses.length)];
    addMessage(randomResponse, 'bot');
  }, 500);
}

function addMessage(text, sender) {
  const messageDiv = document.createElement('div');
  messageDiv.className = `message ${sender}-message`;
  messageDiv.innerHTML = `<p>${text}</p>`;
  chatMessages.appendChild(messageDiv);
  
  // Auto scroll to bottom
  chatMessages.scrollTop = chatMessages.scrollHeight;
}

function initializeChat() {
  // Chat widget is initialized with default message
  console.log('Chat widget initialized');
}

/* =======================================
   INTERSECTION OBSERVER FOR ANIMATIONS
   ======================================= */

function setupObserverAnimations() {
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
  
  // Observe service cards
  document.querySelectorAll('.service-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
    observer.observe(card);
  });
  
  // Observe tech cards
  document.querySelectorAll('.tech-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
    observer.observe(card);
  });
  
  // Observe portfolio cards
  document.querySelectorAll('.portfolio-card').forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
    observer.observe(card);
  });
}

/* =======================================
   PERFORMANCE & ANALYTICS
   ======================================= */

function logPageLoadTime() {
  window.addEventListener('load', () => {
    const loadTime = window.performance.timing.loadEventEnd - window.performance.timing.navigationStart;
    console.log(`Page loaded in ${loadTime}ms`);
    
    // Log to analytics (example)
    logAnalyticsEvent('page_load', {
      loadTime: loadTime,
      url: window.location.href
    });
  });
}

function logAnalyticsEvent(eventName, eventData = {}) {
  // Replace with your analytics service (Google Analytics, Mixpanel, etc.)
  console.log(`Analytics Event: ${eventName}`, eventData);
}

/* =======================================
   UTILITY FUNCTIONS
   ======================================= */

// Debounce function for throttling
function debounce(func, delay) {
  let timeoutId;
  return function (...args) {
    clearTimeout(timeoutId);
    timeoutId = setTimeout(() => func(...args), delay);
  };
}

// Format phone number
function formatPhoneNumber(input) {
  const numbers = input.replace(/\D/g, '');
  if (numbers.length <= 3) return numbers;
  if (numbers.length <= 6) return `(${numbers.slice(0, 3)}) ${numbers.slice(3)}`;
  return `(${numbers.slice(0, 3)}) ${numbers.slice(3, 6)}-${numbers.slice(6, 10)}`;
}

// Get user's location (with permission)
async function getUserLocation() {
  if ('geolocation' in navigator) {
    navigator.geolocation.getCurrentPosition(
      (position) => {
        const { latitude, longitude } = position.coords;
        console.log(`User location: ${latitude}, ${longitude}`);
        logAnalyticsEvent('location_shared', { latitude, longitude });
      },
      (error) => {
        console.log('Location permission denied');
      }
    );
  }
}

/* =======================================
   ADVANCED FEATURES
   ======================================= */

// Auto-fill form based on user preferences
function setupFormAutofill() {
  const savedForm = localStorage.getItem('formData');
  if (savedForm) {
    const data = JSON.parse(savedForm);
    Object.keys(data).forEach(key => {
      const element = document.getElementById(key);
      if (element) {
        element.value = data[key];
      }
    });
  }
}

// Save form data on input
document.querySelectorAll('.contact-form input, .contact-form textarea, .contact-form select').forEach(element => {
  element.addEventListener('change', debounce(() => {
    const formData = new FormData(contactForm);
    const data = Object.fromEntries(formData);
    localStorage.setItem('formData', JSON.stringify(data));
  }, 500));
});

// Keyboard shortcuts
document.addEventListener('keydown', (e) => {
  // Ctrl/Cmd + / to focus chat
  if ((e.ctrlKey || e.metaKey) && e.key === '/') {
    e.preventDefault();
    chatToggle.click();
    chatInput.focus();
  }
  
  // Escape to close chat
  if (e.key === 'Escape') {
    closeChat();
  }
});

/* =======================================
   LOAD TIME SIMULATION
   ======================================= */

window.addEventListener('load', () => {
  const loader = document.getElementById('loader');
  if (loader) {
    setTimeout(() => {
      loader.style.display = 'none';
    }, 300);
  }
});

/* =======================================
   NETWORK STATUS
   ======================================= */

function handleNetworkChange() {
  if (!navigator.onLine) {
    console.warn('No internet connection');
    showNotification('You are offline', 'warning');
  } else {
    console.log('Back online');
    showNotification('Back online', 'success');
  }
}

window.addEventListener('online', handleNetworkChange);
window.addEventListener('offline', handleNetworkChange);

function showNotification(message, type = 'info') {
  // Create and show notification (implement as needed)
  console.log(`[${type.toUpperCase()}] ${message}`);
}

/* =======================================
   SETUP EVENT LISTENERS
   ======================================= */

function setupEventListeners() {
  // All event listeners are set up in the respective functions
  // This function consolidates the setup
  setupFormAutofill();
  console.log('Event listeners initialized');
}

/* =======================================
   SERVICE WORKER (Optional - for PWA)
   ======================================= */

if ('serviceWorker' in navigator) {
  // Uncomment to enable service worker
  // navigator.serviceWorker.register('/sw.js').catch(err => console.log('SW error:', err));
}

/* =======================================
   CONSOLE HELPERS
   ======================================= */

console.log('%cNextGen Software Solutions', 'font-size: 20px; font-weight: bold; color: #0066ff;');
console.log('%cBuilding the future today', 'font-size: 14px; color: #6b7280;');
console.log('Have feedback? Contact us at hello@nextgen.dev');