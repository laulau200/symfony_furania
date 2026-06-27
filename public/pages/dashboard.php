<?php
session_start();
// Check if the user is logged in, if not redirect to login.php
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Members Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <!-- Navbar with Logout Link -->
    <nav class="bg-white shadow-lg fixed w-full z-50 top-0">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <h1 class="text-xl font-bold text-blue-600">Members</h1>
                    </div>
                </div>
                <div class="flex items-center">
                    <?php if (isset($_SESSION['username'])): ?>
                        <span class="px-4 py-2 text-sm font-medium text-gray-700 hidden sm:block">
                            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                    <?php endif; ?>
                    <a href="logout.php" class="px-4 py-2 text-sm font-medium text-red-600 hover:text-red-800 transition duration-300">
                        Logout
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Zone -->
    <section class="pt-16 bg-gradient-to-r from-blue-600 to-indigo-700 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="flex flex-col items-center text-center">
                <h1 class="text-4xl md:text-5xl font-extrabold mb-4">Welcome to Your Personal Dashboard</h1>
                <p class="text-lg md:text-xl mb-6">Track your progress, get personalized advice, and stay motivated with our dynamic tools</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#last-results" class="px-6 py-3 bg-white text-blue-600 font-medium rounded-lg shadow-lg hover:bg-gray-100 transition duration-300">
                        View Results
                    </a>
                    <a href="#advices" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg shadow-lg hover:bg-blue-700 transition duration-300">
                        Get Advice
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Last Results Section -->
    <section id="last-results" class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Last Results</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="bg-gray-100 p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <h3 class="text-xl font-bold text-blue-600 mb-2">Weight Loss</h3>
                    <p class="text-gray-700">Current: 78 kg</p>
                    <p class="text-gray-700">Last Week: 82 kg</p>
                    <p class="text-green-600 font-medium">-4 kg</p>
                </div>
                <div class="bg-gray-100 p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <h3 class="text-xl font-bold text-blue-600 mb-2">Workout Progress</h3>
                    <p class="text-gray-700">Total Sessions: 14</p>
                    <p class="text-gray-700">Last Week: 6</p>
                    <p class="text-green-600 font-medium">+8 sessions</p>
                </div>
                <div class="bg-gray-100 p-6 rounded-lg shadow-md hover:shadow-lg transition duration-300">
                    <h3 class="text-xl font-bold text-blue-600 mb-2">Water Intake</h3>
                    <p class="text-gray-700">Today: 2.5L</p>
                    <p class="text-gray-700">Goal: 3L</p>
                    <p class="text-blue-600 font-medium">+0.5L above goal</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Advices Section -->
    <section id="advices" class="py-12 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Personalized Advice</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-blue-600 mb-3">Nutrition Tips</h3>
                    <p class="text-gray-700 mb-4">Increase your protein intake to support muscle growth and recovery. Aim for 1.2-2.0g per kg of body weight.</p>
                    <div class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span class="text-sm text-gray-600">Protein: 1.5g/kg</span>
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h3 class="text-xl font-bold text-blue-600 mb-3">Exercise Suggestions</h3>
                    <p class="text-gray-700 mb-4">Incorporate 30 minutes of HIIT 3x/week to boost metabolism and burn fat more efficiently.</p>
                    <div class="flex items-center">
                        <i class="fas fa-check text-green-500 mr-2"></i>
                        <span class="text-sm text-gray-600">HIIT: 3x/week</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Video Section -->
    <section class="py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Watch Our Videos</h2>
            <div class="flex flex-col md:flex-row gap-8">
                <div class="w-full md:w-1/2">
                    <div class="bg-gray-200 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-blue-600 mb-3">How to Build Muscle</h3>
                        <p class="text-gray-700 mb-4">Learn the fundamentals of resistance training and muscle building with our expert guide.</p>
                        <a href="#" class="inline-block px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-300">
                            Watch Video
                        </a>
                    </div>
                </div>
                <div class="w-full md:w-1/2">
                    <div class="bg-gray-200 p-6 rounded-lg shadow-md">
                        <h3 class="text-xl font-bold text-blue-600 mb-3">Healthy Eating Plan</h3>
                        <p class="text-gray-700 mb-4">Get our personalized nutrition plan to help you achieve your goals without feeling restricted.</p>
                        <a href="#" class="inline-block px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-300">
                            Watch Video
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Dynamic Personal Dashboard Section -->
    <section id="dashboard" class="py-12 bg-gradient-to-r from-gray-50 to-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-8 text-gray-800">Your Dynamic Personal Dashboard</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="text-2xl font-bold text-blue-600">78</div>
                        <div class="ml-4 text-gray-600">kg</div>
                    </div>
                    <h3 class="text-lg font-medium text-gray-700 mt-2">Current Weight</h3>
                    <p class="text-sm text-gray-500">Last week: 82kg</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="text-2xl font-bold text-blue-600">14</div>
                        <div class="ml-4 text-gray-600">Sessions</div>
                    </div>
                    <h3 class="text-lg font-medium text-gray-700 mt-2">Workouts Completed</h3>
                    <p class="text-sm text-gray-500">This week</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="text-2xl font-bold text-blue-600">2.5L</div>
                        <div class="ml-4 text-gray-600">Water</div>
                    </div>
                    <h3 class="text-lg font-medium text-gray-700 mt-2">Daily Water Intake</h3>
                    <p class="text-sm text-gray-500">Goal: 3L</p>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center">
                        <div class="text-2xl font-bold text-blue-600">85%</div>
                        <div class="ml-4 text-gray-600">Progress</div>
                    </div>
                    <h3 class="text-lg font-medium text-gray-700 mt-2">Goal Progress</h3>
                    <p class="text-sm text-gray-500">Next 2 weeks</p>
                </div>
            </div>
            <div class="mt-8">
                <h3 class="text-xl font-bold text-center mb-4 text-gray-800">Quick Stats</h3>
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex items-center">
                            <span class="text-2xl font-bold text-blue-600">78kg</span>
                            <span class="ml-2 text-gray-600">Weight</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-2xl font-bold text-blue-600">14</span>
                            <span class="ml-2 text-gray-600">Workouts</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-2xl font-bold text-blue-600">2.5L</span>
                            <span class="ml-2 text-gray-600">Water</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-2xl font-bold text-blue-600">85%</span>
                            <span class="ml-2 text-gray-600">Progress</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Average Speed Calculator Section -->
            <div class="mt-12 bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-bold text-blue-600 mb-4">Average Speed Calculator</h3>
                <p class="text-gray-600 mb-4">Calculate your average speed based on distance and time. Great for tracking running, cycling, or commuting!</p>
                <form id="speedCalculator" class="space-y-4">
                    <div>
                        <label for="distance" class="block text-sm font-medium text-gray-700">Distance (km)</label>
                        <input type="number" id="distance" placeholder="Enter distance" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div>
                        <label for="time" class="block text-sm font-medium text-gray-700">Time (hours)</label>
                        <input type="number" id="time" placeholder="Enter time" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>
                    <div class="flex justify-center">
                        <button type="button" id="calculateBtn" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition duration-300">
                            Calculate
                        </button>
                    </div>
                    <div id="result" class="mt-4 p-4 bg-blue-50 rounded-md border border-blue-200">
                        <p id="resultText" class="text-blue-800 font-medium">Result will appear here...</p>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Members</h3>
                    <p class="text-gray-300">Your personal fitness and health dashboard. Track, analyze, and improve your results with our dynamic tools.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Quick Links</h3>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-blue-400 transition">Home</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">About</a></li>
                        <li><a href="#" class="hover:text-blue-400 transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Connect</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-300 hover:text-blue-400 transition">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-blue-400 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-gray-300 hover:text-blue-400 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-4 text-center text-gray-400">
                <p>&copy; 2023 Members Dashboard. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Sticky Footer -->
    <div class="fixed bottom-0 left-0 right-0 bg-gray-800 text-white text-center py-3 text-xs">
        <p>Stay updated with your progress. <a href="#" class="text-blue-400 hover:underline">Learn More</a></p>
    </div>

    <script>
        document.getElementById('calculateBtn').addEventListener('click', function() {
            const distance = parseFloat(document.getElementById('distance').value);
            const time = parseFloat(document.getElementById('time').value);

            if (isNaN(distance) || isNaN(time)) {
                alert('Please enter valid numbers for distance and time.');
                return;
            }

            if (time <= 0) {
                alert('Time must be greater than 0.');
                return;
            }

            const speed = (distance / time).toFixed(2);
            const resultText = `Average Speed: ${speed} km/h`;

            document.getElementById('resultText').textContent = resultText;
            document.getElementById('result').classList.add('animate-fade-in');
        });
    </script>
</body>
</html>