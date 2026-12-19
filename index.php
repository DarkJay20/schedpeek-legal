<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deery | Time & Salary Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        accent: {
                            DEFAULT: '#178aff',
                            light: '#6fcfff'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #000000;
            background-image: radial-gradient(circle at top, #1f2937 0%, #000000 70%);
            color: #f3f4f6;
        }

        /* Modern Glassmorphism Utility */
        .glass-panel {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col">

    <nav class="fixed w-full z-50 glass-panel border-b-0">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center">
            <a href="#home" class="flex items-center gap-2 sm:gap-3">
                <img src="Deerylogo.png" alt="Deery Logo" class="h-7 sm:h-8 w-auto">
                <span class="text-lg sm:text-xl font-bold tracking-tight text-white">Deery</span>
            </a>
            <div class="hidden md:flex space-x-8 text-sm font-medium text-gray-300">
                <a href="#features" class="hover:text-accent-light transition-colors">Features</a>
                <a href="#gallery" class="hover:text-accent-light transition-colors">Gallery</a>
                <a href="privacy.php" class="hover:text-accent-light transition-colors">Privacy Policy</a>
            </div>
            <a href="#download" class="bg-accent text-white px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold hover:bg-accent-light transition-colors shadow-[0_0_15px_rgba(23,138,255,0.2)]">Get App</a>
        </div>
    </nav>

    <header id="home" class="pt-32 sm:pt-40 pb-16 sm:pb-24 px-4 sm:px-6 text-center max-w-4xl mx-auto flex-grow">
        <h1 class="text-4xl sm:text-5xl md:text-7xl font-bold tracking-tighter text-white mb-4 sm:mb-6 leading-tight">
            Time tracked. <br> Life organized.
        </h1>
        <p class="text-base sm:text-lg md:text-xl text-gray-400 mb-8 sm:mb-10 max-w-2xl mx-auto font-light px-2">
            Meet Deery, your dedicated personal assistant. Seamlessly track your time, view monthly insights, and take back control of your schedule.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-3 sm:gap-4">
            <a href="#download" class="bg-accent text-white px-8 py-3 rounded-full font-semibold hover:bg-accent-light transition-colors shadow-[0_0_20px_rgba(23,138,255,0.3)] w-full sm:w-auto">Download Deery</a>
            <a href="#features" class="glass-panel text-white px-8 py-3 rounded-full font-medium hover:bg-white/10 transition-colors w-full sm:w-auto">Learn More</a>
        </div>
    </header>

    <section id="features" class="py-16 sm:py-20 px-4 sm:px-6 max-w-6xl mx-auto w-full">
        <h2 class="text-2xl sm:text-3xl font-bold mb-8 sm:mb-12 text-center text-white tracking-tight">Everything you need.</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            <div class="glass-panel p-6 sm:p-8 rounded-3xl hover:-translate-y-1 hover:border-accent/30 transition duration-300">
                <div class="h-12 w-12 bg-accent/10 rounded-2xl flex items-center justify-center mb-6 text-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-white">Smart Time Tracking</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Log your sessions with a single tap. Deery categorizes your tasks so you know exactly where your hours go.</p>
            </div>
            <div class="glass-panel p-6 sm:p-8 rounded-3xl hover:-translate-y-1 hover:border-accent/30 transition duration-300">
                <div class="h-12 w-12 bg-accent/10 rounded-2xl flex items-center justify-center mb-6 text-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-white">Monthly Dashboards</h3>
                <p class="text-gray-400 text-sm leading-relaxed">Visualize your data month by month. Beautiful charts and summaries help you identify trends in your workflow.</p>
            </div>
            <div class="glass-panel p-6 sm:p-8 rounded-3xl hover:-translate-y-1 hover:border-accent/30 transition duration-300">
                <div class="h-12 w-12 bg-accent/10 rounded-2xl flex items-center justify-center mb-6 text-accent">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
                <h3 class="text-xl font-semibold mb-3 text-white">Personal Assistant</h3>
                <p class="text-gray-400 text-sm leading-relaxed">More than just a timer. Set reminders, manage your agenda, and let Deery keep you on track throughout the day.</p>
            </div>
        </div>
    </section>

    <section id="gallery" class="py-16 sm:py-20 px-4 sm:px-6 max-w-[90rem] mx-auto w-full">
        <h2 class="text-2xl sm:text-3xl font-bold mb-8 sm:mb-12 text-center text-white tracking-tight">See Deery in action.</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4 lg:gap-6">
            
            <div class="glass-panel p-1.5 sm:p-2 rounded-xl sm:rounded-2xl hover:border-accent/50 hover:shadow-[0_0_20px_rgba(23,138,255,0.15)] transition duration-300 overflow-hidden group">
                <img src="Image 1.jpg" alt="Log your attendance in seconds" class="w-full h-auto rounded-lg sm:rounded-xl group-hover:scale-[1.05] transition-transform duration-500 object-cover aspect-[9/16]">
            </div>
            
            <div class="glass-panel p-1.5 sm:p-2 rounded-xl sm:rounded-2xl hover:border-accent/50 hover:shadow-[0_0_20px_rgba(23,138,255,0.15)] transition duration-300 overflow-hidden group">
                <img src="Image 2.jpg" alt="Edit your attendance with ease" class="w-full h-auto rounded-lg sm:rounded-xl group-hover:scale-[1.05] transition-transform duration-500 object-cover aspect-[9/16]">
            </div>
            
            <div class="glass-panel p-1.5 sm:p-2 rounded-xl sm:rounded-2xl hover:border-accent/50 hover:shadow-[0_0_20px_rgba(23,138,255,0.15)] transition duration-300 overflow-hidden group">
                <img src="Image 3.jpg" alt="Productivity that talks back" class="w-full h-auto rounded-lg sm:rounded-xl group-hover:scale-[1.05] transition-transform duration-500 object-cover aspect-[9/16]">
            </div>
            
            <div class="glass-panel p-1.5 sm:p-2 rounded-xl sm:rounded-2xl hover:border-accent/50 hover:shadow-[0_0_20px_rgba(23,138,255,0.15)] transition duration-300 overflow-hidden group">
                <img src="Image 4.jpg" alt="Track your productivity analytics" class="w-full h-auto rounded-lg sm:rounded-xl group-hover:scale-[1.05] transition-transform duration-500 object-cover aspect-[9/16]">
            </div>
            
            <div class="glass-panel p-1.5 sm:p-2 rounded-xl sm:rounded-2xl hover:border-accent/50 hover:shadow-[0_0_20px_rgba(23,138,255,0.15)] transition duration-300 overflow-hidden group">
                <img src="Image 5.jpg" alt="Know your earnings and salary estimates" class="w-full h-auto rounded-lg sm:rounded-xl group-hover:scale-[1.05] transition-transform duration-500 object-cover aspect-[9/16]">
            </div>
            
            <div class="glass-panel p-1.5 sm:p-2 rounded-xl sm:rounded-2xl hover:border-accent/50 hover:shadow-[0_0_20px_rgba(23,138,255,0.15)] transition duration-300 overflow-hidden group">
                <img src="Image 6.jpg" alt="Beautiful dark mode design" class="w-full h-auto rounded-lg sm:rounded-xl group-hover:scale-[1.05] transition-transform duration-500 object-cover aspect-[9/16]">
            </div>
            
        </div>
    </section>

    <footer class="border-t border-white/10 py-8 sm:py-10 text-center mt-auto">
        <p class="text-gray-500 text-xs sm:text-sm px-4">&copy; 2026 Deery. All rights reserved. | <a href="privacy.php" class="text-gray-400 hover:text-accent-light transition-colors">Privacy Policy</a></p>
    </footer>

</body>
</html>