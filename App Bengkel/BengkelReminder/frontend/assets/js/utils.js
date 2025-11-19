/**
 * API Client
 * Menangani semua request ke backend
 */

const API_BASE_URL = '/BengkelReminder/backend/api';

class API {
    static async request(endpoint, options = {}) {
        const defaults = {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
            },
        };

        const config = { ...defaults, ...options };

        try {
            const response = await fetch(`${API_BASE_URL}/${endpoint}`, config);
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'API Error');
            }

            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }

    // Auth
    static login(email, password) {
        return this.request('auth.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'login',
                email,
                password,
            }),
        });
    }

    static logout() {
        return this.request('auth.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'logout',
            }),
        });
    }

    static checkAuth() {
        return this.request('auth.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'check',
            }),
        });
    }

    // Customers
    static getCustomers() {
        return this.request('customers.php');
    }

    static getCustomer(id) {
        return this.request('customers.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'get',
                id,
            }),
        });
    }

    static addCustomer(name, phone, email) {
        return this.request('customers.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'add',
                name,
                phone,
                email,
            }),
        });
    }

    static editCustomer(id, name, phone, email) {
        return this.request('customers.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'edit',
                id,
                name,
                phone,
                email,
            }),
        });
    }

    static deleteCustomer(id) {
        return this.request('customers.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'delete',
                id,
            }),
        });
    }

    // Vehicles
    static getVehicles(customerId = null) {
        if (customerId) {
            return this.request(`vehicles.php?customer_id=${customerId}`);
        }
        return this.request('vehicles.php');
    }

    static getVehicle(id) {
        return this.request('vehicles.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'get',
                id,
            }),
        });
    }

    static addVehicle(customerId, vehicleName, plateNumber, type, lastServiceDate, serviceIntervalDays) {
        return this.request('vehicles.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'add',
                customer_id: customerId,
                vehicle_name: vehicleName,
                plate_number: plateNumber,
                type,
                last_service_date: lastServiceDate,
                service_interval_days: serviceIntervalDays,
            }),
        });
    }

    static editVehicle(id, vehicleName, plateNumber, type, lastServiceDate, serviceIntervalDays) {
        return this.request('vehicles.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'edit',
                id,
                vehicle_name: vehicleName,
                plate_number: plateNumber,
                type,
                last_service_date: lastServiceDate,
                service_interval_days: serviceIntervalDays,
            }),
        });
    }

    static deleteVehicle(id) {
        return this.request('vehicles.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'delete',
                id,
            }),
        });
    }

    // Dashboard
    static getDashboard() {
        return this.request('dashboard.php');
    }

    // Reminders
    static getReminders(limit = 50, offset = 0) {
        return this.request(`reminders.php?limit=${limit}&offset=${offset}`);
    }

    static getRemindersByStatus(status) {
        return this.request('reminders.php', {
            method: 'POST',
            body: JSON.stringify({
                action: 'by_status',
                status,
            }),
        });
    }
}

/**
 * UI Helper
 * Menangani UI interactions
 */

class UI {
    static showAlert(message, type = 'success') {
        const alertId = `alert-${Date.now()}`;
        const alertHtml = `
            <div id="${alertId}" class="alert alert-${type}">
                ${message}
            </div>
        `;
        
        const alertContainer = document.querySelector('[data-alert-container]');
        if (alertContainer) {
            alertContainer.insertAdjacentHTML('beforeend', alertHtml);
            
            setTimeout(() => {
                const alert = document.getElementById(alertId);
                if (alert) {
                    alert.remove();
                }
            }, 5000);
        }
    }

    static showLoading(text = 'Loading...') {
        const modal = document.createElement('div');
        modal.id = 'loading-modal';
        modal.className = 'modal show';
        modal.innerHTML = `
            <div class="modal-content" style="text-align: center;">
                <div class="spinner" style="margin: 0 auto; margin-bottom: 20px;"></div>
                <p>${text}</p>
            </div>
        `;
        document.body.appendChild(modal);
    }

    static hideLoading() {
        const modal = document.getElementById('loading-modal');
        if (modal) {
            modal.remove();
        }
    }

    static showModal(title, content, footer = '') {
        const modal = document.getElementById('formModal');
        if (modal) {
            modal.querySelector('.modal-title').textContent = title;
            modal.querySelector('.modal-body').innerHTML = content;
            if (footer) {
                modal.querySelector('.modal-footer').innerHTML = footer;
            }
            modal.classList.add('show');
        }
    }

    static hideModal() {
        const modal = document.getElementById('formModal');
        if (modal) {
            modal.classList.remove('show');
        }
    }

    static formatDate(dateString) {
        const date = new Date(dateString + 'T00:00:00');
        return date.toLocaleDateString('id-ID', {
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }

    static getStatusBadge(status) {
        const badges = {
            'SENT': '<span class="badge badge-success">Terkirim</span>',
            'FAILED': '<span class="badge badge-danger">Gagal</span>',
            'UPCOMING': '<span class="badge badge-warning">Menunggu</span>',
        };
        return badges[status] || `<span class="badge badge-primary">${status}</span>`;
    }

    static getTypeBadge(type) {
        const badges = {
            'mobil': '<span class="badge badge-primary">Mobil</span>',
            'motor': '<span class="badge badge-secondary">Motor</span>',
        };
        return badges[type] || `<span class="badge">${type}</span>`;
    }

    static formatPhoneNumber(phone) {
        // Format: +62 812-3456-7890
        let cleaned = phone.replace(/\D/g, '');
        if (cleaned.startsWith('0')) {
            cleaned = '62' + cleaned.substring(1);
        }
        return '+' + cleaned.substring(0, 2) + ' ' + 
               cleaned.substring(2, 5) + '-' + 
               cleaned.substring(5, 9) + '-' + 
               cleaned.substring(9);
    }
}

/**
 * Storage Helper
 * Local storage management
 */

class Storage {
    static set(key, value) {
        localStorage.setItem(key, JSON.stringify(value));
    }

    static get(key) {
        const value = localStorage.getItem(key);
        return value ? JSON.parse(value) : null;
    }

    static remove(key) {
        localStorage.removeItem(key);
    }

    static clear() {
        localStorage.clear();
    }
}

/**
 * Validation Helper
 */

class Validator {
    static required(value) {
        return value !== null && value !== undefined && value.toString().trim() !== '';
    }

    static email(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }

    static phone(phone) {
        const re = /^(\+62|0)[0-9]{9,12}$/;
        return re.test(phone.replace(/[\s\-]/g, ''));
    }

    static date(dateString) {
        const date = new Date(dateString);
        return date instanceof Date && !isNaN(date);
    }

    static minLength(value, min) {
        return value.length >= min;
    }

    static maxLength(value, max) {
        return value.length <= max;
    }

    static min(value, min) {
        return parseInt(value) >= min;
    }

    static max(value, max) {
        return parseInt(value) <= max;
    }
}

/**
 * Format Helper
 */

class Format {
    static toDateInput(dateString) {
        // Convert from d/m/Y to Y-m-d for input[type="date"]
        if (!dateString) return '';
        const [day, month, year] = dateString.split('/');
        return `${year}-${month}-${day}`;
    }

    static fromDateInput(dateValue) {
        // Convert from Y-m-d to d/m/Y
        if (!dateValue) return '';
        const [year, month, day] = dateValue.split('-');
        return `${day}/${month}/${year}`;
    }

    static currency(value) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(value);
    }

    static number(value) {
        return new Intl.NumberFormat('id-ID').format(value);
    }
}

/**
 * Export untuk digunakan di semua halaman
 */
window.API = API;
window.UI = UI;
window.Storage = Storage;
window.Validator = Validator;
window.Format = Format;
