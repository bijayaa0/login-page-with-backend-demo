 <!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Facebook Login Practice</title>
<style>
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: Helvetica, Arial, sans-serif; }
    body { background-color: #f0f2f5; display: flex; flex-direction: column; height: 100vh; }

    /* Container for split layout */
    .container { 
        display: flex; flex: 1; align-items: center; justify-content: center; 
        padding: 40px; gap: 40px; 
        margin-top: -50px; 
        flex-wrap: wrap; /* ensures layout doesn’t break on small screens */
    }

    /* Left column for collage */
    .left-content { 
        max-width: 650px;
        display: flex; justify-content: center; align-items: center; 
        padding: 20px;
    }

    .fb-hero-collage { 
        width: 100%; 
        max-height: 85vh;
        object-fit: contain; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08); 
    }

    /* Right column login */
    .right-content { display: flex; align-items: center; justify-content: center; width: 100%; max-width: 400px; }

    .login-card { 
        background: white; padding: 25px 20px 20px; border-radius: 8px; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
        width: 100%; display: flex; flex-direction: column; gap: 15px;
    }

    input { 
        width: 100%; padding: 14px; border: 1px solid #dddfe2; 
        border-radius: 6px; font-size: 17px; outline: none; 
    }
    input:focus { border-color: #0866ff; box-shadow: 0 0 0 2px #e7f3ff; }

    /* Fix placeholders by ensuring full width for both fields */
    input[name="email"] { padding-right: 14px; } /* no icon here */
    .pass-container input { padding-right: 40px; } /* space for toggle icon */

    /* Password toggle */
    .pass-container { position: relative; width: 100%; }

    .btn-login { 
        background-color: #0866ff; color: white; border: none; 
        border-radius: 6px; padding: 12px; font-size: 20px; 
        font-weight: bold; cursor: pointer; 
    }
    .btn-login:hover { background-color: #0055d4; }

    .forgot { color: #0866ff; text-decoration: none; font-size: 14px; text-align: center; }
    hr { border: 0; border-top: 1px solid #dadde1; margin: 10px 0; }
    .btn-new { 
        background-color: #42b72a; color: white; border: none; 
        border-radius: 6px; padding: 12px; font-size: 17px; 
        font-weight: bold; cursor: pointer; width: fit-content; align-self: center;
    }

    /* Ensure toggle icon doesn't shrink input */
    #togglePassword { 
        position: absolute; right: 12px; top: 50%; transform: translateY(-50%); 
        width: 18px; height: 18px; cursor: pointer; 
        display: flex; align-items: center; justify-content: center; 
    }
    #togglePassword div:first-child {
        width: 100%; height: 2px; background: #606770; border-radius: 1px;
    }
    #togglePassword div:last-child {
        width: 6px; height: 6px; background: #606770; border-radius: 50%; margin-top: 3px;
    }
</style>
</head>
<body>

<div class="container">
    <div class="left-content">
        <img src="U45qBJmWVHU.png" alt="Facebook Social Media Collage" class="fb-hero-collage">
    </div>

    <div class="right-content">
        <form class="login-card" action="process.php" method="POST">
            <input type="text" name="email" placeholder="Email address or phone number" required>
            
            <div class="pass-container">
                <input type="password" id="password" name="password" placeholder="Password" required>
                <div id="togglePassword">
                    <div></div>
                    <div></div>
                </div>
            </div>

            <button type="submit" class="btn-login">Log in</button>
            <a href="#" class="forgot">Forgotten password?</a>
            <hr>
            <button type="button" class="btn-new">Create new account</button>
        </form>
    </div>
</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordField = document.getElementById('password');

    togglePassword.addEventListener('click', () => {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        togglePassword.style.opacity = type === 'password' ? '1' : '0.5';
    });
</script>

</body>
</html> 
