<?php
/**
 * MFA Setup Page
 * Allows users to configure Multi-Factor Authentication
 */

session_start();
require_once 'includes/auth.php';
require_once 'includes/mfa.php';
require_once 'includes/layout.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$userId = $_SESSION['user_id'];
$mfa = new MFA();
$error = '';
$success = '';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'enable_totp':
            $secret = $_POST['secret'] ?? '';
            $code = $_POST['code'] ?? '';
            
            if ($mfa->verifyTOTP($userId, $code)) {
                $mfa->enableMFA($userId, 'totp');
                $backupCodes = $mfa->generateBackupCodes($userId);
                $success = 'TOTP MFA enabled successfully! Please save your backup codes: ' . implode(', ', $backupCodes);
            } else {
                $error = 'Invalid verification code. Please try again.';
            }
            break;
            
        case 'enable_sms':
            $phone = $_POST['phone'] ?? '';
            if ($phone) {
                $mfa->sendSMSCode($userId, $phone);
                $success = 'SMS code sent to ' . $phone . '. Please check your phone.';
            } else {
                $error = 'Please enter a valid phone number.';
            }
            break;
            
        case 'verify_sms':
            $code = $_POST['code'] ?? '';
            if ($mfa->verifyCode($userId, $code, 'sms')) {
                $mfa->enableMFA($userId, 'sms');
                $success = 'SMS MFA enabled successfully!';
            } else {
                $error = 'Invalid verification code.';
            }
            break;
            
        case 'enable_email':
            $email = $_POST['email'] ?? '';
            if ($email) {
                $mfa->sendEmailCode($userId, $email);
                $success = 'Email code sent to ' . $email . '. Please check your email.';
            } else {
                $error = 'Please enter a valid email address.';
            }
            break;
            
        case 'verify_email':
            $code = $_POST['code'] ?? '';
            if ($mfa->verifyCode($userId, $code, 'email')) {
                $mfa->enableMFA($userId, 'email');
                $success = 'Email MFA enabled successfully!';
            } else {
                $error = 'Invalid verification code.';
            }
            break;
            
        case 'disable':
            $mfa->disableMFA($userId);
            $success = 'MFA disabled successfully.';
            break;
    }
}

// Get current MFA settings
$mfaSettings = $mfa->getMFASettings($userId);
$isEnabled = $mfa->isMFAEnabled($userId);

// Generate new secret if not set
if (!$mfaSettings || !$mfaSettings['secret_key']) {
    $secret = $mfa->generateTOTPSecret($userId);
    $qrCodeURL = $mfa->generateQRCodeURL($userId, $secret);
} else {
    $secret = $mfaSettings['secret_key'];
    $qrCodeURL = $mfa->generateQRCodeURL($userId, $secret);
}

$pageTitle = 'Multi-Factor Authentication Setup';
include 'includes/header.php';
?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h1 class="text-3xl font-bold text-gray-800 mb-6">Multi-Factor Authentication Setup</h1>
            
            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <div class="mb-6">
                <h2 class="text-xl font-semibold text-gray-700 mb-4">Current Status</h2>
                <div class="flex items-center space-x-4">
                    <span class="text-lg">MFA Status:</span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium <?php echo $isEnabled ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                        <?php echo $isEnabled ? 'Enabled' : 'Disabled'; ?>
                    </span>
                    <?php if ($isEnabled && $mfaSettings): ?>
                        <span class="text-sm text-gray-600">
                            (Method: <?php echo strtoupper($mfaSettings['mfa_method']); ?>)
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if (!$isEnabled): ?>
                <!-- TOTP Setup -->
                <div class="mb-8 p-6 border border-gray-200 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Setup TOTP (Recommended)</h3>
                    <p class="text-gray-600 mb-4">Use an authenticator app like Google Authenticator or Authy to generate time-based codes.</p>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Step 1: Scan QR Code</h4>
                            <div class="bg-white p-4 border border-gray-300 rounded text-center">
                                <div id="qrcode" class="mx-auto"></div>
                                <p class="text-sm text-gray-600 mt-2">Or enter this secret key manually:</p>
                                <code class="text-xs bg-gray-100 p-2 rounded block mt-1"><?php echo $secret; ?></code>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-medium text-gray-700 mb-2">Step 2: Enter Verification Code</h4>
                            <form method="POST" class="space-y-4">
                                <input type="hidden" name="action" value="enable_totp">
                                <input type="hidden" name="secret" value="<?php echo htmlspecialchars($secret); ?>">
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">6-digit code from your app</label>
                                    <input type="text" name="code" maxlength="6" pattern="[0-9]{6}" 
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                           placeholder="123456" required>
                                </div>
                                
                                <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    Enable TOTP
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <!-- SMS Setup -->
                <div class="mb-8 p-6 border border-gray-200 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Setup SMS Verification</h3>
                    <p class="text-gray-600 mb-4">Receive verification codes via SMS to your phone.</p>
                    
                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="enable_sms">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                            <input type="tel" name="phone" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                   placeholder="+63-912-345-6789" required>
                        </div>
                        
                        <button type="submit" class="w-full bg-green-600 text-white py-2 px-4 rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                            Send SMS Code
                        </button>
                    </form>
                </div>
                
                <!-- Email Setup -->
                <div class="mb-8 p-6 border border-gray-200 rounded-lg">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Setup Email Verification</h3>
                    <p class="text-gray-600 mb-4">Receive verification codes via email.</p>
                    
                    <form method="POST" class="space-y-4">
                        <input type="hidden" name="action" value="enable_email">
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                            <input type="email" name="email" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" 
                                   placeholder="user@example.com" required>
                        </div>
                        
                        <button type="submit" class="w-full bg-purple-600 text-white py-2 px-4 rounded-md hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-purple-500">
                            Send Email Code
                        </button>
                    </form>
                </div>
                
            <?php else: ?>
                <!-- MFA Management -->
                <div class="space-y-6">
                    <div class="p-6 bg-green-50 border border-green-200 rounded-lg">
                        <h3 class="text-lg font-semibold text-green-800 mb-2">MFA is Enabled</h3>
                        <p class="text-green-700">Your account is protected with multi-factor authentication.</p>
                    </div>
                    
                    <div class="p-6 border border-gray-200 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-700 mb-4">MFA Settings</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <span class="font-medium text-gray-700">Method:</span>
                                <span class="ml-2 px-2 py-1 bg-blue-100 text-blue-800 rounded text-sm">
                                    <?php echo strtoupper($mfaSettings['mfa_method']); ?>
                                </span>
                            </div>
                            
                            <?php if ($mfaSettings['mfa_method'] === 'totp'): ?>
                                <div>
                                    <span class="font-medium text-gray-700">Secret Key:</span>
                                    <code class="ml-2 text-xs bg-gray-100 p-1 rounded"><?php echo $secret; ?></code>
                                </div>
                                
                                <div>
                                    <span class="font-medium text-gray-700">QR Code:</span>
                                    <div class="mt-2">
                                        <div id="qrcode" class="inline-block"></div>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($mfaSettings['backup_codes']): ?>
                                <div>
                                    <span class="font-medium text-gray-700">Backup Codes:</span>
                                    <div class="mt-2 p-3 bg-yellow-50 border border-yellow-200 rounded">
                                        <p class="text-sm text-yellow-800 mb-2">Save these codes in a safe place. Each can only be used once.</p>
                                        <div class="grid grid-cols-2 gap-2 text-sm font-mono">
                                            <?php 
                                            $backupCodes = json_decode($mfaSettings['backup_codes'], true);
                                            foreach ($backupCodes as $code): 
                                            ?>
                                                <span class="bg-white p-1 rounded border"><?php echo $code; ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="p-6 border border-red-200 rounded-lg">
                        <h3 class="text-lg font-semibold text-red-700 mb-4">Danger Zone</h3>
                        <p class="text-gray-600 mb-4">Disabling MFA will reduce the security of your account.</p>
                        
                        <form method="POST" onsubmit="return confirm('Are you sure you want to disable MFA? This will reduce your account security.')">
                            <input type="hidden" name="action" value="disable">
                            <button type="submit" class="bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                                Disable MFA
                            </button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="mt-8 pt-6 border-t border-gray-200">
                <a href="settings.php" class="text-blue-600 hover:text-blue-800">← Back to Settings</a>
            </div>
        </div>
    </div>
</div>

<!-- QR Code Library -->
<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const qrCodeElement = document.getElementById('qrcode');
    if (qrCodeElement) {
        const qrCodeURL = '<?php echo $qrCodeURL; ?>';
        QRCode.toCanvas(qrCodeElement, qrCodeURL, {
            width: 200,
            height: 200,
            margin: 2
        });
    }
});
</script>

<?php include 'includes/footer.php'; ?>
