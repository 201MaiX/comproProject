<?php
  include("connectdb.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>Login - Online Course Platform</title>
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&amp;display=swap"
    rel="stylesheet" />
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#0d7ff2",
            "background-light": "#f5f7f8",
            "background-dark": "#101922",
            "neutral-light": "#ffffff",
            "neutral-dark": "#1a2a3a",
            "neutral-light-accent": "#e3e8ed",
            "neutral-dark-accent": "#243b55",
            "text-light": "#0f172a",
            "text-dark": "#f8fafc",
            "text-light-accent": "#64748b",
            "text-dark-accent": "#94a3b8"
          },
          fontFamily: {
            "display": ["Manrope"]
          },
          borderRadius: {
            "DEFAULT": "0.5rem",
            "lg": "1rem",
            "xl": "1.5rem",
            "full": "9999px"
          },
        },
      },
    }
  </script>
</head>
<header class="w-full">
  <div class="container mx-auto px-6 py-4 flex justify-between items-center">
    <div class="flex items-center gap-3">
      <div class="w-8 h-8 text-primary">
        <svg fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
          <path
            d="M44 11.2727C44 14.0109 39.8386 16.3957 33.69 17.6364C39.8386 18.877 44 21.2618 44 24C44 26.7382 39.8386 29.123 33.69 30.3636C39.8386 31.6043 44 33.9891 44 36.7273C44 40.7439 35.0457 44 24 44C12.9543 44 4 40.7439 4 36.7273C4 33.9891 8.16144 31.6043 14.31 30.3636C8.16144 29.123 4 26.7382 4 24C4 21.2618 8.16144 18.877 14.31 17.6364C8.16144 16.3957 4 14.0109 4 11.2727C4 7.25611 12.9543 4 24 4C35.0457 4 44 7.25611 44 11.2727Z"
            fill="currentColor"></path>
        </svg>
      </div>
      <h1 class="text-2xl font-bold text-gray-900 dark:text-white">EduSite</h1>
    </div>
    <div class="flex items-center gap-6">
      <nav class="hidden md:flex items-center gap-6">
        <a class="text-sm font-medium hover:text-primary dark:hover:text-primary" href="index.php">Home</a>
        <a class="text-sm font-medium hover:text-primary dark:hover:text-primary" href="course.php">Courses</a>
        <a class="text-sm font-medium hover:text-primary dark:hover:text-primary" href="Contact">Contact</a>
      </nav>
    </div>
  </div>
</header>

<body class="bg-background-light dark:bg-background-dark font-display text-text-light dark:text-text-dark">
  <div class="flex items-center justify-center min-h-screen">
    <div class="w-full max-w-md p-8 space-y-8 bg-neutral-light dark:bg-neutral-dark rounded-xl shadow-lg">
      <div class="text-center">
        <h1 class="text-3xl font-bold text-text-light dark:text-text-dark">Welcome Back!</h1>
        <p class="mt-2 text-text-light-accent dark:text-text-dark-accent">Please enter your details to sign in.</p>
      </div>
      <form action="processlogin.php" class="mt-8 space-y-6" method="POST">
        <div class="space-y-4">
          <div>
            <label class="sr-only" for="email-address">Username or Email</label>
            <input autocomplete="email"
              class="w-full px-4 py-3 bg-background-light dark:bg-background-dark border border-neutral-light-accent dark:border-neutral-dark-accent rounded-lg placeholder-text-light-accent dark:placeholder-text-dark-accent focus:outline-none focus:ring-2 focus:ring-primary/50"
              id="username" name="username" placeholder="Username" required="" type="text" />
          </div>
          <div>
            <label class="sr-only" for="password">Password</label>
            <input autocomplete="current-password"
              class="w-full px-4 py-3 bg-background-light dark:bg-background-dark border border-neutral-light-accent dark:border-neutral-dark-accent rounded-lg placeholder-text-light-accent dark:placeholder-text-dark-accent focus:outline-none focus:ring-2 focus:ring-primary/50"
              id="password" name="password" placeholder="Password" required="" type="password" />
          </div>
        </div>
        <div class="flex items-center justify-end">
          <div class="text-sm">
            <a class="font-medium text-primary hover:text-primary/80" href="#">
              Forgot Password?
            </a>
          </div>
        </div>
        <div>
          <button
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
            type="submit">
            Login
          </button>
        </div>
      </form>
      <p class="mt-6 text-center text-sm text-text-light-accent dark:text-text-dark-accent">
        Don't have an account?
        <a class="font-medium text-primary hover:text-primary/80" href="register.php">
          Register Now
        </a>
      </p>
    </div>
  </div>

</body>

</html>