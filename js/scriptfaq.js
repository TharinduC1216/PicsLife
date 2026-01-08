/*Tharushi*/

// Get all elements 
var acc = document.getElementsByClassName("according");
var i;

for(i = 0; i < acc.length; i++){

    // Add click event listener 
    acc[i].addEventListener("click", function(){

        // Toggle the "active" class on the clicked element
        this.classList.toggle("active");
        // Toggle the "active" class on the parent element
        this.parentElement.classList.toggle("active");
        // Get the next sibling element of the clicked element
        var pannel= this.nextElementSibling;
        
        // Toggle the display style of the panel
        if(pannel.style.display === "block"){
            pannel.style.display = "none";
        }
        else{
            pannel.style.display = "block";
        }
    });
}
