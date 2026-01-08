/*Kojee*/

// Function to add animation when element is in view
function addAnimation(entries, observer) {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('slide-in');
        observer.unobserve(entry.target); // Stop observing once animation applied
      }
    });
  }
  
  // Create an intersection observer
  const observer = new IntersectionObserver(addAnimation, {
    root: null, // viewport
    rootMargin: '0px', // no margin
    threshold: 0.3 // 30% visibility triggers animation
  });
  
  // Select all elements you want to animate
  const galleryItems = document.querySelectorAll('.gallery-item');
  
  // Observe each element
  galleryItems.forEach(item => {
    observer.observe(item);
  });