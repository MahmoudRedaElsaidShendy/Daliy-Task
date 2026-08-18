/**
 * DAILY IT Tasks — Client-side Application
 * Frontend interactivity and utility functions
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('DAILY IT Tasks loaded');
    
    // Initialize tooltips, form validation, AJAX handlers
    initializeHandlers();
    initializeFormValidation();
    initializeAjaxForms();
});

/**
 * Initialize event handlers
 */
function initializeHandlers() {
    // Confirmation dialogs for destructive actions
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', function(e) {
            if (!confirm(this.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });
    
    // Auto-close alert messages after 5 seconds
    document.querySelectorAll('[role="alert"]').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
}

/**
 * Form validation before submission
 */
function initializeFormValidation() {
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', function(e) {
            const required = this.querySelectorAll('[required]');
            let valid = true;
            
            required.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#e74c3c';
                    valid = false;
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Please fill all required fields');
            }
        });
    });
}

/**
 * AJAX form submission (if needed in future)
 */
function initializeAjaxForms() {
    document.querySelectorAll('form[data-ajax]').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            try {
                const response = await fetch(this.action, {
                    method: this.method || 'POST',
                    body: formData
                });
                
                if (response.ok) {
                    showNotification('Success', 'success');
                    if (this.getAttribute('data-redirect')) {
                        setTimeout(() => {
                            window.location.href = this.getAttribute('data-redirect');
                        }, 1000);
                    }
                } else {
                    showNotification('Error: ' + response.statusText, 'error');
                }
            } catch (err) {
                showNotification('Error: ' + err.message, 'error');
            }
        });
    });
}

/**
 * Display notification message
 */
function showNotification(message, type = 'info') {
    const div = document.createElement('div');
    div.setAttribute('role', 'alert');
    div.className = 'notification notification-' + type;
    div.textContent = message;
    document.body.appendChild(div);
    
    setTimeout(() => {
        div.style.opacity = '0';
        setTimeout(() => div.remove(), 300);
    }, 5000);
}

/**
 * Format date for display
 */
function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

/**
 * Calculate duration between times
 */
function calculateDuration(startTime, endTime, crossDay = false) {
    const [startH, startM] = startTime.split(':').map(Number);
    const [endH, endM] = endTime.split(':').map(Number);
    
    let startMin = startH * 60 + startM;
    let endMin = endH * 60 + endM;
    
    if (crossDay && endMin <= startMin) {
        endMin += 24 * 60; // Add 24 hours
    }
    
    return endMin - startMin;
}
