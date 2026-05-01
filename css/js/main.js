function animateCounters() {
    const statNumbers = document.querySelectorAll('.stat-number');
    
    if (!statNumbers.length) return;
    
    statNumbers.forEach(stat => {
        const target = parseInt(stat.getAttribute('data-target'));
        if (isNaN(target)) return;
        
        let current = 0;
        const increment = target / 50;
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                stat.textContent = Math.ceil(current);
                requestAnimationFrame(updateCounter);
            } else {
                stat.textContent = target;
            }
        };
        updateCounter();
    });
}

const observerOptions = {
    threshold: 0.5,
    rootMargin: '0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            animateCounters();
            observer.unobserve(entry.target);
        }
    });
}, observerOptions);

const statsSection = document.querySelector('.stats-preview');
if (statsSection) {
    observer.observe(statsSection);
}

const alertClose = document.querySelector('.alert-close');
const alertBanner = document.querySelector('.alert-banner');

if (alertClose && alertBanner) {
    alertClose.addEventListener('click', () => {
        alertBanner.style.display = 'none';
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const hamburger = document.querySelector('.hamburger');
    const navMenu = document.querySelector('.nav-menu');
    
    if (hamburger && navMenu) {
        hamburger.addEventListener('click', () => {
            hamburger.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
    }
    
    const currentPath = window.location.pathname.split('/').pop() || 'index.html';
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        const linkPath = link.getAttribute('href');
        if (linkPath === currentPath) {
            link.classList.add('active');
        }
    });
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});

const sampleCases = [
    { id: 'CASE-2024-001', title: 'Bank Robbery Investigation', location: 'Downtown', priority: 'high', status: 'active', date: '2024-01-15' },
    { id: 'CASE-2024-002', title: 'Cyber Fraud Network', location: 'Multiple Locations', priority: 'high', status: 'active', date: '2024-01-10' },
    { id: 'CASE-2024-003', title: 'Vehicle Theft Ring', location: 'North District', priority: 'medium', status: 'under-review', date: '2024-01-05' },
    { id: 'CASE-2024-004', title: 'Missing Person Report', location: 'Westside', priority: 'high', status: 'active', date: '2024-01-18' },
    { id: 'CASE-2024-005', title: 'Drug Trafficking Operation', location: 'South District', priority: 'high', status: 'under-review', date: '2024-01-12' },
    { id: 'CASE-2024-006', title: 'Cold Case Homicide', location: 'Eastside', priority: 'low', status: 'cold', date: '2023-12-20' },
];

function loadCases() {
    const casesGrid = document.getElementById('casesGrid');
    if (!casesGrid) return;
    
    function renderCases(cases) {
        casesGrid.innerHTML = cases.map(case_ => `
            <div class="case-card" data-status="${case_.status}" data-priority="${case_.priority}">
                <div class="case-header">
                    <span class="case-number">${case_.id}</span>
                    <span class="priority-${case_.priority}">${case_.priority.toUpperCase()}</span>
                </div>
                <div class="case-body">
                    <h3 class="case-title">${case_.title}</h3>
                    <div class="case-details">
                        <i class="fas fa-map-marker-alt"></i> ${case_.location}<br>
                        <i class="fas fa-calendar"></i> ${case_.date}
                    </div>
                </div>
                <div class="case-footer">
                    <span class="status-${case_.status}">${case_.status.replace('-', ' ').toUpperCase()}</span>
                    <i class="fas fa-chevron-right"></i>
                </div>
            </div>
        `).join('');
    }
    
    renderCases(sampleCases);
    
    const searchInput = document.getElementById('caseSearch');
    const statusFilter = document.getElementById('statusFilter');
    const priorityFilter = document.getElementById('priorityFilter');
    
    function filterCases() {
        const searchTerm = searchInput?.value.toLowerCase() || '';
        const statusValue = statusFilter?.value || 'all';
        const priorityValue = priorityFilter?.value || 'all';
        
        const filtered = sampleCases.filter(case_ => {
            const matchesSearch = case_.title.toLowerCase().includes(searchTerm) || 
                                 case_.id.toLowerCase().includes(searchTerm) ||
                                 case_.location.toLowerCase().includes(searchTerm);
            const matchesStatus = statusValue === 'all' || case_.status === statusValue;
            const matchesPriority = priorityValue === 'all' || case_.priority === priorityValue;
            
            return matchesSearch && matchesStatus && matchesPriority;
        });
        
        renderCases(filtered);
    }
    
    if (searchInput) searchInput.addEventListener('input', filterCases);
    if (statusFilter) statusFilter.addEventListener('change', filterCases);
    if (priorityFilter) priorityFilter.addEventListener('change', filterCases);
}