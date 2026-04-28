/* Car Rental Pro - Main Script */

document.addEventListener('DOMContentLoaded', function () {

  //Auto-dismiss alerts 
  const alerts = document.querySelectorAll('.alert-custom[data-auto-dismiss]');
  alerts.forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity = '0';
      setTimeout(() => alert.remove(), 500);
    }, 4000);
  });

  // Password toggle 
  const toggleBtns = document.querySelectorAll('[data-toggle-password]');
  toggleBtns.forEach(btn => {
    btn.addEventListener('click', function () {
      const target = document.querySelector(this.dataset.togglePassword);
      if (!target) return;
      const isPass = target.type === 'password';
      target.type = isPass ? 'text' : 'password';
      const icon = this.querySelector('i');
      if (icon) icon.className = isPass ? 'fa fa-eye-slash' : 'fa fa-eye';
    });
  });

  // Set minimum date for date pickers to today
  const datePickers = document.querySelectorAll('input[type="date"]');
  const today = new Date().toISOString().split('T')[0];
  datePickers.forEach(dp => {
    if (!dp.min) dp.min = today;
  });

  // Live total rent calculation 
  const rentForms = document.querySelectorAll('[data-rent-form]');
  rentForms.forEach(form => {
    const daysInput   = form.querySelector('[data-days]');
    const rentPerDay  = parseFloat(form.dataset.rentPerDay || 0);
    const totalSpan   = form.querySelector('[data-total]');

    function calcTotal() {
      const days = parseInt(daysInput?.value || 1);
      if (totalSpan && rentPerDay) {
        const total = days * rentPerDay;
        totalSpan.textContent = '₹' + total.toLocaleString('en-IN', { minimumFractionDigits: 2 });
      }
    }

    daysInput?.addEventListener('change', calcTotal);
    daysInput?.addEventListener('input',  calcTotal);
    calcTotal();
  });

  // Form validation helper
  const forms = document.querySelectorAll('form[data-validate]');
  forms.forEach(form => {
    form.addEventListener('submit', function (e) {
      const required = form.querySelectorAll('[required]');
      let valid = true;
      required.forEach(field => {
        if (!field.value.trim()) {
          field.classList.add('is-invalid');
          valid = false;
        } else {
          field.classList.remove('is-invalid');
        }
      });
      if (!valid) {
        e.preventDefault();
        const firstInvalid = form.querySelector('.is-invalid');
        firstInvalid?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstInvalid?.focus();
      }
    });
  });

  // Fade-in on scroll 
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.car-card').forEach((el, i) => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(20px)';
    el.style.transition = `opacity 0.5s ease ${i * 0.08}s, transform 0.5s ease ${i * 0.08}s`;
    observer.observe(el);
  });

  // Navbar scroll effect 
  const navbar = document.querySelector('.site-navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      if (window.scrollY > 30) {
        navbar.style.boxShadow = '0 4px 30px rgba(0,0,0,0.4)';
      } else {
        navbar.style.boxShadow = '0 2px 20px rgba(0,0,0,0.3)';
      }
    });
  }

});
