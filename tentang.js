// tentang.js - Logika untuk halaman tentang

document.addEventListener("DOMContentLoaded", function () {
  // Animasi untuk feature items
  const featureItems = document.querySelectorAll('.feature-item');
  featureItems.forEach((item, index) => {
    item.style.opacity = '0';
    item.style.transform = 'translateY(20px)';
    
    setTimeout(() => {
      item.style.transition = 'all 0.5s ease';
      item.style.opacity = '1';
      item.style.transform = 'translateY(0)';
    }, index * 100);
  });

  // Animasi untuk stat items
  const statItems = document.querySelectorAll('.stat-item');
  statItems.forEach((item, index) => {
    item.style.opacity = '0';
    item.style.transform = 'translateY(20px)';
    
    setTimeout(() => {
      item.style.transition = 'all 0.5s ease';
      item.style.opacity = '1';
      item.style.transform = 'translateY(0)';
    }, index * 100);
  });

  // Counter animation untuk statistik
  animateCounters();

  // Event listener untuk feature items
  featureItems.forEach(item => {
    item.addEventListener('click', function() {
      // Tambahkan efek visual saat diklik
      this.style.transform = 'scale(0.95)';
      setTimeout(() => {
        this.style.transform = 'scale(1)';
      }, 150);
      
      console.log('Feature item clicked:', this.querySelector('h6').textContent);
    });
  });

  // Smooth scroll untuk anchor links
  const anchorLinks = document.querySelectorAll('a[href^="#"]');
  anchorLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const targetId = this.getAttribute('href').substring(1);
      const targetElement = document.getElementById(targetId);
      
      if (targetElement) {
        targetElement.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    });
  });

  // Intersection Observer untuk animasi saat scroll
  const observerOptions = {
    root: null,
    rootMargin: '0px',
    threshold: 0.1
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, observerOptions);

  // Observe semua cards untuk animasi
  const cards = document.querySelectorAll('.card');
  cards.forEach(card => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'all 0.5s ease';
    observer.observe(card);
  });
});

// Fungsi untuk animasi counter
function animateCounters() {
  const counters = document.querySelectorAll('.stat-number');
  
  counters.forEach(counter => {
    const target = parseInt(counter.textContent.replace(/[^\d]/g, ''));
    const duration = 2000; // 2 detik
    const increment = target / (duration / 16); // 60 FPS
    let current = 0;
    
    const timer = setInterval(() => {
      current += increment;
      if (current >= target) {
        current = target;
        clearInterval(timer);
      }
      
      // Format angka berdasarkan tipe
      if (counter.textContent.includes('+')) {
        counter.textContent = Math.floor(current) + '+';
      } else if (counter.textContent.includes('%')) {
        counter.textContent = Math.floor(current) + '%';
      } else if (counter.textContent.includes('/')) {
        counter.textContent = Math.floor(current) + '/7';
      } else {
        counter.textContent = Math.floor(current);
      }
    }, 16);
  });
}

// Fungsi untuk menampilkan tooltip informasi
function showTooltip(element, message) {
  const tooltip = document.createElement('div');
  tooltip.className = 'custom-tooltip';
  tooltip.textContent = message;
  tooltip.style.cssText = `
    position: absolute;
    background: #333;
    color: white;
    padding: 8px 12px;
    border-radius: 4px;
    font-size: 12px;
    z-index: 1000;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s;
  `;
  
  document.body.appendChild(tooltip);
  
  const rect = element.getBoundingClientRect();
  tooltip.style.left = rect.left + rect.width / 2 - tooltip.offsetWidth / 2 + 'px';
  tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
  
  setTimeout(() => {
    tooltip.style.opacity = '1';
  }, 10);
  
  return tooltip;
}

// Fungsi untuk menyembunyikan tooltip
function hideTooltip(tooltip) {
  if (tooltip) {
    tooltip.style.opacity = '0';
    setTimeout(() => {
      if (tooltip.parentNode) {
        tooltip.parentNode.removeChild(tooltip);
      }
    }, 300);
  }
}

// Event listener untuk menampilkan tooltip pada statistik
const statItems = document.querySelectorAll('.stat-item');
statItems.forEach(item => {
  let tooltip = null;
  
  item.addEventListener('mouseenter', function() {
    const label = this.querySelector('.stat-label').textContent;
    tooltip = showTooltip(this, `Informasi: ${label}`);
  });
  
  item.addEventListener('mouseleave', function() {
    hideTooltip(tooltip);
  });
});
