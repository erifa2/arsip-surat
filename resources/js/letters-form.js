// Form validation and dynamic behavior
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate letter number
    const typeSelect = document.getElementById('type');
    const letterNumberInput = document.getElementById('letter_number');
    
    if (typeSelect && letterNumberInput && !letterNumberInput.value) {
        typeSelect.addEventListener('change', function() {
            if (this.value) {
                generateLetterNumber(this.value);
            }
        });
    }
    
    function generateLetterNumber(type) {
        const year = new Date().getFullYear();
        const prefix = type === 'incoming' ? 'SM' : 'SK';
        const randomNum = Math.floor(Math.random() * 1000) + 1;
        const letterNumber = `${randomNum.toString().padStart(3, '0')}/${prefix}/${year}`;
        letterNumberInput.value = letterNumber;
    }
    
    // File upload preview
    const fileInput = document.getElementById('file');
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileSize = (file.size / 1024 / 1024).toFixed(2);
                const fileInfo = document.createElement('div');
                fileInfo.className = 'mt-2 text-muted';
                fileInfo.innerHTML = `<small>File: ${file.name} (${fileSize} MB)</small>`;
                
                // Remove existing file info
                const existingInfo = fileInput.parentNode.querySelector('.file-info');
                if (existingInfo) {
                    existingInfo.remove();
                }
                
                fileInfo.className += ' file-info';
                fileInput.parentNode.appendChild(fileInfo);
            }
        });
    }
    
    // Real-time search
    const searchInput = document.getElementById('search');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                if (this.value.length >= 3 || this.value.length === 0) {
                    this.form.submit();
                }
            }, 500);
        });
    }
});