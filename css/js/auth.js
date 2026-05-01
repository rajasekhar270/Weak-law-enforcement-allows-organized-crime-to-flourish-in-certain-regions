class AuthSystem {
    constructor() {
        this.storageKey = 'lawEnforcementUsers';
        this.currentUserKey = 'currentLoggedInUser';
        this.init();
    }
    
    init() {
        if (!localStorage.getItem(this.storageKey)) {
            this.createDemoUsers();
        }
        this.setupLoginForm();
        this.setupRegisterForm();
        this.setupPasswordStrength();
    }
    
    createDemoUsers() {
        const demoUsers = [
            {
                id: '1',
                firstName: 'Admin',
                lastName: 'User',
                fullName: 'Admin User',
                badgeNumber: 'LE-00001',
                email: 'admin@lawenforcement.gov',
                phone: '(555) 000-0001',
                rank: 'Chief',
                unit: 'Administration',
                password: this.hashPassword('admin123'),
                role: 'admin',
                createdAt: new Date().toISOString()
            },
            {
                id: '2',
                firstName: 'John',
                lastName: 'Doe',
                fullName: 'John Doe',
                badgeNumber: 'LE-12345',
                email: 'officer@lawenforcement.gov',
                phone: '(555) 123-4567',
                rank: 'Police Officer',
                unit: 'Patrol Division',
                password: this.hashPassword('officer123'),
                role: 'officer',
                createdAt: new Date().toISOString()
            },
            {
                id: '3',
                firstName: 'Sarah',
                lastName: 'Chen',
                fullName: 'Sarah Chen',
                badgeNumber: 'LE-67890',
                email: 'detective@lawenforcement.gov',
                phone: '(555) 678-9012',
                rank: 'Detective',
                unit: 'Investigation Bureau',
                password: this.hashPassword('detective123'),
                role: 'detective',
                createdAt: new Date().toISOString()
            }
        ];
        localStorage.setItem(this.storageKey, JSON.stringify(demoUsers));
    }
    
    hashPassword(password) {
        let hash = 0;
        for (let i = 0; i < password.length; i++) {
            const char = password.charCodeAt(i);
            hash = ((hash << 5) - hash) + char;
            hash = hash & hash;
        }
        return hash.toString();
    }
    
    setupLoginForm() {
        const loginForm = document.getElementById('loginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const email = document.getElementById('loginEmail').value;
                const password = document.getElementById('loginPassword').value;
                const rememberMe = document.getElementById('rememberMe')?.checked;
                this.login(email, password, rememberMe);
            });
        }
    }
    
    login(email, password, rememberMe = false) {
        const users = JSON.parse(localStorage.getItem(this.storageKey) || '[]');
        const hashedPassword = this.hashPassword(password);
        const user = users.find(u => u.email === email && u.password === hashedPassword);
        
        if (user) {
            const { password: _, ...userWithoutPassword } = user;
            if (rememberMe) {
                localStorage.setItem(this.currentUserKey, JSON.stringify(userWithoutPassword));
            } else {
                sessionStorage.setItem(this.currentUserKey, JSON.stringify(userWithoutPassword));
            }
            this.showMessage('Login successful! Redirecting...', 'success');
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1500);
        } else {
            this.showMessage('Invalid email or password. Please try again.', 'error');
        }
    }
    
    setupRegisterForm() {
        const registerForm = document.getElementById('registerForm');
        if (registerForm) {
            registerForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const formData = {
                    id: Date.now().toString(),
                    firstName: document.getElementById('regFirstName')?.value,
                    lastName: document.getElementById('regLastName')?.value,
                    fullName: `${document.getElementById('regFirstName')?.value} ${document.getElementById('regLastName')?.value}`,
                    badgeNumber: document.getElementById('regBadgeNumber')?.value,
                    email: document.getElementById('regEmail')?.value,
                    phone: document.getElementById('regPhone')?.value,
                    rank: document.getElementById('regRank')?.value,
                    unit: document.getElementById('regUnit')?.value,
                    password: document.getElementById('regPassword')?.value,
                    confirmPassword: document.getElementById('regConfirmPassword')?.value,
                    role: 'officer',
                    createdAt: new Date().toISOString()
                };
                this.register(formData);
            });
        }
    }
    
    register(userData) {
        if (!userData.fullName || !userData.badgeNumber || !userData.email || !userData.password) {
            this.showMessage('Please fill in all required fields.', 'error');
            return;
        }
        if (userData.password !== userData.confirmPassword) {
            this.showMessage('Passwords do not match.', 'error');
            return;
        }
        if (userData.password.length < 8) {
            this.showMessage('Password must be at least 8 characters long.', 'error');
            return;
        }
        
        const users = JSON.parse(localStorage.getItem(this.storageKey) || '[]');
        if (users.some(u => u.email === userData.email)) {
            this.showMessage('An account with this email already exists.', 'error');
            return;
        }
        if (users.some(u => u.badgeNumber === userData.badgeNumber)) {
            this.showMessage('An account with this badge number already exists.', 'error');
            return;
        }
        
        const newUser = { ...userData, password: this.hashPassword(userData.password) };
        delete newUser.confirmPassword;
        users.push(newUser);
        localStorage.setItem(this.storageKey, JSON.stringify(users));
        
        this.showMessage('Registration successful! Please login with your credentials.', 'success');
        setTimeout(() => {
            window.location.href = 'login.html';
        }, 2000);
    }
    
    logout() {
        localStorage.removeItem(this.currentUserKey);
        sessionStorage.removeItem(this.currentUserKey);
        window.location.href = 'index.html';
    }
    
    getCurrentUser() {
        const user = localStorage.getItem(this.currentUserKey) || sessionStorage.getItem(this.currentUserKey);
        return user ? JSON.parse(user) : null;
    }
    
    isAuthenticated() {
        return !!this.getCurrentUser();
    }
    
    setupPasswordStrength() {
        const passwordInput = document.getElementById('regPassword');
        if (passwordInput) {
            passwordInput.addEventListener('input', (e) => {
                const password = e.target.value;
                this.updatePasswordRequirements(password);
            });
        }
    }
    
    updatePasswordRequirements(password) {
        const lengthReq = document.getElementById('lengthReq');
        const upperReq = document.getElementById('upperReq');
        const numberReq = document.getElementById('numberReq');
        if (lengthReq) lengthReq.classList.toggle('valid', password.length >= 8);
        if (upperReq) upperReq.classList.toggle('valid', /[A-Z]/.test(password));
        if (numberReq) numberReq.classList.toggle('valid', /[0-9]/.test(password));
    }
    
    showMessage(message, type) {
        const messageDiv = document.getElementById('authMessage');
        if (messageDiv) {
            messageDiv.textContent = message;
            messageDiv.className = `auth-message ${type}`;
            messageDiv.style.display = 'block';
            setTimeout(() => {
                messageDiv.style.display = 'none';
            }, 5000);
        }
    }
}

const auth = new AuthSystem();

function updateNavAuth() {
    const navAuth = document.querySelector('.nav-auth');
    if (!navAuth) return;
    
    const user = auth.getCurrentUser();
    
    if (user) {
        navAuth.innerHTML = `
            <div class="user-menu">
                <span class="user-name-small">${user.fullName || user.email}</span>
                <a href="dashboard.html" class="nav-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                <a href="#" id="navLogoutBtn" class="nav-link logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        `;
        document.getElementById('navLogoutBtn')?.addEventListener('click', (e) => {
            e.preventDefault();
            auth.logout();
        });
    } else {
        navAuth.innerHTML = `
            <div class="auth-buttons">
                <a href="login.html" class="nav-link login-link"><i class="fas fa-sign-in-alt"></i> Login</a>
                <a href="register.html" class="nav-link register-link"><i class="fas fa-user-plus"></i> Register</a>
            </div>
        `;
    }
}

document.addEventListener('DOMContentLoaded', updateNavAuth);