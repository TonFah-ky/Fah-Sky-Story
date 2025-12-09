<?php
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);
    $date = date("Y-m-d H:i:s");

    $data = "Date: $date\nName: $name\nEmail: $email\nMessage: $message\n------------------------\n";

    // Save to message.txt
    file_put_contents("message.txt", $data, FILE_APPEND);

    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact | FAH|SKY STORY</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .contact-form {
      background-color: #111;
      padding: 20px;
      border-radius: 8px;
      margin-top: 20px;
      max-width: 600px;
    }
    .contact-form h3 {
      color: #66ccff;
      margin-bottom: 15px;
    }
    .contact-form label {
      display: block;
      margin-bottom: 5px;
      color: #fff;
      font-weight: bold;
    }
    .contact-form input,
    .contact-form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border-radius: 5px;
      border: none;
      outline: none;
      font-size: 14px;
    }
    .contact-form button {
      background-color: #0a75ad;
      color: #fff;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.3s;
    }
    .contact-form button:hover {
      background-color: #66ccff;
    }
    .success-message {
      margin-top: 10px;
      color: #00ff00;
      font-weight: bold;
      font-size: 16px;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <h1>FAH|SKY STORY</h1>
    </div>
    <nav>
      <ul>
        <li><a href="index.html">Home</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="updates.html">Updates</a></li>
        <li><a href="gallery.html">Gallery</a></li>
        <li><a href="contact.php" class="active">Contact</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <h2>Contact Us</h2>
    <p><strong>Email:</strong> jasperfanconnect@gmail.com</p>
    <p><strong>Instagram:</strong> @jasperfanpage</p>
    <p><strong>Facebook:</strong> facebook.com/jasperfancommunity</p>
    <p><strong>Twitter:</strong> @jasperofficial</p>
    <p><strong>Instagram:</strong> @faifadump_art</p>

    <br><hr><br>

    <p>Tell us your comments or any updates for more interactive and updated information.</p>

    <!-- Contact Form Section -->
    <section class="contact-form">
      <h3>Send us a message</h3>
  
      <?php if ($success): ?>
        <p id="successMsg" class="success-message">✅ Thank you! Your message has been sent successfully.</p>
      <?php endif; ?>

      <form action="contact.php" method="post">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>

        <label for="message">Message:</label>
        <textarea id="message" name="message" rows="5" required></textarea>

        <button type="submit" name="submit">Send Message</button>
      </form>
    </section>
  </main>

  <footer>
    <p>&copy; 2025 FAH|SKY STORY | Educational Project</p>
  </footer>

  <?php if ($success): ?>
  <script>
    // Hide the success message after 10 seconds
    setTimeout(function() {
      const msg = document.getElementById('successMsg');
      if(msg) msg.style.display = 'none';
    }, 10000); // 10000 milliseconds = 10 seconds
  </script>
  <?php endif; ?>
</body>
</html>
