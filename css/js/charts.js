const ctx1 = document.getElementById('crimeTrendsChart')?.getContext('2d');
if (ctx1) {
    new Chart(ctx1, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Total Crimes',
                data: [245, 258, 267, 289, 278, 291, 312, 308, 295, 276, 258, 241],
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                tension: 0.4,
                fill: true
            }, {
                label: 'Violent Crimes',
                data: [78, 82, 85, 92, 88, 95, 98, 94, 89, 85, 79, 74],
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
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

const ctx2 = document.getElementById('crimeCategoriesChart')?.getContext('2d');
if (ctx2) {
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Theft', 'Assault', 'Burglary', 'Fraud', 'Drug Related', 'Other'],
            datasets: [{
                data: [35, 28, 18, 12, 7, 5],
                backgroundColor: ['#dc2626', '#1e3a5f', '#0a1628', '#f59e0b', '#10b981', '#6b7280'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
}

async function loadStatsTable() {
    const tableBody = document.getElementById('stats-table-body');
    if (!tableBody) return;
    
    try {
        const response = await fetch('data/stats.json');
        const data = await response.json();
        
        tableBody.innerHTML = data.crimeCategories.map(stat => `
            <tr>
                <td>${stat.type}</td>
                <td>${stat.thisMonth.toLocaleString()}</td>
                <td>${stat.previousMonth.toLocaleString()}</td>
                <td class="change-${stat.change > 0 ? 'up' : 'down'}">
                    ${stat.change > 0 ? '+' : ''}${stat.change}%
                </td>
                <td>
                    <span class="status-badge status-${stat.change > 0 ? 'up' : stat.change < 0 ? 'down' : 'stable'}">
                        ${stat.change > 0 ? '↑ Increasing' : stat.change < 0 ? '↓ Decreasing' : '→ Stable'}
                    </span>
                </td>
            </tr>
        `).join('');
    } catch (error) {
        console.error('Error loading stats:', error);
        tableBody.innerHTML = `
            <tr><td>Theft</td><td>423</td><td>398</td><td class="change-up">+6.3%</td><td><span class="status-badge status-up">↑ Increasing</span></td></tr>
            <tr><td>Assault</td><td>312</td><td>334</td><td class="change-down">-6.6%</td><td><span class="status-badge status-down">↓ Decreasing</span></td></tr>
            <tr><td>Burglary</td><td>198</td><td>187</td><td class="change-up">+5.9%</td><td><span class="status-badge status-up">↑ Increasing</span></td></tr>
            <tr><td>Fraud</td><td>142</td><td>156</td><td class="change-down">-9.0%</td><td><span class="status-badge status-down">↓ Decreasing</span></td></tr>
            <tr><td>Drug Related</td><td>89</td><td>76</td><td class="change-up">+17.1%</td><td><span class="status-badge status-up">↑ Increasing</span></td></tr>
            <tr><td>Other</td><td>83</td><td>91</td><td class="change-down">-8.8%</td><td><span class="status-badge status-down">↓ Decreasing</span></td></tr>
        `;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    loadStatsTable();
});