/*Dinuri */

registeralert.js

// Check for URL parameters to show alerts
window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success')) {
        alert('Data inserted successfully');
        // Redirect to registerdisplay.php after user clicks "OK" on the alert
        window.location.href = 'registerdisplay.php';
    }
};