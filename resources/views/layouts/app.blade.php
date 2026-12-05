<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NIS Digital Academy (NIS-DA)')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: "Calibri", "Segoe UI", Arial, sans-serif;
            background-color: #F8FAFC;
            color: #1E293B;
        }
        .bg-nis-green { background-color: #005A2B; }
        .text-nis-green { color: #005A2B; }
        .border-nis-green { border-color: #005A2B; }
        .bg-nis-gold { background-color: #D4AF37; }
        .text-nis-gold { color: #D4AF37; }

        h2 { font-size: 2rem; line-height: 2.25rem; font-weight: 700; }
        h3 { font-size: 1.5rem; line-height: 1.75rem; font-weight: 600; }
        h4 { font-size: 1.25rem; line-height: 1.5rem; font-weight: 600; }
        .body-text { font-size: 1rem; line-height: 1.5rem; }
        .caption-text { font-size: 0.875rem; line-height: 1.25rem; }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Header / Navbar -->
    <header class="bg-nis-green text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <div class="bg-nis-gold text-nis-green font-bold w-10 h-10 rounded-full flex items-center justify-center text-lg border-2 border-white">
                    NIS
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight">NIS Digital Academy</h1>
                    <p class="text-xs text-green-200">Nigeria Immigration Service (NIS-DA)</p>
                </div>
            </div>

            <nav class="hidden md:flex space-x-5 caption-text font-semibold">
                <a href="{{ route('dashboard') }}" class="hover:text-nis-gold transition">Learner Portal</a>
                <a href="{{ route('learner.catalogue') }}" class="hover:text-nis-gold transition">Catalogue</a>
                <a href="{{ route('learner.certificates') }}" class="hover:text-nis-gold transition">My Certificates</a>
                <a href="{{ route('learner.examinations') }}" class="hover:text-nis-gold transition">Exams</a>
                <span class="text-green-400">|</span>
                <a href="{{ route('instructor.dashboard') }}" class="text-nis-gold hover:text-white transition">Teacher Portal</a>
                <a href="{{ route('admin.dashboard') }}" class="bg-nis-gold text-nis-green font-bold px-3 py-1 rounded hover:bg-yellow-400 transition">Superadmin Portal</a>
            </nav>

            <div class="flex items-center space-x-3">
                <span class="caption-text bg-green-800 px-3 py-1 rounded-full text-xs font-semibold text-nis-gold border border-nis-gold">
                    Official Portal
                </span>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-6 caption-text border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center flex flex-col md:flex-row justify-between items-center gap-4">
            <p>&copy; {{ date('Y') }} Nigeria Immigration Service. NIS Digital Academy (NIS-DA). All Rights Reserved.</p>
            <div class="flex space-x-4 text-xs">
                <a href="#" class="hover:text-white">Security & Privacy Policy</a>
                <span>|</span>
                <a href="#" class="hover:text-white">Support & Service Desk</a>
            </div>
        </div>
    </footer>
</body>
</html>
