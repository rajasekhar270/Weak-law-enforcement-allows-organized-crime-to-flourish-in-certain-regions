<?php
require_once 'config/db.php';
require_once 'config/auth.php';

$auth = new Auth();
$message = '';
$messageType = '';
$formData = [];

// Redirect if already logged in
if ($auth->isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

// Handle registration form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = [
        'first_name' => $_POST['first_name'] ?? '',
        'last_name' => $_POST['last_name'] ?? '',
        'badge_number' => $_POST['badge_number'] ?? '',
        'email' => $_POST['email'] ?? '',
        'phone' => $_POST['phone'] ?? '',
        'rank' => $_POST['rank'] ?? '',
        'unit' => $_POST['unit'] ?? '',
        'password' => $_POST['password'] ?? '',
        'confirm_password' => $_POST['confirm_password'] ?? ''
    ];
    
    // Validation
    $errors = [];
    
    if (empty($formData['first_name'])) $errors[] = 'First name is required';
    if (empty($formData['last_name'])) $errors[] = 'Last name is required';
    if (empty($formData['badge_number'])) $errors[] = 'Badge number is required';
    if (empty($formData['email'])) $errors[] = 'Email is required';
    if (empty($formData['phone'])) $errors[] = 'Phone number is required';
    if (empty($formData['rank'])) $errors[] = 'Rank is required';
    if (empty($formData['unit'])) $errors[] = 'Unit is required';
    if (empty($formData['password'])) $errors[] = 'Password is required';
    if ($formData['password'] !== $formData['confirm_password']) $errors[] = 'Passwords do not match';
    
    if (empty($errors)) {
        $result = $auth->register($formData);
        $message = $result['message'];
        $messageType = $result['success'] ? 'success' : 'error';
        
        if ($result['success']) {
            // Clear form data on success
            $formData = [];
            // Redirect after 2 seconds
            echo '<meta http-equiv="refresh" content="2;url=login.php">';
        }
    } else {
        $message = implode('<br>', $errors);
        $messageType = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Law Enforcement Portal</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <a href="index.php" class="back-link">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>
                <i class="fas fa-shield-alt"></i>
                <h1>LEGACY PROTECT</h1>
                <p>Create Your Official Account</p>
            </div>
            
            <?php if ($message): ?>
                <div class="auth-message <?php echo $messageType; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form active">
                <div class="form-row">
                    <div class="form-group half">
                        <label for="first_name">
                            <i class="fas fa-user"></i>
                            First Name
                        </label>
                        <input type="text" id="first_name" name="first_name" required value="<?php echo htmlspecialchars($formData['first_name'] ?? ''); ?>">
                    </div>
                    <div class="form-group half">
                        <label for="last_name">
                            <i class="fas fa-user"></i>
                            Last Name
                        </label>
                        <input type="text" id="last_name" name="last_name" required value="<?php echo htmlspecialchars($formData['last_name'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="badge_number">
                        <i class="fas fa-id-card"></i>
                        Badge Number
                    </label>
                    <input type="text" id="badge_number" name="badge_number" required placeholder="LE-12345" value="<?php echo htmlspecialchars($formData['badge_number'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i>
                        Official Email
                    </label>
                    <input type="email" id="email" name="email" required placeholder="officer@lawenforcement.gov" value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>">
                    <small>Must be a valid law enforcement email</small>
                </div>
                
                <div class="form-group">
                    <label for="phone">
                        <i class="fas fa-phone"></i>
                        Contact Number
                    </label>
                    <input type="tel" id="phone" name="phone" required placeholder="(555) 123-4567" value="<?php echo htmlspecialchars($formData['phone'] ?? ''); ?>">
                </div>
                
                <div class="form-row">
                    <div class="form-group half">
                        <label for="rank">
                            <i class="fas fa-star"></i>
                            Rank
                        </label>
                        <select id="rank" name="rank" required>
                            <option value="">Select Rank</option>
                            <option value="Police Officer" <?php echo (($formData['rank'] ?? '') == 'Police Officer') ? 'selected' : ''; ?>>Police Officer</option>
                            <option value="Sergeant" <?php echo (($formData['rank'] ?? '') == 'Sergeant') ? 'selected' : ''; ?>>Sergeant</option>
                            <option value="Lieutenant" <?php echo (($formData['rank'] ?? '') == 'Lieutenant') ? 'selected' : ''; ?>>Lieutenant</option>
                            <option value="Captain" <?php echo (($formData['rank'] ?? '') == 'Captain') ? 'selected' : ''; ?>>Captain</option>
                            <option value="Chief" <?php echo (($formData['rank'] ?? '') == 'Chief') ? 'selected' : ''; ?>>Chief</option>
                            <option value="Detective" <?php echo (($formData['rank'] ?? '') == 'Detective') ? 'selected' : ''; ?>>Detective</option>
                            <option value="Analyst" <?php echo (($formData['rank'] ?? '') == 'Analyst') ? 'selected' : ''; ?>>Analyst</option>
                        </select>
                    </div>
                    <div class="form-group half">
                        <label for="unit">
                            <i class="fas fa-building"></i>
                            Unit
                        </label>
                        <select id="unit" name="unit" required>
                            <option value="">Select Unit</option>
                            <option value="Patrol Division" <?php echo (($formData['unit'] ?? '') == 'Patrol Division') ? 'selected' : ''; ?>>Patrol Division</option>
                            <option value="Investigation Bureau" <?php echo (($formData['unit'] ?? '') == 'Investigation Bureau') ? 'selected' : ''; ?>>Investigation Bureau</option>
                            <option value="Cyber Crime Unit" <?php echo (($formData['unit'] ?? '') == 'Cyber Crime Unit') ? 'selected' : ''; ?>>Cyber Crime Unit</option>
                            <option value="Narcotics Division" <?php echo (($formData['unit'] ?? '') == 'Narcotics Division') ? 'selected' : ''; ?>>Narcotics Division</option>
                            <option value="Intelligence Unit" <?php echo (($formData['unit'] ?? '') == 'Intelligence Unit') ? 'selected' : ''; ?>>Intelligence Unit</option>
                            <option value="Special Operations" <?php echo (($formData['unit'] ?? '') == 'Special Operations') ? 'selected' : ''; ?>>Special Operations</option>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Password
                    </label>
                    <input type="password" id="password" name="password" required>
                    <div class="password-requirements">
                        <span id="lengthReq">✓ 8+ characters</span>
                        <span id="upperReq">✓ Uppercase letter</span>
                        <span id="numberReq">✓ Number</span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">
                        <i class="fas fa-check-circle"></i>
                        Confirm Password
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" id="termsCheckbox" required>
                        <span>I agree to the <a href="#">Terms of Service</a> and <a href="#">Code of Conduct</a></span>
                    </label>
                </div>
                
                <button type="submit" class="btn-auth">
                    <i class="fas fa-user-plus"></i>
                    Register Account
                </button>
            </form>
            
            <div class="auth-footer">
                <p>Already have an account? <a href="login.php">Login here</a></p>
            </div>
        </div>
    </div>
    
    <script src="js/auth.js"></script>
</body>
</html>