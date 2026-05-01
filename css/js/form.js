document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('incidentForm');
    const messageDiv = document.getElementById('formMessage');
    
    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const formData = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                phone: document.getElementById('phone').value,
                incidentType: document.getElementById('incidentType').value,
                location: document.getElementById('location').value,
                description: document.getElementById('description').value,
                date: new Date().toISOString()
            };
            
            if (!formData.name || !formData.email || !formData.incidentType || !formData.location || !formData.description) {
                showMessage('Please fill in all required fields.', 'error');
                return;
            }
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(formData.email)) {
                showMessage('Please enter a valid email address.', 'error');
                return;
            }
            
            const submitBtn = form.querySelector('.btn-submit');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
            submitBtn.disabled = true;
            
            await new Promise(resolve => setTimeout(resolve, 1500));
            
            let reports = JSON.parse(localStorage.getItem('incidentReports') || '[]');
            reports.push(formData);
            localStorage.setItem('incidentReports', reports);
            
            showMessage('Your report has been submitted successfully. A reference number will be sent to your email.', 'success');
            form.reset();
            
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
            
            setTimeout(() => {
                if (messageDiv) {
                    messageDiv.style.display = 'none';
                }
            }, 5000);
        });
    }
    
    function showMessage(message, type) {
        if (messageDiv) {
            messageDiv.textContent = message;
            messageDiv.className = `form-message ${type}`;
            messageDiv.style.display = 'block';
            messageDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }
});