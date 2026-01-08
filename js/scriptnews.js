/*Tharushi*/

// Select all image lists
const imageLists = document.querySelectorAll('.image-list');

// Iterate through each image list
imageLists.forEach((imageList, index) => {

  // Select previous and next buttons for the current image list
  const prevButton = document.getElementById(`prev-slide${index + 1}`);
  const nextButton = document.getElementById(`next-slide${index + 1}`);

  // Select all images within the current image list
  const images = imageList.querySelectorAll('.image-item');

  // Get the total number of images
  const totalImages = images.length;

  // Initialize current image index
  let currentIndex = 0;

  // Event listener for the next button
  nextButton.addEventListener('click', () => {   

    // Update current index to the next image index
    currentIndex = (currentIndex + 1) % totalImages;

    // Update the image list display
    updateImageList();
  });

  prevButton.addEventListener('click', () => {
    currentIndex = (currentIndex - 1 + totalImages) % totalImages;
    updateImageList();
  });

  // Function to update the image list display
  function updateImageList() {

    // Calculate the new position for the image list
    const newPosition = -currentIndex * images[0].offsetWidth;
    
    // Apply the new position to the image list
    imageList.style.transform = `translateX(${newPosition}px)`;
  }
});
