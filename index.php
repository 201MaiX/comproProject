<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <link href="https://fonts.googleapis.com" rel="preconnect" />
  <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
  <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;700;800&amp;display=swap"
    rel="stylesheet" />
  <title>Stitch Design</title>
  <link href="data:image/x-icon;base64," rel="icon" type="image/x-icon" />
  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script>
    tailwind.config = {
      darkMode: "class",
      theme: {
        extend: {
          colors: {
            primary: "#0d7ff2",
            "background-light": "#f5f7f8",
            "background-dark": "#101922",
          },
          fontFamily: {
            display: ["Manrope"],
          },
          borderRadius: {
            DEFAULT: "0.5rem",
            lg: "1rem",
            xl: "1.5rem",
            full: "9999px",
          },
        },
      },
    };
  </script>
</head>

<body class="bg-background-light dark:bg-background-dark font-display text-slate-800 dark:text-slate-200">
  <div class="flex min-h-screen w-full flex-col">
    <header
      class="sticky top-0 z-10 border-b border-slate-200/80 bg-background-light/80 px-4 py-3 backdrop-blur-lg dark:border-slate-800/80 dark:bg-background-dark/80 sm:px-6 lg:px-8">
      <div class="mx-auto flex max-w-7xl items-center justify-between">
        <div class="flex items-center gap-4">
          <svg class="h-8 w-8 text-primary" fill="none" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
            <path
              d="M44 11.2727C44 14.0109 39.8386 16.3957 33.69 17.6364C39.8386 18.877 44 21.2618 44 24C44 26.7382 39.8386 29.123 33.69 30.3636C39.8386 31.6043 44 33.9891 44 36.7273C44 40.7439 35.0457 44 24 44C12.9543 44 4 40.7439 4 36.7273C4 33.9891 8.16144 31.6043 14.31 30.3636C8.16144 29.123 4 26.7382 4 24C4 21.2618 8.16144 18.877 14.31 17.6364C8.16144 16.3957 4 14.0109 4 11.2727C4 7.25611 12.9543 4 24 4C35.0457 4 44 7.25611 44 11.2727Z"
              fill="currentColor"></path>
          </svg>
          <h1 class="text-xl font-bold text-slate-900 dark:text-white">
            EduCourse
          </h1>
        </div>
        <nav class="hidden items-center gap-8 lg:flex">
          <a href="index.php"
            class="text-sm font-medium text-slate-600 hover:text-primary dark:text-slate-300 dark:hover:text-primary">Home</a>
          <a href="courses.php"
            class="text-sm font-medium text-slate-600 hover:text-primary dark:text-slate-300 dark:hover:text-primary">All
            Courses</a>
          <a href="contact.php"
            class="text-sm font-medium text-slate-600 hover:text-primary dark:text-slate-300 dark:hover:text-primary">Contact</a>
          <a href="faq.php"
            class="text-sm font-medium text-slate-600 hover:text-primary dark:text-slate-300 dark:hover:text-primary">FAQ</a>
        </nav>

        <div class="flex items-center gap-2">
          <button onclick="window.location.href='login.php'"
            class="hidden rounded bg-slate-200 px-4 py-2 text-sm font-bold text-slate-800 transition-colors hover:bg-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 sm:block">
            Login/Register
          </button>
          <button
            class="rounded p-2 text-slate-600 transition-colors hover:bg-slate-200 hover:text-primary dark:text-slate-400 dark:hover:bg-slate-800 dark:hover:text-primary">
            <svg fill="currentColor" height="20px" viewBox="0 0 256 256" width="20px"
              xmlns="http://www.w3.org/2000/svg">
              <path
                d="M222.14,58.87A8,8,0,0,0,216,56H54.68L49.79,29.14A16,16,0,0,0,34.05,16H16a8,8,0,0,0,0,16h18L59.56,172.29a24,24,0,0,0,5.33,11.27,28,28,0,1,0,44.4,8.44h45.42A27.75,27.75,0,0,0,152,204a28,28,0,1,0,28-28H83.17a8,8,0,0,1-7.87-6.57L72.13,152h116a24,24,0,0,0,23.61-19.71l12.16-66.86A8,8,0,0,0,222.14,58.87ZM96,204a12,12,0,1,1-12-12A12,12,0,0,1,96,204Zm96,0a12,12,0,1,1-12-12A12,12,0,0,1,192,204Zm4-74.57A8,8,0,0,1,188.1,136H69.22L57.59,72H206.41Z">
              </path>
            </svg>
          </button>
        </div>
      </div>
    </header>
    <main class="flex-grow">
      <section class="relative flex min-h-[60vh] items-center justify-center bg-cover bg-center py-20 md:min-h-[80vh]"
        style='background-image: linear-gradient(rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.5) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuBOcUUXEawOzO3cv0i-tVbrsZmyoWRpIlRQsk9HbIxjQYUd0y1TIvIvQ1zINeM0qOxPNRISkMfhyIIKKv7i0McpTJmvbWQ331OvAkNuhqP-eniurPMi2gSoaH-78AwdcgIS8SNCr8AIGUIZDpsChS2ViSVJQu5YErMrUP9zMXkPY5dR2_naueCsi3MHrMKFwmGFUBUEFZBHN0rvvETY9oCZc_3w0V6dxwvT0veAn6Py_32v2wcoDHuStt2g1ra1K_gcbTfxpM7fTck");'>
        <div class="container mx-auto px-4 text-center text-white sm:px-6 lg:px-8">
          <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl md:text-6xl">
            Learn Anytime, Anywhere
          </h1>
          <p class="mx-auto mt-6 max-w-2xl text-lg text-slate-200">
            Unlock your potential with our diverse range of online courses.
            Learn from industry experts and gain valuable skills at your own
            pace.
          </p>
          <a href="courses.php"
            class="mt-8 inline-block rounded-lg bg-primary px-8 py-3 text-base font-bold text-white transition-transform hover:scale-105"
            href="#">
            Browse Courses
          </a>
        </div>
      </section>
      <section class="bg-background-light py-12 dark:bg-background-dark">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
          <div class="relative mx-auto -mt-24 max-w-2xl rounded-lg bg-white p-2 shadow-lg dark:bg-slate-900">
            <div class="relative">
              <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4">
                <svg class="h-5 w-5 text-slate-400" fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px"
                  xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z">
                  </path>
                </svg>
              </div>
              <input
                class="w-full rounded-lg border-transparent bg-slate-100 py-4 pl-12 pr-4 text-slate-900 placeholder:text-slate-400 focus:border-primary focus:ring-primary dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500"
                placeholder="Search for courses" type="search" />
            </div>
          </div>
        </div>
      </section>
      <section class="py-16 sm:py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
          <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
            Featured Courses
          </h2>
          <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            <div
              class="group flex flex-col overflow-hidden rounded-lg bg-white shadow-md transition-shadow hover:shadow-xl dark:bg-slate-900">
              <div class="aspect-w-16 aspect-h-9">
                <img alt="Web Development" class="h-full w-full object-cover"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuCCPF9_YgomLliyQ5HikHBljWDIYwExYlfbN6tJ20pGBdsMtuahqORqjoYztSLyW7bsi5t_swNN4GApPbHIwKh95s0IFNnkhwRqv1Rq5aVmYkRHaEgwpKqIDUHMt53wzd-MhBbgosoZZdyyhRQGb6lFU-EjW5XTCj_e7A5cf1k1isnrHidgNGJqvKN5emgm0DZ5JHqfMeKYYtDayHe6Q9s3-ggOJ_KoJJSLOt7n1bdDawCMt8Va6TxVJxBj5k8lHW8eSZzdIerjoQQ" />
              </div>
              <div class="flex flex-1 flex-col p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">
                  Web Development Fundamentals
                </h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                  Learn the basics of HTML, CSS, and JavaScript to build
                  interactive websites.
                </p>
                <div class="mt-auto pt-4">
                  <button
                    class="w-full rounded bg-primary/10 px-4 py-2 text-sm font-bold text-primary transition-colors hover:bg-primary/20 dark:bg-primary/20 dark:hover:bg-primary/30">
                    View Details
                  </button>
                </div>
              </div>
            </div>
            <div
              class="group flex flex-col overflow-hidden rounded-lg bg-white shadow-md transition-shadow hover:shadow-xl dark:bg-slate-900">
              <div class="aspect-w-16 aspect-h-9">
                <img alt="UI/UX Design" class="h-full w-full object-cover"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuCvxaSbGrTiK7qdgrvUHXKMowuJiQRQMnKDxjUjXOC89eKCL4dREzcon0Ydoio-DpHCBnUULU3-RHo1P8QAjO0-eLCgO_4N7glp9Oys24QiRkInh89BwEdnJOKtpmgbI1S7LtA_nUyQ_vlqVmv7p-wTcuCOqGMe2SUC4D6onuwcX3NHFK5zQxJdu3ZZz_0rzwsZfadR58TVO-ERajFbxe-o9DyDa694K7BQeJTGUZL4H-UlauMDqe4M7GaeE62nEOOGmRP1tqwXV9U" />
              </div>
              <div class="flex flex-1 flex-col p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">
                  UI/UX Design Principles
                </h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                  Master the principles of user interface and user experience
                  design.
                </p>
                <div class="mt-auto pt-4">
                  <button
                    class="w-full rounded bg-primary/10 px-4 py-2 text-sm font-bold text-primary transition-colors hover:bg-primary/20 dark:bg-primary/20 dark:hover:bg-primary/30">
                    View Details
                  </button>
                </div>
              </div>
            </div>
            <div
              class="group flex flex-col overflow-hidden rounded-lg bg-white shadow-md transition-shadow hover:shadow-xl dark:bg-slate-900">
              <div class="aspect-w-16 aspect-h-9">
                <img alt="Data Science" class="h-full w-full object-cover"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuDW7PHExwHWHeLK7jXyoMohyUFb2XL97EitHbqA5XOo2dKjK0FXrp75G4cXqlOn_ySJLHiYx5R3_VxjZM_zt3XKBncenk19pMpDXga1NYXyywRtuwASLhAKZXTrg_zam_TncXulOAC09XGEoiQdJ0BuvK6kaj-uCcTix9qfD-qj3jlBBYMUoPQ-MA2u1AcFjkyD_dsLk_t5E6SsgeWZBMLIgg-zW2km2j0g-F2P6aZl7ZaZf0LGE60jfEJY8F7V0nQhC7SCzZVXraw" />
              </div>
              <div class="flex flex-1 flex-col p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">
                  Data Science Essentials
                </h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                  Explore the fundamentals of data analysis, visualization,
                  and machine learning.
                </p>
                <div class="mt-auto pt-4">
                  <button
                    class="w-full rounded bg-primary/10 px-4 py-2 text-sm font-bold text-primary transition-colors hover:bg-primary/20 dark:bg-primary/20 dark:hover:bg-primary/30">
                    View Details
                  </button>
                </div>
              </div>
            </div>
            <div
              class="group flex flex-col overflow-hidden rounded-lg bg-white shadow-md transition-shadow hover:shadow-xl dark:bg-slate-900">
              <div class="aspect-w-16 aspect-h-9">
                <img alt="Project Management" class="h-full w-full object-cover"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuBqA3lMRq-Nf9Npd0BIMjCEO02xN-vZzvXaxalECH6vdMfb2beswNCt3mZuizWbY-Q7F7WG_t0rKr4ODDcgL117KhpF4vRZWDflF0rbBez5NDlbxOOpopZzd0LHe2PbYxp9c1oeIMhOWaNrNWoWS15XC0R8v_qj-bU09Byut2qgqiYqn2ztJEB8UtDibD6c5G_QJ5GlUG19SQfYuSkxZutARrQJXvETzmOsSMU5Y5osW6WDRnt55zSPrxvU-ObD_S43iw7lFAq1Kz4" />
              </div>
              <div class="flex flex-1 flex-col p-6">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-white">
                  Project Management Mastery
                </h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">
                  Gain the skills to effectively plan, execute, and manage
                  projects.
                </p>
                <div class="mt-auto pt-4">
                  <button
                    class="w-full rounded bg-primary/10 px-4 py-2 text-sm font-bold text-primary transition-colors hover:bg-primary/20 dark:bg-primary/20 dark:hover:bg-primary/30">
                    View Details
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section class="bg-slate-100 py-16 dark:bg-slate-900/50 sm:py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
          <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
              Benefits of Learning with Us
            </h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">
              We offer high-quality online courses designed to help you
              achieve your learning goals.
            </p>
          </div>
          <div class="mt-12 grid gap-8 md:grid-cols-3 md:gap-12">
            <div class="text-center">
              <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px"
                  xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M230.92,212c-15.23-26.33-38.7-45.21-66.09-54.16a72,72,0,1,0-73.66,0C63.78,166.78,40.31,185.66,25.08,212a8,8,0,1,0,13.85,8c18.84-32.56,52.14-52,89.07-52s70.23,19.44,89.07,52a8,8,0,1,0,13.85-8ZM72,96a56,56,0,1,1,56,56A56.06,56.06,0,0,1,72,96Z">
                  </path>
                </svg>
              </div>
              <h3 class="mt-6 text-lg font-semibold text-slate-900 dark:text-white">
                Expert Instructors
              </h3>
              <p class="mt-2 text-base text-slate-600 dark:text-slate-400">
                Learn from experienced professionals and industry leaders.
              </p>
            </div>
            <div class="text-center">
              <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px"
                  xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm64-88a8,8,0,0,1-8,8H128a8,8,0,0,1-8-8V72a8,8,0,0,1,16,0v48h48A8,8,0,0,1,192,128Z">
                  </path>
                </svg>
              </div>
              <h3 class="mt-6 text-lg font-semibold text-slate-900 dark:text-white">
                Flexible Learning
              </h3>
              <p class="mt-2 text-base text-slate-600 dark:text-slate-400">
                Study at your own pace, anytime, anywhere.
              </p>
            </div>
            <div class="text-center">
              <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-lg bg-primary/10 text-primary">
                <svg fill="currentColor" height="24px" viewBox="0 0 256 256" width="24px"
                  xmlns="http://www.w3.org/2000/svg">
                  <path
                    d="M248,128a56,56,0,1,0-96,39.14V224a8,8,0,0,0,11.58,7.16L192,216.94l28.42,14.22A8,8,0,0,0,232,224V167.14A55.81,55.81,0,0,0,248,128ZM192,88a40,40,0,1,1-40,40A40,40,0,0,1,192,88Zm3.58,112.84a8,8,0,0,0-7.16,0L168,211.06V178.59a55.94,55.94,0,0,0,48,0v32.47ZM136,192a8,8,0,0,1-8,8H40a16,16,0,0,1-16-16V56A16,16,0,0,1,40,40H216a16,16,0,0,1,16,16,8,8,0,0,1-16,0H40V184h88A8,8,0,0,1,136,192Zm-16-56a8,8,0,0,1-8,8H72a8,8,0,0,1,0-16h40A8,8,0,0,1,120,136Zm0-32a8,8,0,0,1-8,8H72a8,8,0,0,1,0-16h40A8,8,0,0,1,120,104Z">
                  </path>
                </svg>
              </div>
              <h3 class="mt-6 text-lg font-semibold text-slate-900 dark:text-white">
                Certificates of Completion
              </h3>
              <p class="mt-2 text-base text-slate-600 dark:text-slate-400">
                Earn certificates to showcase your newly acquired skills.
              </p>
            </div>
          </div>
        </div>
      </section>
      <section class="py-16 sm:py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
          <h2 class="text-center text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
            Student Testimonials
          </h2>
          <div class="mx-auto mt-12 grid max-w-lg gap-8 lg:max-w-none lg:grid-cols-3">
            <div class="flex flex-col rounded-lg bg-white p-6 shadow-md dark:bg-slate-900">
              <div class="flex items-center">
                <img alt="Sophia Clark" class="h-12 w-12 rounded-full"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuCmgHRasJgt1IkpFntzzyOKTJBF7ME-jz5k0BcMhWR32MPGHAS5GWA6NXeTvk1FvR5cNr5vuvGVC6H2P6krrGoHk_8VGQ1QyFtl2t-zzn7rsZC3MZ3KGrMiLe-9cyfSiDLYhlao9JfnEMUb5UaLH_Szj0SMmFqolNxlVRfXLGOA6n2YfunQNqxMSfmPR-9McfYRn_zOomjgS-WmrO4nIrMZofU_76a07kVQnCz1dg3ocir_Bys0I2nM3L0sD9HJBbhR90BFcgSeLZw" />
                <div class="ml-4">
                  <div class="text-sm font-semibold text-slate-900 dark:text-white">
                    Sophia Clark
                  </div>
                  <div class="text-sm text-slate-500 dark:text-slate-400">
                    2023-08-15
                  </div>
                </div>
              </div>
              <div class="mt-4 flex">
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
              </div>
              <p class="mt-4 text-base text-slate-600 dark:text-slate-400">
                "The Web Development course was fantastic! The instructor was
                knowledgeable and the content was well-structured. I highly
                recommend it."
              </p>
            </div>
            <div class="flex flex-col rounded-lg bg-white p-6 shadow-md dark:bg-slate-900">
              <div class="flex items-center">
                <img alt="Ethan Miller" class="h-12 w-12 rounded-full"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuC5vPqj2gEmJkjHAGMHJbmSmiE1NT9p1Pj_lCUPFaD87TbNFgjUytSuUG1ubYud7qtldCmhXnTeHoW5dD1zEd-ZSI2cg5bW1tTh_Iyl2rGPHecHYzB24EduQldiB9XOG8M45oCVvY1pmQJcSq2FgPxEWyp6GvnAdqwS39NFwTQvt4KSOe3wTxDCOc_B1gaMLa1fyRmXMbxhZiaQYaAALPRlYqGEDUHm0crgGevvz0wQ-vhvtkvY9QDZBT5dpSwnHIIfF4hnwjfRzek" />
                <div class="ml-4">
                  <div class="text-sm font-semibold text-slate-900 dark:text-white">
                    Ethan Miller
                  </div>
                  <div class="text-sm text-slate-500 dark:text-slate-400">
                    2023-09-22
                  </div>
                </div>
              </div>
              <div class="mt-4 flex">
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-slate-300 dark:text-slate-600" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M239.2,97.29a16,16,0,0,0-13.81-11L166,81.17,142.72,25.81h0a15.95,15.95,0,0,0-29.44,0L90.07,81.17,30.61,86.32a16,16,0,0,0-9.11,28.06L66.61,153.8,53.09,212.34a16,16,0,0,0,23.84,17.34l51-31,51.11,31a16,16,0,0,0,23.84-17.34l-13.51-58.6,45.1-39.36A16,16,0,0,0,239.2,97.29Zm-15.22,5-45.1,39.36a16,16,0,0,0-5.08,15.71L187.35,216v0l-51.07-31a15.9,15.9,0,0,0-16.54,0l-51,31h0L82.2,157.4a16,16,0,0,0-5.08-15.71L32,102.35a.37.37,0,0,1,0-.09l59.44-5.14a16,16,0,0,0,13.35-9.75L128,32.08l23.2,55.29a16,16,0,0,0,13.35,9.75L224,102.26S224,102.32,224,102.33Z">
                  </path>
                </svg>
              </div>
              <p class="mt-4 text-base text-slate-600 dark:text-slate-400">
                "I enjoyed the UI/UX Design course. It provided a solid
                foundation in design principles and tools. The projects were
                challenging and rewarding."
              </p>
            </div>
            <div class="flex flex-col rounded-lg bg-white p-6 shadow-md dark:bg-slate-900">
              <div class="flex items-center">
                <img alt="Olivia Davis" class="h-12 w-12 rounded-full"
                  src="https://lh3.googleusercontent.com/aida-public/AB6AXuAZ0aE0UNoTrQ9oNDeIrNtLs1z-Q0MtIIPlcRv0UzEd2cDyHO4WQfNamlsa9gg1-dZ98yf0gdWloY7OYZgTV5o0qU1PZ8YgUtxF3sa-uyOjXN5t52DxvTtofK61pU0_ZqFgqiFVJL8zVS3qZHCM15Ait_1qh-UvlxYYWp8ZyCzR-iD_UymQ6g1pMlTJBPz_iUcZUCLm8X3j-Uyw89fjUnwAUO69L-DY1RtKWLiRTYunLjTh8L4FchdfcovqaqEqvdY_-6MO9sdSvUE" />
                <div class="ml-4">
                  <div class="text-sm font-semibold text-slate-900 dark:text-white">
                    Olivia Davis
                  </div>
                  <div class="text-sm text-slate-500 dark:text-slate-400">
                    2023-10-10
                  </div>
                </div>
              </div>
              <div class="mt-4 flex">
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
                <svg class="h-5 w-5 text-primary" fill="currentColor" viewBox="0 0 256 256">
                  <path
                    d="M234.5,114.38l-45.1,39.36,13.51,58.6a16,16,0,0,1-23.84,17.34l-51.11-31-51,31a16,16,0,0,1-23.84-17.34L66.61,153.8,21.5,114.38a16,16,0,0,1,9.11-28.06l59.46-5.15,23.21-55.36a15.95,15.95,0,0,1,29.44,0h0L166,81.17l59.44,5.15a16,16,0,0,1,9.11,28.06Z">
                  </path>
                </svg>
              </div>
              <p class="mt-4 text-base text-slate-600 dark:text-slate-400">
                "The Data Science course exceeded my expectations. The
                instructor explained complex concepts clearly, and the
                hands-on exercises were invaluable."
              </p>
            </div>
          </div>
        </div>
      </section>
      <section class="bg-slate-100 py-16 dark:bg-slate-900/50 sm:py-24">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
          <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-3xl font-bold tracking-tight text-slate-900 dark:text-white">
              Stay Updated with Our Newsletter
            </h2>
            <p class="mt-4 text-lg text-slate-600 dark:text-slate-400">
              Get the latest course updates, exclusive offers, and learning
              tips delivered to your inbox.
            </p>
          </div>
          <form class="mx-auto mt-8 max-w-md">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
              <input
                class="flex-1 rounded-lg border-transparent bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-primary focus:ring-primary dark:bg-slate-800 dark:text-white dark:placeholder:text-slate-500"
                placeholder="Enter your email" type="email" />
              <button class="rounded-lg bg-primary px-5 py-3 font-bold text-white transition-transform hover:scale-105"
                type="submit">
                Subscribe
              </button>
            </div>
          </form>
        </div>
      </section>
    </main>
    <footer class="bg-background-light dark:bg-background-dark">
      <div class="container mx-auto px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center justify-between gap-6 md:flex-row">
          <div class="flex flex-wrap justify-center gap-x-6 gap-y-2">
            <a class="text-sm text-slate-600 hover:text-primary dark:text-slate-400 dark:hover:text-primary"
              href="#">About Us</a>
            <a class="text-sm text-slate-600 hover:text-primary dark:text-slate-400 dark:hover:text-primary"
              href="#">Privacy Policy</a>
            <a class="text-sm text-slate-600 hover:text-primary dark:text-slate-400 dark:hover:text-primary"
              href="#">Contact</a>
          </div>
          <div class="flex justify-center gap-4">
            <a class="text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="#">
              <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                  d="M22.46,6.54a.75.75,0,0,0-1.06,0l-6.72,6.72a.75.75,0,0,1-1.06,0L6.9,6.54a.75.75,0,0,0-1.06,0,.75.75,0,0,0,0,1.06l6.72,6.72c.68.69,1.78.69,2.47,0l6.72-6.72a.75.75,0,0,0,0-1.06Z">
                </path>
              </svg>
            </a>
            <a class="text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="#">
              <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                  d="M12,2A10,10,0,1,0,22,12,10,10,0,0,0,12,2Zm3,9.5H13.5v7H11.5v-7H10V10h1.5V8.2c0-1.21.57-2.2,2-2.2H15v1.5H14.15c-.25,0-.4.12-.4.43V10H15Z">
                </path>
              </svg>
            </a>
            <a class="text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="#">
              <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                <path
                  d="M12,2A10,10,0,1,0,22,12,10,10,0,0,0,12,2Zm4.2,6.1a.5.5,0,0,1,.5.5v6.8a.5.5,0,0,1-.5.5H7.8a.5.5,0,0,1-.5-.5V8.6a.5.5,0,0,1,.5-.5h8.4M12,9a3,3,0,1,0,3,3A3,3,0,0,0,12,9Zm3.9-1H14.1a.4.4,0,0,0-.4.4v1.8a.4.4,0,0,0,.4.4h1.8a.4.4,0,0,0,.4-.4V8.4A.4.4,0,0,0,15.9,8Z">
                </path>
              </svg>
            </a>
          </div>
        </div>
        <div
          class="mt-6 border-t border-slate-200 pt-6 text-center text-sm text-slate-500 dark:border-slate-800 dark:text-slate-400">
          <p>© 2024 EduCourse. All rights reserved.</p>
        </div>
      </div>
    </footer>
  </div>

</body>

</html>