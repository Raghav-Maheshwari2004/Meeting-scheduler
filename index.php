<?php
require_once __DIR__ . '/auth.php';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Meeting Scheduler - Welcome</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --primary-color: #4f46e5;
      --primary-hover: #4338ca;
      --secondary-color: #6b7280;
      --success-color: #10b981;
      --danger-color: #ef4444;
      --light-bg: #f9fafb;
      --card-bg: #ffffff;
      --border-color: #e5e7eb;
      --text-primary: #111827;
      --text-secondary: #4b5563;
      --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
      --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
      --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      --transition: all 0.2s ease-in-out;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
      background-color: #f3f4f6;
      color: var(--text-primary);
      line-height: 1.6;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 2rem;
    }

    .container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
    }

    .logo {
      text-align: center;
      margin-bottom: 3rem;
    }

    .logo h1 {
      font-size: 2.5rem;
      font-weight: 800;
      background: linear-gradient(90deg, var(--primary-color), #7c3aed);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      margin-bottom: 0.5rem;
    }

    .logo p {
      color: var(--text-secondary);
      font-size: 1.125rem;
    }

    .grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      margin: 0 auto;
      max-width: 1000px;
    }

    .card {
      background-color: var(--card-bg);
      border-radius: 1rem;
      padding: 2rem;
      box-shadow: var(--shadow);
      transition: var(--transition);
      border: 1px solid var(--border-color);
    }

    .card:hover {
      box-shadow: var(--shadow-md);
      transform: translateY(-2px);
    }

    .card h2 {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--text-primary);
      margin-bottom: 1.5rem;
      text-align: center;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1.25rem;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    label {
      font-weight: 500;
      color: var(--text-secondary);
      font-size: 0.9375rem;
    }

    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 0.75rem 1rem;
      border: 1px solid var(--border-color);
      border-radius: 0.5rem;
      font-size: 1rem;
      transition: var(--transition);
    }

    input[type="email"]:focus,
    input[type="password"]:focus {
      outline: none;
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 0.75rem 1.5rem;
      border-radius: 0.5rem;
      font-weight: 500;
      font-size: 1rem;
      cursor: pointer;
      transition: var(--transition);
      text-decoration: none;
      border: none;
      margin-top: 0.5rem;
    }

    .btn-primary {
      background-color: var(--primary-color);
      color: white;
    }

    .btn-primary:hover {
      background-color: var(--primary-hover);
      transform: translateY(-1px);
    }

    .btn-secondary {
      background-color: white;
      color: var(--primary-color);
      border: 1px solid var(--primary-color);
    }

    .btn-secondary:hover {
      background-color: #f5f3ff;
      transform: translateY(-1px);
    }

    .divider {
      display: flex;
      align-items: center;
      text-align: center;
      margin: 1.5rem 0;
      color: var(--text-secondary);
      font-size: 0.875rem;
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      border-bottom: 1px solid var(--border-color);
    }

    .divider:not(:empty)::before {
      margin-right: 1.5rem;
    }

    .divider:not(:empty)::after {
      margin-left: 1.5rem;
    }

    .auth-footer {
      text-align: center;
      margin-top: 2rem;
      color: var(--text-secondary);
      font-size: 0.875rem;
    }

    .auth-footer a {
      color: var(--primary-color);
      text-decoration: none;
      font-weight: 500;
    }

    .auth-footer a:hover {
      text-decoration: underline;
    }

    .error-message {
      background-color: #fef2f2;
      color: #b91c1c;
      padding: 0.75rem 1rem;
      border-radius: 0.5rem;
      margin-bottom: 1.5rem;
      font-size: 0.875rem;
      text-align: center;
      border: 1px solid #fecaca;
    }

    @media (max-width: 768px) {
      body {
        padding: 1.5rem;
      }
      
      .grid {
        grid-template-columns: 1fr;
        max-width: 400px;
      }
      
      .logo h1 {
        font-size: 2rem;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="logo">
      <h1>Meeting Scheduler</h1>
      
    </div>

    <?php if ($user): ?>
      <div class="card" style="max-width: 500px; margin: 0 auto; text-align: center;">
        <h2>Welcome back, <?php echo htmlspecialchars(explode('@', $user['email'])[0]); ?>!</h2>
        <p style="margin-bottom: 1.5rem; color: var(--text-secondary);">You're already logged in.</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
          <a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a>
          <a href="logout.php" class="btn btn-secondary">Logout</a>
        </div>
      </div>
    <?php else: ?>
      <div class="grid">
        <div class="card">
          <h2>Log In</h2>
          <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_credentials'): ?>
            <div class="error-message">
              Invalid email or password. Please try again.
            </div>
          <?php endif; ?>
          <form method="post" action="login.php">
            <div class="form-group">
              <label for="email">Email</label>
              <input 
                type="email" 
                id="email" 
                name="email" 
                placeholder="Enter your email" 
                required 
                autofocus
              />
            </div>
            <div class="form-group">
              <div style="display: flex; justify-content: space-between; align-items: center;">
                <label for="password">Password</label>
                <a href="#" style="font-size: 0.8125rem; color: var(--primary-color); text-decoration: none;">
                  Forgot password?
                </a>
              </div>
              <input 
                type="password" 
                id="password" 
                name="password" 
                placeholder="........"
                required
              />
            </div>
            <button type="submit" class="btn btn-primary">Sign In</button>
          </form>
          
           </div>

        <div class="card">
          <h2>Create Account</h2>
          <?php if (isset($_GET['error']) && $_GET['error'] === 'email_taken'): ?>
            <div class="error-message">
              This email is already registered. Please use a different email or log in.
            </div>
          <?php endif; ?>
          <form method="post" action="signup.php">
            <div class="form-group">
              <label for="signup-email">Email</label>
              <input 
                type="email" 
                id="signup-email" 
                name="email" 
                placeholder="Enter your email" 
                required
              />
            </div>
            <div class="form-group">
              <label for="signup-password">Password</label>
              <input 
                type="password" 
                id="signup-password" 
                name="password" 
                placeholder="......." 
                minlength="4" 
                required
              />
              <small style="font-size: 0.75rem; color: var(--text-secondary); margin-top: 0.25rem;">
                Minimum 4 characters
              </small>
            </div>
            <button type="submit" class="btn btn-primary">Create Account</button>
          </form>
          
         </div>
      </div>
    <?php endif; ?>
  </div>
</body>
</html>
