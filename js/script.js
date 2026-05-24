// Form validation and interactive features
document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
    
    // Date validation - prevent past dates
    const dateInputs = document.querySelectorAll('input[type="date"]');
    dateInputs.forEach(input => {
        if (!input.min) {
            const today = new Date().toISOString().split('T')[0];
            input.min = today;
        }
    });
    
    // Time validation - business hours (9 AM to 5 PM)
    const timeInputs = document.querySelectorAll('input[type="time"]');
    timeInputs.forEach(input => {
        input.addEventListener('change', function() {
            const time = this.value;
            const hour = parseInt(time.split(':')[0]);
            if (hour < 9 || hour > 17) {
                alert('Please select time between 9:00 AM and 5:00 PM');
                this.value = '';
            }
        });
    });
    
    // Phone number formatting
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 3 && value.length <= 6) {
                value = value.replace(/(\d{3})(\d+)/, '$1-$2');
            } else if (value.length > 6) {
                value = value.replace(/(\d{3})(\d{3})(\d+)/, '$1-$2-$3');
            }
            e.target.value = value;
        });
    });
    
    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const requiredFields = this.querySelectorAll('[required]');
            let valid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.style.borderColor = '#dc3545';
                    
                    // Add error message
                    if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('error-message')) {
                        const error = document.createElement('div');
                        error.className = 'error-message';
                        error.style.color = '#dc3545';
                        error.style.fontSize = '0.875rem';
                        error.style.marginTop = '5px';
                        error.textContent = 'This field is required';
                        field.parentNode.appendChild(error);
                    }
                } else {
                    field.style.borderColor = '#2a5298';
                    const error = field.parentNode.querySelector('.error-message');
                    if (error) {
                        error.remove();
                    }
                }
            });
            
            if (!valid) {
                e.preventDefault();
            }
        });
    });
    
    // Password strength indicator
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const strength = document.getElementById('password-strength');
            if (!strength) {
                const strengthDiv = document.createElement('div');
                strengthDiv.id = 'password-strength';
                strengthDiv.style.marginTop = '5px';
                strengthDiv.style.fontSize = '0.875rem';
                this.parentNode.appendChild(strengthDiv);
            }
            
            const password = this.value;
            let strengthText = '';
            let strengthColor = '';
            
            if (password.length === 0) {
                strengthText = '';
            } else if (password.length < 6) {
                strengthText = 'Weak';
                strengthColor = '#dc3545';
            } else if (password.length < 8) {
                strengthText = 'Medium';
                strengthColor = '#ffc107';
            } else {
                strengthText = 'Strong';
                strengthColor = '#28a745';
            }
            
            document.getElementById('password-strength').textContent = strengthText;
            document.getElementById('password-strength').style.color = strengthColor;
        });
    }
});