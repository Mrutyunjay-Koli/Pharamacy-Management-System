let menubar=document.querySelector('#menubar');
let mynav=document.querySelector('.navbar');

//  menubar.onclick = () =>{
    // menubar.classList.toggle('fa fa-times')
    // mynav.classList.toggle('active')
// }

const stars = document.querySelectorAll('.star');
let rating = 0;

stars.forEach(star => {
    star.addEventListener('click', () => {
        rating = star.getAttribute('data-value');
        highlightStars(rating);
    });
});

function highlightStars(rating) {
    stars.forEach(star => {
        if (star.getAttribute('data-value') <= rating) {
            star.classList.add('selected');
        } else {
            star.classList.remove('selected');
        }
    });
}

document.getElementById('feedback-form').addEventListener('submit', function(event) {
    event.preventDefault();
    
    const name = document.getElementById('name').value;
    const email = document.getElementById('email').value;
    const feedback = document.getElementById('feedback').value;
    
    // Perform any validation or data processing here
    
    // For demonstration, just show the confirmation message
    // document.getElementById('confirmation-message').style.display = 'block';
    
    // Optionally, you can clear the form after submission
    document.getElementById('feedback-form').reset();
    
    // Clear the rating selection
    highlightStars(0);
});

// Toggle the navbar menu on click
document.addEventListener('DOMContentLoaded', () => {
    const menuIcon = document.getElementById('menu-icon');
    const navbar = document.querySelector('.navbar');

    menuIcon.addEventListener('click', () => {
        navbar.classList.toggle('active');
    });
});


