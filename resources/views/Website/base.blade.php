<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Greenfield Academy</title>
  <!-- TailwindCSS CDN (for quick start) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    html { scroll-behavior: smooth; }
    body { font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans", "Apple Color Emoji","Segoe UI Emoji"; }
  </style>
</head>
<body class="bg-white text-gray-800">

  <!-- Top Announcement -->
  <div class="w-full bg-emerald-600 text-white text-sm">
    <div class="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between">
      <p>🎓 Admissions for Fall 2025 are open!</p>
      <a href="#apply" class="underline underline-offset-4 hover:no-underline">Apply Now</a>
    </div>
  </div>

  <!-- Header / Navbar -->
  <header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="#" class="flex items-center gap-3">
        <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-600 text-white font-bold">GA</span>
        <span class="text-lg font-bold">Greenfield Academy</span>
      </a>
      <nav class="hidden md:flex items-center gap-8 font-medium">
        <a href="#about" class="hover:text-emerald-700">About</a>
        <a href="#programs" class="hover:text-emerald-700">Programs</a>
        <a href="#events" class="hover:text-emerald-700">Events</a>
        <a href="#news" class="hover:text-emerald-700">News</a>
        <a href="#contact" class="hover:text-emerald-700">Contact</a>
      </nav>
      <div class="hidden md:flex items-center gap-3">
        <a href="#tour" class="px-3 py-2 rounded-md border border-gray-300 hover:bg-gray-50">Book a Tour</a>
        <a href="#apply" class="px-4 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">Apply</a>
      </div>
      <button class="md:hidden inline-flex items-center justify-center h-10 w-10 rounded-lg border border-gray-200" aria-label="Open menu" onclick="document.getElementById('mnav').classList.toggle('hidden')">
        ☰
      </button>
    </div>
    <!-- Mobile nav -->
    <div id="mnav" class="md:hidden hidden border-t border-gray-100">
      <nav class="max-w-7xl mx-auto px-4 py-3 grid gap-2">
        <a href="#about" class="py-2">About</a>
        <a href="#programs" class="py-2">Programs</a>
        <a href="#events" class="py-2">Events</a>
        <a href="#news" class="py-2">News</a>
        <a href="#contact" class="py-2">Contact</a>
        <div class="flex gap-2 pt-2">
          <a href="#tour" class="flex-1 text-center px-3 py-2 rounded-md border border-gray-300 hover:bg-gray-50">Book a Tour</a>
          <a href="#apply" class="flex-1 text-center px-3 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">Apply</a>
        </div>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-emerald-50 via-white to-sky-50"></div>
    <div class="max-w-7xl mx-auto px-4 py-16 md:py-24 relative">
      <div class="grid md:grid-cols-2 gap-10 items-center">
        <div>
          <span class="inline-flex items-center gap-2 text-emerald-700 font-semibold mb-4">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-600"></span> Inspiring Learners Since 1998
          </span>
          <h1 class="text-4xl md:text-5xl font-extrabold leading-tight">
            A community where <span class="text-emerald-600">curiosity</span> grows and leaders are made.
          </h1>
          <p class="mt-4 text-lg text-gray-600">
            From kindergarten to grade 12, we offer a balanced, future-ready education that nurtures academics, creativity, and character.
          </p>
          <div class="mt-8 flex flex-wrap gap-3">
            <a href="#apply" class="px-6 py-3 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700">Start Your Application</a>
            <a href="#tour" class="px-6 py-3 rounded-lg border border-gray-300 hover:bg-gray-50">Schedule a Campus Tour</a>
          </div>
          <div class="mt-6 text-sm text-gray-500">100% graduation rate · STEM & Arts · Safe, inclusive campus</div>
        </div>
        <div class="relative">
          <div class="aspect-[4/3] rounded-2xl overflow-hidden ring-1 ring-gray-200 shadow-sm">
            <img
              class="h-full w-full object-cover"
              src="https://images.unsplash.com/photo-1588072432836-e10032774350?q=80&w=1600&auto=format&fit=crop"
              alt="Students learning together"
            />
          </div>
          <div class="hidden md:block absolute -bottom-6 -left-6 bg-white/90 backdrop-blur rounded-xl p-4 shadow ring-1 ring-gray-200">
            <p class="text-sm text-gray-600">Small class sizes • Dedicated teachers • Enrichment clubs</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Highlights -->
  <section id="about" class="py-14">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="p-6 rounded-2xl border border-gray-200">
          <h3 class="font-bold text-lg">Academic Excellence</h3>
          <p class="mt-2 text-gray-600">Rigorous curriculum with individual support to help every student thrive.</p>
        </div>
        <div class="p-6 rounded-2xl border border-gray-200">
          <h3 class="font-bold text-lg">STEM & Arts</h3>
          <p class="mt-2 text-gray-600">Robotics, coding, music, theatre, and visual arts woven into learning.</p>
        </div>
        <div class="p-6 rounded-2xl border border-gray-200">
          <h3 class="font-bold text-lg">Character & Community</h3>
          <p class="mt-2 text-gray-600">Leadership, empathy, and service programs that build strong citizens.</p>
        </div>
        <div class="p-6 rounded-2xl border border-gray-200">
          <h3 class="font-bold text-lg">Safe Campus</h3>
          <p class="mt-2 text-gray-600">Modern facilities, caring staff, and a culture of inclusion.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Programs -->
  <section id="programs" class="py-14 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex items-end justify-between gap-4 mb-8">
        <div>
          <h2 class="text-2xl md:text-3xl font-bold">Programs</h2>
          <p class="text-gray-600 mt-1">A complete pathway from early years to graduation.</p>
        </div>
        <a href="#apply" class="hidden sm:inline-flex px-4 py-2 rounded-md bg-emerald-600 text-white hover:bg-emerald-700">Apply</a>
      </div>
      <div class="grid md:grid-cols-3 gap-6">
        <div class="rounded-2xl bg-white border border-gray-200 overflow-hidden">
          <img class="h-44 w-full object-cover" src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?q=80&w=1600&auto=format&fit=crop" alt="Elementary" />
          <div class="p-6">
            <h3 class="font-semibold text-lg">Elementary (K–5)</h3>
            <p class="mt-2 text-gray-600">Foundational literacy, numeracy, and joyful discovery.</p>
          </div>
        </div>
        <div class="rounded-2xl bg-white border border-gray-200 overflow-hidden">
          <img class="h-44 w-full object-cover" src="https://images.unsplash.com/photo-1529070538774-1843cb3265df?q=80&w=1600&auto=format&fit=crop" alt="Middle School" />
          <div class="p-6">
            <h3 class="font-semibold text-lg">Middle School (6–8)</h3>
            <p class="mt-2 text-gray-600">Inquiry-based learning, clubs, and emerging leadership.</p>
          </div>
        </div>
        <div class="rounded-2xl bg-white border border-gray-200 overflow-hidden">
          <img class="h-44 w-full object-cover" src="https://images.unsplash.com/photo-1513258496099-48168024aec0?q=80&w=1600&auto=format&fit=crop" alt="High School" />
          <div class="p-6">
            <h3 class="font-semibold text-lg">High School (9–12)</h3>
            <p class="mt-2 text-gray-600">AP courses, internships, college & career guidance.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats -->
  <section class="py-14">
    <div class="max-w-7xl mx-auto px-4">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
        <div class="p-6 rounded-xl border border-gray-200">
          <div class="text-3xl font-extrabold text-emerald-600">100%</div>
          <p class="text-gray-600 mt-1">Graduation Rate</p>
        </div>
        <div class="p-6 rounded-xl border border-gray-200">
          <div class="text-3xl font-extrabold text-emerald-600">15:1</div>
          <p class="text-gray-600 mt-1">Student–Teacher</p>
        </div>
        <div class="p-6 rounded-xl border border-gray-200">
          <div class="text-3xl font-extrabold text-emerald-600">30+</div>
          <p class="text-gray-600 mt-1">Clubs & Teams</p>
        </div>
        <div class="p-6 rounded-xl border border-gray-200">
          <div class="text-3xl font-extrabold text-emerald-600">1998</div>
          <p class="text-gray-600 mt-1">Founded</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Events -->
  <section id="events" class="py-14 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
      <h2 class="text-2xl md:text-3xl font-bold mb-6">Upcoming Events</h2>
      <div class="grid md:grid-cols-3 gap-6">
        <div class="p-6 rounded-2xl bg-white border border-gray-200">
          <div class="text-sm text-gray-500">Sep 12, 2025</div>
          <h3 class="font-semibold mt-1">Back-to-School Night</h3>
          <p class="text-gray-600 mt-2">Meet teachers, tour classrooms, and learn about programs.</p>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-gray-200">
          <div class="text-sm text-gray-500">Oct 03, 2025</div>
          <h3 class="font-semibold mt-1">STEM Expo</h3>
          <p class="text-gray-600 mt-2">Student projects in robotics, coding, and science.</p>
        </div>
        <div class="p-6 rounded-2xl bg-white border border-gray-200">
          <div class="text-sm text-gray-500">Nov 15, 2025</div>
          <h3 class="font-semibold mt-1">Fall Concert</h3>
          <p class="text-gray-600 mt-2">Choir & band showcase featuring student performers.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- News / Blog -->
  <section id="news" class="py-14">
    <div class="max-w-7xl mx-auto px-4">
      <div class="flex items-end justify-between gap-4 mb-8">
        <div>
          <h2 class="text-2xl md:text-3xl font-bold">Latest News</h2>
          <p class="text-gray-600 mt-1">Stories from our classrooms and community.</p>
        </div>
        <a href="#" class="hidden sm:inline-flex px-4 py-2 rounded-md border border-gray-300 hover:bg-gray-50">View all</a>
      </div>
      <div class="grid md:grid-cols-3 gap-6">
        <article class="rounded-2xl border border-gray-200 overflow-hidden">
          <img class="h-44 w-full object-cover" src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1600&auto=format&fit=crop" alt="Robotics" />
          <div class="p-6">
            <h3 class="font-semibold">Robotics Team Wins Regional</h3>
            <p class="text-gray-600 mt-2">Team Greenbots advances to state championship.</p>
          </div>
        </article>
        <article class="rounded-2xl border border-gray-200 overflow-hidden">
          <img class="h-44 w-full object-cover" src="https://images.unsplash.com/photo-1546410531-bb4caa6b424d?q=80&w=1600&auto=format&fit=crop" alt="Library" />
          <div class="p-6">
            <h3 class="font-semibold">New Media Center Opens</h3>
            <p class="text-gray-600 mt-2">A space for research, collaboration, and creativity.</p>
          </div>
        </article>
        <article class="rounded-2xl border border-gray-200 overflow-hidden">
          <img class="h-44 w-full object-cover" src="https://images.unsplash.com/photo-1552664730-1bf9580fb0e5?q=80&w=1600&auto=format&fit=crop" alt="Sports" />
          <div class="p-6">
            <h3 class="font-semibold">Eagles Clinch League Title</h3>
            <p class="text-gray-600 mt-2">Varsity soccer finishes the season on top.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Newsletter / CTA -->
  <section id="apply" class="py-14 bg-emerald-600">
    <div class="max-w-7xl mx-auto px-4 text-white">
      <div class="grid md:grid-cols-2 gap-8 items-center">
        <div>
          <h2 class="text-3xl font-extrabold">Ready to join Greenfield?</h2>
          <p class="mt-2 text-emerald-100">Get admission info, financial aid, and key dates right to your inbox.</p>
        </div>
        <form class="bg-white/10 backdrop-blur p-3 rounded-xl flex gap-3">
          <input type="email" required placeholder="Your email address" class="flex-1 px-4 py-3 rounded-lg bg-white/90 text-gray-800 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white" />
          <button type="submit" class="px-5 py-3 rounded-lg bg-white text-emerald-700 font-semibold hover:bg-emerald-50">Subscribe</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Contact / Footer -->
  <footer id="contact" class="bg-gray-900 text-gray-300">
    <div class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-4 gap-8">
      <div>
        <div class="flex items-center gap-3">
          <span class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-600 text-white font-bold">GA</span>
          <span class="text-lg font-bold text-white">Greenfield Academy</span>
        </div>
        <p class="mt-3 text-sm">123 Learning Lane, Springfield, USA</p>
        <p class="text-sm">(+1) 555-123-4567</p>
        <p class="text-sm">hello@greenfield.edu</p>
      </div>
      <div>
        <h4 class="text-white font-semibold mb-3">Explore</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="#about" class="hover:text-white">About</a></li>
          <li><a href="#programs" class="hover:text-white">Programs</a></li>
          <li><a href="#events" class="hover:text-white">Events</a></li>
          <li><a href="#news" class="hover:text-white">News</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-white font-semibold mb-3">Resources</h4>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:text-white">Parent Portal</a></li>
          <li><a href="#" class="hover:text-white">Careers</a></li>
          <li><a href="#" class="hover:text-white">Policies</a></li>
          <li><a href="#" class="hover:text-white">Support</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-white font-semibold mb-3">Follow</h4>
        <div class="flex gap-3">
          <a class="h-9 w-9 rounded-full bg-gray-800 hover:bg-gray-700 inline-flex items-center justify-center" href="#" aria-label="Instagram"></a>
          <a class="h-9 w-9 rounded-full bg-gray-800 hover:bg-gray-700 inline-flex items-center justify-center" href="#" aria-label="Twitter">𝕏</a>
          <a class="h-9 w-9 rounded-full bg-gray-800 hover:bg-gray-700 inline-flex items-center justify-center" href="#" aria-label="Facebook">f</a>
        </div>
      </div>
    </div>
    <div class="border-t border-gray-800">
      <div class="max-w-7xl mx-auto px-4 py-6 text-xs text-gray-400 flex flex-col sm:flex-row items-center justify-between gap-3">
        <p>© <span id="year"></span> Greenfield Academy. All rights reserved.</p>
        <div class="flex gap-4">
          <a href="#" class="hover:text-gray-200">Privacy</a>
          <a href="#" class="hover:text-gray-200">Terms</a>
          <a href="#" class="hover:text-gray-200">Accessibility</a>
        </div>
      </div>
    </div>
  </footer>

  <script>
    // Update footer year
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>
