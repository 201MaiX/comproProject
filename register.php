<?php
  include("connectdb.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1.0" name="viewport" />
  <title>EduSite - Registration</title>
  <link crossorigin="" href="https://fonts.gstatic.com/" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&amp;display=swap"
    rel="stylesheet" />
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            "primary": "#0d7ff2",
            "background-light": "#f5f7f8",
            "background-dark": "#101922",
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

<body class="bg-background-light dark:bg-background-dark font-display text-gray-800 dark:text-gray-200">
  <div class="flex flex-col min-h-screen">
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
            <a class="text-sm font-medium hover:text-primary dark:hover:text-primary" href="#">Home</a>
            <a class="text-sm font-medium hover:text-primary dark:hover:text-primary" href="#">Courses</a>
            <a class="text-sm font-medium hover:text-primary dark:hover:text-primary" href="#">Instructors</a>
            <a class="text-sm font-medium hover:text-primary dark:hover:text-primary" href="#">Pricing</a>
          </nav>
          <a class="px-4 py-2 text-sm font-bold bg-background-light dark:bg-background-dark text-gray-800 dark:text-gray-200 border border-gray-300 dark:border-gray-700 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-800"
            href="#">
            Log in
          </a>
        </div>
      </div>
    </header>
    <main class="flex-grow flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
      <div
        class="w-full max-w-md space-y-8 bg-white dark:bg-background-dark p-8 sm:p-10 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700">
        <div>
          <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900 dark:text-white">Create your account</h2>
        </div>
        <form action="processregis.php" class="mt-8 space-y-6" method="POST">
          <div class="space-y-4">
            <div>
              <label class="sr-only" for="full-name">Username</label>
              <input
                class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 dark:border-gray-700 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white bg-background-light dark:bg-gray-800 focus:outline-none focus:ring-primary focus:border-primary focus:z-10 text-sm"
                id="username" name="username" placeholder="Username" required="" type="text" />
            </div>
            <div>
              <label class="sr-only" for="email-address">Email</label>
              <input autocomplete="email"
                class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 dark:border-gray-700 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white bg-background-light dark:bg-gray-800 focus:outline-none focus:ring-primary focus:border-primary focus:z-10 text-sm"
                id="email" name="email" placeholder="Email" required="" type="email" />
            </div>
            <div>
              <label class="sr-only" for="password">Password</label>
              <input autocomplete="new-password"
                class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 dark:border-gray-700 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white bg-background-light dark:bg-gray-800 focus:outline-none focus:ring-primary focus:border-primary focus:z-10 text-sm"
                id="password" name="password" placeholder="Password" required="" type="password" />
            </div>
            <div>
              <label class="sr-only" for="confirm-password">Confirm Password</label>
              <input autocomplete="new-password"
                class="appearance-none rounded-lg relative block w-full px-4 py-3 border border-gray-300 dark:border-gray-700 placeholder-gray-500 dark:placeholder-gray-400 text-gray-900 dark:text-white bg-background-light dark:bg-gray-800 focus:outline-none focus:ring-primary focus:border-primary focus:z-10 text-sm"
                id="confirm-password" name="confirm-password" placeholder="Confirm Password" required=""
                type="password" />
            </div>
          </div>
          <div>
            <button
              class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-lg text-white bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
              type="submit">
              Register
            </button>
          </div>
        </form>
        <div class="text-center text-sm">
          <p class="text-gray-600 dark:text-gray-400">
            Already have an account?
            <a class="font-medium text-primary hover:text-primary/90" href="#">
              Log in
            </a>
          </p>
        </div>
      </div>
    </main>
  </div>

</body>

</html>