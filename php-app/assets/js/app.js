// Main application JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Form validation
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Price formatting
    const priceInputs = document.querySelectorAll('input[name="price"]');
    priceInputs.forEach(input => {
        input.addEventListener('input', function() {
            let value = this.value.replace(/[^\d.,]/g, '');
            // Allow only numbers, dots and commas
            this.value = value;
        });
    });

    // Card number formatting
    const cardInputs = document.querySelectorAll('input[name="card_number"]');
    cardInputs.forEach(input => {
        input.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            // Add spaces every 4 digits
            value = value.replace(/(\d{4})(?=\d)/g, '$1 ');
            this.value = value;
        });
    });

    // CVC input validation
    const cvcInputs = document.querySelectorAll('input[name="cvc"]');
    cvcInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
        });
    });

    // Image preview for add pigeon form
    const imageInput = document.querySelector('input[name="image_path"]');
    if (imageInput) {
        imageInput.addEventListener('input', function() {
            const url = this.value;
            let preview = document.getElementById('imagePreview');
            
            if (!preview) {
                preview = document.createElement('div');
                preview.id = 'imagePreview';
                preview.className = 'mt-3';
                this.parentNode.appendChild(preview);
            }
            
            if (url && isValidImageUrl(url)) {
                preview.innerHTML = `
                    <img src="${url}" alt="Preview" class="img-thumbnail" style="max-width: 200px; max-height: 200px;">
                `;
            } else {
                preview.innerHTML = '';
            }
        });
    }

    // Search functionality
    const searchForm = document.querySelector('form[action="/search"]');
    if (searchForm) {
        const searchInput = searchForm.querySelector('input[name="q"]');
        if (searchInput) {
            // Auto-submit on Enter
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchForm.submit();
                }
            });
        }
    }
});

// Helper functions
function isValidImageUrl(url) {
    try {
        const urlObj = new URL(url);
        return /\.(jpg|jpeg|png|gif|webp)$/i.test(urlObj.pathname);
    } catch (e) {
        return false;
    }
}

// AJAX helper function
function makeRequest(url, options = {}) {
    const defaultOptions = {
        method: 'GET',
        headers: {
            'Content-Type': 'application/json',
        },
    };
    
    const config = { ...defaultOptions, ...options };
    
    return fetch(url, config)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .catch(error => {
            console.error('Request failed:', error);
            throw error;
        });
}

// Export for use in other scripts
window.PruApp = {
    makeRequest,
    isValidImageUrl
};