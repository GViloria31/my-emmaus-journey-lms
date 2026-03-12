<?php
session_start();

if (!isset($_SESSION['email'])) {
    echo '<script>window.location.href = "login.php";</script>';
    exit();
}

require_once('../reg/config.php');
try {
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT * FROM person WHERE EMAIL = :email";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['email' => $_SESSION['email']]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        echo '<script>
            alert("User not found.");
            window.location.href = "login.php";
            </script>';
        exit();
    }
} catch (PDOException $e) {
    echo 'Database error: ' . $e->getMessage();
}
?>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background-color: #f4f7fa;
    color: #333;
}

.profile-container {
    display: flex;
    flex-direction: column;
    max-width: 900px;
    margin: 0 auto;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.profile-header {
    display: flex;
    padding: 20px;
    border-bottom: 1px solid #eee;
    align-items: center;
}

.profile-header .profile-picture img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 20px;
}

.profile-header .profile-info h2 {
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 8px;
}

.profile-header .profile-info .email {
    font-size: 14px;
    color: #555;
}

.profile-content {
    padding: 20px;
}

.profile-content h3 {
    font-size: 18px;
    font-weight: 500;
    margin-bottom: 10px;
    color: #333;
}

.profile-content .profile-role p, .profile-content .contact-info ul {
    font-size: 16px;
    line-height: 1.5;
    color: #666;
}

.profile-content .contact-info ul {
    list-style: none;
    padding-left: 0;
}

.profile-content .contact-info li {
    margin-bottom: 8px;
}

.profile-content .contact-info b {
    font-weight: bold;
}

/* Mobile-specific Styles */
@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
        padding: 15px;
    }

    .profile-header .profile-picture img {
        width: 80px;
        height: 80px;
    }

    .profile-header .profile-info h2 {
        font-size: 22px;
    }

    .profile-header .profile-info .email {
        font-size: 13px;
    }

    .profile-content {
        padding: 15px;
    }

    .profile-content h3 {
        font-size: 16px;
    }

    .profile-content .profile-role p, .profile-content .contact-info ul {
        font-size: 14px;
    }

    .profile-content .contact-info li {
        font-size: 14px;
    }
}

@media (min-width: 1024px) {
    .profile-container {
        flex-direction: row;
        padding: 40px;
    }

    .profile-header {
        flex-direction: column;
        align-items: center;
        padding: 30px;
    }

    .profile-header .profile-picture img {
        width: 120px;
        height: 120px;
    }

    .profile-header .profile-info h2 {
        font-size: 28px;
    }

    .profile-content {
        padding: 30px;
    }
}
</style>
<body>
    <link href="css/user.css" rel="stylesheet">

    <div class="profile-container">
        <div class="profile-header">
            <div class="profile-picture">
                <img src="assets/profile-picture.png" alt="Profile Picture">
            </div>
            <div class="profile-info">
                <h2><?php echo htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastname']); ?></h2>
                <p class="email"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
        </div>

        <div class="profile-content">
            <section class="profile-role">
                <h3>Role</h3>
                <p>
                    <?php 
                        if ($user['IsUser']) {
                            echo "I am a Learner and a Servant of God's News. I am here to Learn.";
                        } elseif ($user['IsLecturer']) {
                            echo "I am a Seminarian and a Deliverer of God's News. I am here to Teach the Word of God.";
                        } elseif ($user['IsManager']) {
                            echo "I am an Organizer of tools and media. I am here to Maintain.";
                        } elseif ($user['IsAdmin']) {
                            echo "I am the Administrator. I oversee throughout the system.";
                        }
                    ?>
                </p>
            </section>

            <section class="contact-info">
                <h3>Information</h3>
                <ul>
                    <li><b>Full Name:</b> <?php echo htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['middlename']) . ' ' . htmlspecialchars($user['lastname']); ?></li>
                    <li><b>Email:</b> <?php echo htmlspecialchars($user['email']); ?></li>
                    <li><b>Gender:</b> <?php echo htmlspecialchars($user['gender']); ?></li>
                    <li><b>Birth Date:</b> <?php echo htmlspecialchars($user['birthdate']); ?></li>
                </ul>
            </section>
        </div>
    </div>
</body>
<script>
  var x = document.getElementById("headman");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "none";
  }
 </script>
 <script>
  function myFunction() {
    var x = document.getElementById("asshole");
  if (x.style.display === "block") {
    x.style.display = "none";
  } else {
    x.style.display = "none";
  }
</script>

