// Admin Panel JavaScript

// Initialize DataTables
$(document).ready(function() {
    if ($.fn.DataTable) {
        $('.data-table').DataTable({
            "pageLength": 25,
            "order": [[0, "desc"]],
            "language": {
                "search": "Search:",
                "lengthMenu": "Show _MENU_ entries",
                "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                "infoEmpty": "No entries to show",
                "infoFiltered": "(filtered from _MAX_ total entries)",
                "zeroRecords": "No matching records found",
                "emptyTable": "No data available in table"
            }
        });
    }
});

// Show loading spinner
function showLoading(button) {
    if (!button) return;
    const originalText = button.innerHTML;
    button.disabled = true;
    button.setAttribute('data-original-text', originalText);
    button.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...';
}

// Hide loading spinner
function hideLoading(button) {
    if (!button) return;
    const originalText = button.getAttribute('data-original-text');
    button.disabled = false;
    if (originalText) {
        button.innerHTML = originalText;
    }
}

// Prevent form spam and show loading state (global function)
function preventFormSpam() {
    const forms = document.querySelectorAll('form[method="POST"]');
    
    forms.forEach(form => {
        let isSubmitting = false;
        
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            
            // Prevent double submission
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }
            
            // Mark as submitting
            isSubmitting = true;
            
            // Show loading state
            if (submitBtn) {
                showLoading(submitBtn);
            }
            
            // Re-enable after 10 seconds as fallback (in case of error)
            setTimeout(() => {
                if (isSubmitting && submitBtn) {
                    isSubmitting = false;
                    hideLoading(submitBtn);
                }
            }, 10000);
        });
    });
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    preventFormSpam();
});

// Show alert message
function showAlert(message, type = 'success') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
    alertDiv.role = 'alert';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

    const container = document.querySelector('.content-area');
    container.insertBefore(alertDiv, container.firstChild);

    // Auto dismiss after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);

    // Scroll to alert
    alertDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

// Confirm delete action
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

// Image preview
function previewImage(input, previewId) {
    const file = input.files[0];
    const preview = document.getElementById(previewId);

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}

// Handle form submission with AJAX
async function submitFormAjax(formId, apiUrl, successMessage, redirectUrl = null) {
    const form = document.getElementById(formId);
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');

    showLoading(submitBtn);

    try {
        const response = await fetch(apiUrl, {
            method: 'POST',
            body: formData
        });

        const result = await response.json();

        if (response.ok && result.success) {
            showAlert(successMessage || result.message, 'success');

            if (redirectUrl) {
                setTimeout(() => {
                    window.location.href = redirectUrl;
                }, 1500);
            } else {
                form.reset();
                // Reset any image previews
                const previews = form.querySelectorAll('img.preview-image');
                previews.forEach(img => img.style.display = 'none');
            }
        } else {
            throw new Error(result.message || 'An error occurred');
        }
    } catch (error) {
        showAlert(error.message, 'danger');
    } finally {
        hideLoading(submitBtn);
    }
}

// Delete item with AJAX
async function deleteItem(id, apiUrl, tableId, confirmMessage = 'Are you sure you want to delete this item?') {
    if (!confirmDelete(confirmMessage)) {
        return false;
    }

    try {
        const response = await fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id })
        });

        const result = await response.json();

        if (response.ok && result.success) {
            showAlert(result.message, 'success');

            // Reload DataTable if exists
            if ($.fn.DataTable && tableId) {
                $(`#${tableId}`).DataTable().ajax.reload();
            } else {
                // Otherwise reload page
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }
        } else {
            throw new Error(result.message || 'Delete failed');
        }
    } catch (error) {
        showAlert(error.message, 'danger');
    }

    return false;
}

// Toggle visibility
async function toggleVisibility(id, field, apiUrl, currentValue) {
    const newValue = currentValue ? 0 : 1;

    try {
        const response = await fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                id: id,
                field: field,
                value: newValue
            })
        });

        const result = await response.json();

        if (response.ok && result.success) {
            showAlert(result.message, 'success');
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            throw new Error(result.message || 'Update failed');
        }
    } catch (error) {
        showAlert(error.message, 'danger');
    }
}

// Format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

// Validate image file
function validateImageFile(input, maxSize = 5242880) { // 5MB default
    const file = input.files[0];

    if (!file) return false;

    // Check file type
    const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
    if (!validTypes.includes(file.type)) {
        showAlert('Please select a valid image file (JPEG, PNG, GIF, or WebP)', 'danger');
        input.value = '';
        return false;
    }

    // Check file size
    if (file.size > maxSize) {
        showAlert(`File size must be less than ${formatFileSize(maxSize)}`, 'danger');
        input.value = '';
        return false;
    }

    return true;
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showAlert('Copied to clipboard!', 'success');
    }).catch(() => {
        showAlert('Failed to copy', 'danger');
    });
}

// Export table to CSV
function exportTableToCSV(tableId, filename = 'export.csv') {
    const table = document.getElementById(tableId);
    const rows = table.querySelectorAll('tr');
    const csv = [];

    for (let i = 0; i < rows.length; i++) {
        const row = [];
        const cols = rows[i].querySelectorAll('td, th');

        for (let j = 0; j < cols.length; j++) {
            let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, '').replace(/(\s\s)/gm, ' ');
            data = data.replace(/"/g, '""');
            row.push('"' + data + '"');
        }

        csv.push(row.join(','));
    }

    const csvString = csv.join('\n');
    const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');

    if (link.download !== undefined) {
        const url = URL.createObjectURL(blob);
        link.setAttribute('href', url);
        link.setAttribute('download', filename);
        link.style.visibility = 'hidden';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}
