class Dashboard {
    constructor() {
        if (!auth.isAuthenticated()) {
            window.location.href = 'login.html';
            return;
        }
        this.init();
    }
    
    init() {
        this.updateLoginBar();
        this.displayUserInfo();
        this.loadDashboardStats();
        this.initActivityChart();
        this.setupEventListeners();
    }
    
    updateLoginBar() {
        const loginBarStatus = document.getElementById('loginBarStatus');
        const user = auth.getCurrentUser();
        
        if (loginBarStatus) {
            if (user) {
                // Get initials for avatar
                const initials = (user.firstName?.charAt(0) || '') + (user.lastName?.charAt(0) || '');
                const displayInitials = initials || user.fullName?.charAt(0) || 'U';
                
                loginBarStatus.innerHTML = `
                    <div class="login-bar-user">
                        <div class="user-avatar">${displayInitials.toUpperCase()}</div>
                        <div class="user-welcome">
                            Welcome back, <strong>${user.firstName || user.fullName?.split(' ')[0] || 'Officer'}</strong>
                        </div>
                        <a href="#" id="topLogoutBtn" class="logout-bar-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </div>
                `;
                
                const topLogoutBtn = document.getElementById('topLogoutBtn');
                if (topLogoutBtn) {
                    topLogoutBtn.addEventListener('click', (e) => {
                        e.preventDefault();
                        auth.logout();
                    });
                }
            } else {
                loginBarStatus.innerHTML = `
                    <div class="login-bar-guest">
                        <span><i class="fas fa-lock"></i> Secure Access Portal</span>
                        <div class="login-bar-buttons">
                            <a href="login.html" class="login-bar-btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a>
                            <a href="register.html" class="login-bar-btn register-btn"><i class="fas fa-user-plus"></i> Register</a>
                        </div>
                    </div>
                `;
            }
        }
    }
    
    displayUserInfo() {
        const user = auth.getCurrentUser();
        const userInfoDiv = document.getElementById('userInfoCard');
        
        if (user && userInfoDiv) {
            const initials = (user.firstName?.charAt(0) || '') + (user.lastName?.charAt(0) || '');
            const displayInitials = initials || user.fullName?.charAt(0) || 'U';
            const fullName = user.fullName || `${user.firstName || ''} ${user.lastName || ''}`.trim() || user.email;
            const role = user.rank || user.role || 'Officer';
            
            userInfoDiv.innerHTML = `
                <div class="user-avatar-large">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="user-details-card">
                    <h3><i class="fas fa-id-card"></i> ${fullName}</h3>
                    <p><i class="fas fa-star"></i> ${role} | Badge: ${user.badgeNumber || 'LE-' + user.id}</p>
                    <p><i class="fas fa-envelope"></i> ${user.email}</p>
                    <span class="user-badge"><i class="fas fa-check-circle"></i> Active Duty</span>
                </div>
            `;
        } else if (userInfoDiv) {
            userInfoDiv.innerHTML = `
                <div class="user-avatar-large">
                    <i class="fas fa-user-shield"></i>
                </div>
                <div class="user-details-card">
                    <h3>Guest Officer</h3>
                    <p>Please login to access dashboard</p>
                    <a href="login.html" class="btn-primary" style="padding: 5px 15px; font-size: 0.8rem; margin-top: 10px; display: inline-block;">Login Now</a>
                </div>
            `;
        }
    }
    
    loadDashboardStats() {
        const stats = { activeCases: 1247, resolvedCases: 89, pendingReview: 34, teamMembers: 156 };
        this.animateNumber('activeCases', stats.activeCases);
        this.animateNumber('resolvedCases', stats.resolvedCases);
        this.animateNumber('pendingReview', stats.pendingReview);
        this.animateNumber('teamMembers', stats.teamMembers);
    }
    
    animateNumber(elementId, targetNumber) {
        const element = document.getElementById(elementId);
        if (!element) return;
        let current = 0;
        const increment = targetNumber / 50;
        const updateNumber = () => {
            current += increment;
            if (current < targetNumber) {
                element.textContent = Math.ceil(current);
                requestAnimationFrame(updateNumber);
            } else {
                element.textContent = targetNumber.toLocaleString();
            }
        };
        updateNumber();
    }
    
    initActivityChart() {
        const ctx = document.getElementById('activityChart')?.getContext('2d');
        if (!ctx) return;
        
        this.activityChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                datasets: [{
                    label: 'New Cases',
                    data: [12, 19, 15, 17, 14, 8, 6],
                    borderColor: '#dc2626',
                    backgroundColor: 'rgba(220, 38, 38, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Resolved Cases',
                    data: [8, 14, 12, 15, 11, 7, 5],
                    borderColor: '#1e3a5f',
                    backgroundColor: 'rgba(30, 58, 95, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: { 
                    legend: { position: 'bottom' },
                    tooltip: { mode: 'index', intersect: false }
                },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#e2e8f0' } },
                    x: { grid: { display: false } }
                }
            }
        });
        
        const timeRange = document.getElementById('timeRange');
        if (timeRange) {
            timeRange.addEventListener('change', (e) => this.updateChartData(e.target.value));
        }
    }
    
    updateChartData(days) {
        let newData;
        if (days === '7') {
            newData = { newCases: [12, 19, 15, 17, 14, 8, 6], resolved: [8, 14, 12, 15, 11, 7, 5] };
        } else if (days === '30') {
            newData = { newCases: [45, 52, 48, 55, 50, 42, 38], resolved: [40, 48, 44, 50, 46, 38, 35] };
        } else {
            newData = { newCases: [120, 135, 128, 142, 138, 125, 115], resolved: [110, 125, 118, 130, 125, 115, 108] };
        }
        if (this.activityChart) {
            this.activityChart.data.datasets[0].data = newData.newCases;
            this.activityChart.data.datasets[1].data = newData.resolved;
            this.activityChart.update();
        }
    }
    
    setupEventListeners() {
        const quickLogout = document.getElementById('quickLogout');
        if (quickLogout) {
            quickLogout.addEventListener('click', (e) => {
                e.preventDefault();
                auth.logout();
            });
        }
    }
}

// Initialize dashboard when page loads
document.addEventListener('DOMContentLoaded', () => {
    new Dashboard();
});