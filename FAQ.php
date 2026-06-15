<?php
// Initialize variables for form handling
$name = $email = $question = "";
$nameErr = $emailErr = $questionErr = $successMsg = "";

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $question = htmlspecialchars(trim($_POST["question"]));

    // Validation
    $valid = true;
    if (empty($name)) {
        $nameErr = "Name is required.";
        $valid = false;
    }
    if (empty($email)) {
        $emailErr = "Email is required.";
        $valid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailErr = "Invalid email format.";
        $valid = false;
    }
    if (empty($question)) {
        $questionErr = "Question is required.";
        $valid = false;
    }

    // If valid, simulate processing (e.g., send email or save to DB)
    if ($valid) {
        // In a real app, use mail() or a database
        $successMsg = "Thank you, $name! Your question has been submitted. We'll get back to you at $email.";
        // Reset form
        $name = $email = $question = "";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Agro Products</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<style>
/* General Styles */
body {
    font-family: Arial, sans-serif;
    line-height: 1.6;
    margin: 0;
    padding: 0;
    background-color: #f4f4f4;
    color: #333;
}

header {
    background-color: #4CAF50;
    color: white;
    text-align: center;
    padding: 20px;
}

main {
    max-width: 800px;
    margin: 20px auto;
    padding: 20px;
    background: white;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

footer {
    text-align: center;
    padding: 10px;
    background-color: #333;
    color: white;
}

/* FAQ Section */
.faq-section h2 {
    color: #4CAF50;
}

.faq-item {
    margin-bottom: 10px;
}

.faq-question {
    background-color: #97ed84;
    border: none;
    width: 100%;
    text-align: left;
    padding: 15px;
    font-size: 18px;
    cursor: pointer;
    border-radius: 5px;
    transition: background-color 0.3s;
}

.faq-question:hover {
    background-color: #e0e0e0;
}

.faq-answer {
    display: none;
    padding: 15px;
    background-color: #f9f9f9;
    border-left: 5px solid #4CAF50;
    margin-top: 5px;
}

/* Form Section */
.form-section h2 {
    color: #4CAF50;
}

form {
    display: flex;
    flex-direction: column;
}

label {
    margin-top: 10px;
    font-weight: bold;
}

input, textarea {
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

textarea {
    resize: vertical;
    min-height: 100px;
}

button {
    margin-top: 15px;
    padding: 10px;
    background-color: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

button:hover {
    background-color: #45a049;
}

.error {
    color: red;
    font-size: 14px;
    margin-top: 5px;
}

.success {
    color: green;
    font-size: 16px;
    margin-bottom: 15px;
    padding: 10px;
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    border-radius: 5px;
}

/* Responsive Design */
@media (max-width: 600px) {
    main {
        margin: 10px;
        padding: 15px;
    }
    .faq-question {
        font-size: 16px;
    }
}
</style>
    <header>
        <h1>Agro Products FAQ</h1>
        <p>Find answers to common questions about our agricultural products, farming tips, and more.</p>
    </header>

    <main>
        <section class="faq-section">
            <h2>Frequently Asked Questions</h2>
            <div class="faq-item">
                <button class="faq-question">What are agro products?</button>
                <div class="faq-answer">
                    <p>Agro products refer to goods derived from agriculture, including crops like wheat, rice, and corn, as well as fertilizers, pesticides, and farming equipment.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question">How do I choose the right fertilizer for my crops?</button>
                <div class="faq-answer">
                    <p>Consider soil type, crop needs, and nutrient deficiencies. Test your soil first, then select NPK-balanced fertilizers. Consult our experts for personalized advice.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question">Are your pesticides organic?</button>
                <div class="faq-answer">
                    <p>We offer both organic and chemical pesticides. Organic options are eco-friendly and safe for sustainable farming.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question">What is the shelf life of your seeds?</button>
                <div class="faq-answer">
                    <p>Most seeds last 1-2 years if stored in a cool, dry place. Check the packaging for specific details.</p>
                </div>
            </div>
            <div class="faq-item">
                <button class="faq-question">Do you provide farming consultation?</button>
                <div class="faq-answer">
                    <p>Yes! Contact our team for expert advice on crop rotation, irrigation, and pest management.</p>
                </div>
            </div>
        </section>

        <section class="form-section">
            <h2>Have a Question? Ask Us!</h2>
            <?php if ($successMsg): ?>
                <div class="success"><?php echo $successMsg; ?></div>
            <?php endif; ?>
            <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="<?php echo $name; ?>">
                <span class="error"><?php echo $nameErr; ?></span>

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" value="<?php echo $email; ?>">
                <span class="error"><?php echo $emailErr; ?></span>

                <label for="question">Your Question:</label>
                <textarea id="question" name="question"><?php echo $question; ?></textarea>
                <span class="error"><?php echo $questionErr; ?></span>

                <button type="submit">Submit Question</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2023 Agro Products Co. All rights reserved.</p>
    </footer>

    <script>
        // Simple JavaScript for FAQ accordion
        const faqItems = document.querySelectorAll('.faq-item');
        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            question.addEventListener('click', () => {
                answer.style.display = answer.style.display === 'block' ? 'none' : 'block';
            });
        });
    </script>
</body>
</html>