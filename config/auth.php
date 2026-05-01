<?php
require_once __DIR__ . '/db.php';

class Auth {
    private $conn;
    private $db;
    
    public function __construct() {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }
    
    // Register new user
    public function register($userData) {
        try {
            // Check if email already exists
            $checkQuery = "SELECT id FROM users WHERE email = :email OR badge_number = :badge_number";
            $checkStmt = $this->conn->prepare($checkQuery);
            $checkStmt->execute([
                ':email' => $userData['email'],
                ':badge_number' => $userData['badge_number']
            ]);
            
            if ($checkStmt->rowCount() > 0) {
                return ['success' => false, 'message' => 'Email or Badge Number already exists'];
            }
            
            // Validate password strength
            if (strlen($userData['password']) < 8) {
                return ['success' => false, 'message' => 'Password must be at least 8 characters'];
            }
            
            if (!preg_match('/[A-Z]/', $userData['password'])) {
                return ['success' => false, 'message' => 'Password must contain at least one uppercase letter'];
            }
            
            if (!preg_match('/[0-9]/', $userData['password'])) {
                return ['success' => false, 'message' => 'Password must contain at least one number'];
            }
            
            // Hash password
            $hashedPassword = password_hash($userData['password'], PASSWORD_DEFAULT);
            
            // Insert new user
            $query = "INSERT INTO users (badge_number, first_name, last_name, email, phone, rank_position, unit, password_hash, role) 
                      VALUES (:badge_number, :first_name, :last_name, :email, :phone, :rank_position, :unit, :password_hash, :role)";
            
            $stmt = $this->conn->prepare($query);
            $result = $stmt->execute([
                ':badge_number' => $userData['badge_number'],
                ':first_name' => $userData['first_name'],
                ':last_name' => $userData['last_name'],
                ':email' => $userData['email'],
                ':phone' => $userData['phone'],
                ':rank_position' => $userData['rank'],
                ':unit' => $userData['unit'],
                ':password_hash' => $hashedPassword,
                ':role' => 'officer'
            ]);
            
            if ($result) {
                return ['success' => true, 'message' => 'Registration successful! Please login.'];
            } else {
                return ['success' => false, 'message' => 'Registration failed. Please try again.'];
            }
        } catch (PDOException $e) {
            error_log("Registration error: " . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred. Please try again.'];
        }
    }
    
    // Login user
    public function login($email, $password, $rememberMe = false) {
        try {
            // Record login attempt
            $this->recordLoginAttempt($email);
            
            // Check for too many failed attempts
            if ($this->hasTooManyAttempts($email)) {
                return ['success' => false, 'message' => 'Too many failed attempts. Please try again later.'];
            }
            
            // Get user by email
            $query = "SELECT * FROM users WHERE email = :email AND is_active = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch();
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // Clear login attempts on success
                $this->clearLoginAttempts($email);
                
                // Update last login
                $updateQuery = "UPDATE users SET last_login = NOW() WHERE id = :id";
                $updateStmt = $this->conn->prepare($updateQuery);
                $updateStmt->execute([':id' => $user['id']]);
                
                // Create session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_rank'] = $user['rank_position'];
                $_SESSION['user_unit'] = $user['unit'];
                $_SESSION['badge_number'] = $user['badge_number'];
                
                // Create session token for remember me
                if ($rememberMe) {
                    $token = bin2hex(random_bytes(32));
                    $expires = date('Y-m-d H:i:s', strtotime('+30 days'));
                    
                    $sessionQuery = "INSERT INTO user_sessions (user_id, session_token, ip_address, user_agent, expires_at) 
                                     VALUES (:user_id, :token, :ip, :ua, :expires)";
                    $sessionStmt = $this->conn->prepare($sessionQuery);
                    $sessionStmt->execute([
                        ':user_id' => $user['id'],
                        ':token' => $token,
                        ':ip' => $_SERVER['REMOTE_ADDR'] ?? null,
                        ':ua' => $_SERVER['HTTP_USER_AGENT'] ?? null,
                        ':expires' => $expires
                    ]);
                    
                    setcookie('remember_token', $token, time() + (86400 * 30), "/");
                }
                
                return ['success' => true, 'message' => 'Login successful!', 'user' => $user];
            } else {
                return ['success' => false, 'message' => 'Invalid email or password'];
            }
        } catch (PDOException $e) {
            error_log("Login error: " . $e->getMessage());
            return ['success' => false, 'message' => 'An error occurred. Please try again.'];
        }
    }
    
    // Logout user
    public function logout() {
        // Clear remember me token if exists
        if (isset($_COOKIE['remember_token'])) {
            $deleteQuery = "DELETE FROM user_sessions WHERE session_token = :token";
            $deleteStmt = $this->conn->prepare($deleteQuery);
            $deleteStmt->execute([':token' => $_COOKIE['remember_token']]);
            setcookie('remember_token', '', time() - 3600, "/");
        }
        
        // Destroy session
        $_SESSION = array();
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
        session_destroy();
        
        return ['success' => true, 'message' => 'Logged out successfully'];
    }
    
    // Check if user is logged in
    public function isLoggedIn() {
        if (isset($_SESSION['user_id'])) {
            return true;
        }
        
        // Check remember me token
        if (isset($_COOKIE['remember_token'])) {
            $query = "SELECT * FROM user_sessions WHERE session_token = :token AND expires_at > NOW()";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':token' => $_COOKIE['remember_token']]);
            $session = $stmt->fetch();
            
            if ($session) {
                // Restore session
                $userQuery = "SELECT * FROM users WHERE id = :id";
                $userStmt = $this->conn->prepare($userQuery);
                $userStmt->execute([':id' => $session['user_id']]);
                $user = $userStmt->fetch();
                
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_email'] = $user['email'];
                    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                    $_SESSION['user_role'] = $user['role'];
                    return true;
                }
            }
        }
        
        return false;
    }
    
    // Get current user data
    public function getCurrentUser() {
        if ($this->isLoggedIn() && isset($_SESSION['user_id'])) {
            $query = "SELECT id, badge_number, first_name, last_name, email, phone, rank_position, unit, role FROM users WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([':id' => $_SESSION['user_id']]);
            return $stmt->fetch();
        }
        return null;
    }
    
    // Record login attempt
    private function recordLoginAttempt($email) {
        $query = "INSERT INTO login_attempts (email, ip_address) VALUES (:email, :ip)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':email' => $email,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? null
        ]);
    }
    
    // Check for too many attempts
    private function hasTooManyAttempts($email) {
        $query = "SELECT COUNT(*) as attempts FROM login_attempts 
                  WHERE email = :email AND attempt_time > DATE_SUB(NOW(), INTERVAL 15 MINUTE)";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':email' => $email]);
        $result = $stmt->fetch();
        
        return $result['attempts'] >= 5;
    }
    
    // Clear login attempts
    private function clearLoginAttempts($email) {
        $query = "DELETE FROM login_attempts WHERE email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([':email' => $email]);
    }
}
?>