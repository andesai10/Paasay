<?php require_once "header.php"; ?>

<section class="contact-section">
    <h1 class="contact-title">Contact Us</h1>
    <p class="contact-subtitle">Got a question, suggestion, or just want to say hi? We'd love to hear from you!</p>

        <form action="handle_contact.php" method="POST" class="contact-form" id="contactForm" onsubmit="return validateForm()">

        <label>Your Name</label>
                <input type="text" name="name" id="name" placeholder="Enter your name" required>

        <label>Your Email</label>
                <input type="text" name="email" id="email" placeholder="Enter your email" required>

        <label>Your Message</label>
                <textarea rows="5" name="message" id="message" placeholder="Write your message..." required></textarea>

        <button type="submit" class="btn contact-btn">Send Message</button>
    </form>
    <a href="index.html" class="back-home-btn">← Back to Home</a>

</section>

<script>
function validateForm() {
    // Using .trim() to remove leading/trailing whitespace before validation
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const message = document.getElementById('message').value.trim();

    if (name === "" || email === "" || message === "") {
        alert("All fields (Name, Email, Message) are required.");
        return false; // Prevent form submission
    }

    if (name.length < 2) {
        alert("Your name must be at least 2 characters long.");
        return false;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; 
    
    if (!emailPattern.test(email)) {
        alert("Please enter a valid email address.");
        return false; // Prevent form submission
    }

    if (message.length < 10) {
        alert("Your message must be at least 10 characters long.");
        return false;
    }

    return true; 
}
</script>

<?php require_once "footer.php"; ?>

<style>

.back-home-btn {
    display: inline-block;
    margin-top: 18px;
    padding: 12px 20px;
    background: #28871cff;
    color: #fff;
    text-decoration: none;
    border-radius: 10px;
    font-size: 1.1rem;
    font-weight: 600;
    transition: 0.3s;
}

.back-home-btn:hover {
    background: #333;
    transform: translateY(-2px);
}

/* Add some minimal styling for the form elements for better appearance (optional) */
.contact-section {
    max-width: 600px;
    margin: 40px auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
}
.contact-form input[type="text"],
.contact-form input[type="email"],
.contact-form textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 4px;
    box-sizing: border-box; /* Ensures padding doesn't affect the width */
}
.contact-form label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}
.contact-btn {
    padding: 10px 15px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 1rem;
}
.contact-btn:hover {
    background-color: #0056b3;
}
</style>
