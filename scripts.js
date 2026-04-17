// Sign In form submission
const signInForm = document.getElementById('signInForm');
if (signInForm) {
    signInForm.addEventListener('submit', (e) => {
        e.preventDefault();
        alert("You have signed in successfully!"); // Indicate successful sign-in
    });
}

// Sign Up form submission
const signUpForm = document.getElementById('signUpForm');
if (signUpForm) {
    signUpForm.addEventListener('submit', (e) => {
        e.preventDefault();
        alert("You have signed up successfully!"); // Indicate successful sign-up
        location.href = 'index.html'; // Redirect to Home after sign up
    });
}

// Feedback form submission
const feedbackForm = document.getElementById('feedbackForm');
if (feedbackForm) {
    feedbackForm.addEventListener('submit', (e) => {
        e.preventDefault();
        alert("Thank you for your feedback!"); // Indicate successful feedback submission
        feedbackForm.reset(); // Reset the form
    });
}