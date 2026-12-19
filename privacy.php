<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacy Policy | Deery</title>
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
            <a href="index.html" class="flex items-center gap-2 sm:gap-3">
                <img src="Deerylogo.png" alt="Deery Logo" class="h-7 sm:h-8 w-auto">
                <span class="text-lg sm:text-xl font-bold tracking-tight text-white">Deery</span>
            </a>
            
            <div class="hidden md:flex space-x-8 text-sm font-medium text-gray-300">
                <a href="index.html#features" class="hover:text-accent-light transition-colors">Features</a>
                <a href="index.html#gallery" class="hover:text-accent-light transition-colors">Gallery</a>
                <a href="privacy.php" class="text-accent hover:text-accent-light transition-colors">Privacy Policy</a>
            </div>

            <div class="flex items-center gap-3 md:hidden">
                <a href="index.html#download" class="bg-accent text-white px-4 py-1.5 rounded-full text-xs font-semibold hover:bg-accent-light transition-colors">Get App</a>
                <button id="mobile-menu-btn" class="text-gray-300 hover:text-white focus:outline-none p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>

            <a href="index.html#download" class="hidden md:block bg-accent text-white px-4 sm:px-5 py-2 rounded-full text-xs sm:text-sm font-semibold hover:bg-accent-light transition-colors shadow-[0_0_15px_rgba(23,138,255,0.2)]">Get App</a>
        </div>

        <div id="mobile-menu" class="hidden md:hidden glass-panel border-t border-white/10">
            <div class="flex flex-col px-6 py-4 space-y-4 text-sm font-medium text-gray-300">
                <a href="index.html#features" class="hover:text-white transition-colors">Features</a>
                <a href="index.html#gallery" class="hover:text-white transition-colors">Gallery</a>
                <a href="privacy.php" class="text-accent">Privacy Policy</a>
            </div>
        </div>
    </nav>

    <main class="pt-32 pb-24 px-4 sm:px-6 flex-grow">
        <div class="max-w-4xl mx-auto glass-panel p-6 sm:p-8 md:p-12 rounded-3xl mt-6 sm:mt-10">
            <h1 class="text-3xl sm:text-4xl font-bold mb-2 text-white tracking-tight">Privacy Policy for Deery</h1>
            <p class="text-accent font-medium mb-8 border-b border-white/10 pb-6">Effective Date: May 21, 2026</p>
            
            <div class="space-y-6 text-gray-300 text-sm sm:text-base leading-relaxed">
                <p>Welcome to Deery. Your privacy is important to us. This Privacy Policy explains how Deery collects, uses, stores, and protects your information when you use the Deery mobile application and related services.</p>
                <p>By using Deery, you agree to the collection and use of information in accordance with this Privacy Policy.</p>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">1.</span> Information We Collect
                </h3>
                <p>Deery may collect the following types of information depending on the features you use:</p>
                
                <div class="pl-4 space-y-4">
                    <div>
                        <h4 class="text-white font-medium mb-2">A. User Information</h4>
                        <p class="mb-2">Deery primarily operates offline and does not require account registration or email addresses. The app may locally store:</p>
                        <ul class="list-disc pl-5 space-y-1 marker:text-accent/50">
                            <li>User-generated content</li>
                            <li>Attendance or productivity records</li>
                            <li>Notes and saved entries</li>
                            <li>App preferences and settings</li>
                            <li>Messages or assistant interactions stored on the device</li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-white font-medium mb-2">B. Device Information</h4>
                        <ul class="list-disc pl-5 space-y-1 marker:text-accent/50">
                            <li>Device type</li>
                            <li>Operating system version</li>
                            <li>App version</li>
                            <li>Device identifiers</li>
                            <li>Crash logs and diagnostics</li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-white font-medium mb-2">C. Usage Information</h4>
                        <ul class="list-disc pl-5 space-y-1 marker:text-accent/50">
                            <li>App activity</li>
                            <li>Feature interactions</li>
                            <li>Login sessions</li>
                            <li>Settings preferences</li>
                            <li>Performance analytics</li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-white font-medium mb-2">D. App Permissions</h4>
                        <p class="mb-2">Depending on the features used, Deery may request limited permissions such as:</p>
                        <ul class="list-disc pl-5 space-y-1 marker:text-accent/50 mb-2">
                            <li>Storage or file access</li>
                            <li>Notifications</li>
                        </ul>
                        <p class="mb-2">Deery does <strong>not</strong> request access to:</p>
                        <ul class="list-disc pl-5 space-y-1 marker:text-accent/50 mb-2">
                            <li>Camera</li>
                            <li>Microphone</li>
                        </ul>
                        <p class="text-xs text-gray-400">Permissions are only used for core app functionality and improving user experience.</p>
                    </div>
                </div>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">2.</span> How We Use Your Information
                </h3>
                <p>The collected information may be used to:</p>
                <ul class="list-disc pl-5 space-y-2 marker:text-accent">
                    <li>Provide and maintain app functionality</li>
                    <li>Improve app performance and user experience</li>
                    <li>Save user preferences and records</li>
                    <li>Enable messaging and assistant features</li>
                    <li>Provide customer support</li>
                    <li>Detect bugs, crashes, or security issues</li>
                    <li>Develop new features and improvements</li>
                </ul>
                <p class="mt-4 font-medium text-white">We do not sell your personal information to third parties.</p>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">3.</span> Data Storage and Security
                </h3>
                <p>Deery follows a <strong>Local-First Storage</strong> approach. All saved content, records, preferences, notes, and app data are stored locally on the user's device.</p>
                <p>Deery does not upload, transmit, sync, or store user data on external servers or cloud databases. Your information remains on your device unless you manually export, transfer, or back up your data yourself.</p>
                <p>Deery takes reasonable security measures to help protect locally stored data from unauthorized access or misuse. However, users are responsible for maintaining the security of their own devices.</p>
                <p>While we strive to protect your information, no method of electronic storage or internet transmission is completely secure.</p>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">4.</span> Third-Party Services
                </h3>
                <p>Deery may use third-party services or tools that help operate the app, including:</p>
                <ul class="list-disc pl-5 space-y-2 marker:text-accent">
                    <li>Analytics services</li>
                    <li>Cloud storage providers</li>
                    <li>Authentication services</li>
                    <li>Notification services</li>
                </ul>
                <p class="mt-4">These third-party providers may collect information in accordance with their own privacy policies.</p>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">5.</span> User Responsibilities
                </h3>
                <p>Users are responsible for:</p>
                <ul class="list-disc pl-5 space-y-2 marker:text-accent">
                    <li>Keeping account credentials secure</li>
                    <li>Providing accurate information</li>
                    <li>Using the app responsibly and lawfully</li>
                </ul>
                <p class="mt-4">Deery is not responsible for unauthorized access caused by user negligence.</p>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">6.</span> Children's Privacy
                </h3>
                <p>Deery is not intended for children under the age required by local laws unless supervised by a parent, guardian, school, or authorized organization.</p>
                <p>If we become aware that personal information from children has been collected without proper consent, appropriate actions will be taken to remove such information.</p>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">7.</span> Your Rights and Choices
                </h3>
                <p>Depending on your location and applicable laws, you may have the right to:</p>
                <ul class="list-disc pl-5 space-y-2 marker:text-accent">
                    <li>Access your personal information</li>
                    <li>Request correction of inaccurate information</li>
                    <li>Request deletion of your data</li>
                    <li>Withdraw consent for data processing</li>
                    <li>Disable certain permissions through device settings</li>
                </ul>
                <p class="mt-4">You may contact us regarding privacy-related requests.</p>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">8.</span> Changes to This Privacy Policy
                </h3>
                <p>This Privacy Policy may be updated from time to time. Changes will become effective once posted within the app or through official channels.</p>
                <p>Users are encouraged to review this Privacy Policy periodically.</p>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">9.</span> Contact Information
                </h3>
                <div class="bg-white/5 p-6 rounded-2xl border border-white/10">
                    <p class="mb-2">If you have questions, concerns, or requests regarding this Privacy Policy, you may contact:</p>
                    <p><strong>Deery Support Team</strong></p>
                    <p>Email: <a href="mailto:njaybristol20@gmail.com" class="text-accent hover:text-accent-light transition-colors">njaybristol20@gmail.com</a></p>
                    <p>App Name: Deery</p>
                </div>

                <h3 class="text-xl sm:text-2xl font-semibold text-white mt-10 mb-4 flex items-center gap-2">
                    <span class="text-accent">10.</span> Consent
                </h3>
                <p>By using Deery, you acknowledge that you have read, understood, and agreed to this Privacy Policy.</p>
            </div>
        </div>
    </main>

    <footer class="border-t border-white/10 py-8 sm:py-10 text-center">
        <p class="text-gray-500 text-xs sm:text-sm px-4">&copy; 2026 Deery. All rights reserved.</p>
    </footer>

    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>