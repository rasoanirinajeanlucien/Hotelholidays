// js/script.js
// Scripts globaux pour Hotel Paradise

document.addEventListener('DOMContentLoaded', function() {
    
    // ===== TOGGLE PASSWORD =====
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.closest('.relative').querySelector('input');
            if (input) {
                const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
                input.setAttribute('type', type);
                this.querySelectorAll('svg').forEach(svg => svg.classList.toggle('hidden'));
            }
        });
    });

    // ===== AUTO-DISMISS ALERTS =====
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'all 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateX(100%)';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // ===== CONFIRM DELETE =====
    document.querySelectorAll('.confirm-delete').forEach(element => {
        element.addEventListener('click', function(e) {
            if (!confirm('⚠️ Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.')) {
                e.preventDefault();
            }
        });
    });

    // ===== DATE PICKER MIN DATE =====
    document.querySelectorAll('input[type="date"]').forEach(input => {
        if (!input.value) {
            const today = new Date().toISOString().split('T')[0];
            input.setAttribute('min', today);
        }
    });

    // ===== CALCULATE TOTAL PRICE =====
    const calculatePrice = () => {
        const dateDebut = document.getElementById('date_debut');
        const dateFin = document.getElementById('date_fin');
        const prixNuit = document.getElementById('prix_nuit');
        const totalDisplay = document.getElementById('total_estime');
        const nbNuits = document.getElementById('nb_nuits');
        
        if (dateDebut && dateFin && prixNuit && totalDisplay) {
            const debut = new Date(dateDebut.value);
            const fin = new Date(dateFin.value);
            
            if (debut && fin && fin > debut) {
                const diffTime = Math.abs(fin - debut);
                const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                const total = diffDays * parseFloat(prixNuit.value);
                totalDisplay.textContent = total.toFixed(2) + ' €';
                if (nbNuits) nbNuits.textContent = diffDays;
            }
        }
    };

    document.querySelectorAll('#date_debut, #date_fin').forEach(input => {
        input.addEventListener('change', calculatePrice);
    });

    // ===== SEARCH FILTER FOR ROOMS =====
    const searchRooms = () => {
        const searchInput = document.getElementById('searchChambre');
        const typeFilter = document.getElementById('filterType');
        const rooms = document.querySelectorAll('.room-card');
        
        if (searchInput) {
            const searchTerm = searchInput.value.toLowerCase();
            const typeTerm = typeFilter ? typeFilter.value.toLowerCase() : '';
            
            rooms.forEach(room => {
                const title = room.dataset.title?.toLowerCase() || '';
                const type = room.dataset.type?.toLowerCase() || '';
                
                const matchSearch = title.includes(searchTerm) || searchTerm === '';
                const matchType = type.includes(typeTerm) || typeTerm === '';
                
                room.style.display = (matchSearch && matchType) ? 'block' : 'none';
            });
        }
    };

    document.getElementById('searchChambre')?.addEventListener('input', searchRooms);
    document.getElementById('filterType')?.addEventListener('change', searchRooms);

    // ===== TOAST NOTIFICATION =====
    window.showToast = function(message, type = 'success') {
        const container = document.getElementById('toast-container') || createToastContainer();
        const toast = document.createElement('div');
        toast.className = `toast toast-${type} animate-slideInRight`;
        toast.innerHTML = `
            <div class="flex items-center gap-3">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} text-xl"></i>
                <span>${message}</span>
            </div>
        `;
        container.appendChild(toast);
        
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(100%)';
            setTimeout(() => toast.remove(), 500);
        }, 5000);
    };

    function createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        document.body.appendChild(container);
        return container;
    }

    // ===== DROPDOWN MENU =====
    document.querySelectorAll('.dropdown-trigger').forEach(trigger => {
        trigger.addEventListener('click', function(e) {
            e.preventDefault();
            const dropdown = this.nextElementSibling;
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        });
    });

    // ===== MOBILE MENU TOGGLE =====
    document.getElementById('mobile-menu-toggle')?.addEventListener('click', function() {
        const menu = document.getElementById('mobile-menu');
        if (menu) {
            menu.classList.toggle('hidden');
        }
    });

    // ===== PASSWORD STRENGTH =====
    const passwordInput = document.getElementById('mot_de_passe');
    const strengthBar = document.getElementById('password-strength');
    const strengthText = document.getElementById('password-strength-text');

    if (passwordInput && strengthBar) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[$@#&!]+/)) strength++;
            
            const levels = ['', 'Faible', 'Moyen', 'Fort', 'Très fort'];
            const colors = ['', 'bg-red-500', 'bg-yellow-500', 'bg-blue-500', 'bg-green-500'];
            const width = (strength / 5) * 100;
            
            strengthBar.style.width = width + '%';
            strengthBar.className = `password-strength ${colors[strength] || ''}`;
            if (strengthText) {
                strengthText.textContent = levels[strength] || '';
                strengthText.className = `text-sm font-medium mt-1 ${colors[strength] ? 'text-' + colors[strength].split('-')[1] + '-500' : ''}`;
            }
        });
    }

    // ===== PRINT INVOICE =====
    window.printInvoice = function() {
        window.print();
    };

    // ===== EXPORT TO CSV =====
    window.exportToCSV = function(tableId, filename = 'export.csv') {
        const table = document.getElementById(tableId);
        if (!table) return;
        
        let csv = [];
        const rows = table.querySelectorAll('tr');
        
        rows.forEach(row => {
            const rowData = [];
            row.querySelectorAll('td, th').forEach(cell => {
                rowData.push('"' + cell.textContent.trim() + '"');
            });
            csv.push(rowData.join(','));
        });
        
        const blob = new Blob([csv.join('\n')], { type: 'text/csv' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        link.click();
    };
});