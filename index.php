<?php
session_start();
require_once 'config.php';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $total_income = floatval($_POST['total_income']);
    $zakat_percentage = 2.5; // Standard Zakat percentage
    $zakat_amount = ($total_income * $zakat_percentage) / 100;
    
    // Save calculation to database
    $stmt = $pdo->prepare("INSERT INTO zakat_calculations (total_income, zakat_percentage, zakat_amount, charity_fund) VALUES (?, ?, ?, ?)");
    $stmt->execute([$total_income, $zakat_percentage, $zakat_amount, $zakat_amount]);
    
    $_SESSION['calculation'] = [
        'total_income' => $total_income,
        'zakat_percentage' => $zakat_percentage,
        'zakat_amount' => $zakat_amount
    ];
    
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Get charity funds
$charity_funds = $pdo->query("SELECT * FROM charity_funds")->fetchAll(PDO::FETCH_ASSOC);

// Get calculation history
$history = $pdo->query("SELECT * FROM zakat_calculations ORDER BY calculation_date DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat Calculator</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
</head>
<body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-200">
    <div class="min-h-screen py-8 px-4">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-green-600 dark:text-green-400 mb-2">
                    Zakat Calculator
                </h1>
                <p class="text-gray-600 dark:text-gray-300">
                    Calculate your Zakat and contribute to charity funds
                </p>
                
                <!-- Dark Mode Toggle -->
                <button onclick="toggleDarkMode()" class="mt-4 px-4 py-2 bg-gray-200 dark:bg-gray-700 rounded-lg transition-colors">
                    <span class="dark:hidden">🌙 Dark Mode</span>
                    <span class="hidden dark:inline">☀️ Light Mode</span>
                </button>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <!-- Left Column - Calculator -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6">
                        Zakat Calculation
                    </h2>
                    
                    <?php if (isset($_SESSION['calculation'])): ?>
                        <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg">
                            <h3 class="font-semibold text-green-800 dark:text-green-400 mb-2">Zakat Calculation Result</h3>
                            <div class="space-y-2 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-300">Total Income:</span>
                                    <span class="font-semibold">৳<?= number_format($_SESSION['calculation']['total_income'], 2) ?></span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-600 dark:text-gray-300">Zakat Percentage:</span>
                                    <span class="font-semibold"><?= $_SESSION['calculation']['zakat_percentage'] ?>%</span>
                                </div>
                                <div class="flex justify-between text-lg font-bold text-green-600 dark:text-green-400">
                                    <span>Zakat Amount:</span>
                                    <span>৳<?= number_format($_SESSION['calculation']['zakat_amount'], 2) ?></span>
                                </div>
                            </div>
                        </div>
                        <?php unset($_SESSION['calculation']); ?>
                    <?php endif; ?>

                    <form method="POST" class="space-y-4">
                        <div>
                            <label for="total_income" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                Total Annual Income (৳)
                            </label>
                            <input 
                                type="number" 
                                id="total_income" 
                                name="total_income" 
                                required 
                                step="0.01"
                                min="0"
                                class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-colors"
                                placeholder="Enter your total annual income"
                            >
                        </div>
                        
                        <button 
                            type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-200 transform hover:scale-105"
                        >
                            Calculate Zakat
                        </button>
                    </form>

                    <!-- Zakat Info -->
                    <div class="mt-8 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <h3 class="font-semibold text-blue-800 dark:text-blue-400 mb-2">About Zakat</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300">
                            Zakat is 2.5% of your total wealth that has been in your possession for a lunar year.
                            This calculation is based on your annual income for simplicity.
                        </p>
                    </div>
                </div>

                <!-- Right Column - Charity Funds -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6">
                    <h2 class="text-2xl font-semibold text-gray-800 dark:text-white mb-6">
                        Charity Funds
                    </h2>
                    
                    <div class="space-y-4">
                        <?php foreach ($charity_funds as $fund): ?>
                            <div class="border border-gray-200 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-shadow">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="font-semibold text-gray-800 dark:text-white">
                                        <?= htmlspecialchars($fund['fund_name']) ?>
                                    </h3>
                                    <span class="text-sm text-green-600 dark:text-green-400 font-semibold">
                                        ৳<?= number_format($fund['current_amount'], 2) ?>
                                    </span>
                                </div>
                                
                                <!-- Progress Bar -->
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2 mb-2">
                                    <div 
                                        class="bg-green-600 h-2 rounded-full transition-all duration-500" 
                                        style="width: <?= min(100, ($fund['current_amount'] / $fund['target_amount']) * 100) ?>%"
                                    ></div>
                                </div>
                                
                                <div class="flex justify-between text-sm text-gray-600 dark:text-gray-300">
                                    <span>Target: ৳<?= number_format($fund['target_amount'], 2) ?></span>
                                    <span><?= number_format(($fund['current_amount'] / $fund['target_amount']) * 100, 1) ?>%</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Recent Calculations -->
                    <div class="mt-8">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-4">
                            Recent Calculations
                        </h3>
                        <div class="space-y-2 max-h-48 overflow-y-auto">
                            <?php foreach ($history as $calc): ?>
                                <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                    <div>
                                        <span class="text-sm font-medium text-gray-800 dark:text-white">
                                            ৳<?= number_format($calc['total_income'], 2) ?>
                                        </span>
                                        <span class="text-xs text-gray-500 dark:text-gray-400 block">
                                            <?= date('M j, Y', strtotime($calc['calculation_date'])) ?>
                                        </span>
                                    </div>
                                    <span class="text-green-600 dark:text-green-400 font-semibold">
                                        ৳<?= number_format($calc['zakat_amount'], 2) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 text-center">
                    <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                        ৳<?= number_format(array_sum(array_column($charity_funds, 'current_amount')), 2) ?>
                    </div>
                    <div class="text-gray-600 dark:text-gray-300 text-sm mt-2">
                        Total Charity Collection
                    </div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 text-center">
                    <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">
                        <?= count($history) ?>
                    </div>
                    <div class="text-gray-600 dark:text-gray-300 text-sm mt-2">
                        Calculations This Session
                    </div>
                </div>
                
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 text-center">
                    <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">
                        2.5%
                    </div>
                    <div class="text-gray-600 dark:text-gray-300 text-sm mt-2">
                        Zakat Rate
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('darkMode', document.documentElement.classList.contains('dark'));
        }

        // Check for saved dark mode preference
        if (localStorage.getItem('darkMode') === 'true') {
            document.documentElement.classList.add('dark');
        }
    </script>
</body>
</html>