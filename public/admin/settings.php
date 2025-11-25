<?php
session_start();
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.html');
    exit;
}

require_once __DIR__ . '/../../config/database.php';
$db = Database::getInstance()->getConnection();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if ($key !== 'action') {
            $sql = "UPDATE settings SET setting_value = :value WHERE setting_key = :key";
            $stmt = $db->prepare($sql);
            $stmt->execute([':value' => $value, ':key' => $key]);
        }
    }
    $success = "Settings updated successfully!";
}

// Get all settings
$sql = "SELECT * FROM settings ORDER BY setting_key";
$stmt = $db->query($sql);
$settingsData = $stmt->fetchAll();

// Convert to associative array
$settings = [];
foreach ($settingsData as $setting) {
    $settings[$setting['setting_key']] = $setting['setting_value'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Robot Barista Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <?php include 'sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto lg:ml-0">
            <header class="bg-white shadow-sm p-4 pl-16 lg:pl-4">
                <h2 class="text-lg lg:text-2xl font-bold">Settings</h2>
            </header>

            <div class="p-6">
                <?php if (isset($success)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?= htmlspecialchars($success) ?>
                </div>
                <?php endif; ?>

                <form method="POST">
                    <!-- General Settings -->
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-xl font-bold mb-4">
                            <i class="fas fa-cog text-blue-600"></i> General Settings
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold mb-2">Exchange Rate (USD to KHR)</label>
                                <input type="number" step="1" name="exchange_rate_usd_to_khr" 
                                       value="<?= htmlspecialchars($settings['exchange_rate_usd_to_khr'] ?? '4100') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-2">Tax Percentage (%)</label>
                                <input type="number" step="0.01" name="tax_percent" 
                                       value="<?= htmlspecialchars($settings['tax_percent'] ?? '10') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            </div>
                        </div>
                    </div>

                    <!-- Business Information -->
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-xl font-bold mb-4">
                            <i class="fas fa-building text-green-600"></i> Business Information
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block font-semibold mb-2">Business Name</label>
                                <input type="text" name="business_name" 
                                       value="<?= htmlspecialchars($settings['business_name'] ?? '') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-2">Business Address</label>
                                <input type="text" name="business_address" 
                                       value="<?= htmlspecialchars($settings['business_address'] ?? '') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-2">Business Phone</label>
                                <input type="text" name="business_phone" 
                                       value="<?= htmlspecialchars($settings['business_phone'] ?? '') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            </div>
                        </div>
                    </div>

                    <!-- KHQR Payment Settings -->
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-xl font-bold mb-4">
                            <i class="fas fa-qrcode text-orange-600"></i> KHQR Payment Settings
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label class="block font-semibold mb-2">KHQR Merchant ID</label>
                                <input type="text" name="khqr_merchant_id" 
                                       value="<?= htmlspecialchars($settings['khqr_merchant_id'] ?? '') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-2">Bank Account Number</label>
                                <input type="text" name="khqr_bank_account" 
                                       value="<?= htmlspecialchars($settings['khqr_bank_account'] ?? '') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            </div>
                            <div>
                                <label class="block font-semibold mb-2">Merchant Name</label>
                                <input type="text" name="khqr_merchant_name" 
                                       value="<?= htmlspecialchars($settings['khqr_merchant_name'] ?? '') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                            </div>
                        </div>
                    </div>

                    <!-- Printer Settings -->
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-xl font-bold mb-4">
                            <i class="fas fa-print text-purple-600"></i> Printer Settings (80mm Thermal)
                        </h3>
                        
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" name="printer_enabled" value="1" 
                                       <?= ($settings['printer_enabled'] ?? '1') == '1' ? 'checked' : '' ?>
                                       class="mr-2 w-5 h-5">
                                <span class="font-semibold">Enable Auto-Print</span>
                            </label>
                            <p class="text-xs text-gray-500 ml-7">When enabled, receipts will automatically print to the configured printer</p>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block font-semibold mb-2">Printer IP Address</label>
                                <input type="text" name="printer_ip" 
                                       value="<?= htmlspecialchars($settings['printer_ip'] ?? '192.168.1.100') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2"
                                       placeholder="192.168.1.100">
                            </div>
                            <div>
                                <label class="block font-semibold mb-2">Printer Port</label>
                                <input type="text" name="printer_port" 
                                       value="<?= htmlspecialchars($settings['printer_port'] ?? '9100') ?>"
                                       class="w-full border-2 border-gray-300 rounded-lg px-4 py-2"
                                       placeholder="9100">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold mb-2">Printer Type</label>
                                <select name="printer_type" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                                    <option value="network" <?= ($settings['printer_type'] ?? 'network') == 'network' ? 'selected' : '' ?>>Network Printer (ESC/POS)</option>
                                    <option value="usb" <?= ($settings['printer_type'] ?? 'network') == 'usb' ? 'selected' : '' ?>>USB Printer</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold mb-2">Paper Width</label>
                                <select name="printer_paper_width" class="w-full border-2 border-gray-300 rounded-lg px-4 py-2">
                                    <option value="80" <?= ($settings['printer_paper_width'] ?? '80') == '80' ? 'selected' : '' ?>>80mm (Standard)</option>
                                    <option value="58" <?= ($settings['printer_paper_width'] ?? '80') == '58' ? 'selected' : '' ?>>58mm (Compact)</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="mt-4 p-4 bg-purple-50 rounded-lg">
                            <p class="text-sm text-purple-800 mb-2">
                                <i class="fas fa-info-circle"></i> 
                                <strong>Setup Instructions:</strong>
                            </p>
                            <ul class="text-xs text-purple-700 list-disc list-inside space-y-1">
                                <li>Connect your thermal printer to the network</li>
                                <li>Find the printer's IP address (usually printed on test page)</li>
                                <li>Default port for ESC/POS printers is 9100</li>
                                <li>Test the connection after saving settings</li>
                                <li>If auto-print fails, receipt will open in browser as fallback</li>
                            </ul>
                            <div class="mt-3">
                                <a href="test_printer.php" class="inline-block bg-purple-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-purple-700">
                                    <i class="fas fa-print"></i> Test Printer Connection
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="bg-green-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-700">
                            <i class="fas fa-save"></i> Save All Settings
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
