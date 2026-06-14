/* assets/js/main.js */

document.addEventListener('DOMContentLoaded', () => {
    // --------------------------------------------------------
    // 1. THEME SWITCHER
    // --------------------------------------------------------
    const body = document.body;
    const themeToggleBtn = document.getElementById('themeToggleBtn');
    
    // Check saved theme or system preferences
    const savedTheme = localStorage.getItem('theme') || 'dark';
    
    if (savedTheme === 'light') {
        body.classList.remove('dark-theme');
        body.classList.add('light-theme');
    } else {
        body.classList.remove('light-theme');
        body.classList.add('dark-theme');
    }

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            if (body.classList.contains('dark-theme')) {
                body.classList.remove('dark-theme');
                body.classList.add('light-theme');
                localStorage.setItem('theme', 'light');
            } else {
                body.classList.remove('light-theme');
                body.classList.add('dark-theme');
                localStorage.setItem('theme', 'dark');
            }
        });
    }

    // --------------------------------------------------------
    // 2. FLASH ALERT DISMISSAL
    // --------------------------------------------------------
    const flashAlert = document.getElementById('flashAlert');
    if (flashAlert) {
        setTimeout(() => {
            flashAlert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            flashAlert.style.opacity = '0';
            flashAlert.style.transform = 'translateY(-15px)';
            setTimeout(() => {
                flashAlert.remove();
            }, 500);
        }, 5000); // Fades out after 5 seconds
    }

    // --------------------------------------------------------
    // 3. TAB CONTROLS (EMPRUNTS PAGE)
    // --------------------------------------------------------
    const tabButtons = document.querySelectorAll('.tab-btn');
    tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            const targetPaneId = btn.getAttribute('data-target');
            
            // Remove active from all sibling buttons
            btn.parentElement.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            
            // Hide all tab panes in this container
            const tabContainer = btn.closest('.card') || document;
            tabContainer.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.remove('active');
            });
            
            // Show target tab pane
            const targetPane = document.getElementById(targetPaneId);
            if (targetPane) {
                targetPane.classList.add('active');
            }
        });
    });

    // --------------------------------------------------------
    // 4. CLIENT SIDE LIVE SEARCH (TABLE FILTERING)
    // --------------------------------------------------------
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', (e) => {
            const query = e.target.value.toLowerCase().trim();
            const tableRows = document.querySelectorAll('.searchable-table tbody tr');
            
            tableRows.forEach(row => {
                let rowText = '';
                // Search in specific searchable cells (indicated by class or all tds)
                const cells = row.querySelectorAll('.searchable-cell, td:not(.actions-cell)');
                cells.forEach(cell => {
                    rowText += cell.textContent.toLowerCase() + ' ';
                });
                
                if (rowText.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});

// --------------------------------------------------------
// 5. GLOBAL MODAL CONTROLLER FUNCTIONS
// --------------------------------------------------------
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden'; // Disable background scroll
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = ''; // Re-enable scroll
    }
}

// Close modals when clicking outside
window.addEventListener('click', (e) => {
    if (e.target.classList.contains('modal')) {
        e.target.classList.remove('active');
        document.body.style.overflow = '';
    }
});

// --------------------------------------------------------
// 6. ACTION CONFIRMATIONS
// --------------------------------------------------------
function confirmDelete(message) {
    return confirm(message || 'Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.');
}
