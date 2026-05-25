//SCROLL ANIMATION
document.addEventListener('DOMContentLoaded', function () {
  // Select all elements with the 'animate' class (for text and other elements)
  const animatedElements = document.querySelectorAll('.animate');

  // Function to handle the animation when the element is in view
  const handleAnimation = (entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        // Add animation class when element comes into view
        const element = entry.target;
        element.classList.add('in-view');

        // Set animation delay (optional based on custom data attribute)
        const delay = element.getAttribute('data-animate-delay') || '0s';
        element.style.animationDelay = delay;
      } else {
        // Remove animation class when element goes out of view
        const element = entry.target;
        element.classList.remove('in-view');
        element.style.animationDelay = '0s';
      }
    });
  };

  // Create an intersection observer for animated elements
  const observer = new IntersectionObserver(handleAnimation, {
    threshold: 0.5, // Trigger when 50% of the element is in view
  });

  // Observe each element for text and other animations
  animatedElements.forEach(element => {
    observer.observe(element);
  });
});

// POP UP MESSAGE FOR SERVICES
const openModalBtn = document.getElementById('openModal');
const modal = document.getElementById('orderModal');
const closeModalBtn = document.getElementById('closeModal');

// Open modal
openModalBtn.addEventListener('click', () => {
  modal.style.display = 'flex';
});

// Close modal
closeModalBtn.addEventListener('click', () => {
  modal.style.display = 'none';
});

// Close modal when clicking outside the modal-content
window.addEventListener('click', (e) => {
  if (e.target == modal) {
    modal.style.display = 'none';
  }
});

const containerSelect = document.getElementById('containerSelect');
const otherContainerInput = document.getElementById('otherContainer');

containerSelect.addEventListener('change', function () {
  if (this.value === 'Other') {
    otherContainerInput.style.display = 'block';
    otherContainerInput.required = true;
  } else {
    otherContainerInput.style.display = 'none';
    otherContainerInput.required = false;
  }
});

