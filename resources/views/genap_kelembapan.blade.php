<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Monitoring IoT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide-static@latest"></script>
</head>

<body class="flex flex-col min-h-screen bg-gray-100 text-gray-800">

    <!-- Navbar -->
    <nav class="bg-white shadow-lg fixed w-full top-0 z-50">
        <div class="container mx-auto flex justify-between items-center p-4">
            <h1 class="text-xl font-bold text-red-600">suhu</h1>
            <ul class="flex gap-6">
                <li><a href="#" class="nav-link text-gray-600 hover:text-blue-500" data-target="suhu">Home</a></li>
                <li><a href="#" class="nav-link text-gray-600 hover:text-blue-500"
                        data-target="kelembapan">saya</a></li>
                <li><a href="#" class="nav-link text-gray-600 hover:text-blue-500" data-target="kelompok">suhu</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-grow container mx-auto pt-24 px-4">

        <!-- SUHU -->
        <section id="suhu" class="page-section">
            <div
                class="max-w-md mx-auto bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition p-6 text-center">
                <div class="flex justify-center items-center mb-4">
                    <i data-lucide="thermometer" class="w-12 h-12 text-red-500"></i>
                </div>
                <h2 class="text-lg font-semibold text-gray-600">Selamat Datang!</h2>
                <p class="text-5xl font-bold text-red-500 mt-2">Di Website Saya</p>
                <p class="text-md mt-2 text-gray-500"></p>
            </div>
        </section>

        <!-- KELEMBAPAN -->
        <section id="kelembapan" class="page-section hidden">
            <div
                class="max-w-md mx-auto bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition p-6 text-center">
                <div class="flex justify-center items-center mb-4">
                    <i data-lucide="droplet" class="w-12 h-12 text-blue-400"></i>
                </div>
                <h2 class="text-lg font-semibold text-gray-600">Nama Saya</h2>
                <p class="text-5xl font-bold text-blue-500 mt-2">Rheza Alentta</p>
                <br>
                <h2 class="text-lg font-semibold text-gray-600">Absen</h2>
                <p class="text-5xl font-bold text-blue-500 mt-2">24</p>
                <br>

                <h2 class="text-lg font-semibold text-gray-600">Kelas</h2>
                <p class="text-5xl font-bold text-blue-500 mt-2">XII SIJA 2</p>
            </div>
        </section>

        <!-- STATUS -->
        <section id="status" class="page-section hidden">
            <div
                class="max-w-md mx-auto bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition p-6 text-center">
                <div class="flex justify-center items-center mb-4">
                    <i data-lucide="activity" class="w-12 h-12 text-purple-500"></i>
                </div>
                <h2 class="text-lg font-semibold text-gray-600"></h2>
                <p class="text-3xl font-bold text-purple-600 mt-2"></p>
            </div>
        </section>

        <!-- KELOMPOK -->
        <section id="kelompok" class="page-section hidden">
            <div
                class="max-w-md mx-auto bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition p-6 text-center">
                <div class="flex justify-center items-center mb-4">
                    <i data-lucide="users" class="w-12 h-12 text-gray-700"></i>
                </div>
                <h2 class="text-lg font-semibold text-gray-600">suhu</h2>
                <ul class="mt-3 text-lg text-gray-800">
                    <li><span class="font-semibold">{{ $suhu }}'C</li>
                    <li><span class="font-semibold">keterangan : {{ $keterangan }}</li>
                </ul>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white text-center py-4 mt-auto">
        <p>&copy; 2025 Monitoring-suhu. Rheza Alentta</p>
    </footer>

    <!-- Script -->
    <script>
        document.querySelectorAll(".nav-link").forEach(link => {
            link.addEventListener("click", (e) => {
                e.preventDefault();
                const target = link.getAttribute("data-target");

                document.querySelectorAll(".page-section").forEach(sec => sec.classList.add("hidden"));
                document.getElementById(target).classList.remove("hidden");

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });
    </script>

</body>

</html>
